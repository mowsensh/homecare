<?php
/**
 * Phone link component.
 *
 * Arguments:
 *   label     string  Small label above the number, e.g. 'Call us'. Optional.
 *   icon      bool    Show the handset icon. Default true.
 *   size      string  ''|'lg'. Default ''.
 *   stacked   bool    Label above number rather than inline. Default false.
 *   class     string  Extra classes.
 *
 * The number and the tel: href both come from ghc_brand(), so they cannot
 * drift apart. Never hardcode either one.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'label'   => '',
		'icon'    => true,
		'size'    => '',
		'stacked' => false,
		'class'   => '',
	)
);

$ghc_classes = array( 'ghc-phone' );

if ( 'lg' === $ghc_args['size'] ) {
	$ghc_classes[] = 'ghc-phone--lg';
}

if ( $ghc_args['stacked'] ) {
	$ghc_classes[] = 'ghc-phone--stacked';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}
?>

<a
	class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>"
	href="<?php echo esc_url( ghc_brand( 'phone.link' ) ); ?>"
	<?php
	/*
	 * Screen readers read a bare number as digits run together. Spelling the
	 * purpose out in the accessible name is clearer than any punctuation trick.
	 */
	printf(
		'aria-label="%s"',
		esc_attr(
			sprintf(
				/* translators: %s: telephone number. */
				__( 'Call Great Homecare Services on %s', 'great-homecare' ),
				ghc_brand( 'phone.display' )
			)
		)
	);
	?>
>
	<?php if ( $ghc_args['icon'] ) : ?>
		<span class="ghc-phone__icon">
			<?php ghc_icon( 'phone' ); ?>
		</span>
	<?php endif; ?>

	<span>
		<?php if ( $ghc_args['label'] ) : ?>
			<span class="ghc-phone__label"><?php echo esc_html( $ghc_args['label'] ); ?></span>
		<?php endif; ?>
		<span class="ghc-phone__number"><?php ghc_brand_e( 'phone.display' ); ?></span>
	</span>
</a>
