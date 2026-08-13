<?php
/**
 * Great Homecare theme bootstrap.
 *
 * Deliberately thin: it defines the version constant and loads inc/*.php.
 * Put new behaviour in the matching inc/ file, never here.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme version.
 *
 * Used for cache-busting anything that is not a file on disk. Real assets are
 * versioned by filemtime() in inc/enqueue.php, so this rarely matters -- bump
 * it when the theme is packaged for release.
 */
define( 'GHC_THEME_VERSION', '1.0.0' );

require_once get_theme_file_path( 'inc/brand.php' );
require_once get_theme_file_path( 'inc/setup.php' );
require_once get_theme_file_path( 'inc/enqueue.php' );
require_once get_theme_file_path( 'inc/template-tags.php' );
