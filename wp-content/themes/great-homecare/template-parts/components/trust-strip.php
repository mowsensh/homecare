<?php
/**
 * Trust strip component.
 *
 * Arguments:
 *   items    array   List of items. Each is array( 'label' => string, 'icon' => string ).
 *   variant  string  ''|'center'|'divided'. Default ''.
 *   label    string  Accessible name for the list. Default 'Why families trust us'.
 *   class    string  Extra classes.
 *
 * Usage:
 *   ghc_component( 'trust-strip', array(
 *       'items' => array(
 *           array( 'label' => 'Insured and bonded', 'icon' => 'shield-check' ),
 *       ),
 *   ) );
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'items'   => array(),
		'variant' => '',
		'label'   => __( 'Why families trust us', 'great-homecare' ),
		'class'   => '',
	)
);

if ( empty( $ghc_args['items'] ) || ! is_array( $ghc_args['items'] ) ) {
	return;
}

$ghc_classes = array( 'ghc-trust-strip' );

if ( in_array( $ghc_args['variant'], array( 'center', 'divided' ), true ) ) {
	$ghc_classes[] = 'ghc-trust-strip--' . $ghc_args['variant'];
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}
?>

<ul class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>" aria-label="<?php echo esc_attr( $ghc_args['label'] ); ?>">

	<?php foreach ( $ghc_args['items'] as $ghc_item ) : ?>
		<?php
		if ( empty( $ghc_item['label'] ) ) {
			continue;
		}
		?>
		<li class="ghc-trust-strip__item">

			<?php if ( ! empty( $ghc_item['icon'] ) ) : ?>
				<span class="ghc-trust-strip__icon">
					<?php
					/*
					 * Decorative: the label beside it already says the same
					 * thing, and announcing both would double every item.
					 */
					ghc_icon( $ghc_item['icon'] );
					?>
				</span>
			<?php endif; ?>

			<span class="ghc-trust-strip__label"><?php echo esc_html( $ghc_item['label'] ); ?></span>

		</li>
	<?php endforeach; ?>

</ul>
