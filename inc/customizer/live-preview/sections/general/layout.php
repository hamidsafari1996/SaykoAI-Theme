<?php
/**
 * Dynamic CSS: Layout (alongside inc/customizer/options/general/layout.php)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate layout CSS variables
 *
 * @return string CSS for layout variables (inner content of :root).
 */
function saykoai_dynamic_css_layout() {
	$css = '';

	$maximum_site_width = saykoai_theme_mod( 'maximum_site_width_responsive', '' );
	if ( empty( $maximum_site_width ) && isset( $GLOBALS['wp_customize'] ) ) {
		$customizer_setting = $GLOBALS['wp_customize']->get_setting( 'maximum_site_width_responsive' );
		if ( $customizer_setting ) {
			$maximum_site_width = $customizer_setting->value();
		}
	}
	if ( $maximum_site_width ) {
		$data = is_array( $maximum_site_width ) ? $maximum_site_width : json_decode( $maximum_site_width, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) && $data['_is_responsive'] ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );
			if ( $d === false ) { $d = 1290; }
			if ( $t === false ) { $t = 1024; }
			if ( $m === false ) { $m = 700; }
			$d_unit = saykoai_get_control_unit( 'maximum_site_width_responsive', 'px' );
			$css .= " --theme-customizer-container-max-width: {$d}{$d_unit};";
			$css .= " --theme-customizer-container-max-width-tablet: {$t}{$d_unit};";
			$css .= " --theme-customizer-container-max-width-mobile: {$m}{$d_unit};";
		} elseif ( $data && is_array( $data ) && ( isset( $data['desktop'] ) || isset( $data['tablet'] ) || isset( $data['mobile'] ) ) ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );
			if ( $d === false ) { $d = 1290; }
			if ( $t === false ) { $t = 1024; }
			if ( $m === false ) { $m = 700; }
			$d_unit = saykoai_get_control_unit( 'maximum_site_width_responsive', 'px' );
			$css .= " --theme-customizer-container-max-width: {$d}{$d_unit};";
			$css .= " --theme-customizer-container-max-width-tablet: {$t}{$d_unit};";
			$css .= " --theme-customizer-container-max-width-mobile: {$m}{$d_unit};";
		}
	} else {
		$css .= ' --theme-customizer-container-max-width: 1290px;';
		$css .= ' --theme-customizer-container-max-width-tablet: 1024px;';
		$css .= ' --theme-customizer-container-max-width-mobile: 700px;';
	}

	$content_area_spacing = saykoai_theme_mod( 'content_area_spacing_responsive', '' );
	if ( $content_area_spacing ) {
		$data = is_array( $content_area_spacing ) ? $content_area_spacing : json_decode( $content_area_spacing, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );
			if ( $d !== false ) {
				if ( $t === false ) { $t = $d; }
				if ( $m === false ) { $m = $d; }
				$d_unit = saykoai_extract_unit( $data, 'desktop', 'px' );
				$t_unit = saykoai_extract_unit( $data, 'tablet', $d_unit ?: 'px' );
				$m_unit = saykoai_extract_unit( $data, 'mobile', $d_unit ?: 'px' );
				$css .= " --theme-customizer-content-area-spacing: {$d}{$d_unit};";
				$css .= " --theme-customizer-content-area-spacing-tablet: {$t}{$t_unit};";
				$css .= " --theme-customizer-content-area-spacing-mobile: {$m}{$m_unit};";
			}
		}
	}

	$content_edge_spacing = saykoai_theme_mod( 'content_edge_spacing_responsive', '' );
	if ( $content_edge_spacing ) {
		$data = is_array( $content_edge_spacing ) ? $content_edge_spacing : json_decode( $content_edge_spacing, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );
			if ( $d !== false ) {
				if ( $t === false ) { $t = $d; }
				if ( $m === false ) { $m = $d; }
				$d_unit = saykoai_extract_unit( $data, 'desktop', 'vw' );
				$t_unit = saykoai_extract_unit( $data, 'tablet', $d_unit ?: 'vw' );
				$m_unit = saykoai_extract_unit( $data, 'mobile', $d_unit ?: 'vw' );
				$css .= " --theme-customizer-content-edge-spacing: {$d}{$d_unit};";
				$css .= " --theme-customizer-content-edge-spacing-tablet: {$t}{$t_unit};";
				$css .= " --theme-customizer-content-edge-spacing-mobile: {$m}{$m_unit};";
			}
		}
	}

	$narrow_container_max_width = saykoai_theme_mod( 'narrow_container_max_width_responsive', '' );
	if ( $narrow_container_max_width ) {
		$data = is_array( $narrow_container_max_width ) ? $narrow_container_max_width : json_decode( $narrow_container_max_width, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );
			if ( $d !== false ) {
				if ( $t === false ) { $t = $d; }
				if ( $m === false ) { $m = $d; }
				$d_unit = saykoai_get_control_unit( 'narrow_container_max_width_responsive', 'px' );
				$css .= " --theme-customizer-narrow-container-max-width: {$d}{$d_unit};";
				$css .= " --theme-customizer-narrow-container-max-width-tablet: {$t}{$d_unit};";
				$css .= " --theme-customizer-narrow-container-max-width-mobile: {$m}{$d_unit};";
			}
		}
	}

	$wide_alignment_offset = saykoai_theme_mod( 'wide_alignment_offset_responsive', '' );
	if ( $wide_alignment_offset ) {
		$data = is_array( $wide_alignment_offset ) ? $wide_alignment_offset : json_decode( $wide_alignment_offset, true );
		if ( $data && is_array( $data ) && isset( $data['_is_responsive'] ) ) {
			$d = saykoai_extract_number( $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile'] ?? null );
			if ( $d !== false ) {
				if ( $t === false ) { $t = $d; }
				if ( $m === false ) { $m = $d; }
				$d_unit = saykoai_get_control_unit( 'wide_alignment_offset_responsive', 'px' );
				$css .= " --theme-customizer-wide-alignment-offset: {$d}{$d_unit};";
				$css .= " --theme-customizer-wide-alignment-offset-tablet: {$t}{$d_unit};";
				$css .= " --theme-customizer-wide-alignment-offset-mobile: {$m}{$d_unit};";
			}
		}
	}

	$css .= ' --wp--style--global--content-size: var(--theme-customizer-narrow-container-max-width, 678px);';
	$css .= ' --wp--style--global--wide-size: var(--theme-customizer-container-max-width, 1290px);';

	return $css;
}
