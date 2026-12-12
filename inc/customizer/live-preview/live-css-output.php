<?php
/**
 * Live CSS Output for Customizer
 *
 * @package SaykoAI
 */

/**
 * Output dynamic CSS for customizer settings
 */
function saykoai_output_dynamic_css() {
    // Include dynamic styles
    require_once get_parent_theme_file_path( '/inc/customizer/live-preview/dynamic-styles.php' );
    
    // Prepend @font-face rules so fonts load before CSS variables reference them
    $css = '';
    if ( class_exists( 'SaykoAI_Font_Manager' ) ) {
        $font_manager = SaykoAI_Font_Manager::get_instance();
        $used_fonts = $font_manager->get_used_fonts();
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin-only debug flag; presence checked after capability check.
        $saykoai_font_debug = isset( $_GET['saykoai_font_debug'] ) ? sanitize_text_field( wp_unslash( $_GET['saykoai_font_debug'] ) ) : '';
        if ( current_user_can( 'edit_theme_options' ) && '' !== $saykoai_font_debug ) {
            echo '<!-- SaykoAI Font Debug: used_fonts=' . esc_attr( wp_json_encode( $used_fonts ) ) . ' -->' . "\n";
        }
        $font_css = $font_manager->generate_font_face_css();
        if ( ! empty( $font_css ) ) {
            $css .= $font_css . "\n";
        }
    }

    // Generate CSS variables
    if (function_exists('saykoai_generate_css_variables')) {
        $css .= saykoai_generate_css_variables();
    }

    // Apply filters to allow other parts of the theme to add their CSS
    $css = apply_filters( 'saykoai_dynamic_css', $css );

    if ( ! empty( $css ) ) {
        $css = function_exists( 'saykoai_finalize_dynamic_css' ) ? saykoai_finalize_dynamic_css( $css ) : wp_strip_all_tags( $css );
        wp_enqueue_style( 'saykoai-dynamic-css' );
        wp_add_inline_style( 'saykoai-dynamic-css', $css );
    }
}
// Register early so theme/plugin styles can depend on it; inline content added before front-end CSS enqueues.
add_action( 'wp_enqueue_scripts', function () {
    wp_register_style( 'saykoai-dynamic-css', false, array( 'saykoai-customizer-variables' ), null );
}, 1 );
add_action( 'wp_enqueue_scripts', 'saykoai_output_dynamic_css', 8 );
