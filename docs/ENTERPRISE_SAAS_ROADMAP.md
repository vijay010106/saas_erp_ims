# Enterprise SaaS Upgrade Roadmap: School ERP

> **Prepared By:** Senior SaaS Architect
> **Target:** Migration from Monolithic MVC to Enterprise-Grade API-First Multi-Tenant SaaS
> **Date:** February 2026

---

## 🏗️ 1. Architecture Audit Report

**Current State Analysis:**
- **Framework:** Laravel 12 (Bleeding edge, very good).
- **Structure:** Modular structure (`app/Modules/*`) is currently implemented, which is a great start over standard monolithic Laravel.
- **Tenancy:** Single DB Row-Level Tenancy. Implemented via custom `TenantMiddleware` and `HasTenancy` scopes on models.
- **Billing:** Custom billing architecture (`plans`, `subscriptions` tables) rather than standardized enterprise packages.
- **Auth/ACL:** Spatie Permission for Roles, standard session auth with Sanctum installed for future API use.

**Scorecard:**
- **Modularity:** 🟡 Fair (Needs deeper DDDE - Domain Driven Design separation)
- **Tenancy Security:** 🟡 Fair (Custom scopes prone to developer error leakages)
- **Scalability:** 🔴 Poor/Fair (Single DB row-level without sharding strategy will choke at 1000+ schools)
- **API Readiness:** 🟡 Fair (Sanctum is there, but current views are coupled Blade files)

---

## ⚠️ 2. Risk Areas & Bad Practices Identified

1. **Custom Row-Level Tenancy Risk:** Storing all school data in a single database using a custom `TenantMiddleware` and Global Scopes is highly risky. A single missed `where('school_id')` or accidental `withoutGlobalScopes()` can leak sensitive student data across tenants.
2. **Coupled Business Logic (Fat Controllers):** Without explicit Service and Repository layers within your modules, controllers likely handle validation, DB transactions, and response formatting, making them untestable.
3. **Custom Billing System:** Managing SaaS subscriptions manually (proration, card failures, dunning, grandfathering) is notoriously complex. Implementing custom tables (`plans`, `subscriptions`) usually leads to critical billing bugs down the line.
4. **Lack of DTOs (Data Transfer Objects):** Passing raw Request arrays deeply into the application layer causes strict-typing issues and hidden bugs.
5. **Blade vs Next.js Transition:** Deeply integrating Blade with robust frontend logic will make your future Next.js transition painful because the backend is returning HTML rather than pure JSON.

---

## 🛠️ 3. Refactor Plan (Step-by-Step)

### Phase 1: Separation of Concerns (Backend Hardening)
1. **Implement Repository Pattern:** Abstract all Eloquent queries out of controllers.
2. **Implement Service Classes:** Move business logic (e.g., student promotion, fee calculation) into dedicated Service classes.
3. **Implement DTOs/FormRequests:** Use Spatie DTOs or Laravel Data to strictly type incoming request payloads before they hit services.

### Phase 2: Multi-Tenant & Billing Upgrade
1. **Standardize Tenancy:** Migrate from custom `HasTenancy` to a battle-tested package like `stancl/tenancy` (supports single DB or Multi-DB). 
    * *Recommendation:* Move to Multi-Database (One DB per School) for true data isolation and infinite horizontal scaling.
2. **Implement Laravel Cashier:** Deprecate custom billing tables and integrate Stripe via Laravel Cashier.

### Phase 3: API-First Transition (Prep for Next.js & Mobile)
1. **API Resources:** Convert all Blade view data returns into Eloquent API Resources (`JsonResource`).
2. **Versioned API Routes:** Move routes from `web.php` to `api_v1.php`.
3. **Sanctum Hardening:** Ensure all stateful requests use Sanctum SPA auth (for Next.js) and Token auth (for Mobile).

---

## 📂 4. Improved Folder Structure (Domain Driven)

To scale, evolve your `app/Modules` into a strict Domain-Driven Design (DDD) structure:

