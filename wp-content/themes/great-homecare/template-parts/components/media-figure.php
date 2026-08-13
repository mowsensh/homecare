<?php
/**
 * Media figure component.
 *
 * Arguments:
 *   image_id int     Attachment ID. When absent, the brand treatment renders.
 *   alt      string  Alt text. Required whenever image_id is set and the image
 *                    carries meaning. Pass '' only for decorative photography.
 *   ratio    string  16x9|4x3|1x1|portrait. Default '16x9'.
 *   caption  string  Visible caption overlaid on the image. Optional.
 *   priority bool    True for the LCP image (above the fold). Default false.
 *   accent   bool    Gold rule along the bottom edge. Default false.
 *   class    string  Extra classes.
 *
 * Usage:
 *   ghc_component( 'media-figure', array(
 *       'image_id' => get_post_thumbnail_id(),
 *       'alt'      => 'A caregiver and client sharing tea at a kitchen table',
 *       'ratio'    => '4x3',
 *   ) );
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'image_id' => 0,
		'alt'      => '',
		'ratio'    => '16x9',
		'caption'  => '',
		'priority' => false,
		'accent'   => false,
		'class'    => '',
	)
);

$ghc_ratio = in_array( $ghc_args['ratio'], array( '16x9', '4x3', '1x1', 'portrait' ), true )
	? $ghc_args['ratio']
	: '16x9';

$ghc_classes = array( 'ghc-figure' );

if ( $ghc_args['accent'] ) {
	$ghc_classes[] = 'ghc-figure--accent';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

$ghc_image_id = (int) $ghc_args['image_id'];
$ghc_has_image = $ghc_image_id > 0 && wp_attachment_is_image( $ghc_image_id );
?>

<figure class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>" data-ratio="<?php echo esc_attr( $ghc_ratio ); ?>">

	<?php
	if ( $ghc_has_image ) {

		/*
		 * The above-the-fold image must not be lazy-loaded -- deferring the
		 * LCP element is the single most common way to miss the brief's 2.5s
		 * mobile target. fetchpriority high tells the browser to start it
		 * before other images.
		 */
		echo wp_get_attachment_image(
			$ghc_image_id,
			'ghc-' . ( 'portrait' === $ghc_ratio ? 'portrait' : $ghc_ratio ),
			false,
			array(
				'alt'           => esc_attr( $ghc_args['alt'] ),
				'loading'       => $ghc_args['priority'] ? 'eager' : 'lazy',
				'decoding'      => $ghc_args['priority'] ? 'sync' : 'async',
				'fetchpriority' => $ghc_args['priority'] ? 'high' : 'auto',
			)
		);

	} else {
		/*
		 * No photograph yet. Render the brand treatment rather than an empty
		 * box or a stock placeholder -- see the component's stylesheet for why
		 * this is not the "placeholder" the brief forbids.
		 */
		?>
		<div class="ghc-figure__treatment" aria-hidden="true"></div>
		<?php
	}
	?>

	<?php if ( $ghc_args['caption'] && $ghc_has_image ) : ?>
		<figcaption class="ghc-figure__caption"><?php echo esc_html( $ghc_args['caption'] ); ?></figcaption>
	<?php endif; ?>

</figure>
