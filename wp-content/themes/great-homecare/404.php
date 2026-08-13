<?php
/**
 * 404 template.
 *
 * The brief requires a branded 404 rather than a bare error. Someone landing
 * here may be a worried family member who mistyped a URL, so it apologises
 * briefly, then routes them to the two things they are most likely to want:
 * the phone number and a consultation.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="ghc-section ghc-section--lg ghc-surface-page">
	<div class="ghc-container ghc-container--narrow">

		<?php
		ghc_component(
			'section-header',
			array(
				'eyebrow' => __( 'Page not found', 'great-homecare' ),
				'title'   => __( 'We could not find that page', 'great-homecare' ),
				'lede'    => __( 'The link may be out of date, or the address may have been mistyped. Here is how to reach us in the meantime.', 'great-homecare' ),
				'level'   => 1,
				'align'   => 'center',
			)
		);
		?>

		<div class="ghc-cluster ghc-cluster--center ghc-button-group">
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
				'button',
				array(
					'label'   => __( 'Back to home', 'great-homecare' ),
					'url'     => home_url( '/' ),
					'variant' => 'secondary',
					'size'    => 'lg',
				)
			);
			?>
		</div>

		<div class="ghc-cluster ghc-cluster--center" style="margin-block-start: var(--ghc-space-xl);">
			<?php
			ghc_component(
				'phone-link',
				array(
					'label' => __( 'Or call us directly', 'great-homecare' ),
					'size'  => 'lg',
				)
			);
			?>
		</div>

	</div>
</section>

<?php
get_footer();
