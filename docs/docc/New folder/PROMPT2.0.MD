🧱 PHASE 0 — PROJECT X-RAY (Reality Check)
🔹 PROMPT 1 — Deep Project Audit
Act as a Senior Laravel SaaS Architect.

Analyze my current Laravel School ERP project.

Goals:
- Convert into enterprise multi-tenant SaaS
- API-first
- Future Next.js frontend
- Scalable to 10,000+ schools

Project details:
(paste folder structure, packages, DB tables, tenancy status, billing status)

Give:
1. Architecture weaknesses
2. Scalability risks
3. Security risks
4. Refactor priority order
5. Anti-patterns found
6. Technical debt list
7. Enterprise upgrade roadmap

✅ Finish audit first.
Don’t build new feature before this.

🧠 PHASE 1 — CLEAN ARCHITECTURE FOUNDATION
🔹 PROMPT 2 — Modular + Clean Architecture Refactor
Refactor my Laravel project into modular Clean Architecture.

Requirements:
- Domain separation
- Service layer
- Repository pattern
- DTO usage
- Thin controllers
- API-first design
- Multi-tenant ready
- Future Next.js ready

Provide:
- Folder structure tree
- Module template structure
- Controller → Service → Repository example
- Rules to avoid technical debt
- Migration steps from my current code

✅ Apply to one module first (Student).
Then replicate pattern.

🏢 PHASE 2 — DOMAIN DRIVEN DESIGN (DDD)
🔹 PROMPT 3 — Domain Breakdown
Break my School ERP into proper Domains and Bounded Contexts using Domain Driven Design.

System includes:
- Academic
- Student
- Finance
- HR
- Communication
- Compliance
- Transport
- Library
- Hostel

Provide:
- Domain map
- Bounded context explanation
- Domain events
- Aggregates
- Entities vs Value objects
- Cross-domain interaction strategy
🏫 PHASE 3 — MULTI-TENANT ENTERPRISE ISOLATION
🔹 PROMPT 4 — Tenancy Architecture
Design enterprise-grade multi-tenancy for my Laravel School SaaS.

Requirements:
- 10,000+ schools
- Data isolation
- Cache isolation
- Queue isolation
- Storage isolation
- Performance optimized

Provide:
- Separate DB vs shared DB comparison
- Recommended approach
- Middleware design
- Tenant identification strategy
- Risk mitigation
💰 PHASE 4 — SAAS BILLING ENGINE
🔹 PROMPT 5 — Subscription & Feature Control System
Design SaaS subscription architecture for my School ERP.

Include:
- Plans
- Feature limits
- Usage tracking
- Middleware feature access
- Grace period
- School suspension
- Razorpay integration
- Invoice generation

Provide:
- DB structure
- Subscription lifecycle flow
- Upgrade/downgrade logic
- Edge cases
🔐 PHASE 5 — ENTERPRISE ROLE & PERMISSION
🔹 PROMPT 6 — Role Matrix Design
Design enterprise-level role and permission matrix for my multi-tenant School ERP.

Roles:
- Super Admin
- School Admin
- Teacher
- Student
- Parent
- Accountant
- HR
- Librarian
- Transport Manager
- Hostel Warden

Provide:
- Module-level permissions
- Feature-level permissions
- Tenant-level restrictions
- Implementation using spatie/laravel-permission
⚡ PHASE 6 — PERFORMANCE & SCALE HARDENING
🔹 PROMPT 7 — Scaling to 1 Million Students
Optimize my Laravel multi-tenant School ERP for high performance.

Target:
- 1 million students
- 10,000 schools

Include:
- Redis strategy
- Caching layers
- Queue jobs
- Horizon config
- DB indexing
- Query optimization
- API rate limiting
- Background processing
📊 PHASE 7 — REPORTING & ANALYTICS ENGINE
🔹 PROMPT 8 — Advanced Reporting Design
Design a Business Intelligence and Reporting Engine for my School ERP.

Include:
- Dynamic report builder
- Fee recovery ratio
- Student growth index
- Teacher efficiency score
- Exam heatmap
- Export (PDF/Excel)
- Query optimization
🌍 PHASE 8 — MULTI-LANGUAGE SYSTEM
🔹 PROMPT 9 — Language Engine
Design a scalable multi-language system for my Laravel SaaS.

Requirements:
- Hindi + English + regional
- RTL support
- JSON translation
- DB translation editor
- Tenant language preference
- Regional format support
📱 PHASE 9 — NEXT.JS PREPARATION
🔹 PROMPT 10 — API Standardization
Prepare my Laravel backend for Next.js frontend.

Ensure:
- Versioned APIs (/api/v1/)
- Standard JSON response format
- Stateless authentication
- DTO usage
- No business logic in controllers
- Proper error handling
- API documentation strategy
🛡 PHASE 10 — SECURITY HARDENING
🔹 PROMPT 11 — Full Security Audit
Perform enterprise-level security audit on my Laravel SaaS ERP.

Check:
- Auth vulnerabilities
- Authorization flaws
- Tenant data leakage
- SQL injection
- Mass assignment
- File upload risks
- API abuse
- Encryption needs

Provide:
- Risk level
- Fix priority
- Code-level solutions
☁ PHASE 11 — DEVOPS & PRODUCTION
🔹 PROMPT 12 — Production Deployment Blueprint
Design production-ready DevOps architecture for my Laravel SaaS ERP.

Include:
- CI/CD
- Auto backup
- Log centralization
- Monitoring
- Error tracking
- Load balancing
- Queue monitoring
- Redis setup
- SSL & security headers
🧠 PHASE 12 — EVENT-DRIVEN AUTOMATION
🔹 PROMPT 13 — Event-Driven Design
Refactor my School ERP to event-driven architecture.

Include:
- Domain events
- Observers
- Queue-based notifications
- Automation flows
- Background jobs
- Cross-module triggers
🔥 GOLDEN ANTI-GRAVITY RULES

No logic in controller

No cross-domain direct calls

Every feature behind permission

Every API versioned

Every tenant isolated

Every heavy process queued

Every critical action logged

Every module independent

🎯 EXECUTION ORDER (STRICT)

Audit

Clean Architecture

Domain Design

Tenancy

Billing

Permission

Performance

Reporting

Multi-language

API standard

Security

DevOps

Event-drivenS