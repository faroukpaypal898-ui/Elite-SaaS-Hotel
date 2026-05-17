# Final Project Structure

This document outlines the final directory architecture of **Elite SaaS Hotel** and the rationale behind its organization.

## Directory Tree

```
Elite-SaaS-Hotel/
├── app/                    # Core Application Logic (Models, Controllers, Services, Middleware)
├── bootstrap/              # Laravel Bootstrapping & Cache
├── config/                 # Configuration files for all services
├── database/               # Migrations, Seeders, and Factories
├── docs/                   # Additional comprehensive documentation (if any)
├── lang/                   # i18n Translation Files (Multi-language support)
├── public/                 # Web root (index.php, compiled assets, user uploads)
├── resources/              # Uncompiled Assets (Blade views, CSS, JS, Alpine components)
├── routes/                 # API, Web, Console, and Broadcast channels
├── storage/                # App Storage (Logs, Caches, Framework files, user uploads)
├── tests/                  # PHPUnit & Pest Test Suites
└── ... root files
```

## Module Explanation & Organization Strategy

### 1. Controllers & Routing (`app/Http/Controllers/`, `routes/`)
Routes are segregated strictly between `api.php` (Stateless, Sanctum Token) and `web.php` (Session-based, Guest interactions). Controllers follow a skinny-controller/fat-service pattern.

### 2. Services Layer
Complex business logic (e.g., booking validation, invoice generation, Stripe/PayPal handshakes) should be placed in `app/Services/` rather than cluttering Controllers or Models.

### 3. Permissions & Roles
Handled via `spatie/laravel-permission`. Gate checks are pushed to Policies (`app/Policies/`) and Middleware.

### 4. Database Layer (`database/`)
All schema changes are tracked in migrations. Initial state data (roles, standard permissions, admin tenant) is seeded via `DatabaseSeeder.php`.

### 5. Frontend UI (`resources/`)
Follows a utility-first approach using TailwindCSS. Reactive components are powered by Alpine.js for minimal JavaScript overhead, bundled optimally via Vite.

## Maintainability Best Practices
- **Strict Typing:** All new methods must define argument and return types.
- **Dependency Injection:** Services and Repositories are injected via constructor.
- **Form Requests:** Validation is isolated in `app/Http/Requests` instead of inline controller validation.
