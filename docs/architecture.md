# Architecture

## Overview

PADDAP Modules WP Theme is a custom WordPress block theme built on four layers:

- **WordPress FSE** — Full Site Editing for templates and template parts
- **ACF Pro blocks** — PHP-rendered blocks with field groups defined in code
- **Tailwind CSS v4** — compiled via Vite, applied globally
- **PHP render functions** — reusable `pd_*` components, one per file in `components/`, auto-loaded and callable from any template

---

## Directory Structure

```
paddap-modules-wp-theme/
├── assets/
│   ├── css/
│   │   ├── app.css           # Tailwind entry — @theme design tokens + @source globs
│   │   ├── components.css     # Reusable BEM component styles (.btn, .container, …)
│   │   └── tailwind.css       # Compiled output (do not edit)
│   └── js/                   # Global scripts (app.js, favorites.js, marquee.js)
├── components/               # pd_* PHP render functions, one per file (auto-loaded)
├── data/
│   ├── cpt/                  # Custom post types, taxonomies, and their ACF fields
│   ├── options/              # ACF options page (Site Settings) registration
│   └── seeds/                # Dev-only data seeders
├── docs/                     # Project documentation
├── includes/
│   ├── functions/            # PHP utilities (job-filters, load_post_types)
│   └── hooks/                # WordPress action/filter hooks (enqueue.php)
├── modules/                  # ACF blocks (auto-loaded)
├── parts/                    # FSE template parts (.html)
├── scripts/                  # Dev scripts (new-block.js generator)
├── templates/                # FSE page templates (.html)
├── functions.php             # Theme bootstrap + auto-loader + ver() helper
├── theme.json                # FSE theme configuration
└── vite.config.js            # Vite + Tailwind build config
```

---

## Module System

Each ACF block lives in `modules/{slug}/` and is auto-loaded by `functions.php` on every request. No manual registration is needed — just create the folder with the required files.

### Required files per module

```
modules/hero/
├── block.json    # Registers the block (name, title, renderTemplate, etc.)
├── module.php    # Calls register_block_type(__DIR__)
├── template.php  # PHP template rendered when the block is used
└── fields.php    # ACF field group defined in code (auto-loaded)
```

### Optional files

```
├── style.css     # Block-scoped styles
└── script.js     # Block-scoped JS
```

Block-scoped JS is enqueued one of two ways:

- **`"viewScript": ["file:./script.js"]` in `block.json`** — the reliable way to load a script on the front end for an ACF dynamic block. Prefer this over `"script"`, which is unreliable for ACF blocks.
- **Explicit `wp_enqueue_script` in `enqueue.php`** — required when a block is rendered via PHP `include` rather than the block renderer (e.g. `recent-jobs` / `related-jobs` pulled in by `job-blocks-switcher`), since `viewScript` never fires in that case. These are enqueued on `is_singular('job')` and self-activate only if their trigger element is in the DOM.

### Auto-loader logic (`functions.php`)

1. Scans `modules/` for subdirectories
2. If `module.php` exists → `require` it (registers the block)
3. If `fields.php` exists → `require` it (registers ACF field group)

### ACF field groups

Fields are defined in `fields.php` using `acf_add_local_field_group()` on the `acf/include_fields` hook. They appear in WP Admin → ACF → Field Groups as read-only "Local" entries. The field group name follows the pattern `{slug}_fields` (e.g. `hero_fields`).

### Block naming

All blocks use the `acf/` namespace: `acf/{slug}` (e.g. `acf/hero`, `acf/contact-form`).

---

## FSE Templates & Template Parts

| Location | Purpose |
|----------|---------|
| `templates/` | Full page templates (e.g. `single-job.html`) |
| `parts/` | Reusable template parts (header, footer, sidebar) |

Template parts reference ACF blocks directly:
```html
<!-- parts/header.html -->
<!-- wp:acf/header /-->
```

### CPT Templates

Single post type templates (e.g. `single-job.html`) live in `templates/` like any other template. WordPress automatically applies them based on the filename — `single-{post-type}.html` is used when rendering a single post of that type.

