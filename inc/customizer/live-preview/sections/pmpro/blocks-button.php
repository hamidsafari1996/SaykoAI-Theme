<?php
/**
 * Dynamic CSS: PMPro Blocks Button (Submit & Cancel)
 * Alongside inc/customizer/options/PMPro/blocks.php (Button tab)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Blocks Button CSS
 *
 * @return string CSS for PMPro Blocks Button variables.
 */
function saykoai_dynamic_css_pmpro_blocks_button() {
	$css = '';

	$pmpro_btn_vars = array(
		'btn'    => array(
			'prefix'     => 'pmpro-blocks-btn',
			'mod_prefix' => 'pmpro_blocks_btn',
		),
		'cancel' => array(
			'prefix'     => 'pmpro-blocks-cancel-btn',
			'mod_prefix' => 'pmpro_blocks_cancel_btn',
		),
	);

	$defaults = array(
		'btn'    => array( 'bg' => '#0073aa', 'bg_hover' => '#005a87', 'text' => '#ffffff', 'border' => '#0073aa' ),
		'cancel' => array( 'bg' => '#f3f4f6', 'bg_hover' => '#e5e7eb', 'text' => '#374151', 'border' => '#d1d5db' ),
	);

	foreach ( $pmpro_btn_vars as $key => $conf ) {
		$pf = $conf['prefix'];
		$mp = $conf['mod_prefix'];
		$df = $defaults[ $key ];

		$bg = get_theme_mod( $mp . '_background', $df['bg'] );
		$css .= "\n:root { --{$pf}-background: {$bg}; }";

		$bg_hover = get_theme_mod( $mp . '_background_hover', $df['bg_hover'] );
		$css .= "\n:root { --{$pf}-background-hover: {$bg_hover}; }";

		$text = get_theme_mod( $mp . '_text_color', $df['text'] );
		$css .= "\n:root { --{$pf}-text-color: {$text}; }";

		$bs = get_theme_mod( $mp . '_border_style', 'solid' );
		$css .= "\n:root { --{$pf}-border-style: {$bs}; }";

		$bc = get_theme_mod( $mp . '_border_color', $df['border'] );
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
	}

	return $css;
}
