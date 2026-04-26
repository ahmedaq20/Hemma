# Changelog

All notable changes to **Massar** are documented here.

Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
versioning follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [2.0.0] — 2026-04-26

### Added
- **Global JSON exception handler** (`app/Exceptions/Handler.php`)
  Intercepts all `api/*` and `expectsJson()` requests and returns consistent
  Arabic JSON payloads for 401, 403, 404, 422, and 500 errors. Hides stack
  traces in production.

- **Health-check endpoint** `GET /api/v1/health`
  Public (no auth) endpoint that probes database and cache connectivity.
  Returns 200 when healthy, 503 when degraded. Includes app version and
  ISO-8601 timestamp.

- **Dashboard statistics API** `GET /api/v1/stats`
  Authenticated endpoint returning permission-scoped aggregated statistics
  for Relief, Education, Kitchen, and Activity Log sections. Enables mobile
  clients and external dashboards to consume the same data as the web UI.

- **DashboardService** (`app/Services/DashboardService.php`)
  Centralises all dashboard query logic with a 5-minute Laravel Cache layer.
  Exposes `getReliefStats()`, `getEducationStats()`, `getKitchenStats()`,
  `getActivityLogStats()`, `getStats(User)`, and `invalidateCache()`.

- **Tiered API rate limiters** (AppServiceProvider)
  - `api`: 120 req/min (authenticated) / 30 req/min (guest by IP)
  - `api-write`: 30 req/min (authenticated) / 10 req/min (guest)
  - `sgaza`: 20 req/min (external civil-registry lookups)
  Applied to the `auth:sanctum` middleware group.

- **Performance indexes migration**
  (`2026_04_26_200000_add_performance_indexes.php`)
  13 named indexes across 7 tables: `people`, `activity_logs`, `messages`,
  `kitchen_orders`, `inventory_logs`, `student_transfers`, `notifications`.
  Targets columns used in dashboard aggregations, inbox queries, and audit
  log filtering.

- **App version config key** (`config/app.version`)
  Reads from `APP_VERSION` env variable (default `'2.0.0'`). Surfaced by
  the health-check endpoint and usable in response headers.

### Changed
- **DashboardController** refactored to delegate all stats queries to
  `DashboardService` via constructor injection. Controller reduced from
  70 lines to 30 lines.
- `APP_NAME` default changed from `'Laravel'` to `'Massar'` in `config/app.php`.
- `APP_VERSION=2.0.0` added to `.env.example`.
- `auth:sanctum` route group now wrapped with `throttle:api`.

### Documentation
- **README.md** fully rewritten with tech stack, feature overview, complete
  API reference, rate limit table, installation steps, roles & permissions
  table, and annotated project structure.
- **CHANGELOG.md** introduced (this file).

---

## [1.0.0] — 2026-04-25

Initial release of the Massar humanitarian relief management system.

### Added
- Multi-domain architecture: Relief, Education, Kitchen management
- 33 Eloquent models across all domains
- RESTful API v1 with Laravel Sanctum token authentication
- Role-based access control via Spatie Laravel Permission v6
- Real-time event broadcasting via Laravel Reverb (WebSockets)
- Activity audit logging for all sensitive operations
- Internal messaging system with file attachments and threading
- XLSX bulk import for beneficiaries and students
- Public homepage with CMS content management
- SGAZA civil-registry integration for beneficiary identity matching
- Vuexy Bootstrap 5 RTL theme across all web views
- 21 database migrations, 3 seeders (roles/permissions/admin user, demo data, homepage)
