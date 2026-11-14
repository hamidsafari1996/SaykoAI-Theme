<?php
/**
 * Dynamic CSS: Breadcrumbs (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate breadcrumbs CSS variables
 *
 * @return string CSS for breadcrumbs variables (inner content of :root).
 */
function saykoai_dynamic_css_breadcrumbs() {
	$css  = '';
	$mods = get_theme_mods();

	$breadcrumbs_text_color = saykoai_theme_mod( 'breadcrumbs_text_color', '#666666' );
	$css .= " --theme-customizer-breadcrumbs-text-color: {$breadcrumbs_text_color};";

	$breadcrumbs_text_hover_color = saykoai_theme_mod( 'breadcrumbs_text_hover_color', '#333333' );
	if ( ! isset( $mods['breadcrumbs_text_hover_color'] ) && isset( $mods['breadcrumbs_hover_color'] ) && is_string( $mods['breadcrumbs_hover_color'] ) && $mods['breadcrumbs_hover_color'] !== '' ) {
		$breadcrumbs_text_hover_color = $mods['breadcrumbs_hover_color'];
	}
	$css .= " --theme-customizer-breadcrumbs-text-hover-color: {$breadcrumbs_text_hover_color};";

	$breadcrumbs_separator_color = saykoai_theme_mod( 'breadcrumbs_separator_color', '#999999' );
	if ( ! isset( $mods['breadcrumbs_separator_color'] ) && isset( $mods['breadcrumbs_link_color'] ) && is_string( $mods['breadcrumbs_link_color'] ) && $mods['breadcrumbs_link_color'] !== '' ) {
		$breadcrumbs_separator_color = $mods['breadcrumbs_link_color'];
	}
	$css .= " --theme-customizer-breadcrumbs-separator-color: {$breadcrumbs_separator_color};";

	// Breadcrumbs Separator Icon
	$breadcrumb_separator_icon = saykoai_theme_mod( 'breadcrumb_separator_icon', '' );
	if ( $breadcrumb_separator_icon ) {
		$icon_data = is_array( $breadcrumb_separator_icon ) ? $breadcrumb_separator_icon : json_decode( $breadcrumb_separator_icon, true );
		if ( $icon_data && isset( $icon_data['selected'] ) ) {
			$css .= " --theme-customizer-breadcrumb-separator-icon: '{$icon_data['selected']}';";
		}
	} else {
		$css .= " --theme-customizer-breadcrumb-separator-icon: 'slash';";
	}

	return $css;
}
