<?php
/**
 * Asset registration.
 *
 * The design system is authored as many small stylesheets -- one per component --
 * so a change to the button never means opening a two-thousand-line file. That
 * is good for authoring and bad for the wire, so this file serves a concatenated
 * build when one exists and is current, and falls back to the individual sources
 * when it does not.
 *
 * The fallback direction matters: a forgotten build costs bandwidth, never
 * correctness. A stale build is never served.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ordered list of source stylesheets.
 *
 * tokens must load first (everything references its custom properties) and
 * utilities last (they are allowed to win). Components in between are
 * alphabetical and must be independent of each other's source order -- if two
 * component stylesheets fight over specificity, the fix is to scope them
 * properly, not to reorder this list.
 *
 * @return string[] Theme-relative paths.
 */
function ghc_style_manifest() {
	static $manifest = null;

	if ( null !== $manifest ) {
		return $manifest;
	}

	$components = glob( get_theme_file_path( 'assets/css/components/*.css' ) );
	$components = $components ? $components : array();
	sort( $components, SORT_STRING );

	$components = array_map(
		static function ( $path ) {
			return 'assets/css/components/' . basename( $path );
		},
		$components
	);

	$manifest = array_merge(
		array(
			'assets/css/tokens.css',
			'assets/css/base.css',
			'assets/css/layout.css',
		),
		$components,
		array( 'assets/css/utilities.css' )
	);

	return $manifest;
}

/**
 * Resolve one asset to its URI and a filemtime-based version.
 *
 * Versioning by mtime rather than a hand-maintained string means a changed file
 * is always a changed URL, and an unchanged file always hits cache. There is no
 * version constant to forget to bump.
 *
 * @param string $relative Theme-relative path.
 * @return array{uri: string, version: string}|null Null when the file is missing.
 */
function ghc_asset( $relative ) {
	$path = get_theme_file_path( $relative );

	if ( ! file_exists( $path ) ) {
		return null;
	}

	return array(
		'uri'     => get_theme_file_uri( $relative ),
		'version' => (string) filemtime( $path ),
	);
}

/**
 * Whether a current concatenated build exists.
 *
 * "Current" means the build is at least as new as every source it was built
 * from. An older build means someone edited a component and did not rebuild, so
 * the sources win.
 *
 * @return bool
 */
function ghc_has_fresh_build() {
	$build = get_theme_file_path( 'assets/css/main.min.css' );

	if ( ! file_exists( $build ) ) {
		return false;
	}

	$built = filemtime( $build );

	foreach ( ghc_style_manifest() as $relative ) {
		$source = get_theme_file_path( $relative );

		if ( file_exists( $source ) && filemtime( $source ) > $built ) {
			return false;
		}
	}

	return true;
}

/**
 * Enqueue front-end styles and scripts.
 *
 * @return void
 */
function ghc_enqueue_assets() {
	if ( ghc_has_fresh_build() ) {
		$build = ghc_asset( 'assets/css/main.min.css' );
		wp_enqueue_style( 'ghc-main', $build['uri'], array(), $build['version'] );
	} else {
		$previous = array();

		foreach ( ghc_style_manifest() as $relative ) {
			$asset = ghc_asset( $relative );

			if ( ! $asset ) {
				continue;
			}

			/*
			 * Handles are derived from the filename and each depends on the one
			 * before it, so cascade order survives regardless of how WordPress
			 * chooses to print them.
			 */
			$handle = 'ghc-' . sanitize_title( basename( $relative, '.css' ) );

			wp_enqueue_style( $handle, $asset['uri'], $previous, $asset['version'] );

			$previous = array( $handle );
		}
	}

	/*
	 * Styleguide chrome. Loaded only for that template -- it is documentation
	 * furniture, not part of the design system, and has no business on a
	 * visitor-facing page.
	 */
	if ( ghc_is_styleguide() ) {
		$styleguide = ghc_asset( 'assets/css/styleguide.css' );

		if ( $styleguide ) {
			wp_enqueue_style( 'ghc-styleguide', $styleguide['uri'], array(), $styleguide['version'] );
		}
	}

	$navigation = ghc_asset( 'assets/js/navigation.js' );

	if ( $navigation ) {
		wp_enqueue_script(
			'ghc-navigation',
			$navigation['uri'],
			array(),
			$navigation['version'],
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ghc_enqueue_assets' );

/**
 * Preload the latin font subsets.
 *
 * Text is the largest contentful paint on nearly every page of this site, and
 * the brief sets a 2.5s mobile LCP target. Without a preload the browser cannot
 * discover these files until the stylesheet has parsed, which costs a full
 * round trip. Only the latin subsets are preloaded -- latin-ext is loaded on
 * demand by unicode-range and would be wasted bytes for most visitors.
 *
 * @return void
 */
function ghc_preload_fonts() {
	$fonts = array(
		'assets/fonts/nunito-sans-latin.woff2',
		'assets/fonts/fraunces-latin.woff2',
	);

	foreach ( $fonts as $relative ) {
		if ( ! file_exists( get_theme_file_path( $relative ) ) ) {
			continue;
		}

		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $relative ) )
		);
	}
}
add_action( 'wp_head', 'ghc_preload_fonts', 2 );

/**
 * Load the design tokens inside the block editor iframe.
 *
 * add_editor_style() in inc/setup.php covers the classic path; the block editor
 * additionally needs the @font-face rules present inside its iframe so headings
 * render in Fraunces while editing, not just on the front end.
 *
 * The is_admin() guard is load-bearing: enqueue_block_assets fires on the front
 * end as well as in the editor, so without it every visitor downloads tokens.css
 * a second time on top of the concatenated build that already contains it.
 *
 * @return void
 */
function ghc_enqueue_editor_assets() {
	if ( ! is_admin() ) {
		return;
	}

	$tokens = ghc_asset( 'assets/css/tokens.css' );

	if ( $tokens ) {
		wp_enqueue_style( 'ghc-editor-tokens', $tokens['uri'], array(), $tokens['version'] );
	}
}
add_action( 'enqueue_block_assets', 'ghc_enqueue_editor_assets' );
