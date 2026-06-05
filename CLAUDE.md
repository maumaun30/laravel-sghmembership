# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Repository layout

```
sghmembership/
├── laravel-sghmembership/   # Laravel 12 application (primary codebase)
└── docs/wireframes/         # Screen specs for a planned Next.js + Flutter rewrite
```

All active development is inside `laravel-sghmembership/`. The wireframes in `docs/` describe a future multi-tier rewards platform (Next.js web + Flutter mobile) that maps to `/api/v1` endpoints — this rewrite has not started yet.

## Commands

All commands should be run from `laravel-sghmembership/`.

**Start development (all services in parallel):**
```bash
composer run dev
# Starts: php artisan serve, queue:listen, pail (log viewer), and vite
```

**Run tests:**
```bash
composer run test
# Clears config cache, then runs phpunit
```

**Run a single test file:**
```bash
php artisan test --filter=YourTestClassName
```

**Build frontend assets:**
```bash
npm run build
```

**Code formatting (Laravel Pint):**
```bash
./vendor/bin/pint
```

**Common artisan maintenance:**
```bash
php artisan cache:clear
php artisan config:cache
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Architecture

### Dual-guard authentication

Two separate authentication systems run in parallel:

- **`web` guard** — `App\Models\User` — admin/staff users who access the management dashboard. Uses Breeze-generated auth scaffolding.
- **`member` guard** — `App\Models\Members` — paying members who access the mobile-facing views. Routes protected with `auth:member` middleware (`App\Http\Middleware\RedirectIfNotMember`).

Spatie `laravel-permission` is wired to the `web` guard for role/permission management of staff. The `member` guard does not use Spatie roles.

### Two front-end surfaces

**Admin/staff web panel** (`routes/web.php`, `middleware('auth')`): Blade views under `resources/views/pages/` using the `layouts/default.blade.php` layout. Alpine.js handles interactivity; Tailwind CSS for styling. Data is fetched via AJAX (the pattern is a page route returning a view, plus a separate `-list` route returning JSON).

**Member mobile web** (`routes/web.php`, `prefix('member')` + `auth:member`): Blade views under `resources/views/mobile/membership/` using `layouts/mobile.blade.php`. Member login at `/m-auth`, dashboard at `/member/m-dashboard`.

### Membership data model

The core domain is built around these tables (models in `app/Models/`):

- `members` — the customer record (`Members`)
- `members_promo` — a member's purchased membership card instance (`Memberspromo`); tracks payment, dates, OR number
- `members_types_of_privileges` — copy of privilege types assigned to a membership (`Memberstop`)
- `members_lists_of_privileges` — copy of individual privileges assigned to a membership (`Memberslop`)
- `promos` — membership card templates (`Promos`)
- `referrals` — referral agents who bring in new members (`Referrals`)
- `referral_points` — points earned by referral agents

When a member signs up, their `Memberspromo` row is created. Privilege records from the card template are copied into `members_types_of_privileges` and `members_lists_of_privileges` — this is a snapshot approach so privilege changes don't retroactively affect issued cards.

`member_status_id` values used throughout: `3` = pending (mobile signup), `5` = pending payment (via referral/web), `8` = paid/for approval.

### Base model

Most models extend `App\Models\RalfModel` (not `Model` directly). `RalfModel` adds:
- `scopeActive()` — filters `is_active = true AND is_deleted = false`
- `getList($whereFilter, $limit)` — convenience query with active/deleted defaults

`Members` extends `Authenticatable` directly (not `RalfModel`) to support Laravel's auth contracts.

### Real-time notifications (Pusher)

`App\Events\NewMemberForApproval` broadcasts on the `members-approval` channel (Pusher cluster `ap1` / Singapore). The approval queue page listens for this event to update badge counts. Laravel Reverb is also installed for potential self-hosted websocket use.

### Public-facing flows (no auth required)

- `/registration` — web self-registration (`WebRegistrationController`)
- `/referral/{data}` — referral signup link (`ReferralRegistrationController`)
- `/wp` — web payment page (`WebPaymentController`)
- `/success-payment` + `POST /payment/webhook` — payment callback (`SuccessPaymentController`)
- `/welcome`, `/m-auth`, `/signup` — member mobile entry points

### Database

MySQL (port 3308 locally, database `app-sghmembership`). A SQLite file exists at `database/database.sqlite` and a seed SQL dump at `database/database/u828909066_demo.sql`.

Session, cache, and queue all use the database driver.

### Excel exports

`phpoffice/phpspreadsheet` is used for sales and referral report Excel exports via `SalesreportController::exportExcel()` and `ReferralreportController::exportExcel()`.
