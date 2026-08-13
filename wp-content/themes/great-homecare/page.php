<?php
/**
 * Default page template.
 *
 * Used by the legal pages and any page whose content is authored in the block
 * editor rather than composed from sections. Content is wrapped in .ghc-prose,
 * which caps the measure -- a legal page is exactly where an unconstrained
 * wall of text otherwise appears.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<article class="ghc-section ghc-surface-page">
	<div class="ghc-container ghc-container--narrow">

		<?php
		while ( have_posts() ) :
			the_post();

			ghc_component(
				'section-header',
				array(
					'title' => get_the_title(),
					'level' => 1,
				)
			);
			?>

			<div class="ghc-prose">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="ghc-page-links" aria-label="' . esc_attr__( 'Page', 'great-homecare' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<?php
		endwhile;
		?>

	</div>
</article>

<?php
get_footer();
