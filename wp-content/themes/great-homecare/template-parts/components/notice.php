<?php
/**
 * Notice component.
 *
 * Arguments:
 *   type   string  ''|'success'|'error'|'info'. Default 'info'.
 *   title  string  Optional bold first line.
 *   text   string  Required. Message body; inline HTML allowed.
 *   live   bool    Announce to screen readers when it appears. Default true
 *                  for success and error.
 *   class  string  Extra classes.
 *
 * A notice rendered in response to a form submission must be announced, which
 * is what $live does -- otherwise a screen reader user submits the form and
 * hears nothing at all.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'type'  => 'info',
		'title' => '',
		'text'  => '',
		'live'  => null,
		'class' => '',
	)
);

if ( '' === trim( (string) $ghc_args['text'] ) ) {
	return;
}

$ghc_type = in_array( $ghc_args['type'], array( 'success', 'error', 'info' ), true )
	? $ghc_args['type']
	: 'info';

$ghc_icons = array(
	'success' => 'check',
	'error'   => 'close',
	'info'    => 'sparkle',
);

$ghc_classes = array( 'ghc-notice', 'ghc-notice--' . $ghc_type );

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

$ghc_live = null === $ghc_args['live']
	? in_array( $ghc_type, array( 'success', 'error' ), true )
	: (bool) $ghc_args['live'];

/*
 * assertive for errors -- an error interrupts whatever else is being read,
 * because the person needs to fix it before continuing. polite for everything
 * else so a confirmation waits its turn.
 */
$ghc_role = '';

if ( $ghc_live ) {
	$ghc_role = 'error' === $ghc_type
		? ' role="alert"'
		: ' role="status"';
}
?>

<div
	class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>"
	<?php echo $ghc_role; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Fixed literal strings. ?>
>
	<span class="ghc-notice__icon">
		<?php ghc_icon( $ghc_icons[ $ghc_type ] ); ?>
	</span>

	<div class="ghc-notice__body">
		<?php if ( $ghc_args['title'] ) : ?>
			<p class="ghc-notice__title"><?php echo esc_html( $ghc_args['title'] ); ?></p>
		<?php endif; ?>

		<?php echo wp_kses_post( wpautop( $ghc_args['text'] ) ); ?>
	</div>
</div>
