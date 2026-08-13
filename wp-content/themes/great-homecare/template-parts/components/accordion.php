<?php
/**
 * Accordion component.
 *
 * Arguments:
 *   items      array  Required. Each: array( 'question' => string, 'answer' => string ).
 *                     'answer' may contain inline HTML; it is filtered through
 *                     wp_kses_post.
 *   exclusive  bool   Only one panel open at a time. Default false.
 *   open_first bool   Open the first item on load. Default false.
 *   class      string Extra classes.
 *
 * Defaults to allowing several panels open at once: on an FAQ page people
 * routinely compare two answers, and snapping one shut when another opens is
 * hostile to that.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'items'      => array(),
		'exclusive'  => false,
		'open_first' => false,
		'class'      => '',
	)
);

if ( empty( $ghc_args['items'] ) || ! is_array( $ghc_args['items'] ) ) {
	return;
}

$ghc_classes = array( 'ghc-accordion' );

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

/* Shared name attribute is what makes native <details> mutually exclusive. */
$ghc_group = $ghc_args['exclusive'] ? 'ghc-accordion-' . wp_unique_id() : '';
$ghc_index = 0;
?>

<div class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>">

	<?php foreach ( $ghc_args['items'] as $ghc_item ) : ?>
		<?php
		if ( empty( $ghc_item['question'] ) || empty( $ghc_item['answer'] ) ) {
			continue;
		}
		$ghc_index++;
		?>

		<details
			class="ghc-accordion__item"
			<?php echo $ghc_group ? ' name="' . esc_attr( $ghc_group ) . '"' : ''; ?>
			<?php echo ( $ghc_args['open_first'] && 1 === $ghc_index ) ? ' open' : ''; ?>
		>
			<summary class="ghc-accordion__summary">
				<span class="ghc-accordion__question"><?php echo esc_html( $ghc_item['question'] ); ?></span>
				<span class="ghc-accordion__marker">
					<?php ghc_icon( 'chevron-down' ); ?>
				</span>
			</summary>

			<div class="ghc-accordion__panel">
				<?php
				/*
				 * Answers are authored content and may carry a link or a
				 * phone number, so paragraph-level HTML is allowed but
				 * scripts and iframes are not.
				 */
				echo wp_kses_post( wpautop( $ghc_item['answer'] ) );
				?>
			</div>
		</details>

	<?php endforeach; ?>

</div>
