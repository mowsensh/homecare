# CLAUDE.md — Great Homecare Services

Read this in full before writing code, and re-check §10 "Definition of
done" before declaring any milestone finished.

The detailed design-system rules live in
`.claude/skills/ghc-design-system/`. **Load that skill before building or
editing any page, template, component or stylesheet.** This file covers
the project shape; the skill covers how to build within it.

---

## 1. What we're building

A WordPress brochure website for Great Homecare Services, a non-medical
home care agency serving Toronto and the GTA. Twelve pages, phase one.

The client rejected their previous site as unprofessional, unfinished,
messy, generic, and not visually reading as home care. **Nothing from the
old site may be reused** — no layouts, wording, images, colours, icons or
structure. It exists only as a negative reference.

The site must feel warm, trustworthy, professional, family-oriented and
calm. It must not feel clinical, hospital-like, generic, cold,
tech-startup-like, flashy, cheap or crowded.

**No page builder.** The original brief assumed Elementor; that was
dropped. Pages are hand-built PHP templates composed from a token-driven
component library.

## 2. Status

**Phase one is the design system, the site shell, and the Home page as a
reference implementation.** All three are built.

Not built yet, and deliberately so:

- The other eleven pages — About, Services, Caregivers, Testimonials,
  Contact, Careers, FAQ, Resources, and the three legal pages. The
  navigation menus already point at their final URLs, so those links
  return 404 until each page exists. That is the expected state.
- ACF and its field groups (phase two)
- Contact and careers form wiring — the field components are styled, but
  routing, autoresponders and spam protection need real mailboxes
- Schema, XML sitemap, robots and Open Graph — deferred until the final
  domain is live, so no staging URL is ever baked into metadata

## 3. Environment

Apache serves this directory on port 8081. The workspace proxy publishes
it with the port in the hostname, on standard HTTPS:

```
https://8081--main--mowsen-dev--mohsen-shafie.workspace.levion.io
```

Do not append `:8081` to that hostname — the proxy listens on 443.

A separate, unrelated project runs on port 8080 (`/home/coder/wp-starter`).
Leave it alone.

- WordPress 7.0.4, PHP 8.2, MariaDB 10.11, WP-CLI 2.12
- Database `homecare`, user `wpuser`, host `127.0.0.1`
- Admin credentials in `.admin-credentials` (mode 600)
- `WP_DEBUG` and `WP_DEBUG_LOG` are on; `WP_DEBUG_DISPLAY` is off.
  **Check `wp-content/debug.log` after any change** — it should stay empty.
- Composer is not installed. Node 24 and npm 11 are available.
- Search engine indexing is discouraged while staging. Turn it on at launch.

## 4. Folder structure

```
homecare/
├── CLAUDE.md                      this file
├── .claude/skills/ghc-design-system/
│   ├── SKILL.md                   load this before building anything
│   └── references/                tokens, components, content facts, contrast
├── docs/design-system.md          onboarding — start here if you are new
├── tools/check-contrast.mjs       WCAG assertion over the palette
└── wp-content/themes/great-homecare/
    ├── style.css                  header only — real styles live in assets/
    ├── theme.json                 tokens mirrored into the block editor
    ├── functions.php              version define + requires, nothing else
    ├── inc/
    │   ├── brand.php              business facts — single source of truth
    │   ├── setup.php              theme supports, menus, image sizes
    │   ├── enqueue.php            asset manifest + filemtime versioning
    │   └── template-tags.php      ghc_component(), ghc_section(), ghc_icon()
    ├── assets/
    │   ├── css/tokens.css         START HERE — the design system
    │   ├── css/{base,layout,utilities}.css
    │   ├── css/components/*.css   one per component
    │   ├── css/styleguide.css     styleguide chrome only, not shipped sitewide
    │   ├── js/navigation.js       the only JavaScript
    │   ├── fonts/                 Fraunces + Nunito Sans, self-hosted woff2
    │   └── img/icons.svg          sprite
    ├── template-parts/components/ 17 components
    ├── template-parts/sections/   9 page bands
    ├── page-templates/styleguide.php
    ├── front-page.php             Home — the reference implementation
    └── header.php footer.php page.php index.php single.php archive.php
        search.php searchform.php 404.php
```

## 5. Conventions

