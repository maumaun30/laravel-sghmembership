# Member Management

## Creating a new member (admin-initiated)

1. **Members → New Member**
2. Fill in the multi-step form:
   - **Step 1** — Personal info: first name, last name, email, phone, address (province → city cascade)
   - **Step 2** — Pick a membership card (tier). The right panel shows the privileges for the selected tier.
   - **Step 3** — Payment: amount, payment method, receipt image upload
3. Click **Save** or **Save & Add Another**.

The system automatically:
- Creates the `members` record
- Snapshots the tier's privileges into `members_types_of_privileges` and `members_lists_of_privileges`
- Creates the `members_promo` record

## Searching the member directory

**Members → Directory**

Search by name, email, phone, or member number. Filter by tier, status, or date range.

| Column | Notes |
|---|---|
| Member No | Auto-generated account number |
| Tier | Basic / Silver / Gold / Ultimate |
| Status | Active / Expired / Pending |
| Points | Lifetime earned points |
| Last Txn | Date of most recent transaction |

## Editing a member

Click **Edit** on any row or from the member's View page.

Fields: personal info + address. Membership card changes are handled via **Renew** (not edit).

## Viewing a member's full record

Click **View** to open the member profile. Tabs:

| Tab | Contents |
|---|---|
| Profile | Contact info, address, demographics |
| Memberships | All issued cards with start/end dates, status, amount paid |
| Transactions | Every claim (privilege use) with points and store |
| Redemptions | Rewards redeemed |
| Referrals | Members brought in by this member |
| Receipts | Uploaded payment receipt images |
| Audit | Action log for this record |

## Renewing a membership

1. Open the member's profile → **Renew Membership** button, or
2. **Memberships → Expired** → click **Renew** on the row

Confirm: current tier, new expiry date, payment amount, payment method, receipt upload.

## Uploading a payment receipt

On the member's View page → **Upload Receipt** button. Supports JPG, PNG, WEBP up to 20 MB.

## Member status codes

| Code | Meaning |
|---|---|
| 1 | Active |
| 3 | Pending — mobile self-signup |
| 5 | Pending payment — referral or web |
| 7 | Pending — web form, pre-payment |
| 8 | Paid, awaiting admin approval |
