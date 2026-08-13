<?php
/**
 * Business facts -- the single source of truth.
 *
 * Every phone number, address, email, opening hour and approved claim on this
 * site is read from here. The client handoff requires that NAP details are
 * byte-identical everywhere (header, footer, contact page, schema, maps) and
 * that the tagline always carries its registered-trademark symbol. Hardcoding
 * any of these values in a template breaks that guarantee silently, so don't --
 * call ghc_brand() instead.
 *
 * IMPORTANT: only facts the client has confirmed in writing belong in this file.
 * The handoff explicitly forbids inventing caregiver counts, licence numbers,
 * certifications, awards, ratings, memberships or partnerships. If a value is
 * not here, the answer is to ask the client, not to add a plausible one.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the full business facts array.
 *
 * Cached in a static so the array literal is only built once per request.
 *
 * @return array<string, mixed>
 */
function ghc_brand_data() {
	static $data = null;

	if ( null !== $data ) {
		return $data;
	}

	$data = array(

		/*
		 * Identity. "name" is the trading name and is what appears on screen;
		 * "legal_name" is for schema and legal pages only.
		 */
		'name'         => 'Great Homecare Services',
		'legal_name'   => 'Great Homecare Services Agency Ltd.',
		'founded'      => '2023',
		'sector'       => 'Non-medical home care',
		'domain'       => 'greathomecareservices.com',

		/*
		 * The registered-trademark symbol is part of the tagline, not decoration.
		 * The handoff calls out that a corrupted or stripped version must never
		 * ship, which is exactly why this string exists in one place.
		 */
		'tagline'      => 'From Our Heart to Yours®',

		'phone'        => array(
			'display' => '(416) 454-7887',
			'link'    => 'tel:+14164547887',
			'schema'  => '+1 416-454-7887',
		),

		'email'        => array(
			'general' => 'info@greathomecareservices.com',
			'careers' => 'careers@greathomecareservices.com',
		),

		/*
		 * The handoff states the address is publishable and must not be
		 * shortened to "York, ON" in schema or structured data.
		 */
		'address'      => array(
			'full'     => '17 Buttonwood Ave, York, ON M6M 2H9, Canada',
			'street'   => '17 Buttonwood Ave',
			'locality' => 'York',
			'region'   => 'ON',
			'postcode' => 'M6M 2H9',
			'country'  => 'Canada',
			'country_code' => 'CA',
		),

		/*
		 * Office hours and care availability are deliberately separate. Merging
		 * them into one line is listed in the handoff as a high-risk mistake:
		 * the office keeps normal hours, but care itself is available 24/7.
		 */
		'office_hours' => array(
			array(
				'days'   => 'Monday to Friday',
				'hours'  => '9:00 AM to 6:00 PM',
				'schema' => array( 'Mo,Tu,We,Th,Fr', '09:00', '18:00' ),
			),
			array(
				'days'   => 'Saturday',
				'hours'  => '10:00 AM to 4:00 PM',
				'schema' => array( 'Sa', '10:00', '16:00' ),
			),
			array(
				'days'   => 'Sunday',
				'hours'  => 'Closed',
				'schema' => null,
			),
		),

		'care_availability' => '24/7, with on-call support for urgent needs.',

		'service_area' => array(
			'primary'  => 'Toronto, Ontario',
			'extended' => 'Greater Toronto Area',
			'travel'   => 'Up to 25-30 km within the GTA',
			'areas'    => array(
				'York',
				'Etobicoke',
				'North York',
				'Scarborough',
				'Downtown Toronto',
				'East York',
				'Midtown',
				'Wider Greater Toronto Area',
			),
		),

		/*
		 * Approved wording for team size. The handoff forbids publishing a
		 * caregiver count or staff number -- use this sentence instead.
		 */
		'team_size'    => 'A small, growing team of qualified caregivers.',

		/*
		 * The only trust claims cleared for publication. Adding to this list
		 * requires written client confirmation.
		 */
		'trust_points' => array(
			'Caregivers are fully insured and bonded',
			'Mandatory police background checks',
			'Vulnerable sector screening',
			'Reference verification',
			'Strict hiring and screening standards',
		),

		/*
		 * The only membership cleared for publication.
		 */
		'membership'   => 'Registered with the Ontario College of Social Workers and Social Service Workers (OCSWSSW).',

		/*
		 * Confirmed service list. Each maps to an anchored section on the
		 * Services page; the array key is the anchor.
		 *
		 * The one-line summaries live here rather than in a template so the
		 * Home cards and the Services page cannot describe the same service
		 * two different ways.
		 *
		 * LANGUAGE RULE: these use only the brief's approved vocabulary --
		 * support, assistance, daily routines, comfort, companionship,
		 * independence, dignity, safety, personal preferences. None of them
		 * may drift toward treatment, nursing, clinical care, therapy or
		 * medication administration. "Medication reminders" in particular is
		 * a prompt, never management or administration of medication.
		 */
		'services'     => array(
			'personal-care'        => array(
				'title'   => 'Personal care',
				'icon'    => 'heart-hands',
				'summary' => 'Respectful assistance with washing, dressing and daily routines, always at a comfortable pace.',
			),
			'companionship'        => array(
				'title'   => 'Companionship',
				'icon'    => 'chat',
				'summary' => 'Conversation, shared activities and a familiar, friendly presence through the day.',
			),
			'light-housekeeping'   => array(
				'title'   => 'Light housekeeping',
				'icon'    => 'home',
				'summary' => 'Keeping the home tidy, comfortable and safe to move around in.',
			),
			'meal-preparation'     => array(
				'title'   => 'Meal preparation',
				'icon'    => 'meal',
				'summary' => 'Home-cooked meals prepared around personal tastes and dietary preferences.',
			),
			'medication-reminders' => array(
				'title'   => 'Medication reminders',
				'icon'    => 'clock',
				'summary' => 'Gentle, timely prompts so nothing is forgotten as part of the daily routine.',
			),
			'senior-support'       => array(
				'title'   => 'Senior and individual support',
				'icon'    => 'support',
				'summary' => 'Flexible support shaped around each person’s routines, preferences and independence.',
			),
		),

		/*
		 * Client-approved differentiator statement, used verbatim on Home and
		 * About. Do not paraphrase or trim it.
		 *
		 * KNOWN ISSUE, flagged for the client: the rest of the site uses
		 * Canadian English ("honour"), but this approved quote reads "honor".
		 * It is preserved exactly as approved. Confirm with the client before
		 * launch whether to correct it -- do not change it unilaterally.
		 */
		'differentiator' => 'What makes Great Homecare Services different is our commitment to seeing the whole person. We meet every client\'s needs with professionalism, but we also honor their preferences, routines, and individuality. Our caregivers provide care with warmth, patience, and deep respect, ensuring every client feels valued, understood, and supported. This is why families trust us: our care truly comes From Our Heart to Yours®.',

		/*
		 * Global primary call to action, per the handoff's Functional
		 * Requirements. Used in the header, hero, service sections and CTA bands.
		 */
		'cta'          => array(
			'primary_label' => 'Request a Consultation',
			'careers_label' => 'Apply Now',
		),
	);

	return $data;
}

