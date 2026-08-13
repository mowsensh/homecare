<?php
/**
 * Service area section.
 *
 * Every neighbourhood and the travel range come from ghc_brand(), so this
 * section and the Contact page can never list different coverage.
 *
 * No map embed here: the brief places the Google Maps embed on the Contact
 * page, pinned to the business address, and loading a map iframe on the home
 * page would cost the LCP budget for no benefit.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="ghc-section ghc-surface-soft" aria-labelledby="ghc-area-title">
	<div class="ghc-container">

		<div class="ghc-split ghc-split--text-wide">

			<div>
				<?php
				ghc_component(
					'section-header',
					array(
						'eyebrow' => __( 'Where we work', 'great-homecare' ),
						'title'   => __( 'Serving Toronto and the Greater Toronto Area', 'great-homecare' ),
						'lede'    => __( 'Our caregivers travel across the city and the surrounding region to reach families at home.', 'great-homecare' ),
						'id'      => 'ghc-area-title',
					)
				);
				?>

				<?php ghc_component( 'area-list' ); ?>

				<p class="ghc-text-muted ghc-text-sm" style="margin-block-start: var(--ghc-space-md);">
					<?php
					printf(
						/* translators: %s: travel range, e.g. "Up to 25-30 km within the GTA". */
						esc_html__( 'Travel range: %s. Not sure whether we reach you? Ask us.', 'great-homecare' ),
						esc_html( ghc_brand( 'service_area.travel' ) )
					);
					?>
				</p>

				<div class="ghc-cluster" style="margin-block-start: var(--ghc-space-lg);">
					<?php
					ghc_component(
						'button',
						array(
							'label'   => __( 'Check your area', 'great-homecare' ),
							'url'     => home_url( '/contact/' ),
							'variant' => 'secondary',
						)
					);
					?>
				</div>
			</div>

			<div>
				<?php
				ghc_component(
					'media-figure',
					array(
						'ratio' => '4x3',
						'alt'   => '',
					)
				);
				?>
			</div>

		</div>

	</div>
</section>
