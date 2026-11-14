<?php
/**
 * Dynamic CSS: Buttons (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate button CSS variables
 *
 * @return string CSS for button variables (inner content of :root).
 */
function saykoai_dynamic_css_buttons() {
	$css = '';

	// Button Min Height (Responsive)
	$button_min_height = saykoai_theme_mod( 'button_min_height', '' );
	if ( $button_min_height ) {
		$data = is_array( $button_min_height ) ? $button_min_height : json_decode( $button_min_height, true );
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
				$css .= " --theme-customizer-button-min-height: {$d}{$unit};";
				$css .= " --theme-customizer-button-min-height-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-button-min-height-mobile: {$m}{$unit};";
			}
		}
	}

	// Button Font Colors
	$button_font_color = saykoai_theme_mod( 'button_font_color', '#ffffff' );
	$css .= " --theme-customizer-button-font-color: {$button_font_color};";

	$button_font_hover_color = saykoai_theme_mod( 'button_font_hover_color', '#ffffff' );
	$css .= " --theme-customizer-button-font-hover-color: {$button_font_hover_color};";

	// Button Background Colors
	$button_bg_color = saykoai_theme_mod( 'button_bg_color', '#66c71c' );
	$css .= " --theme-customizer-button-bg-color: {$button_bg_color};";

	$button_bg_hover_color = saykoai_theme_mod( 'button_bg_hover_color', '#52a816' );
	$css .= " --theme-customizer-button-bg-hover-color: {$button_bg_hover_color};";

	// Button Border Style
	$button_border_style = saykoai_theme_mod( 'button_border_style', 'solid' );
	$css .= " --theme-customizer-button-border-style: {$button_border_style};";

	// Button Border Width
	$button_border_width = saykoai_theme_mod( 'button_border_width', 1 );
	if ( is_numeric( $button_border_width ) ) {
		$css .= " --theme-customizer-button-border-width: {$button_border_width}px;";
	}

	// Button Border Colors
	$button_border_color = saykoai_theme_mod( 'button_border_color', '#66c71c' );
	$css .= " --theme-customizer-button-border-color: {$button_border_color};";

	$button_border_hover_color = saykoai_theme_mod( 'button_border_hover_color', '#52a816' );
	$css .= " --theme-customizer-button-border-hover-color: {$button_border_hover_color};";

	// Button Padding (Responsive)
	$button_padding = saykoai_theme_mod( 'button_padding', '' );
	if ( $button_padding ) {
		$data = is_array( $button_padding ) ? $button_padding : json_decode( $button_padding, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			if ( isset( $data['desktop'] ) && is_array( $data['desktop'] ) ) {
				$desktop = $data['desktop'];
				$unit    = $desktop['unit'] ?? 'px';
				$css .= " --theme-customizer-button-padding-top: {$desktop['top']}{$unit};";
				$css .= " --theme-customizer-button-padding-right: {$desktop['right']}{$unit};";
				$css .= " --theme-customizer-button-padding-bottom: {$desktop['bottom']}{$unit};";
				$css .= " --theme-customizer-button-padding-left: {$desktop['left']}{$unit};";
			}

			if ( isset( $data['tablet'] ) && is_array( $data['tablet'] ) ) {
				$tablet = $data['tablet'];
				$unit   = $tablet['unit'] ?? 'px';
				$css .= " --theme-customizer-button-padding-top-tablet: {$tablet['top']}{$unit};";
				$css .= " --theme-customizer-button-padding-right-tablet: {$tablet['right']}{$unit};";
				$css .= " --theme-customizer-button-padding-bottom-tablet: {$tablet['bottom']}{$unit};";
				$css .= " --theme-customizer-button-padding-left-tablet: {$tablet['left']}{$unit};";
			}

			if ( isset( $data['mobile'] ) && is_array( $data['mobile'] ) ) {
				$mobile = $data['mobile'];
				$unit   = $mobile['unit'] ?? 'px';
				$css .= " --theme-customizer-button-padding-top-mobile: {$mobile['top']}{$unit};";
				$css .= " --theme-customizer-button-padding-right-mobile: {$mobile['right']}{$unit};";
				$css .= " --theme-customizer-button-padding-bottom-mobile: {$mobile['bottom']}{$unit};";
				$css .= " --theme-customizer-button-padding-left-mobile: {$mobile['left']}{$unit};";
			}
		}
	}

	// Button Border Radius (Responsive)
	$button_border_radius = saykoai_theme_mod( 'button_border_radius', '' );
	if ( $button_border_radius ) {
		$data = is_array( $button_border_radius ) ? $button_border_radius : json_decode( $button_border_radius, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			if ( isset( $data['desktop'] ) && is_array( $data['desktop'] ) ) {
				$desktop = $data['desktop'];
				$unit    = $desktop['unit'] ?? 'px';
				$css .= " --theme-customizer-button-border-radius-top: {$desktop['top']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-right: {$desktop['right']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-bottom: {$desktop['bottom']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-left: {$desktop['left']}{$unit};";
			}

			if ( isset( $data['tablet'] ) && is_array( $data['tablet'] ) ) {
				$tablet = $data['tablet'];
				$unit   = $tablet['unit'] ?? 'px';
				$css .= " --theme-customizer-button-border-radius-top-tablet: {$tablet['top']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-right-tablet: {$tablet['right']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-bottom-tablet: {$tablet['bottom']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-left-tablet: {$tablet['left']}{$unit};";
			}

			if ( isset( $data['mobile'] ) && is_array( $data['mobile'] ) ) {
				$mobile = $data['mobile'];
				$unit   = $mobile['unit'] ?? 'px';
				$css .= " --theme-customizer-button-border-radius-top-mobile: {$mobile['top']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-right-mobile: {$mobile['right']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-bottom-mobile: {$mobile['bottom']}{$unit};";
				$css .= " --theme-customizer-button-border-radius-left-mobile: {$mobile['left']}{$unit};";
			}
		}
	}

	// Button Hover Effect
	$button_hover_effect = saykoai_theme_mod( 'button_hover_effect', true );
	$css .= ' --theme-customizer-button-hover-effect: ' . ( $button_hover_effect ? '1' : '0' ) . ';';

	return $css;
}
