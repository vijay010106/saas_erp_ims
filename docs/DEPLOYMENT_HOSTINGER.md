# 🚀 Hostinger Deployment Guide — School ERP SaaS
> **Plan:** Hostinger Business Plan (100 Sites, 100GB)
> **Project:** Laravel 12 School ERP SaaS System
> **Time Required:** ~45–60 minutes

---

## 📋 Pre-Deployment Checklist (Local Machine Pe Karo)

- [ ] `composer install --no-dev --optimize-autoloader` locally run karo
- [ ] `.env.example` pe se `.env` template ready karo (credentials baad mein fill honge)
- [ ] `php artisan config:clear && route:clear && view:clear` run karo
- [ ] `storage/` aur `bootstrap/cache/` folders mein write permission hai — check karo
- [ ] `public/` folder apna document root hoga — verify karo

---

## 🛠️ STEP 1 — Hostinger hPanel Setup

### 1.1 — PHP Version Set Karo
1. **hPanel** → **Advanced** → **PHP Configuration**
2. PHP Version: **8.2** select karo
3. Extensions Enable Karo (enable nahi hain to toggle karo):
   - `pdo_mysql` ✅
   - `mbstring` ✅
   - `openssl` ✅
   - `tokenizer` ✅
   - `xml` ✅
   - `ctype` ✅
   - `json` ✅
   - `bcmath` ✅
   - `fileinfo` ✅
   - `zip` ✅
   - `gd` ✅
4. **Save Changes**

---

## 🗄️ STEP 2 — MySQL Database Banana

1. **hPanel** → **Databases** → **MySQL Databases**
2. **Create New Database:**
   - Database Name: `school_erp_saas`
   - Username: `u123456_erpadmin` (Hostinger prefix dega)
   - Password: ek strong password banao (note karo!)
3. **Create** click karo
4. Yeh information note kar lo:
   ```
   DB_HOST=127.0.0.1
   DB_DATABASE=u123456_school_erp_saas   ← Hostinger prefix add karta hai
   DB_USERNAME=u123456_erpadmin
   DB_PASSWORD=<aapka_password>
   ```

> ⚠️ **Important:** Hostinger database name aur username ke aage automatically prefix (`u123456_`) add karta hai. hPanel mein jo dikhta hai wahi exact naam use karo.

---

## 🌐 STEP 3 — Domain & Wildcard Subdomain Setup

Yeh project **multi-tenant SaaS** hai. Har school ka ek subdomain hoga (jaise `school1.yourdomain.com`). Iske liye **wildcard DNS** chahiye.

### 3.1 — Main Domain Point Karo
1. **hPanel** → **Domains** → apna domain select karo
2. **DNS Zone** → verify karo ki `A Record` Hostinger ke server IP pe point kar raha hai ✅

### 3.2 — Wildcard Subdomain Add Karo
1. **hPanel** → **Domains** → **Subdomains**
2. New subdomain add karo: **`*`** (asterisk) aur document root = **`public_html/public`**
3. Alternatively, **DNS Zone** mein jaake manually add karo:
   ```
   Type: A
   Name: *
   Points to: [Hostinger Server IP]
   TTL: 3600
   ```
4. DNS propagate hone mein 10–30 min lag sakte hain.

### 3.3 — Document Root Set Karo
1. **hPanel** → **Websites** → apni website → **Manage**
2. **File Manager** ya **Advanced** → Document Root change karo:
   - Root: `public_html/public`
3. Agar root change nahi ho raha to **STEP 5** mein `.htaccess` trick use karenge.

---

## 📁 STEP 4 — Files Upload Karna (2 Options)

### ✅ Option A — Git Deploy (Recommended)

#### SSH Open Karo
1. **hPanel** → **Advanced** → **SSH Access** → Enable SSH
2. SSH key add karo ya password se login karo:
   ```bash
   ssh u123456@yourdomain.com -p 65002
   ```

#### Git Clone Karo
```bash
cd public_html
git clone https://github.com/YOUR_USERNAME/YOUR_REPO.git .
# Ya agar private repo hai:
git clone https://TOKEN@github.com/YOUR_USERNAME/YOUR_REPO.git .
```

#### Composer Install (SSH Se)
```bash
cd ~/public_html
composer install --no-dev --optimize-autoloader
```

> 🕐 Yeh 3–5 minute le sakta hai. Wait karo.

---

### Option B — FTP/File Manager Upload (Manual)

1. Local machine pe project zip karo (`node_modules` aur `.git` exclude karo):
   ```powershell
   # Windows pe
   # Zip karo sab kuch except node_modules, .git, storage/logs/*
   ```
2. **hPanel** → **File Manager** → `public_html` mein zip upload karo
3. File Manager mein hi **Extract** karo
4. **hPanel** → **Advanced** → **SSH** se ya **Terminal** se composer install karo:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

