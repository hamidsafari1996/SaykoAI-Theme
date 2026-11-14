<?php
/**
 * Dynamic CSS: Pages (alongside inc/customizer/options/post-types/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate pages CSS variables (inner content for second :root block)
 *
 * @return string CSS for pages variables (inner content of :root).
 */
function saykoai_dynamic_css_pages() {
	$css = '';

	$pages_layout_raw  = saykoai_theme_mod( 'pages_layout', json_encode( array( 'selected' => 'wide' ) ) );
	$pages_layout_data = is_string( $pages_layout_raw ) ? json_decode( $pages_layout_raw, true ) : $pages_layout_raw;
	$pages_layout      = isset( $pages_layout_data['selected'] ) ? $pages_layout_data['selected'] : 'wide';
	$css .= " --theme-customizer-pages-layout: {$pages_layout};";

	$pages_title_color        = saykoai_theme_mod( 'pages_title_color', '#1f2937' );
	$pages_background_color   = saykoai_theme_mod( 'pages_background_color', '#ffffff' );
	$css .= " --theme-customizer-pages-title-color: {$pages_title_color};";
	$css .= " --theme-customizer-pages-background-color: {$pages_background_color};";

	// Content spacing
	$pages_content_spacing = saykoai_theme_mod( 'pages_content_spacing', json_encode( array(
		'desktop'        => array( 'top' => 40, 'right' => 0, 'bottom' => 40, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 30, 'right' => 0, 'bottom' => 30, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $pages_content_spacing ) {
		$spacing_data = is_string( $pages_content_spacing ) ? json_decode( $pages_content_spacing, true ) : $pages_content_spacing;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
					$d    = $spacing_data[ $device ];
					$u    = $d['unit'] ?? 'px';
					$top  = $d['top'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$right  = $d['right'] ?? 0;
					$bottom = $d['bottom'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$left   = $d['left'] ?? 0;
					$css .= " --theme-customizer-pages-content-spacing{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$val = 'desktop' === $device ? '40px 0 40px 0' : ( 'tablet' === $device ? '30px 0 30px 0' : '20px 0 20px 0' );
					$css .= " --theme-customizer-pages-content-spacing{$suffix}: {$val};";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-pages-content-spacing: 40px 0 40px 0;';
		$css .= ' --theme-customizer-pages-content-spacing-tablet: 30px 0 30px 0;';
		$css .= ' --theme-customizer-pages-content-spacing-mobile: 20px 0 20px 0;';
	}

	// Border radius
	$pages_border_radius = saykoai_theme_mod( 'pages_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $pages_border_radius ) {
		$radius_data = is_string( $pages_border_radius ) ? json_decode( $pages_border_radius, true ) : $pages_border_radius;
		if ( $radius_data && is_array( $radius_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $radius_data[ $device ] ) && is_array( $radius_data[ $device ] ) ) {
					$d  = $radius_data[ $device ];
					$u  = $d['unit'] ?? 'px';
					$tl = $d['top'] ?? 8;
					$tr = $d['right'] ?? 8;
					$br = $d['bottom'] ?? 8;
					$bl = $d['left'] ?? 8;
					$css .= " --theme-customizer-pages-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
				} else {
					$css .= " --theme-customizer-pages-border-radius{$suffix}: 8px;";
				}
			}
		}
	}

	return $css;
}
