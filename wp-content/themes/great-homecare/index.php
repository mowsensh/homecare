<?php
/**
 * Main template -- blog / Resources archive and final fallback.
 *
 * The brief asks for this to exist and be styled even if the section launches
 * with nothing in it, and rules out "coming soon" filler. The empty branch
 * below is what that means in practice.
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
				'title'   => is_home() && ! is_front_page()
					? get_the_title( (int) get_option( 'page_for_posts' ) )
					: __( 'Resources', 'great-homecare' ),
				'lede'    => __( 'Practical guidance for families arranging care at home in Toronto and the GTA.', 'great-homecare' ),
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
					'title'   => __( 'No resources published yet', 'great-homecare' ),
					'text'    => __( 'We are preparing guidance for families arranging care at home. In the meantime, our team is happy to answer your questions directly.', 'great-homecare' ),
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
