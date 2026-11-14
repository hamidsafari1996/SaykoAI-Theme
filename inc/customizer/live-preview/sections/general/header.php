<?php
/**
 * Dynamic CSS: Header (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate header CSS variables
 *
 * @return string CSS for header variables (inner content of :root).
 */
function saykoai_dynamic_css_header() {
	$css = '';

	// Header Background Colors
	$header_bg_color = saykoai_theme_mod( 'header_bg_color', '#ffffff' );
	$css .= " --theme-customizer-header-bg-color: {$header_bg_color};";

	$header_sticky_bg_color = saykoai_theme_mod( 'header_sticky_bg_color', '#ffffff' );
	$css .= " --theme-customizer-header-sticky-bg-color: {$header_sticky_bg_color};";

	// Header Sticky Enabled
	$header_sticky_enabled = saykoai_theme_mod( 'header_sticky_enabled', false );
	$css .= ' --theme-customizer-header-sticky-enabled: ' . ( $header_sticky_enabled ? '1' : '0' ) . ';';

	// Header Effects
	$header_effects = saykoai_theme_mod( 'header_effects', 'default' );
	$css .= " --theme-customizer-header-effects: {$header_effects};";

	// Header Animation Speed
	$header_animation_speed = saykoai_theme_mod( 'header_animation_speed', 300 );
	$css .= " --theme-customizer-header-animation-speed: {$header_animation_speed}ms;";

	// Header Offset (Responsive)
	$header_offset = saykoai_theme_mod( 'header_offset', '' );
	if ( $header_offset ) {
		$data = is_array( $header_offset ) ? $header_offset : json_decode( $header_offset, true );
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
				$css .= " --theme-customizer-header-offset: {$d}{$unit};";
				$css .= " --theme-customizer-header-offset-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-header-offset-mobile: {$m}{$unit};";
			}
		}
	}

	// Header Visibility (Responsive)
	$header_visibility = saykoai_theme_mod( 'header_visibility', '' );
	if ( $header_visibility ) {
		$data = is_array( $header_visibility ) ? $header_visibility : json_decode( $header_visibility, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$desktop_visible = ( $data['desktop'] ?? 'visible' ) === 'visible' ? '1' : '0';
			$tablet_visible  = ( $data['tablet'] ?? 'visible' ) === 'visible' ? '1' : '0';
			$mobile_visible  = ( $data['mobile'] ?? 'visible' ) === 'visible' ? '1' : '0';

			$css .= " --theme-customizer-header-visibility-desktop: {$desktop_visible};";
			$css .= " --theme-customizer-header-visibility-tablet: {$tablet_visible};";
			$css .= " --theme-customizer-header-visibility-mobile: {$mobile_visible};";
		}
	} else {
		$css .= ' --theme-customizer-header-visibility-desktop: 1;';
		$css .= ' --theme-customizer-header-visibility-tablet: 1;';
		$css .= ' --theme-customizer-header-visibility-mobile: 1;';
	}
	// Header Border Style
	$header_border_style = saykoai_theme_mod( 'header_border_style', 'none' );
	$css .= " --theme-customizer-header-border-style: {$header_border_style};";

	// Header Border Width (responsive spacing JSON → shorthand lengths)
	$header_border_width_default = wp_json_encode(
		array(
			'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
			'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
			'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
			'_is_responsive' => true,
		)
	);
	$header_border_width = saykoai_theme_mod( 'header_border_width', $header_border_width_default );

	if ( $header_border_width ) {
		$border_data = is_string( $header_border_width ) ? json_decode( $header_border_width, true ) : $header_border_width;
		if ( $border_data && is_array( $border_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-tablet';
				if ( 'mobile' === $device ) {
					$suffix = '-mobile';
				}
				if ( isset( $border_data[ $device ] ) && is_array( $border_data[ $device ] ) ) {
					$d      = $border_data[ $device ];
					$u      = $d['unit'] ?? 'px';
					$top    = $d['top'] ?? 0;
					$right  = $d['right'] ?? 0;
					$bottom = $d['bottom'] ?? 0;
					$left   = $d['left'] ?? 0;
					if ( 'desktop' === $device ) {
						$css .= " --theme-customizer-header-border-width-top: {$top}{$u};";
						$css .= " --theme-customizer-header-border-width-right: {$right}{$u};";
						$css .= " --theme-customizer-header-border-width-bottom: {$bottom}{$u};";
						$css .= " --theme-customizer-header-border-width-left: {$left}{$u};";
					}
					$css .= " --theme-customizer-header-border-width{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$css .= " --theme-customizer-header-border-width{$suffix}: 0;";
				}
			}
		} else {
			$css .= ' --theme-customizer-header-border-width: 0;';
			$css .= ' --theme-customizer-header-border-width-tablet: 0;';
			$css .= ' --theme-customizer-header-border-width-mobile: 0;';
			$css .= ' --theme-customizer-header-border-width-top: 0;';
			$css .= ' --theme-customizer-header-border-width-right: 0;';
			$css .= ' --theme-customizer-header-border-width-bottom: 0;';
			$css .= ' --theme-customizer-header-border-width-left: 0;';
		}
	} else {
		$css .= ' --theme-customizer-header-border-width: 0;';
		$css .= ' --theme-customizer-header-border-width-tablet: 0;';
		$css .= ' --theme-customizer-header-border-width-mobile: 0;';
		$css .= ' --theme-customizer-header-border-width-top: 0;';
		$css .= ' --theme-customizer-header-border-width-right: 0;';
		$css .= ' --theme-customizer-header-border-width-bottom: 0;';
		$css .= ' --theme-customizer-header-border-width-left: 0;';
	}

	// Header Border Color
	$header_border_color = saykoai_theme_mod( 'header_border_color', '#e5e7eb' );
	$css .= " --theme-customizer-header-border-color: {$header_border_color};";

	return $css;
}
