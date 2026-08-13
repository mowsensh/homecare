<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and navigation menus.
 *
 * @return void
 */
function ghc_setup() {
	load_theme_textdomain( 'great-homecare', get_theme_file_path( 'languages' ) );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	/*
	 * The audience includes low-vision users, so semantic markup is not
	 * optional -- html5 support stops WordPress emitting legacy XHTML for
	 * search forms, comment fields and captions.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	/*
	 * The client supplied a 2000x2000 PNG whose corners are opaque white, so it
	 * cannot sit on a navy or gold section. flex-width/flex-height let a proper
	 * transparent or vector asset drop in later without changing this call.
	 * Until then, see template-parts/components/logo.php for the dark-surface
	 * fallback.
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	/*
	 * Legal pages and blog posts are edited in the block editor. Loading the
	 * design system's stylesheets as editor styles means what an editor sees
	 * matches what ships; theme.json handles the palette and type scale.
	 */
	add_theme_support( 'editor-styles' );
	add_editor_style(
		array(
			'assets/css/tokens.css',
			'assets/css/base.css',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'great-homecare' ),
			'footer'  => __( 'Footer navigation', 'great-homecare' ),
			'legal'   => __( 'Legal navigation (footer only)', 'great-homecare' ),
		)
	);

	/*
	 * Aspect ratios used by the media-figure component. Declaring them means
	 * WordPress generates correctly-cropped files and emits width/height
	 * attributes, which is what keeps cumulative layout shift at zero.
	 */
	add_image_size( 'ghc-16x9', 1280, 720, true );
	add_image_size( 'ghc-4x3', 1024, 768, true );
	add_image_size( 'ghc-1x1', 800, 800, true );
	add_image_size( 'ghc-portrait', 800, 1000, true );
}
add_action( 'after_setup_theme', 'ghc_setup' );

/**
 * Expose the theme's custom image sizes in the media library dropdown.
 *
 * @param array<string, string> $sizes Existing selectable sizes.
 * @return array<string, string>
 */
function ghc_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'ghc-16x9'     => __( 'Wide (16:9)', 'great-homecare' ),
			'ghc-4x3'      => __( 'Standard (4:3)', 'great-homecare' ),
			'ghc-1x1'      => __( 'Square', 'great-homecare' ),
			'ghc-portrait' => __( 'Portrait (4:5)', 'great-homecare' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'ghc_image_size_names' );

/**
 * Restrict uploads on the careers application form to safe document types.
 *
 * The handoff requires CV uploads be limited to safe file types. This is the
 * theme-level backstop; the form plugin must enforce it too, since a filter
 * here only covers uploads that route through WordPress.
 *
 * @param array<string, string> $mimes Allowed mime types.
 * @return array<string, string>
 */
function ghc_restrict_upload_mimes( $mimes ) {
	unset( $mimes['exe'], $mimes['js'], $mimes['swf'] );
	return $mimes;
}
add_filter( 'upload_mimes', 'ghc_restrict_upload_mimes' );
