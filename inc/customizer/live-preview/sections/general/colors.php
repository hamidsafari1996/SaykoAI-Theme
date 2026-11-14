<?php
/**
 * Dynamic CSS: Colors (alongside inc/customizer/options/general/colors.php)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate colors CSS variables
 *
 * @return string CSS for color variables (inner content of :root).
 */
function saykoai_dynamic_css_colors() {
	$css = '';

	for ( $i = 1; $i <= 8; $i++ ) {
		$palette_color = saykoai_theme_mod( 'global_palette_' . $i, '#000000' );
		$css .= " --theme-customizer-global-palette-{$i}: {$palette_color};";
	}
	$css .= ' --theme-customizer-global-palette-9: #ffffff;';

	$base_text_color = saykoai_theme_mod( 'base_text_color', '#3A4F66' );
	$css .= " --theme-customizer-base-text-color: {$base_text_color};";

	$links_color = saykoai_theme_mod( 'links_color', '#0073aa' );
	$css .= " --theme-customizer-links-color: {$links_color};";

	$links_hover_color = saykoai_theme_mod( 'links_hover_color', '#005177' );
	$css .= " --theme-customizer-links-hover-color: {$links_hover_color};";

	$text_selection_color = saykoai_theme_mod( 'text_selection_color', '#0073aa' );
	$css .= " --theme-customizer-text-selection-color: {$text_selection_color};";

	$borders_color = saykoai_theme_mod( 'borders_color', '#e1e5e9' );
	$css .= " --theme-customizer-borders-color: {$borders_color};";

	$h1_color = saykoai_theme_mod( 'h1_color', '#192a3d' );
	$css .= " --theme-customizer-h1-color: {$h1_color};";
	$h2_color = saykoai_theme_mod( 'h2_color', '#192a3d' );
	$css .= " --theme-customizer-h2-color: {$h2_color};";
	$h3_color = saykoai_theme_mod( 'h3_color', '#192a3d' );
	$css .= " --theme-customizer-h3-color: {$h3_color};";
	$h4_color = saykoai_theme_mod( 'h4_color', '#192a3d' );
	$css .= " --theme-customizer-h4-color: {$h4_color};";
	$h5_color = saykoai_theme_mod( 'h5_color', '#192a3d' );
	$css .= " --theme-customizer-h5-color: {$h5_color};";
	$h6_color = saykoai_theme_mod( 'h6_color', '#192a3d' );
	$css .= " --theme-customizer-h6-color: {$h6_color};";

	$site_background = saykoai_theme_mod( 'site_background', '#ffffff' );
	$site_bg_type = 'solid';
	if ( filter_var( $site_background, FILTER_VALIDATE_URL ) || ( strpos( $site_background, 'url(' ) !== false ) ) {
		$site_bg_type = 'image';
	} elseif ( strpos( $site_background, 'gradient' ) !== false ) {
		$site_bg_type = 'gradient';
	}
	$css .= " --theme-customizer-site-bg-type: {$site_bg_type};";
	$css .= " body.site-bg-{$site_bg_type} { }";
	if ( $site_bg_type === 'image' ) {
		$css .= " --theme-customizer-site-background-image: {$site_background};";
		$css .= ' --theme-customizer-site-background: transparent;';
	} elseif ( $site_bg_type === 'gradient' ) {
		$css .= " --theme-customizer-site-background-gradient: {$site_background};";
		$css .= ' --theme-customizer-site-background: transparent;';
	} else {
		$css .= " --theme-customizer-site-background: {$site_background};";
	}

	$site_background_repeat = saykoai_theme_mod( 'site_background_repeat', 'no-repeat' );
	$css .= " --theme-customizer-site-background-repeat: {$site_background_repeat};";
	$site_background_size = saykoai_theme_mod( 'site_background_size', 'cover' );
	$css .= " --theme-customizer-site-background-size: {$site_background_size};";
	$site_background_attachment = saykoai_theme_mod( 'site_background_attachment', 'scroll' );
	$css .= " --theme-customizer-site-background-attachment: {$site_background_attachment};";
	$site_background_overlay_enabled = saykoai_theme_mod( 'site_background_overlay_enabled', false );
	$css .= ' --theme-customizer-site-background-overlay-enabled: ' . ( $site_background_overlay_enabled ? '1' : '0' ) . ';';
	$site_background_overlay_color = saykoai_theme_mod( 'site_background_overlay_color', 'rgba(0,0,0,0.4)' );
	$css .= " --theme-customizer-site-background-overlay-color: {$site_background_overlay_color};";
	$site_background_base_color = saykoai_theme_mod( 'site_background_base_color', '#000000' );
	$css .= " --theme-customizer-site-background-base-color: {$site_background_base_color};";

	return $css;
}
