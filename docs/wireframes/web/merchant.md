# Merchant · Web Portal Wireframes

A Merchant is a partner store owner. Web is for management and reporting; the QR-scan transaction flow happens in the Flutter app (see `mobile/merchant.md`). All merchant API responses are scoped — a merchant only sees their own stores, staff, transactions, and customers.

**Shell:** sidebar groups: Overview · Stores · Staff · Customers · Transactions · Promotions · Reports · Profile.

---

## Merchant · Dashboard

**Route:** /portal/merchant
**Role:** merchant
**API:**
- GET /api/v1/merchant/stats/overview
- GET /api/v1/merchant/stats/sales (params: range, store_id?)
- GET /api/v1/merchant/stats/top-customers
- GET /api/v1/merchant/stats/redemptions

**Layout:**
- KPI row: today's sales, today's points issued, today's redemptions, active customers (period)
- Sales chart with store filter and range selector
- Top customers table (name, txns, points)
- Recent activity feed (transactions, redemptions, approvals)

**Fields shown:** sales_today, points_issued_today, redemptions_today, active_customers, sales_series[], top_customers[], recent_activity[]
**Actions:**
- Store filter → re-fetches scoped stats
- "View transactions" → /portal/merchant/transactions

---

## Merchant · Stores

**Route:** /portal/merchant/stores
**Role:** merchant
**Permission:** stores.view (own)
**API:**
- GET /api/v1/merchant/stores
- PUT /api/v1/merchant/stores/{id} (limited fields — name, hours, address; not type/status)

**Layout:**
- Table: name, type, address, status, staff_count, today_sales
- Click row → store detail panel
- Detail panel: store profile (read-only fields locked by admin), business hours editor, photo gallery

**Fields shown:** id, name, type, address, hours{}, status, staff_count, photos[]
**Actions:**
- "Save hours" → PUT /api/v1/merchant/stores/{id}
- "Upload photo" → POST /api/v1/merchant/stores/{id}/photos
- "Manage staff" → /portal/merchant/stores/{id}/staff

**Notes:** the Admin owns the store record; merchant edits are limited to operational fields. Creating/deleting stores is admin-only.

---

## Merchant · Staff

**Route:** /portal/merchant/staff
**Role:** merchant
**Permission:** staff.manage (own merchant)
**API:**
- GET /api/v1/merchant/staff?store_id=&search=&page=
- POST /api/v1/merchant/staff
- PUT /api/v1/merchant/staff/{id}
- DELETE /api/v1/merchant/staff/{id}
- POST /api/v1/merchant/staff/{id}/reset-password

**Layout:**
- Filter bar: store, status, role
- Table: name, store, role, last_login, status
- "+ Add staff" → modal (name, email, phone, store, role)

**Fields shown:** id, name, email, phone, store_id, store_name, role, status, last_login_at
**Actions:**
- Standard CRUD
- "Reset password" → POST .../reset-password
- "Suspend / activate" → PUT .../

**Notes:** new staff get a temp password emailed via the auth password-reset flow.

---

## Merchant · Customers

**Route:** /portal/merchant/customers
**Role:** merchant
**Permission:** members.view (scoped — only customers who have transacted with the merchant)
**API:**
- GET /api/v1/merchant/customers?search=&tier=&page=
- GET /api/v1/merchant/customers/{id}

**Layout:**
- Filters: tier, last visit range, search
- Table: name, member_no, tier, total_spend, total_points, last_visit
- Click row → drawer with txn/redemption history at this merchant only

**Fields shown:** id, name, member_no, tier, points_balance, total_spend, last_visit_at
**Actions:**
- Row → /portal/merchant/customers/{id}
- "Export" → GET /api/v1/merchant/customers/export

---

## Merchant · Customer Detail

**Route:** /portal/merchant/customers/{id}
**Role:** merchant
**API:**
- GET /api/v1/merchant/customers/{id}
- GET /api/v1/merchant/customers/{id}/transactions
- GET /api/v1/merchant/customers/{id}/redemptions

