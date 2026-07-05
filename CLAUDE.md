# PADDAP Modules WP Theme

Custom WordPress block theme (v1.4) using ACF blocks, Full Site Editing, and Tailwind CSS v4.

## Git Workflow

- Push directly to `main` only when the user explicitly says so
- **One branch per feature/chore** — keep changes independent and reviewable
- Branch naming: `feat/`, `chore/`, `fix/`, `refactor/`, `docs/` prefixes
- Never include `Co-Authored-By: Claude` or any AI attribution in commit messages

```bash
git checkout -b feat/my-feature   # branch from main
# make changes
git push -u origin feat/my-feature
# open PR on GitHub
```

## Dev Workflow

```bash
npm run dev    # watch mode — rebuilds assets/css/main.css on save
npm run build  # one-time production build (minified)
```

## Module Architecture

Each module lives in `modules/{name}/` and is auto-loaded by `functions.php`:

```
modules/hero/
├── block.json    # ACF block registration (acf/hero-block)
├── module.php    # register_block_type(__DIR__)
├── template.php  # PHP template using ACF fields
├── style.css     # Block-scoped styles
└── script.js     # Optional JS
```

To add a new module: create a new subdirectory with `block.json` + `module.php` + `template.php`. The auto-loader picks it up automatically.

## Tailwind CSS

- Entry point: `assets/css/app.css`
- Output: `assets/css/tailwind.css` (compiled by Vite, don't edit)
- Sources scanned: `modules/**/*.php`, `components/**/*.php`, `templates/**/*.html`, `parts/**/*.php`
- Uses Tailwind v4 with `@tailwindcss/vite`

### Styling rule — Tailwind always, CSS never (except when impossible)

**All styles go in Tailwind utility classes on the element.** Writing CSS in `.css` files is the last resort — only when Tailwind physically cannot express the style.

- ✅ Use Tailwind for everything: layout, spacing, colour, typography, font-size, font-weight, borders, shadows, transitions, responsive variants, arbitrary values (`text-[22px]`, `lg:text-[30px]`, `bg-[#002497]`)
- ✅ CSS-only exceptions (the complete list): multi-layer `background` gradients, `::before`/`::after` pseudo-elements, `font-size: inherit` / `font-family: inherit` to defeat global resets, complex JS-set `transition` strings, global resets that target generated markup (WYSIWYG output, GF-rendered HTML)
- ❌ Never write CSS for anything Tailwind can express — including font sizes, weights, colours, spacing, max-width
- ❌ Never use `style="..."` inline attributes for anything Tailwind can express — only for dynamic runtime values (e.g. a pixel value from a PHP field, a JS-computed gradient)
- ✅ If the linter suggests a canonical class (e.g. `max-w-265` instead of `max-w-[1060px]`), always use the canonical form

### Production deployment

The server has no Node/Vite — `assets/css/tailwind.css` must be committed to the repo so it ships with the theme. Always run `npm run build` before pushing if you changed any Tailwind classes:

```bash
npm run build
git add assets/css/tailwind.css
git commit -m "chore: rebuild tailwind"
git push
```

## Packaging / Deployment

See [`docs/deployment.md`](docs/deployment.md) for the full workflow — building the zip for the wp-admin upload on staging, the rsync flow for production, and the post-deploy checklist.

## Asset Enqueueing

Managed in `includes/hooks/enqueue.php`. Uses `ver()` from `functions.php` for cache-busting — returns `time()` in dev, theme version in prod.

## Key Files

| File | Purpose |
|------|---------|
| `functions.php` | Theme setup, auto-loader, `ver()` helper |
| `includes/hooks/enqueue.php` | CSS/JS enqueue |
| `includes/functions/load_post_types.php` | CPT loader utility |
| `data/cpt/job.php` | Job custom post type |
| `theme.json` | FSE theme config |
| `vite.config.js` | Vite + Tailwind build config |

## Templates

FSE templates in `templates/`, template parts in `parts/`. Custom single templates: `single-job.html`.

## Dependencies

- WordPress 6.7+
- Advanced Custom Fields (ACF) — required for block field management

---

## Component Conventions

Components are CSS classes defined in `assets/css/components.css`. PHP is used only for logic — ACF field retrieval, conditionals, loops. Write plain HTML in templates.

### CSS naming: BEM

- `.btn`, `.btn--primary`, `.btn--sm`
- `.container`, `.container--lg`, `.container__inner`

### Usage in templates

```html
<a href="/contact" class="btn btn--primary btn--md">Contact</a>

<div class="container container--lg">
    <div class="container__inner">
        ...content...
    </div>
</div>
```

Use Tailwind utilities for one-off overrides. All structural/reusable styles go in `components.css`.
