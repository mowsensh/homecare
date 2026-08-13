# Design tokens

Source of truth: `wp-content/themes/great-homecare/assets/css/tokens.css`.
Mirrored into the block editor by `theme.json`.

Components reference **semantic** tokens. Primitives exist only so the
semantic layer has something to point at.

## Colour primitives

| Token | Hex | On cream-50 | Use |
|---|---|---|---|
| `--ghc-navy-900` | `#0A1F38` | 16.2:1 | Footer, deepest bands |
| `--ghc-navy-800` | `#0F2A47` | 14.08:1 | Primary. Headings, nav, bands |
| `--ghc-navy-700` | `#1B3D63` | 10.72:1 | Links, hover states |
| `--ghc-navy-600` | `#2C5480` | 7.56:1 | Muted text on light |
| `--ghc-navy-100` | `#E3EAF2` | — | Muted text **on navy** (12.01:1) |
| `--ghc-gold-700` | `#805F13` | 5.70:1 | The only gold legal as text on light |
| `--ghc-gold-500` | `#C9A227` | 2.34:1 | Accent. **Decorative only on light** |
| `--ghc-gold-200` | `#F0E2B8` | — | Soft wash, backgrounds |
| `--ghc-cream-50` | `#FDFBF6` | — | Page background |
| `--ghc-cream-100` | `#F8F2E7` | — | Alternating soft sections |
| `--ghc-cream-200` | `#EFE6D6` | 1.20:1 | Decorative hairlines only |
| `--ghc-warm-500` | `#8C8378` | 3.60:1 | Form control borders |
| `--ghc-ink` | `#2E2A25` | 13.78:1 | Body copy |
| `--ghc-success-600` | `#2F6B45` | 6.14:1 | Form success |
| `--ghc-error-600` | `#B3261E` | 6.32:1 | Form error |

## Semantic colour

Re-mapped by the surface class. Use these, not the primitives.

| Token | Light surface | Inverse (navy) surface |
|---|---|---|
| `--ghc-color-bg` | cream-50 | navy-800 |
| `--ghc-color-bg-raised` | white | navy-700 |
| `--ghc-color-text` | ink | cream-50 |
| `--ghc-color-text-muted` | navy-600 | navy-100 |
| `--ghc-color-heading` | navy-800 | cream-50 |
| `--ghc-color-link` | navy-700 | gold-500 |
| `--ghc-color-accent` | **gold-700** | **gold-500** |
| `--ghc-color-accent-decorative` | gold-500 | gold-500 |
| `--ghc-color-on-accent` | navy-800 | navy-800 |
| `--ghc-color-border` | cream-200 | cream 18% |
| `--ghc-color-border-control` | warm-500 | cream 45% |
| `--ghc-color-focus` | navy-800 | gold-500 |

`--ghc-color-accent` is the one to understand: it resolves to a *darker*
gold on light surfaces because gold-500 fails contrast there, and to
gold-500 on navy where it passes at 6.02:1.

## Surfaces

| Class | Background | When |
|---|---|---|
| `.ghc-surface-page` | cream-50 | Default page bands |
| `.ghc-surface-soft` | cream-100 | Alternating bands, trust strips |
| `.ghc-surface-inverse` | navy-800 | Differentiator, final CTA, footer |

## Typography

| Token | Resolves | Use |
|---|---|---|
| `--ghc-font-heading` | Fraunces | All headings, quotes, numbers |
| `--ghc-font-body` | Nunito Sans | Everything else |
| `--ghc-text-2xs` | 12px | Fine print, logo tagline |
| `--ghc-text-xs` | 13px | Captions |
| `--ghc-text-sm` | 14→15px | Meta, help text |
| `--ghc-text-base` | **16→18px** | Body |
| `--ghc-text-md` | 18→20px | Large body |
| `--ghc-text-lg` | 20→24px | Lede, card body |
| `--ghc-text-xl` | 22→28px | H4, card titles |
| `--ghc-text-2xl` | 24→32px | H3 |
| `--ghc-text-3xl` | 28→40px | H2 |
| `--ghc-text-4xl` | 32→52px | H1 |
| `--ghc-text-5xl` | 36→64px | Hero display |