**Layout:**
- Header: name, member_no, tier badge, points balance
- Tabs: Transactions (this merchant) · Redemptions (this merchant)

**Notes:** tabs are scoped — merchant cannot see transactions at other merchants.

---

## Merchant · Transactions

**Route:** /portal/merchant/transactions
**Role:** merchant
**Permission:** transactions.view
**API:**
- GET /api/v1/merchant/transactions?store_id=&staff_id=&from=&to=&page=
- POST /api/v1/transactions (manual entry — confirm with customer)
- GET /api/v1/transactions/{id}

**Layout:**
- Filter bar: store, staff, date range
- Summary: count, gross, points issued
- Table: timestamp, store, staff, member, amount, points, status
- Row → drawer with full receipt

**Fields shown:** id, occurred_at, store_id, staff_id, member_id, amount, points_awarded, status, source (qr | manual)
**Actions:**
- "+ Manual entry" → modal: member lookup (search by phone or member_no), store, amount → POST /api/v1/transactions
- "Void" → DELETE /api/v1/transactions/{id} (within 24h, audit-logged)

---

## Merchant · Redemptions

**Route:** /portal/merchant/redemptions
**Role:** merchant
**API:** GET /api/v1/merchant/redemptions?store_id=&from=&to=&page=

**Layout:**
- Filter bar: store, status (pending/completed/voided), date range
- Table: timestamp, member, reward, points_used, store, staff, status
- Row → drawer with proof images

**Actions:**
- "Mark fulfilled" → PUT /api/v1/redemptions/{id}/fulfill

---

## Merchant · Promotions

**Route:** /portal/merchant/promotions
**Role:** merchant
**Permission:** promotions.manage (scope: own merchant)
**API:**
- GET /api/v1/merchant/promotions
- POST /api/v1/merchant/promotions
- PUT /api/v1/merchant/promotions/{id}
- DELETE /api/v1/merchant/promotions/{id}

**Layout:**
- Card grid of promos with status badge (draft / live / expired)
- "+ Create promotion" → form: title, description, banner, eligible_tiers[], stores[], valid_from, valid_to, points_multiplier or fixed_bonus
- Preview pane shows how the promo renders in the customer mobile feed

**Notes:** merchant promos require admin approval before going live (POST creates with status=pending; admin approves on /portal/admin/promotions).

---

## Merchant · Reports

**Route:** /portal/merchant/reports
**Role:** merchant
**API:**
- GET /api/v1/merchant/reports/sales?from=&to=&store_id=
- GET /api/v1/merchant/reports/sales/export?format=xlsx
- GET /api/v1/merchant/reports/staff?from=&to=

**Layout:**
- Tabs: Sales · Staff performance · Redemptions
- Sales tab: filter bar, summary cards, day chart, detail table
- Staff tab: per-staff table — txns, gross, avg_ticket
- Redemptions tab: count, points_redeemed, top rewards

**Actions:**
- "Export to Excel" → GET /api/v1/merchant/reports/sales/export

---

## Merchant · Approvals (their own)

**Route:** /portal/merchant/approvals
**Role:** merchant
**API:** GET /api/v1/merchant/approvals?type=&page=

**Layout:** scoped version of admin approval queue — only items submitted to or by this merchant. Same row shape and actions, gated to this merchant's stores.

---

## Merchant · Profile

**Route:** /portal/merchant/profile
**Role:** merchant
**API:**
- GET /api/v1/me
- PATCH /api/v1/me
- PUT /api/v1/me/password
- GET /api/v1/merchant/profile (business profile)
- PATCH /api/v1/merchant/profile

**Layout:**
- Personal tab: name, email, phone, password
- Business tab: legal_name, business_email, business_phone, payout_method (read-only — admin-managed), tax_id

---

## Cross-cutting: Real-time

Merchant shell subscribes to `merchant.{merchant_id}.notifications` for: customer at counter (QR scanned in app), pending approval at one of their stores, low-stock reward, promo approval status changes.
