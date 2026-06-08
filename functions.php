<?php
/**
 * SaykoAI functions and definitions
 *
 * @package SaykoAI
 */

if ( ! defined( 'SAYKOAI_VERSION' ) ) {
	define( 'SAYKOAI_VERSION', '1.0.0' );
}

// WordPress 4.7+ file path/URI helpers; fallback for older versions.
if ( ! function_exists( 'get_parent_theme_file_path' ) ) {
	/** Fallback for WordPress prior to 4.7. */
	function get_parent_theme_file_path( $file = '' ) {
		return get_template_directory() . $file;
	}
}
if ( ! function_exists( 'get_parent_theme_file_uri' ) ) {
	/** Fallback for WordPress prior to 4.7. */
	function get_parent_theme_file_uri( $file = '' ) {
		return get_template_directory_uri() . $file;
	}
}
if ( ! function_exists( 'get_theme_file_path' ) ) {
	/** Fallback for WordPress prior to 4.7. */
	function get_theme_file_path( $file = '' ) {
		$path = get_stylesheet_directory() . $file;
		if ( file_exists( $path ) ) {
			return $path;
		}
		return get_template_directory() . $file;
	}
}
if ( ! function_exists( 'get_theme_file_uri' ) ) {
	/** Fallback for WordPress prior to 4.7. */
	function get_theme_file_uri( $file = '' ) {
		$path = get_stylesheet_directory() . $file;
		if ( file_exists( $path ) ) {
			return get_stylesheet_directory_uri() . $file;
		}
		return get_template_directory_uri() . $file;
	}
}

define( 'SAYKOAI_PATH', get_parent_theme_file_path( '' ) );
define( 'SAYKOAI_URL', get_parent_theme_file_uri( '' ) );

// Remove Widgets panel from Customizer (theme does not use widgets)
add_filter( 'customize_loaded_components', function( $components ) {
	$i = array_search( 'widgets', $components, true );
	if ( false !== $i ) {
		unset( $components[ $i ] );
	}
	return $components;
} );

// Enable excerpt support for pages
add_action('init', function() {
    add_post_type_support('page', 'excerpt');
});
// -----------------------------------------------------------------------------
// Core
// -----------------------------------------------------------------------------
require SAYKOAI_PATH . '/inc/setup.php';
require SAYKOAI_PATH . '/inc/assets.php';

// -----------------------------------------------------------------------------
// Includes
// -----------------------------------------------------------------------------
require SAYKOAI_PATH . '/inc/template-tags.php';
require SAYKOAI_PATH . '/inc/template-functions.php';
require SAYKOAI_PATH . '/inc/customizer/customizer.php';
require SAYKOAI_PATH . '/inc/customizer/live-preview/live-css-output.php';
require SAYKOAI_PATH . '/inc/customizer/live-preview/editor-styles.php';
require SAYKOAI_PATH . '/inc/theme-json-palette.php';

require SAYKOAI_PATH . '/inc/classes/class-saykoai-font-manager.php';
require SAYKOAI_PATH . '/inc/font-loading-config.php';

if ( defined( 'JETPACK__VERSION' ) ) {
	require SAYKOAI_PATH . '/inc/jetpack.php';
}

// -----------------------------------------------------------------------------
// Security / Headers
// -----------------------------------------------------------------------------
require SAYKOAI_PATH . '/inc/security/customizer-headers.php';
require SAYKOAI_PATH . '/inc/security/cors-ajax.php';
require SAYKOAI_PATH . '/inc/block-support.php';

// SaykoAI Engine installer notice (theme handles this when the plugin is not active).
add_action(
	'admin_init',
	static function () {
		if ( saykoai_is_engine_active() ) {
			return;
		}

		require_once SAYKOAI_PATH . '/inc/class-saykoai-plugin-installer.php';
	},
	0
);

add_action(
	'deactivated_plugin',
	static function ( $plugin ) {
		if ( 'saykoai-engine/saykoai-engine.php' === $plugin ) {
			delete_option( 'saykoai_engine_notice_dismissed' );
		}
	},
	10,
	1
);