<?php
/**
 * How it works section.
 *
 * The four steps named in the brief. Written to reassure rather than to sell:
 * a family contacting a care agency for the first time mostly wants to know
 * what happens next and that nothing is committed by asking.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="ghc-section ghc-surface-page" aria-labelledby="ghc-how-title">
	<div class="ghc-container">

		<?php
		ghc_component(
			'section-header',
			array(
				'eyebrow' => __( 'Getting started', 'great-homecare' ),
				'title'   => __( 'How it works', 'great-homecare' ),
				'lede'    => __( 'Four straightforward steps, at whatever pace suits your family.', 'great-homecare' ),
				'id'      => 'ghc-how-title',
				'align'   => 'center',
				'class'   => 'ghc-center',
			)
		);

		ghc_component(
			'steps',
			array(
				'items' => array(
					array(
						'title' => __( 'Request a consultation', 'great-homecare' ),
						'text'  => __( 'Call us or send a message. There is no cost and no obligation.', 'great-homecare' ),
					),
					array(
						'title' => __( 'Discuss needs and preferences', 'great-homecare' ),
						'text'  => __( 'We listen to the routines, preferences and details that matter most.', 'great-homecare' ),
					),
					array(
						'title' => __( 'Match with a caregiver', 'great-homecare' ),
						'text'  => __( 'We introduce a screened caregiver suited to the person and the schedule.', 'great-homecare' ),
					),
					array(
						'title' => __( 'Begin care and ongoing support', 'great-homecare' ),
						'text'  => __( 'Care begins, and we stay in touch to adjust it as needs change.', 'great-homecare' ),
					),
				),
			)
		);
		?>

	</div>
</section>
