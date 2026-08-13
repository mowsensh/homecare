<?php
/**
 * Care philosophy section -- the approved testimonials fallback.
 *
 * WHY THIS EXISTS INSTEAD OF TESTIMONIALS:
 *
 * The client has not supplied any real, consented testimonials. The brief is
 * unambiguous: do not invent testimonials, do not publish fake reviews, do not
 * use placeholder names. It offers a care-philosophy fallback as the approved
 * alternative, which is what this section is.
 *
 * The three points below are not claims about outcomes or reputation -- they
 * restate the company's own approved differentiator language and its confirmed
 * screening standards. Nothing here asserts anything the client has not
 * already put in writing.
 *
 * WHEN REAL TESTIMONIALS ARRIVE: replace this section with the testimonial
 * component, confirm consent for each quote, and add Testimonials back to the
 * primary navigation. Until then it stays out of the menu.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="ghc-section ghc-surface-page" aria-labelledby="ghc-philosophy-title">
	<div class="ghc-container">

		<?php
		ghc_component(
			'section-header',
			array(
				'eyebrow' => __( 'Our approach', 'great-homecare' ),
				'title'   => __( 'How we care', 'great-homecare' ),
				'lede'    => __( 'The standards we hold ourselves to in every home we visit.', 'great-homecare' ),
				'id'      => 'ghc-philosophy-title',
				'align'   => 'center',
				'class'   => 'ghc-center',
			)
		);
		?>

		<div class="ghc-grid ghc-grid--3">

			<?php
			ghc_component(
				'card-service',
				array(
					'icon'  => 'heart-hands',
					'title' => __( 'We see the whole person', 'great-homecare' ),
					'text'  => __( 'Practical needs met with professionalism, and preferences, routines and individuality respected alongside them.', 'great-homecare' ),
				)
			);

			ghc_component(
				'card-service',
				array(
					'icon'  => 'chat',
					'title' => __( 'Warmth and patience', 'great-homecare' ),
					'text'  => __( 'Care given with kindness and deep respect, at the pace that suits each person and each day.', 'great-homecare' ),
				)
			);

			ghc_component(
				'card-service',
				array(
					'icon'  => 'shield-check',
					'title' => __( 'Trusted and accountable', 'great-homecare' ),
					'text'  => __( 'Fully insured and bonded caregivers, police background checked and reference verified before they enter a home.', 'great-homecare' ),
				)
			);
			?>

		</div>

	</div>
</section>
