# Wireframes — Multi-Tier Rewards Platform

Screen-by-screen specs for the Next.js web portal and Flutter mobile app. Each screen maps to one or more `/api/v1` endpoints, which feed the OpenAPI contract in `docs/api/openapi.yaml`.

## Files

| File | Audience |
| --- | --- |
| [`web/admin.md`](web/admin.md) | Admin — full system control (web only) |
| [`web/merchant.md`](web/merchant.md) | Merchant — partner store owner (web; mobile in `mobile/merchant.md`) |
| [`web/staff.md`](web/staff.md) | Staff — store-level operator (web only) |
| [`web/customer.md`](web/customer.md) | Customer — end-user member (web self-service) |
| [`mobile/customer.md`](mobile/customer.md) | Customer — Flutter app (QR card, points, rewards) |
| [`mobile/merchant.md`](mobile/merchant.md) | Merchant — Flutter app (QR scanner, transactions) |

## Role × Surface matrix

| Role | Web portal | Flutter app |
| --- | --- | --- |
| Admin | Yes — full control | — |
| Merchant | Yes — store mgmt, reports, promos | Yes — QR scan, transactions, redemptions |
| Staff | Yes — txn entry, redemptions, shift reports | — |
| Customer | Yes — self-service | Yes — full member experience |

## Screen-spec format

Every screen entry uses this shape:

```
## <Role> · <Screen Name>

**Route:** /portal/<role>/<path>             (web — Next.js App Router)
**Screen ID:** customer.qr_card              (mobile — Flutter screen key)
**Role:** admin | merchant | staff | customer
**API:** METHOD /api/v1/<resource>           (one per line; bullet list if multiple)

**Layout:**
- top-down list of regions (header, sidebar, primary block, table, CTAs, footer)

**Fields shown:**
- field_a, field_b, field_c                  (snake_case = API field names)

**Actions:**
- "Button label" → METHOD /api/v1/...        (one per row)

**Notes:** anything else worth flagging (gating, empty state, error state, pagination)
```

## Conventions

- **Web routes:** Next.js App Router under `/portal/<role>/<path>`. Public/unauthenticated paths live at top-level (`/`, `/register`, `/login`, `/pay/success`).
- **Mobile screens:** identified by stable `Screen ID` keys (`customer.qr_card`, `merchant.scan`) — Flutter routes are derived from these.
- **API base:** every authenticated call goes through `/api/v1/...`. Auth: Sanctum SPA cookie (web) or Bearer token (mobile).
- **Field names:** lowercase snake_case to match the API JSON shape. Display labels happen in the client.
- **Role gating:** if a screen requires a specific permission (not just role), name the Spatie permission string, e.g. `Permission: members.create`.
- **Existing-system carryover:** screens already shipped in Blade are noted with `**Replaces:** /<old-blade-route>` so the cutover plan is unambiguous.

## Audit trail back to the quotation

The deliverables list in `Service_Quotation_Rewards_Platform.docx` §3 (Scope & Deliverables) is the source of truth for required screens. Each scope bullet must map to at least one wireframe entry. After Phase A the index in this README is cross-checked against that list.
