# Admin · Web Portal Wireframes

The Admin role has full system control: merchants, staff, members, tiers, rewards, promotions, system settings, reports, and the role/permission manager. Web-only — no Flutter app.

**Shell:** persistent left sidebar + topbar. Sidebar groups: Overview · Members · Memberships · Approvals · Rewards · Referrals · Merchants · Promotions · Reports · System.

---

## Admin · Login

**Route:** /login
**Role:** admin (also entry point for merchant + staff — role-based redirect after success)
**API:** POST /api/v1/auth/login

**Layout:**
- Centered card: logo, email, password, "Remember me", Sign in CTA
- Link: "Forgot password?"
- Footer: customer self-registration link

**Fields shown:** email, password
**Actions:**
- "Sign in" → POST /api/v1/auth/login → on 200 redirect by role: admin → /portal/admin, merchant → /portal/merchant, staff → /portal/staff, customer → /portal/customer
- "Forgot password?" → POST /api/v1/auth/forgot-password

**Notes:** sets Sanctum SPA cookie. Existing Blade equivalent: `/` → `auth.login`.

---

## Admin · Dashboard

**Route:** /portal/admin
**Role:** admin
**API:**
- GET /api/v1/admin/stats/overview
- GET /api/v1/admin/stats/sales (params: range)
- GET /api/v1/admin/stats/top-referrals
- GET /api/v1/admin/stats/membership

**Layout:**
- KPI cards row: total members, active memberships, expired, points issued (period), redemptions (period)
- Sales chart (line/area, range selector: 7d / 30d / 90d / YTD)
- Top referrers table (name, count, points)
- Membership tier breakdown (donut: Basic/Silver/Gold/Ultimate)
- Recent approvals strip (link to queue)

**Fields shown:** members_total, members_active, members_expired, points_issued_period, redemptions_period, sales_series[], top_referrers[], tier_distribution{}
**Actions:**
- Range selector → re-fetches GET /api/v1/admin/stats/sales
- "View approvals" → /portal/admin/approvals

**Replaces:** /dashboard, /get-sales-report, /get-top-referrals, /get-membership-stats

---

## Admin · Members — Directory

**Route:** /portal/admin/members
**Role:** admin
**Permission:** members.view
**API:** GET /api/v1/members?search=&tier=&status=&page=

**Layout:**
- Search bar (name / email / phone / member_no)
- Filters row: tier (Basic/Silver/Gold/Ultimate), status (active/expired/pending), date range
- Results table: member_no, name, tier, status, points, joined_on, last_txn, actions
- Bulk-action toolbar (when rows selected): export, send email, change tier
- Pagination

**Fields shown:** member_no, name, email, phone, tier, status, points, joined_on, last_txn_at
**Actions:**
- "New member" → /portal/admin/members/new
- Row "View" → /portal/admin/members/{id}
- Row "Edit" → /portal/admin/members/{id}/edit
- Bulk export → GET /api/v1/members/export (CSV/Excel)

**Replaces:** /member-directory, /search-directory

---

## Admin · Members — New

**Route:** /portal/admin/members/new
**Role:** admin
**Permission:** members.create
**API:**
- GET /api/v1/membership-cards/{id}/description (preview tier privileges as cards are picked)
- POST /api/v1/members
- POST /api/v1/members/{id}/receipt (multipart upload)

**Layout:**
- Step 1 — personal info: first_name, last_name, email, phone, address (province/city), birthdate, gender
- Step 2 — membership card pick (radio cards showing tier perks)
- Step 3 — payment & receipt: amount, payment_method, receipt image upload
- Sticky right panel: live preview of selected card privileges

**Fields shown:** all of the above plus province_options, city_options (cascading)
**Actions:**
- "Save" → POST /api/v1/members
- "Save & add another" → POST /api/v1/members then reset form
- Province change → GET /api/v1/locations/cities?province_id=

**Replaces:** /new-member, /create-new-member, /card-desc

---

## Admin · Members — View

**Route:** /portal/admin/members/{id}
**Role:** admin
**Permission:** members.view
**API:**
- GET /api/v1/members/{id}
- GET /api/v1/members/{id}/transactions
- GET /api/v1/members/{id}/redemptions
- GET /api/v1/members/{id}/referrals
- GET /api/v1/members/{id}/receipts
- POST /api/v1/members/{id}/payment
- POST /api/v1/members/{id}/receipt

**Layout:**
- Header: avatar, name, member_no, tier badge, status pill, points
- Tabs: Profile · Memberships · Transactions · Redemptions · Referrals · Receipts · Audit
- Profile tab: contact + address card, demographics card
- Memberships tab: list of membership_promo records (tier, start, end, status, paid_amount)
- Transactions tab: list (date, store, amount, points)
- Receipts tab: image grid + upload zone

