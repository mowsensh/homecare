<?php
/**
 * Logo component.
 *
 * Arguments:
 *   surface  string  'light'|'dark'. Default 'light'. Determines whether the
 *                    supplied PNG is safe to render here.
 *   tagline  bool    Show the tagline beneath the wordmark. Default true.
 *   size     string  ''|'sm'|'lg'. Default ''.
 *   linked   bool    Wrap in a home link. Default true.
 *   class    string  Extra classes.
 *
 * Why the surface argument exists: the client's PNG has opaque white corners
 * and no transparency, so placing it on a navy or gold band paints a white
 * square. Rather than quietly shipping that, this component falls back to a
 * typographic wordmark on dark surfaces. Once a transparent or vector asset
 * arrives, delete the branch -- do not work around it further.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'surface' => 'light',
		'tagline' => true,
		'size'    => '',
		'linked'  => true,
		'class'   => '',
	)
);

$ghc_classes = array( 'ghc-logo' );

if ( in_array( $ghc_args['size'], array( 'sm', 'lg' ), true ) ) {
	$ghc_classes[] = 'ghc-logo--' . $ghc_args['size'];
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

$ghc_logo_id  = (int) get_theme_mod( 'custom_logo' );
$ghc_show_img = 'dark' !== $ghc_args['surface'] && $ghc_logo_id && wp_attachment_is_image( $ghc_logo_id );

$ghc_tag       = $ghc_args['linked'] ? 'a' : 'span';
$ghc_href_attr = $ghc_args['linked'] ? ' href="' . esc_url( home_url( '/' ) ) . '"' : '';

/*
 * The accessible name is the business name, not "logo" -- a screen reader
 * announcing "Great Homecare Services, link" is useful; "logo, link" is not.
 */
$ghc_aria = $ghc_args['linked']
	? ' aria-label="' . esc_attr( sprintf( /* translators: %s: business name. */ __( '%s — home', 'great-homecare' ), ghc_brand( 'name' ) ) ) . '"'
	: '';
?>

<<?php echo esc_attr( $ghc_tag ); ?>
	class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>"
	<?php
	echo $ghc_href_attr; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped above.
	echo $ghc_aria;      // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped above.
	?>
>

	<?php if ( $ghc_show_img ) : ?>
		<span class="ghc-logo__mark">
			<?php
			/*
			 * Decorative alt: the wordmark beside it already carries the
			 * business name, and the link has its own accessible name.
			 */
			echo wp_get_attachment_image(
				$ghc_logo_id,
				'full',
				false,
				array(
					'alt'     => '',
					'loading' => 'eager',
				)
			);
			?>
		</span>
	<?php endif; ?>

	<span class="ghc-logo__text">
		<span class="ghc-logo__wordmark"><?php ghc_brand_e( 'name' ); ?></span>

		<?php if ( $ghc_args['tagline'] ) : ?>
			<span class="ghc-logo__tagline"><?php ghc_brand_e( 'tagline' ); ?></span>
		<?php endif; ?>
	</span>

</<?php echo esc_attr( $ghc_tag ); ?>>
