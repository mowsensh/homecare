<?php
/**
 * Search results template.
 *
 * Search is not in the brief's sitemap, but WordPress routes ?s= regardless.
 * Without this template those requests would fall through to index.php and be
 * headed "Resources", which is simply wrong. A correct, plain results page
 * costs less than the confusion it prevents.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="ghc-section ghc-surface-page">
	<div class="ghc-container">

		<?php
		ghc_component(
			'section-header',
			array(
				'title' => sprintf(
					/* translators: %s: search query. */
					__( 'Search results for “%s”', 'great-homecare' ),
					get_search_query()
				),
				'level' => 1,
			)
		);
		?>

		<?php if ( have_posts() ) : ?>

			<div class="ghc-grid" style="--ghc-grid-min: 20rem;">
				<?php
				while ( have_posts() ) :
					the_post();
					ghc_component( 'card-post', array( 'level' => 2 ) );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'class'              => 'ghc-pagination',
					'mid_size'           => 1,
					'prev_text'          => __( 'Previous', 'great-homecare' ),
					'next_text'          => __( 'Next', 'great-homecare' ),
					'screen_reader_text' => __( 'Search results navigation', 'great-homecare' ),
				)
			);
			?>

		<?php else : ?>

			<?php
			ghc_component(
				'empty-state',
				array(
					'title'   => __( 'Nothing matched that search', 'great-homecare' ),
					'text'    => __( 'Try a different word, or tell us what you are looking for and we will point you to it.', 'great-homecare' ),
					'buttons' => array(
						array(
							'label' => ghc_brand( 'cta.primary_label' ),
							'url'   => home_url( '/contact/' ),
						),
					),
				)
			);
			?>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
