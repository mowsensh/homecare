# Contrast matrix

Generated from `tools/check-contrast.mjs`. Regenerate after any colour
change and paste the result back here:

```
node tools/check-contrast.mjs
```

AA thresholds: 4.5:1 for text, 3:1 for non-text UI (control borders,
focus rings, meaningful icons). "Decorative" rows have no requirement
and are listed so the numbers stay visible rather than forgotten.

```

Great Homecare Services — palette contrast

  ✓ ink on cream-50           13.78:1  needs 4.5:1 (text)  body copy on page background
  ✓ ink on cream-100          12.79:1  needs 4.5:1 (text)  body copy on soft section
  ✓ navy-800 on cream-50      14.08:1  needs 4.5:1 (text)  headings on page background
  ✓ navy-800 on cream-100     13.06:1  needs 4.5:1 (text)  headings on soft section
  ✓ navy-700 on cream-50      10.72:1  needs 4.5:1 (text)  links on page background
  ✓ gold-700 on cream-50       5.70:1  needs 4.5:1 (text)  accessible gold text/icon on light
  ✓ gold-700 on cream-100      5.29:1  needs 4.5:1 (text)  accessible gold on soft section
  ✓ navy-600 on cream-50       7.56:1  needs 4.5:1 (text)  muted text on page background
  ✓ navy-800 on gold-500       6.02:1  needs 4.5:1 (text)  primary button label on gold
  ✓ cream-50 on navy-800      14.08:1  needs 4.5:1 (text)  inverse button label on navy
  ✓ cream-50 on navy-800      14.08:1  needs 4.5:1 (text)  body copy on navy band
  ✓ gold-500 on navy-800       6.02:1  needs 4.5:1 (text)  gold accent text on navy band
  ✓ navy-100 on navy-800      12.01:1  needs 4.5:1 (text)  muted text on navy band
  ✓ navy-800 on cream-50      14.08:1  needs 3:1 (ui)      focus ring on light surfaces
  ✓ gold-500 on navy-800       6.02:1  needs 3:1 (ui)      focus ring on navy surfaces
  ✓ warm-500 on cream-50       3.60:1  needs 3:1 (ui)      form field border on page background
  ✓ warm-500 on cream-100      3.35:1  needs 3:1 (ui)      form field border on soft section
  ✓ gold-500 on navy-800       6.02:1  needs 3:1 (ui)      gold divider on navy band
  ✓ cream-200 on cream-50      1.20:1  needs decorative    hairline card border on page bg
  ✓ error-600 on cream-50      6.32:1  needs 4.5:1 (text)  form error message on page background
  ✓ error-600 on cream-100     5.87:1  needs 4.5:1 (text)  form error message on soft section
  ✓ success-600 on cream-50    6.14:1  needs 4.5:1 (text)  form success message on page background
  ✓ success-600 on cream-100   5.69:1  needs 4.5:1 (text)  form success message on soft section
  ✓ gold-500 on cream-50       2.34:1  needs decorative    accent gold on light — DECORATIVE ONLY

All 24 pairings pass.

```

## The row that matters

`gold-500 on cream-50` is **2.34:1**. It fails AA text (4.5:1) and it
fails non-text UI (3:1). On light surfaces gold-500 is decoration only:
a filled button background, a thick divider, a wash. The moment gold has
to carry meaning on light — an icon, text, a focus ring, a border that
delineates a control — use `--ghc-color-accent`, which resolves to
gold-700 there.

On navy the situation reverses: gold-500 on navy-800 is 6.02:1, so it
becomes the working accent and the focus ring colour.
