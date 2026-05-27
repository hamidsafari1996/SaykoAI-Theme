<?php
/**
 * Dynamic CSS: PMPro Blocks General
 * Alongside inc/customizer/options/PMPro/blocks.php (General tab)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Blocks General CSS
 *
 * @return string CSS for PMPro Blocks General variables.
 */
function saykoai_dynamic_css_pmpro_blocks_general() {
	$css = '';

	$blocks_bg = get_theme_mod( 'pmpro_blocks_general_background', '#ffffff' );
	if ( $blocks_bg ) {
		$css .= "\n:root { --pmpro-blocks-general-background: {$blocks_bg}; }";
	}

	$blocks_border_style = get_theme_mod( 'pmpro_blocks_general_border_style', 'none' );
	$css .= "\n:root { --pmpro-blocks-general-border-style: {$blocks_border_style}; }";

	$blocks_bw = get_theme_mod( 'pmpro_blocks_general_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $blocks_bw ) {
		$bd = is_string( $blocks_bw ) ? json_decode( $blocks_bw, true ) : $blocks_bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $bd[ $dev ] ) ) {
					$d   = $bd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-blocks-general-border-width' : "--pmpro-blocks-general-border-width-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$blocks_border_color = get_theme_mod( 'pmpro_blocks_general_border_color', '#e5e7eb' );
	$css .= "\n:root { --pmpro-blocks-general-border-color: {$blocks_border_color}; }";

	$blocks_br = get_theme_mod( 'pmpro_blocks_general_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $blocks_br ) {
		$br = is_string( $blocks_br ) ? json_decode( $blocks_br, true ) : $blocks_br;
		if ( $br && is_array( $br ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $br[ $dev ] ) ) {
					$d   = $br[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-blocks-general-border-radius' : "--pmpro-blocks-general-border-radius-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$blocks_padding = get_theme_mod( 'pmpro_blocks_general_padding', json_encode( array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $blocks_padding ) {
		$pd = is_string( $blocks_padding ) ? json_decode( $blocks_padding, true ) : $blocks_padding;
		if ( $pd && is_array( $pd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $pd[ $dev ] ) ) {
					$d   = $pd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-blocks-general-padding' : "--pmpro-blocks-general-padding-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$blocks_margin = get_theme_mod( 'pmpro_blocks_general_margin', json_encode( array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $blocks_margin ) {
		$mg = is_string( $blocks_margin ) ? json_decode( $blocks_margin, true ) : $blocks_margin;
		if ( $mg && is_array( $mg ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $mg[ $dev ] ) ) {
					$d   = $mg[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-blocks-general-margin' : "--pmpro-blocks-general-margin-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$blocks_box_shadow = get_theme_mod( 'pmpro_blocks_general_box_shadow', 'none' );
	if ( $blocks_box_shadow ) {
		$css .= "\n:root { --pmpro-blocks-general-box-shadow: {$blocks_box_shadow}; }";
	}

	$card_title_color = get_theme_mod( 'pmpro_blocks_card_title_color', '#1a202c' );
	if ( $card_title_color ) {
		$css .= "\n:root { --pmpro-blocks-card-title-color: {$card_title_color}; }";
	}

	$paragraph_color = get_theme_mod( 'pmpro_blocks_paragraph_color', '#4a5568' );
	if ( $paragraph_color ) {
		$css .= "\n:root { --pmpro-blocks-paragraph-color: {$paragraph_color}; }";
	}

	return $css;
}
