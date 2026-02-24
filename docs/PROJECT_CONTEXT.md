# 📚 SCHOOL ERP SaaS – PROJECT CONTEXT DOCUMENT
> **How to use:** Copy this entire file and paste it at the start of every new AI conversation to give full project context.

---

## 🗂️ Project Overview

| Field | Details |
|-------|---------|
| **Project Name** | School ERP SaaS System |
| **Framework** | Laravel 12 (PHP 8.2) |
| **Database** | MySQL (`school_erp_saas`) |
| **Server** | XAMPP (Windows), PHP at `c:\xampp\php\php.exe` |
| **Dev URL** | `http://10.138.227.145:8000` (LAN access, served by `php artisan serve --host=0.0.0.0`) |
| **Project Path** | `e:\laravel\SCHOOL-ERP-SAAS-SYSTEM` |
| **Multi-Tenancy** | Subdomain-based + `school_id` scoping on all tables via `HasTenancy` trait |
| **Auth** | Custom Laravel auth — `app\Modules\Auth` |
| **Frontend** | Blade templates + Bootstrap 5 + DataTables + Feather/FontAwesome icons |
| **Admin Template** | Preskool Bootstrap Admin Template (`public/assets/`) |

---

## 🔐 Login Credentials

| Role | Email | Password | URL |
|------|-------|----------|-----|
| **Super Admin** | `superadmin@schoolerp.com` | `password` | `/central/dashboard` |
| **School Admin** | `admin@school1.com` | `password` | `/dashboard` |

---

## 🏗️ Architecture — Key Design Patterns

### Multi-Tenancy
- Every model uses `HasTenancy` trait (`app/Traits/HasTenancy.php`) which auto-scopes queries by `school_id`
- `school_id` is stored in session as `session('school_id')`
- UUIDs everywhere — all primary keys are UUIDs (`HasUuids` trait)

### Module Structure
```
app/                                    # Laravel 12 structure
├── Models/                             # Eloquent models (shared/global)
├── Modules/
│   ├── Auth/                           # Login, register, password reset
│   ├── Academics/                      # Classes, sections, subjects, timetable, academic years
│   │   └── Domain/
│   │       ├── Models/                 # SchoolClass, Section, Subject, AcademicYear, Period, Timetable
│   │       └── Services/AcademicService.php
│   │   └── Presentation/Controllers/Web/
│   │       ├── AcademicController.php
│   │       ├── ClassController.php
│   │       ├── SectionController.php
│   │       └── AcademicYearController.php
│   │   └── Presentation/Controllers/Api/V1/AcademicsController.php
│   ├── Student/
│   │   ├── Controllers/StudentController.php
│   │   └── Application/Services/StudentService.php
│   ├── Staff/Controllers/Api/V1/StaffController.php
│   ├── Fees/
│   │   ├── Controllers/FeeController.php       ← REBUILT (full module)
│   │   └── Controllers/Api/V1/PaymentController.php
│   ├── Dashboard/Controllers/DashboardController.php
│   ├── Exam/                                   # Examinations
│   ├── Reporting/                              # Report cards, ID cards
│   ├── Reports/                                # Legacy report routes
│   ├── School/Controllers/SettingsController.php
│   └── SuperAdmin/
│       ├── Application/DTOs/StoreSchoolData.php
│       ├── Application/Jobs/ProvisionTenantDatabaseJob.php
│       ├── Application/Services/SchoolCreatorService.php
│       ├── Presentation/Controllers/Web/       # DashboardController, SchoolController, PlanController...
│       └── Presentation/Controllers/Api/V1/    # DashboardController, SchoolController (API)
├── Http/Controllers/Tenant/
│   └── AttendanceController.php               ← NEW (full module)
└── Traits/
    ├── HasTenancy.php                          # Auto-scopes queries by school_id
    ├── ApiResponse.php
    └── LogsActivity.php
```

