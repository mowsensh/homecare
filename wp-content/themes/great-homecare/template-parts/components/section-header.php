<?php
/**
 * Section header component.
 *
 * Arguments:
 *   eyebrow  string  Small label above the heading. Optional.
 *   title    string  Required. The heading text.
 *   lede     string  Supporting sentence below the heading. Optional.
 *   level    int     Heading level 1-6. Default 2.
 *   align    string  'start'|'center'. Default 'start'.
 *   id       string  id attribute for the heading, for aria-labelledby.
 *   class    string  Extra classes.
 *
 * Heading level is an argument because the correct level depends on where the
 * section sits, and the brief requires one H1 per page with a logical order.
 * Never pick a level for its size -- change the level, style stays the same.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow' => '',
		'title'   => '',
		'lede'    => '',
		'level'   => 2,
		'align'   => 'start',
		'id'      => '',
		'class'   => '',
	)
);

if ( '' === trim( (string) $ghc_args['title'] ) ) {
	return;
}

$ghc_level = min( 6, max( 1, (int) $ghc_args['level'] ) );
$ghc_tag   = 'h' . $ghc_level;

$ghc_classes = array( 'ghc-section-header' );

if ( 'center' === $ghc_args['align'] ) {
	$ghc_classes[] = 'ghc-section-header--center';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}
?>

<div class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>">

	<?php if ( $ghc_args['eyebrow'] ) : ?>
		<p class="ghc-eyebrow"><?php echo esc_html( $ghc_args['eyebrow'] ); ?></p>
	<?php endif; ?>

	<<?php echo esc_attr( $ghc_tag ); ?>
		class="ghc-section-header__title"
		<?php if ( $ghc_args['id'] ) : ?>
			id="<?php echo esc_attr( sanitize_title( $ghc_args['id'] ) ); ?>"
		<?php endif; ?>
	><?php echo esc_html( $ghc_args['title'] ); ?></<?php echo esc_attr( $ghc_tag ); ?>>

	<?php if ( $ghc_args['lede'] ) : ?>
		<p class="ghc-section-header__lede"><?php echo esc_html( $ghc_args['lede'] ); ?></p>
	<?php endif; ?>

</div>
