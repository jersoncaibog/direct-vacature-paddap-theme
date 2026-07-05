# Integrations

This document lists everything the theme depends on — split into **WordPress plugins** (installed under `wp-content/plugins/`) and **external integrations** (third-party APIs/services that are *not* plugins) — what each one powers, and how to set it up.

---

# WordPress Plugins

## Required Plugins

These must be installed and activated for the theme to work correctly.

### Advanced Custom Fields PRO

| | |
|---|---|
| **By** | WP Engine |
| **Version** | Latest |
| **License key** | `b3JkZXJfaWQ9MTA1ODU2fHR5cGU9ZGV2ZWxvcGVyfGRhdGU9MjAxNy0wNS0wOCAwNjozOToyNg==` |
| **Source** | https://www.advancedcustomfields.com/my-account/ |

**What it powers:** Everything. All block field groups are defined in code via `acf_add_local_field_group()` — block editing panels, the Site Settings options page, taxonomy term fields (recruiter contact info), and per-job meta (ATS-ID). Without ACF PRO, no blocks render their fields.

**Activate the license:**
1. WP Admin → ACF → Updates
2. Paste the license key → **Activate License**

---

### Gravity Forms

| | |
|---|---|
| **By** | Rocketgenius |
| **Version** | 2.10.1.1 |
| **License key** | `66dcfd6f6f641ef9a21d916c0e8a504b` |
| **Source** | https://www.gravityforms.com/my-account/ |

**What it powers:** The **Contact Section** and **Employer Contact Section** blocks embed Gravity Forms shortcodes. The theme strips Gravity Forms' default CSS (`gform_disable_css` filter in `includes/hooks/enqueue.php`) and re-styles forms entirely in the theme's CSS.

**Activate the license:**
1. WP Admin → Forms → Settings
2. Paste the license key into **Support License Key** → Save

---

### Job Alerts

| | |
|---|---|
| **By** | Internal / custom |
| **Version** | 2.0.1 |
| **License key** | — (none required) |
| **Source** | `wp-content/plugins/job-alert-plugin-v2-2.0.1/` |

**What it powers:** The **Job Alert** block (`modules/job-alert/`). Stores subscriptions in a custom table, sends matching-job digest emails on a schedule (via Action Scheduler), and provides an admin screen under **WP Admin → Job alerts**. The block's form posts on page load (handled server-side on the `init` hook) and redirects back with the result. Activate the plugin to create the database table and register the scheduled jobs.

---

## Optional Plugins

These enhance specific features. The theme degrades gracefully if they are missing.

### Rich Showcase for Google Reviews

| | |
|---|---|
| **By** | RichPlugins |
| **Plugin name** | Rich Showcase for Google Reviews |
| **License key** | — (free tier may suffice; pro available at richplugins.com) |

**What it powers:** The **Testimonials** block. The plugin provides a `[grw id=…]` shortcode that fetches reviews from Google. The theme renders this shortcode server-side with `do_shortcode()`, then parses the resulting HTML using PHP `DOMDocument` / `DOMXPath` to extract each reviewer's name, photo, and review text. These are fed into the testimonial card slider — the plugin's own UI is never shown to visitors (it is hidden via CSS). Set the widget ID in **Site Settings → Footer → Google Reviews Widget ID**.

> Without this plugin the Testimonials block falls back to dummy placeholder cards.

---

## Installing Bundled Plugins

ACF PRO and Gravity Forms ship as `.zip` files (not in this repo — download from your account pages linked above). To install on a fresh WordPress:

1. WP Admin → Plugins → Add New → Upload Plugin
2. Select the `.zip` → Install Now → Activate
3. Enter the license key as described above for each plugin

> Store license keys in a password manager for shared or public repositories — do not commit them to code that will be publicly visible.

---

# External Integrations (not WP plugins)

These are third-party APIs/services the theme talks to directly. Nothing is installed under `wp-content/plugins/` — they are configured with URLs and API keys.

## RecruitNow Cockpit

**What it powers:** The **Job Application** block (apply form on single-job pages) and the **Open Sollicitatie** block (open-application enrollment form). Both embed RecruitNow's web components (`<jobboard-application-form>` and the enrollment widget) by loading scripts from the client's Cockpit instance URL.

**Configuration (Site Settings → RecruitNow):**

| Field | Purpose |
|-------|---------|
| Cockpit URL | Base URL of the client's RecruitNow Cockpit instance (e.g. `https://client.recruitnow.nl`) |
| Application Form ID | The form ID from Cockpit used on the job apply widget |
| Open Enrollment Form ID | The form ID for the open-application enrollment widget |

Each **Vacature** (job post) also needs its **ATS-ID** field filled — this is the vacancy ID from RecruitNow Cockpit that links a specific job page to the correct vacancy in the ATS. The apply widget will not render without it.

Scripts are only loaded on pages that actually use the blocks (`is_singular('job')`, `has_block('acf/open-application')`), keeping the site fast on all other pages.

---

## Google Maps (Places API)

**What it powers:** The location autocomplete input on the **Hero** block (homepage search) and the **Job Overview** block (`/vacatures` filter). Uses the Google Maps JavaScript API with the Places library.

**Where to put the key:** Set it in **Site Settings → Integrations → Google Maps API Key**, or define `PD_GOOGLE_MAPS_API_KEY` in `wp-config.php` (takes precedence). The theme rejects placeholder strings like `YOUR_API_KEY_HERE`, so an unset key safely falls back to a plain text input.

### How to get a Google Maps API key

1. **Open the Google Cloud Console** — go to [console.cloud.google.com](https://console.cloud.google.com/) and sign in with a Google account.
2. **Create a project** — top bar → project dropdown → **New Project** → name it (e.g. "Direct Vacature Maps") → **Create**, then select it.
3. **Enable billing** — left menu → **Billing** → link a credit card. Google requires a card even for free usage, but gives **$200 free credit/month**, which easily covers a typical site. You are not charged unless you exceed it.
4. **Enable the two APIs** — left menu → **APIs & Services → Library**, then search for and **Enable** each:
   - **Maps JavaScript API**
   - **Places API**
5. **Create the key** — **APIs & Services → Credentials** → **+ Create Credentials → API key**. Copy the key that appears. If a dialog pops up asking you to protect the key by choosing a restriction type, click **Maybe later** — you'll set the restrictions in the next step.
6. **Restrict the key** (do this before going live — an unrestricted key can be copied from page source and abused):
   - **Application restrictions** → *HTTP referrers (websites)*, add your domains:
     ```
     https://yourdomain.com/*
     https://*.yourdomain.com/*
     http://direct-vacature.local/*
     http://localhost/*
     ```
   - **API restrictions** → *Restrict key* → select only **Maps JavaScript API** and **Places API**.
   - **Save.**
7. **Add it to the theme** — paste the key into **Site Settings → Integrations → Google Maps API Key**, or add to `wp-config.php`:
   ```php
   define('PD_GOOGLE_MAPS_API_KEY', 'AIza...your-key');
   ```

The autocomplete activates automatically once a valid key is present.