Weights: `--ghc-weight-regular` 400, `-medium` 500, `-semibold` 600,
`-bold` 700. **There is no light weight token — do not add one.**

Line height: `--ghc-leading-tight` 1.15 (display), `-snug` 1.3
(headings), `-normal` 1.5 (UI), `-relaxed` 1.7 (body).

Measure: `--ghc-measure` 65ch, `--ghc-measure-narrow` 55ch.

Both families are variable fonts loaded upright only. **Do not request
italic** — it synthesises.

## Space

`--ghc-space-3xs` 4px · `2xs` 8 · `xs` 12 · `sm` 16 · `md` 24 · `lg` 32 ·
`xl` 48 · `2xl` 64 · `3xl` 96

| Token | Value | Use |
|---|---|---|
| `--ghc-section-y` | clamp(3rem, 7vw, 6rem) | Band padding — owned by `.ghc-section` |
| `--ghc-section-y-lg` | clamp(4rem, 9vw, 8rem) | Hero, feature bands |
| `--ghc-gutter` | clamp(1.25rem, 4vw, 2rem) | Container side padding |
| `--ghc-container` | 84rem (1344px) | Standard content width |
| `--ghc-container-wide` | 94rem | Wide bands |
| `--ghc-container-narrow` | 45rem | Prose, legal pages |

The container is sized to the header, which is the widest single row on the
site: logo + seven nav items + phone + call to action needs ~1290px. Do not
reduce it without re-measuring that row — at 1200px the navigation broke onto
two lines and the button wrapped. Readability is unaffected either way, since
prose and ledes are capped by `--ghc-measure`, not by the container.

## Shape, depth, motion

Radius: `--ghc-radius-sm` .375rem · `md` .625 · `lg` 1 · `xl` 1.5 ·
`pill` 100vmax.

Shadow: `--ghc-shadow-sm` / `-md` / `-lg`. Navy-tinted, not grey — a grey
shadow over cream reads as dirt.

Motion: `--ghc-duration-fast` 150ms · `-base` 250ms · `-slow` 400ms,
`--ghc-ease`, `--ghc-ease-out`. All three durations collapse to 1ms under
`prefers-reduced-motion`, so honouring reduced motion needs no extra code
as long as you use the tokens.

## Interaction

`--ghc-tap-min` 44px · `--ghc-focus-width` 3px · `--ghc-focus-offset` 2px.

Z-index: `--ghc-z-base` 1 · `-header` 100 · `-menu` 200 · `-skip` 300.

## Layout primitives

| Class | Does |
|---|---|
| `.ghc-section` | Band with vertical rhythm. `--lg`, `--flush-top`, `--flush-bottom` |
| `.ghc-container` | Width cap + gutter. `--wide`, `--narrow` |
| `.ghc-grid` | Auto-fit grid. Set `--ghc-grid-min` to change the wrap point |
| `.ghc-grid--2` / `--3` | Fixed columns, stepping 1 → 2 → 3. Use these when the item count matters — six cards must never land in a 4 + 2 row |
| `.ghc-split` | Text beside media. `--reverse`, `--text-wide`, `--media-wide` |
| `.ghc-stack` | Vertical flow. `--2xs` … `--xl` for the gap |
| `.ghc-cluster` | Wrapping horizontal group. `--center`, `--between` |
| `.ghc-prose` | Rich text with capped measure |

## Breakpoints

Custom properties cannot be used in media queries, so these are written
literally. Use them; do not invent new ones.

`30rem` 480 · `40rem` 640 (fixed grids 1→2) · `48rem` 768 (splits side by
side) · `64rem` 1024 (fixed grids 2→3) · **`72rem` 1152 — primary nav goes
inline; below it, the toggle** · `80rem` 1280.

Required support range is 360px to 1920px.
