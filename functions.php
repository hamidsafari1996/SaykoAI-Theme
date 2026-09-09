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
    define( 'SAYKOAI_VERSION', '1.0.0' );
}

// WordPress 4.7+ file path/URI helpers with fallback
if ( ! function_exists( 'get_parent_theme_file_path' ) ) {
    function get_parent_theme_file_path( $file = '' ) {
        return get_template_directory() . $file;
    }
}

if ( ! function_exists( 'get_parent_theme_file_uri' ) ) {
    function get_parent_theme_file_uri( $file = '' ) {
        return get_template_directory_uri() . $file;
    }
}

if ( ! function_exists( 'get_theme_file_path' ) ) {
    function get_theme_file_path( $file = '' ) {
        $path = get_stylesheet_directory() . $file;
        if ( file_exists( $path ) ) {
            return $path;
        }
        return get_template_directory() . $file;
    }
}

if ( ! function_exists( 'get_theme_file_uri' ) ) {
    function get_theme_file_uri( $file = '' ) {
        $path = get_stylesheet_directory() . $file;
        if ( file_exists( $path ) ) {
            return get_stylesheet_directory_uri() . $file;
        }
        return get_template_directory_uri() . $file;
    }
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

// Security & Optimizations
require_once SAYKOAI_PATH . '/inc/security/customizer-headers.php';
require_once SAYKOAI_PATH . '/inc/security/cors-ajax.php';
require_once SAYKOAI_PATH . '/inc/block-support.php';

// SaykoAI Companion Installer Notice
// Load immediately: themes are included after plugins_loaded, so hooking that
// action from functions.php never runs and the notice would not appear.
if ( ! function_exists( 'saykoai_is_engine_active' ) || ! saykoai_is_engine_active() ) {
	require_once SAYKOAI_PATH . '/inc/class-saykoai-plugin-installer.php';
}

require_once SAYKOAI_PATH . '/inc/class-saykoai-theme-admin-page.php';

add_action(
	'deactivated_plugin',
	static function ( $plugin ) {
		if (
			'saykoai-companion/saykoai-companion.php' === $plugin
			|| 'saykoai-engine/saykoai-engine.php' === $plugin
		) {
			delete_option( 'saykoai_engine_notice_dismissed' );
		}
	},
	10,
	1
);