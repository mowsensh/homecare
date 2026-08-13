<?php
/**
 * Home hero section.
 *
 * Built around the tagline, per the brief. Copy is written fresh from the
 * client-supplied material and uses only approved, non-medical language:
 * support, daily routines, comfort, independence, dignity.
 *
 * Deliberately absent: any claim about outcomes, any medical or clinical
 * wording, and any number the client has not confirmed.
 *
 * The image slot renders the brand treatment until the client supplies
 * photography. See template-parts/components/media-figure.php.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'image_id' => 0,
	)
);
?>

<section class="ghc-hero ghc-surface-page" aria-labelledby="ghc-hero-title">
	<div class="ghc-container ghc-hero__inner">

		<div class="ghc-hero__body">

			<p class="ghc-hero__tagline"><?php ghc_brand_e( 'tagline' ); ?></p>

			<h1 class="ghc-hero__title" id="ghc-hero-title">
				<?php esc_html_e( 'Compassionate home care for the people you love', 'great-homecare' ); ?>
			</h1>

			<p class="ghc-hero__lede">
				<?php esc_html_e( 'Non-medical support for seniors, adults with disabilities, and anyone recovering at home — delivered with warmth and respect across Toronto and the Greater Toronto Area.', 'great-homecare' ); ?>
			</p>

			<div class="ghc-hero__actions ghc-button-group">
				<?php
				ghc_component(
					'button',
					array(
						'label' => ghc_brand( 'cta.primary_label' ),
						'url'   => home_url( '/contact/' ),
						'size'  => 'lg',
					)
				);

				ghc_component(
					'phone-link',
					array(
						'label' => __( 'Or speak to us today', 'great-homecare' ),
						'size'  => 'lg',
					)
				);
				?>
			</div>

			<?php
			/*
			 * Office hours and care availability stated together but kept
			 * distinct, which is the brief's requirement. A family reading
			 * this must not conclude that care stops when the office closes.
			 */
			?>
			<p class="ghc-hero__note">
				<?php
				printf(
					/* translators: %s: care availability sentence, e.g. "24/7, with on-call support for urgent needs." */
					esc_html__( 'Care availability: %s Office hours are listed in the footer.', 'great-homecare' ),
					esc_html( ghc_brand( 'care_availability' ) )
				);
				?>
			</p>

		</div>

		<div class="ghc-hero__media">
			<?php
			ghc_component(
				'media-figure',
				array(
					'image_id' => $ghc_args['image_id'],
					'alt'      => __( 'A caregiver and an older client sitting together at home', 'great-homecare' ),
					'ratio'    => '4x3',
					'priority' => true,
					'accent'   => true,
				)
			);
			?>
		</div>

	</div>
</section>
