# System Architecture

## Repository layout

```
sghmembership/
├── laravel-sghmembership/   # Active codebase (Laravel 12 API + Blade admin)
│   ├── app/
│   │   ├── Contracts/           # Interfaces (SmsServiceInterface)
│   │   ├── Events/              # Pusher broadcast events
│   │   ├── Helper/              # MyHelper utility (logging, random strings)
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/V1/      # REST API controllers (Phase 1 complete)
│   │   │   │   │   ├── Admin/   # Admin-only endpoints
│   │   │   │   │   └── Auth/    # OTP, login, register
│   │   │   │   ├── Mobile/      # Legacy Blade mobile views
│   │   │   │   └── Auth/        # Breeze auth (Blade admin login)
│   │   │   └── Middleware/
│   │   ├── Models/              # Eloquent models
│   │   └── Services/
│   │       ├── MemberService.php    # Core member operations + Pusher totals
│   │       └── StubSmsService.php   # OTP SMS stub (replace for production)
│   ├── database/migrations/
│   ├── routes/
│   │   ├── api.php              # All /api/v1 routes
│   │   └── web.php              # Blade routes (admin panel + mobile views)
│   ├── resources/views/
│   │   ├── pages/               # Admin Blade views
│   │   └── mobile/membership/   # Member mobile Blade views
│   ├── Dockerfile
│   ├── docker-compose.yml
│   └── .docker/
│       ├── nginx/default.conf
│       └── php/local.ini
└── docs/
    ├── wireframes/              # Screen specs for Next.js + Flutter rewrite
    └── admin/                   # This documentation
```

## Authentication

Two separate auth systems run in parallel:

| Guard | Model | Used by | Auth method |
|---|---|---|---|
| `web` | `User` | Admin / Staff (Blade + API) | Email + password |
| `member` | `Members` | Customers (Blade + Flutter) | OTP (API) or username/password (Blade) |

Spatie `laravel-permission` manages roles for the `web` guard only. The `member` guard has no roles.

**API tokens:** Laravel Sanctum issues Bearer tokens for mobile (Flutter) and SPA cookies for web (Next.js admin portal — Phase 2).

## Data model

```
promos (tier templates)
  └── members_promo        # issued card per member (snapshot)
        ├── members_types_of_privileges   # snapshot of privilege types
        └── members_lists_of_privileges   # snapshot of individual privileges
              └── members_claimed         # transaction records (points earned)

members ── added_by_referral_id ──► referrals
                                        └── referral_points
```

`member_status_id` values:
- `3` — pending (mobile self-signup)
- `5` — pending payment (referral / web registration)
- `7` — pending (web form, pre-payment)
- `8` — paid, for approval
- `1` — active (approved)

## Docker (development)

```
Host port 8880 → Nginx → PHP-FPM (app) → MySQL (host port 3380)
                                    └── Queue worker (separate container)
Host port 5880 → Node (Vite HMR)
```

### Start

```bash
cd laravel-sghmembership/
cp .env.docker .env          # sets DB_HOST=mysql, DB_PORT=3306
docker compose up -d --build
docker compose exec app php artisan migrate
docker compose exec app php artisan key:generate
```

### Common commands

```bash
# Tail logs
docker compose logs -f app

# Run artisan
docker compose exec app php artisan <command>

# Run composer
docker compose exec app composer <command>

# Open a shell
docker compose exec app bash

# Stop all
docker compose down

# Wipe DB volume and start fresh
docker compose down -v && docker compose up -d
```

### Vite (frontend assets)

Vite runs **outside** Docker. In a separate terminal:

```bash
cd laravel-sghmembership/
npm install
npm run dev
```

## API — quick reference

Base URL: `http://localhost:8880/api/v1`

All authenticated requests require: `Authorization: Bearer <token>`

```
# Public
POST  auth/otp/request     { phone }
POST  auth/otp/verify      { phone, code }
POST  auth/login           { email, password }
POST  auth/register        { first_name, last_name, email, phone, ... }
GET   membership-cards
GET   membership-cards/{id}
GET   locations/provinces  ?country_id=
GET   locations/cities     ?province_id=
GET   payments/options
POST  payments/webhook     (AltPay callback)

# Member (Bearer token)
DELETE auth/logout
GET   me
PATCH me
GET   me/membership
GET   me/points
GET   me/qr/token
GET   me/transactions      ?page= &per_page=
GET   me/transactions/{id}
GET   me/privileges
POST  me/privileges/{id}/claim
POST  payments/checkout    { member_promo_id, payment_option }
GET   payments/{id}/status

# Admin / Staff
GET   admin/approvals
GET   admin/approvals/totals
PUT   admin/approvals/{id}/paid
DELETE admin/approvals       { member_id }
GET   admin/approvals/{memberPromoId}/member
```

## Payment flow (AltPay)

```
register → POST /auth/register → member_promo_id (encrypted)
         → GET  /payments/options → pick payment method
         → POST /payments/checkout → AltPay URL (open in webview)
         → AltPay calls POST /api/v1/payments/webhook (JWT-signed)
         → webhook updates members_promo + members
         → admin sees member in approval queue
         → PUT /admin/approvals/{id}/paid → activates member + sends email
```

## Replacing the SMS stub

When a real SMS provider is chosen, implement `App\Contracts\SmsServiceInterface`:

```php
// app/Services/SemaphoreSmsService.php
class SemaphoreSmsService implements SmsServiceInterface {
    public function send(string $phone, string $message): bool { ... }
}
```

Then update the binding in `app/Providers/AppServiceProvider.php`:

```php
$this->app->bind(SmsServiceInterface::class, SemaphoreSmsService::class);
```
