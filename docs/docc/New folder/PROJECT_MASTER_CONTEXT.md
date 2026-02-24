🏫 PROJECT_MASTER_CONTEXT
SHIKSHA ERP – INDIA FOCUSED SCHOOL SAAS PLATFORM

Version 4.0 – Enterprise Blueprint

1️⃣ EXECUTIVE VISION
Mission

Digitally transform Indian schools through a scalable, secure, automated, multilingual SaaS ERP platform.

Vision

Become a foundational operating system for schools across India and emerging markets.

Core Philosophy

Backend-first strength

Modular growth

Automation-heavy workflows

Strict data isolation

Subscription-driven monetization

Compliance-ready architecture

2️⃣ BUSINESS ARCHITECTURE
2.1 Target Market
Segment A – Small Private Schools

300–800 students

Segment B – Mid-Sized Schools

800–2500 students

Segment C – Multi-Branch Institutions
Segment D – Rural & Tier 3 schools
2.2 Revenue Model
Core Revenue

Monthly subscription

Annual discounted plan

Variable Revenue

Per student pricing slab

SMS recharge packs

Add-on modules

White label branding

Custom integration projects

Future Revenue

AI analytics premium

Marketplace apps

API monetization

2.3 Competitive Landscape

Teachmint

Entab

Fedena

MyClassboard

Differentiation Strategy

✔ Strong fee automation
✔ Modular subscription enforcement
✔ Multi-language architecture
✔ Indian compliance ready
✔ Clean future-ready frontend

3️⃣ SYSTEM ARCHITECTURE OVERVIEW
Layered Design
Layer 1 → Core Engines
Layer 2 → Super Admin (Platform Owner)
Layer 3 → School Admin (Tenant)
Layer 4 → Role-Based User Panels
Layer 5 → API Layer
Layer 6 → Mobile Apps
Layer 7 → Analytics Engine
Layer 8 → Marketplace Extension Layer

Architecture Type:

Modular Monolith

Domain-Driven Design

Event-driven internal communication

API-first future

4️⃣ CORE ENGINES (BACKBONE)
4.1 Multi-Tenant Engine

Model:
Single database
Column-based tenant_id isolation

Mandatory Rules:

Every table contains tenant_id

Indexed tenant_id

Global scope enforced

No direct DB access in domain layer

Tenant Resolution Flow:

Request → Identify School Domain → Resolve Tenant → Bind Context → Apply Scope → Execute

4.2 Subscription Engine

Plan Defines:

max_students

max_staff

storage_limit

sms_limit

module_access

branch_limit

Components:

plans

plan_features

subscriptions

usage_counters

add_ons

Enforcement:

Middleware validation

Feature gate checks

Usage counter service

Expiry cron job

4.3 Billing Engine

Features:

GST calculation

Invoice lifecycle

Payment webhook verification

Refund handling

Revenue analytics

Security:

Webhook signature verification

Idempotency check

Payment log retention

4.4 Role & Permission Engine

Role templates

Dynamic permissions

Module-scoped access

Policy-based authorization

School-level overrides

Estimated:
300+ granular permissions

4.5 Automation Engine

Categories:

Scheduled Jobs

Event-triggered jobs

Delayed jobs

Recurring workflows

Examples:

Fee reminder T-5

Late fine increment

Subscription expiry suspension

Attendance alerts

Result publish notification

4.6 Security Engine

Layers:

Authentication (Sanctum / JWT)

Authorization (Policies)

Tenant isolation

Audit trail logging

Rate limiting

Brute force protection

Sensitive field encryption

MFA for Super Admin

Encrypted Fields:

Aadhaar

Salary data

Bank account details

5️⃣ SCHOOL ERP DOMAINS
5.1 Academic Domain

Sessions

Classes

Sections

Subjects

Timetable

Class teacher mapping

5.2 Student Domain

Admission workflow

Guardian mapping

Document storage

Attendance logging

Promotion engine

Transfer certificate

ID card generation

Edge Cases:

Mid-session join

Class change mid-year

Fee carry forward

5.3 Fee Domain (Critical Revenue Domain)

Fee structures

Installments

Concessions

Scholarships

Partial payments

Advance payments

Refund system

Fine recalculation

Due aging reports

Complexity:

Highest transactional load
Requires indexing and optimization

5.4 Examination Domain

Exam creation

Subject mapping

Internal + practical marks

Grade rule engine

Weighted calculations

Result publish log

PDF report generation

5.5 HR & Payroll Domain

Staff profiles

Leave system

Attendance

Salary components

Payroll runs

Salary slips

Compliance:

PF %

ESI %

TDS slab

5.6 Library Domain

Book inventory

Issue/Return tracking

Fine automation

5.7 Transport Domain

Route management

Vehicle mapping

Student allocation

Transport fee linking

5.8 Communication Domain

SMS integration

Email notifications

Notice board

Homework alerts

Parent messaging

6️⃣ MULTI-LANGUAGE & LOCALIZATION

