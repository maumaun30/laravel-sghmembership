# Referrals & Rewards

## Referral agents

Referral agents are external individuals or organizations who bring in new members. Each agent has a unique referral code. When a member signs up via a referral link, the agent earns points.

### Managing referral agents

**Referrals → Referral Directory**

| Action | How |
|---|---|
| Add agent | Click "+ Add Referral", fill name, org, code |
| Edit | Click the edit icon on the row |
| View detail | Click the agent name to open their profile |
| Delete | Click delete on the row (soft delete) |

### Agent profile

Shows:
- Total points earned
- Total members referred
- Tabs: **Uses** (which members used this code), **Redemptions** (gift cards issued), **GC Images**

### Points system

Points are awarded when a referred member's account is activated (approved). The point amount per sign-up is configured per membership card under `promo_points` (`description = 'Employee'`).

## Redeeming referral points (gift cards)

1. Open an agent's profile → **Redemptions** tab
2. Click **Issue Gift Card**
3. Fill in: reward, total points to deduct, serial number, amount
4. Upload GC images if applicable
5. Click **Save**

## Rewards catalog

**Rewards** (sidebar)

Used for customer-side rewards redemption (via the Flutter app). Admins manage the catalog here.

| Field | Notes |
|---|---|
| Name | Reward title |
| Points Cost | Points required to redeem |
| Stock | Available quantity |
| Valid From / To | Availability window |
| Eligible Tiers | Which tier cards can redeem this reward |
| Image | Reward image shown in the app |

### Adding a reward

Click **+ Add Reward**, fill the form, click **Save**.

### Monitoring redemptions

Redemption records are created when a member redeems via the Flutter app. View them on the member's profile under the Redemptions tab.
