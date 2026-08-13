# Great Homecare design system — getting started

You are about to build a page for the Great Homecare Services site. This
page gets you set up in about five minutes.

The system is deliberately small: **five things to learn and everything
else follows.**

## 1. Look at it first

Open `/styleguide` on the running site:

```
https://8081--main--mowsen-dev--mohsen-shafie.workspace.levion.io/styleguide/
```

Every token and component is rendered there by the same code the live
pages use, so it cannot drift from what ships. The colour swatches and
contrast table are computed live in PHP.

Then look at `front-page.php`. That is the reference implementation and
the pattern you are copying.

## 2. Install the skill in your Claude Code setup

The design system ships as a Claude Code skill so an agent building a
page follows the same rules a person would.

It lives in this repository at `.claude/skills/ghc-design-system/`.
Claude Code picks up skills from `~/.claude/skills/`, so link it:

```bash
ln -s "$PWD/.claude/skills/ghc-design-system" ~/.claude/skills/
```

A symlink rather than a copy, so you get updates when the system changes.
Copy it instead if you prefer to pin a version.

Verify it loaded by running `/help` in Claude Code, or just start a task
that touches the theme — the skill's description triggers on any work
inside `wp-content/themes/great-homecare`.

Also read `CLAUDE.md` in the repository root. Claude Code loads it
automatically; it covers project shape, conventions and the definition of
done.

## 3. The five things

**Pages are section calls.** A page template contains `ghc_section()`
calls and nothing else. No markup at page level, ever.

**Sections are components.** A section is one band of a page — a
`<section>` with a surface class, a container, and components inside.

**Components take arguments.** `ghc_component( 'button', array(...) )`.
They query nothing themselves, which is what will let ACF supply the same
data in phase two without touching component markup.

**Colours come from semantic tokens.** `--ghc-color-text`, not
`--ghc-navy-800`, and never a raw hex. The surface class re-maps the
semantic layer, so a component dropped onto a navy band inverts by
itself. This is why no component has an inverse variant.

**Business facts come from `ghc_brand()`.** Phone, address, email, hours,
services, tagline, approved claims. One copy of each, so they cannot
drift apart.

## 4. Your first page

```php
<?php
/**
 * Template Name: About
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

get_header();

ghc_section( 'hero-page', array( 'title' => 'About us' ) );
ghc_section( 'differentiator' );
ghc_section( 'cta-final' );

get_footer();
```

Need a band that does not exist? Add it to `template-parts/sections/`,
built from existing components. Need a component that does not exist? Add
it to `template-parts/components/` with a stylesheet of the same name in
`assets/css/components/` — the enqueue manifest picks it up
automatically, no registration step.

## 5. Before you ship

Run through §10 of `CLAUDE.md`. The three that catch people most often:

```bash
node tools/check-contrast.mjs   # palette still passes AA
node tools/build-css.mjs        # rebuild the concatenated stylesheet

grep -rnE '#[0-9a-fA-F]{6}|%23[0-9a-fA-F]{6}|rgba?\([0-9]' \
  wp-content/themes/great-homecare/assets/css/components/
```

The grep should return nothing. A literal colour in a component
stylesheet means that component will not adapt when it lands on a navy
band — use a token, or `color-mix(in srgb, var(--ghc-navy-800) 14%,
transparent)` for a translucent overlay.

**About the build:** components are authored as one stylesheet each, and
`tools/build-css.mjs` concatenates them into `main.min.css` — 21 requests
down to 1. Forgetting to run it is safe: `inc/enqueue.php` serves the
build only when it is newer than every source, and otherwise falls back
to loading the sources individually. Larger, never stale.

Then load the page and check `wp-content/debug.log` is still empty.

## Where things are

| I want to… | Go to |
|---|---|
| See everything rendered | `/styleguide` |
| Change a colour, size or spacing | `assets/css/tokens.css` |
| Change a phone number, address, service | `inc/brand.php` |
| Look up a component's arguments | `.claude/skills/ghc-design-system/references/components.md` |
| Look up a token | `.claude/skills/ghc-design-system/references/tokens.md` |
| Check what I am allowed to write | `.claude/skills/ghc-design-system/references/content-facts.md` |
| Copy a page pattern | `front-page.php` |

## The rules that are not style preferences

The client set these, and the brief calls them non-negotiable:

- Nothing from the old website may be reused
- No invented content — no testimonials, caregiver counts, certifications,
  awards or ratings
- No medical or clinical language; this is a non-medical agency
- No placeholders, no lorem ipsum, no "coming soon"
- The tagline always carries its ® symbol
- Office hours and 24/7 care availability stay distinct
- WCAG AA is a floor — the audience includes seniors and low-vision users

Full detail, including the approved vocabulary and the complete list of
publishable claims, is in the skill's `content-facts.md`.
