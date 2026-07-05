# Setup

## Prerequisites

- **WordPress 6.7+**
- **ACF Pro** — required for block field management (all field groups are code-defined)
- **Node.js 18+**
- **Local** — local WordPress development app by Flywheel ([localwp.com](https://localwp.com))

See [docs/integrations.md](integrations.md) for the full list of WordPress plugins — required (ACF PRO, Gravity Forms, Job Alerts) and optional (Rich Showcase for Google Reviews) — plus external integrations (RecruitNow Cockpit, Google Maps), including license keys, the Google Maps API-key walkthrough, and what each one powers in the theme.

---

## Installation

### 1. Create a local site and clone the repo

1. Open the **Local** app ([localwp.com](https://localwp.com))
2. Click **+ Add Local Site** and complete the setup wizard
3. Once the site is created, click **Site Folder** to open the site directory
4. Navigate to `app\public\wp-content\themes\`
5. Clone the repo into that folder:

```bash
git clone https://github.com/PADDAP-main/paddap-modules-wp-theme
```

### 2. Activate the theme

WP Admin → Appearance → Themes → Activate **PADDAP Modules WP Theme**

### 3. Install dependencies

```bash
cd paddap-modules-wp-theme
npm install
```

### 4. Start the build watcher

```bash
npm run dev
```

This watches for changes and rebuilds `assets/css/tailwind.css` on save.

### 5. (Optional) Seed demo content

`data/seeds/jobs.php` can seed example Vacatures with their taxonomy terms (categories, recruiters, employment types, hours, etc.) for local testing. Run it as documented in that file, then delete the demo data before going live.

---

## Configure Site Settings

After activation, go to **WP Admin → Site Settings** (ACF options page) and fill in the integration values so the dynamic features work:

| Section | What to set |
|---------|-------------|
| General | Favicon |
| Contact | WhatsApp URL (shows the floating button site-wide) |
| Footer | Google Reviews widget ID (powers the Testimonials slider) |
| Integrations | Google Maps API key |
| RecruitNow | Cockpit URL + application form IDs |
| Job Details Page Settings | Shared copy across single-job pages (hero CTA, FAQ, etc.) |

Each job also needs its **ATS-ID** filled (Vacatures → edit a job) for the RecruitNow apply widget to load.

---

## ACF Field Groups

Fields are defined in code via `fields.php` per module and auto-load on every page request — no database import needed. When you activate the theme on a fresh WordPress install, all field groups will appear automatically in WP Admin → ACF → Field Groups as read-only "Local" entries.

> **Note:** Modules whose `fields.php` only contains a TODO comment will not show any fields yet. Fill in the `acf_add_local_field_group()` call to register them.

---

## Creating a New Block

```bash
npm run new-block
```

Prompts for a block name and generates `block.json`, `module.php`, `template.php`, and `fields.php` inside `modules/{slug}/`. The new block is immediately available in the WordPress block editor.

