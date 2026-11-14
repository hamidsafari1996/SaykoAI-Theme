<?php
/**
 * Font Loading Configuration
 *
 * @package SaykoAI
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Preload critical fonts above the fold
 */
function saykoai_preload_critical_fonts() {
    if ( is_admin() ) {
        return;
    }

    $font_manager = SaykoAI_Font_Manager::get_instance();
    $used_fonts   = $font_manager->get_used_fonts();

    // Preload custom fonts marked for preload only when actually used on this page
    if ( class_exists( 'SaykoAI_Custom_Fonts' ) ) {
        $custom_fonts = SaykoAI_Custom_Fonts::get_fonts();
        foreach ( $custom_fonts as $entry ) {
            if ( empty( $entry['preload'] ) || empty( $entry['family'] ) ) {
                continue;
            }
            if ( ! in_array( $entry['family'], $used_fonts, true ) ) {
                continue;
            }
            $url  = ! empty( $entry['file_url'] ) ? $entry['file_url'] : ( ! empty( $entry['woff_url'] ) ? $entry['woff_url'] : ( ! empty( $entry['ttf_url'] ) ? $entry['ttf_url'] : '' ) );
            if ( ! $url ) {
                continue;
            }
            $ext  = strtolower( pathinfo( wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
            $type = ( $ext === 'woff2' ) ? 'font/woff2' : ( ( $ext === 'woff' ) ? 'font/woff' : 'font/ttf' );
            printf(
                '<link rel="preload" href="%s" as="font" type="%s" crossorigin />' . "\n",
                esc_url( $url ),
                esc_attr( $type )
            );
        }
    }

    if ( empty( $used_fonts ) ) {
        return;
    }

    $critical_font = $used_fonts[0];
    $font_slug     = sanitize_title( $critical_font );

    $base_path = get_theme_file_path( "assets/fonts/{$font_slug}/" );
    $base_url  = get_theme_file_uri( "assets/fonts/{$font_slug}/" );

    foreach ( ['regular.woff2', '400.woff2'] as $file ) {
        if ( file_exists( $base_path . $file ) ) {
            printf(
                '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin />' . "\n",
                esc_url( $base_url . $file )
            );
            break;
        }
    }
}
add_action( 'wp_head', 'saykoai_preload_critical_fonts', 1 );

/**
 * Font-display swap for better performance (Theme Check: no hardcoded <style>, use wp_add_inline_style).
 */
function saykoai_optimize_font_loading() {
	wp_add_inline_style( 'saykoai-customizer', '@font-face{font-display:swap;}' );
}
add_action( 'wp_enqueue_scripts', 'saykoai_optimize_font_loading', 20 );

/**
 * Font cache duration
 */
add_filter( 'saykoai_font_cache_duration', function( $cache_time ) {
    return HOUR_IN_SECONDS * 24; // 24 hours
} );

/**
 * Font subsets
 */
function saykoai_font_subsets() {
    return [
        'latin',
        'latin-ext',
    ];
}

/**
 * Add header and footer layout content to font scan so block fonts in header/footer load.
 */
add_filter( 'saykoai_blocks_font_scan_content', 'saykoai_font_scan_header_footer_layouts', 10, 1 );
function saykoai_font_scan_header_footer_layouts( array $contents ): array {
    return apply_filters( 'saykoai_font_scan_layout_contents', $contents );
}

/**
 * Provide theme fonts to SaykoAI block typography panels.
 * Includes system fonts, locally hosted fonts, and custom uploaded fonts.
 */
add_filter( 'saykoai_blocks_font_options', 'saykoai_filter_blocks_font_options', 10, 1 );
function saykoai_filter_blocks_font_options( $default_options ) {
    if ( ! class_exists( 'SaykoAI_Font_Manager' ) ) {
        return $default_options;
    }
    $font_manager = SaykoAI_Font_Manager::get_instance();
    $fonts        = $font_manager->get_all_fonts();
    if ( empty( $fonts ) ) {
        return $default_options;
    }
    $options = [
        [ 'label' => __( 'Default', 'saykoai' ), 'value' => '' ],
    ];
    foreach ( $fonts as $name => $display ) {
        $css_value = $font_manager->get_font_css_family( $name );
        $options[] = [ 'label' => $display, 'value' => $css_value ];
    }
    return $options;
}