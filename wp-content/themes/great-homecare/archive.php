<?php
/**
 * Archive template -- category and date archives for Resources.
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
				'eyebrow' => __( 'Resources', 'great-homecare' ),
				/*
				 * get_the_archive_title() wraps the label in markup, so strip
				 * it -- the component escapes its title and would otherwise
				 * print the tags literally.
				 */
				'title'   => wp_strip_all_tags( get_the_archive_title() ),
				'lede'    => wp_strip_all_tags( get_the_archive_description() ),
				'level'   => 1,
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
					'screen_reader_text' => __( 'Resources navigation', 'great-homecare' ),
				)
			);
			?>

		<?php else : ?>

			<?php
			ghc_component(
				'empty-state',
				array(
					'icon'    => 'clipboard',
					'title'   => __( 'Nothing here yet', 'great-homecare' ),
					'text'    => __( 'There are no resources in this section at the moment.', 'great-homecare' ),
					'buttons' => array(
						array(
							'label'   => __( 'All resources', 'great-homecare' ),
							'url'     => home_url( '/resources/' ),
							'variant' => 'secondary',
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
