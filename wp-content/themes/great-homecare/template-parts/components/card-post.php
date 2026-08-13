<?php
/**
 * Post card component.
 *
 * Arguments:
 *   post_id  int   Post to render. Defaults to the current post in the loop.
 *   level    int   Heading level. Default 3.
 *   class    string Extra classes.
 *
 * Shows a read time, which the brief asks for on the Resources archive.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'post_id' => 0,
		'level'   => 3,
		'class'   => '',
	)
);

$ghc_post = $ghc_args['post_id'] ? get_post( (int) $ghc_args['post_id'] ) : get_post();

if ( ! $ghc_post ) {
	return;
}

$ghc_tag        = 'h' . min( 6, max( 1, (int) $ghc_args['level'] ) );
$ghc_categories = get_the_category( $ghc_post->ID );
$ghc_thumb_id   = get_post_thumbnail_id( $ghc_post );
?>

<article class="<?php echo esc_attr( trim( 'ghc-card ghc-card--interactive ghc-post-card ' . $ghc_args['class'] ) ); ?>">

	<?php
	if ( $ghc_thumb_id ) {
		ghc_component(
			'media-figure',
			array(
				'image_id' => $ghc_thumb_id,
				/*
				 * Empty alt: the card's heading directly beneath states the
				 * same thing, so describing the image would repeat it. A
				 * decorative image in a linked card is the textbook alt=""
				 * case.
				 */
				'alt'      => '',
				'ratio'    => '16x9',
				'class'    => 'ghc-figure--flat',
			)
		);
	}
	?>

	<div class="ghc-post-card__body">

		<div class="ghc-post-card__meta">
			<?php if ( ! empty( $ghc_categories ) ) : ?>
				<span class="ghc-post-card__category"><?php echo esc_html( $ghc_categories[0]->name ); ?></span>
			<?php endif; ?>

			<time datetime="<?php echo esc_attr( get_the_date( 'c', $ghc_post ) ); ?>">
				<?php echo esc_html( get_the_date( '', $ghc_post ) ); ?>
			</time>

			<span>
				<?php
				printf(
					/* translators: %s: estimated reading time in minutes. */
					esc_html__( '%s min read', 'great-homecare' ),
					esc_html( (string) ghc_read_time( $ghc_post ) )
				);
				?>
			</span>
		</div>

		<<?php echo esc_attr( $ghc_tag ); ?> class="ghc-post-card__title">
			<a class="ghc-stretch-link" href="<?php echo esc_url( get_permalink( $ghc_post ) ); ?>">
				<?php echo esc_html( get_the_title( $ghc_post ) ); ?>
			</a>
		</<?php echo esc_attr( $ghc_tag ); ?>>

		<p class="ghc-post-card__excerpt ghc-clamp">
			<?php echo esc_html( get_the_excerpt( $ghc_post ) ); ?>
		</p>

	</div>

</article>
