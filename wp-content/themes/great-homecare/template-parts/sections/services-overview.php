<?php
/**
 * Services overview section.
 *
 * One card per confirmed service, read from ghc_brand( 'services' ). Each card
 * links to its anchored section on the Services page, which is why the array
 * key is the anchor slug.
 *
 * Adding a service means adding it to inc/brand.php, not to this file -- and
 * only after the client confirms it.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_services = ghc_brand( 'services' );

if ( empty( $ghc_services ) ) {
	return;
}
?>

<section class="ghc-section ghc-surface-page" aria-labelledby="ghc-services-title">
	<div class="ghc-container">

		<?php
		ghc_component(
			'section-header',
			array(
				'eyebrow' => __( 'What we do', 'great-homecare' ),
				'title'   => __( 'Support that fits around daily life', 'great-homecare' ),
				'lede'    => __( 'Practical, non-medical help at home — arranged around the routines and preferences that already work for your family.', 'great-homecare' ),
				'id'      => 'ghc-services-title',
				'align'   => 'center',
				'class'   => 'ghc-center',
			)
		);
		?>

		<?php
		/*
		 * Fixed three columns rather than auto-fit. There are six services, so
		 * the grid must resolve to 1, 2 or 3 across -- four would leave a
		 * lopsided 4 + 2 row. --3 steps 1 -> 2 -> 3 and divides six evenly at
		 * every breakpoint.
		 */
		?>
		<div class="ghc-grid ghc-grid--3">
			<?php foreach ( $ghc_services as $ghc_slug => $ghc_service ) : ?>
				<?php
				ghc_component(
					'card-service',
					array(
						'title' => $ghc_service['title'],
						'text'  => $ghc_service['summary'],
						'icon'  => $ghc_service['icon'],
						'url'   => home_url( '/services/#' . $ghc_slug ),
					)
				);
				?>
			<?php endforeach; ?>
		</div>

		<div class="ghc-cluster ghc-cluster--center" style="margin-block-start: var(--ghc-space-xl);">
			<?php
			ghc_component(
				'button',
				array(
					'label'   => __( 'See all services', 'great-homecare' ),
					'url'     => home_url( '/services/' ),
					'variant' => 'secondary',
				)
			);
			?>
		</div>

	</div>
</section>