### Views Structure
```
resources/views/
├── layouts/
│   ├── app.blade.php               # Main layout with sidebar
│   └── partials/
│       ├── _sidebar.blade.php      # ← Modified multiple times
│       └── _header.blade.php
├── modules/
│   ├── academics/                  # Classes, sections, subjects, timetable, years
│   ├── attendance/                 # index, monthly_report, leaves, qr, biometric
│   ├── fees/
│   │   ├── master/index.blade.php
│   │   ├── types/index.blade.php
│   │   ├── scholarships/index.blade.php
│   │   ├── allocation/create.blade.php
│   │   ├── collection/index.blade.php
│   │   ├── collection/receipt.blade.php
│   │   └── reports/ (pending, daily_collection, defaulters)
│   ├── student/                    # index, create, show, id_card, promotion
│   ├── dashboard/
│   └── settings/
```

---

## ✅ MODULES — What's Built & Working

### 1. 🎓 Academic Management — `/academics/*`
| Feature | Route | Status |
|---------|-------|--------|
| Classes CRUD | `school.academics.classes.*` | ✅ Done |
| Sections CRUD | `school.academics.sections.*` | ✅ Done |
| Subjects CRUD + Class Assign | `school.academics.subjects.*` | ✅ Done |
| Timetable | `school.academics.timetable.*` | ✅ Done |
| Academic Years + Activate/Archive | `school.academics.years.*` | ✅ Done |

### 2. 👨‍🎓 Student Management — `/students/*`
| Feature | Route | Status |
|---------|-------|--------|
| Student List (filter by class/section) | `students.index` | ✅ Done |
| New Admission (5-tab wizard) | `students.create` | ✅ Done |
| Student Profile (6 tabs) | `students.show` | ✅ Done |
| Student Edit | `students.edit` | ✅ Done |
| Document Upload | `students.upload_document` | ✅ Done |
| Promotion | `students.promote` | ✅ Done |
| Bulk Promotion Page | `students.promotion` | ✅ Done |
| ID Card Generator | `students.id_card` | ✅ Done |
| Sections API | `students.sections_by_class` | ✅ Done |

### 3. 📅 Attendance System — `/attendance/*`
| Feature | Route | Status |
|---------|-------|--------|
| Daily Attendance | `attendance.index` | ✅ Done |
| Save Attendance | `attendance.save` | ✅ Done |
| Monthly Report | `attendance.report` | ✅ Done |
| Leave Applications | `attendance.leaves` | ✅ Done |
| Approve/Reject Leave | `attendance.leaves.approve/reject` | ✅ Done |
| QR Scanner Page | `attendance.qr` | ✅ Done |
| QR Scan API | `attendance.qr.scan` | ✅ Done |
| Biometric Integration Page | `attendance.biometric` | ✅ Done |
| Biometric Webhook API | `attendance.biometric.webhook` | ✅ Done |
| SMS Alerts to Parents | `attendance.sms_alerts` | ✅ Done (stubbed) |

### 4. 💰 Fee Management — `/fees/*`
| Feature | Route | Status |
|---------|-------|--------|
| Fee Structure CRUD | `fees.structures.*` | ✅ Done |
| Fee Types + GST | `fees.types.*` | ✅ Done |
| Scholarships | `fees.scholarships.*` | ✅ Done |
| Assign Fees (bulk) | `fees.allocations.*` | ✅ Done |
| Fee Collection | `fees.collections.index` | ✅ Done |
| Cash/Cheque/UPI/Online | `fees.collections.store` | ✅ Done |
| Auto Fine Calculation | built-in | ✅ Done |
| Auto GST Calculation | built-in | ✅ Done |
| Receipt Generator | `fees.collections.receipt` | ✅ Done |
| Pending Fees Report | `fees.reports.pending` | ✅ Done |
| Daily Collection Report | `fees.reports.daily` | ✅ Done |
| Defaulters List | `fees.reports.defaulters` | ✅ Done |

