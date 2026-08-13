<?php
/**
 * Service card component.
 *
 * Arguments:
 *   title   string  Required. Service name.
 *   text    string  Short description. Optional.
 *   icon    string  Icon slug. Optional.
 *   url     string  Link target. Makes the whole card clickable. Optional.
 *   level   int     Heading level. Default 3.
 *   class   string  Extra classes.
 *
 * The whole card is clickable via a stretched link, but the link text stays
 * the service name so screen readers announce something meaningful rather
 * than "link".
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'title' => '',
		'text'  => '',
		'icon'  => '',
		'url'   => '',
		'level' => 3,
		'class' => '',
	)
);

if ( '' === trim( (string) $ghc_args['title'] ) ) {
	return;
}

$ghc_tag     = 'h' . min( 6, max( 1, (int) $ghc_args['level'] ) );
$ghc_classes = array( 'ghc-card' );

if ( $ghc_args['url'] ) {
	$ghc_classes[] = 'ghc-card--interactive';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}
?>

<article class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>">

	<?php if ( $ghc_args['icon'] ) : ?>
		<div class="ghc-card__icon">
			<?php ghc_icon( $ghc_args['icon'] ); ?>
		</div>
	<?php endif; ?>

	<<?php echo esc_attr( $ghc_tag ); ?> class="ghc-card__title">
		<?php if ( $ghc_args['url'] ) : ?>
			<a class="ghc-stretch-link" href="<?php echo esc_url( $ghc_args['url'] ); ?>">
				<?php echo esc_html( $ghc_args['title'] ); ?>
			</a>
		<?php else : ?>
			<?php echo esc_html( $ghc_args['title'] ); ?>
		<?php endif; ?>
	</<?php echo esc_attr( $ghc_tag ); ?>>

	<?php if ( $ghc_args['text'] ) : ?>
		<p class="ghc-card__text"><?php echo esc_html( $ghc_args['text'] ); ?></p>
	<?php endif; ?>

</article>
