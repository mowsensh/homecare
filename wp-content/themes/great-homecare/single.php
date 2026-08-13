<?php
/**
 * Single post template.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<article class="ghc-section ghc-surface-page">
		<div class="ghc-container ghc-container--narrow">

			<header class="ghc-entry__header">
				<?php
				$ghc_categories = get_the_category();

				ghc_component(
					'section-header',
					array(
						'eyebrow' => ! empty( $ghc_categories ) ? $ghc_categories[0]->name : '',
						'title'   => get_the_title(),
						'level'   => 1,
					)
				);
				?>

				<div class="ghc-entry__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
					<span>
						<?php
						printf(
							/* translators: %s: estimated reading time in minutes. */
							esc_html__( '%s min read', 'great-homecare' ),
							esc_html( (string) ghc_read_time() )
						);
						?>
					</span>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="ghc-entry__media">
					<?php
					ghc_component(
						'media-figure',
						array(
							'image_id' => get_post_thumbnail_id(),
							'alt'      => get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ),
							'ratio'    => '16x9',
							'priority' => true,
						)
					);
					?>
				</div>
			<?php endif; ?>

			<div class="ghc-prose">
				<?php the_content(); ?>
			</div>

		</div>
	</article>

	<section class="ghc-section ghc-surface-inverse">
		<div class="ghc-container">
			<?php
			ghc_component(
				'cta-band',
				array(
					'title'   => __( 'Talk to us about care for your loved one', 'great-homecare' ),
					'text'    => __( 'Every family starts with a conversation. Tell us what you need and we will explain how we can help.', 'great-homecare' ),
					'buttons' => array(
						array(
							'label' => ghc_brand( 'cta.primary_label' ),
							'url'   => home_url( '/contact/' ),
							'size'  => 'lg',
						),
					),
				)
			);
			?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
