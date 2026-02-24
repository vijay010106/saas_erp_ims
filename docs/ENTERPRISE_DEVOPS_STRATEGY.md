# Enterprise DevOps & Infrastructure Strategy
### School ERP Multi-Tenant SaaS (Target Scale: 10,000+ Schools)
**Date:** February 2026 | **Prepared By:** Senior SaaS Architect

---

## 🏗️ 1. Stateless Architecture & Load Balancing Setup

To support 10,000 schools and thousands of concurrent requests, a single VPS (like DigitalOcean or Hostinger) will fail. The architecture must be **Stateless and Horizontally Scalable**.

### Minimum Viable AWS Architecture
1. **AWS Application Load Balancer (ALB):** Routes traffic to EC2 instances based on CPU utilization.
2. **Auto-Scaling Group (EC2 / ECS Fargate):** Spins up new Laravel application servers when CPU > 70%.
    * *CRITICAL RULE:* These servers must be **stateless**. No user sessions are saved here. No files are saved here. If a server dies, nothing is lost.
3. **AWS S3 (Simple Storage Service):** All student photos, report cards, and CSV exports must be streamed directly to S3. Update `.env`: `FILESYSTEM_DISK=s3`.
4. **AWS ElastiCache (Redis):** All `SESSION_DRIVER` and `CACHE_DRIVER` must point to a centralized Redis cluster. This ensures if a user logs in on Server A, and the ALB routes their next click to Server B, they are still logged in.

---

## 🚄 2. Server Configuration Tuning (Migrating from PHP-FPM to Octane)

Standard PHP-FPM boots the entire Laravel framework (reading hundreds of files) on *every single request*. At scale, this is devastating to CPU performance.

**Solution: Laravel Octane (FrankenPHP or Swoole)**
* Octane boots the Laravel framework once, stores it in RAM, and feeds requests through the memory.
* **Result:** Route response times drop from `~150ms` down to `~15ms`.
* *Gotcha:* Because the app stays in memory, you must strictly avoid creating singleton memory leaks (e.g., appending to a static array over and over).

---

## ⚙️ 3. Laravel Horizon Configuration Strategy

For an ERP, queues are the lifeblood of the system. If you attempt synchronous logic for billing 10,000 schools, you will encounter `502 Bad Gateway` timeouts constantly.

### The Queue Processing Strategy (Supervisord + Horizon)
Do not use a generic `php artisan queue:work` command. Install `laravel/horizon` and configure Redis worker pools:

**`config/horizon.php` Strategy:**
```php
'environments' => [
    'production' => [
        'supervisor-critical' => [
            'connection' => 'redis',
            'queue' => ['emails', 'sms_otp', 'login_alerts'], // High priority, must send within 5 seconds
            'balance' => 'auto',
            'minProcesses' => 5,
            'maxProcesses' => 20,
            'tries' => 3,
        ],
        'supervisor-heavy' => [
            'connection' => 'redis',
            'queue' => ['generate_invoices', 'compile_report_cards'], // Heavy CPU tasks
            'balance' => 'auto',
            'processes' => 10,
            'timeout' => 300, // Allow 5 minutes before failing
        ],
    ],
],
```
*Why this works:* Even if you queue 500,000 invoices at the end of the month (which consume the `heavy` workers for hours), a parent who requests a password reset will get their email instantly because the `critical` queue has dedicated, unblocked workers.