**Fields shown:** full member record + nested arrays
**Actions:**
- "Edit" → /portal/admin/members/{id}/edit
- "Update payment" → POST /api/v1/members/{id}/payment
- "Upload receipt" → POST /api/v1/members/{id}/receipt
- "Renew membership" → /portal/admin/members/{id}/renew

**Replaces:** /view-member, /payment-update, /upload-receipt, /edit-view-member, /edit-payment-update

---

## Admin · Members — Edit

**Route:** /portal/admin/members/{id}/edit
**Role:** admin
**Permission:** members.update
**API:**
- GET /api/v1/members/{id}
- PUT /api/v1/members/{id}

**Layout:** same field grouping as New, prefilled
**Actions:** "Save" → PUT /api/v1/members/{id}

**Replaces:** /edit-member, /update-existing-member

---

## Admin · Memberships — Active

**Route:** /portal/admin/memberships/active
**Role:** admin
**API:** GET /api/v1/memberships?status=active&page=

**Layout:** filterable table — member_no, name, tier, start_date, end_date, days_remaining
**Actions:** row → /portal/admin/members/{id}; "Renew" → /portal/admin/members/{id}/renew

**Replaces:** /active-membership, /active-membership-list

---

## Admin · Memberships — Expired

**Route:** /portal/admin/memberships/expired
**Role:** admin
**API:** GET /api/v1/memberships?status=expired&page=

**Layout:** same table shape as Active, with expired_on column and "Renew" CTA per row
**Actions:** "Renew" → POST /api/v1/memberships/{id}/renew

**Replaces:** /expired-membership, /expired-membership-list

---

## Admin · Memberships — Renew

**Route:** /portal/admin/members/{id}/renew
**Role:** admin
**API:** POST /api/v1/memberships/{id}/renew

**Layout:** confirm dialog — current tier, new end_date preview, payment amount, payment method, receipt upload
**Actions:** "Renew" → POST /api/v1/memberships/{id}/renew

**Replaces:** /renew-membership, /renew-membership-create

---

## Admin · Approvals Queue

**Route:** /portal/admin/approvals
**Role:** admin
**Permission:** approvals.manage
**API:**
- GET /api/v1/approvals?type=&page=
- GET /api/v1/approvals/totals
- DELETE /api/v1/approvals/{id}
- PUT /api/v1/approvals/{id}/paid
- GET /api/v1/approvals/{member_promo_id}/member

**Layout:**
- Counter strip: pending payment, pending verification, pending renewal
- Tabbed list per type
- Row: member, type, amount, submitted_at, receipt thumbnail, action buttons
- Real-time badge updates via Reverb/Pusher channel

**Fields shown:** id, member_no, member_name, type, amount, receipt_url, submitted_at, status
**Actions:**
- "Mark paid" → PUT /api/v1/approvals/{id}/paid
- "Reject / Delete" → DELETE /api/v1/approvals/{id}
- "View member" → /portal/admin/members/{member_id}

**Replaces:** /approval-queue, /delete-queue, /get-total-queue, /firepusher, /update-paid-approval, /approval/memberspromo/{memberpromoid}

---

## Admin · Membership Cards (Tier config)

**Route:** /portal/admin/cards
**Role:** admin
**Permission:** cards.manage
**API:**
- GET /api/v1/membership-cards
- POST /api/v1/membership-cards
- PUT /api/v1/membership-cards/{id}
- DELETE /api/v1/membership-cards/{id}
- POST /api/v1/membership-cards/{id}/upload (artwork)

**Layout:**
- Grid of 4 tier cards (Basic / Silver / Gold / Ultimate) — image, name, price, duration, points-multiplier
- "+ Add card" CTA
- Click card → side panel with full edit form including privilege selector

**Fields shown:** id, name, price, duration_months, points_multiplier, artwork_url, privileges[]
**Actions:**
- "Save" → POST/PUT
- "Upload artwork" → POST /api/v1/membership-cards/{id}/upload
- "Manage privileges" → /portal/admin/cards/{id}/privileges

**Replaces:** /membership-cards, /membership-cards-create, /membership-cards-update, /membership-cards-upload, /membership-cards-delete, /membership-cards-edit

---

## Admin · Card Privileges

**Route:** /portal/admin/cards/{id}/privileges
**Role:** admin
**API:**
- GET /api/v1/membership-cards/{id}/privileges
- POST /api/v1/privileges
- PUT /api/v1/privileges/{id}
- DELETE /api/v1/privileges/{id}
- POST /api/v1/privileges/{id}/images

