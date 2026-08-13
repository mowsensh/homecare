---
name: ghc-design-system
description: Use whenever building or editing any page, template, component or stylesheet for the Great Homecare Services site in wp-content/themes/great-homecare — page composition, design tokens, component argument contracts, brand facts, and the content rules the client set as non-negotiable.
---

# Great Homecare Services design system

The failure mode this skill exists to prevent: writing a page as bespoke
markup with hand-picked colours and hand-typed phone numbers. It renders
fine, it passes review, and six pages later the site is exactly the
"messy, generic, unprofessional" thing the client rejected the first time.

A page here is a list of section calls. Sections are built from
components. Components read tokens and brand facts. Work at the highest
level that will do the job, and drop a level only when it genuinely will
not.

Open `/styleguide` on the running site before you start. Every token and
component is rendered there by the same code the live pages use.

## The three rules

1. **Never hardcode a colour, size, or spacing value.** Use the tokens in
   `assets/css/tokens.css`. A hex value in a component stylesheet is a
   bug — it will not adapt when the component lands on a navy band.
2. **Never hardcode a business fact.** Phone, address, email, hours,
   services, tagline and approved claims all come from `ghc_brand()`. The
   brief requires these to be byte-identical everywhere; that is only
   true if there is one copy of each.
3. **Never invent content.** No testimonials, no caregiver counts, no
   certifications, no ratings, no "coming soon", no lorem ipsum. If the
   client has not confirmed it in writing, it does not go on the site.

## Building a page

A page template contains section calls and nothing else. Copy
`front-page.php` — it is the reference implementation.

```php
get_header();

ghc_section( 'hero-home' );
ghc_section( 'trust-strip' );
ghc_section( 'services-overview' );
ghc_section( 'cta-final' );

get_footer();
```

**Do** add a new file in `template-parts/sections/` when a page needs a
band that does not exist yet, and build it from existing components.
**Don't** write markup in a page template — that is how two pages end up
with two different service cards.

Every section follows this shape. The surface class is what makes bands
alternate; `.ghc-section` owns the vertical rhythm, so never set your own
page-level padding.

```php
<section class="ghc-section ghc-surface-soft" aria-labelledby="ghc-x-title">
	<div class="ghc-container">
		<?php ghc_component( 'section-header', array(
			'title' => 'Heading',
			'id'    => 'ghc-x-title',
		) ); ?>
	</div>
</section>
```

Surfaces are `ghc-surface-page` (cream), `ghc-surface-soft` (darker
cream) and `ghc-surface-inverse` (navy). Alternate them so bands read as
separate. Two adjacent sections on the same surface collapse their shared
padding automatically.

## Tokens

Full table in `references/tokens.md`. The rules that catch people out:

- **Do** reference semantic tokens (`--ghc-color-text`,
  `--ghc-color-accent`, `--ghc-color-heading`), never primitives
  (`--ghc-navy-800`). Semantic tokens are re-mapped by the surface class,
  which is why no component needs an inverse variant.
- **Don't** use `--ghc-gold-500` for anything that carries meaning on a
  light surface — it is 2.34:1 against cream and fails both AA text and
  non-text thresholds. It is legal as a button background, a thick
  divider or a wash. For gold that must be *read*, use
  `--ghc-color-accent`, which resolves to gold-700 on light and gold-500
  on navy.
- **Don't** give an input a `--ghc-color-border` hairline. Control
  boundaries need 3:1; use `--ghc-color-border-control`.
- **Do** run `node tools/check-contrast.mjs` after touching any colour.
  If it fails, the colour is wrong, not the test.
- **Don't** add a font weight below 400 for body copy, and don't request
  italic — only the upright face is loaded, so italic synthesises a
  slanted serif that looks broken.

## Components

Full argument contracts in `references/components.md`. Call them through
`ghc_component()`:

```php
ghc_component( 'button', array(
	'label' => ghc_brand( 'cta.primary_label' ),
	'url'   => home_url( '/contact/' ),
	'size'  => 'lg',
) );
```

Available: `button`, `section-header`, `card-service`, `card-post`,
`trust-strip`, `steps`, `quote`, `accordion`, `field`, `notice`,
`cta-band`, `media-figure`, `logo`, `phone-link`, `hours`, `area-list`,
`empty-state`.

