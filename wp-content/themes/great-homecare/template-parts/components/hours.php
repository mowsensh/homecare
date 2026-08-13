<?php
/**
 * Office hours component.
 *
 * Arguments:
 *   show_availability bool  Include the 24/7 care callout. Default true.
 *   caption           string Table caption. Default 'Office hours'.
 *   class             string Extra classes.
 *
 * Renders the office-hours table and, separately, the care-availability note.
 *
 * These two are one component precisely so they stay together AND stay
 * visually distinct. The brief lists "mixing office hours with 24/7 care
 * availability" as a high-risk mistake: the office closes on Sunday, but care
 * does not, and a family reading a single merged list would conclude nobody is
 * available. Do not render the table without the callout.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'show_availability' => true,
		'caption'           => __( 'Office hours', 'great-homecare' ),
		'class'             => '',
	)
);

$ghc_hours = ghc_brand( 'office_hours' );

if ( empty( $ghc_hours ) ) {
	return;
}
?>

<div class="<?php echo esc_attr( trim( 'ghc-hours-block ' . $ghc_args['class'] ) ); ?>">

	<table class="ghc-hours">
		<caption class="ghc-sr-only"><?php echo esc_html( $ghc_args['caption'] ); ?></caption>
		<tbody>
			<?php foreach ( $ghc_hours as $ghc_row ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $ghc_row['days'] ); ?></th>
					<td><?php echo esc_html( $ghc_row['hours'] ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $ghc_args['show_availability'] ) : ?>
		<div class="ghc-availability">
			<span class="ghc-availability__icon">
				<?php ghc_icon( 'clock-around' ); ?>
			</span>
			<div>
				<p class="ghc-availability__title"><?php esc_html_e( 'Care availability', 'great-homecare' ); ?></p>
				<p class="ghc-availability__text"><?php ghc_brand_e( 'care_availability' ); ?></p>
			</div>
		</div>
	<?php endif; ?>

</div>