Supported Levels:

UI translation

Dynamic content translation

Academic content translation

Language Hierarchy:

User Language → School Default → System Default

Supports:

English

Hindi

Regional languages

Future RTL (Arabic)

Caching required for performance.

7️⃣ NON-FUNCTIONAL REQUIREMENTS
Performance

<300ms API average

Redis caching

Indexed reporting queries

Background report generation

Scalability

Target:

1000+ schools

5 lakh+ students

1M+ monthly transactions

Design for:

Horizontal scaling

Queue worker scaling

Read replica DB future

Reliability

99% uptime

Daily DB backup

Weekly offsite backup

Restore testing quarterly

Logging & Monitoring

Log Categories:

Application logs

Payment logs

Cron logs

API logs

Tenant activity logs

Monitoring:

CPU

Memory

Queue backlog

DB slow queries

8️⃣ API ARCHITECTURE

Versioned endpoints:

/api/v1/

Principles:

Role-based middleware

Tenant validation

Rate limiting

Standardized response format

Token-based authentication

Future:
Public partner APIs

9️⃣ INFRASTRUCTURE STRATEGY

Phase 1:

VPS

MySQL

Redis

Supervisor

Phase 2:

Docker

CI/CD

Load balancer

Object storage

Phase 3:

Auto-scaling

Read replicas

Central logging server

🔟 TESTING STRATEGY

Mandatory:

Tenant isolation tests

Subscription limit tests

Permission enforcement tests

Payment webhook tests

Fine calculation tests

Payroll accuracy tests

CI/CD integration required.

1️⃣1️⃣ DATA GOVERNANCE & LEGAL

Data owned by school

Data export feature

Privacy compliance framework

Account deletion workflow

Consent tracking

1️⃣2️⃣ SUPPORT & OPERATIONS

Ticketing system

SLA categorization

Escalation matrix

Support logs per tenant

Usage analytics dashboard

1️⃣3️⃣ ANALYTICS & AI ROADMAP

Future Modules:

Dropout prediction

Fee default scoring

Attendance heatmap

Revenue forecasting

Requires separate analytics DB.

1️⃣4️⃣ KPIs

Monthly Recurring Revenue

Customer retention

Churn rate

Avg revenue per school

Uptime %

Support resolution time

1️⃣5️⃣ RISK FRAMEWORK
Risk	Mitigation
Scope creep	Phase freeze
DB design flaw	ER diagram approval
Data leak	Strict tenant isolation
Performance crash	Index + cache
Overengineering	MVP discipline🏫 PROJECT_MASTER_CONTEXT
SHIKSHA ERP – INDIA FOCUSED SCHOOL SAAS PLATFORM

Version 4.0 – Enterprise Blueprint

1️⃣ EXECUTIVE VISION
Mission

Digitally transform Indian schools through a scalable, secure, automated, multilingual SaaS ERP platform.

Vision

Become a foundational operating system for schools across India and emerging markets.

Core Philosophy

Backend-first strength

Modular growth

Automation-heavy workflows

Strict data isolation

Subscription-driven monetization

Compliance-ready architecture

2️⃣ BUSINESS ARCHITECTURE
2.1 Target Market
Segment A – Small Private Schools

300–800 students

Segment B – Mid-Sized Schools

800–2500 students

Segment C – Multi-Branch Institutions
Segment D – Rural & Tier 3 schools
2.2 Revenue Model
Core Revenue

Monthly subscription

Annual discounted plan

Variable Revenue

Per student pricing slab

SMS recharge packs

Add-on modules

White label branding

Custom integration projects

Future Revenue

AI analytics premium

Marketplace apps

API monetization

2.3 Competitive Landscape

Teachmint

Entab

Fedena

MyClassboard

Differentiation Strategy

✔ Strong fee automation
✔ Modular subscription enforcement
✔ Multi-language architecture
✔ Indian compliance ready
✔ Clean future-ready frontend

3️⃣ SYSTEM ARCHITECTURE OVERVIEW
Layered Design
Layer 1 → Core Engines
Layer 2 → Super Admin (Platform Owner)
Layer 3 → School Admin (Tenant)
Layer 4 → Role-Based User Panels
Layer 5 → API Layer
Layer 6 → Mobile Apps
Layer 7 → Analytics Engine
Layer 8 → Marketplace Extension Layer

Architecture Type:

Modular Monolith

Domain-Driven Design

Event-driven internal communication

API-first future

4️⃣ CORE ENGINES (BACKBONE)
4.1 Multi-Tenant Engine

Model:
Single database
Column-based tenant_id isolation

Mandatory Rules:

Every table contains tenant_id

Indexed tenant_id

Global scope enforced

No direct DB access in domain layer

Tenant Resolution Flow:

Request → Identify School Domain → Resolve Tenant → Bind Context → Apply Scope → Execute

4.2 Subscription Engine

Plan Defines:

max_students

max_staff

storage_limit

sms_limit