- **Do** use `media-figure` for every image slot. With no `image_id` it
  renders an on-brand treatment at the right aspect ratio, so pages look
  finished before the client sends photography and gain nothing to fix
  when they do.
- **Do** use `hours` whenever office hours appear. It renders the table
  *and* the separate 24/7 care callout — the brief names merging those
  two as a high-risk mistake, because "Sunday: Closed" must never read as
  "no care on Sunday".
- **Don't** build an FAQ with JavaScript. `accordion` uses native
  `<details>`; the browser supplies keyboard support and state
  announcement for free.

## Brand facts

`ghc_brand( 'path.to.value' )`, or `ghc_brand_e()` to echo it escaped.
Full list in `references/content-facts.md`.

```php
ghc_brand( 'phone.display' );   // (416) 454-7887
ghc_brand( 'phone.link' );      // tel:+14164547887
ghc_brand( 'address.full' );    // 17 Buttonwood Ave, York, ON M6M 2H9, Canada
ghc_brand( 'tagline' );         // From Our Heart to Yours®
```

**The tagline always carries its ® symbol.** It is a registered mark, the
client called out corrupted versions specifically, and rendering it from
`ghc_brand()` is what guarantees it.

## Content rules

These come from the client and are not style preferences.

- **Do** write in Canadian English — neighbourhood, honour, centre,
  licence as a noun. The one exception is the approved differentiator
  statement, which reads "honor"; it is preserved verbatim and flagged
  for the client, so do not silently correct it.
- **Don't** use medical or clinical language: treatment, diagnosis,
  nursing care, clinical care, medical supervision, therapy, guaranteed
  recovery, medication administration. This is a non-medical agency and
  the wrong verb is a regulatory problem, not a tone problem.
  "Medication reminders" is a prompt — never management or
  administration.
- **Do** use the approved vocabulary: support, assistance, daily
  routines, comfort, companionship, independence, dignity, safety,
  personal preferences.
- **Don't** publish a caregiver count or team size. The approved wording
  is `ghc_brand( 'team_size' )`.
- **Don't** add a trust claim, membership, certification or award beyond
  `ghc_brand( 'trust_points' )` and `ghc_brand( 'membership' )`.
- **Don't** build anything portal-shaped — no login, no dashboard, no
  account area, not even a dead link. That is phase two and must not be
  visible.

## Accessibility

The audience includes seniors and low-vision users, so these are
requirements rather than aspirations.

- Interactive targets are at least 44px. Use `--ghc-tap-min`.
- Never remove the focus ring. `:focus-visible` is styled globally and
  adapts per surface.
- One `<h1>` per page. Pass `level` to `section-header` for correct
  order — never pick a heading level for its size.
- Icons are decorative by default. Pass `label` only when the icon is the
  sole carrier of meaning, or a screen reader reads the adjacent text
  twice.
- Labels are always visible. A placeholder is not a label.
- Colour is never the only signal — errors carry an icon and text too.

## Before calling a page done

- [ ] Page template is section calls only; no bespoke markup
- [ ] No literal colours in component CSS — this returns nothing:
      `grep -rnE '#[0-9a-fA-F]{6}|%23[0-9a-fA-F]{6}|rgba?\([0-9]' assets/css/components/`
      (use `color-mix(in srgb, var(--ghc-navy-800) 14%, transparent)` for
      translucent overlays rather than an rgb literal)
- [ ] `node tools/build-css.mjs` run after any stylesheet change
- [ ] No hardcoded phone, address, email or tagline anywhere
- [ ] Tagline renders with ® in every occurrence
- [ ] `node tools/check-contrast.mjs` passes
- [ ] `php -l` clean, and `wp-content/debug.log` is empty after loading
- [ ] Renders at 360, 768, 1024, 1440 and 1920px with no horizontal scroll
- [ ] Tab through it: every focus state visible, nothing unreachable
- [ ] One H1, headings in logical order, no level skipped
- [ ] Every `aria-labelledby` points at an id that exists
- [ ] No invented claim, no placeholder, no lorem ipsum, no "coming soon"
- [ ] Office hours and care availability are still distinct
