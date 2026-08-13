<?php
/**
 * CTA band component.
 *
 * Arguments:
 *   title    string  Required.
 *   text     string  Supporting sentence. Optional.
 *   note     string  Small print under the buttons. Optional.
 *   buttons  array   List of argument arrays for the button component.
 *   variant  string  ''|'split'. Default ''.
 *   level    int     Heading level. Default 2.
 *   id       string  id for the heading, so a wrapping section can point
 *                    aria-labelledby at it.
 *   class    string  Extra classes.
 *
 * Usage:
 *   ghc_component( 'cta-band', array(
 *       'title'   => 'Ready to talk about care for your loved one?',
 *       'buttons' => array(
 *           array( 'label' => 'Request a Consultation', 'url' => '/contact' ),
 *       ),
 *   ) );
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'title'   => '',
		'text'    => '',
		'note'    => '',
		'buttons' => array(),
		'variant' => '',
		'level'   => 2,
		'id'      => '',
		'class'   => '',
	)
);

if ( '' === trim( (string) $ghc_args['title'] ) ) {
	return;
}

$ghc_tag     = 'h' . min( 6, max( 1, (int) $ghc_args['level'] ) );
$ghc_classes = array( 'ghc-cta-band' );

if ( 'split' === $ghc_args['variant'] ) {
	$ghc_classes[] = 'ghc-cta-band--split';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}
?>

<div class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>">

	<div class="ghc-cta-band__body">
		<<?php echo esc_attr( $ghc_tag ); ?>
			class="ghc-cta-band__title"
			<?php if ( $ghc_args['id'] ) : ?>
				id="<?php echo esc_attr( sanitize_title( $ghc_args['id'] ) ); ?>"
			<?php endif; ?>
		><?php echo esc_html( $ghc_args['title'] ); ?></<?php echo esc_attr( $ghc_tag ); ?>>

		<?php if ( $ghc_args['text'] ) : ?>
			<p class="ghc-cta-band__text"><?php echo esc_html( $ghc_args['text'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $ghc_args['buttons'] ) ) : ?>
		<div class="ghc-cta-band__actions ghc-button-group">
			<?php foreach ( $ghc_args['buttons'] as $ghc_button ) : ?>
				<?php ghc_component( 'button', $ghc_button ); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $ghc_args['note'] ) : ?>
		<p class="ghc-cta-band__note"><?php echo esc_html( $ghc_args['note'] ); ?></p>
	<?php endif; ?>

</div>
