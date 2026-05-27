<?php
/**
 * Dynamic CSS: PMPro Membership Login Page
 * Alongside inc/customizer/options/PMPro/blocks.php (Membership Login Page tab)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Membership Login Page CSS
 *
 * @return string CSS for PMPro Login Page variables.
 */
function saykoai_dynamic_css_pmpro_membership_login_page() {
	$css = '';

	// Justify-content for .login-username label
	$username_label_justify = get_theme_mod( 'pmpro_login_username_label_justify_content', json_encode( array( 'selected' => 'left' ) ) );
	if ( $username_label_justify ) {
		$justify_data = is_string( $username_label_justify ) ? json_decode( $username_label_justify, true ) : $username_label_justify;
		$justify      = isset( $justify_data['selected'] ) ? $justify_data['selected'] : 'left';
		$justify      = $justify === 'left' ? 'flex-start' : ( $justify === 'right' ? 'flex-end' : $justify );
		$css .= "\n.wp-block-pmpro-login-form .login-username label { justify-content: {$justify} !important; }";
	}

	// Justify-content for .login-remember
	$remember_justify = get_theme_mod( 'pmpro_login_remember_justify_content', json_encode( array( 'selected' => 'left' ) ) );
	if ( $remember_justify ) {
		$justify_data = is_string( $remember_justify ) ? json_decode( $remember_justify, true ) : $remember_justify;
		$justify      = isset( $justify_data['selected'] ) ? $justify_data['selected'] : 'left';
		$justify      = $justify === 'left' ? 'flex-start' : ( $justify === 'right' ? 'flex-end' : $justify );
		$css .= "\n.wp-block-pmpro-login-form .login-remember { justify-content: {$justify} !important; }";
	}

	// Text-align for .pmpro_actions_nav
	$actions_nav_text_align = get_theme_mod( 'pmpro_actions_nav_text_align', json_encode( array( 'selected' => 'left' ) ) );
	if ( $actions_nav_text_align ) {
		$align_data = is_string( $actions_nav_text_align ) ? json_decode( $actions_nav_text_align, true ) : $actions_nav_text_align;
		$align      = isset( $align_data['selected'] ) ? $align_data['selected'] : 'left';
		$css .= "\n:root { --pmpro-actions-nav-text-align: {$align}; }";
	}

	// Text-align for .login-submit
	$login_submit_text_align = get_theme_mod( 'pmpro_login_submit_text_align', json_encode( array( 'selected' => 'left' ) ) );
	if ( $login_submit_text_align ) {
		$align_data = is_string( $login_submit_text_align ) ? json_decode( $login_submit_text_align, true ) : $login_submit_text_align;
		$align      = isset( $align_data['selected'] ) ? $align_data['selected'] : 'left';
		$css .= "\n:root { --pmpro-login-submit-text-align: {$align}; }";
	}

	// Login Card (Design Tab)
	$login_card_bg = get_theme_mod( 'pmpro_login_card_background', '#ffffff' );
	if ( $login_card_bg ) {
		$css .= "\n:root { --pmpro-login-card-background: {$login_card_bg}; }";
	}

	$login_card_border_style = get_theme_mod( 'pmpro_login_card_border_style', 'none' );
	$css .= "\n:root { --pmpro-login-card-border-style: {$login_card_border_style}; }";

	$login_card_bw = get_theme_mod( 'pmpro_login_card_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $login_card_bw ) {
		$bd = is_string( $login_card_bw ) ? json_decode( $login_card_bw, true ) : $login_card_bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $bd[ $dev ] ) ) {
					$d = $bd[ $dev ];
					$u = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-card-border-width' : "--pmpro-login-card-border-width-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$login_card_border_color = get_theme_mod( 'pmpro_login_card_border_color', '#e5e7eb' );
	$css .= "\n:root { --pmpro-login-card-border-color: {$login_card_border_color}; }";

	$login_card_br = get_theme_mod( 'pmpro_login_card_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => true ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => true ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );
	if ( $login_card_br ) {
		$brd = is_string( $login_card_br ) ? json_decode( $login_card_br, true ) : $login_card_br;
		if ( $brd && is_array( $brd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $brd[ $dev ] ) ) {
					$d   = $brd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-card-border-radius' : "--pmpro-login-card-border-radius-{$dev}";
					$val = ! empty( $d['linked'] ) && $d['linked'] ? ( $d['top'] ?? 0 ) . $u : "{$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}";
					$css .= "\n:root { {$var}: {$val}; }";
				}
			}
		}
	}

	$login_card_padding = get_theme_mod( 'pmpro_login_card_padding', json_encode( array(
		'desktop'        => array( 'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px', 'linked' => true ),
		'tablet'         => array( 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px', 'linked' => true ),
		'mobile'         => array( 'top' => 16, 'right' => 16, 'bottom' => 16, 'left' => 16, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );
	if ( $login_card_padding ) {
		$pd = is_string( $login_card_padding ) ? json_decode( $login_card_padding, true ) : $login_card_padding;
		if ( $pd && is_array( $pd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $pd[ $dev ] ) ) {
					$d   = $pd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-card-padding' : "--pmpro-login-card-padding-{$dev}";
					$val = ! empty( $d['linked'] ) && $d['linked'] ? ( $d['top'] ?? 24 ) . $u : "{$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}";
					$css .= "\n:root { {$var}: {$val}; }";
				}
			}
		}
	}

	$login_card_margin = get_theme_mod( 'pmpro_login_card_margin', json_encode( array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => true ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => true ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );
	if ( $login_card_margin ) {
		$mg = is_string( $login_card_margin ) ? json_decode( $login_card_margin, true ) : $login_card_margin;
		if ( $mg && is_array( $mg ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $mg[ $dev ] ) ) {
					$d   = $mg[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-card-margin' : "--pmpro-login-card-margin-{$dev}";
					$val = ! empty( $d['linked'] ) && $d['linked'] ? ( $d['top'] ?? 0 ) . $u : "{$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}";
					$css .= "\n:root { {$var}: {$val}; }";
				}
			}
		}
	}

	// Label colors
	$username_label_color = get_theme_mod( 'pmpro_login_username_label_color', '#333333' );
	$css .= "\n:root { --pmpro-login-username-label-color: {$username_label_color}; }";

	$password_label_color = get_theme_mod( 'pmpro_login_password_label_color', '#333333' );
	$css .= "\n:root { --pmpro-login-password-label-color: {$password_label_color}; }";

	$remember_label_color = get_theme_mod( 'pmpro_login_remember_label_color', '#333333' );
	$css .= "\n:root { --pmpro-login-remember-label-color: {$remember_label_color}; }";

	$password_toggle_color = get_theme_mod( 'pmpro_login_password_toggle_color', '#666666' );
	$css .= "\n:root { --pmpro-login-password-toggle-color: {$password_toggle_color}; }";

	$actions_nav_link_color = get_theme_mod( 'pmpro_actions_nav_link_color', '#0073aa' );
	$css .= "\n:root { --pmpro-actions-nav-link-color: {$actions_nav_link_color}; }";

	// Input field styles
	$input_bg = get_theme_mod( 'pmpro_login_input_bg_color', '#ffffff' );
	$css .= "\n:root { --pmpro-login-input-bg-color: {$input_bg}; }";

	$input_border_style = get_theme_mod( 'pmpro_login_input_border_style', 'solid' );
	$css .= "\n:root { --pmpro-login-input-border-style: {$input_border_style}; }";

	$input_bw = get_theme_mod( 'pmpro_login_input_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $input_bw ) {
		$bd = is_string( $input_bw ) ? json_decode( $input_bw, true ) : $input_bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $bd[ $dev ] ) ) {
					$d   = $bd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-input-border-width' : "--pmpro-login-input-border-width-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$input_border_color = get_theme_mod( 'pmpro_login_input_border_color', '#d1d5db' );
	$css .= "\n:root { --pmpro-login-input-border-color: {$input_border_color}; }";

	$input_br = get_theme_mod( 'pmpro_login_input_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'linked' => true ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'linked' => true ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );
	if ( $input_br ) {
		$brd = is_string( $input_br ) ? json_decode( $input_br, true ) : $input_br;
		if ( $brd && is_array( $brd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $brd[ $dev ] ) ) {
					$d   = $brd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-input-border-radius' : "--pmpro-login-input-border-radius-{$dev}";
					$val = ! empty( $d['linked'] ) && $d['linked'] ? ( $d['top'] ?? 4 ) . $u : "{$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}";
					$css .= "\n:root { {$var}: {$val}; }";
				}
			}
		}
	}

	$input_text_color = get_theme_mod( 'pmpro_login_input_text_color', '#333333' );
	$css .= "\n:root { --pmpro-login-input-text-color: {$input_text_color}; }";

	// Submit button styles
	$submit_bg = get_theme_mod( 'pmpro_login_submit_bg_color', '#0073aa' );
	$css .= "\n:root { --pmpro-login-submit-bg-color: {$submit_bg}; }";

	$submit_text_color = get_theme_mod( 'pmpro_login_submit_text_color', '#ffffff' );
	$css .= "\n:root { --pmpro-login-submit-text-color: {$submit_text_color}; }";

	$submit_border_style = get_theme_mod( 'pmpro_login_submit_border_style', 'solid' );
	$css .= "\n:root { --pmpro-login-submit-border-style: {$submit_border_style}; }";

	$submit_bw = get_theme_mod( 'pmpro_login_submit_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $submit_bw ) {
		$bd = is_string( $submit_bw ) ? json_decode( $submit_bw, true ) : $submit_bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $bd[ $dev ] ) ) {
					$d   = $bd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-submit-border-width' : "--pmpro-login-submit-border-width-{$dev}";
					$css .= "\n:root { {$var}: {$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}; }";
				}
			}
		}
	}

	$submit_border_color = get_theme_mod( 'pmpro_login_submit_border_color', '#0073aa' );
	$css .= "\n:root { --pmpro-login-submit-border-color: {$submit_border_color}; }";

	$submit_br = get_theme_mod( 'pmpro_login_submit_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'linked' => true ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'linked' => true ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );
	if ( $submit_br ) {
		$brd = is_string( $submit_br ) ? json_decode( $submit_br, true ) : $submit_br;
		if ( $brd && is_array( $brd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $brd[ $dev ] ) ) {
					$d   = $brd[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$var = $dev === 'desktop' ? '--pmpro-login-submit-border-radius' : "--pmpro-login-submit-border-radius-{$dev}";
					$val = ! empty( $d['linked'] ) && $d['linked'] ? ( $d['top'] ?? 4 ) . $u : "{$d['top']}{$u} {$d['right']}{$u} {$d['bottom']}{$u} {$d['left']}{$u}";
					$css .= "\n:root { {$var}: {$val}; }";
				}
			}
		}
	}

	$submit_padding = get_theme_mod( 'pmpro_login_submit_padding', json_encode( array(
		'desktop'        => array( 'top' => 10, 'right' => 20, 'bottom' => 10, 'left' => 20, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 10, 'right' => 20, 'bottom' => 10, 'left' => 20, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 10, 'right' => 20, 'bottom' => 10, 'left' => 20, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $submit_padding ) {
		$pad = is_string( $submit_padding ) ? json_decode( $submit_padding, true ) : $submit_padding;
		if ( $pad && is_array( $pad ) ) {
			$keys = array( 'top', 'right', 'bottom', 'left' );
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $pad[ $dev ] ) ) {
					$d   = $pad[ $dev ];
					$u   = $d['unit'] ?? 'px';
					$suffix = $dev === 'desktop' ? '' : "-{$dev}";
					foreach ( $keys as $k ) {
						$v = $d[ $k ] ?? 0;
						$css .= "\n:root { --pmpro-login-submit-padding-{$k}{$suffix}: {$v}{$u}; }";
					}
				}
			}
		}
	}

	$submit_margin = get_theme_mod( 'pmpro_login_submit_margin', json_encode( array(
		'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $submit_margin ) {
		$mar = is_string( $submit_margin ) ? json_decode( $submit_margin, true ) : $submit_margin;
		if ( $mar && is_array( $mar ) ) {
			$keys = array( 'top', 'right', 'bottom', 'left' );
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $mar[ $dev ] ) ) {
					$d     = $mar[ $dev ];
					$u     = $d['unit'] ?? 'px';
					$suffix = $dev === 'desktop' ? '' : "-{$dev}";
					foreach ( $keys as $k ) {
						$v = $d[ $k ] ?? 0;
						$css .= "\n:root { --pmpro-login-submit-margin-{$k}{$suffix}: {$v}{$u}; }";
					}
				}
			}
		}
	}

	$submit_width = get_theme_mod( 'pmpro_login_submit_width', json_encode( array( 'selected' => '100%' ) ) );
	if ( $submit_width ) {
		$width_data = is_string( $submit_width ) ? json_decode( $submit_width, true ) : $submit_width;
		$width      = isset( $width_data['selected'] ) ? $width_data['selected'] : '100%';
		$css .= "\n:root { --pmpro-login-submit-width: {$width}; }";
	}

	return $css;
}
