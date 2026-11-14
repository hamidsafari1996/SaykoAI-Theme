<?php
/**
 * Dynamic CSS: Scroll to Top (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate scroll-to-top CSS variables
 *
 * @return string CSS for scroll-to-top variables (inner content of :root).
 */
function saykoai_dynamic_css_scroll_to_top() {
	$css = '';

	// Scroll to Top Icon
	$scroll_to_top_icon = saykoai_theme_mod( 'scroll_to_top_icon', '' );
	if ( $scroll_to_top_icon ) {
		$icon_data = is_array( $scroll_to_top_icon ) ? $scroll_to_top_icon : json_decode( $scroll_to_top_icon, true );
		if ( $icon_data && isset( $icon_data['selected'] ) ) {
			$css .= " --theme-customizer-scroll-to-top-icon: '{$icon_data['selected']}';";
		}
	} else {
		$css .= " --theme-customizer-scroll-to-top-icon: 'arrow_up';";
	}

	// Scroll to Top Border Radius (Responsive)
	$scroll_to_top_border_radius = saykoai_theme_mod( 'scroll_to_top_border_radius', '' );
	if ( $scroll_to_top_border_radius ) {
		$data = is_array( $scroll_to_top_border_radius ) ? $scroll_to_top_border_radius : json_decode( $scroll_to_top_border_radius, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			if ( isset( $data['desktop'] ) && is_array( $data['desktop'] ) ) {
				$desktop = $data['desktop'];
				$unit    = $desktop['unit'] ?? '%';
				$css .= " --theme-customizer-scroll-to-top-border-radius: {$desktop['top']}{$unit};";
			}

			if ( isset( $data['tablet'] ) && is_array( $data['tablet'] ) ) {
				$tablet = $data['tablet'];
				$unit   = $tablet['unit'] ?? '%';
				$css .= " --theme-customizer-scroll-to-top-border-radius-tablet: {$tablet['top']}{$unit};";
			}

			if ( isset( $data['mobile'] ) && is_array( $data['mobile'] ) ) {
				$mobile = $data['mobile'];
				$unit   = $mobile['unit'] ?? '%';
				$css .= " --theme-customizer-scroll-to-top-border-radius-mobile: {$mobile['top']}{$unit};";
			}
		}
	}

	// Scroll to Top Icon Size (Responsive)
	$scroll_to_top_icon_size = saykoai_theme_mod( 'scroll_to_top_icon_size', '' );
	if ( $scroll_to_top_icon_size ) {
		$data = is_array( $scroll_to_top_icon_size ) ? $scroll_to_top_icon_size : json_decode( $scroll_to_top_icon_size, true );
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
				$css .= " --theme-customizer-scroll-to-top-icon-size: {$d}{$unit};";
				$css .= " --theme-customizer-scroll-to-top-icon-size-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-scroll-to-top-icon-size-mobile: {$m}{$unit};";
			}
		}
	}

	// Scroll to Top Bottom Offset (Responsive)
	$scroll_to_top_bottom_offset = saykoai_theme_mod( 'scroll_to_top_bottom_offset', '' );
	if ( $scroll_to_top_bottom_offset ) {
		$data = is_array( $scroll_to_top_bottom_offset ) ? $scroll_to_top_bottom_offset : json_decode( $scroll_to_top_bottom_offset, true );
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
				$css .= " --theme-customizer-scroll-to-top-bottom-offset: {$d}{$unit};";
				$css .= " --theme-customizer-scroll-to-top-bottom-offset-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-scroll-to-top-bottom-offset-mobile: {$m}{$unit};";
			}
		}
	}

	// Scroll to Top Side Offset (Responsive)
	$scroll_to_top_side_offset = saykoai_theme_mod( 'scroll_to_top_side_offset', '' );
	if ( $scroll_to_top_side_offset ) {
		$data = is_array( $scroll_to_top_side_offset ) ? $scroll_to_top_side_offset : json_decode( $scroll_to_top_side_offset, true );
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
				$css .= " --theme-customizer-scroll-to-top-side-offset: {$d}{$unit};";
				$css .= " --theme-customizer-scroll-to-top-side-offset-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-scroll-to-top-side-offset-mobile: {$m}{$unit};";
			}
		}
	}

	// Scroll to Top Alignment
	$scroll_to_top_alignment = saykoai_theme_mod( 'scroll_to_top_alignment', false );
	$css .= ' --theme-customizer-scroll-to-top-alignment: ' . ( $scroll_to_top_alignment ? 'left' : 'right' ) . ';';

	// Scroll to Top Visibility (Responsive)
	$scroll_to_top_visibility = saykoai_theme_mod( 'scroll_to_top_visibility', '' );
	if ( $scroll_to_top_visibility ) {
		$data = is_array( $scroll_to_top_visibility ) ? $scroll_to_top_visibility : json_decode( $scroll_to_top_visibility, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$desktop_visible = ( $data['desktop'] ?? 'visible' ) === 'visible' ? '1' : '0';
			$tablet_visible  = ( $data['tablet'] ?? 'visible' ) === 'visible' ? '1' : '0';
			$mobile_visible  = ( $data['mobile'] ?? 'visible' ) === 'visible' ? '1' : '0';

			$css .= " --theme-customizer-scroll-to-top-visibility-desktop: {$desktop_visible};";
			$css .= " --theme-customizer-scroll-to-top-visibility-tablet: {$tablet_visible};";
			$css .= " --theme-customizer-scroll-to-top-visibility-mobile: {$mobile_visible};";
		}
	} else {
		$css .= ' --theme-customizer-scroll-to-top-visibility-desktop: 1;';
		$css .= ' --theme-customizer-scroll-to-top-visibility-tablet: 1;';
		$css .= ' --theme-customizer-scroll-to-top-visibility-mobile: 1;';
	}

	// Scroll to Top Icon Colors
	$scroll_to_top_icon_color = saykoai_theme_mod( 'scroll_to_top_icon_color', '#ffffff' );
	$css .= " --theme-customizer-scroll-to-top-icon-color: {$scroll_to_top_icon_color};";

	$scroll_to_top_icon_hover_color = saykoai_theme_mod( 'scroll_to_top_icon_hover_color', '#f0f0f0' );
	$css .= " --theme-customizer-scroll-to-top-icon-hover-color: {$scroll_to_top_icon_hover_color};";

	// Scroll to Top Background Colors
	$scroll_to_top_bg_color = saykoai_theme_mod( 'scroll_to_top_bg_color', '#66c71c' );
	$css .= " --theme-customizer-scroll-to-top-bg-color: {$scroll_to_top_bg_color};";

	$scroll_to_top_bg_hover_color = saykoai_theme_mod( 'scroll_to_top_bg_hover_color', '#005177' );
	$css .= " --theme-customizer-scroll-to-top-bg-hover-color: {$scroll_to_top_bg_hover_color};";

	return $css;
}
