<?php
/**
 * Trust strip section.
 *
 * The four proof points the brief specifies for the Home page. These are a
 * deliberately shorter set than ghc_brand( 'trust_points' ), which carries the
 * fuller screening detail used on the About and Caregivers pages.
 *
 * Do not add a fifth point without written client confirmation -- the brief
 * forbids inventing certifications, guarantees, memberships or awards, and
 * this band is where that temptation is strongest.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="ghc-section ghc-surface-soft" aria-label="<?php esc_attr_e( 'Why families trust us', 'great-homecare' ); ?>">
	<div class="ghc-container">
		<?php
		ghc_component(
			'trust-strip',
			array(
				'variant' => 'divided',
				'items'   => array(
					array(
						'label' => __( 'Insured and bonded', 'great-homecare' ),
						'icon'  => 'shield-check',
					),
					array(
						'label' => __( 'Screened caregivers', 'great-homecare' ),
						'icon'  => 'user-check',
					),
					array(
						'label' => __( '24/7 care availability', 'great-homecare' ),
						'icon'  => 'clock-around',
					),
					array(
						'label' => __( 'Serving Toronto and the GTA', 'great-homecare' ),
						'icon'  => 'map-pin',
					),
				),
			)
		);
		?>
	</div>
</section>
