# Business facts and content rules

Source of truth: `wp-content/themes/great-homecare/inc/brand.php`.
Read with `ghc_brand( 'dot.path' )` or echo escaped with `ghc_brand_e()`.

**Never hardcode any value on this page into a template.** The brief
requires them byte-identical everywhere — header, footer, contact page,
schema, maps, forms and metadata — and that only holds with one copy.

## Identity

| Path | Value |
|---|---|
| `name` | Great Homecare Services |
| `legal_name` | Great Homecare Services Agency Ltd. |
| `founded` | 2023 |
| `sector` | Non-medical home care |
| `domain` | greathomecareservices.com |
| `tagline` | **From Our Heart to Yours®** |

The ® is part of the mark. It must appear every time the tagline does.
The client specifically flagged corrupted or encoding-damaged versions.

## Contact

| Path | Value |
|---|---|
| `phone.display` | (416) 454-7887 |
| `phone.link` | `tel:+14164547887` |
| `phone.schema` | +1 416-454-7887 |
| `email.general` | info@greathomecareservices.com |
| `email.careers` | careers@greathomecareservices.com |
| `address.full` | 17 Buttonwood Ave, York, ON M6M 2H9, Canada |

Also `address.street`, `.locality`, `.region`, `.postcode`, `.country`,
`.country_code` for structured data. **Do not shorten the address to
"York, ON" in schema.**

The address is publishable. Contact form submissions route to
`email.general`; career applications to `email.careers`.

## Hours vs. availability — keep separate

`office_hours` is a list of `days` / `hours` / `schema` rows:
Mon–Fri 9:00 AM to 6:00 PM · Saturday 10:00 AM to 4:00 PM · Sunday Closed

`care_availability` is **24/7, with on-call support for urgent needs.**

Merging these into one line is named in the brief as a high-risk mistake.
The office closes; the care does not. A family reading "Sunday: Closed"
must not conclude nobody is available. Use the `hours` component, which
renders both and keeps them visually distinct.

## Service area

`service_area.primary` Toronto, Ontario · `.extended` Greater Toronto
Area · `.travel` Up to 25-30 km within the GTA

`service_area.areas`: York, Etobicoke, North York, Scarborough, Downtown
Toronto, East York, Midtown, Wider Greater Toronto Area

## Services

`services` is keyed by anchor slug, each with `title`, `icon`, `summary`.

`personal-care` · `companionship` · `light-housekeeping` ·
`meal-preparation` · `medication-reminders` · `senior-support`

Summaries live in `brand.php` so the Home cards and the Services page
cannot describe the same service two different ways.

## Approved claims — the complete list

`trust_points`:
- Caregivers are fully insured and bonded
- Mandatory police background checks
- Vulnerable sector screening
- Reference verification
- Strict hiring and screening standards

`membership`: Registered with the Ontario College of Social Workers and
Social Service Workers (OCSWSSW).

`team_size`: A small, growing team of qualified caregivers.

**Nothing may be added to these lists without written client
confirmation.** No other certifications, guarantees, memberships, licence
numbers, awards or ratings exist for this business as far as the site is
concerned.

## Differentiator statement

`differentiator` — used verbatim on Home and About. Do not paraphrase or
trim it.

> What makes Great Homecare Services different is our commitment to
> seeing the whole person. We meet every client's needs with
> professionalism, but we also honor their preferences, routines, and
> individuality. Our caregivers provide care with warmth, patience, and
> deep respect, ensuring every client feels valued, understood, and
> supported. This is why families trust us: our care truly comes From Our
> Heart to Yours®.

**Open question for the client:** this approved quote reads "honor" while
the rest of the site uses Canadian English ("honour"). It is preserved
exactly as approved. Do not correct it unilaterally.

## Never write

Caregiver count · team size number · licence number · certification
number · medical claim · clinical claim · outcome guarantee · award ·
rating · review count · unconfirmed partnership or association ·
placeholder text · lorem ipsum · "coming soon".

## Language

Canadian English: neighbourhood, honour, centre, licence (noun).

Approved vocabulary: support, assistance, daily routines, comfort,
companionship, independence, dignity, safety, personal preferences.

Forbidden: treatment, diagnosis, nursing care, clinical care, medical
supervision, therapy, guaranteed recovery, medication administration.

Medication *reminders* are allowed. Anything implying medication
management or administration is not, unless the client separately
confirms it and is legally permitted to offer it.

Tone: warm, clear, human, respectful, professional, reassuring,
plainspoken. Not corporate, robotic, salesy, clinical, dramatic or
generic.

## Testimonials

The client has supplied none, and none may be invented. No fake reviews,
no placeholder names, no "A satisfied client".

Until real consented testimonials arrive:
- `care-philosophy` runs in the Home page's testimonials slot
- Testimonials stays out of the primary navigation

## Phase two — do not build or display

Client portal · staff portal · owner portal · login button · dashboard
link · account area · any dead route for a future portal.

Also deferred, and not to be shown as empty icons or dead links: Google
Business Profile, Google Analytics 4, Search Console, social media
pages, review profiles.

## Outstanding client items

1. Vector logo (SVG/AI/EPS) and a transparent PNG
2. Client-owned photography, or approval of a licensed stock source
3. Real testimonials with permission to publish
4. Rates, or written confirmation to withhold them
5. Privacy Policy and Terms of Service approval
6. "honor" vs "honour" in the differentiator statement
7. Confirmation the phone is answered during office hours, and that the
   same number supports urgent out-of-hours needs
