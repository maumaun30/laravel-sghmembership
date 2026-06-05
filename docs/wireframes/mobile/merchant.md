# Merchant · Mobile (Flutter) Wireframes

The merchant mobile app is built around the QR-scan transaction flow. A merchant or staff signs in, scans a customer's membership QR at the counter, enters the transaction amount (system computes the points), and optionally processes a redemption. Auth: email/password + Sanctum personal access tokens. State: Riverpod. Cache: Hive. Push: FCM.

**Shell:** bottom tab bar — Scan · Today · Approvals · More.

---

## merchant.welcome

**Screen ID:** merchant.welcome
**Role:** unauthenticated
**API:** none

**Layout:** brand splash → "Sign in" CTA only (no public registration; merchant accounts are admin-provisioned)

**Actions:** "Sign in" → merchant.signin

---

## merchant.signin

**Screen ID:** merchant.signin
**Role:** unauthenticated
**API:** POST /api/v1/auth/login

**Layout:**
- Email + password fields
- "Sign in" CTA
- "Forgot password?" link

**Fields shown:** email, password
**Actions:**
- "Sign in" → POST /api/v1/auth/login → on 200 store Sanctum token → if role merchant or staff, route to merchant.scan; else show "wrong app" message
- "Forgot password?" → POST /api/v1/auth/forgot-password

---

## merchant.scan (home)

**Screen ID:** merchant.scan
**Role:** merchant | staff
**API:**
- POST /api/v1/scan/lookup { qr_payload }

**Layout:**
- Full-screen camera viewfinder with QR target overlay
- Top: store name pill (where this device is acting); for merchants with multiple stores, this is a tappable selector
- Bottom: torch toggle, gallery import, manual entry CTA ("Member not scanning?")
- Overlay states:
  - Scanning (default)
  - Member found → bottom sheet animates up with member card
  - Invalid QR → red flash + retry
  - Expired token → prompt member to refresh app

**Fields shown after scan:** member_id, name, member_no, tier, points, eligible_promotions[]

**Actions:**
- Successful scan → merchant.txn_entry (member preloaded)
- "Manual entry" → merchant.member_lookup
- Tap store pill → merchant.store_select (when multiple stores)

**Notes:** the scan endpoint validates the rotating token server-side. Devices cannot perform transactions without a fresh scan or a valid manual lookup.

---

## merchant.member_lookup (fallback)

**Screen ID:** merchant.member_lookup
**Role:** merchant | staff
**API:** GET /api/v1/staff/members?search= (or /api/v1/merchant/customers?search= depending on role)

**Layout:**
- Search bar (phone, member_no, email)
- Result list with member cards
- "Cancel" returns to scan

**Actions:** tap result → merchant.txn_entry (member preloaded)

---

## merchant.txn_entry

**Screen ID:** merchant.txn_entry
**Role:** merchant | staff
**API:**
- POST /api/v1/transactions
- GET /api/v1/promotions/active?member_id=&store_id= (computes effective multiplier preview)

**Layout:**
- Top: member card (name, tier, points)
- Big numeric keypad
- Live preview: "₱1,250 → 12 points" (with promo multiplier if active)
- Promo banner if applicable: "2× points promo active until X"
- Bottom: "Confirm" CTA (disabled until amount > 0)

**Fields shown:** member_id, store_id (auto), amount, computed_points, active_promo_id

**Actions:**
- "Confirm" → POST /api/v1/transactions → merchant.txn_success
- "Cancel" → back to merchant.scan

---

## merchant.txn_success

**Screen ID:** merchant.txn_success
**Role:** merchant | staff
**API:** none (data from previous response)

**Layout:**
- ✓ animation
- Receipt summary card: store, member, amount, points awarded, occurred_at, txn_id
- "Process redemption?" CTA (if member presented a redemption code in the same visit)
- "Done" CTA → merchant.scan

---

## merchant.redemption (process redemption)

**Screen ID:** merchant.redemption
**Role:** merchant | staff
**API:**
- POST /api/v1/redemptions/validate { code }
- POST /api/v1/redemptions

**Layout:**
- Two entry modes: scan code (camera) or type code
- Validation result card: reward image, name, points cost, member name+tier, eligible (yes/no with reason)
- "Fulfill" CTA on success

