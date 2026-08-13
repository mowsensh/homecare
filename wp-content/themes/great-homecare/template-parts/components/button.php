<?php
/**
 * Button component.
 *
 * Arguments:
 *   label    string  Required. Visible text.
 *   url      string  Link target. Renders <a> when set, <button> when not.
 *   variant  string  primary|secondary|text. Default 'primary'.
 *   size     string  'lg' for the large size. Default ''.
 *   icon     string  Icon slug from assets/img/icons.svg. Default ''.
 *   icon_position string 'start'|'end'. Default 'end'.
 *   full     bool    Full width. Default false.
 *   type     string  Button type when rendering <button>. Default 'submit'.
 *   new_tab  bool    Open in a new tab. Default false.
 *   aria_label string Accessible name, when the visible label is not enough.
 *   class    string  Extra classes.
 *
 * Usage:
 *   ghc_component( 'button', array(
 *       'label' => ghc_brand( 'cta.primary_label' ),
 *       'url'   => '/contact',
 *   ) );
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'label'         => '',
		'url'           => '',
		'variant'       => 'primary',
		'size'          => '',
		'icon'          => '',
		'icon_position' => 'end',
		'full'          => false,
		'type'          => 'submit',
		'new_tab'       => false,
		'aria_label'    => '',
		'class'         => '',
	)
);

if ( '' === trim( (string) $ghc_args['label'] ) ) {
	return;
}

$ghc_variant = in_array( $ghc_args['variant'], array( 'primary', 'secondary', 'text' ), true )
	? $ghc_args['variant']
	: 'primary';

$ghc_classes = array( 'ghc-button', 'ghc-button--' . $ghc_variant );

if ( 'lg' === $ghc_args['size'] ) {
	$ghc_classes[] = 'ghc-button--lg';
}

if ( $ghc_args['full'] ) {
	$ghc_classes[] = 'ghc-button--full';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

$ghc_class_attr = esc_attr( implode( ' ', array_map( 'sanitize_html_class', explode( ' ', implode( ' ', $ghc_classes ) ) ) ) );
$ghc_aria       = $ghc_args['aria_label'] ? ' aria-label="' . esc_attr( $ghc_args['aria_label'] ) . '"' : '';
?>

<?php if ( $ghc_args['url'] ) : ?>
	<a
		class="<?php echo $ghc_class_attr; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped above. ?>"
		href="<?php echo esc_url( $ghc_args['url'] ); ?>"
		<?php
		/*
		 * rel="noopener" is not optional on a target="_blank" link -- without
		 * it the opened page can reach back through window.opener.
		 */
		if ( $ghc_args['new_tab'] ) {
			echo ' target="_blank" rel="noopener noreferrer"';
		}
		echo $ghc_aria; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped above.
		?>
	>
<?php else : ?>
	<button
		class="<?php echo $ghc_class_attr; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped above. ?>"
		type="<?php echo esc_attr( in_array( $ghc_args['type'], array( 'submit', 'button', 'reset' ), true ) ? $ghc_args['type'] : 'submit' ); ?>"
		<?php echo $ghc_aria; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped above. ?>
	>
<?php endif; ?>

	<?php if ( $ghc_args['icon'] && 'start' === $ghc_args['icon_position'] ) : ?>
		<?php ghc_icon( $ghc_args['icon'] ); ?>
	<?php endif; ?>

	<span><?php echo esc_html( $ghc_args['label'] ); ?></span>

	<?php if ( $ghc_args['icon'] && 'start' !== $ghc_args['icon_position'] ) : ?>
		<?php ghc_icon( $ghc_args['icon'] ); ?>
	<?php endif; ?>

<?php if ( $ghc_args['url'] ) : ?>
	</a>
<?php else : ?>
	</button>
<?php endif; ?>