### 5. 📊 Examinations — `/exams/*`
| Feature | Status |
|---------|--------|
| Exam list | ✅ Basic |
| Marks Entry | ✅ Basic |
| Grading Scale | ✅ Basic |

### 6. ⚙️ School Settings — `/settings/*`
| Feature | Status |
|---------|--------|
| School Profile (name, logo, address) | ✅ Done |
| SMTP Email settings | ✅ Done |
| SMS Gateway settings | ✅ Done |
| Fee/GST settings | ✅ Done |

---

## ❌ MODULES — NOT YET BUILT (Next to implement)

| # | Module | Key Features |
|---|--------|-------------|
| 6 | **Examination System** (full) | Exam types, marks entry bulk, grade system, result publish, report card PDF, CBSE format |
| 7 | **Homework & Assignment** | Upload, file attachment, submission tracking, late logic |
| 8 | **HR & Staff Management** | Staff profile, salary structure, payroll, attendance, leave approval |
| 9 | **Communication System** | SMS broadcast, email broadcast, WhatsApp integration, push notifications |
| 10 | **Library Management** | Book entry, barcode, issue/return, fine |
| 11 | **Transport Management** | Route, vehicle, driver profile, GPS (future), route-student mapping |
| 12 | **Hostel Management** | Room allocation, mess fees, attendance, visitor log |
| 13 | **Inventory Management** | Stock entry, issue register, low stock alert, purchase |
| 14 | **Event & Calendar** | Holiday list, annual calendar, event photos, notice board |
| 15 | **Multi-Language** | Hindi/English/Regional, RTL, label translation |
| 16 | **Reports & Analytics** | Academic performance, fee analytics, attendance trends |

---

## 🗄️ Database — Key Tables

```sql
-- Core
users                    -- school admins, teachers, staff
schools                  -- tenant records (school_id is the tenant key)
academic_years           -- with is_active flag

-- Academics
classes                  -- SchoolClass model (not "school_classes")
sections                 -- belongs to class, has teacher_id
subjects                 -- with class assignments
periods                  -- timetable periods
timetables               -- period x day x class x subject x teacher

-- Students
students                 -- with UDISE, disability, medical, photo, parent_id
student_documents        -- multiple docs per student
student_promotions       -- from/to year + status
parents                  -- father/mother names, phones, occupation

-- Attendance
attendances              -- student+date unique, status (present/absent/late/half_day)
                         -- + class_id, section_id, source (manual/qr/biometric), check_in_time
leave_applications       -- from_date, to_date, reason, status (pending/approved/rejected)
attendance_logs          -- raw biometric/QR scan logs

-- Fees
fee_groups               -- grouping (e.g. Term 1)
fee_types                -- type (Tuition, Transport) + is_gst_applicable, gst_percentage
fee_masters              -- amount, due_date, fine_type, fine_amount, fine_grace_period
fee_allocations          -- student + master + scholarship + class/section + status (pending/partial/paid)
fee_payments             -- receipt_number, amount, fine_amount, gst_amount, payment_mode, cheque details
scholarships             -- fixed/percentage discounts
```

---

## 🔧 Important Commands

```powershell
# Run dev server (LAN visible)
c:\xampp\php\php.exe artisan serve --host=0.0.0.0 --port=8000

# Clear all caches
c:\xampp\php\php.exe artisan config:clear
c:\xampp\php\php.exe artisan route:clear
c:\xampp\php\php.exe artisan view:clear

# Run migrations
c:\xampp\php\php.exe artisan migrate

# Rollback latest migration
c:\xampp\php\php.exe artisan migrate:rollback

# Run seeders
c:\xampp\php\php.exe artisan db:seed
```

---

## 📋 Coding Conventions

