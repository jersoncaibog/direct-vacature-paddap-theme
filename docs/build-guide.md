# Sections & Components Guide

This is the build plan for the site redesign. Each **section** below becomes a module in `modules/{slug}/` (see `docs/architecture.md` for the required `block.json` / `module.php` / `template.php` / `fields.php` files). Each **component** is a reusable `pd_*()` PHP function in `components/`, shared across multiple sections.

Paste the relevant Figma screenshot(s) under each heading's `**Figma reference**` line before implementation starts.

---

## Sections overview

| # | Section | Module |
|---|---------|--------|
| 1 | Header | `modules/header/` |
| 2 | Footer | `modules/footer/` |
| 3 | Hero | `modules/hero/` |
| 4 | Card Grid | `modules/card-grid/` |
| 5 | Highlights Stats | `modules/highlights-stats/` |
| 6 | CTA Card | `modules/cta-card/` |
| 7 | Job Listing | `modules/job-listing/` |
| 8 | Job Alert | `modules/job-alert/` |
| 9 | Job Details | `modules/job-details/` |
| 10 | Content Details | `modules/content-details/` |
| 11 | Job Application | `modules/job-application/` |
| 12 | Company Info | `modules/company-info/` |
| 13 | Content Overview | `modules/content-overview/` |
| 14 | Image + Text | `modules/image-text-section/` |
| 15 | Testimonials | `modules/testimonials/` |
| 16 | Contact | `modules/contact-section/` |
| 17 | Employer Contact | `modules/employer-contact-section/` |
| 18 | Open Application | `modules/open-application/` |
| 19 | 404 | `modules/404-section/` |

---

## 1. Header

**Module:** `modules/header/`

**Features:**
- Logo
- Nav items
- Primary CTA button
- Favorites icon

**Figma reference:**

![alt text](../assets/build-guide/image-38.png)

---

## 2. Footer

**Module:** `modules/footer/`

**Features:**
- Column groups (links)
- Copyright line
- Legal links

**Figma reference:**

![alt text](../assets/build-guide/image-39.png)

---

## 3. Hero

**Module:** `modules/hero/`

**Features:**
- Heading (+ optional highlighted word)
- Subheading (optional)
- Search bar (optional — keyword + location + button, uses `pd_search_bar()`)
- CTA buttons (optional repeater, max 2)
- Popular tags / pills row (optional)
- Inline stats row (optional)
- Background: image / video / solid color / none

**Figma reference:**

![alt text](../assets/build-guide/image.png)
![alt text](../assets/build-guide/image-1.png)
![alt text](../assets/build-guide/image-2.png)
![alt text](../assets/build-guide/image-3.png)
![alt text](../assets/build-guide/image-4.png)
![alt text](../assets/build-guide/image-5.png)
![alt text](../assets/build-guide/image-6.png)
![alt text](../assets/build-guide/image-7.png)

---

## 4. Card Grid

**Module:** `modules/card-grid/`

**Features:**
- Heading (+ highlighted word) + optional subheading
- Columns: 3 / 4 / 5 / 6
- Theme: default (cream section / white cards) or reversed
- Card variant: `stacked` (icon top + title + description) / `inline` (icon left + description only) / `image` (image only, no text)
- Content alignment: `left` / `center`
- Cards repeater — icon/image, title (optional per variant), description
- Bottom CTA button (optional)
- Uses `pd_content_card()` component

**Figma reference:**

![alt text](../assets/build-guide/image-8.png)
![alt text](../assets/build-guide/image-9.png)
![alt text](../assets/build-guide/image-10.png)
![alt text](../assets/build-guide/image-11.png)
![alt text](../assets/build-guide/image-12.png)
![alt text](../assets/build-guide/image-13.png)
![alt text](../assets/build-guide/image-14.png)
![alt text](../assets/build-guide/image-15.png)
![alt text](../assets/build-guide/image-16.png)

---

## 5. Highlights Stats

**Module:** `modules/highlights-stats/`

**Features:**
- Heading (+ highlighted word)
- 4-column stat grid (number + label)

**Figma reference:**

![alt text](../assets/build-guide/image-17.png)

---

## 6. CTA Card

**Module:** `modules/cta-card/`

**Features:**
- Heading (+ highlighted word), body text
- Two CTA buttons (primary/secondary)
- Side panel: heading + benefits list (icon + text repeater)
- Background: dark/solid color

**Figma reference:**

![alt text](../assets/build-guide/image-18.png)
![alt text](../assets/build-guide/image-19.png)

---

## 7. Job Listing

**Module:** `modules/job-listing/`

**Features:**
- Job source: all jobs / manual selection / related to current job / related to current employer / user favorites
- Heading (+ highlighted word) + optional subheading
- Show jobs count (toggle)
- Filters (toggle — keyword, location, sector, type, as pill dropdowns)
- Columns: 2 / 3
- Pagination style: numbered pagination / load more / none
- Bottom CTA button (optional — e.g. "Bekijk alle vacatures")
- Uses `pd_job_card()` and `pd_jobs_grid()` components

**Figma reference:**

![alt text](../assets/build-guide/image-20.png)
![alt text](../assets/build-guide/image-21.png)
![alt text](../assets/build-guide/image-22.png)
![alt text](../assets/build-guide/image-23.png)
![alt text](../assets/build-guide/image-24.png)

---

## 8. Job Alert

**Module:** `modules/job-alert/`

**Features:**
- Heading, subheading
- Email input + submit button

**Figma reference:**

![alt text](../assets/build-guide/image-25.png)

---

