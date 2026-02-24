# Enterprise Architecture & Scalability Report
### School ERP Multi-Tenant SaaS (Target Scale: 10,000+ Schools, 5M+ Students)
**Date:** February 2026 | **Prepared By:** Senior SaaS Architect & Laravel Enterprise Consultant

---

## Executive Summary
Your current Laravel 12 application has a good foundation with its `app/Modules` setup and Vue/Tailwind stack. However, to scale to 10,000+ schools securely, the system must desperately pivot from monolithic "Row-Level Tenancy" (single database) to **Multi-Database Tenancy**, adopt strict Domain-Driven Design (DDD), and undergo a massive frontend API decoupling for Next.js and Mobile readiness.

---

## 🏛️ PART 1: Architectural Refactor Plan

### 1.1 Module-wise Restructuring Plan (Domain-Driven Design)
Currently, your `app/Modules` splits logic. But to be true DDD, we need to enforce boundaries.
*   **Domain Models:** `Domains/Academic`, `Domains/Finance`, `Domains/UserManagement`, `Domains/TenantBilling`.
*   **Infrastructure Layer:** Database Repositories, Redis Caches, Stripe API adapters.
*   **Application Layer:** Services (e.g., `PromoteStudentService`), Actions, Jobs.
*   **Presentation Layer:** Http Controllers, API Resources, GraphQL (optional).

### 1.2 Service & Repository Layer Design
**BAD PRACTICE IDENTIFIED:** Controllers handling business logic.
*   **Repository Design:** Create `StudentRepositoryInterface`. Controllers only call `$this->studentRepo->findById($id)`. This makes switching database drivers (e.g., to MongoDB for logs) trivial.
*   **Service Breakdown:** Services should have a single responsibility. Instead of `StudentService->updateEverything()`, use Action classes like `EnrollStudentAction`, `CalculateFeeAction`.

### 1.3 Scalable Tenancy System (The Pivot)
**Current:** Custom `TenantMiddleware` with `X-School-ID` injecting to session. **Highly insecure and unscalable for 10,000 schools.**
**Solution: Multi-Database Tenancy using `stancl/tenancy`**
*   **Central DB:** `tenants`, `domains`, `super_admins`, `saas_subscriptions`.
*   **Tenant DBs (10,000 databases):** `users`, `students`, `fees`, `attendance`.
*   **Why?**
    1.  **Infinite Horizonal Scaling:** Spread 10,000 DBs across 50 RDS clusters.
    2.  **No Data Leaks:** Impossible to cross-pollinate student data because connections physically switch per subdomain/domain.
    3.  **Backup/Restore:** A school deletes all their data? You restore *only their database* from AWS S3, instantly.

### 1.4 API-First Structure & Next.js Prep
1.  **Drop Blade UI Elements:** Stop writing server-side rendered Blade files immediately.
2.  **Strict API Resources:** Every controller must return a `JsonResource`.
3.  **Sanctum SPA Auth:** Switch Next.js to use Sanctum cookie-based CSRF. Mobile apps use Sanctum Bearer tokens.

### 1.5 SaaS Subscription Feature Control
1.  **Feature Flags (Laravel Pennant):** Define features like `transport_module`, `sms_gateway`.
2.  **Plan Limits:** Central DB tracks limits (`max_students = 500`).
3.  **Middleware:** API routes are protected by `TenantFeatureMiddleware:transport_module`.

---

## 🛡️ PART 2: Security Hardening Audit

| Vulnerability Category | Risk Level | Status/Fix Priority | CTO Recommendation |
| :--- | :--- | :--- | :--- |
| **Multi-Tenant Isolation** | **CRITICAL** | Immediate | Row-level tenancy with a custom middleware is a ticking time bomb. Switch to Multi-Database immediately. |
| **Mass Assignment** | Medium | High | Found `$request->all()` in `PlanController` and `PaymentController`. Implement strict Spatie Data Transfer Objects (DTOs) or FormRequests. |
| **SQL Injection** | Low | Low | Laravel's Eloquent prevents this naturally, but audit raw `DB::raw()` queries for unescaped bindings. |
| **API Security / IDOR** | **CRITICAL** | Immediate | Without Multi-DB, an attacker modifying `school_id=2` in a POST request could access another school. Enforce UUIDs (`HasUuids`) on all public endpoints. |
| **File Upload Security** | High | High | Ensure `Storage::disk('s3')` is used instead of `/public`. Stream files via temporary expiring URLs to prevent unauthorized access to report cards. |
| **Data Encryption** | High | Medium | Cast sensitive data (SSN, National IDs, Stripe Tokens) as `encrypted` in Eloquent models. |

---

## ⚙️ PART 3: Performance Optimization (10k Schools)

### 3.1 Database & Query Optimization
1.  **Eager Loading Policy:** Add `Model::preventLazyLoading(! app()->isProduction());` in `AppServiceProvider`. This crashes the app locally if an N+1 query happens, ensuring perfect performance in prod.
2.  **Indexing Strategy:**
    *   Add Composite Indexes, not single indexes.
    *   Index `(school_id, status)`, `(school_id, class_id)`.

### 3.2 Redis & Caching Strategy
1.  **Tenant Configuration Cache:** Do not query database for tenant settings on every request. Cache in Redis: `tenant:{id}:settings`.
2.  **Query Caching:** Heavily cache complex analytics (e.g., "Total Fees Collected Today") for 15 minutes.

### 3.3 Background Job Optimization (Laravel Horizon)
Synchronous tasks will kill your SaaS. **Everything** goes to queues:
*   `GenerateMonthlyFeeInvoices`, `SendSmsBroadcast`, `ProcessReportCards`.
*   **Horizon Config:** Dedicate a specific Redis worker pool exclusively for `high` priority tasks (e.g., Login Emails) so they aren't blocked by 50,000 fee generation jobs.

### 3.4 Load Balancing & Server Tuning
For 10,000 schools:
1.  **PHP-FPM/Octane:** Migrate from standard PHP-FPM to **Laravel Octane** (Swoole/FrankenPHP). This keeps Laravel in memory constantly, booting request speeds by 500%.
2.  **Stateless Servers:** Instances behind an AWS ALB (Application Load Balancer). Sessions *must* be stored in Redis. Files *must* be stored in S3.

---

## 🗺️ Step-by-Step Refactor Roadmap (The Next 90 Days)

**Phase 1: Security & API Foundation (Month 1)**
*   Convert all controllers to return JSON Resources.
*   Enforce DTOs for data validation.
*   Deploy Laravel Octane.

**Phase 2: Multi-Tenancy Migration (Month 2)**
*   Install `stancl/tenancy`.
*   Write an Artisan command to migrate local `school_erp_saas` data into separate databases per school branch.

**Phase 3: Deep Next.js & Mobile Decoupling (Month 3)**
*   Launch Next.js repository. Connect via Sanctum SPA constraints.
*   Implement Laravel Horizon with Redis for heavy operations.
*   Deploy stateless AWS infrastructure (RDS + ElastiCache + S3 + ALBs).