| Convention | Detail |
|-----------|--------|
| **IDs** | UUID everywhere (`HasUuids`) |
| **Tenancy** | All models auto-scope by `school_id` via `HasTenancy` trait |
| **Models** | `app/Models/` for shared models, `app/Modules/X/Domain/Models/` for module models |
| **Views** | Always `@extends('layouts.app')`, use Bootstrap 5 + project CSS classes |
| **Auth** | `auth()->id()`, `auth()->user()`, `session('school_id')` for tenant |
| **Route names** | `module.resource.action` pattern (e.g. `fees.structures.index`) |
| **Flash messages** | `session('success')` and `session('error')` |
| **Soft Deletes** | Enabled on all major models |
| **Relationships** | SchoolClass model name = `SchoolClass` (not `Class`, reserved PHP keyword) |
| **School Classes table** | DB table = `classes`, model = `SchoolClass` at `App\Modules\Academics\Domain\Models\SchoolClass` |

---

## ⚠️ Known Gotchas

1. **`SchoolClass` model** is at `App\Modules\Academics\Domain\Models\SchoolClass` (NOT `App\Models\SchoolClass`). Table name = `classes`.
2. **`Section` model** is at `App\Modules\Academics\Domain\Models\Section`. Table = `sections`.
3. **`AcademicYear`** is at `App\Modules\Academics\Domain\Models\AcademicYear`.
4. **`AcademicService`** is at `App\Modules\Academics\Domain\Services\AcademicService.php` — use it to get all classes, sections, years.
5. **Single `getAllSections()` method** in `AcademicService` — do NOT add another one (duplicate caused FatalError before).
6. **Payment `total_amount`** column is `storedAs('amount + fine_amount + gst_amount')` — don't set it manually.
7. **Attendance `check_in_time`** column was added in migration `2026_02_23_150001` — make sure that migration is run before using it.
8. **OTP/2FA** — Not yet implemented.
9. **SMS** — Stubbed in controller (`\Log::info(...)`) — integrate MSG91/Twilio by editing `AttendanceController::sendSmsAlerts()`.

---

## 🧩 How to Ask Me to Build a New Module

Use this template when starting a new chat:

```
I'm building a Laravel 12 School ERP SaaS. Here is my PROJECT_CONTEXT.md:
[paste this file]

Now build: [MODULE NAME]

Features I need:
- [list features]
```

---
*Last updated: 2026-02-23 | Generated from active codebase at e:\laravel\SCHOOL-ERP-SAAS-SYSTEM*

---

## 👑 SUPER ADMIN PANEL — Full Context

> **Login:** `superadmin@schoolerp.com` / `password`
> **URL:** `http://10.138.227.145:8000/superadmin/dashboard`
> **Route File:** `routes/web_superadmin.php`
> **Middleware:** `auth + role:super-admin + VerifyCentralDomain`
> **Route prefix:** `superadmin.*`
> **View prefix:** `superadmin.*` (at `resources/views/superadmin/`)

---

### 🏗️ Super Admin Module Structure

```
app/Modules/SuperAdmin/
├── Application/
│   ├── DTOs/StoreSchoolData.php           # DTO for creating a new school
│   ├── Jobs/ProvisionTenantDatabaseJob.php # Queued job: DB setup for new school
│   └── Services/SchoolCreatorService.php  # Orchestrates new school creation + tenant
├── Presentation/Controllers/Web/
│   ├── DashboardController.php            # Control tower metrics + charts
│   ├── SchoolController.php               # School CRUD + impersonation + status
│   ├── PlanController.php                 # Subscription plan CRUD
│   ├── SubscriptionController.php         # Active subscription management
│   ├── CouponController.php               # Discount coupons CRUD
│   ├── InvoiceController.php              # Billing invoices + mark-paid + download
│   ├── ModuleController.php               # Global module toggle (on/off per school)
│   ├── StaffController.php                # Super admin staff / role management
│   └── ImpersonationController.php        # Login as school admin (impersonate)
├── Repositories/                           # CouponRepository, InvoiceRepository, etc.
├── Services/
│   ├── BillingService.php
│   ├── ModuleService.php
│   ├── PlanService.php
│   ├── SubscriptionService.php
│   └── SuperAdminService.php
└── Requests/                               # StoreSchoolRequest, StorePlanRequest, etc.
```

