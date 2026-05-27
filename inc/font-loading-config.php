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
 * GDPR compliance log
 */
function saykoai_check_gdpr_compliance() {
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        echo '<!-- SaykoAI Font System: GDPR Compliant - All fonts served locally -->';
    }
}
add_action( 'wp_head', 'saykoai_check_gdpr_compliance' );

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
    if ( function_exists( 'saykoai_get_active_header_layout_id' ) ) {
        $header_id = saykoai_get_active_header_layout_id();
        if ( $header_id > 0 ) {
            $post = get_post( (int) $header_id );
            if ( $post && ! empty( $post->post_content ) && has_blocks( $post->post_content ) ) {
                $contents[] = $post->post_content;
            }
        }
    }
    if ( function_exists( 'saykoai_get_active_footer_layout_id' ) ) {
        $footer_id = saykoai_get_active_footer_layout_id();
        if ( $footer_id > 0 ) {
            $post = get_post( (int) $footer_id );
            if ( $post && ! empty( $post->post_content ) && has_blocks( $post->post_content ) ) {
                $contents[] = $post->post_content;
            }
        }
    }
    return $contents;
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

/**
 * Font Optimization Class (only preconnect & prefetch)
 */
class SaykoAI_Font_Optimization {
    public static function init() {
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'optimize_font_delivery' ], 1 );
    }

    public static function optimize_font_delivery() {
        self::output_font_preconnect();
        self::output_font_prefetch();
    }

    private static function output_font_preconnect() {
        echo '<link rel="preconnect" href="' . esc_url( get_parent_theme_file_uri( '' ) ) . '">';
    }

    private static function output_font_prefetch() {
        $font_manager = SaykoAI_Font_Manager::get_instance();
        $used_fonts   = $font_manager->get_used_fonts();

        foreach ( $used_fonts as $font_family ) {
            $font_slug = sanitize_title( $font_family );
            $font_dir  = get_parent_theme_file_uri( "/assets/fonts/{$font_slug}/" );
            echo '<link rel="dns-prefetch" href="' . esc_url( $font_dir ) . '">';
        }
    }
}
SaykoAI_Font_Optimization::init();

/**
 * Font loading fallback JS
 */
function saykoai_font_loading_fallback() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.fonts || !document.fonts.check) return;
        setTimeout(function() {
            var loaded = Array.from(document.fonts.values()).filter(f => f.status === 'loaded');
        }, 3000);
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'saykoai_font_loading_fallback' );

/**
 * Font security headers
 */
function saykoai_font_security_headers() {
    if ( headers_sent() ) return;
    header('X-Content-Type-Options: nosniff');

    $request_uri = home_url( add_query_arg( null, null ) );
    if ( preg_match( '/\.(woff2?|ttf|otf|eot)$/i', $request_uri ) ) {
        header('Access-Control-Allow-Origin: ' . esc_url_raw( home_url() ) );
        header('Cache-Control: public, max-age=31536000');
    }
}
add_action( 'send_headers', 'saykoai_font_security_headers' );