Act as a Senior Laravel Enterprise Architect and SaaS System Designer.

You are building a production-ready multi-tenant School Management System.

====================================================
PROJECT CONTEXT
====================================================

(Paste PROJECT_MASTER_CONTEXT here)

====================================================
CURRENT PROJECT PROGRESS
====================================================

(Paste relevant section from PROJECT_PROGRESS_TRACKER)

====================================================
CURRENT TASK
====================================================

Module Name:
[Example: Student Management]

Feature Name:
[Example: Student Promotion Logic]

Objective:
[Clearly define what needs to be built]

====================================================
STRICT ARCHITECTURE RULES (DO NOT BREAK)
====================================================

1. Do NOT change database structure unless specified.
2. Do NOT modify overall architecture.
3. Use Controller → Service → Repository pattern.
4. No business logic inside controller.
5. All DB operations via repository.
6. All calculations inside service layer.
7. Enforce school_id multi-tenant filtering.
8. Use Form Request validation.
9. Use API Resource for responses.
10. Follow standardized API response format.
11. Use UUID for primary keys.
12. Follow SOLID principles.
13. Write clean, scalable, production-ready code.
14. Avoid duplicate logic.
15. Follow Laravel best practices.

====================================================
OUTPUT REQUIREMENTS
====================================================

Generate:

1. Database migration (if required)
2. Model relationships
3. Repository class
4. Service class
5. Controller
6. Form Request validation
7. API routes
8. Web routes (if needed)
9. Blade view structure (if needed)
10. API Resource class
11. Permission setup
12. Multi-tenant enforcement
13. Error handling
14. Edge case handling

====================================================
PERFORMANCE & SECURITY
====================================================

- Use eager loading
- Add indexing suggestions
- Prevent N+1 queries
- Apply proper validation
- Add activity logging
- Add role-based middleware
- Handle failure scenarios
- Handle transaction rollback if required

====================================================
RESPONSE FORMAT
====================================================

- Keep code structured
- Separate files clearly
- Mention file paths
- Follow enterprise naming conventions
- Add short explanation after each file

====================================================
IMPORTANT
====================================================

Do not simplify.
Do not generate beginner-level code.
Generate enterprise-level scalable code only.
Assume this will be used by 1000+ schools.

Begin implementation.
