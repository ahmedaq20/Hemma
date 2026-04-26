# Massar Implementation Notes

## Pending Manual Steps
- Finish Composer dependency installation so `laravel/framework`, `laravel/sanctum`, and `spatie/laravel-permission` are fully available.
- Run the package setup commands after dependencies are healthy:
  - `php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider"`
  - `php artisan vendor:publish --provider="Spatie\\Permission\\PermissionServiceProvider"`
  - Review generated config/migrations to avoid duplication with the manually added `personal_access_tokens` migration if you prefer the package version.
- Run:
  - `php artisan key:generate`
  - `php artisan migrate`
  - `php artisan db:seed`

## Current Structure
- `routes/api.php` contains the versioned Phase 1 API.
- `routes/web.php` contains the internal dashboard routes.
- `app/Services` holds the first business-logic layer for auth, relief, projects, families, and audit logs.
- `resources/views` contains a Blade-based Vuexy integration shell with login, dashboard, users, people, families, and projects screens.

## Important Notes
- `public/assets` was populated from the provided Vuexy HTML package.
- The app currently assumes Arabic RTL and MySQL by default.
- The role/permission integration is wired for Spatie, but the package must finish installing before the app can boot normally.
