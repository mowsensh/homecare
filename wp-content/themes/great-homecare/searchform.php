<?php
/**
 * Search form.
 *
 * The label is visible rather than hidden behind a placeholder. A placeholder
 * vanishes the moment someone types, which for a low-vision user checking what
 * a field was for is the wrong trade.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_search_id = 'ghc-search-' . wp_unique_id();
?>

<form class="ghc-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div class="ghc-field">
		<label class="ghc-field__label" for="<?php echo esc_attr( $ghc_search_id ); ?>">
			<?php esc_html_e( 'Search this site', 'great-homecare' ); ?>
		</label>

		<div class="ghc-cluster ghc-cluster--xs">
			<input
				id="<?php echo esc_attr( $ghc_search_id ); ?>"
				type="search"
				name="s"
				value="<?php echo esc_attr( get_search_query() ); ?>"
				style="flex: 1 1 12rem;"
			>

			<?php
			ghc_component(
				'button',
				array(
					'label' => __( 'Search', 'great-homecare' ),
					'type'  => 'submit',
				)
			);
			?>
		</div>
	</div>
</form>
