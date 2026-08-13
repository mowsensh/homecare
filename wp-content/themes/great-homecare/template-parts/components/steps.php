<?php
/**
 * Steps component.
 *
 * Arguments:
 *   items      array  Required. Each: array( 'title' => string, 'text' => string ).
 *   connected  bool   Draw connector lines between steps. Default true.
 *   level      int    Heading level for each step title. Default 3.
 *   label      string Accessible name for the list.
 *   class      string Extra classes.
 *
 * Renders an <ol> because the order is the meaning -- this is a sequence, not
 * a set of features.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'items'     => array(),
		'connected' => true,
		'level'     => 3,
		'label'     => __( 'How it works', 'great-homecare' ),
		'class'     => '',
	)
);

if ( empty( $ghc_args['items'] ) || ! is_array( $ghc_args['items'] ) ) {
	return;
}

$ghc_tag     = 'h' . min( 6, max( 1, (int) $ghc_args['level'] ) );
$ghc_classes = array( 'ghc-steps' );

if ( $ghc_args['connected'] ) {
	$ghc_classes[] = 'ghc-steps--connected';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

$ghc_total = count( $ghc_args['items'] );
$ghc_index = 0;
?>

<ol class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>" aria-label="<?php echo esc_attr( $ghc_args['label'] ); ?>">

	<?php foreach ( $ghc_args['items'] as $ghc_item ) : ?>
		<?php
		if ( empty( $ghc_item['title'] ) ) {
			continue;
		}
		$ghc_index++;
		?>
		<li class="ghc-steps__item">

			<span class="ghc-steps__number">
				<?php echo esc_html( (string) $ghc_index ); ?>
				<span class="ghc-sr-only">
					<?php
					printf(
						/* translators: 1: current step number, 2: total number of steps. */
						esc_html__( 'Step %1$s of %2$s', 'great-homecare' ),
						esc_html( (string) $ghc_index ),
						esc_html( (string) $ghc_total )
					);
					?>
				</span>
			</span>

			<<?php echo esc_attr( $ghc_tag ); ?> class="ghc-steps__title"><?php echo esc_html( $ghc_item['title'] ); ?></<?php echo esc_attr( $ghc_tag ); ?>>

			<?php if ( ! empty( $ghc_item['text'] ) ) : ?>
				<p class="ghc-steps__text"><?php echo esc_html( $ghc_item['text'] ); ?></p>
			<?php endif; ?>

		</li>
	<?php endforeach; ?>

</ol>
