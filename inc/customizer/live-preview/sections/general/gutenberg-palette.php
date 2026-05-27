<?php
/**
 * Dynamic CSS: Gutenberg/theme.json palette mapping
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate global palette CSS variables for Gutenberg
 *
 * @return string CSS for global palette variables (inner content of :root).
 */
function saykoai_dynamic_css_gutenberg_palette() {
	$css = '';

	if ( function_exists( 'saykoai_get_global_palette_colors' ) ) {
		$palette = saykoai_get_global_palette_colors();
		if ( is_array( $palette ) && ! empty( $palette ) ) {
			for ( $i = 0; $i < 8; $i++ ) {
				$idx = $i + 1;
				$val = isset( $palette[ $i ] ) ? $palette[ $i ] : '';
				if ( $val !== '' ) {
					$css .= ' --global-palette' . $idx . ': ' . $val . ';';
				}
			}
			$css .= ' --global-palette9: #ffffff;';
		}
	}

	return $css;
}
