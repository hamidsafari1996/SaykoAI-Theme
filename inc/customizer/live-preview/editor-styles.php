<?php
/**
 * Editor styles and dynamic variables injection for Gutenberg iframe
 *
 * @package SaykoAI
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ============================================================
// CRITICAL: Load the dynamic styles generator before using it
// ============================================================
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/dynamic-styles.php' );

/**
 * Add dynamic CSS variables directly into the editor iframe
 */
function saykoai_inject_editor_variables( $settings, $editor_context ) {
    // Now the function is guaranteed to exist
    if ( ! function_exists( 'saykoai_generate_css_variables' ) ) {
        return $settings;
    }

    $dynamic_css = saykoai_generate_css_variables(); // This returns :root { ... } with all variables
    if ( function_exists( 'saykoai_finalize_dynamic_css' ) ) {
        $dynamic_css = saykoai_finalize_dynamic_css( $dynamic_css );
    } else {
        $dynamic_css = wp_strip_all_tags( $dynamic_css );
    }

    if ( empty( $dynamic_css ) ) {
        return $settings;
    }

    // Ensure the 'styles' array exists
    if ( ! isset( $settings['styles'] ) ) {
        $settings['styles'] = array();
    }

    // Append the dynamic CSS as a new style block inside the iframe
    $settings['styles'][] = array(
        'css' => $dynamic_css,
    );

    return $settings;
}
add_filter( 'block_editor_settings_all', 'saykoai_inject_editor_variables', 10, 2 );

/**
 * Also load a separate editor CSS file if needed (for base styles)
 */
function saykoai_editor_base_styles() {
    // Enable editor styles support (if not already done)
    add_theme_support( 'editor-styles' );

    // Load your compiled editor CSS file (contains :root defaults and element styles)
    $editor_css_path = '/inc/build/css/editor-template-settings-styles.css';
    $editor_css_file = get_template_directory() . $editor_css_path;
    if ( file_exists( $editor_css_file ) ) {
        add_editor_style( $editor_css_path );
    }
}
add_action( 'after_setup_theme', 'saykoai_editor_base_styles' );