module_access

branch_limit

Components:

plans

plan_features

subscriptions

usage_counters

add_ons

Enforcement:

Middleware validation

Feature gate checks

Usage counter service

Expiry cron job

4.3 Billing Engine

Features:

GST calculation

Invoice lifecycle

Payment webhook verification

Refund handling

Revenue analytics

Security:

Webhook signature verification

Idempotency check

Payment log retention

4.4 Role & Permission Engine

Role templates

Dynamic permissions

Module-scoped access

Policy-based authorization

School-level overrides

Estimated:
300+ granular permissions

4.5 Automation Engine

Categories:

Scheduled Jobs

Event-triggered jobs

Delayed jobs

Recurring workflows

Examples:

Fee reminder T-5

Late fine increment

Subscription expiry suspension

Attendance alerts

Result publish notification

4.6 Security Engine

Layers:

Authentication (Sanctum / JWT)

Authorization (Policies)

Tenant isolation

Audit trail logging

Rate limiting

Brute force protection

Sensitive field encryption

MFA for Super Admin

Encrypted Fields:

Aadhaar

Salary data

Bank account details

5️⃣ SCHOOL ERP DOMAINS
5.1 Academic Domain

Sessions

Classes

Sections

Subjects

Timetable

Class teacher mapping

5.2 Student Domain

Admission workflow

Guardian mapping

Document storage

Attendance logging

Promotion engine

Transfer certificate

ID card generation

Edge Cases:

Mid-session join

Class change mid-year

Fee carry forward

5.3 Fee Domain (Critical Revenue Domain)

Fee structures

Installments

Concessions

Scholarships

Partial payments

Advance payments

Refund system

Fine recalculation

Due aging reports

Complexity:

Highest transactional load
Requires indexing and optimization

5.4 Examination Domain

Exam creation

Subject mapping

Internal + practical marks

Grade rule engine

Weighted calculations

Result publish log

PDF report generation

5.5 HR & Payroll Domain

Staff profiles

Leave system

Attendance

Salary components

Payroll runs

Salary slips

Compliance:

PF %

ESI %

TDS slab

5.6 Library Domain

Book inventory

Issue/Return tracking

Fine automation

5.7 Transport Domain

Route management

Vehicle mapping

Student allocation

Transport fee linking

5.8 Communication Domain

SMS integration

Email notifications

Notice board

Homework alerts

Parent messaging

6️⃣ MULTI-LANGUAGE & LOCALIZATION

Supported Levels:

UI translation

Dynamic content translation

Academic content translation

Language Hierarchy:

User Language → School Default → System Default

Supports:

English

Hindi

Regional languages

Future RTL (Arabic)

Caching required for performance.

7️⃣ NON-FUNCTIONAL REQUIREMENTS
Performance

<300ms API average

Redis caching

Indexed reporting queries

Background report generation

Scalability

Target:

1000+ schools

5 lakh+ students

1M+ monthly transactions

Design for:

Horizontal scaling

Queue worker scaling

Read replica DB future

Reliability

99% uptime

Daily DB backup

Weekly offsite backup

Restore testing quarterly

Logging & Monitoring

Log Categories:

Application logs

Payment logs

Cron logs

API logs

Tenant activity logs

Monitoring:

CPU

Memory

Queue backlog

DB slow queries

8️⃣ API ARCHITECTURE

Versioned endpoints:

/api/v1/

Principles:

Role-based middleware

Tenant validation

Rate limiting

Standardized response format

Token-based authentication

Future:
Public partner APIs

9️⃣ INFRASTRUCTURE STRATEGY

Phase 1:

VPS

MySQL

Redis

Supervisor

Phase 2:

Docker

CI/CD

Load balancer

Object storage

Phase 3:

Auto-scaling

Read replicas

Central logging server

🔟 TESTING STRATEGY

Mandatory:

Tenant isolation tests

Subscription limit tests

Permission enforcement tests

Payment webhook tests

Fine calculation tests

Payroll accuracy tests

CI/CD integration required.

1️⃣1️⃣ DATA GOVERNANCE & LEGAL

Data owned by school

Data export feature

Privacy compliance framework

Account deletion workflow

Consent tracking

1️⃣2️⃣ SUPPORT & OPERATIONS

Ticketing system

SLA categorization

Escalation matrix

Support logs per tenant

Usage analytics dashboard

1️⃣3️⃣ ANALYTICS & AI ROADMAP

Future Modules:

Dropout prediction

Fee default scoring

Attendance heatmap

Revenue forecasting

Requires separate analytics DB.

1️⃣4️⃣ KPIs

Monthly Recurring Revenue

Customer retention

Churn rate

Avg revenue per school

Uptime %

Support resolution time

1️⃣5️⃣ RISK FRAMEWORK
Risk	Mitigation
Scope creep	Phase freeze
DB design flaw	ER diagram approval
Data leak	Strict tenant isolation
Performance crash	Index + cache
Overengineering	MVP discipline