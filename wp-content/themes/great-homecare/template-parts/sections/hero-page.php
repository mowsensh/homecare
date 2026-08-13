<?php
/**
 * Inner page hero.
 *
 * The compact title band every page below Home opens with. Same gradient as
 * the home hero so the pages read as one site, less vertical weight so the
 * content starts sooner.
 *
 * Arguments:
 *   title    string  Required. The page H1.
 *   eyebrow  string  Small label above the title. Optional.
 *   lede     string  Supporting sentence. Optional.
 *   buttons  array   Argument arrays for the button component. Optional.
 *
 * Usage:
 *   ghc_section( 'hero-page', array(
 *       'eyebrow' => 'About us',
 *       'title'   => 'Care built around the whole person',
 *   ) );
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'title'   => get_the_title(),
		'eyebrow' => '',
		'lede'    => '',
		'buttons' => array(),
	)
);

if ( '' === trim( (string) $ghc_args['title'] ) ) {
	return;
}
?>

<section class="ghc-hero ghc-hero--page ghc-surface-page" aria-labelledby="ghc-page-title">
	<div class="ghc-container ghc-hero__inner">
		<div class="ghc-hero__body">

			<?php
			ghc_component(
				'section-header',
				array(
					'eyebrow' => $ghc_args['eyebrow'],
					'title'   => $ghc_args['title'],
					'lede'    => $ghc_args['lede'],
					'level'   => 1,
					'id'      => 'ghc-page-title',
					'class'   => 'ghc-no-margin',
				)
			);
			?>

			<?php if ( ! empty( $ghc_args['buttons'] ) ) : ?>
				<div class="ghc-hero__actions ghc-button-group">
					<?php foreach ( $ghc_args['buttons'] as $ghc_button ) : ?>
						<?php ghc_component( 'button', $ghc_button ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