**Layout:**
- List of privileges per type (gym access, room discount, etc.)
- Per row: name, type, image gallery, allowed roles
- Add/edit modal: name, type, description, images, role access checkboxes

**Actions:**
- "Add privilege" → POST /api/v1/privileges
- "Edit" → PUT /api/v1/privileges/{id}
- "Delete" → DELETE /api/v1/privileges/{id}
- "Upload images" → POST /api/v1/privileges/{id}/images

**Replaces:** /privilege-create, /privilege-edit, /privilege-update, /privilege-delete, /privilege-images-upload, /privilege-get-images, /privilege-selected-access, /roles-not-in-selected

---

## Admin · Privilege Types

**Route:** /portal/admin/privilege-types
**Role:** admin
**API:**
- GET /api/v1/privilege-types
- POST /api/v1/privilege-types
- PUT /api/v1/privilege-types/{id}
- DELETE /api/v1/privilege-types/{id}
- POST /api/v1/privilege-types/{id}/upload

**Layout:** table — id, name, image, count_used; CRUD modal
**Actions:** standard CRUD
**Replaces:** /privilege-types, /privilege-types-create, /privilege-types-update, /privilege-types-delete, /privilege-types-upload

---

## Admin · Rewards

**Route:** /portal/admin/rewards
**Role:** admin
**Permission:** rewards.manage
**API:**
- GET /api/v1/rewards
- POST /api/v1/rewards
- PUT /api/v1/rewards/{id}
- DELETE /api/v1/rewards/{id}

**Layout:**
- Table: name, points_cost, stock, status, redemptions_count
- "+ Add reward" → modal
- Form: name, description, image, points_cost, stock, valid_from, valid_to, eligible_tiers[]

**Actions:** standard CRUD
**Replaces:** /rewards, /rewards-create, /rewards-update, /rewards-delete

---

## Admin · Referrals

**Route:** /portal/admin/referrals
**Role:** admin
**API:**
- GET /api/v1/referrals?search=&page=
- POST /api/v1/referrals
- PUT /api/v1/referrals/{id}
- DELETE /api/v1/referrals/{id}

**Layout:**
- Search bar + table — code, owner, uses, points_earned, status
- "+ Add referral" modal
- Per row: View → /portal/admin/referrals/{id}

**Actions:** standard CRUD
**Replaces:** /referrals, /search-referral, /referrals-create, /referrals-update, /referrals-delete

---

## Admin · Referral — View / Redeem

**Route:** /portal/admin/referrals/{id}
**Role:** admin
**API:**
- GET /api/v1/referrals/{id}
- GET /api/v1/referrals/{id}/redemptions
- POST /api/v1/referrals/{id}/redemptions (issue gift card)
- PUT /api/v1/referrals/{id}/redemptions/{redemption_id}
- POST /api/v1/referrals/{id}/redemptions/{redemption_id}/images

**Layout:**
- Header: code, owner, total_points, total_uses
- Tabs: Uses · Redemptions · GC images
- GC images: gallery + upload

**Actions:**
- "Issue gift card" → POST /api/v1/referrals/{id}/redemptions
- "Update redemption" → PUT
- "Upload GC image" → POST /.../images

**Replaces:** /view-referral, /upload-gc-images, /create-gc-images, /redeem-get-images, /update-gc-images

---

## Admin · Merchants

**Route:** /portal/admin/merchants
**Role:** admin
**Permission:** merchants.manage
**API:**
- GET /api/v1/merchants?search=&page=
- POST /api/v1/merchants
- PUT /api/v1/merchants/{id}
- DELETE /api/v1/merchants/{id}

**Layout:**
- Table: name, store_count, owner, status, joined_on
- "+ Add merchant" → onboarding wizard (business info, owner contact, payout details, store types)

**Fields shown:** id, name, owner_name, owner_email, owner_phone, status, store_count, joined_on
**Actions:**
- Standard CRUD
- "Manage stores" → /portal/admin/merchants/{id}/stores
- "Activate / suspend" → PUT /api/v1/merchants/{id}

**Notes:** new domain — no existing Blade equivalent.

---

## Admin · Merchant — Stores

**Route:** /portal/admin/merchants/{id}/stores
**Role:** admin
**API:**
- GET /api/v1/merchants/{id}/stores
- POST /api/v1/merchants/{id}/stores
- PUT /api/v1/stores/{id}
- DELETE /api/v1/stores/{id}

**Layout:** table per store — name, type, address, status, staff_count
**Actions:** standard CRUD; "Manage staff" → /portal/admin/stores/{id}/staff

---

## Admin · Promotions

**Route:** /portal/admin/promotions
**Role:** admin
**Permission:** promotions.manage
**API:**
- GET /api/v1/promotions?status=&page=
- POST /api/v1/promotions
- PUT /api/v1/promotions/{id}
- DELETE /api/v1/promotions/{id}

