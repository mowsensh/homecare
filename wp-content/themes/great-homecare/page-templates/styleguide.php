<?php
/**
 * Template Name: Styleguide
 *
 * Living reference for the design system. Every token and every component is
 * rendered here using the same code paths the real pages use, so this page
 * cannot drift from what actually ships -- if a component breaks, it breaks
 * here first.
 *
 * Check any new or changed component against all three surfaces on this page
 * before using it. That is the whole point of the surface demos below.
 *
 * The page is noindex (see ghc_noindex_styleguide) and is deliberately absent
 * from every navigation menu.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

/**
 * WCAG relative luminance for a hex colour.
 *
 * Mirrors tools/check-contrast.mjs so the table below reports real, computed
 * numbers rather than figures someone typed in and forgot to update.
 *
 * @param string $hex Colour as #rrggbb.
 * @return float
 */
function ghc_sg_luminance( $hex ) {
	$hex     = ltrim( $hex, '#' );
	$channel = static function ( $value ) {
		$c = $value / 255;
		return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	};

	return 0.2126 * $channel( hexdec( substr( $hex, 0, 2 ) ) )
		+ 0.7152 * $channel( hexdec( substr( $hex, 2, 2 ) ) )
		+ 0.0722 * $channel( hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Contrast ratio between two hex colours.
 *
 * @param string $a First colour.
 * @param string $b Second colour.
 * @return float
 */
function ghc_sg_contrast( $a, $b ) {
	$la = ghc_sg_luminance( $a );
	$lb = ghc_sg_luminance( $b );

	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

$ghc_palette = array(
	'navy-900'    => array( '#0A1F38', 'Deepest navy — footer' ),
	'navy-800'    => array( '#0F2A47', 'PRIMARY — headings, bands' ),
	'navy-700'    => array( '#1B3D63', 'Links, hover' ),
	'navy-600'    => array( '#2C5480', 'Muted text on light' ),
	'navy-100'    => array( '#E3EAF2', 'Muted text on navy' ),
	'gold-700'    => array( '#805F13', 'Only gold legal as text' ),
	'gold-500'    => array( '#C9A227', 'Accent — decorative on light' ),
	'gold-200'    => array( '#F0E2B8', 'Soft wash, backgrounds' ),
	'cream-50'    => array( '#FDFBF6', 'Page background' ),
	'cream-100'   => array( '#F8F2E7', 'Soft sections' ),
	'cream-200'   => array( '#EFE6D6', 'Decorative hairlines' ),
	'warm-500'    => array( '#8C8378', 'Form field borders' ),
	'ink'         => array( '#2E2A25', 'Body copy' ),
	'success-600' => array( '#2F6B45', 'Form success' ),
	'error-600'   => array( '#B3261E', 'Form error' ),
);

$ghc_contrast_pairs = array(
	array( 'ink', 'cream-50', 4.5, 'Body copy on page background' ),
	array( 'navy-800', 'cream-50', 4.5, 'Headings on page background' ),
	array( 'navy-700', 'cream-50', 4.5, 'Links on page background' ),
	array( 'gold-700', 'cream-50', 4.5, 'Accent text and meaningful icons' ),
	array( 'navy-800', 'gold-500', 4.5, 'Primary button label on gold' ),
	array( 'cream-50', 'navy-800', 4.5, 'Body copy on a navy band' ),
	array( 'gold-500', 'navy-800', 4.5, 'Gold accent on a navy band' ),
	array( 'warm-500', 'cream-50', 3, 'Form field border (non-text UI)' ),
	array( 'error-600', 'cream-50', 4.5, 'Form error message' ),
	array( 'gold-500', 'cream-50', 4.5, 'Accent gold as text on light' ),
);

$ghc_type_scale = array(
	'--ghc-text-5xl'  => array( 'ghc-hero__title', 'Display / hero' ),
	'--ghc-text-4xl'  => array( 'h1', 'H1' ),
	'--ghc-text-3xl'  => array( 'h2', 'H2' ),
	'--ghc-text-2xl'  => array( 'h3', 'H3' ),
	'--ghc-text-xl'   => array( 'h4', 'H4 / card title' ),
	'--ghc-text-lg'   => array( '', 'Lede' ),
	'--ghc-text-md'   => array( '', 'Large body' ),
	'--ghc-text-base' => array( '', 'Body — 16px mobile, 18px desktop' ),
	'--ghc-text-sm'   => array( '', 'Meta, captions' ),
	'--ghc-text-xs'   => array( '', 'Fine print' ),
);

$ghc_space_scale = array( '3xs', '2xs', 'xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl' );

$ghc_icons = array(
	'heart-hands',
	'chat',
	'home',
	'meal',
	'clock',
	'support',
	'shield-check',
	'user-check',
	'clock-around',
	'map-pin',
	'phone',
	'mail',
	'calendar',
	'clipboard',
	'menu',
	'close',
	'chevron-down',
	'arrow-right',
	'check',
	'sparkle',
	'quote',
);

$ghc_sections = array(
	'colour'     => __( 'Colour', 'great-homecare' ),
	'contrast'   => __( 'Contrast', 'great-homecare' ),
	'typography' => __( 'Typography', 'great-homecare' ),
	'space'      => __( 'Space', 'great-homecare' ),
	'surfaces'   => __( 'Surfaces', 'great-homecare' ),
	'buttons'    => __( 'Buttons', 'great-homecare' ),
	'cards'      => __( 'Cards', 'great-homecare' ),
	'trust'      => __( 'Trust strip', 'great-homecare' ),
	'steps'      => __( 'Steps', 'great-homecare' ),
	'quotes'     => __( 'Quotes', 'great-homecare' ),
	'accordion'  => __( 'Accordion', 'great-homecare' ),
	'forms'      => __( 'Forms', 'great-homecare' ),
	'notices'    => __( 'Notices', 'great-homecare' ),
	'media'      => __( 'Media', 'great-homecare' ),
	'contact'    => __( 'Contact details', 'great-homecare' ),
	'empty'      => __( 'Empty state', 'great-homecare' ),
	'icons'      => __( 'Icons', 'great-homecare' ),
);

get_header();
?>

<section class="ghc-section ghc-surface-page">
	<div class="ghc-container">

		<?php
		ghc_component(
			'section-header',
			array(
				'eyebrow' => __( 'Internal reference', 'great-homecare' ),
				'title'   => __( 'Design system', 'great-homecare' ),
				'lede'    => __( 'Every token and component in the Great Homecare theme, rendered by the same code the live pages use. Check new work against all three surfaces before shipping it.', 'great-homecare' ),
				'level'   => 1,
			)
		);
		?>

		<div class="ghc-sg__layout">

			<nav class="ghc-sg__toc" aria-label="<?php esc_attr_e( 'Styleguide sections', 'great-homecare' ); ?>">
				<p class="ghc-sg__label"><?php esc_html_e( 'On this page', 'great-homecare' ); ?></p>
				<ul>
					<?php foreach ( $ghc_sections as $ghc_id => $ghc_title ) : ?>
						<li><a href="#sg-<?php echo esc_attr( $ghc_id ); ?>"><?php echo esc_html( $ghc_title ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div>

				<!-- Colour ------------------------------------------------ -->
				<section class="ghc-sg__group" id="sg-colour">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Colour', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Primitives. Components must never reference these directly — use the semantic tokens (--ghc-color-text, --ghc-color-accent) so a surface can re-map them.', 'great-homecare' ); ?>
					</p>

					<ul class="ghc-sg__swatches">
						<?php foreach ( $ghc_palette as $ghc_name => $ghc_meta ) : ?>
							<?php
							$ghc_hex      = $ghc_meta[0];
							$ghc_on_light = ghc_sg_contrast( $ghc_hex, '#FDFBF6' );
							$ghc_chip_ink = $ghc_on_light >= 3 ? '#FDFBF6' : '#2E2A25';
							?>
							<li class="ghc-sg__swatch">
								<div
									class="ghc-sg__swatch-chip"
									style="background-color: <?php echo esc_attr( $ghc_hex ); ?>; color: <?php echo esc_attr( $ghc_chip_ink ); ?>;"
								>
									<?php echo esc_html( number_format( $ghc_on_light, 2 ) . ':1' ); ?>
								</div>
								<div class="ghc-sg__swatch-meta">
									<span class="ghc-sg__swatch-name">--ghc-<?php echo esc_html( $ghc_name ); ?></span>
									<span class="ghc-sg__swatch-hex"><?php echo esc_html( strtoupper( $ghc_hex ) ); ?></span>
									<span class="ghc-sg__swatch-use"><?php echo esc_html( $ghc_meta[1] ); ?></span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>

				<!-- Contrast ---------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-contrast">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Contrast', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Computed live from the palette above. The last row is the one to remember: gold-500 on cream fails both text and non-text thresholds, so on light surfaces it is decoration only — a button background or a divider, never a colour that carries meaning.', 'great-homecare' ); ?>
					</p>

					<div style="overflow-x: auto;">
						<table class="ghc-sg__table">
							<thead>
								<tr>
									<th scope="col"><?php esc_html_e( 'Sample', 'great-homecare' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Pairing', 'great-homecare' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Ratio', 'great-homecare' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Needs', 'great-homecare' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Use', 'great-homecare' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $ghc_contrast_pairs as $ghc_pair ) : ?>
									<?php
									list( $ghc_fg, $ghc_bg, $ghc_needs, $ghc_use ) = $ghc_pair;
									$ghc_ratio = ghc_sg_contrast( $ghc_palette[ $ghc_fg ][0], $ghc_palette[ $ghc_bg ][0] );
									$ghc_pass  = $ghc_ratio >= $ghc_needs;
									?>
									<tr>
										<td>
											<span
												class="ghc-sg__pair"
												style="background-color: <?php echo esc_attr( $ghc_palette[ $ghc_bg ][0] ); ?>; color: <?php echo esc_attr( $ghc_palette[ $ghc_fg ][0] ); ?>;"
											><?php esc_html_e( 'Sample', 'great-homecare' ); ?></span>
										</td>
										<td><?php echo esc_html( $ghc_fg . ' on ' . $ghc_bg ); ?></td>
										<td class="ghc-sg__ratio"><?php echo esc_html( number_format( $ghc_ratio, 2 ) . ':1' ); ?></td>
										<td><?php echo esc_html( $ghc_needs . ':1' ); ?></td>
										<td>
											<span class="<?php echo esc_attr( $ghc_pass ? 'ghc-sg__verdict--pass' : 'ghc-sg__verdict--fail' ); ?>">
												<?php echo esc_html( $ghc_pass ? __( 'PASS', 'great-homecare' ) : __( 'DECORATIVE ONLY', 'great-homecare' ) ); ?>
											</span>
											<br>
											<span class="ghc-text-sm ghc-text-muted"><?php echo esc_html( $ghc_use ); ?></span>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</section>

				<!-- Typography -------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-typography">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Typography', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Fraunces for headings, Nunito Sans for body. Every size is fluid — resize the window to see them move. Body resolves to 16px on a phone and 18px on desktop. Weight never drops below 400 for body copy.', 'great-homecare' ); ?>
					</p>

					<?php foreach ( $ghc_type_scale as $ghc_token => $ghc_meta ) : ?>
						<div class="ghc-sg__type-row">
							<code class="ghc-sg__type-token"><?php echo esc_html( $ghc_token ); ?></code>
							<span style="font-size: var(<?php echo esc_attr( $ghc_token ); ?>); <?php echo $ghc_meta[0] ? 'font-family: var(--ghc-font-heading); color: var(--ghc-color-heading); font-weight: 600;' : ''; ?>">
								<?php echo esc_html( $ghc_meta[1] ); ?>
							</span>
						</div>
					<?php endforeach; ?>

					<div class="ghc-sg__demo" style="margin-block-start: var(--ghc-space-xl);">
						<span class="ghc-sg__label"><?php esc_html_e( 'Prose', 'great-homecare' ); ?></span>
						<div class="ghc-sg__stage">
							<div class="ghc-prose">
								<h2><?php esc_html_e( 'Support that fits around daily life', 'great-homecare' ); ?></h2>
								<p><?php esc_html_e( 'Our caregivers support daily routines with warmth, patience and deep respect. Care is arranged around the preferences that already work for your family, at a pace that suits the person receiving it.', 'great-homecare' ); ?></p>
								<h3><?php esc_html_e( 'What that includes', 'great-homecare' ); ?></h3>
								<ul>
									<li><?php esc_html_e( 'Assistance with washing, dressing and daily routines', 'great-homecare' ); ?></li>
									<li><?php esc_html_e( 'Companionship and shared activities', 'great-homecare' ); ?></li>
									<li><?php esc_html_e( 'Light housekeeping and meal preparation', 'great-homecare' ); ?></li>
								</ul>
								<blockquote><?php esc_html_e( 'Care given with warmth, patience and deep respect.', 'great-homecare' ); ?></blockquote>
							</div>
						</div>
					</div>
				</section>

				<!-- Space ------------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-space">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Space', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'One ramp for everything. Section rhythm is a separate token (--ghc-section-y) owned by .ghc-section — a component must never set page-level vertical padding of its own.', 'great-homecare' ); ?>
					</p>

					<?php foreach ( $ghc_space_scale as $ghc_step ) : ?>
						<div class="ghc-sg__space-row">
							<code class="ghc-sg__type-token">--ghc-space-<?php echo esc_html( $ghc_step ); ?></code>
							<span class="ghc-sg__space-bar" style="inline-size: var(--ghc-space-<?php echo esc_attr( $ghc_step ); ?>);"></span>
						</div>
					<?php endforeach; ?>
				</section>

				<!-- Surfaces ---------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-surfaces">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Surfaces', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'The same components on all three surfaces. Nothing below has an inverse variant — the surface class re-maps the semantic tokens and every component follows. If a new component looks wrong on navy, fix its token usage rather than adding a modifier.', 'great-homecare' ); ?>
					</p>

					<?php
					foreach ( array( 'page', 'soft', 'inverse' ) as $ghc_surface ) :
						?>
						<div class="ghc-sg__demo">
							<span class="ghc-sg__label">.ghc-surface-<?php echo esc_html( $ghc_surface ); ?></span>
							<div class="ghc-sg__stage ghc-surface-<?php echo esc_attr( $ghc_surface ); ?>">
								<div class="ghc-stack ghc-stack--sm">
									<p class="ghc-eyebrow"><?php esc_html_e( 'Eyebrow', 'great-homecare' ); ?></p>
									<h3 style="margin: 0;"><?php esc_html_e( 'A heading on this surface', 'great-homecare' ); ?></h3>
									<p style="margin: 0;"><?php esc_html_e( 'Body copy, with a', 'great-homecare' ); ?> <a href="#sg-surfaces"><?php esc_html_e( 'link inside it', 'great-homecare' ); ?></a>.</p>
									<div class="ghc-cluster ghc-button-group">
										<?php
										ghc_component( 'button', array( 'label' => __( 'Primary', 'great-homecare' ), 'url' => '#sg-surfaces' ) );
										ghc_component( 'button', array( 'label' => __( 'Secondary', 'great-homecare' ), 'url' => '#sg-surfaces', 'variant' => 'secondary' ) );
										ghc_component( 'button', array( 'label' => __( 'Text link', 'great-homecare' ), 'url' => '#sg-surfaces', 'variant' => 'text', 'icon' => 'arrow-right' ) );
										?>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</section>

				<!-- Buttons ----------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-buttons">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Buttons', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'All variants clear the 44px minimum tap target. Tab to them to check the focus ring.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage">
						<div class="ghc-cluster ghc-cluster--md ghc-button-group">
							<?php
							ghc_component( 'button', array( 'label' => __( 'Request a Consultation', 'great-homecare' ), 'url' => '#sg-buttons' ) );
							ghc_component( 'button', array( 'label' => __( 'Large', 'great-homecare' ), 'url' => '#sg-buttons', 'size' => 'lg' ) );
							ghc_component( 'button', array( 'label' => __( 'Secondary', 'great-homecare' ), 'url' => '#sg-buttons', 'variant' => 'secondary' ) );
							ghc_component( 'button', array( 'label' => __( 'With icon', 'great-homecare' ), 'url' => '#sg-buttons', 'icon' => 'arrow-right' ) );
							ghc_component( 'button', array( 'label' => __( 'Text', 'great-homecare' ), 'url' => '#sg-buttons', 'variant' => 'text', 'icon' => 'arrow-right' ) );
							?>
						</div>
					</div>

					<code class="ghc-sg__code">ghc_component( 'button', array(
	'label'   =&gt; ghc_brand( 'cta.primary_label' ),
	'url'     =&gt; home_url( '/contact/' ),
	'variant' =&gt; 'primary',
	'size'    =&gt; 'lg',
) );</code>
				</section>

				<!-- Cards ------------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-cards">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Cards', 'great-homecare' ); ?></h2>

					<div class="ghc-sg__stage">
						<div class="ghc-grid" style="--ghc-grid-min: 15rem;">
							<?php
							$ghc_demo_services = array_slice( ghc_brand( 'services' ), 0, 3, true );

							foreach ( $ghc_demo_services as $ghc_slug => $ghc_service ) {
								ghc_component(
									'card-service',
									array(
										'title' => $ghc_service['title'],
										'text'  => $ghc_service['summary'],
										'icon'  => $ghc_service['icon'],
										'url'   => '#sg-cards',
									)
								);
							}
							?>
						</div>
					</div>

					<code class="ghc-sg__code">ghc_component( 'card-service', array(
	'title' =&gt; 'Personal care',
	'text'  =&gt; 'Respectful assistance with daily routines.',
	'icon'  =&gt; 'heart-hands',
	'url'   =&gt; home_url( '/services/#personal-care' ),
) );</code>
				</section>

				<!-- Trust strip ------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-trust">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Trust strip', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Only claims the client has confirmed in writing belong here. Do not add a fifth point without written confirmation.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage ghc-surface-soft">
						<?php
						ghc_component(
							'trust-strip',
							array(
								'items' => array(
									array( 'label' => __( 'Insured and bonded', 'great-homecare' ), 'icon' => 'shield-check' ),
									array( 'label' => __( 'Screened caregivers', 'great-homecare' ), 'icon' => 'user-check' ),
									array( 'label' => __( '24/7 care availability', 'great-homecare' ), 'icon' => 'clock-around' ),
									array( 'label' => __( 'Serving Toronto and the GTA', 'great-homecare' ), 'icon' => 'map-pin' ),
								),
							)
						);
						?>
					</div>
				</section>

				<!-- Steps ------------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-steps">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Steps', 'great-homecare' ); ?></h2>

					<div class="ghc-sg__stage">
						<?php
						ghc_component(
							'steps',
							array(
								'items' => array(
									array( 'title' => __( 'Request a consultation', 'great-homecare' ), 'text' => __( 'No cost and no obligation.', 'great-homecare' ) ),
									array( 'title' => __( 'Discuss needs', 'great-homecare' ), 'text' => __( 'We listen to routines and preferences.', 'great-homecare' ) ),
									array( 'title' => __( 'Match with a caregiver', 'great-homecare' ), 'text' => __( 'Suited to the person and the schedule.', 'great-homecare' ) ),
								),
							)
						);
						?>
					</div>
				</section>

				<!-- Quotes ------------------------------------------------ -->
				<section class="ghc-sg__group" id="sg-quotes">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Quotes', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Attribution must be a real, consented name. Never pass an invented name, an initial or “A happy client” — if there is no consented attribution, there is no testimonial to publish.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage ghc-surface-inverse">
						<?php
						ghc_component(
							'quote',
							array(
								'text'    => ghc_brand( 'differentiator' ),
								'variant' => 'feature',
							)
						);
						?>
					</div>

					<div class="ghc-sg__stage">
						<?php
						ghc_component(
							'quote',
							array(
								'text'    => __( 'Care given with warmth, patience and deep respect.', 'great-homecare' ),
								'variant' => 'rule',
							)
						);
						?>
					</div>
				</section>

				<!-- Accordion --------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-accordion">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Accordion', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Native <details>/<summary> — keyboard support and state announcement come from the browser. No JavaScript involved.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage">
						<?php
						ghc_component(
							'accordion',
							array(
								'items' => array(
									array(
										'question' => __( 'What areas do you serve?', 'great-homecare' ),
										'answer'   => esc_html( implode( ', ', ghc_brand( 'service_area.areas' ) ) ) . '.',
									),
									array(
										'question' => __( 'Is care available at night and on weekends?', 'great-homecare' ),
										'answer'   => esc_html( ghc_brand( 'care_availability' ) ) . ' ' . esc_html__( 'Our office keeps regular hours, but care itself is not limited to them.', 'great-homecare' ),
									),
									array(
										'question' => __( 'Are caregivers insured and screened?', 'great-homecare' ),
										'answer'   => esc_html( implode( '. ', ghc_brand( 'trust_points' ) ) ) . '.',
									),
								),
							)
						);
						?>
					</div>
				</section>

				<!-- Forms ------------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-forms">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Forms', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Styling only — forms are not wired up until phase two. Labels are always visible, required state comes from the attribute rather than the asterisk alone, and errors are announced through aria-describedby with an icon as well as colour.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage">
						<div class="ghc-form">
							<div class="ghc-form__row">
								<?php
								ghc_component( 'field', array( 'name' => 'sg_name', 'label' => __( 'Your name', 'great-homecare' ), 'required' => true, 'autocomplete' => 'name' ) );
								ghc_component( 'field', array( 'name' => 'sg_phone', 'label' => __( 'Phone', 'great-homecare' ), 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
								?>
							</div>
							<?php
							ghc_component( 'field', array( 'name' => 'sg_email', 'label' => __( 'Email', 'great-homecare' ), 'type' => 'email', 'error' => __( 'Enter an email address so we can reply.', 'great-homecare' ), 'autocomplete' => 'email' ) );
							ghc_component(
								'field',
								array(
									'name'        => 'sg_service',
									'label'       => __( 'Service needed', 'great-homecare' ),
									'type'        => 'select',
									'placeholder' => __( 'Select a service', 'great-homecare' ),
									'options'     => wp_list_pluck( ghc_brand( 'services' ), 'title' ),
								)
							);
							ghc_component( 'field', array( 'name' => 'sg_message', 'label' => __( 'How can we help?', 'great-homecare' ), 'type' => 'textarea', 'help' => __( 'Tell us a little about the person needing care.', 'great-homecare' ) ) );
							ghc_component( 'field', array( 'name' => 'sg_cv', 'label' => __( 'Upload your CV', 'great-homecare' ), 'type' => 'file', 'accept' => '.pdf,.doc,.docx', 'help' => __( 'PDF or Word, up to 5 MB.', 'great-homecare' ) ) );
							?>
							<div class="ghc-form__actions">
								<?php ghc_component( 'button', array( 'label' => __( 'Send', 'great-homecare' ), 'type' => 'button' ) ); ?>
							</div>
						</div>
					</div>
				</section>

				<!-- Notices ----------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-notices">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Notices', 'great-homecare' ); ?></h2>

					<div class="ghc-sg__stage">
						<div class="ghc-stack ghc-stack--sm">
							<?php
							ghc_component( 'notice', array( 'type' => 'success', 'title' => __( 'Thank you — your message has been sent', 'great-homecare' ), 'text' => __( 'We will be in touch during office hours. For urgent needs, please call us.', 'great-homecare' ) ) );
							ghc_component( 'notice', array( 'type' => 'error', 'title' => __( 'Your message could not be sent', 'great-homecare' ), 'text' => __( 'Please check the highlighted fields and try again.', 'great-homecare' ) ) );
							ghc_component( 'notice', array( 'type' => 'info', 'text' => __( 'Care is available 24/7, with on-call support for urgent needs.', 'great-homecare' ) ) );
							?>
						</div>
					</div>
				</section>

				<!-- Media ------------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-media">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Media', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'No photography has been supplied yet, so every figure below is rendering its brand treatment. Pass an image_id and a real photo replaces it at exactly the same size — no layout shift, no code change.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage">
						<div class="ghc-grid" style="--ghc-grid-min: 13rem;">
							<?php foreach ( array( '16x9', '4x3', '1x1', 'portrait' ) as $ghc_ratio ) : ?>
								<div>
									<span class="ghc-sg__label"><?php echo esc_html( $ghc_ratio ); ?></span>
									<?php ghc_component( 'media-figure', array( 'ratio' => $ghc_ratio, 'alt' => '' ) ); ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</section>

				<!-- Contact details --------------------------------------- -->
				<section class="ghc-sg__group" id="sg-contact">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Contact details', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Every value below comes from ghc_brand(), so the phone number and address are identical everywhere by construction. Office hours and care availability are rendered as one component precisely so they stay together and stay distinct.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage">
						<div class="ghc-stack ghc-stack--lg">
							<div class="ghc-cluster ghc-cluster--lg">
								<?php
								ghc_component( 'phone-link', array( 'label' => __( 'Call us', 'great-homecare' ) ) );
								ghc_component( 'phone-link', array( 'size' => 'lg', 'icon' => false ) );
								?>
							</div>
							<?php ghc_component( 'hours' ); ?>
							<?php ghc_component( 'area-list' ); ?>
						</div>
					</div>
				</section>

				<!-- Empty state ------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-empty">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Empty state', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Never “coming soon”. State what is true now and offer a useful next step.', 'great-homecare' ); ?>
					</p>

					<div class="ghc-sg__stage">
						<?php
						ghc_component(
							'empty-state',
							array(
								'icon'    => 'clipboard',
								'title'   => __( 'No resources published yet', 'great-homecare' ),
								'text'    => __( 'Our team is happy to answer your questions directly in the meantime.', 'great-homecare' ),
								'buttons' => array( array( 'label' => ghc_brand( 'cta.primary_label' ), 'url' => '#sg-empty' ) ),
							)
						);
						?>
					</div>
				</section>

				<!-- Icons ------------------------------------------------- -->
				<section class="ghc-sg__group" id="sg-icons">
					<h2 class="ghc-sg__group-title"><?php esc_html_e( 'Icons', 'great-homecare' ); ?></h2>

					<p class="ghc-sg__note">
						<?php esc_html_e( 'Inherit colour via currentColor. Decorative by default — pass a label only when the icon is the sole carrier of meaning, otherwise a screen reader announces the adjacent text twice.', 'great-homecare' ); ?>
					</p>

					<ul class="ghc-sg__icons">
						<?php foreach ( $ghc_icons as $ghc_icon_name ) : ?>
							<li class="ghc-sg__icon-cell">
								<?php ghc_icon( $ghc_icon_name ); ?>
								<span class="ghc-sg__icon-name"><?php echo esc_html( $ghc_icon_name ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>

			</div>
		</div>

	</div>
</section>

<?php
get_footer();
