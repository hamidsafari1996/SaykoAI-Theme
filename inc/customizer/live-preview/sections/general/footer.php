<?php
/**
 * Dynamic CSS: Footer (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate footer CSS variables
 *
 * @return string CSS for footer variables (inner content of :root).
 */
function saykoai_dynamic_css_footer() {
	$css = '';

	// Footer Background
	$footer_bg_color = saykoai_theme_mod( 'footer_bg_color', '#f8f9fa' );

	$footer_bg_type = 'solid';
	if ( filter_var( $footer_bg_color, FILTER_VALIDATE_URL ) || ( strpos( $footer_bg_color, 'url(' ) !== false ) ) {
		$footer_bg_type = 'image';
	} elseif ( strpos( $footer_bg_color, 'gradient' ) !== false ) {
		$footer_bg_type = 'gradient';
	}

	$css .= " --theme-customizer-footer-bg-type: {$footer_bg_type};";
	$css .= " body.footer-bg-{$footer_bg_type} { }";

	if ( $footer_bg_type === 'image' ) {
		$css .= " --theme-customizer-footer-bg-image: {$footer_bg_color};";
		$css .= ' --theme-customizer-footer-bg-color: transparent;';
	} elseif ( $footer_bg_type === 'gradient' ) {
		$css .= " --theme-customizer-footer-bg-gradient: {$footer_bg_color};";
		$css .= ' --theme-customizer-footer-bg-color: transparent;';
	} else {
		$css .= " --theme-customizer-footer-bg-color: {$footer_bg_color};";
	}

	$footer_bg_repeat = saykoai_theme_mod( 'footer_bg_repeat', 'no-repeat' );
	$css .= " --theme-customizer-footer-bg-repeat: {$footer_bg_repeat};";

	$footer_bg_size = saykoai_theme_mod( 'footer_bg_size', 'cover' );
	$css .= " --theme-customizer-footer-bg-size: {$footer_bg_size};";

	$footer_bg_attachment = saykoai_theme_mod( 'footer_bg_attachment', 'scroll' );
	$css .= " --theme-customizer-footer-bg-attachment: {$footer_bg_attachment};";

	$footer_bg_overlay_enabled = saykoai_theme_mod( 'footer_bg_overlay_enabled', false );
	$css .= ' --theme-customizer-footer-bg-overlay-enabled: ' . ( $footer_bg_overlay_enabled ? '1' : '0' ) . ';';

	$footer_bg_overlay_color = saykoai_theme_mod( 'footer_bg_overlay_color', 'rgba(0,0,0,0.4)' );
	$css .= " --theme-customizer-footer-bg-overlay-color: {$footer_bg_overlay_color};";

	$footer_bg_base_color = saykoai_theme_mod( 'footer_bg_base_color', '#000000' );
	$css .= " --theme-customizer-footer-bg-base-color: {$footer_bg_base_color};";

	// Footer Border Style
	$footer_border_style = saykoai_theme_mod( 'footer_border_style', 'none' );
	$css .= " --theme-customizer-footer-border-style: {$footer_border_style};";

	// Footer Border Width (responsive spacing JSON → shorthand lengths)
	$footer_border_width_default = wp_json_encode(
		array(
			'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
			'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
			'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
			'_is_responsive' => true,
		)
	);
	$footer_border_width = saykoai_theme_mod( 'footer_border_width', $footer_border_width_default );

	if ( $footer_border_width ) {
		$border_data = is_string( $footer_border_width ) ? json_decode( $footer_border_width, true ) : $footer_border_width;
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
						$css .= " --theme-customizer-footer-border-width-top: {$top}{$u};";
						$css .= " --theme-customizer-footer-border-width-right: {$right}{$u};";
						$css .= " --theme-customizer-footer-border-width-bottom: {$bottom}{$u};";
						$css .= " --theme-customizer-footer-border-width-left: {$left}{$u};";
					}
					$css .= " --theme-customizer-footer-border-width{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$css .= " --theme-customizer-footer-border-width{$suffix}: 0;";
				}
			}
		} else {
			$css .= ' --theme-customizer-footer-border-width: 0;';
			$css .= ' --theme-customizer-footer-border-width-tablet: 0;';
			$css .= ' --theme-customizer-footer-border-width-mobile: 0;';
			$css .= ' --theme-customizer-footer-border-width-top: 0;';
			$css .= ' --theme-customizer-footer-border-width-right: 0;';
			$css .= ' --theme-customizer-footer-border-width-bottom: 0;';
			$css .= ' --theme-customizer-footer-border-width-left: 0;';
		}
	} else {
		$css .= ' --theme-customizer-footer-border-width: 0;';
		$css .= ' --theme-customizer-footer-border-width-tablet: 0;';
		$css .= ' --theme-customizer-footer-border-width-mobile: 0;';
		$css .= ' --theme-customizer-footer-border-width-top: 0;';
		$css .= ' --theme-customizer-footer-border-width-right: 0;';
		$css .= ' --theme-customizer-footer-border-width-bottom: 0;';
		$css .= ' --theme-customizer-footer-border-width-left: 0;';
	}

	// Footer Border Color
	$footer_border_color = saykoai_theme_mod( 'footer_border_color', '#e5e7eb' );
	$css .= " --theme-customizer-footer-border-color: {$footer_border_color};";

	return $css;
}
