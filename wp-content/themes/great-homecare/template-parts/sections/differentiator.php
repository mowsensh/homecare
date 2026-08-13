<?php
/**
 * Differentiator section.
 *
 * Renders the client-approved differentiator statement verbatim from
 * ghc_brand( 'differentiator' ). The brief says to use it exactly as approved,
 * so it is not paraphrased, trimmed or split here.
 *
 * OUTSTANDING CLIENT ITEM: the approved statement reads "honor" while the rest
 * of the site uses Canadian English ("honour"). It is preserved as approved.
 * Confirm with the client before launch which way it should read -- correcting
 * an approved quote unilaterally is not this template's call to make.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="ghc-section ghc-section--lg ghc-surface-inverse" aria-labelledby="ghc-difference-title">
	<div class="ghc-container">

		<?php
		ghc_component(
			'section-header',
			array(
				'eyebrow' => __( 'What sets us apart', 'great-homecare' ),
				'title'   => __( 'We care for the whole person', 'great-homecare' ),
				'id'      => 'ghc-difference-title',
				'align'   => 'center',
				'class'   => 'ghc-center',
			)
		);

		ghc_component(
			'quote',
			array(
				'text'    => ghc_brand( 'differentiator' ),
				'variant' => 'feature',
			)
		);
		?>

	</div>
</section>
