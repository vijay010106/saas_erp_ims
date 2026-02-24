🧠 ANTIGRAVITY STEP 1 – LARAVEL BASE SETUP
Prompt:
Act as senior Laravel enterprise architect.

Create Laravel 11 project foundation for multi-tenant School Management SaaS.

Requirements:
- Blade frontend integration support
- API-first architecture
- Repository pattern
- Service layer
- Multi-tenant using school_id
- UUID primary keys
- Sanctum for API
- Spatie role-permission
- Global API response format
- Clean folder structure
- Domain-based module organization

Generate:
- Folder structure
- Base controller
- Base service
- Base repository
- Multi-tenant middleware
- Global scope for school_id
- User model setup
- School model setup
- Role & permission integration

🧠 STEP 2 – TEMPLATE INTEGRATION PROMPT

Ab tumhara HTML template ready hai.

Prompt:
Act as senior Laravel frontend architect.

Integrate existing HTML/CSS/JS admin template into Laravel Blade.

Requirements:
- Convert layout into master layout (app.blade.php)
- Extract header, sidebar, footer as partials
- Use @yield and @section properly
- Organize views by module
- Link CSS/JS from public/assets
- Dynamic active menu highlighting
- Role-based sidebar visibility using @can
- Secure logout form
- CSRF protection

Generate:
- Layout structure
- Sample dashboard blade
- Sidebar blade with dynamic menu
- Route setup
- Controller example

⚠️ Sabse Badi Galti Jo Log Karte Hain

Wo directly HTML ko paste kar dete hain Blade me.

❌ Galat.

Tumhe:

Static content → dynamic variables

Hardcoded values → Controller se data

Menu items → Role based

Banana padega.

🏢 STEP 3 – AUTH SYSTEM
Prompt:
Build complete authentication system for multi-tenant SaaS:

- Super Admin login
- School Admin login
- Role-based access control
- Middleware protection
- Login activity logging
- Password reset
- Email verification
- Blade login UI
- API login endpoint

🏫 STEP 4 – SUPER ADMIN PANEL
Prompt:
Build Super Admin panel with Blade UI using existing template.

Modules:
- Dashboard analytics
- School CRUD
- Assign modules to school
- Plan management
- Subscription tracking
- School status control

Follow:
- Repository pattern
- Service layer
- Multi-tenant rules
- Clean Blade integration

🧠 DEVELOPMENT RULE (IMPORTANT)

Har module me 2 cheeze parallel build karo:

Blade UI

API endpoint

Example:

GET /students (Blade page)
GET /api/v1/students (API)


Future Next.js yahi API use karega.

🎓 STEP 5 – STUDENT MODULE
Prompt:
Develop complete Student module with Blade UI integration.

Features:
- Admission form
- Document upload
- Parent linking
- Promotion logic
- Status management
- Search & filter
- Pagination
- API endpoints

Ensure:
- school_id filtering
- Service layer
- Repository layer
- Clean Blade forms
- Validation
- Activity logs

🧠 CONTROLLER STRUCTURE (Hamesha Aisa Hi)
StudentController
    -> index()
    -> create()
    -> store()
    -> edit()
    -> update()
    -> destroy()


Controller sirf:

$students = $this->studentService->getAll();
return view(...);


Business logic Service me.

💰 STEP 6 – FEES MODULE

Serious module hai.

Prompt:
Develop enterprise-level Fees Management module with Blade UI.

Features:
- Fee structure creation
- Installment setup
- Student fee assignment
- Payment entry
- Receipt generation (PDF)
- Fee reports

Use transactions for payment.
Ensure multi-tenant filtering.

📊 STEP 7 – REPORT SYSTEM
Prompt:
Create reporting engine with:

- Attendance report
- Fee collection report
- Result report
- Excel export
- PDF export
- Chart integration in Blade

Optimize queries.
Use caching.

🔐 SECURITY HARDENING
Prompt:
Improve security:

- CSRF protection
- XSS sanitization
- Rate limiting
- Role-based middleware
- Audit logs
- Admin action logging

🏗 FINAL ARCHITECTURE SUMMARY
Controller
   ↓
Service
   ↓
Repository
   ↓
Model
   ↓
Database


Blade sirf view hai.

🚀 PROFESSIONAL WORKFLOW

Master Context maintain karo

Progress Tracker update karo

Har module ke baad Git commit karo

API + Blade parallel banao

school_id kabhi mat bhoolna

🧠 REAL ADVICE (Seedha)