To add a new CPT template, create `templates/single-{post-type}.html`.

> **Note:** CPT templates live in `templates/` and are picked up by WordPress automatically by filename.

---

## Custom Post Types & Taxonomies

Defined in `data/cpt/`, auto-loaded by `functions.php` via `get_file_includes('data/cpt')`.

### Post types

| File | Post type | Notes |
|------|-----------|-------|
| `job.php` | `job` (labelled **Vacatures**) | Front-facing label is Dutch; internal slug stays `job` |
| `content-post.php` | `content` | Generic content/blog post type |

Per-job ACF fields live in `job-fields.php` (Title, Excerpt, Description, Location, Salary). All other job attributes are taxonomies, not meta.

### Taxonomies

All registered in `data/cpt/job-taxonomies.php`, attached to `job`, hierarchical (checkbox UI), and exposed in REST:

| Key | Label (NL) | Purpose |
|-----|-----------|---------|
| `job_category` | Categorieën | Primary job category |
| `recruiter` | Recruiters | Recruiter shown on the job detail page |
| `dienstverband` | Dienstverbanden | Employment type |
| `opdrachtgever` | Opdrachtgevers | Client / employer |
| `branche` | Branches | Healthcare sector |
| `opleidingsniveau` | Opleidingsniveaus | Education level |
| `uren` | Aantal uren | Hours per week |

> **Recruiter is a taxonomy, not a CPT.** Recruiter contact details (role, phone, email, photo) are ACF fields attached to `recruiter` *terms*, defined in `data/cpt/recruiter-fields.php`. Read the first recruiter term on a job with the `pd_first_term_name()` / `get_the_terms()` helpers in `includes/functions/job-filters.php`.

---

## Options Page (Site Settings)

A single ACF options page registered in `data/options/options-page.php` holds all editor-managed global copy and integration settings, grouped into sections:

- **General** — favicon, etc.
- **Contact** — WhatsApp URL (drives the floating button), contact details
- **Footer** — incl. Google Reviews widget ID (powers the testimonials slider)
- **Integrations** — Google Maps API key
- **RecruitNow** — Cockpit URL + application form IDs for the apply/enrollment widgets
- **Job Details Page Settings** — shared copy across every single-job page (hero CTA, FAQ, application section, etc.)

Read with `get_field('group_name', 'option')`.

---

## Components

Reusable UI elements as PHP functions — **one function per file**, flat in `components/`. Auto-loaded by `functions.php` via `get_file_includes('components')`, so each `pd_*` function is available in any template.

```
components/
├── heading-block.php          # pd_heading_block()
├── slider.php                 # pd_slider()
├── job-card.php               # pd_job_card()
├── job-card-scroll.php        # pd_job_card_scroll()
├── job-application-form.php    # fallback apply form
├── testimonial-card.php       # pd_testimonial_card()
├── open-sollicitatie-cta.php   # pd_open_sollicitatie_cta()
├── content-card.php · usp-card.php · accordion.php
├── form-checkbox.php · jobs-grid.php · marquee.php
```

Each function takes an associative array of props. See `docs/conventions.md` for authoring rules.

---

## CSS Pipeline

Tailwind v4 is compiled from `assets/css/app.css` by Vite into `assets/css/tailwind.css`. The entry file declares both the design tokens and the source globs:

- `@theme { … }` — all design tokens (colors, fonts, sizes) as CSS custom properties; Tailwind generates utilities from these (`bg-primary`, `text-lg`, …)
- `@source` globs — scan `modules/**/*.php`, `components/**/*.php`, `templates/**/*.html`, `parts/**/*.php` for class usage

Enqueued in `includes/hooks/enqueue.php`:

| File | Purpose |
|------|---------|
| `tailwind.css` | Compiled Tailwind utilities + token variables |
| `components.css` | Reusable BEM component styles (`.btn`, `.container`, …) |
| `modules/{slug}/style.css` | Block-scoped styles |

> Tailwind v4 only emits a token variable (e.g. `--color-error`) if a generated utility actually uses it. If you need a token in raw CSS but no utility references it, use the literal value instead.
