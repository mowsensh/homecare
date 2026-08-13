<?php
/**
 * Empty state component.
 *
 * Arguments:
 *   title   string  Required.
 *   text    string  Explanation. Optional.
 *   icon    string  Icon slug. Default 'sparkle'.
 *   buttons array   Argument arrays for the button component.
 *   class   string  Extra classes.
 *
 * The brief forbids "coming soon" filler. An empty state should say what is
 * true right now and offer the reader a useful next step -- usually contacting
 * the office. Do not use this component to apologise for missing content or to
 * promise a launch date the client has not agreed.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'title'   => '',
		'text'    => '',
		'icon'    => 'sparkle',
		'buttons' => array(),
		'class'   => '',
	)
);

if ( '' === trim( (string) $ghc_args['title'] ) ) {
	return;
}
?>

<div class="<?php echo esc_attr( trim( 'ghc-empty-state ' . $ghc_args['class'] ) ); ?>">

	<?php if ( $ghc_args['icon'] ) : ?>
		<span class="ghc-empty-state__icon">
			<?php ghc_icon( $ghc_args['icon'] ); ?>
		</span>
	<?php endif; ?>

	<h2 class="ghc-empty-state__title"><?php echo esc_html( $ghc_args['title'] ); ?></h2>

	<?php if ( $ghc_args['text'] ) : ?>
		<p class="ghc-empty-state__text"><?php echo esc_html( $ghc_args['text'] ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $ghc_args['buttons'] ) ) : ?>
		<div class="ghc-cluster ghc-cluster--center ghc-button-group">
			<?php foreach ( $ghc_args['buttons'] as $ghc_button ) : ?>
				<?php ghc_component( 'button', $ghc_button ); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</div>
