<?php
/**
 * SaykoAI functions and definitions
 *
 * @package SaykoAI
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! defined( 'SAYKOAI_VERSION' ) ) {
    define( 'SAYKOAI_VERSION', '1.0.1' );
}

// Theme Constants
define( 'SAYKOAI_PATH', get_parent_theme_file_path( '' ) );
define( 'SAYKOAI_URL',  get_parent_theme_file_uri( '' ) );

// -----------------------------------------------------------------------------
// Core Setup
// -----------------------------------------------------------------------------
require_once SAYKOAI_PATH . '/inc/setup.php';
require_once SAYKOAI_PATH . '/inc/assets.php';

// -----------------------------------------------------------------------------
// Theme Features
// -----------------------------------------------------------------------------
require_once SAYKOAI_PATH . '/inc/template-tags.php';
require_once SAYKOAI_PATH . '/inc/template-functions.php';
require_once SAYKOAI_PATH . '/inc/customizer/customizer.php';
require_once SAYKOAI_PATH . '/inc/customizer/live-preview/live-css-output.php';
require_once SAYKOAI_PATH . '/inc/customizer/live-preview/editor-styles.php';
require_once SAYKOAI_PATH . '/inc/theme-json-palette.php';

// Font Manager
require_once SAYKOAI_PATH . '/inc/classes/class-saykoai-font-manager.php';
require_once SAYKOAI_PATH . '/inc/font-loading-config.php';

// Jetpack Compatibility
if ( defined( 'JETPACK__VERSION' ) ) {
    require_once SAYKOAI_PATH . '/inc/jetpack.php';
}

require_once SAYKOAI_PATH . '/inc/block-support.php';
require_once SAYKOAI_PATH . '/inc/companion-notice.php';

if ( is_admin() ) {
	if ( ! function_exists( 'saykoai_is_engine_active' ) || ! saykoai_is_engine_active() ) {
		require_once SAYKOAI_PATH . '/inc/class-saykoai-plugin-installer.php';
	}

	require_once SAYKOAI_PATH . '/inc/class-saykoai-theme-admin-page.php';
}