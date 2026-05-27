<?php
/**
 * Dynamic CSS: Cursor (alongside inc/customizer/options/general/cursor.php)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate cursor CSS variables
 *
 * @return string CSS for cursor variables (inner content of :root).
 */
function saykoai_dynamic_css_cursor() {
	$css = '';

	$cursor_style = get_theme_mod( 'cursor_style', 'default' );
	$css .= ' --theme-customizer-cursor-style: ' . esc_attr( $cursor_style ) . ';';

	$normal_url = '';
	$click_url  = '';
	$normal_id  = get_theme_mod( 'cursor_image_normal', 0 );
	$click_id   = get_theme_mod( 'cursor_image_click', 0 );
	if ( $normal_id ) {
		$normal_url = wp_get_attachment_image_url( $normal_id, 'full' );
		if ( $normal_url ) {
			$css .= ' --theme-customizer-cursor-url-normal: url(' . esc_url( $normal_url ) . ');';
		}
	}
	if ( $click_id ) {
		$click_url = wp_get_attachment_image_url( $click_id, 'full' );
		if ( $click_url ) {
			$css .= ' --theme-customizer-cursor-url-click: url(' . esc_url( $click_url ) . ');';
		}
	}
	if ( ! $normal_url ) {
		$css .= ' --theme-customizer-cursor-url-normal: none;';
	}
	if ( ! $click_url ) {
		$css .= ' --theme-customizer-cursor-url-click: none;';
	}

	$dot_color = get_theme_mod( 'cursor_dot_circle_color', '#333333' );
	$css .= ' --theme-customizer-cursor-dot-color: ' . saykoai_sanitize_color( $dot_color ) . ';';

	// Responsive size for dot / circle (use desktop value for base size).
	$size_raw = get_theme_mod(
		'cursor_dot_circle_size',
		wp_json_encode(
			array(
				'desktop'        => 24,
				'tablet'         => 24,
				'mobile'         => 20,
				'_is_responsive' => true,
			)
		)
	);

	$size_data   = is_string( $size_raw ) ? json_decode( $size_raw, true ) : $size_raw;
	$desktop_size = 24;

	if ( is_array( $size_data ) && isset( $size_data['desktop'] ) ) {
		$extracted = saykoai_extract_number( $size_data['desktop'] );
		if ( false !== $extracted ) {
			$desktop_size = (int) $extracted;
		}
	}

	if ( $desktop_size < 4 ) {
		$desktop_size = 4;
	}

	// Base dot size and outer circle diameter.
	$css .= ' --theme-customizer-cursor-dot-size: ' . $desktop_size . 'px;';
	$css .= ' --theme-customizer-cursor-circle-size: ' . max( $desktop_size * 3, $desktop_size + 12 ) . 'px;';

	// Vertical offset for the "Small dot above cursor" style (use desktop value from responsive slider).
	$offset_raw = get_theme_mod(
		'cursor_dot_above_offset',
		wp_json_encode(
			array(
				'desktop'        => -12,
				'tablet'         => -12,
				'mobile'         => -12,
				'_is_responsive' => true,
			)
		)
	);

	$offset_data    = is_string( $offset_raw ) ? json_decode( $offset_raw, true ) : $offset_raw;
	$desktop_offset = -12;

	if ( is_array( $offset_data ) && isset( $offset_data['desktop'] ) ) {
		$extracted = saykoai_extract_number( $offset_data['desktop'] );
		if ( false !== $extracted ) {
			$desktop_offset = (int) $extracted;
		}
	}

	if ( $desktop_offset < -100 ) {
		$desktop_offset = -100;
	} elseif ( $desktop_offset > 100 ) {
		$desktop_offset = 100;
	}

	$css .= ' --theme-customizer-cursor-dot-above-offset: ' . $desktop_offset . 'px;';

	return $css;
}
