# PROJECT MASTER CONTEXT
--------------------------------------------

PROJECT NAME: School Management System (Multi-Tenant SaaS)

CURRENT STACK:
- Laravel 12 (Full Stack - Web + API)
- Blade Frontend (Temporary)
- MySQL
- Redis (Queue)
- Sanctum (API Auth)
- Spatie Role & Permission

FUTURE PLAN:
- Next.js Admin Panel
- Parent Mobile App
- Teacher Mobile App
- Student Mobile App

--------------------------------------------
ARCHITECTURE PRINCIPLES
--------------------------------------------

1. API-FIRST ARCHITECTURE
- All business logic built for API.
- Blade consumes same services.
- API versioning (v1).

2. MULTI-TENANT STRUCTURE
- Every table contains: school_id
- All queries must filter by school_id
- Global Scope enforced
- Data isolation per school

3. PRIMARY KEYS
- UUID for all main tables

4. COMMON TABLE COLUMNS
- id (uuid)
- school_id (nullable for super admin tables)
- status (active/inactive)
- created_by
- updated_by
- deleted_at (soft delete)
- created_at
- updated_at

5. CLEAN ARCHITECTURE
- Controller → Service → Repository → Model
- No business logic inside controller
- No direct DB query inside controller
- Use Form Request for validation
- Use API Resource for response
- Use standardized API response format

--------------------------------------------
STANDARD API RESPONSE FORMAT
--------------------------------------------

{
    "status": true,
    "message": "Success",
    "data": {}
}

--------------------------------------------
FOLDER STRUCTURE (DOMAIN BASED)
--------------------------------------------

app/
 ├── Domains/
 │   ├── School/
 │   ├── Student/
 │   ├── Teacher/
 │   ├── Academic/
 │   ├── Attendance/
 │   ├── Fees/
 │   ├── Exam/
 │   ├── Communication/
 │
 ├── Services/
 ├── Repositories/
 ├── Helpers/
 ├── Traits/
 ├── Policies/
 ├── Events/
 ├── Listeners/
 ├── Jobs/
 ├── Notifications/

--------------------------------------------
USER ROLES
--------------------------------------------

1. Super Admin (Platform Owner)
2. School Admin
3. Teacher
4. Parent
5. Student

--------------------------------------------
SUPER ADMIN MODULES
--------------------------------------------

- Dashboard
- School Management
- Subscription Plans
- Module Manager
- Payment Tracking
- Email Templates
- SMS Gateway
- Global Settings
- Logs
- Backup Manager

--------------------------------------------
SCHOOL MODULES
--------------------------------------------

Academic:
- Academic Year
- Class
- Section
- Subject
- Timetable

Student:
- Admission
- Promotion
- Document Upload
- ID Card
- Transfer Certificate

Teacher:
- Profile
- Subject Assignment
- Attendance
- Leave

Operations:
- Attendance
- Exam & Results
- Fees Management
- Library
- Transport
- Hostel

Communication:
- Notice Board
- SMS
- Email
- Notifications

Reports:
- Attendance Report
- Fee Report
- Result Report
- Financial Report

--------------------------------------------
SECURITY RULES
--------------------------------------------

- CSRF protection
- XSS sanitization
- Rate limiting
- API throttling
- Password hashing
- Activity logging
- Audit trail
- Role-based middleware
- Module-based access restriction

--------------------------------------------
SUBSCRIPTION LOGIC
--------------------------------------------

- Plan-based module enable/disable
- Student limit per plan
- Storage limit per plan
- Expiry date enforcement
- Auto suspension
- Payment history tracking

--------------------------------------------
PERFORMANCE RULES
--------------------------------------------

- Use eager loading
- Use indexing
- Use caching (Redis)
- Use queues for emails/SMS
- Use chunk processing for large reports

--------------------------------------------
CURRENT PROJECT STATUS
--------------------------------------------

Completed Modules:
- [Write completed modules here]

Current Module In Progress:
- [Write current module here]

Next Planned Module:
- [Write next module here]

--------------------------------------------
IMPORTANT DEVELOPMENT RULES
--------------------------------------------

1. Do not change architecture.
2. Do not remove school_id filtering.
3. Follow repository pattern strictly.
4. Keep API response standardized.
5. Keep project scalable for future Next.js migration.
6. Write production-ready code only.
7. Follow SOLID principles.
8. Maintain clean and readable code.

--------------------------------------------
END OF MASTER CONTEXT
--------------------------------------------
