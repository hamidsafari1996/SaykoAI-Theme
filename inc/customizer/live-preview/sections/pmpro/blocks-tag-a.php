<?php
/**
 * Dynamic CSS: PMPro Blocks Tag A (.pmpro_card_action>a, .pmpro_actions_nav-right>a)
 * Alongside inc/customizer/options/PMPro/blocks.php (Tag A tab)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Blocks Tag A CSS
 *
 * @return string CSS for PMPro Blocks Tag A variables.
 */
function saykoai_dynamic_css_pmpro_blocks_tag_a() {
	$css = '';

	$pf = 'pmpro-blocks-tag-a';
	$mp = 'pmpro_blocks_tag_a';

	$bg = get_theme_mod( $mp . '_background', '#0073aa' );
	$css .= "\n:root { --{$pf}-background: {$bg}; }";

	$bg_hover = get_theme_mod( $mp . '_background_hover', '#005a87' );
	$css .= "\n:root { --{$pf}-background-hover: {$bg_hover}; }";

	$text = get_theme_mod( $mp . '_text_color', '#ffffff' );
	$css .= "\n:root { --{$pf}-text-color: {$text}; }";

	$bs = get_theme_mod( $mp . '_border_style', 'solid' );
	$css .= "\n:root { --{$pf}-border-style: {$bs}; }";

	$bc = get_theme_mod( $mp . '_border_color', '#0073aa' );
	$css .= "\n:root { --{$pf}-border-color: {$bc}; }";

	$bw_default = array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	);
	$bw = get_theme_mod( $mp . '_border_width', json_encode( $bw_default ) );
	if ( $bw ) {
		$bd = is_string( $bw ) ? json_decode( $bw, true ) : $bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $bd[ $dev ] ) ) {
					$d   = $bd[ $dev ];
					$u   = isset( $d['unit'] ) ? $d['unit'] : 'px';
					$var = $dev === 'desktop' ? "--{$pf}-border-width" : "--{$pf}-border-width-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$br_default = array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	);
	$br = get_theme_mod( $mp . '_border_radius', json_encode( $br_default ) );
	if ( $br ) {
		$brd = is_string( $br ) ? json_decode( $br, true ) : $br;
		if ( $brd && is_array( $brd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $brd[ $dev ] ) ) {
					$d   = $brd[ $dev ];
					$u   = isset( $d['unit'] ) ? $d['unit'] : 'px';
					$var = $dev === 'desktop' ? "--{$pf}-border-radius" : "--{$pf}-border-radius-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$pd_default = array(
		'desktop'        => array( 'top' => 12, 'right' => 20, 'bottom' => 12, 'left' => 20, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 10, 'right' => 18, 'bottom' => 10, 'left' => 18, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 10, 'right' => 16, 'bottom' => 10, 'left' => 16, 'unit' => 'px' ),
		'_is_responsive' => true,
	);
	$pd = get_theme_mod( $mp . '_padding', json_encode( $pd_default ) );
	if ( $pd ) {
		$pdd = is_string( $pd ) ? json_decode( $pd, true ) : $pd;
		if ( $pdd && is_array( $pdd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $pdd[ $dev ] ) ) {
					$d   = $pdd[ $dev ];
					$u   = isset( $d['unit'] ) ? $d['unit'] : 'px';
					$var = $dev === 'desktop' ? "--{$pf}-padding" : "--{$pf}-padding-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$mg_default = array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	);
	$mg = get_theme_mod( $mp . '_margin', json_encode( $mg_default ) );
	if ( $mg ) {
		$mgd = is_string( $mg ) ? json_decode( $mg, true ) : $mg;
		if ( $mgd && is_array( $mgd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $mgd[ $dev ] ) ) {
					$d   = $mgd[ $dev ];
					$u   = isset( $d['unit'] ) ? $d['unit'] : 'px';
					$var = $dev === 'desktop' ? "--{$pf}-margin" : "--{$pf}-margin-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	return $css;
}
