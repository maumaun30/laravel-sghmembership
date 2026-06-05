# Admin — Getting Started

## Accessing the panel

**URL:** http://localhost:8000 (development) or your production domain

Log in with your admin email and password. After login you are redirected to the **Dashboard**.

## Dashboard overview

The dashboard shows:

| Widget | What it shows |
|---|---|
| Total Members | All registered members |
| Active Memberships | Currently valid cards |
| Expired Memberships | Cards past their end date |
| Points Issued | Points earned in the selected period |
| Redemptions | Rewards redeemed in the selected period |
| Sales Chart | Revenue trend (7d / 30d / 90d / YTD) |
| Top Referrers | Referral agents by number of signups |
| Tier Breakdown | Member count per tier (donut chart) |
| Approval Strip | Link to pending queue with live count |

The approval badge in the top bar updates in real time via Pusher — no page refresh needed.

## Navigation

| Sidebar section | What's inside |
|---|---|
| **Overview** | Dashboard |
| **Members** | Directory, New Member, Active, Expired, Renewals |
| **Approvals** | Pending payment / sign-up queue |
| **Memberships** | Active and expired card lists |
| **Rewards** | Reward catalog management |
| **Referrals** | Referral agent management and gift card redemption |
| **Reports** | Sales report, Referral report (Excel export) |
| **System** | Users, Roles & Permissions, System logs, Transaction logs |
| **Settings** | Points config, branding, payment credentials |

## Daily workflow

1. **Check approvals** — open the Approval Queue. New sign-ups and payments appear here.
2. **Process paid members** — click "Mark Paid" to activate and auto-send login credentials.
3. **Handle renewals** — expired members appear in the Expired list; click "Renew".
4. **Check reports** — use Sales Report for revenue; Referral Report for agent performance.

## Roles

| Role | Access |
|---|---|
| Admin | Full access to all sections |
| Staff | Transaction entry, redemptions, member lookup — no system config |

Role permissions are managed under **System → Roles & Permissions**.
