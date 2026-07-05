# Deployment

## Build for Production

```bash
npm run build
```

This compiles and minifies `assets/css/tailwind.css`. Always run this before deploying.

> **Important:** The production server has no Node.js or Vite installed, so `assets/css/tailwind.css` must be committed to the repo — it ships as a static file with the theme. Any time you change Tailwind classes, rebuild and commit it:
>
> ```bash
> npm run build
> git add assets/css/tailwind.css
> git commit -m "chore: rebuild tailwind"
> git push
> ```

---

## Package for wp-admin Upload (Staging)

For staging we deploy by uploading a `.zip` through **Appearance → Themes → Add New → Upload Theme** in wp-admin. Build the zip from the **parent `themes` directory** so the archive wraps a `direct-vacature-paddap-theme/` folder — that's the structure WordPress's installer expects.

Windows (PowerShell — `tar` ships with Windows 10+, no extra install):

```powershell
cd "C:\Users\Jerson\Local Sites\direct-vacature\app\public\wp-content\themes"
tar -a -c -f direct-vacature-paddap-theme.zip --exclude='.git' --exclude='node_modules' --exclude='.DS_Store' direct-vacature-paddap-theme
```

macOS / Linux:

```bash
cd /path/to/wp-content/themes
tar -a -c -f direct-vacature-paddap-theme.zip --exclude='.git' --exclude='node_modules' --exclude='.DS_Store' direct-vacature-paddap-theme
```

Output: `themes/direct-vacature-paddap-theme.zip`. Upload that file in wp-admin.

Notes:
- `-a` picks the archive format from the extension (`.zip`).
- `--exclude` matches anywhere in the tree, so nested files (e.g. `.git/objects/...`) are dropped too.
- Always exclude `.git` (keeps the archive small and avoids leaking history) and `node_modules` (huge; rebuilt from `package.json`).
- **Always run `npm run build` first** so `assets/css/tailwind.css` is up to date before zipping — the server can't rebuild it.

---

## Upload to Server (Production)

Upload the theme folder to `wp-content/themes/` on the server. Exclude the following:

```
node_modules/
.git/
```

Using rsync:

```bash
rsync -av --exclude='node_modules' --exclude='.git' ./ user@server:/path/to/wp-content/themes/paddap-modules-wp-theme/
```

---

## Cache Busting

`functions.php` uses a `ver()` helper for stylesheet versioning:

```php
function ver() {
    $env = 'DEV';
    return $env == 'DEV' ? time() : '1.0.0';
}
```

Before deploying, set `$env = 'PROD'` so WordPress uses the theme version string instead of `time()` on every request:

```php
function ver() {
    $env = 'PROD';
    return $env == 'DEV' ? time() : '1.0.0';
}
```

> Update the version string in `style.css` and `package.json` when releasing a new version.

---

## Seeding Gravity Forms

The theme manages four Gravity Forms in code (Contact, Employer Contact, Direct Job Application, Open Job Application). Definitions live in [`includes/functions/seed-gravity-forms.php`](../includes/functions/seed-gravity-forms.php) → `pd_gf_form_definitions()`. The seeder is **idempotent** — forms are matched by title and updated in place (existing form IDs preserved), so it's safe to run repeatedly.

There are three ways to trigger the seed; pick whichever fits the environment.

### 1. Tools → Seed Forms (wp-admin)

The simplest path on staging / production where shell access isn't available.

1. Log in to wp-admin.
2. Sidebar: **Tools → Seed Forms**.
3. Review the table of forms managed by the theme (shows the current form ID for each, or "not seeded" if it hasn't been created yet).
4. Click **Run seed**.

The page reloads with a per-form result table (CREATED / UPDATED / SKIPPED). Re-runnable any time — clicking it again won't duplicate forms.

The button is disabled if the Gravity Forms plugin isn't active. Capability gated to `manage_options` (admins only) and CSRF-protected with a nonce.

### 2. Theme (re)activation

When the theme is (re)activated, an `after_switch_theme` hook automatically runs the same seeder. So on the very first activation after deployment, the forms are seeded automatically with no further action.

Note: WordPress themes have no separate "deactivate" action — to re-fire the hook you'd need to **switch to a different theme** and then switch back. That works but is awkward (menu→location assignments get lost when switching themes). Use Tools → Seed Forms instead for re-seeds.

### 3. WP-CLI / Site Shell

```bash
wp eval-file wp-content/themes/direct-vacature-paddap-theme/data/seeds/gravity-forms.php
```

Useful for local dev (LocalWP → Site Shell) and any host where you have shell access. Prints a row per form to stdout.

### Editing the form definitions

To change a field or add a form: edit `pd_gf_form_definitions()`, commit, deploy, then re-run the seed. The function returns plain PHP arrays in the same shape Gravity Forms uses for JSON import/export — easiest workflow is to build the form once in the GF UI, export it to JSON, then convert to a PHP array.

Because IDs differ per environment (local vs staging vs production), templates should look up form IDs by title via the helper:

```php
$form_id = pd_gf_id_by_title('Contact Form');
```

Don't hardcode integers — they won't match across environments.

---

## Post-Deploy Checklist

ACF field groups and CPTs/taxonomies register automatically from code on activation — no DB import needed. After deploying to a fresh environment, verify the editor-managed config:

- [ ] **Site Settings** filled in: favicon, WhatsApp URL, Google Reviews widget ID, Google Maps API key, RecruitNow Cockpit URL + form IDs, Job Details Page Settings copy
- [ ] Each **Vacature** has its **ATS-ID** set (required for the RecruitNow apply widget)
- [ ] Permalinks flushed (Settings → Permalinks → Save) so the new taxonomy rewrite rules (`/categorie/`, `/recruiter/`, etc.) resolve
- [ ] `assets/css/tailwind.css` is the freshly built file (server has no Node to rebuild it)
- [ ] **Gravity Forms seeded** — visit **Tools → Seed Forms** and confirm every form shows a Form ID (theme activation seeds them automatically, but verify after a fresh deploy)
