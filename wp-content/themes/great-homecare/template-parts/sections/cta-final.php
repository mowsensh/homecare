<?php
/**
 * Final CTA section.
 *
 * Closes every major page with the global primary call to action.
 *
 * The note beneath the buttons states office hours and care availability
 * separately -- the brief lists conflating the two as a high-risk mistake, and
 * this is the last thing a visitor reads before deciding whether to call.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'title' => __( 'Let’s talk about care at home', 'great-homecare' ),
		'text'  => __( 'Tell us what your family needs. We will explain how we can help — with no cost and no obligation.', 'great-homecare' ),
	)
);

$ghc_weekday = ghc_brand( 'office_hours.0.hours' );
?>

<section class="ghc-section ghc-section--lg ghc-surface-inverse" aria-labelledby="ghc-cta-title">
	<div class="ghc-container">
		<?php
		ghc_component(
			'cta-band',
			array(
				'title'   => $ghc_args['title'],
				'id'      => 'ghc-cta-title',
				'text'    => $ghc_args['text'],
				'note'    => sprintf(
					/* translators: 1: care availability sentence, 2: weekday office hours. */
					__( 'Care availability: %1$s Our office is open Monday to Friday, %2$s.', 'great-homecare' ),
					ghc_brand( 'care_availability' ),
					$ghc_weekday
				),
				'buttons' => array(
					array(
						'label' => ghc_brand( 'cta.primary_label' ),
						'url'   => home_url( '/contact/' ),
						'size'  => 'lg',
					),
					array(
						'label'   => ghc_brand( 'phone.display' ),
						'url'     => ghc_brand( 'phone.link' ),
						'variant' => 'secondary',
						'size'    => 'lg',
						'icon'    => 'phone',
						'icon_position' => 'start',
						'aria_label'    => sprintf(
							/* translators: %s: telephone number. */
							__( 'Call Great Homecare Services on %s', 'great-homecare' ),
							ghc_brand( 'phone.display' )
						),
					),
				),
			)
		);
		?>
	</div>
</section>
