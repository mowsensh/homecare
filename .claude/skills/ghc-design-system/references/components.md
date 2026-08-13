# Component reference

All components are called through `ghc_component( $name, $args )`.
Sections through `ghc_section( $name, $args )`.

Source: `wp-content/themes/great-homecare/template-parts/components/`.
Live demos: `/styleguide`.

Every component escapes its own output. Every one takes its data through
`$args` and queries nothing itself — which is what will let ACF supply
the same data in phase two without touching component markup.

---

## button

| Arg | Type | Default | Notes |
|---|---|---|---|
| `label` | string | — | **Required.** |
| `url` | string | `''` | Renders `<a>` when set, `<button>` when not |
| `variant` | string | `primary` | `primary` \| `secondary` \| `text` |
| `size` | string | `''` | `lg` |
| `icon` | string | `''` | Icon slug |
| `icon_position` | string | `end` | `start` \| `end` |
| `full` | bool | `false` | Full width |
| `type` | string | `submit` | When rendering `<button>` |
| `new_tab` | bool | `false` | Adds `rel="noopener noreferrer"` |
| `aria_label` | string | `''` | When the visible label is not enough |

Wrap groups in `.ghc-button-group` so they stack below 26rem.

## section-header

| Arg | Type | Default | Notes |
|---|---|---|---|
| `title` | string | — | **Required.** |
| `eyebrow` | string | `''` | Uppercased in CSS, so type it in sentence case |
| `lede` | string | `''` | Supporting sentence |
| `level` | int | `2` | Heading level. Pick for structure, never for size |
| `align` | string | `start` | `start` \| `center` |
| `id` | string | `''` | For the section's `aria-labelledby` |

## card-service

| Arg | Type | Default |
|---|---|---|
| `title` | string | — **Required** |
| `text` | string | `''` |
| `icon` | string | `''` |
| `url` | string | `''` — makes the whole card clickable |
| `level` | int | `3` |

## card-post

| Arg | Type | Default |
|---|---|---|
| `post_id` | int | current post in the loop |
| `level` | int | `3` |

Renders read time via `ghc_read_time()`.

## trust-strip

| Arg | Type | Default |
|---|---|---|
| `items` | array | — **Required.** Each `array( 'label' =>, 'icon' => )` |
| `variant` | string | `''` — `center` \| `divided` |
| `label` | string | accessible list name |

Only claims from `ghc_brand( 'trust_points' )` or the four Home points.
Adding one needs written client confirmation.

## steps

| Arg | Type | Default |
|---|---|---|
| `items` | array | — **Required.** Each `array( 'title' =>, 'text' => )` |
| `connected` | bool | `true` |
| `level` | int | `3` |

Renders an `<ol>`; each number gets a "Step n of m" screen-reader label.

## quote

| Arg | Type | Default |
|---|---|---|
| `text` | string | — **Required** |
| `cite` | string | `''` |
| `role` | string | `''` |
| `variant` | string | `''` — `feature` \| `card` \| `rule` |
| `mark` | bool | `true` |

**`cite` must be a real, consented name.** Never an invented name, an
initial, or "A happy client". No consent means no testimonial.

## accordion

| Arg | Type | Default |
|---|---|---|
| `items` | array | — **Required.** Each `array( 'question' =>, 'answer' => )` |
| `exclusive` | bool | `false` |
| `open_first` | bool | `false` |

Native `<details>`. `answer` runs through `wpautop` + `wp_kses_post`.

## field

| Arg | Type | Default | Notes |
|---|---|---|---|
| `name` | string | — | **Required** |
| `label` | string | — | **Required.** Always visible |
| `type` | string | `text` | `text`\|`email`\|`tel`\|`textarea`\|`select`\|`file`\|`checkbox` |
| `required` | bool | `false` | Sets the attribute, not just the asterisk |
| `help` | string | `''` | Wired via `aria-describedby` |
| `error` | string | `''` | Switches to error state, announced |
| `options` | array | `[]` | `value => label`, for `select` |
| `accept` | string | `''` | For `file` |
| `autocomplete` | string | `''` | Set it — it matters for this audience |
| `placeholder` | string | `''` | Never a substitute for the label |

