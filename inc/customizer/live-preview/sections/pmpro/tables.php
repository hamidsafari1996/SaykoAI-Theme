<?php
/**
 * Dynamic CSS: PMPro Tables
 * Alongside inc/customizer/options/PMPro/blocks.php (Tables tab)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Tables CSS
 *
 * @return string CSS for PMPro Tables variables.
 */
function saykoai_dynamic_css_pmpro_tables() {
	$css = '';

	$table_bg = get_theme_mod( 'pmpro_table_background', '#ffffff' );
	if ( $table_bg ) {
		$css .= "\n:root { --pmpro-table-background: {$table_bg}; }";
	}

	$table_text_color = get_theme_mod( 'pmpro_table_text_color', '#333333' );
	if ( $table_text_color ) {
		$css .= "\n:root { --pmpro-table-text-color: {$table_text_color}; }";
	}

	$table_link_color = get_theme_mod( 'pmpro_table_link_color', '#0073aa' );
	if ( $table_link_color ) {
		$css .= "\n:root { --pmpro-table-link-color: {$table_link_color}; }";
	}

	return $css;
}