---

### ✅ Super Admin — Built Features & Routes

#### 1. 📊 Dashboard — `/superadmin/dashboard`
Route name: `superadmin.dashboard.index`

**Widget Metrics (real data):**
| Metric | Source |
|--------|--------|
| Total Schools | `School::count()` |
| Active Subscriptions | `School::where('status','active')` |
| Trial Schools | `School::where('status','trial')` |
| Monthly Revenue | sum of active plan prices |
| Plans Expiring in 30 Days | from subscriptions table |
| Failed Queue Jobs | `failed_jobs` table count |

**Charts:**
| Chart | Type |
|-------|------|
| Revenue Growth | Line (6 months) |
| School Growth | Bar (6 months) |
| Plan Distribution | Pie |
| Active vs Inactive vs Trial | Pie |
| Payment Gateway Performance | Bar (Razorpay / Stripe / Manual) |

---

#### 2. 🏫 School Management — `/superadmin/schools/*`
Route prefix: `superadmin.schools.*`

| Route | Method | Action |
|-------|--------|--------|
| `superadmin.schools.index` | GET | List all schools (search/filter by status/plan/city/state) |
| `superadmin.schools.create` | GET | New school form (with plan selector) |
| `superadmin.schools.store` | POST | Create school → `SchoolCreatorService` → provisions DB |
| `superadmin.schools.show` | GET | School detail view (domains, plan, status) |
| `superadmin.schools.edit` | GET | Edit school + assign modules |
| `superadmin.schools.update` | PUT | Update name/status/plan/module assignments |
| `superadmin.schools.destroy` | DELETE | Delete/suspend school |
| `superadmin.schools.status` | GET | Bulk status control page |
| `superadmin.schools.status.update` | POST | Bulk update status (active/inactive/trial/suspended) |
| `superadmin.schools.impersonate` | POST | Login as school admin |

**School statuses:** `active`, `inactive`, `trial`, `suspended`

**School Creation Flow:**
1. Form submitted → `SchoolCreatorService::execute(StoreSchoolData)`
2. Creates `School` record + auto-generates slug/subdomain
3. Creates tenant record + provisions schema/DB via `ProvisionTenantDatabaseJob`

**Views:**
- `superadmin/schools/index.blade.php` — table with filters
- `superadmin/schools/create.blade.php` — new school form
- `superadmin/schools/show.blade.php` — detail view
- `superadmin/schools/edit.blade.php` — edit + module assignment
- `superadmin/schools/status.blade.php` — bulk status control

---

#### 3. 💳 Subscription Plans — `/superadmin/plans/*`
Route prefix: `superadmin.plans.*` (full resource)

**Plans table fields:** `name`, `slug`, `price`, `billing_cycle` (monthly/yearly), `features` (JSON), `is_active`

**Views:** `plans/index`, `plans/create`, `plans/edit`

---

#### 4. 📋 Subscriptions — `/superadmin/subscriptions/*`
Route: `superadmin.subscriptions.*` (index, show, update only)

Manages which school is on which plan, start/end dates, status.

**Views:** `subscriptions/index`, `subscriptions/show`

---

#### 5. 🎟️ Coupons — `/superadmin/coupons/*`
Route: `superadmin.coupons.*` (CRUD, no show)

Discount coupons (code, % or fixed discount, expiry, usage limit).

**Views:** `coupons/index`, `coupons/create`, `coupons/edit`

---

#### 6. 🧾 Invoices & Billing — `/superadmin/invoices/*`
Route prefix: `superadmin.invoices.*`

| Route | Action |
|-------|--------|
| `superadmin.invoices.index` | List all invoices |
| `superadmin.invoices.show` | View invoice detail |
| `superadmin.invoices.mark-paid` | POST — mark invoice as paid |
| `superadmin.invoices.download` | GET — download PDF invoice |

