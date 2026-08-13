<?php
/**
 * Template tags -- the API page templates are built from.
 *
 * If you are building a page, these four functions plus ghc_brand() are
 * essentially the whole surface area you need. See the component reference in
 * .claude/skills/ghc-design-system/references/components.md for every
 * component's argument contract.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render a design-system component.
 *
 * Components live in template-parts/components/ and receive their data through
 * $args -- they never query anything themselves. That is what keeps them
 * reusable and what will let ACF supply the same data in phase two without
 * touching component markup.
 *
 *     ghc_component( 'button', array(
 *         'label'   => 'Request a Consultation',
 *         'url'     => '/contact',
 *         'variant' => 'primary',
 *     ) );
 *
 * @param string               $name Component slug, e.g. 'button'.
 * @param array<string, mixed> $args Arguments passed to the component.
 * @return void
 */
function ghc_component( $name, $args = array() ) {
	ghc_render_part( 'components', $name, $args );
}

/**
 * Render a page section.
 *
 * Sections live in template-parts/sections/ and compose components into a full
 * band of a page. Building a new page means composing sections, not writing
 * markup -- see front-page.php for the worked example.
 *
 * @param string               $name Section slug, e.g. 'trust-strip'.
 * @param array<string, mixed> $args Arguments passed to the section.
 * @return void
 */
function ghc_section( $name, $args = array() ) {
	ghc_render_part( 'sections', $name, $args );
}

/**
 * Shared loader for components and sections.
 *
 * The slug is validated rather than trusted. These calls come from template
 * code, not user input, but a typo should fail loudly in development instead of
 * resolving to an unexpected path.
 *
 * @param string               $group 'components' or 'sections'.
 * @param string               $name  Part slug.
 * @param array<string, mixed> $args  Arguments passed to the part.
 * @return void
 */
function ghc_render_part( $group, $name, $args = array() ) {
	if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $name ) ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( sprintf( 'ghc_render_part(): invalid %s slug "%s"', $group, $name ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Developer-facing warning, debug builds only.
		}
		return;
	}

	$slug = "template-parts/{$group}/{$name}";

	if ( ! locate_template( $slug . '.php' ) ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( sprintf( 'ghc_render_part(): missing template-parts/%s/%s.php', $group, $name ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Developer-facing warning, debug builds only.
		}
		return;
	}

	get_template_part( $slug, null, $args );
}

/**
 * Render an icon from the sprite.
 *
 * Icons inherit colour via currentColor, so they never carry a hardcoded fill.
 * Decorative by default: an icon that sits beside its own label must stay
 * hidden from screen readers, otherwise the label is announced twice. Pass a
 * $label only when the icon is the sole carrier of meaning.
 *
 * @param string               $name Icon slug, matching a symbol id in assets/img/icons.svg.
 * @param array<string, mixed> $args Optional. 'label' for a meaningful icon, 'class' for extra classes.
 * @return void
 */
function ghc_icon( $name, $args = array() ) {
	if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $name ) ) {
		return;
	}

	$label   = isset( $args['label'] ) ? (string) $args['label'] : '';
	$classes = 'ghc-icon' . ( empty( $args['class'] ) ? '' : ' ' . $args['class'] );

	printf(
		'<svg class="%1$s" %2$s focusable="false"><use href="#ghc-icon-%3$s"></use></svg>',
		esc_attr( $classes ),
		$label
			? 'role="img" aria-label="' . esc_attr( $label ) . '"'
			: 'aria-hidden="true"',
		esc_attr( $name )
	);
}

/**
 * Inline the SVG icon sprite once per page.
 *
 * Inlined rather than referenced as an external file: a cross-file <use> adds a
 * render-blocking request for a few kilobytes, and has a long history of
 * browser quirks. Injected at wp_body_open so every <use> later in the document
 * resolves.
 *
 * @return void
 */
function ghc_print_icon_sprite() {
	$sprite = get_theme_file_path( 'assets/img/icons.svg' );

	if ( ! file_exists( $sprite ) ) {
		return;
	}

	echo '<div class="ghc-sprite" hidden aria-hidden="true">';
	// phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Trusted first-party SVG file shipped with the theme; escaping would destroy the markup.
	echo file_get_contents( $sprite ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file, not a remote request.
	echo '</div>';
}
add_action( 'wp_body_open', 'ghc_print_icon_sprite' );

/**
 * Estimated read time for a post, in whole minutes.
 *
 * The handoff asks for a read-time display on the Resources archive. 200 words
 * per minute is the common convention; minimum of one minute so a short post
 * never reads "0 min read".
 *
 * @param int|WP_Post|null $post Optional. Post to measure. Defaults to current post.
 * @return int Minutes.
 */
function ghc_read_time( $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return 1;
	}

	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );

	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Whether the current request is the styleguide page.
 *
 * Used to keep the styleguide out of search results and out of navigation.
 *
 * @return bool
 */
function ghc_is_styleguide() {
	return is_page_template( 'page-templates/styleguide.php' );
}

/**
 * Keep the styleguide out of search engines.
 *
 * It is an internal reference page full of component demos, not content. This
 * is permanent and separate from the site-wide "discourage search engines"
 * setting, which is only on while the site is in staging.
 *
 * @param array<string, mixed> $robots Robots directives.
 * @return array<string, mixed>
 */
function ghc_noindex_styleguide( $robots ) {
	if ( ghc_is_styleguide() ) {
		return wp_robots_no_robots( $robots );
	}

	return $robots;
}
add_filter( 'wp_robots', 'ghc_noindex_styleguide' );
