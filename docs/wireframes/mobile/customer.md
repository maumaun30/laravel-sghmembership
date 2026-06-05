# Customer · Mobile (Flutter) Wireframes

The customer mobile app is the flagship in-store experience: a digital membership card with QR, points/tier tracking, partner directory, rewards catalog, promotions feed, referrals, AltPay top-up, and support. Auth is OTP-based (SMS) with Sanctum personal access tokens for API calls. State management: Riverpod. Local cache: Hive. Push: FCM.

**Shell:** bottom tab bar — Home · Card · Stores · Rewards · More.

---

## customer.welcome

**Screen ID:** customer.welcome
**Role:** unauthenticated
**API:** none

**Layout:**
- Hero illustration + brand
- Three-slide value prop carousel (earn · redeem · enjoy)
- Primary CTA: "Sign in"
- Secondary: "Create account"
- Footer: "Continue as guest" (limited browse)

**Actions:**
- "Sign in" → customer.signin
- "Create account" → customer.signup
- "Continue as guest" → customer.home (gated features prompt login)

**Replaces:** /welcome (mobile/membership/welcome.blade.php)

---

## customer.signin

**Screen ID:** customer.signin
**Role:** unauthenticated
**API:**
- POST /api/v1/auth/otp/request { phone }
- POST /api/v1/auth/otp/verify { phone, code }

**Layout:**
- Step 1: phone number entry with country picker
- Step 2: 6-digit OTP input with resend timer (60s)
- Step 3: success → onboarding fetch

**Fields shown:** phone, otp
**Actions:**
- "Send code" → POST .../request
- "Verify" → POST .../verify → on 200, store token in secure storage → customer.home
- "Resend" → POST .../request (rate-limited)

**Replaces:** /m-auth, /member/login (Blade member login flow)

---

## customer.signup

**Screen ID:** customer.signup
**Role:** unauthenticated
**API:**
- GET /api/v1/membership-cards
- POST /api/v1/auth/register
- POST /api/v1/payments/checkout (mobile flow returns AltPay URL or in-app webview)

**Layout:**
- Multi-step:
  1. Personal info (name, phone, email, birthdate)
  2. Address (province → city)
  3. Tier picker (4 cards)
  4. Referral code (optional, paste/scan)
  5. Payment (AltPay in-app webview)
- Sticky bottom CTA: "Continue" / "Pay"

**Actions:**
- "Continue" per step → in-memory validation
- "Pay" → POST /api/v1/payments/checkout → open webview → on return verify GET /api/v1/payments/{id}/status

**Replaces:** /signup (mobile/membership/signup.blade.php)

---

## customer.home

**Screen ID:** customer.home
**Role:** customer
**API:**
- GET /api/v1/me
- GET /api/v1/me/points
- GET /api/v1/me/membership
- GET /api/v1/promotions/feed
- GET /api/v1/me/notifications?unread=true

**Layout:**
- Top bar: greeting ("Hi, Maria") + bell icon (notification count)
- Big card: tier badge, points balance, "Show QR" CTA → opens customer.qr_card
- Tier progress bar (X / Y to next)
- Membership status strip: "Valid until 2027-04-30" + Renew CTA when nearing expiry
- Promotions horizontal carousel
- Quick actions row: Stores · Rewards · Referrals · History
- Recent activity (last 5 transactions)

**Fields shown:** name, tier, points, next_tier_threshold, membership{valid_until, status}, promotions[], recent_transactions[]

**Actions:**
- "Show QR" → customer.qr_card
- Promo card tap → customer.promo_detail
- Quick action taps → respective screens

**Replaces:** /m-dashboard, /member/m-dashboard (mobile/membership/home.blade.php)

---

## customer.qr_card

**Screen ID:** customer.qr_card
**Role:** customer
**API:**
- GET /api/v1/me/qr/token (rotating; short-lived JWT or signed payload)
- WebSocket: subscribe to `member.{member_id}.scan` for live scan confirmation

