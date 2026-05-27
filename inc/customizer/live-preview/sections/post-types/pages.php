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

	$pages_layout_raw  = get_theme_mod( 'pages_layout', json_encode( array( 'selected' => 'wide' ) ) );
	$pages_layout_data = is_string( $pages_layout_raw ) ? json_decode( $pages_layout_raw, true ) : $pages_layout_raw;
	$pages_layout      = isset( $pages_layout_data['selected'] ) ? $pages_layout_data['selected'] : 'wide';
	$css .= " --theme-customizer-pages-layout: {$pages_layout};";

	$pages_title_color        = get_theme_mod( 'pages_title_color', '#1f2937' );
	$pages_background_color   = get_theme_mod( 'pages_background_color', '#ffffff' );
	$css .= " --theme-customizer-pages-title-color: {$pages_title_color};";
	$css .= " --theme-customizer-pages-background-color: {$pages_background_color};";

	// Content spacing
	$pages_content_spacing = get_theme_mod( 'pages_content_spacing', json_encode( array(
		'desktop'        => array( 'top' => 40, 'right' => 40, 'bottom' => 40, 'left' => 40, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px' ),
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
					$right  = $d['right'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$bottom = $d['bottom'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$left   = $d['left'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$css .= " --theme-customizer-pages-content-spacing{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$val = 'desktop' === $device ? '40px 40px 40px 40px' : ( 'tablet' === $device ? '30px 30px 30px 30px' : '20px 20px 20px 20px' );
					$css .= " --theme-customizer-pages-content-spacing{$suffix}: {$val};";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-pages-content-spacing: 40px 40px 40px 40px;';
		$css .= ' --theme-customizer-pages-content-spacing-tablet: 30px 30px 30px 30px;';
		$css .= ' --theme-customizer-pages-content-spacing-mobile: 20px 20px 20px 20px;';
	}

	// Border radius
	$pages_border_radius = get_theme_mod( 'pages_border_radius', json_encode( array(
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
