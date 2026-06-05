# Membership Cards & Privileges

## Overview

Membership cards are the tier templates (Basic, Silver, Gold, Ultimate). When a member signs up, the card's privileges are **copied** (snapshotted) onto the member — changes to the template do not affect already-issued cards.

## Managing cards

**System → Membership Cards**

The grid shows all 4 tiers. Click a card to open the edit panel.

| Field | Notes |
|---|---|
| Name / Code | Display name (e.g. "GOLD") |
| Price | Registration fee in PHP |
| Duration | Validity period (from `durations` table) |
| Artwork | Upload a card image (JPG/PNG) |
| Points multiplier | Via `promo_points` config |

Click **Save** to update. Click **Upload Artwork** to replace the card image.

## Managing privileges

Click **Manage Privileges** on a card to open the privilege list.

### Privilege types

Privileges are grouped by type (e.g. "Gym Access", "Room Discount"). Types are managed under **System → Privilege Types**.

### Adding a privilege

1. Click **Add Privilege**
2. Fill in: name, type, description, images, role access (which staff roles can process this privilege)
3. Click **Save**

### Role access

Each privilege can be restricted to specific staff roles. For example, "Room Discount" may only be redeemable by Front Office staff. Set this in the **Role Access** checkboxes on the privilege form.

### Images

Upload one or more images per privilege. Mark one as the **cover photo** — this is shown in the mobile app's privilege card list.

## Effect on issued cards

Privilege changes **only affect future sign-ups**. Members already holding a card retain the snapshot that was taken at the time of their registration. To update an existing member's privileges, you must renew their membership.