---

## ⚙️ STEP 5 — .env File Configure Karo

### SSH se .env banana:
```bash
cd ~/public_html
cp .env.example .env
nano .env    # ya  vim .env
```

### .env mein yeh fill karo:
```env
APP_NAME="School ERP SaaS"
APP_ENV=production
APP_KEY=             # ← baad mein generate karenge
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u123456_school_erp_saas
DB_USERNAME=u123456_erpadmin
DB_PASSWORD=your_strong_password

# Session & Cache
SESSION_DRIVER=database
CACHE_DRIVER=file
QUEUE_CONNECTION=database
LOG_CHANNEL=daily

# Mail (Hostinger SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="School ERP"

# Filesystem
FILESYSTEM_DISK=public

# Tenancy (stancl/tenancy)
TENANCY_DATABASE_AUTO_DELETE=false

# Sanctum
SANCTUM_STATEFUL_DOMAINS=yourdomain.com,*.yourdomain.com
SESSION_DOMAIN=.yourdomain.com
```

### APP_KEY Generate Karo:
```bash
php artisan key:generate
```

---

## 🏃 STEP 6 — Migrations & Setup Commands

SSH se yeh commands ek-ek karke run karo:

```bash
# 1. Database migrate karo
php artisan migrate --force

# 2. Database seed karo (demo data)
php artisan db:seed --force

# 3. Storage link banana
php artisan storage:link

# 4. Sab caches optimize karo
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Permissions fix karo
chmod -R 775 storage bootstrap/cache
chmod -R 755 public
```

> ✅ Agar migrate mein koi error aaye to `php artisan migrate:status` run karo aur check karo.

---

## 🔀 STEP 7 — .htaccess Setup (Document Root Fix)

Agar document root `public_html` pe hai aur `public` folder pe set nahi kar sakte, to root `.htaccess` banana hoga:

```bash
nano ~/public_html/.htaccess
```

Paste karo:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

Aur `public/.htaccess` mein (already hoga, verify karo):
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Route all requests to index.php
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

---

## ⏰ STEP 8 — Cron Job Setup (Laravel Scheduler)

Laravel ka scheduler kaam karne ke liye ek cron job chahiye.

1. **hPanel** → **Advanced** → **Cron Jobs**
2. **New Cron Job** add karo:
   - **Command:** `/usr/local/bin/php8.2 /home/u123456/public_html/artisan schedule:run >> /dev/null 2>&1`
   - **Schedule:** Every minute (`* * * * *`)
3. **Create** click karo

> 💡 PHP binary path verify karne ke liye SSH se run karo: `which php8.2`

---

## 🔄 STEP 9 — Queue Worker Setup

Yeh project database queue use karta hai (school creation jobs ke liye).

### Option A — Supervisor (If Available on Plan)
Hostinger Business plan pe supervisor nahi hota. Isliye cron approach use karo.

### Option B — Cron Se Queue Run Karo (Recommended for Shared Hosting)
1. **hPanel** → **Cron Jobs** → Another cron add karo:
   - **Command:** `/usr/local/bin/php8.2 /home/u123456/public_html/artisan queue:work --stop-when-empty >> /dev/null 2>&1`
   - **Schedule:** Every 5 minutes (`*/5 * * * *`)

> ⚠️ **Note:** `--stop-when-empty` use karo kyunki shared hosting pe long-running processes kill ho jaate hain.

---

## 🏫 STEP 10 — Pehla Super Admin Create Karo

SSH se:
```bash
php artisan tinker
```

Tinker mein:
```php
$user = \App\Models\User::create([
    'name'     => 'Super Admin',
    'email'    => 'superadmin@yourdomain.com',
    'password' => bcrypt('YourStrongPassword123!'),
]);
$user->assignRole('super-admin');
exit
```

---

## 🌍 STEP 11 — SSL Certificate (HTTPS)

1. **hPanel** → **SSL** → **SSL/TLS**
2. **Let's Encrypt** → Free SSL install karo apne domain pe
3. **Wildcard SSL** ke liye:
   - Let's Encrypt wildcard: DNS challenge ke saath karo
   - Ya Hostinger ka premium SSL purchase karo (wildcard support ke liye)
4. Force HTTPS: **hPanel** → **SSL** → **Force HTTPS** toggle ON karo

> 💡 Wildcard SSL `*.yourdomain.com` ke liye zaroori hai kyunki har school ka alag subdomain hoga.

---

## 🧪 STEP 12 — Deployment Test Karo

Browser mein open karo:

| URL | Expected Result |
|-----|----------------|
| `https://yourdomain.com` | Login page dikhna chahiye |
| `https://yourdomain.com/login` | Login form |
| `https://yourdomain.com/register` | School registration |
| `https://yourdomain.com/superadmin/dashboard` | Super admin (after login) |

