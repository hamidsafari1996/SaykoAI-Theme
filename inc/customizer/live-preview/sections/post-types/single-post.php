<?php
/**
 * Dynamic CSS: Single Post (alongside inc/customizer/options/post-types/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate single post CSS variables
 *
 * @return string CSS for single post variables (inner content of :root).
 */
function saykoai_dynamic_css_single_post() {
	$css = '';

	$single_post_layout_default = function_exists( 'saykoai_get_single_post_layout_default' )
		? saykoai_get_single_post_layout_default()
		: 'narrow';
	$single_post_layout_fallback = function_exists( 'saykoai_get_single_post_layout_default_json' )
		? saykoai_get_single_post_layout_default_json()
		: wp_json_encode( array( 'selected' => 'narrow' ) );
	$single_post_layout_raw  = saykoai_theme_mod( 'single_post_layout', $single_post_layout_fallback );
	$single_post_layout_data = is_string( $single_post_layout_raw ) ? json_decode( $single_post_layout_raw, true ) : $single_post_layout_raw;
	$single_post_layout      = isset( $single_post_layout_data['selected'] ) ? sanitize_key( (string) $single_post_layout_data['selected'] ) : $single_post_layout_default;
	if ( ! in_array( $single_post_layout, array( 'narrow', 'wide', 'left-sidebar', 'right-sidebar' ), true ) ) {
		$single_post_layout = $single_post_layout_default;
	}
	$css .= " --theme-customizer-single-post-layout: {$single_post_layout};";

	$single_post_show_title = saykoai_theme_mod( 'single_post_show_title', true ) ? '1' : '0';
	$css .= " --theme-customizer-single-post-show-title: {$single_post_show_title};";

	$single_post_show_excerpt = saykoai_theme_mod( 'single_post_show_excerpt', true ) ? '1' : '0';
	$css .= " --theme-customizer-single-post-show-excerpt: {$single_post_show_excerpt};";

	$single_post_title_color = saykoai_theme_mod( 'single_post_title_color', '#1f2937' );
	$css .= " --theme-customizer-single-post-title-color: {$single_post_title_color};";

	$single_post_content_spacing = saykoai_theme_mod( 'single_post_content_spacing', json_encode( array(
		'desktop'        => array( 'top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $single_post_content_spacing ) {
		$spacing_data = is_string( $single_post_content_spacing ) ? json_decode( $single_post_content_spacing, true ) : $single_post_content_spacing;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				$fallback = 20;

				if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
					$d = $spacing_data[ $device ];
					$u = $d['unit'] ?? 'px';
					$top = isset( $d['top'] ) ? (float) $d['top'] : $fallback;
					$right = isset( $d['right'] ) ? (float) $d['right'] : $fallback;
					$bottom = isset( $d['bottom'] ) ? (float) $d['bottom'] : $fallback;
					$left = isset( $d['left'] ) ? (float) $d['left'] : $fallback;
				} else {
					$u = 'px';
					$top = $right = $bottom = $left = $fallback;
				}

				// Backward-compatible scalar variable (used by gap and legacy spacing usage).
				$css .= " --theme-customizer-single-post-content-spacing{$suffix}: {$top}{$u};";
				// Full spacing variable for entry-content padding.
				$css .= " --theme-customizer-single-post-content-padding{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
			}
		}
	} else {
		$css .= ' --theme-customizer-single-post-content-spacing: 20px;';
		$css .= ' --theme-customizer-single-post-content-spacing-tablet: 20px;';
		$css .= ' --theme-customizer-single-post-content-spacing-mobile: 20px;';
		$css .= ' --theme-customizer-single-post-content-padding: 20px 0 20px 0;';
		$css .= ' --theme-customizer-single-post-content-padding-tablet: 20px 0 20px 0;';
		$css .= ' --theme-customizer-single-post-content-padding-mobile: 20px 0 20px 0;';
	}

	return $css;
}
