# WordPress Snippets

[![Lint](https://github.com/clickex-ltd/wordpress-snippets/actions/workflows/lint.yml/badge.svg)](https://github.com/clickex-ltd/wordpress-snippets/actions/workflows/lint.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Small, single-purpose snippets [Clickex](https://clickex.ca) reuses across WordPress builds — mostly Bricks Builder and Breakdance sites.
Each file stands on its own, is commented, and does one thing.

## PHP

| Snippet | What it does |
|---|---|
| [`noindex-non-production.php`](php/noindex-non-production.php) | Adds `noindex, nofollow` on anything that isn't the live domain — staging copies can't leak into Google |
| [`google-tag-manager.php`](php/google-tag-manager.php) | Loads a GTM container without a plugin; skips admins and page-builder editors |
| [`disable-comments.php`](php/disable-comments.php) | Turns comments off site-wide and removes them from the admin |
| [`limit-revisions.php`](php/limit-revisions.php) | Caps stored revisions to keep builder-heavy databases lean |
| [`login-branding.php`](php/login-branding.php) | Puts the site's logo on the login screen and links it home |

## CSS

| Snippet | What it does |
|---|---|
| [`fluid-type.css`](css/fluid-type.css) | A `clamp()` type scale (360 → 1440px) to map onto builder variables |
| [`reduced-motion.css`](css/reduced-motion.css) | Respects the visitor's *reduce motion* setting, including builder animations |
| [`visually-hidden.css`](css/visually-hidden.css) | Screen-reader-only utility class with a focusable variant |

## How to use

- **PHP** — paste into a child theme's `functions.php`, or save as a file in `wp-content/mu-plugins/` so it survives theme changes. If you use a snippets plugin (WPCodeBox, Code Snippets, etc.), drop the opening `<?php` line.
- **CSS** — paste into the builder's global CSS, or your child theme stylesheet.

Test on staging first. Anything marked `← edit` needs a value for your site.

## Related

- [bricks-child-starter](https://github.com/clickex-ltd/bricks-child-starter) — our Bricks child theme, which bundles several of these.
- [website-launch-playbook](https://github.com/clickex-ltd/website-launch-playbook) — the checklists these snippets support.

## License

[MIT](LICENSE) © Clickex Ltd.