---

## 🆕 STEP 13 — Naya School Add Karna (Post-Deploy Flow)

1. Super Admin login karo: `https://yourdomain.com/superadmin/dashboard`
2. **Schools** → **Add New School**
3. Form fill karo (school name, admin email, plan)
4. Submit karo → `SchoolCreatorService` automatically:
   - School record create karega
   - Tenant + subdomain register karega (e.g. `school1.yourdomain.com`)
5. School admin login URL: `https://school1.yourdomain.com/login`

---

## 🔃 STEP 14 — Code Update Karna (Future Deploys)

Jab bhi code update karna ho:

```bash
# SSH se
cd ~/public_html

# Pull latest code
git pull origin main

# Dependencies update
composer install --no-dev --optimize-autoloader

# Run new migrations
php artisan migrate --force

# Cache refresh
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions
chmod -R 775 storage bootstrap/cache
```

---

## 🔧 Troubleshooting — Common Issues

### ❌ 500 Internal Server Error
```bash
# Error logs dekho
cat ~/public_html/storage/logs/laravel.log | tail -50

# .env mein APP_DEBUG=true temporarily karo
# Error fix karo, phir false karo
```

### ❌ "No application encryption key has been specified"
```bash
php artisan key:generate
php artisan config:cache
```

### ❌ Storage Folder Permission Denied
```bash
chmod -R 775 ~/public_html/storage
chmod -R 755 ~/public_html/bootstrap/cache
```

### ❌ Class Not Found / Composer Error
```bash
composer dump-autoload
php artisan clear-compiled
php artisan optimize
```

### ❌ Database Connection Refused
- hPanel → Databases → verify karo database ka exact naam (with prefix)
- `.env` mein `DB_HOST=127.0.0.1` hona chahiye (not `localhost`)
- Remote MySQL off hona chahiye (local connection only)

### ❌ Subdomain Kaam Nahi Kar Raha
- DNS wildcard `*` record add kiya kya? → STEP 3.2
- DNS propagate ho gaya kya? (24hr tak wait karo max)
- SSL wildcard certificate hai kya?

### ❌ Queue Jobs Fail Ho Rahe Hain
```bash
php artisan queue:failed          # dekho kaun se jobs fail hue
php artisan queue:retry all       # retry karo
php artisan queue:flush           # sab failed jobs clear karo
```

### ❌ Session Mein Login Nahi Reh Raha (Subdomain Cross)
`.env` mein check karo:
```env
SESSION_DOMAIN=.yourdomain.com    # dot se shuru hona chahiye
```

---

## 📊 Hostinger Business Plan — Resource Limits

| Resource | Limit | Recommendation |
|----------|-------|---------------|
| Storage | 100 GB | School documents/photos ke liye local + Cloudflare R2 suggest |
| Websites | 100 | Har school alag tenant hai, ek hi install |
| PHP Memory | 256–512 MB | Yaad rahe, bulk operations mein increase karo |
| MySQL DBs | 100+ | Ek hi DB (school_erp_saas) + per-tenant schema |
| Cron Jobs | ✅ | Scheduler + Queue ke liye set karo |
| SSH Access | ✅ | Business plan pe available |
| Node.js | Limited | Frontend ke liye Vite build locally karo |

---

## 🔒 Security Checklist (Production)

- [ ] `APP_DEBUG=false` in `.env`
- [ ] `APP_ENV=production` in `.env`
- [ ] `.env` file publicly accessible nahi hai (`.htaccess` se block)
- [ ] SSL/HTTPS force enable hai
- [ ] `storage/` folder publicly accessible nahi (except `storage/app/public`)
- [ ] Default admin password change kar liya
- [ ] `php artisan route:cache` run kiya (production speedup)

`.htaccess` mein add karo (root mein):
```apache
# .env ko publicly block karo
<Files .env>
    Order allow,deny
    Deny from all
</Files>
```

---

## 🚀 Performance Tips (Hostinger Pe)

```bash
# OPcache enable karo (hPanel → PHP Config → opcache)
# Already enabled hoga Business plan pe

# Laravel optimize
php artisan optimize

# Config/Route/View cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📞 Support Resources

| Resource | Link |
|----------|------|
| Hostinger Knowledge Base | [support.hostinger.com](https://support.hostinger.com) |
| Hostinger Live Chat | hPanel → Chat icon |
| Laravel Docs | [laravel.com/docs](https://laravel.com/docs) |
| stancl/tenancy Docs | [tenancyforlaravel.com](https://tenancyforlaravel.com) |

---

*Guide created: 2026-02-23 | For: School ERP SaaS on Hostinger Business Plan*
