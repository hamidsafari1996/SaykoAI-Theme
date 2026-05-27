<?php
/**
 * Dynamic CSS: 404 Page (alongside inc/customizer/options/post-types/error-404.php)
 *
 * The 404 section currently uses template selection only (error_404_template_id).
 * No styling CSS variables are output. This file is a placeholder for future 404 styling.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate 404 page CSS variables
 *
 * @return string CSS for 404 page variables (inner content of :root).
 */
function saykoai_dynamic_css_error_404() {
	$css = '';

	// Placeholder: 404 customizer has template selection (error_404_template_id)
	// but no styling variables. Add 404-specific CSS variables here when added.
	// Example: $css .= " --theme-customizer-error-404-title-color: " . get_theme_mod('error_404_title_color', '#1f2937') . ";";

	return $css;
}
