# دليل نشر مسار على السيرفر — Production Deployment Guide

> **نسخة المشروع:** v2.0.0  
> **البيئة المستهدفة:** Linux (Ubuntu 22.04 / 24.04)  
> **Stack:** PHP 8.3 · Laravel 13 · MySQL 8 · Nginx · Supervisor

---

## فهرس المحتويات

1. [متطلبات السيرفر](#1-متطلبات-السيرفر)
2. [تجهيز السيرفر — مرة واحدة فقط](#2-تجهيز-السيرفر--مرة-واحدة-فقط)
3. [رفع الكود](#3-رفع-الكود)
4. [إعداد ملف البيئة .env](#4-إعداد-ملف-البيئة-env)
5. [تثبيت التبعيات وبناء الأصول](#5-تثبيت-التبعيات-وبناء-الأصول)
6. [قاعدة البيانات والـ Seeders](#6-قاعدة-البيانات-والـ-seeders)
7. [إعداد Nginx](#7-إعداد-nginx)
8. [إعداد Supervisor للـ Queue والـ Reverb](#8-إعداد-supervisor-للـ-queue-والـ-reverb)
9. [SSL مع Let's Encrypt](#9-ssl-مع-lets-encrypt)
10. [ضبط الصلاحيات النهائية](#10-ضبط-الصلاحيات-النهائية)
11. [قائمة فحص ما بعد الرفع](#11-قائمة-فحص-ما-بعد-الرفع)
12. [تحديث النسخة — Deployment يومي/دوري](#12-تحديث-النسخة--deployment-يومي-دوري)

---

## 1. متطلبات السيرفر

| المتطلب | الإصدار الأدنى | ملاحظة |
|---|---|---|
| PHP | 8.3+ | مع extensions أدناه |
| MySQL / MariaDB | 8.0+ / 10.6+ | |
| Nginx | 1.18+ | أو Apache مع mod_rewrite |
| Composer | 2.x | |
| Node.js | 20 LTS | لبناء الأصول فقط |
| npm | 10+ | |
| Supervisor | 4+ | لإدارة Queue و Reverb |
| Git | 2.x | |

### PHP Extensions المطلوبة

```bash
php -m | grep -E "pdo|mysql|mbstring|openssl|tokenizer|xml|ctype|json|bcmath|curl|fileinfo|zip|intl"
```

Extensions يجب أن تكون موجودة:
- `pdo_mysql` · `mbstring` · `openssl` · `tokenizer`
- `xml` · `ctype` · `json` · `bcmath` · `curl`
- `fileinfo` · `zip` · `intl`

**تثبيت ما ينقص:**
```bash
sudo apt install -y php8.3-{cli,fpm,mysql,mbstring,xml,curl,zip,bcmath,intl,redis}
```

---

## 2. تجهيز السيرفر — مرة واحدة فقط

```bash
# تحديث الحزم
sudo apt update && sudo apt upgrade -y

# تثبيت الأدوات الأساسية
sudo apt install -y git curl unzip supervisor nginx ufw

# تثبيت PHP 8.3
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.3-fpm php8.3-{mysql,mbstring,xml,curl,zip,bcmath,intl,redis}

# تثبيت MySQL
sudo apt install -y mysql-server
sudo mysql_secure_installation

# تثبيت Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version

# تثبيت Node.js 20 LTS
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
node -v && npm -v
```

### إنشاء قاعدة البيانات

```sql
sudo mysql -u root -p

CREATE DATABASE massar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'massar_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON massar.* TO 'massar_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### إنشاء مستخدم للمشروع (للأمان)

```bash
sudo useradd -m -s /bin/bash massar
sudo mkdir -p /var/www/massar
sudo chown massar:www-data /var/www/massar
```

---

## 3. رفع الكود

### الطريقة الأولى: عبر Git (موصى بها)

```bash
# على السيرفر
cd /var/www/massar

# إذا أول مرة — clone
sudo -u massar git clone https://github.com/YOUR_ORG/massar-app.git .
# أو نسخة محددة
sudo -u massar git clone -b v2.0.0 https://github.com/YOUR_ORG/massar-app.git .

# إذا تحديث لنسخة موجودة
sudo -u massar git fetch origin
sudo -u massar git checkout v2.0.0
sudo -u massar git pull origin v2.0.0
```

### الطريقة الثانية: رفع مباشر عبر SCP/SFTP

```bash
# من جهازك المحلي
scp -r /path/to/massar_app user@SERVER_IP:/var/www/massar
```

> **تأكد من استثناء:** `vendor/`, `node_modules/`, `.env`, `public/build/`, `storage/`

---

## 4. إعداد ملف البيئة .env

```bash
cd /var/www/massar
sudo -u massar cp .env.example .env
sudo -u massar nano .env
```

### القيم المهمة التي يجب تعديلها:

```dotenv
# ═══════════════════════════════════════
# Application
# ═══════════════════════════════════════
APP_NAME=Massar
APP_ENV=production          # ← مهم جداً
APP_KEY=                    # سيُولَّد تلقائياً
APP_DEBUG=false             # ← false في production دائماً
APP_URL=https://your-domain.com
APP_VERSION=2.0.0

APP_LOCALE=ar
APP_FALLBACK_LOCALE=ar

# ═══════════════════════════════════════
# Database
# ═══════════════════════════════════════
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=massar
DB_USERNAME=massar_user
DB_PASSWORD=STRONG_PASSWORD_HERE

# ═══════════════════════════════════════
# SGAZA — قاعدة بيانات السجل المدني
# اتركها فارغة إن لم تكن متاحة
# ═══════════════════════════════════════
SGAZA_DB_HOST=127.0.0.1
SGAZA_DB_DATABASE=sgaza_db
SGAZA_DB_USERNAME=sgaza_user
SGAZA_DB_PASSWORD=
SGAZA_TABLE=sgaza
SGAZA_GOV_TABLE=gov
SGAZA_REG_TABLE=reg
SGAZA_CACHE_TTL=60

# ═══════════════════════════════════════
# Cache & Session & Queue
# ═══════════════════════════════════════
SESSION_DRIVER=database     # أو redis إن توفر
CACHE_STORE=database        # أو redis إن توفر
QUEUE_CONNECTION=database   # أو redis إن توفر

# ═══════════════════════════════════════
# WebSocket — Laravel Reverb
# ═══════════════════════════════════════
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=100001
REVERB_APP_KEY=CHANGE_THIS_KEY
REVERB_APP_SECRET=CHANGE_THIS_SECRET
REVERB_HOST=your-domain.com
REVERB_PORT=8080
REVERB_SCHEME=https

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

# ═══════════════════════════════════════
# Mail
# ═══════════════════════════════════════
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=noreply@your-domain.com
MAIL_PASSWORD=MAIL_PASSWORD
MAIL_FROM_ADDRESS="noreply@your-domain.com"
MAIL_FROM_NAME="مسار"

# ═══════════════════════════════════════
# Filesystem
# ═══════════════════════════════════════
FILESYSTEM_DISK=local
```

### توليد APP_KEY

```bash
sudo -u massar php artisan key:generate
```

> ⚠️ **لا تشارك قيمة APP_KEY مع أحد — احتفظ بنسخة احتياطية منها**

---

## 5. تثبيت التبعيات وبناء الأصول

```bash
cd /var/www/massar

# Composer — بدون dev dependencies
sudo -u massar composer install --no-dev --optimize-autoloader --no-interaction

# npm — تثبيت وبناء فقط
sudo -u massar npm ci --production=false
sudo -u massar npm run build

# حذف node_modules بعد البناء (لتوفير المساحة)
sudo -u massar rm -rf node_modules

# تحسين Laravel للـ production
sudo -u massar php artisan config:cache
sudo -u massar php artisan route:cache
sudo -u massar php artisan view:cache
sudo -u massar php artisan event:cache
```

---

## 6. قاعدة البيانات والـ Seeders

### ⚠️ مهم — اقرأ هذا القسم بعناية قبل تشغيل أي seeder

المشروع يحتوي على **3 seeders** لكل منها غرض مختلف:

| Seeder | الغرض | هل تشغّله في Production؟ |
|---|---|---|
| `DatabaseSeeder` | الأدوار، الصلاحيات، المنطقة الأولى، حساب الأدمن | ✅ **نعم — ضروري** |
| `HomepageSectionSeeder` | محتوى الصفحة الرئيسية (Hero, About, Programs...) | ✅ **نعم — ضروري** |
| `DemoSeeder` | بيانات تجريبية (مستفيدون وهميون، مدارس، مطابخ...) | ❌ **لا — للتطوير فقط** |

---

### الخطوة 6.1 — تعطيل DemoSeeder قبل الـ Migration

افتح الملف وعدّل السطر الأخير في `DatabaseSeeder`:

```bash
sudo -u massar nano database/seeders/DatabaseSeeder.php
```

ابحث عن:
```php
$this->call([
    HomepageSectionSeeder::class,
    DemoSeeder::class,        // ← احذف أو علّق هذا السطر
]);
```

عدّله إلى:
```php
$this->call([
    HomepageSectionSeeder::class,
    // DemoSeeder::class,    // ← dev only — do NOT run in production
]);
```

احفظ الملف.

---

### الخطوة 6.2 — تشغيل الـ Migration والـ Seeder

```bash
cd /var/www/massar

# تشغيل الـ Migrations
sudo -u massar php artisan migrate --force

# تشغيل الـ Seeder (بعد تعطيل DemoSeeder)
sudo -u massar php artisan db:seed --force
```

---

### الخطوة 6.3 — بيانات الأدمن الافتراضية

بعد تشغيل `db:seed`، سيُنشأ حساب المدير التالي تلقائياً:

| الحقل | القيمة الافتراضية |
|---|---|
| **اسم المستخدم** | `admin` |
| **البريد الإلكتروني** | `admin@massar.test` |
| **كلمة المرور** | `password` |
| **الدور** | `super-admin` |
| **المنطقة** | المنطقة الوسطى |

> 🔴 **تغيير فوري لكلمة المرور والبريد بعد أول تسجيل دخول — هذا إلزامي في production**

**تغيير كلمة المرور عبر Artisan:**
```bash
sudo -u massar php artisan tinker

# داخل Tinker:
$admin = \App\Models\User::where('username', 'admin')->first();
$admin->update([
    'password' => \Illuminate\Support\Facades\Hash::make('YOUR_STRONG_PASSWORD'),
    'email'    => 'admin@your-domain.com',
]);
echo "Done: " . $admin->email;
exit
```

**أو عبر SQL مباشرة:**
```bash
mysql -u massar_user -p massar

UPDATE users
SET password = '$2y$12$HASH_GENERATED_BY_BCRYPT',
    email    = 'admin@your-domain.com'
WHERE username = 'admin';
```

> لتوليد hash في PHP:
> ```php
> echo password_hash('YOUR_PASSWORD', PASSWORD_BCRYPT, ['cost' => 12]);
> ```

---

### الخطوة 6.4 — الأدوار والصلاحيات المُنشأة تلقائياً

```
super-admin    → كل الصلاحيات (bypass تلقائي)
relief-manager → إدارة الإغاثة + التعليم + المطابخ + الرسائل + التقارير
field-officer  → عرض الإغاثة + تسليم المساعدات + الرسائل الأساسية
viewer         → عرض فقط لجميع الأقسام
```

**الصلاحيات المتاحة:**

| المجموعة | الصلاحية |
|---|---|
| الإغاثة | `view-relief` · `manage-relief` · `lookup-sgaza` · `deliver-project-aid` · `close-project` |
| التعليم | `view-education` · `manage-schools` · `manage-rooms` · `manage-students` · `manage-employees` · `view-education-reports` |
| المطابخ | `view-kitchens` · `manage-kitchens` · `manage-kitchen-resources` · `manage-kitchen-inventory` · `manage-kitchen-orders` · `view-kitchens-reports` |
| الرسائل | `view-messages` · `send-messages` · `reply-messages` · `delete-messages` · `message-cross-area` |
| الإدارة | `manage-users` · `manage-roles` · `manage-permissions` · `view-activity-logs` · `view-reports-center` · `manage-homepage` |

---

## 7. إعداد Nginx

```bash
sudo nano /etc/nginx/sites-available/massar
```

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;

    # Redirect HTTP → HTTPS (فعّله بعد إعداد SSL)
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com www.your-domain.com;

    root /var/www/massar/public;
    index index.php;

    # SSL — سيُضاف بواسطة Certbot تلقائياً
    # ssl_certificate     /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    # ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    charset utf-8;
    client_max_body_size 20M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # مرفقات الرسائل والملفات
    location /storage {
        alias /var/www/massar/storage/app/public;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # WebSocket Reverb Proxy
    location /app/ {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "Upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 60;
    }
}
```

```bash
# تفعيل الإعداد
sudo ln -s /etc/nginx/sites-available/massar /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 8. إعداد Supervisor للـ Queue والـ Reverb

### Queue Worker

```bash
sudo nano /etc/supervisor/conf.d/massar-queue.conf
```

```ini
[program:massar-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/massar/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=massar
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/massar-queue.log
stdout_logfile_maxbytes=10MB
stdout_logfile_backups=3
stopwaitsecs=3600
```

### Reverb WebSocket Server

```bash
sudo nano /etc/supervisor/conf.d/massar-reverb.conf
```

```ini
[program:massar-reverb]
command=php /var/www/massar/artisan reverb:start --host=127.0.0.1 --port=8080 --env=production
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=massar
redirect_stderr=true
stdout_logfile=/var/log/massar-reverb.log
stdout_logfile_maxbytes=10MB
stdout_logfile_backups=3
```

```bash
# تطبيق الإعدادات
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start massar-queue:*
sudo supervisorctl start massar-reverb
sudo supervisorctl status
```

---

## 9. SSL مع Let's Encrypt

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
sudo certbot renew --dry-run  # اختبار التجديد التلقائي
```

بعد إصدار الشهادة، تأكد من إزالة التعليق عن سطري `ssl_certificate` في إعداد Nginx.

---

## 10. ضبط الصلاحيات النهائية

```bash
cd /var/www/massar

# مالك الملفات
sudo chown -R massar:www-data .

# صلاحيات الملفات والمجلدات
sudo find . -type f -exec chmod 644 {} \;
sudo find . -type d -exec chmod 755 {} \;

# storage و bootstrap/cache قابلة للكتابة من www-data
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R massar:www-data storage bootstrap/cache

# إنشاء رابط storage
sudo -u massar php artisan storage:link
```

---

## 11. قائمة فحص ما بعد الرفع

### فحوصات إلزامية ✅

- [ ] `APP_DEBUG=false` في ملف `.env`
- [ ] `APP_ENV=production` في ملف `.env`
- [ ] كلمة مرور الأدمن تم تغييرها من `password`
- [ ] بريد الأدمن تم تغييره من `admin@massar.test`
- [ ] SSL يعمل — الموقع يفتح بـ `https://`
- [ ] `/api/v1/health` يرجع `200 healthy`
- [ ] تسجيل الدخول يعمل من `https://your-domain.com/login`
- [ ] لوحة التحكم تظهر بشكل صحيح
- [ ] Queue Worker يعمل: `sudo supervisorctl status massar-queue:*`
- [ ] Reverb يعمل: `sudo supervisorctl status massar-reverb`
- [ ] الرسائل الداخلية ترسل وتصل
- [ ] رفع ملف مرفق في الرسائل يعمل
- [ ] `php artisan about` لا يظهر أخطاء

### فحص Health Check API

```bash
curl -s https://your-domain.com/api/v1/health | python3 -m json.tool
```

النتيجة المتوقعة:
```json
{
  "success": true,
  "status": "healthy",
  "version": "2.0.0",
  "timestamp": "2026-04-26T...",
  "checks": {
    "database": { "status": "ok", "message": "قاعدة البيانات تعمل بشكل طبيعي." },
    "cache":    { "status": "ok", "message": "نظام التخزين المؤقت يعمل بشكل طبيعي." }
  }
}
```

### فحص إضافية

```bash
# تأكد من عدم وجود أخطاء في logs
sudo tail -f /var/log/massar-queue.log
sudo tail -f storage/logs/laravel.log

# تأكد من أن cache يعمل
sudo -u massar php artisan cache:clear
sudo -u massar php artisan config:cache
sudo -u massar php artisan route:cache
sudo -u massar php artisan view:cache

# Firewall — افتح المنافذ المطلوبة فقط
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
sudo ufw deny 8080       # Reverb — يمر عبر Nginx proxy فقط
sudo ufw enable
```

---

## 12. تحديث النسخة — Deployment يومي/دوري

```bash
cd /var/www/massar

# 1. وضع الموقع في وضع الصيانة
sudo -u massar php artisan down --message="جاري التحديث، يعود الموقع خلال دقائق." --retry=60

# 2. سحب آخر تعديلات
sudo -u massar git pull origin v2.0.0

# 3. تحديث تبعيات PHP
sudo -u massar composer install --no-dev --optimize-autoloader --no-interaction

# 4. تشغيل migrations جديدة
sudo -u massar php artisan migrate --force

# 5. تحديث assets إن وُجد تغيير frontend
sudo -u massar npm ci --production=false
sudo -u massar npm run build
sudo -u massar rm -rf node_modules

# 6. إعادة بناء الـ cache
sudo -u massar php artisan config:cache
sudo -u massar php artisan route:cache
sudo -u massar php artisan view:cache
sudo -u massar php artisan event:cache

# 7. إعادة تشغيل Queue Worker
sudo supervisorctl restart massar-queue:*

# 8. رفع الصيانة
sudo -u massar php artisan up
```

---

## ملاحظات أمنية مهمة

| الأمر | التوصية |
|---|---|
| `APP_DEBUG` | `false` دائماً في production |
| `APP_KEY` | لا تشاركها — احتفظ بنسخة آمنة |
| كلمة مرور DB | 20+ حرف، حروف وأرقام ورموز |
| بيانات الأدمن | غيّر الاسم والبريد وكلمة المرور فور أول تسجيل دخول |
| `DemoSeeder` | لا تشغّله أبداً في production |
| Ports | أغلق 8080 من الخارج، افتح فقط 80 و443 |
| Backups | جدول نسخ احتياطي يومي لقاعدة البيانات و`storage/` |

---

## أوامر مفيدة للإدارة اليومية

```bash
# مراقبة الـ Queue
sudo supervisorctl status
sudo tail -100f /var/log/massar-queue.log

# مراقبة Laravel logs
sudo tail -100f /var/www/massar/storage/logs/laravel.log

# تصفية ذاكرة التخزين المؤقت
sudo -u massar php artisan cache:clear

# إنشاء مستخدم جديد عبر Tinker
sudo -u massar php artisan tinker
>>> \App\Models\User::create(['name'=>'...','username'=>'...','email'=>'...','password'=>bcrypt('...'), 'area_id'=> 1])

# تعيين دور لمستخدم
>>> \App\Models\User::where('email','...')->first()->assignRole('relief-manager')

# فحص ذاكرة PHP-FPM
sudo systemctl status php8.3-fpm

# إعادة تشغيل Nginx
sudo systemctl reload nginx
```
