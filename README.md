# Utenga Creative Studios — landing page

Plain PHP + HTML + CSS + vanilla JS. No framework, no build step, no npm.

## Run it locally

```bash
php -S localhost:8000
```

Then open http://localhost:8000

## Structure

```
utenga-site/
  index.php               main page, assembles every section
  includes/
    data.php               all real content (site info, experiments, tech, philosophy)
    header.php              <head>, SEO/OG meta, opening <body>
    navigation.php          sticky nav + mobile menu
    project-card.php        renders one row in the "Lab" section
    footer.php               footer + closing tags + script include
  assets/
    css/style.css            full design system (tokens + components)
    js/main.js               nav toggle, scroll reveal, seam interaction, magnetic buttons
    images/                  put favicon.svg / og-image here
```

## Editing content

Everything you'll actually want to change lives in `includes/data.php`:

- `$site` — email, X handle, GitHub org links, tagline
- `$experiments` — the two real, currently-public repos. Add a new entry here
  the day you actually ship something new — don't backfill fake ones.
- `$tech_current` / `$tech_toolkit` — what's really in use
- `$philosophy` — the BUILD / BREAK / LEARN / REBUILD line in section 05

## Content rule (keep this)

The whole site is built on a "no invented achievements" rule — no fake
clients, stats, team members, or shipped products. When Utenga actually
ships something, add it to `$experiments` in `data.php` and it'll show up
automatically in the Lab section and (once there's enough of it) can graduate
into a proper "Work" section later.

## Adding a favicon / OG image

Drop files into `assets/images/`:
- `favicon.svg` — referenced in `includes/header.php`
- an OG image if you want richer link previews — add `og:image` meta tag in
  `includes/header.php` once you have one
