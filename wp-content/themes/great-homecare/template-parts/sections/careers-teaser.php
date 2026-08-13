<?php
/**
 * Careers teaser section.
 *
 * Short recruitment prompt for qualified caregivers, per the brief. Uses the
 * approved team-size wording -- no caregiver count, no staff number.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="ghc-section ghc-surface-soft" aria-labelledby="ghc-careers-title">
	<div class="ghc-container">

		<div class="ghc-split ghc-split--media-wide ghc-split--reverse">

			<div>
				<?php
				ghc_component(
					'section-header',
					array(
						'eyebrow' => __( 'Careers', 'great-homecare' ),
						'title'   => __( 'Caregiving that is valued', 'great-homecare' ),
						'lede'    => __( 'We are a small, growing team of qualified caregivers. If you take pride in careful, respectful work, we would like to hear from you.', 'great-homecare' ),
						'id'      => 'ghc-careers-title',
					)
				);
				?>

				<div class="ghc-cluster">
					<?php
					ghc_component(
						'button',
						array(
							'label' => ghc_brand( 'cta.careers_label' ),
							'url'   => home_url( '/careers/' ),
							'icon'  => 'arrow-right',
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
						'ratio' => '16x9',
						'alt'   => '',
					)
				);
				?>
			</div>

		</div>

	</div>
</section>
