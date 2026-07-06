# Bundled Plugins

This folder ships plugin `.zip` files that projects using this theme depend on. Drop the zips here so a fresh install can upload them via **Plugins → Add New → Upload Plugin** without hunting them down separately.

## How to use

1. Place the plugin `.zip` directly in this folder (do not unzip).
2. In WP Admin, go to **Plugins → Add New → Upload Plugin**, select the zip, install, then activate.
3. If the plugin requires a license key, copy it from the table below and paste it into the plugin's settings page.

## Plugins

| Plugin | Version | File | License key | Source |
|--------|---------|------|-------------|--------|
| Advanced Custom Fields PRO | latest | `advanced-custom-fields-pro.zip` | `b3JkZXJfaWQ9MTA1ODU2fHR5cGU9ZGV2ZWxvcGVyfGRhdGU9MjAxNy0wNS0wOCAwNjozOToyNg==` | https://www.advancedcustomfields.com/my-account/ |
| Gravity Forms | 2.10.1.1 | `gravityforms_2.10.1.1.zip` | `66dcfd6f6f641ef9a21d916c0e8a504b` | https://www.gravityforms.com/my-account/ |
| Job Alert Plugin | 2.0.1 | `job-alert-plugin-v2-2.0.1.zip` | — (no license required) | Internal / custom plugin |

> Keep license keys here only if this repo is private. For public/shared repos, store keys in a password manager and link to the entry instead.

## Activating license keys

### Advanced Custom Fields PRO

After installing and activating the plugin:

1. Go to **ACF → Updates** in WP Admin.
2. Paste the license key into the **License Information** field.
3. Click **Activate License**.

### Gravity Forms

1. Go to **Forms → Settings** in WP Admin.
2. Paste the license key into the **Support License Key** field.
3. Save settings.

## Notes

- ACF PRO is **required** by this theme (block registration depends on it). Add it here so every project gets the same version.
- When updating a bundled plugin, replace the old `.zip` and bump the version in the table.
- Do not commit plugin zips you do not have a license to redistribute. Check each plugin's terms first.