Wrap in `.ghc-form`; pair fields with `.ghc-form__row`.

## notice

| Arg | Type | Default |
|---|---|---|
| `text` | string | — **Required** |
| `type` | string | `info` — `success` \| `error` \| `info` |
| `title` | string | `''` |
| `live` | bool | auto: true for success/error |

`live` gives `role="status"` (or `role="alert"` for errors) so a form
result is announced. Without it a screen reader user submits and hears
nothing.

## cta-band

| Arg | Type | Default |
|---|---|---|
| `title` | string | — **Required** |
| `text` | string | `''` |
| `note` | string | `''` — small print under the buttons |
| `buttons` | array | `[]` — arrays of button args |
| `variant` | string | `''` — `split` |
| `level` | int | `2` |
| `id` | string | `''` — for `aria-labelledby` |

## media-figure

| Arg | Type | Default |
|---|---|---|
| `image_id` | int | `0` — falls back to the brand treatment |
| `alt` | string | `''` — required when the image carries meaning |
| `ratio` | string | `16x9` — `16x9`\|`4x3`\|`1x1`\|`portrait` |
| `caption` | string | `''` |
| `priority` | bool | `false` — set true for the LCP image only |
| `accent` | bool | `false` — gold rule along the bottom |

With no `image_id` this renders the on-brand treatment, not a
placeholder. Set `priority` on the above-the-fold image; deferring the
LCP element is the usual way to miss the 2.5s mobile target.

## logo

| Arg | Type | Default |
|---|---|---|
| `surface` | string | `light` — pass `dark` on navy |
| `tagline` | bool | `true` |
| `size` | string | `''` — `sm` \| `lg` |
| `linked` | bool | `true` |

`surface` exists because the supplied PNG has opaque white corners; on
`dark` it renders a typographic wordmark instead of painting a white
box. Delete that branch once a transparent or vector asset arrives.

## phone-link

| Arg | Type | Default |
|---|---|---|
| `label` | string | `''` |
| `icon` | bool | `true` |
| `size` | string | `''` — `lg` |
| `stacked` | bool | `false` |

Number and `tel:` href both come from `ghc_brand()`.

## hours

| Arg | Type | Default |
|---|---|---|
| `show_availability` | bool | `true` |
| `caption` | string | `Office hours` |

**Do not render the table without the callout.** Office hours and 24/7
care availability are one component so they stay together and stay
visually distinct.

## area-list

| Arg | Type | Default |
|---|---|---|
| `areas` | array | `null` — defaults to `ghc_brand( 'service_area.areas' )` |
| `label` | string | accessible list name |

## empty-state

| Arg | Type | Default |
|---|---|---|
| `title` | string | — **Required** |
| `text` | string | `''` |
| `icon` | string | `sparkle` |
| `buttons` | array | `[]` |

Never "coming soon". State what is true now and offer a next step.

---

## Sections

In `template-parts/sections/`, called with `ghc_section( $name )`.

`hero-home` · `trust-strip` · `services-overview` · `differentiator` ·
`service-area` · `how-it-works` · `care-philosophy` · `careers-teaser` ·
`cta-final`

`care-philosophy` is the approved testimonials fallback. Replace it with
real testimonials only when the client supplies consented quotes, and add
Testimonials back to the primary menu at the same time.

`cta-final` accepts `title` and `text` overrides.

## Icons

`ghc_icon( $slug )`, or `ghc_icon( $slug, array( 'label' => '…' ) )` when
the icon is the sole carrier of meaning.

Services: `heart-hands` `chat` `home` `meal` `clock` `support`
Trust: `shield-check` `user-check` `clock-around` `map-pin`
Contact: `phone` `mail` `calendar` `clipboard`
Interface: `menu` `close` `chevron-down` `arrow-right` `check` `sparkle`
`quote`

Add new icons to `assets/img/icons.svg` as 24×24, stroke 1.75, round caps
and joins, `stroke="currentColor"` and `fill="none"`, id `ghc-icon-<slug>`.
