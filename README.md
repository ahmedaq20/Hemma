# مسار — Massar

**Humanitarian Relief Management System — Gaza**

A production-grade Laravel 13 platform that unifies three domains — **Relief**, **Education**, and **Kitchens** — into a single system for managing displaced-family aid operations across Gaza's governorates.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 (PHP 8.3) |
| Auth | Laravel Sanctum (API tokens) + session (web) |
| Permissions | Spatie Laravel Permission v6 |
| Real-time | Laravel Reverb (WebSockets) |
| Frontend | Blade + Vuexy Bootstrap 5 (RTL) |
| Build | Vite 8 + Tailwind CSS 4 |
| Database | MySQL / MariaDB |
| Queue | Database driver (configurable) |

---

## Features

### Relief Management
- Beneficiary (People) registration with ID-number uniqueness and SGAZA civil-registry lookup
- Family grouping with head-person and member relationships
- Projects & Cycles for aid distribution rounds
- Bulk XLSX import for beneficiaries
- Per-area beneficiary limits and assignment preview
- Aid delivery recording and history

### Education Management
- School, Room, and Section hierarchy
- Student registration with bilingual names and SGAZA matching
- Daily attendance tracking
- Student transfers between schools/rooms/sections
- Employee records with scientific degrees

### Kitchen Management
- Kitchen centers with resource catalogs
- Inventory logs (in/out) with low-stock alerts
- Order workflow: pending → approved → delivered

### System
- Role-Based Access Control with fine-grained permissions
- Internal messaging with threading and file attachments
- Activity audit log for all sensitive operations
- Public homepage with CMS (editable content sections)
- Dashboard with cached statistics across all domains

---

## API (v1)

Base URL: `https://your-domain.test/api/v1`

### Authentication
```
POST /api/v1/auth/login
POST /api/v1/auth/logout     (Bearer token required)
```

### Health Check (public)
```
GET /api/v1/health
```
Returns database and cache status. No authentication required.

### Dashboard Statistics
```
GET /api/v1/stats            (Bearer token required)
```
Returns permission-scoped stats for relief, education, kitchens, and activity logs.
Responses served from a 5-minute cache.

### Relief
```
GET    /api/v1/relief/people
POST   /api/v1/relief/people
GET    /api/v1/relief/people/{id}
PUT    /api/v1/relief/people/{id}
POST   /api/v1/relief/people/{id}/approve
POST   /api/v1/relief/families
POST   /api/v1/relief/cycles
POST   /api/v1/relief/projects
GET    /api/v1/relief/projects/{id}/assignment-preview
POST   /api/v1/relief/projects/{id}/assign-beneficiaries
DELETE /api/v1/relief/projects/{id}/beneficiaries
POST   /api/v1/relief/aid-history
GET    /api/v1/relief/areas
GET    /api/v1/relief/zones
```

### Education
```
GET|POST|PUT|DELETE /api/v1/education/schools
GET|POST|PUT|DELETE /api/v1/education/rooms
GET|POST|PUT|DELETE /api/v1/education/sections
GET|POST|PUT|DELETE /api/v1/education/students
GET|POST            /api/v1/education/attendance
GET|POST            /api/v1/education/transfers
GET|POST|PUT|DELETE /api/v1/education/employees
```

### Kitchens
```
GET|POST|PUT|DELETE /api/v1/kitchens
GET|POST|PUT|DELETE /api/v1/kitchens/resources/list
GET|POST            /api/v1/kitchens/inventory-logs
GET|POST|PUT|DELETE /api/v1/kitchens/orders
PATCH               /api/v1/kitchens/orders/{id}/status
```

### Rate Limits
| Limiter | Authenticated | Guest |
|---|---|---|
| `api` (all routes) | 120 req/min | 30 req/min |
| `api-write` (mutations) | 30 req/min | 10 req/min |
| `login` | — | 10 req/min per username+IP |
| `sgaza` (external lookup) | 20 req/min | 20 req/min |

---

## Installation

```bash
# 1. Clone and install dependencies
git clone <repo-url> massar
cd massar
composer install
npm install

# 2. Environment setup
cp .env.example .env
php artisan key:generate

# 3. Configure .env (database, mail, reverb, etc.)

# 4. Migrate and seed
php artisan migrate
php artisan db:seed           # roles, permissions, admin user
php artisan db:seed --class=HomepageSectionSeeder

# 5. Build frontend assets
npm run build

# 6. Start (development)
php artisan serve
php artisan reverb:start      # WebSocket server (optional)
php artisan queue:work        # Queue worker (optional)
```

Default admin credentials (development only):
- Username: `admin`
- Password: `password`

---

## Roles & Permissions

| Role | Key Permissions |
|---|---|
| `super-admin` | Full bypass — all permissions |
| `relief-manager` | manage-relief, view-relief, view-education, view-kitchens |
| `field-officer` | manage-relief, view-relief |
| `viewer` | view-relief, view-education, view-kitchens |

---

## Project Structure

```
app/
├── Exceptions/Handler.php          ← Global JSON exception handler (v2.0.0)
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/                 ← RESTful API controllers
│   │   └── Web/                    ← Blade web controllers
│   ├── Requests/                   ← Form validation (39 classes)
│   └── Resources/                  ← API JSON formatting (15 classes)
├── Models/                         ← 33 Eloquent models
├── Services/
│   ├── DashboardService.php        ← Cached stats aggregator (v2.0.0)
│   ├── PersonService.php
│   ├── ProjectService.php
│   └── ...                         ← 15 service classes total
├── Enums/PersonStatus.php
└── Support/
    ├── AccessLabel.php             ← Arabic label resolver for roles/permissions
    └── HtmlSanitizer.php           ← Allowlist-based HTML sanitizer
database/
├── migrations/                     ← 22 migrations
└── seeders/                        ← DatabaseSeeder, DemoSeeder, HomepageSectionSeeder
resources/views/                    ← 60+ Blade templates (Vuexy RTL theme)
routes/
├── api.php                         ← API v1 routes
└── web.php                         ← Web routes
```

---

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

---

## License

Proprietary — all rights reserved.
