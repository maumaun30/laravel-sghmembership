# Customer · Web Portal Wireframes

The customer web portal is self-service. Most heavy lifting happens in the Flutter mobile app (QR card, in-store flows), but the web portal supports: registration, login, profile, points/tier viewing, redemption history, referrals, browse rewards, and AltPay membership renewal.

**Shell:** simple topbar (logo · Rewards · My Points · Referrals · Profile · avatar dropdown). No sidebar — content-first.

---

## Customer · Public — Landing

**Route:** /
**Role:** unauthenticated
**API:**
- GET /api/v1/public/landing (hero copy, featured rewards, partner store count)

**Layout:**
- Hero: tagline, "Become a member" CTA, "Sign in"
- Tier comparison strip (Basic / Silver / Gold / Ultimate — price, perks)
- Featured partner stores
- Featured rewards
- Footer: terms, privacy, contact

**Actions:**
- "Become a member" → /register
- "Sign in" → /login

---

## Customer · Register

**Route:** /register
**Role:** unauthenticated
**API:**
- GET /api/v1/membership-cards (tier picker)
- GET /api/v1/locations/provinces
- GET /api/v1/locations/cities?province_id=
- POST /api/v1/auth/register
- POST /api/v1/payments/checkout (AltPay session)

**Layout:**
- Step 1 — choose tier: 4-card picker with live price + perks
- Step 2 — personal info: first_name, last_name, email, phone, birthdate, gender, address (province → city cascading), password
- Step 3 — referral code (optional): paste / scanned
- Step 4 — payment: AltPay redirect with order summary

**Fields shown:** all of the above + selected_card_id
**Actions:**
- "Continue" → form validation per step
- "Pay" → POST /api/v1/payments/checkout → redirect to AltPay → /pay/success on return

**Replaces:** /registration, /selected-card-privileges, /registration-create, /referral/{data}, /referral-create

---

## Customer · Login

**Route:** /login
**Role:** unauthenticated
**API:** POST /api/v1/auth/login

**Layout:** centered card — email/phone, password, sign-in CTA, forgot password link
**Actions:**
- "Sign in" → POST /api/v1/auth/login → /portal/customer
- "Forgot password?" → /forgot-password

**Notes:** customers and back-office users share this endpoint; the API returns the role and the client routes accordingly.

---

## Customer · Payment redirect (AltPay return)

**Route:** /pay/success
**Role:** any (return URL from AltPay)
**API:**
- GET /api/v1/payments/{order_id}/status
- POST /api/v1/payments/webhook (server-side; not invoked by browser)

**Layout:**
- Status state — success / pending / failed
- Order summary, member info, "Go to dashboard" CTA

**Replaces:** /success-payment, /payment/webhook (the webhook endpoint stays server-side)

---

## Customer · Dashboard

**Route:** /portal/customer
**Role:** customer
**API:**
- GET /api/v1/me
- GET /api/v1/me/points
- GET /api/v1/me/membership

**Layout:**
- Header card: tier badge, name, member_no, points balance, tier progress bar (X / Y to next)
- "Membership status" card: tier, valid_until, days_remaining; "Renew" CTA when nearing expiry
- Quick links: My Points · Rewards · Referrals · QR Card (downloadable image)

**Fields shown:** name, member_no, tier, points, next_tier_threshold, membership{valid_until, days_remaining, status}

**Actions:**
- "Renew membership" → /portal/customer/renew
- "Download QR" → GET /api/v1/me/qr (PNG)
- "Browse rewards" → /portal/customer/rewards

---

## Customer · Points Balance

**Route:** /portal/customer/points
**Role:** customer
**API:**
- GET /api/v1/me/points
- GET /api/v1/me/transactions?page=

**Layout:**
- Big number: current balance
- Tier progress bar
- Transaction history list (date, store, amount, points awarded)
- Filter: earned / redeemed / all

**Fields shown:** points, tier, next_tier_threshold, transactions[]
**Actions:** none (read-only)

**Replaces:** /mypoints, /referral-details

---

## Customer · Points History (detail)