**Views:** `invoices/index`, `invoices/show`

---

#### 7. 🧩 Module Management — `/superadmin/modules/*`
Route: `superadmin.modules.*` (index + edit/update only)

Control which add-on modules (Hostel, Library, Transport, etc.) are active globally or per school.

`App\Models\Module` — `status` (active/inactive), assign to school via `school_modules` pivot.

**Views:** `modules/index`, `modules/edit`

---

#### 8. 👥 Staff / Roles — `/superadmin/staff/*`
Route: `superadmin.staff.*` (full resource)

Manage internal super admin team members (not school staff). Assign Spatie roles to staff users.

**Views:** `roles/staff/index`, `roles/staff/create`, `roles/staff/edit`

---

#### 9. 🔐 Impersonation
Route: `superadmin.schools.impersonate` (POST)
Controller: `ImpersonationController::impersonate()`

Allows super admin to log in as any school's admin for support/debugging.
Exit route: `impersonate.stop` (POST, visible in school admin bar)

---

### 🔮 Super Admin — Placeholder Routes (UI Skeleton, Not Yet Built)

These routes return a `superadmin/placeholder.blade.php` view with the feature name:

| Route Name | Feature |
|------------|---------|
| `superadmin.modules.store` | Add-on Module Store |
| `superadmin.roles.matrix` | Permission Matrix (Granular RBAC) |
| `superadmin.leads.index` | Sales & CRM |
| `superadmin.tickets.index` | Support Ticket System |
| `superadmin.communication.index` | Global Communication System |
| `superadmin.finance.reports` | Consolidated Financial Reports |
| `superadmin.localization.index` | Localization / Language Settings |
| `superadmin.infrastructure.monitoring` | Server Health Monitoring |
| `superadmin.security.center` | Security Center (2FA, IP Ban, Audit) |
| `superadmin.settings.index` | Global System Config |
| `superadmin.api.webhooks` | API & Webhook Management |
| `superadmin.logs.system` | System Audit Logs |
| `superadmin.developer.tools` | Developer Tools |

---

### 🗄️ Super Admin — Database Tables

```sql
-- SaaS Control tables (no school_id scope, global)
schools              -- id, name, slug, udise_code, status, plan_id, address (JSON), logo
plans                -- id, name, slug, price, billing_cycle, features (JSON), is_active
subscriptions        -- id, school_id, plan_id, status, start_date, end_date
coupons              -- id, code, type, value, max_uses, used_count, expires_at
invoices             -- id, school_id, amount, status (paid/unpaid), pdf_path
modules              -- id, name, slug, status (active/inactive)
school_modules       -- pivot: school_id + module_id (which school has which module)
failed_jobs          -- Laravel default — queue job failures
tenants              -- stancl/tenancy tenant records
domains              -- stancl/tenancy domain records
```

---

### ⚠️ Super Admin — Known Gotchas

1. **Route file:** `routes/web_superadmin.php` — separate from `web.php`. Loaded via `RouteServiceProvider`.
2. **Middleware:** `VerifyCentralDomain` — super admin routes only work on the main domain, NOT tenant subdomains.
3. **School model** is at `App\Models\School` (global, no tenancy scope).
4. **`SchoolCreatorService`** creates both the `schools` record and the `Tenant` record (stancl/tenancy). If either fails, the whole process fails.
5. **Impersonation:** After `impersonate()`, the session switches to the school admin context. `stopImpersonating()` restores super admin.
6. **Modules pivot:** To check if a school has a module: `$school->modules()->where('slug', 'library')->exists()`.
7. **`plans.price` stored in paise (100 = ₹1)** — divide by 100 for display.
8. **`SchoolController::update()`** does NOT update the school's UDISE or admin email — those are immutable after creation by design.

---

## 🌐 API Routes — Full Reference

