# Direct Vacature — PADDAP Theme

Custom WordPress **block theme** for Direct Vacature, built on ACF blocks, Full Site Editing (FSE), and Tailwind CSS v4.

## Stack

- **WordPress FSE** — templates (`templates/`) and template parts (`parts/`)
- **ACF Pro blocks** — PHP-rendered blocks, field groups defined in code (`modules/`)
- **Tailwind CSS v4** — compiled via Vite from `assets/css/app.css`
- **PHP render components** — reusable `pd_*()` functions in `components/`

Requires WordPress 6.7+ and the Advanced Custom Fields (ACF) plugin.

## Development

```bash
npm install
npm run dev     # watch mode — rebuilds Tailwind on save
npm run build   # one-time production build (minified)
```

The production server has no Node/Vite, so the compiled `assets/css/tailwind.css`
is committed to the repo. **Always run `npm run build` and commit the result
before pushing** if you changed any Tailwind classes.

## Adding a module

Each block lives in `modules/{slug}/` and is auto-loaded by `functions.php`:

```
modules/{slug}/
├── block.json    # ACF block registration (acf/{slug})
├── module.php    # register_block_type(__DIR__)
├── template.php  # PHP template using ACF fields (Tailwind classes only)
├── fields.php    # ACF field group (acf_add_local_field_group)
└── style.css     # optional block-scoped styles
```

Create the folder with these files and the auto-loader picks it up — no manual registration.

## Styling

Styles go in **Tailwind utility classes** on the element. Custom CSS is a last
resort, reserved for what Tailwind cannot express (gradients, pseudo-elements,
styling generated markup). See `CLAUDE.md` for the full styling rule.

## Documentation

| Doc | Contents |
|-----|----------|
| [`CLAUDE.md`](CLAUDE.md) | Project conventions and workflow |
| [`docs/architecture.md`](docs/architecture.md) | Module system, CPTs, options page, CSS pipeline |
| [`docs/build-guide.md`](docs/build-guide.md) | Sections & components build plan |
| [`docs/conventions.md`](docs/conventions.md) | Module / field / block conventions |
| [`docs/setup.md`](docs/setup.md) | Local setup |
| [`docs/deployment.md`](docs/deployment.md) | Packaging & deployment |
| [`docs/integrations.md`](docs/integrations.md) | Third-party integrations |
