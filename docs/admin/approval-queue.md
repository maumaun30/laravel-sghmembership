# Approval Queue

The approval queue is the central processing screen. Every new member sign-up lands here before their account becomes active.

## Queue tabs

| Tab | Status | Who ends up here |
|---|---|---|
| **Referrals** | Pending payment (5) | Members who signed up via a referral agent link |
| **Websites** | Pending payment (5) | Members who registered via the web form |
| **Mobile** | Pending (3) | Members who self-registered via the Flutter app |
| **Paid** | For approval (8) | Members whose AltPay payment was confirmed by webhook |

The badge count in the sidebar and top bar reflects the total across all tabs.

## Processing a paid member

1. Go to **Approvals**.
2. Click the **Paid** tab.
3. Review the member's name, card type, and payment reference.
4. Click **Mark Paid** (or "Approve").
5. The system will:
   - Set `member_status_id → 1` (Active)
   - Stamp the referral point date (if referred)
   - Send login credentials to the member's email automatically
   - Broadcast updated badge count to all admin sessions

## Removing a pending member

Click the **Delete / Reject** button on any row to soft-delete the member from the queue. This is reversible only via the database.

## Viewing member details

Click **View Member** on any row to open the full member profile with tabs for Profile, Memberships, Transactions, Receipts, and Audit history.

## Real-time updates

The queue badge updates automatically via Pusher (channel: `members-approval`, cluster: ap1). If the badge stops updating, check the Pusher credentials in **Settings**.