### API Files
| File | Prefix | Auth |
|------|--------|------|
| `routes/api.php` | `/api` | public + sanctum |
| `routes/api_v1.php` | `/api/v1` | public + sanctum |
| `routes/api_superadmin.php` | `/api/superadmin` | sanctum + role:super-admin + VerifyCentralDomain |

### API V1 — `/api/v1/*` (Sanctum token auth)

#### Public (No Auth)
| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/v1/login` | POST | Get Sanctum token |
| `/api/v1/forgot-password` | POST | Send password reset email |

#### Protected (`auth:sanctum`)
| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/v1/user` | GET | Authenticated user info |
| `/api/v1/logout` | POST | Invalidate token |
| `/api/v1/schools` | GET/POST/PUT/DELETE | School CRUD (super admin only) |
| `/api/v1/students` | GET/POST/PUT/DELETE | Student API resource |
| `/api/v1/staff` | GET/POST/PUT/DELETE | Staff API resource |
| `/api/v1/academics/classes` | GET/POST/DELETE | Classes API |
| `/api/v1/academics/sections` | GET/POST/DELETE | Sections API |

#### Feature-Gated (`middleware: tenant.feature:fees`)
| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/v1/fees/payments` | POST | Record a payment (fee module must be enabled for school) |
| `/api/v1/fees/payments/student/{id}` | GET | Payment history for a student |

#### Super Admin API — `/api/superadmin/*`
| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/superadmin/health` | GET | API health check |
| `/api/superadmin/dashboard/metrics` | GET | Dashboard widget numbers |
| `/api/superadmin/dashboard/charts` | GET | Chart data (revenue, growth) |
| `/api/superadmin/schools` | GET/POST/PUT/DELETE | School management API |

#### Special (No CSRF)
| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/attendance/biometric` | POST | Biometric device webhook — no CSRF, no auth |

---

## 🔐 Roles & Permissions (Spatie)

**Package:** `spatie/laravel-permission`

### Roles in the System
| Role | Guard | Who |
|------|-------|-----|
| `super-admin` | web | Platform-level superadmin (sees `/superadmin/*`) |
| `school-admin` | web | School owner/principal (sees `/dashboard`) |
| `teacher` | web | Class teacher (limited access) |
| `accountant` | web | Can access fee module only |
| `clerk` | web | Can access student records only |

### How to check role/permission in code
```php
// Check role
auth()->user()->hasRole('super-admin');
auth()->user()->hasRole('school-admin');

// Check permission
auth()->user()->can('manage-students');

// In Blade
@role('super-admin') ... @endrole
@can('manage-fees') ... @endcan
```

### How to assign role (in controller/seeder)
```php
$user->assignRole('school-admin');
$user->givePermissionTo('manage-students');
```

### Route-level protection
```php
// Already applied in web_superadmin.php:
Route::middleware(['auth', 'role:super-admin', VerifyCentralDomain::class])
```

---

## ⚙️ .env — Important Environment Variables

```env
# App
APP_NAME="School ERP SaaS"
APP_ENV=local
APP_KEY=base64:...
APP_URL=http://10.138.227.145:8000

# Database (MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_erp_saas
DB_USERNAME=root
DB_PASSWORD=

# Session / Cache
SESSION_DRIVER=database
CACHE_DRIVER=file
QUEUE_CONNECTION=database

# Mail (SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@schoolerp.com"

# Tenancy (stancl/tenancy)
TENANCY_DATABASE_AUTO_DELETE=false

# Filesystem
FILESYSTEM_DISK=public
```

---

## 🛠️ How to Add a New Module — Step-by-Step Guide

Follow this exact pattern for every new module (e.g. Library, HR, Transport):

### Step 1 — Create Migration
```powershell
c:\xampp\php\php.exe artisan make:migration create_books_table
# Edit migration → add school_id UUID + other columns
c:\xampp\php\php.exe artisan migrate
```

### Step 2 — Create Model
```php
// app/Models/Book.php  (or app/Modules/Library/Domain/Models/Book.php)
use App\Traits\HasTenancy;       // always
use Illuminate\Database\Eloquent\Concerns\HasUuids;  // always
use Illuminate\Database\Eloquent\SoftDeletes;        // always

protected $fillable = ['school_id', 'title', ...];
```

### Step 3 — Create Controller
```php
// app/Http/Controllers/Tenant/LibraryController.php
// OR  app/Modules/Library/Controllers/LibraryController.php
class LibraryController extends Controller
{
    public function index() { /* get data, return view */ }
    public function store(Request $request) { /* validate, create, redirect->with('success',...) */ }
    // ...
}
```

### Step 4 — Add Routes to `routes/web.php`
```php
// Inside the Route::middleware(['auth', 'verified']) group:
Route::prefix('library')->name('library.')->group(function () {
    $ctrl = \App\Http\Controllers\Tenant\LibraryController::class;
    Route::get('/',         [$ctrl, 'index'])->name('index');
    Route::post('/',        [$ctrl, 'store'])->name('store');
    Route::put('/{id}',     [$ctrl, 'update'])->name('update');
    Route::delete('/{id}',  [$ctrl, 'destroy'])->name('destroy');
});
```

### Step 5 — Create Views
```
resources/views/modules/library/
├── index.blade.php     @extends('layouts.app')
├── create.blade.php
└── show.blade.php
```
- Always use `@extends('layouts.app')`
- Alert messages: `@if(session('success'))` / `@if(session('error'))`
- Use `datatable` class on `<table>` for DataTable auto-init
- Use Bootstrap 5 modal for add/edit forms

### Step 6 — Add to Sidebar
```blade
{{-- In resources/views/layouts/partials/_sidebar.blade.php --}}
<li class="submenu {{ request()->is('library*') ? 'active' : '' }}">
    <a href="#"><i class="fas fa-book"></i> <span>Library</span> <span class="menu-arrow"></span></a>
    <ul>
        <li><a href="{{ route('library.index') }}">Books</a></li>
    </ul>