/**
 * Read one business fact by dot path.
 *
 * Returns null for an unknown path rather than throwing, so a typo produces an
 * empty spot rather than a fatal error on a live page. With WP_DEBUG on it also
 * logs, so typos surface during development instead of shipping silently.
 *
 * Example: ghc_brand( 'phone.display' ) => '(416) 454-7887'
 *
 * @param string $path Dot-separated key path, e.g. 'address.full'.
 * @return mixed Value, or null if the path does not exist.
 */
function ghc_brand( $path ) {
	$value = ghc_brand_data();

	foreach ( explode( '.', $path ) as $key ) {
		if ( ! is_array( $value ) || ! array_key_exists( $key, $value ) ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( sprintf( 'ghc_brand(): unknown path "%s"', $path ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Developer-facing typo warning, debug builds only.
			}
			return null;
		}
		$value = $value[ $key ];
	}

	return $value;
}

/**
 * Echo a business fact, escaped for HTML text.
 *
 * Convenience wrapper so templates read cleanly. For attributes use
 * esc_attr( ghc_brand( ... ) ) directly.
 *
 * @param string $path Dot-separated key path.
 * @return void
 */
function ghc_brand_e( $path ) {
	$value = ghc_brand( $path );

	if ( is_scalar( $value ) ) {
		echo esc_html( (string) $value );
	}
}