| Area | Rule |
|---|---|
| Prefixes | PHP `ghc_` / `GHC_`, CSS `--ghc-*` and `.ghc-*`, text domain `great-homecare` |
| `functions.php` | Thin. Version constant plus requires. Behaviour goes in the matching `inc/` file |
| File headers | Every PHP file opens with `defined( 'ABSPATH' ) \|\| exit;` and a `@package great-homecare` docblock |
| Escaping | Escape late, sanitize early. `esc_html` / `esc_attr` / `esc_url` / `wp_kses_post` on output |
| Templates | No business logic. Templates compose and echo; they do not query |
| Asset versions | `filemtime()`, never a hardcoded string. There is no version to forget to bump |
| Colours | Semantic tokens only. A literal colour outside `tokens.css` is a bug — including inside a data URI or an `rgb()` with alpha. Use `color-mix()` for translucency |
| Business facts | `ghc_brand()`. A hardcoded phone number or address is a bug |

### Asset build

Component stylesheets are authored separately and concatenated for
shipping:

```bash
node tools/build-css.mjs           # 21 requests -> 1, ~7 KB gzipped
node tools/build-css.mjs --clean   # remove the build
node tools/check-contrast.mjs      # assert the palette still passes AA
```

Run the build after any stylesheet change. Forgetting is safe rather than
broken: `inc/enqueue.php` serves `main.min.css` only when it is at least
as new as every source, and otherwise loads the sources individually. A
stale build is never served.

## 6. How to build a page

Copy `front-page.php`. A page template is a list of `ghc_section()` calls
and nothing else.

If a page needs a band that does not exist, add a file to
`template-parts/sections/` built from existing components. If it needs a
component that does not exist, add one to `template-parts/components/`
with a matching stylesheet in `assets/css/components/` — the enqueue
manifest picks it up automatically.

Full argument contracts:
`.claude/skills/ghc-design-system/references/components.md`.

## 7. Styleguide

`/styleguide` renders every token and component using the same code the
live pages use, so it cannot drift from what ships.

Check any new or changed component against all three surfaces there
before using it. It is `noindex` and absent from every menu.

## 8. Content rules

These are client requirements, not preferences. Full detail in
`.claude/skills/ghc-design-system/references/content-facts.md`.

- Canadian English throughout
- No medical or clinical language — this is a non-medical agency
- No invented facts: no caregiver counts, licence numbers,
  certifications, awards, ratings or unconfirmed memberships
- No invented testimonials, no placeholder names, no fake reviews
- No lorem ipsum, no placeholder text, no "coming soon"
- The tagline always carries its ® symbol
- Office hours and 24/7 care availability are always distinct
- Nothing portal-shaped — no login, dashboard or account area, not even
  a dead link

## 9. Suggested build order for the remaining pages

1. Services — highest traffic value, and the anchor targets the Home
   cards already link to
2. Contact — the primary conversion path
3. About
4. Caregivers
5. FAQ (accordion component is ready)
6. Careers
7. Legal pages: Privacy Policy, Terms of Service, Accessibility Statement
8. Resources archive (templates already exist; hide from nav until it has
   content)
9. Testimonials — only once real, consented quotes exist

Then: ACF field groups, form wiring, schema and metadata, performance
pass, full responsive and accessibility QA, client walkthrough, launch.

## 10. Definition of done

For any page or component:

- [ ] Page template is `ghc_section()` calls only; no bespoke markup
- [ ] No hex values outside `assets/css/tokens.css`
- [ ] No hardcoded phone, address, email, hours or tagline
- [ ] Tagline renders with ® everywhere it appears
- [ ] `node tools/check-contrast.mjs` passes
- [ ] `php -l` clean on every changed file
- [ ] `wp-content/debug.log` empty after loading the page
- [ ] Renders 360 → 1920px with no horizontal scroll and no overlap
- [ ] Keyboard-only pass: every focus state visible, nothing unreachable
- [ ] Tap targets ≥ 44px
- [ ] One H1, headings in logical order, no level skipped
- [ ] Every `aria-labelledby` resolves to an existing id
- [ ] Checked on all three surfaces in `/styleguide`
- [ ] No invented claim, placeholder, lorem ipsum or "coming soon"
- [ ] Nothing from the old website has been reused
