<?php
/**
 * Dynamic CSS: PMPro Success Tag
 * Alongside inc/customizer/options/PMPro/blocks.php (Success Tag)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Success Tag CSS
 *
 * @return string CSS for PMPro Success Tag variables.
 */
function saykoai_dynamic_css_pmpro_success_tag() {
	$css = '';

	$tag_success_bg = get_theme_mod( 'pmpro_tag_success_background', '#d4edda' );
	if ( $tag_success_bg ) {
		$css .= "\n:root { --pmpro-tag-success-background: {$tag_success_bg}; }";
	}

	$tag_success_border_style = get_theme_mod( 'pmpro_tag_success_border_style', 'solid' );
	$css .= "\n:root { --pmpro-tag-success-border-style: {$tag_success_border_style}; }";

	$tag_success_bw = get_theme_mod( 'pmpro_tag_success_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $tag_success_bw ) {
		$bd = is_string( $tag_success_bw ) ? json_decode( $tag_success_bw, true ) : $tag_success_bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $bd[ $dev ] ) ) {
					$d   = $bd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-tag-success-border-width' : "--pmpro-tag-success-border-width-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$tag_success_border_color = get_theme_mod( 'pmpro_tag_success_border_color', '#c3e6cb' );
	$css .= "\n:root { --pmpro-tag-success-border-color: {$tag_success_border_color}; }";

	$tag_success_br = get_theme_mod( 'pmpro_tag_success_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $tag_success_br ) {
		$br = is_string( $tag_success_br ) ? json_decode( $tag_success_br, true ) : $tag_success_br;
		if ( $br && is_array( $br ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $br[ $dev ] ) ) {
					$d   = $br[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-tag-success-border-radius' : "--pmpro-tag-success-border-radius-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$tag_success_text_color = get_theme_mod( 'pmpro_tag_success_text_color', '#155724' );
	if ( $tag_success_text_color ) {
		$css .= "\n:root { --pmpro-tag-success-text-color: {$tag_success_text_color}; }";
	}

	return $css;
}