**Route:** /portal/customer/points/{transaction_id}
**Role:** customer
**API:** GET /api/v1/me/transactions/{id}

**Layout:** receipt-style detail — store, amount, points awarded, occurred_at, staff_name (if available), receipt image

---

## Customer · Rewards (browse)

**Route:** /portal/customer/rewards
**Role:** customer
**API:**
- GET /api/v1/rewards/catalog (tier-filtered server-side based on the member's tier)
- POST /api/v1/redemptions (issue a code)

**Layout:**
- Filter chips: category, points range, eligible to me
- Grid of reward cards: image, name, points cost, "eligible" / "X more pts needed" badge
- Click card → modal with detail + "Redeem" CTA

**Fields shown:** id, name, description, image_url, points_cost, eligible (bool)
**Actions:**
- "Redeem" → POST /api/v1/redemptions → returns code → modal shows code + QR for staff to scan in-store

---

## Customer · Redemption History

**Route:** /portal/customer/redemptions
**Role:** customer
**API:** GET /api/v1/me/redemptions?status=&page=

**Layout:** table — date, reward, points used, status (pending/fulfilled/expired), code
**Actions:** "Show code" → modal with QR

---

## Customer · Privileges (membership card details)

**Route:** /portal/customer/privileges
**Role:** customer
**API:** GET /api/v1/me/privileges

**Layout:**
- Header: current tier card artwork
- List of privileges grouped by type (gym, room, dining, etc.) — name, image, validity, claim CTA
- Per privilege: "Claim" → POST /api/v1/me/privileges/{id}/claim

**Replaces:** /membership-privileges, /claim-privilege

---

## Customer · Referrals

**Route:** /portal/customer/referrals
**Role:** customer
**API:**
- GET /api/v1/me/referral
- GET /api/v1/me/referral/uses?page=

**Layout:**
- Big card: referral code, "Copy" button, "Share via..." (WhatsApp, FB, copy link)
- QR poster generator: "Download QR" → GET /api/v1/me/referral/qr (PNG)
- Uses table: date, referred_name, status, points_earned

**Fields shown:** code, share_url, total_uses, total_points_earned, uses[]
**Actions:**
- "Copy code" → clipboard
- "Share" → native share sheet
- "Download QR" → image download

---

## Customer · Renew Membership

**Route:** /portal/customer/renew
**Role:** customer
**API:**
- GET /api/v1/me/membership
- GET /api/v1/membership-cards
- POST /api/v1/payments/checkout (type: renewal)

**Layout:**
- Current tier card with valid_until
- Tier change option (upgrade / same)
- Order summary with price breakdown
- "Pay with AltPay" CTA → redirects to gateway

**Actions:**
- "Pay" → POST /api/v1/payments/checkout → AltPay → /pay/success

**Replaces:** /wp, /wp-update, /checkout, /payment, /get-option-keys

---

## Customer · Profile

**Route:** /portal/customer/profile
**Role:** customer
**API:**
- GET /api/v1/me
- PATCH /api/v1/me
- PUT /api/v1/me/password
- DELETE /api/v1/me

**Layout:**
- Personal info form: name, email, phone, address, birthdate, gender
- Avatar upload
- Change password section
- Danger zone: delete account (with confirmation)

**Replaces:** /profile, /profile.update, /profile.destroy

---

## Customer · QR Card (downloadable)

**Route:** /portal/customer/card
**Role:** customer
**API:** GET /api/v1/me/qr

**Layout:**
- Centered membership card mockup with QR overlay (uses tier artwork)
- "Download" button (PNG)
- Copy: "Open the SGH mobile app for the live scannable card"

**Notes:** the web QR is a static fallback. The mobile app's live QR (with rotating token) is the primary in-store experience.

---

## Cross-cutting

- **Tier-aware UI:** the shell shows the user's tier badge in the avatar dropdown so they always know their status.
- **Promo banners:** when an active promo is targeted to the user's tier or a recently-visited merchant, a dismissible banner appears on the dashboard.
- **No real-time:** customer web does not subscribe to push channels — push notifications happen on mobile.