</li>
```

### Step 7 — Clear Caches
```powershell
c:\xampp\php\php.exe artisan route:clear
c:\xampp\php\php.exe artisan view:clear
c:\xampp\php\php.exe artisan config:clear
```

---

## 📐 Project File Quick Reference

| What you need | Where to find it |
|---------------|------------------|
| Main layout | `resources/views/layouts/app.blade.php` |
| Sidebar nav | `resources/views/layouts/partials/_sidebar.blade.php` |
| School routes | `routes/web.php` |
| Super admin routes | `routes/web_superadmin.php` |
| API routes (v1) | `routes/api_v1.php` |
| API routes (super) | `routes/api_superadmin.php` |
| Student model | `app/Models/Student.php` |
| School model | `app/Models/School.php` |
| SchoolClass | `app/Modules/Academics/Domain/Models/SchoolClass.php` |
| Section | `app/Modules/Academics/Domain/Models/Section.php` |
| AcademicYear | `app/Modules/Academics/Domain/Models/AcademicYear.php` |
| AcademicService | `app/Modules/Academics/Domain/Services/AcademicService.php` |
| FeeController | `app/Modules/Fees/Controllers/FeeController.php` |
| AttendanceController | `app/Http/Controllers/Tenant/AttendanceController.php` |
| HasTenancy trait | `app/Traits/HasTenancy.php` |
| Settings controller | `app/Modules/School/Controllers/SettingsController.php` |
| SuperAdmin dashboard | `app/Modules/SuperAdmin/Presentation/Controllers/Web/DashboardController.php` |
| School creation service | `app/Modules/SuperAdmin/Application/Services/SchoolCreatorService.php` |
| Migrations folder | `database/migrations/` |
| Seeders | `database/seeders/` |

---

*Last updated: 2026-02-23 | Laravel 12 | Generated from active codebase at e:\laravel\SCHOOL-ERP-SAAS-SYSTEM*
