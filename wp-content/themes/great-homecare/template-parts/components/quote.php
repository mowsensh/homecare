<?php
/**
 * Quote component.
 *
 * Arguments:
 *   text     string  Required. The quotation, plain text.
 *   cite     string  Attribution name. Optional -- but see the warning below.
 *   role     string  Relationship, e.g. "Daughter of a client". Optional.
 *   variant  string  ''|'feature'|'card'|'rule'. Default ''.
 *   mark     bool    Show the decorative quote mark. Default true.
 *   class    string  Extra classes.
 *
 * WARNING, from the client handoff: testimonials must be real and consented.
 * Do not pass an invented name, an initial, "A happy client", or any other
 * stand-in to $cite. If there is no consented attribution, there is no
 * testimonial to publish -- use the care-philosophy fallback instead.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'text'    => '',
		'cite'    => '',
		'role'    => '',
		'variant' => '',
		'mark'    => true,
		'class'   => '',
	)
);

if ( '' === trim( (string) $ghc_args['text'] ) ) {
	return;
}

$ghc_classes = array( 'ghc-quote' );

if ( in_array( $ghc_args['variant'], array( 'feature', 'card', 'rule' ), true ) ) {
	$ghc_classes[] = 'ghc-quote--' . $ghc_args['variant'];
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}
?>

<figure class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>">

	<?php if ( $ghc_args['mark'] ) : ?>
		<span class="ghc-quote__mark">
			<?php ghc_icon( 'quote' ); ?>
		</span>
	<?php endif; ?>

	<blockquote class="ghc-quote__text">
		<?php
		/*
		 * wpautop so a multi-paragraph statement keeps its breaks; kses so a
		 * quote pasted from a client email cannot smuggle markup in.
		 */
		echo wp_kses_post( wpautop( $ghc_args['text'] ) );
		?>
	</blockquote>

	<?php if ( $ghc_args['cite'] ) : ?>
		<figcaption class="ghc-quote__cite">
			<?php echo esc_html( $ghc_args['cite'] ); ?>
			<?php if ( $ghc_args['role'] ) : ?>
				<span class="ghc-quote__role"><?php echo esc_html( $ghc_args['role'] ); ?></span>
			<?php endif; ?>
		</figcaption>
	<?php endif; ?>

</figure>