## 9. Job Details

**Module:** `modules/job-details/`

**Features:**
- Title + category tag
- Quick info row (locatie / uren / salaris / contract)
- Content sections (over deze functie, wat ga je doen, wat verwachten wij)
- Benefits — nested **Card Grid**
- Vergelijkbare vacatures — nested **Job Listing**
- Inline apply form — nested **Job Application**
- About employer — nested **Company Info**

**Figma reference:**

![alt text](../assets/build-guide/image-26.png)

---

## 10. Content Details

**Module:** `modules/content-details/`

**Features:**
- Breadcrumb
- Title + meta (date, read time)
- Share button
- Featured image
- WYSIWYG body (with quote/callout block support)
- "Key points" boxed list

**Figma reference:**

![alt text](../assets/build-guide/image-27.png)

---

## 11. Job Application

**Module:** `modules/job-application/`

**Features:**
- Heading, subheading
- Form fields: naam, email, telefoon, motivatie, cv upload
- Submit button
- Shares form fields with **Open Application**

**Figma reference:**

![alt text](../assets/build-guide/image-28.png)

---

## 12. Company Info

**Module:** `modules/company-info/`

**Features:**
- Heading (+ highlighted word) + body text
- Inline stat badges (icon + number + label repeater)
- Info card: "Bedrijfsinformatie" heading, icon+label+value rows (locatie, bedrijfsgrootte, website)
- CTA button ("Bekijk werkgever pagina")

**Figma reference:**

![alt text](../assets/build-guide/image-29.png)

---

## 13. Content Overview

**Module:** `modules/content-overview/`

**Features:**
- Post type source: content / werkgever (employer)
- Heading, subheading, search bar (optional)
- Category/sector filter dropdown (optional)
- Card grid (image, category label, title, excerpt, "Lees"/link)
- Load more / pagination

**Figma reference:**

![alt text](../assets/build-guide/image-30.png)

---

## 14. Image + Text

**Module:** `modules/image-text-section/`

**Features:**
- Eyebrow label
- Heading + underline
- Subheading
- Up to 2 CTAs
- Image
- Reversible column order
- Inline stats row (optional)

**Figma reference:**

![alt text](../assets/build-guide/image-31.png)
![alt text](../assets/build-guide/image-32.png)

---

## 15. Testimonials

**Module:** `modules/testimonials/`

**Features:**
- Heading (+ highlighted word)
- 3-column quote cards (quote, avatar, name, role, star rating)

**Figma reference:**

![alt text](../assets/build-guide/image-33.png)

---

## 16. Contact

**Module:** `modules/contact-section/`

**Features:**
- Heading (centered), subheading
- Form: voornaam/achternaam/email/telefoon/onderwerp/bericht
- Sidebar: other contact methods (email/phone/address)
- "Snel antwoord nodig?" FAQ CTA box

**Figma reference:**

![alt text](../assets/build-guide/image-35.png)

---

## 17. Employer Contact

**Module:** `modules/employer-contact-section/`

**Features:**
- Heading (left-aligned) + body text, in the same column as the contact methods
- Contact methods: email, phone (no address)
- Form: voornaam/bedrijf/email/telefoon/onderwerp/bericht
- No FAQ CTA box

**Figma reference:**

![alt text](../assets/build-guide/image-34.png)

---

## 18. Open Application

**Module:** `modules/open-application/`

**Features:**
- Heading + intro text
- Form fields: voornaam/achternaam/email/telefoon/gewenste functies/sector/locatie/motivatie/cv upload
- Sidebar: "Hoe werkt het" numbered steps, "Voordelen" checklist, "Nog een vacature gezien" CTA box
- Shares form fields with **Job Application**

**Figma reference:**

![alt text](../assets/build-guide/image-36.png)

---

## 19. 404

**Module:** `modules/404-section/`

**Features:**
- Heading ("404"), subheading, description
- Primary CTA button
- Quick-link cards (icon + title + description + link, repeater)
- Help text + link

**Figma reference:**

![alt text](../assets/build-guide/image-37.png)

---

## Components

### Heading Block

**Function:** `pd_heading_block()`

**Features:**
- Heading text
- Highlighted text field (renders as the highlighted/accented portion of the heading)
- Subheading (optional — only renders if content is present)

**Figma reference:**

![alt text](../assets/build-guide/image-40.png)

---

### Search Bar

**Function:** `pd_search_bar()`

**Figma reference:**

![alt text](../assets/build-guide/image-41.png)
![alt text](../assets/build-guide/image-42.png)

---

### Job Card

**Function:** `pd_job_card()`

**Figma reference:**

![alt text](../assets/build-guide/image-47.png)
![alt text](../assets/build-guide/image-48.png)
![alt text](../assets/build-guide/image-46.png)

---

### Content Card

**Function:** `pd_content_card()`

**Figma reference:**

![alt text](../assets/build-guide/image-49.png)


---

## Build checklist (per section)

Reference: `docs/architecture.md` and `docs/conventions.md`

1. `modules/{slug}/block.json` — block registration
2. `modules/{slug}/module.php` — `register_block_type(__DIR__)`
3. `modules/{slug}/fields.php` — ACF field group (`acf_add_local_field_group`)
4. `modules/{slug}/template.php` — render using Tailwind utility classes only (see CLAUDE.md styling rule — no custom CSS unless physically impossible in Tailwind)
5. `modules/{slug}/style.css` / `script.js` — optional, only for the CSS-only exceptions listed in CLAUDE.md
6. Run `npm run build` and commit `assets/css/tailwind.css` before pushing
