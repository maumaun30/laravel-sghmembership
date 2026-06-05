# Staff · Web Portal Wireframes

A Staff user is a store-level operator who acts on behalf of a single merchant. Web-only — no Flutter app. Their console is intentionally narrow: lookup members, record transactions, process redemptions, file shift reports. Everything is scoped to their assigned store.

**Shell:** topbar with store badge ("Working at: <store name>") + simple sidebar: Console · Members · Transactions · Redemptions · Shift · Profile.

---

## Staff · Console (home)

**Route:** /portal/staff
**Role:** staff
**API:**
- GET /api/v1/staff/console
- GET /api/v1/staff/shift/current

**Layout:**
- Big tile row: "New Transaction" · "Member Lookup" · "Process Redemption"
- Today's tally at this store: txns, gross, points issued, redemptions
- Current shift status: clocked in since X (or "Not clocked in")
- Recent 10 transactions/redemptions performed by this staff member

**Fields shown:** today_txn_count, today_gross, today_points_issued, today_redemptions, current_shift{started_at, status}, recent_activity[]

**Actions:**
- "New Transaction" → /portal/staff/transactions/new
- "Member Lookup" → /portal/staff/members
- "Process Redemption" → /portal/staff/redemptions/new
- "Clock in / out" → POST /api/v1/staff/shift/toggle

---

## Staff · Member Lookup

**Route:** /portal/staff/members
**Role:** staff
**Permission:** members.view (read-only)
**API:**
- GET /api/v1/staff/members?search=&page=
- GET /api/v1/staff/members/{id}

**Layout:**
- Big search bar: phone, member_no, email, or name
- Quick scan CTA: "Scan QR" — opens webcam QR scanner widget (browser MediaDevices API)
- Result list: card per match — name, member_no, tier badge, points
- Click card → /portal/staff/members/{id}

**Fields shown:** id, name, member_no, tier, points_balance, status, photo_url

**Actions:**
- Search → GET /api/v1/staff/members?search=
- Scan QR → decodes membership QR payload → GET /api/v1/staff/members/{id}
- "Start transaction" (per result) → /portal/staff/transactions/new?member_id={id}

---

## Staff · Member Detail (read-only)

**Route:** /portal/staff/members/{id}
**Role:** staff
**API:**
- GET /api/v1/staff/members/{id}
- GET /api/v1/staff/members/{id}/transactions?store_id={my_store}
- GET /api/v1/staff/members/{id}/eligible-rewards

**Layout:**
- Header: name, member_no, tier, points
- Card: eligible privileges (per tier × per merchant)
- Tabs: Transactions (this store) · Eligible rewards
- CTAs: "Start transaction" · "Process redemption"

**Notes:** read-only — staff cannot edit member profiles.

---

## Staff · New Transaction

**Route:** /portal/staff/transactions/new
**Role:** staff
**Permission:** transactions.create
**API:**
- GET /api/v1/staff/members/{id} (after lookup)
- POST /api/v1/transactions

**Layout:**
- Step 1: member identification — search bar (or pre-filled from `?member_id=`), QR scan button
- Step 2: amount entry — large numeric keypad, computed points preview ("₱1,250 → 12 pts")
- Step 3: confirmation — member name + tier, store, amount, points, "Confirm" CTA
- Success state: receipt-style summary + "New transaction" CTA

**Fields shown:** member_id, member_name, member_tier, store_id (auto), amount, computed_points
**Actions:**
- "Confirm" → POST /api/v1/transactions { member_id, store_id, amount }
- On 200 → success state with txn_id

**Notes:** rate-limited to prevent double-submit. If a promo is active for this member's tier × this store, the points preview reflects the multiplier.

---

## Staff · Transactions (own)

**Route:** /portal/staff/transactions
**Role:** staff
**API:** GET /api/v1/staff/transactions?from=&to=&page=

**Layout:**
- Filter: today / yesterday / this week / range picker
- Summary: count, gross, points issued
- Table: timestamp, member, amount, points, status
- Row → drawer with txn detail

**Actions:**
- "Void" → DELETE /api/v1/transactions/{id} (only own + within 1 hour, audit-logged)

---

## Staff · Process Redemption

**Route:** /portal/staff/redemptions/new
**Role:** staff
**Permission:** redemptions.process
**API:**
- POST /api/v1/redemptions/validate { code }
- POST /api/v1/redemptions

**Layout:**
- Step 1: enter or scan redemption code (member-presented)
- Step 2: validation result — reward name, member, points cost, eligibility
- Step 3: confirm fulfillment → success

**Fields shown:** code, reward{name, image, points_cost}, member{name, tier}, eligible (bool), reason_if_not
**Actions:**
- "Validate" → POST /api/v1/redemptions/validate
- "Fulfill" → POST /api/v1/redemptions { code, store_id, staff_id }

**Notes:** invalid/expired codes show clear error states. Successful redemption emits a real-time event to the merchant dashboard.

---

## Staff · Redemptions (own)

**Route:** /portal/staff/redemptions
**Role:** staff
**API:** GET /api/v1/staff/redemptions?from=&to=&page=

**Layout:** filter bar, table — timestamp, member, reward, points_used, status

---

## Staff · Shift Reports

**Route:** /portal/staff/shift
**Role:** staff
**API:**
- GET /api/v1/staff/shifts?from=&to=&page=
- GET /api/v1/staff/shifts/{id}
- POST /api/v1/staff/shift/toggle (clock in/out)

**Layout:**
- Top: current shift status with Clock In/Out CTA
- Past shifts table: date, start, end, duration, txns, gross, redemptions
- Click row → shift detail (per-transaction breakdown, anomalies flagged)

**Fields shown:** id, started_at, ended_at, duration_minutes, txn_count, gross, points_issued, redemption_count
**Actions:**
- "Clock in / out" → POST /api/v1/staff/shift/toggle
- "Print summary" → GET /api/v1/staff/shifts/{id}/print (PDF)

---

## Staff · Profile

**Route:** /portal/staff/profile
**Role:** staff
**API:**
- GET /api/v1/me
- PATCH /api/v1/me
- PUT /api/v1/me/password

**Layout:** name, email, phone (read-only assigned store + merchant), password change

---

## Cross-cutting

- **Store binding:** staff session is bound to one store. The store_id is read from the authenticated user's profile and applied server-side to every transaction/redemption — clients cannot pick a store.
- **Real-time:** staff shell subscribes to `store.{store_id}.notifications` for redemption codes presented on mobile (so the screen pre-fills when a customer scans).