**Actions:**
- "Validate" → POST .../validate
- "Fulfill" → POST /api/v1/redemptions → success animation → back to merchant.scan

---

## merchant.today (activity)

**Screen ID:** merchant.today
**Role:** merchant | staff
**API:**
- GET /api/v1/merchant/stats/today (or /api/v1/staff/console for staff)
- GET /api/v1/merchant/transactions?from=today
- GET /api/v1/merchant/redemptions?from=today

**Layout:**
- KPI strip: txns, gross, points issued, redemptions
- Recent activity list (transactions + redemptions, interleaved by time)
- Filter chip: All · Transactions · Redemptions

**Actions:** tap row → merchant.txn_detail or merchant.redemption_detail

---

## merchant.txn_detail

**Screen ID:** merchant.txn_detail
**Role:** merchant | staff
**API:** GET /api/v1/transactions/{id}

**Layout:** receipt-style card; "Void" CTA if within allowed window (1h staff / 24h merchant), audit-logged

**Actions:** "Void" → DELETE /api/v1/transactions/{id} (with reason input)

---

## merchant.redemption_detail

**Screen ID:** merchant.redemption_detail
**Role:** merchant | staff
**API:** GET /api/v1/redemptions/{id}

**Layout:** redemption summary, member, reward, points, status; "Mark fulfilled" if pending

---

## merchant.approvals

**Screen ID:** merchant.approvals
**Role:** merchant
**API:**
- GET /api/v1/merchant/approvals?type=&page=
- PUT /api/v1/approvals/{id}/paid
- DELETE /api/v1/approvals/{id}

**Layout:**
- Tabs: Pending · History
- Card list: type, member, amount, submitted_at, receipt thumbnail
- Tap card → bottom sheet with full info + Approve / Reject CTAs

**Notes:** staff role does not see this tab.

---

## merchant.notifications

**Screen ID:** merchant.notifications
**Role:** merchant | staff
**API:**
- GET /api/v1/me/notifications?page=
- PUT /api/v1/me/notifications/{id}/read

**Layout:** grouped notifications; deep-link tap behaviour

**Categories:** customer_at_counter (when their QR was scanned by another device but action stalled), pending_approval, low_stock_reward, promo_status_changed

---

## merchant.store_select

**Screen ID:** merchant.store_select
**Role:** merchant (only when assigned to multiple stores)
**API:** GET /api/v1/merchant/stores

**Layout:** list of stores → tap to set the active store for this device session
**Notes:** staff cannot switch — bound to a single store server-side.

---

## merchant.profile

**Screen ID:** merchant.profile
**Role:** merchant | staff
**API:**
- GET /api/v1/me
- PATCH /api/v1/me
- PUT /api/v1/me/password

**Layout:** name, email, phone, role, assigned store(s); change password; logout

**Actions:** "Logout" → DELETE /api/v1/auth/logout (revokes current token) → merchant.welcome

---

## merchant.settings

**Screen ID:** merchant.settings
**Role:** merchant | staff
**API:** PUT /api/v1/me/notifications/preferences

**Layout:**
- Notification toggles (push categories)
- Camera/torch defaults
- Language toggle
- Diagnostic info (build version, device id, last sync)

---

## Cross-cutting

- **Auth lifecycle:** Sanctum tokens stored in secure storage. App keeps user signed in across launches; 401 → forced sign-in. Multi-device tokens are listed and revocable from the web portal.
- **Permissions:** camera (scan), push notifications, location optional (for store auto-pick if a merchant has multiple). The app degrades gracefully without location.
- **Push:** FCM topic `merchant.{merchant_id}` and `store.{store_id}`. Real-time wakeups: customer arrived (if a feature flag `pre_announce_arrival` is enabled), pending approval submitted, low-stock reward.
- **Offline behavior:** scan + transaction entry work briefly offline by queueing the POST /api/v1/transactions calls; the queue is flushed on reconnect with conflict resolution server-side (idempotency keys per attempted txn).
- **Idempotency:** every POST /api/v1/transactions and POST /api/v1/redemptions includes a client-generated UUID `Idempotency-Key` header so retries don't double-charge points.