```text
app/
├── Domains/                   # Core Business Logic
│   ├── Academic/              # Exams, Marks, Timetables
│   │   ├── Actions/           # Single-responsibility classes (e.g., PromoteStudentAction)
│   │   ├── DTOs/              # Data Transfer Objects
│   │   ├── Models/            # Eloquent Models
│   │   ├── Repositories/      # DB Abstraction
│   │   └── Services/          # Complex Business Logic
│   ├── Finance/               # Fees, Payments, SaaS Billing
│   └── UserManagement/        # Students, Parents, Teachers, Roles
│
├── Http/                      # Infrastructure & Delivery
│   ├── Controllers/
│   │   ├── Api/               # Next.js & Mobile Entrypoints
│   │   └── Web/               # Legacy Blade Entrypoints (to be deprecated)
│   ├── Middleware/
│   └── Requests/              # Form Requests
```

---

## 🗄️ 5. Improved DB Structure

**Current:** Single DB (`school_erp_saas`) -> All tenants mingle.
**Target Structure (Multi-Database Tenancy):**

**Central Database (`erp_central`):**
- `tenants` (id, domain, database_name)
- `domains`
- `users` (SuperAdmins only)
- `global_plans`
- `subscriptions` (Stripe/Cashier)

**Tenant Databases (`tenant_xxxx` - one per school):**
- `users` (Staff, Students, Parents)
- `students`
- `fees`
- `attendances`

*Why?* Complete data isolation. If a school leaves, you delete their DB. If a school needs restoration, you restore their DB only. Performance is extremely fast as index sizes remain small per school.

---

## 🔒 6. Security Checklist

- [ ] **Strict Global Scopes:** Ensure `school_id` is automatically applied on *every* model query using an anonymous global scope if staying on Single DB.
- [ ] **Rate Limiting:** Implement strict API rate limiting (`ThrottleRequests`) to prevent DDoS attacks, especially on auth endpoints.
- [ ] **Mass Assignment Security:** Never use `$guarded = []`. Explicitly define `$fillable` on all models.
- [ ] **UUIDs for Public IDs:** Currently using `HasUuids` on `User`—extend this to all public-facing models (Students, Invoices) to prevent ID enumeration.
- [ ] **Strict Spatie ACL Middleware:** Wrap all API routes in standard `role:admin|teacher` middleware.

---

## 💳 7. SaaS Readiness Checklist

- [ ] Integrate **Laravel Cashier** or Spark for Stripe/Paddle.
- [ ] Implement **Feature Flags** (e.g., "Premium Plan" can access "Transport Module", "Basic Plan" cannot). Laravel Pennant is great for this.
- [ ] Create an automated onboarding flow (Automated Tenant DB creation -> Seed default Roles/Permissions -> Email Admin credentials).
- [ ] Configure automatic Stripe Webhooks for failed payments -> Automatically suspend the tenant.

---

## ⚛️ 8. Migration Path to Next.js

1. **Stop building new Blade Views.** All new features must return JSON.
2. **Build an API Gateway:** Refactor current controllers. 
   * *Before:* `return view('dashboard', compact('data'));`
   * *After:* `return request()->wantsJson() ? new DashboardResource($data) : view('dashboard', compact('data'));`
3. **Setup Next.js Project:** Create a separate repo. Configure NextAuth/Auth.js with Laravel Sanctum via cookie-based CSRF protection.
4. **Migrate Module by Module:** Start with non-critical modules (e.g., Noticeboard), build the API backend, connect Next.js, and verify.

---

## 🚀 9. Performance Checklist

- [ ] **Eager Loading Enforcement:** Use Laravel's `Model::preventLazyLoading(! app()->isProduction());` in your `AppServiceProvider` to kill N+1 query bugs instantly.
- [ ] **Database Indexing:** Add composite indexes on `(school_id, created_at)` and heavily queried foreign keys.
- [ ] **Cache Implementation:** Use Redis for caching configurations, tenant settings, and complex reports. Avoid querying standard settings on every middleware hit.
- [ ] **Job Queues:** Move all heavy lifting (Fee generation for 1000 students, Report Cards, Emails) to Laravel Horizon + Redis queues.

---

## 🏆 10. Final Enterprise Upgrade Plan

1. **Month 1 (Stabilization):** Implement Service & Repository layers. Enforce API Resources. Enable N+1 query blocking.
2. **Month 2 (Tenancy & Billing):** Migrate to `stancl/tenancy` for robust Multi-DB support. Replace custom billing with Laravel Cashier.
3. **Month 3 (API First):** Re-route all data logic through API routes. Lock down Sanctum settings.
4. **Month 4 (Next.js Start):** Initialize Next.js platform. Wire up Sanctum auth. Start rebuilding modules on the modern stack.
