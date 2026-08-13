<?php
/**
 * Service area list component.
 *
 * Arguments:
 *   areas  array   Override the list. Defaults to ghc_brand( 'service_area.areas' ).
 *   label  string  Accessible name for the list.
 *   class  string  Extra classes.
 *
 * Rendered as a list rather than a run of styled spans so screen readers
 * announce the count -- "list, 8 items" is genuinely useful when someone is
 * checking whether their neighbourhood is covered.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'areas' => null,
		'label' => __( 'Neighbourhoods we serve', 'great-homecare' ),
		'class' => '',
	)
);

$ghc_areas = null === $ghc_args['areas']
	? ghc_brand( 'service_area.areas' )
	: $ghc_args['areas'];

if ( empty( $ghc_areas ) || ! is_array( $ghc_areas ) ) {
	return;
}
?>

<ul
	class="<?php echo esc_attr( trim( 'ghc-area-list ' . $ghc_args['class'] ) ); ?>"
	aria-label="<?php echo esc_attr( $ghc_args['label'] ); ?>"
>
	<?php foreach ( $ghc_areas as $ghc_area ) : ?>
		<li class="ghc-area-list__item"><?php echo esc_html( $ghc_area ); ?></li>
	<?php endforeach; ?>
</ul>