**Layout:**
- Full-screen card with tier artwork
- Center: large QR (high-contrast, anti-glare friendly)
- Below QR: name, member_no, tier, points
- "Brightness boosted" automatically (system call)
- Rotating-token indicator: small countdown ring (refreshes every 60s)
- On scan event: card flips to a "✓ Scanned at <store>" confirmation animation

**Fields shown:** member_no, name, tier, points, qr_payload (signed, time-bounded)

**Actions:**
- "Done" → back to home
- "Save image" → static fallback PNG export (less secure — token doesn't rotate)

**Notes:** core in-store flow. The QR encodes a short-lived signed token, not the raw member_id, to prevent replay.

**Replaces:** /m-membership-cards, /m-personal-info (membership card display surfaces)

---

## customer.points_history

**Screen ID:** customer.points_history
**Role:** customer
**API:** GET /api/v1/me/transactions?page= (paged, infinite-scroll)

**Layout:**
- Filter chip row: All · Earned · Redeemed
- Grouped list by date
- Per row: store icon, store name, amount, +/- points, time
- Pull-to-refresh; bottom-of-list load-more

**Actions:**
- Tap row → customer.transaction_detail

**Replaces:** /transaction-history/{memberid} (mobile/membership/transactionhistory.blade.php)

---

## customer.transaction_detail

**Screen ID:** customer.transaction_detail
**Role:** customer
**API:** GET /api/v1/me/transactions/{id}

**Layout:** receipt card — store, amount, points, occurred_at, staff_name, receipt image (if any)

**Replaces:** /transaction-details/{claimedid}

---

## customer.privileges

**Screen ID:** customer.privileges
**Role:** customer
**API:**
- GET /api/v1/me/privileges
- POST /api/v1/me/privileges/{id}/claim

**Layout:**
- Header: tier card artwork
- Tabs: Active · Used
- Card list: image, name, type, validity, "Claim" CTA per active privilege
- On claim → bottom sheet with code + "Show to staff"

**Replaces:** /m-privileges/{promoid}, /member/card-privileges/{memberpromoid}

---

## customer.stores (partner directory)

**Screen ID:** customer.stores
**Role:** customer
**API:**
- GET /api/v1/stores?lat=&lng=&search=&type=&page=
- GET /api/v1/stores/{id}

**Layout:**
- Toggle: List · Map
- Filters: store type, distance, open now
- Search bar with debounce
- List: card per store — name, type, distance, hours, primary image
- Map: pins clustered, tap pin → bottom sheet card

**Actions:**
- Tap store → customer.store_detail
- "Directions" → opens system maps with destination

---

## customer.store_detail

**Screen ID:** customer.store_detail
**Role:** customer
**API:** GET /api/v1/stores/{id}

**Layout:**
- Hero image + name, type, address, hours, phone
- Promotions live at this store (if any)
- "Directions" CTA, "Call" CTA

---

## customer.rewards

**Screen ID:** customer.rewards
**Role:** customer
**API:**
- GET /api/v1/rewards/catalog
- POST /api/v1/redemptions

**Layout:**
- Filter chips: category, eligible to me, points range
- Grid: reward cards (image, name, points, badge: eligible/locked)
- Tap → customer.reward_detail

---

## customer.reward_detail

**Screen ID:** customer.reward_detail
**Role:** customer
**API:**
- GET /api/v1/rewards/{id}
- POST /api/v1/redemptions

**Layout:**
- Image, name, description, points cost, terms, validity
- "Redeem (X pts)" CTA at bottom (sticky)
- On redeem → bottom sheet with code + QR + countdown to expiry

**Actions:**
- "Redeem" → POST /api/v1/redemptions → present code

---

## customer.redemptions

**Screen ID:** customer.redemptions
**Role:** customer
**API:** GET /api/v1/me/redemptions?status=&page=

**Layout:** list grouped by status (Pending · Fulfilled · Expired) — date, reward, points used, code; tap → bottom sheet with code/QR

---

## customer.promotions

**Screen ID:** customer.promotions
**Role:** customer
**API:** GET /api/v1/promotions/feed

**Layout:**
- Card feed (vertical) — banner, title, valid_to, eligible_tiers
- Tap → customer.promo_detail

---

## customer.promo_detail

**Screen ID:** customer.promo_detail
**Role:** customer
**API:** GET /api/v1/promotions/{id}

**Layout:** banner, title, description, terms, eligible stores list (tap → store detail)

---

## customer.referrals

**Screen ID:** customer.referrals
**Role:** customer
**API:**
- GET /api/v1/me/referral
- GET /api/v1/me/referral/uses

**Layout:**
- Big code card with copy + share buttons
- "Generate poster" → customer.referral_poster
- Uses list: date, referred_name, status, points_earned

**Actions:**
- "Share" → native share sheet (deep link with code)
- "Copy" → clipboard

---

## customer.referral_poster

**Screen ID:** customer.referral_poster
**Role:** customer
**API:** GET /api/v1/me/referral/qr (PNG)

**Layout:** poster preview with QR + tier branding; "Save image" button

---

## customer.notifications

**Screen ID:** customer.notifications
**Role:** customer
**API:**
- GET /api/v1/me/notifications?page=
- PUT /api/v1/me/notifications/{id}/read
- PUT /api/v1/me/notifications/read-all

**Layout:** grouped list (today / earlier) — icon, title, body, time, unread dot
**Actions:** tap → deep-link to relevant screen; "Mark all read" CTA

**Notes:** pushes deliver via FCM and also land here for history.

---

## customer.profile

**Screen ID:** customer.profile
**Role:** customer
**API:**
- GET /api/v1/me
- PATCH /api/v1/me
- POST /api/v1/me/avatar

**Layout:** avatar tile, personal info form, address form, birthdate, gender
**Actions:** "Save" → PATCH /api/v1/me

---

## customer.settings

**Screen ID:** customer.settings
**Role:** customer
**API:**
- PUT /api/v1/me/password
- PUT /api/v1/me/notifications/preferences
- DELETE /api/v1/me

**Layout:**
- Password change
- Notification toggles (push, sms, email; per-category)
- Language (EN / FIL)
- Logout (revokes the current Sanctum token)
- Delete account (with confirmation)

---

## customer.support

**Screen ID:** customer.support
**Role:** customer
**API:**
- GET /api/v1/support/faqs
- POST /api/v1/support/tickets

**Layout:**
- FAQ accordion list
- "Contact us" CTA → ticket form (subject, body, attach image)
- "Call us" / "Email us" buttons

---

## customer.renew

**Screen ID:** customer.renew
**Role:** customer
**API:**
- GET /api/v1/me/membership
- GET /api/v1/membership-cards
- POST /api/v1/payments/checkout (type: renewal, channel: mobile)

**Layout:** current tier card → tier picker (same / upgrade) → order summary → "Pay with AltPay" → in-app webview → return screen

**Replaces:** /mp (mobile payment Blade)

---

## Cross-cutting

- **Auth lifecycle:** Sanctum personal access tokens stored in secure storage (`flutter_secure_storage`). On 401 the app routes to customer.signin. On logout, DELETE /api/v1/auth/logout revokes the token.
- **Offline cache:** Hive caches /me, /me/points, /me/transactions, /promotions/feed, /stores so the home + card screens work briefly offline. The QR card requires a network call to fetch a fresh rotating token before it can be presented.
- **Push notifications:** FCM token registered via POST /api/v1/me/devices on login. Categories: txn_earned, redemption_processed, promo_started, approval_status.
- **Deep links:** referral links open to customer.signup with the code prefilled; promo links open customer.promo_detail.
