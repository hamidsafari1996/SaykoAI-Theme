<?php
/**
 * Dynamic CSS: Sidebar (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate sidebar CSS variables
 *
 * @return string CSS for sidebar variables (inner content of :root).
 */
function saykoai_dynamic_css_sidebar() {
	$css = '';

	// Sidebar Background Color
	$sidebar_bg_color = saykoai_theme_mod( 'sidebar_bg_color', '#f8f9fa' );
	$css .= " --theme-customizer-sidebar-bg-color: {$sidebar_bg_color};";

	// Sidebar Position
	$sidebar_position_raw  = saykoai_theme_mod( 'sidebar_position', json_encode( array( 'selected' => 'right' ) ) );
	$sidebar_position_data = is_string( $sidebar_position_raw ) ? json_decode( $sidebar_position_raw, true ) : $sidebar_position_raw;
	$sidebar_position      = isset( $sidebar_position_data['selected'] ) ? $sidebar_position_data['selected'] : 'right';
	$css .= " --theme-customizer-sidebar-position: {$sidebar_position};";

	// Sidebar Sticky Enabled
	$sidebar_sticky_enabled = saykoai_theme_mod( 'sidebar_sticky_enabled', false );
	$css .= ' --theme-customizer-sidebar-sticky-enabled: ' . ( $sidebar_sticky_enabled ? '1' : '0' ) . ';';

	// Sidebar Visibility (Responsive)
	$sidebar_visibility = saykoai_theme_mod( 'sidebar_visibility', array(
		'desktop'        => 'visible',
		'tablet'         => 'visible',
		'mobile'         => 'visible',
		'_is_responsive' => true,
	) );
	if ( $sidebar_visibility ) {
		$data = is_array( $sidebar_visibility ) ? $sidebar_visibility : json_decode( $sidebar_visibility, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$desktop_visible = ( $data['desktop'] ?? 'visible' ) === 'visible' ? '1' : '0';
			$tablet_visible  = ( $data['tablet'] ?? 'visible' ) === 'visible' ? '1' : '0';
			$mobile_visible  = ( $data['mobile'] ?? 'visible' ) === 'visible' ? '1' : '0';

			$css .= " --theme-customizer-sidebar-visibility-desktop: {$desktop_visible};";
			$css .= " --theme-customizer-sidebar-visibility-tablet: {$tablet_visible};";
			$css .= " --theme-customizer-sidebar-visibility-mobile: {$mobile_visible};";
		}
	} else {
		$css .= ' --theme-customizer-sidebar-visibility-desktop: 1;';
		$css .= ' --theme-customizer-sidebar-visibility-tablet: 1;';
		$css .= ' --theme-customizer-sidebar-visibility-mobile: 1;';
	}

	// Mobile Sidebar Position
	$sidebar_mobile_position_raw  = saykoai_theme_mod( 'sidebar_mobile_position', json_encode( array( 'selected' => 'top' ) ) );
	$sidebar_mobile_position_data = is_string( $sidebar_mobile_position_raw ) ? json_decode( $sidebar_mobile_position_raw, true ) : $sidebar_mobile_position_raw;
	$sidebar_mobile_position      = isset( $sidebar_mobile_position_data['selected'] ) ? $sidebar_mobile_position_data['selected'] : 'top';
	$css .= " --theme-customizer-sidebar-mobile-position: {$sidebar_mobile_position};";

	// Sticky Top Offset (Responsive)
	$sidebar_sticky_offset = saykoai_theme_mod( 'sidebar_sticky_offset', '' );
	if ( $sidebar_sticky_offset ) {
		$data = is_array( $sidebar_sticky_offset ) ? $sidebar_sticky_offset : json_decode( $sidebar_sticky_offset, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );

			if ( $d !== false ) {
				if ( $t === false ) {
					$t = $d;
				}
				if ( $m === false ) {
					$m = $d;
				}

				$unit = 'px';
				$css .= " --theme-customizer-sidebar-sticky-offset: {$d}{$unit};";
				$css .= " --theme-customizer-sidebar-sticky-offset-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-sidebar-sticky-offset-mobile: {$m}{$unit};";
			}
		}
	}

	// Border Type
	$sidebar_border_type = saykoai_theme_mod( 'sidebar_border_type', 'none' );
	$css .= " --theme-customizer-sidebar-border-type: {$sidebar_border_type};";

	// Border Size
	$sidebar_border_size = saykoai_theme_mod( 'sidebar_border_size', 1 );
	$css .= " --theme-customizer-sidebar-border-size: {$sidebar_border_size}px;";

	// Border Color
	$sidebar_border_color = saykoai_theme_mod( 'sidebar_border_color', '#e1e5e9' );
	$css .= " --theme-customizer-sidebar-border-color: {$sidebar_border_color};";

	// Border Radius (Responsive Spacing)
	$sidebar_border_radius = saykoai_theme_mod( 'sidebar_border_radius', '' );
	if ( $sidebar_border_radius ) {
		$data = is_array( $sidebar_border_radius ) ? $sidebar_border_radius : json_decode( $sidebar_border_radius, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			if ( isset( $data['desktop'] ) && is_array( $data['desktop'] ) ) {
				$desktop = $data['desktop'];
				$unit    = $desktop['unit'] ?? 'px';
				$css .= " --theme-customizer-sidebar-border-radius: {$desktop['top']}{$unit};";
			}

			if ( isset( $data['tablet'] ) && is_array( $data['tablet'] ) ) {
				$tablet = $data['tablet'];
				$unit   = $tablet['unit'] ?? 'px';
				$css .= " --theme-customizer-sidebar-border-radius-tablet: {$tablet['top']}{$unit};";
			}

			if ( isset( $data['mobile'] ) && is_array( $data['mobile'] ) ) {
				$mobile = $data['mobile'];
				$unit   = $mobile['unit'] ?? 'px';
				$css .= " --theme-customizer-sidebar-border-radius-mobile: {$mobile['top']}{$unit};";
			}
		}
	} else {
		$css .= ' --theme-customizer-sidebar-border-radius: 0px;';
	}

	return $css;
}