**Layout:**
- Table: title, scope (system/merchant), eligible_tiers, valid_from, valid_to, status
- Form: title, description, banner image, eligible_tiers[], valid_from, valid_to, points_multiplier or fixed_bonus

**Actions:** standard CRUD; "Push to feed" → PUT /api/v1/promotions/{id}/publish

---

## Admin · Users (back-office accounts)

**Route:** /portal/admin/users
**Role:** admin
**Permission:** users.manage
**API:**
- GET /api/v1/users?search=&role=&page=
- POST /api/v1/users
- PUT /api/v1/users/{id}
- DELETE /api/v1/users/{id}
- POST /api/v1/users/{id}/upload (avatar/import)

**Layout:** table — name, email, role, status, last_login; CRUD modal
**Fields shown:** id, name, email, phone, role, status, last_login_at
**Actions:** standard CRUD; "Reset password" → POST /api/v1/users/{id}/reset-password

**Replaces:** /users, /users-create, /users-update, /users-delete, /users-get, /users-upload

---

## Admin · Roles & Permissions

**Route:** /portal/admin/roles
**Role:** admin
**Permission:** roles.manage
**API:**
- GET /api/v1/roles
- GET /api/v1/permissions
- POST /api/v1/roles
- PUT /api/v1/roles/{id}
- DELETE /api/v1/roles/{id}
- PUT /api/v1/roles/{id}/permissions

**Layout:**
- Left list: roles (admin, merchant, staff, customer + custom)
- Right panel: permission matrix (checkboxes) grouped by domain (members.*, transactions.*, rewards.*, etc.)
- "+ New role" CTA

**Actions:**
- "Save permissions" → PUT /api/v1/roles/{id}/permissions
- Standard role CRUD

**Replaces:** /roles, /roles-list, /roles-create, /roles-update, /roles-delete, /roles-permissions, /roles-store

---

## Admin · Reports — Sales

**Route:** /portal/admin/reports/sales
**Role:** admin
**Permission:** reports.view
**API:**
- GET /api/v1/reports/sales?from=&to=&merchant_id=&tier=
- GET /api/v1/reports/sales/export?format=xlsx (signed download)

**Layout:**
- Filter bar: date range, merchant, tier
- Summary cards: gross_sales, transactions_count, points_issued, average_ticket
- Stacked bar chart by day
- Detail table with pagination

**Actions:**
- "Export to Excel" → GET /api/v1/reports/sales/export

**Replaces:** /sales-report, /load-sales-report, /generate-excel-sales

---

## Admin · Reports — Referrals

**Route:** /portal/admin/reports/referrals
**Role:** admin
**API:**
- GET /api/v1/reports/referrals?from=&to=
- GET /api/v1/reports/referrals/export?format=xlsx

**Layout:** date range filter, top-N referrers table, redemption funnel
**Actions:** "Export" → GET /api/v1/reports/referrals/export
**Replaces:** /referral-report, /load-referral-report, /generate-excel-referral

---

## Admin · System Logs

**Route:** /portal/admin/system/logs
**Role:** admin
**Permission:** logs.view
**API:** GET /api/v1/system/logs?type=system&from=&to=&page=

**Layout:** filter bar (type, actor, date), table — timestamp, actor, action, target, ip
**Replaces:** /system-logs, /system-logs-list

---

## Admin · Transaction Logs

**Route:** /portal/admin/system/transactions
**Role:** admin
**API:** GET /api/v1/system/logs?type=transaction&from=&to=&page=

**Layout:** same as System Logs but transaction-scoped
**Replaces:** /transaction-logs, /transaction-logs-list

---

## Admin · Settings

**Route:** /portal/admin/settings
**Role:** admin
**Permission:** settings.manage
**API:**
- GET /api/v1/settings
- PUT /api/v1/settings

**Layout:** sectioned form — Branding · Points config (₱100 = 1 pt by default) · Tier thresholds · Notifications · AltPay credentials · SMS provider

---

## Admin · Profile

**Route:** /portal/admin/profile
**Role:** admin (also merchant/staff — same screen, different shell)
**API:**
- GET /api/v1/me
- PATCH /api/v1/me
- DELETE /api/v1/me
- PUT /api/v1/me/password

**Layout:** profile form, change password, danger zone (delete account)
**Replaces:** /profile

---

## Cross-cutting: Real-time

Admin shell subscribes to a Reverb/Pusher private channel `admin.notifications` for: new approval submitted, payment received, high-value redemption, system alerts. Renders as a bell-icon dropdown + toast.

**Replaces:** /firepusher (the existing pusher fire endpoint becomes a server-side broadcast event).
