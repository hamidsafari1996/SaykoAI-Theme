<?php
/**
 * Dynamic CSS: PMPro General (Limit Popup)
 * Alongside inc/customizer/options/PMPro/general.php
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate PMPro Limit Popup CSS
 *
 * @return string CSS for PMPro Limit Popup.
 */
function saykoai_dynamic_css_pmpro_general() {
	$css = '';

	// Background
	$popup_bg = get_theme_mod( 'pmpro_limit_popup_background', '#ffffff' );
	if ( $popup_bg ) {
		$css .= "\n.saykoai-limit-modal-content { background: {$popup_bg} !important; }";
	}

	// Border Radius (responsive)
	$popup_border_radius = get_theme_mod( 'pmpro_limit_popup_border_radius', json_encode( array(
		'desktop'    => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px', 'linked' => true ),
		'tablet'     => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px', 'linked' => true ),
		'mobile'     => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );

	if ( $popup_border_radius ) {
		$radius_data = is_string( $popup_border_radius ) ? json_decode( $popup_border_radius, true ) : $popup_border_radius;
		if ( $radius_data && is_array( $radius_data ) ) {
			if ( isset( $radius_data['desktop'] ) && is_array( $radius_data['desktop'] ) ) {
				$d  = $radius_data['desktop'];
				$u  = $d['unit'] ?? 'px';
				$tl = $d['top'] ?? 8;
				$tr = $d['right'] ?? 8;
				$br = $d['bottom'] ?? 8;
				$bl = $d['left'] ?? 8;
				if ( ! empty( $d['linked'] ) && $d['linked'] ) {
					$css .= "\n.saykoai-limit-modal-content { border-radius: {$tl}{$u} !important; }";
				} else {
					$css .= "\n.saykoai-limit-modal-content { border-radius: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u} !important; }";
				}
			}
			if ( isset( $radius_data['tablet'] ) && is_array( $radius_data['tablet'] ) ) {
				$t  = $radius_data['tablet'];
				$u  = $t['unit'] ?? 'px';
				$tl = $t['top'] ?? 8;
				$tr = $t['right'] ?? 8;
				$br = $t['bottom'] ?? 8;
				$bl = $t['left'] ?? 8;
				if ( ! empty( $t['linked'] ) && $t['linked'] ) {
					$css .= "\n@media (max-width: 1024px) { .saykoai-limit-modal-content { border-radius: {$tl}{$u} !important; } }";
				} else {
					$css .= "\n@media (max-width: 1024px) { .saykoai-limit-modal-content { border-radius: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u} !important; } }";
				}
			}
			if ( isset( $radius_data['mobile'] ) && is_array( $radius_data['mobile'] ) ) {
				$m  = $radius_data['mobile'];
				$u  = $m['unit'] ?? 'px';
				$tl = $m['top'] ?? 8;
				$tr = $m['right'] ?? 8;
				$br = $m['bottom'] ?? 8;
				$bl = $m['left'] ?? 8;
				if ( ! empty( $m['linked'] ) && $m['linked'] ) {
					$css .= "\n@media (max-width: 640px) { .saykoai-limit-modal-content { border-radius: {$tl}{$u} !important; } }";
				} else {
					$css .= "\n@media (max-width: 640px) { .saykoai-limit-modal-content { border-radius: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u} !important; } }";
				}
			}
		}
	}

	// Padding (responsive)
	$popup_padding = get_theme_mod( 'pmpro_limit_popup_padding', json_encode( array(
		'desktop'         => array( 'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px', 'linked' => true ),
		'tablet'          => array( 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px', 'linked' => true ),
		'mobile'          => array( 'top' => 16, 'right' => 16, 'bottom' => 16, 'left' => 16, 'unit' => 'px', 'linked' => true ),
		'_is_responsive'  => true,
	) ) );

	if ( $popup_padding ) {
		$padding_data = is_string( $popup_padding ) ? json_decode( $popup_padding, true ) : $popup_padding;
		if ( $padding_data && is_array( $padding_data ) ) {
			if ( isset( $padding_data['desktop'] ) && is_array( $padding_data['desktop'] ) ) {
				$d    = $padding_data['desktop'];
				$u    = $d['unit'] ?? 'px';
				$top  = $d['top'] ?? 24;
				$right = $d['right'] ?? 24;
				$bottom = $d['bottom'] ?? 24;
				$left = $d['left'] ?? 24;
				if ( ! empty( $d['linked'] ) && $d['linked'] ) {
					$css .= "\n.saykoai-limit-modal-content { padding: {$top}{$u} !important; }";
				} else {
					$css .= "\n.saykoai-limit-modal-content { padding: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u} !important; }";
				}
			}
			if ( isset( $padding_data['tablet'] ) && is_array( $padding_data['tablet'] ) ) {
				$t    = $padding_data['tablet'];
				$u    = $t['unit'] ?? 'px';
				$top  = $t['top'] ?? 20;
				$right = $t['right'] ?? 20;
				$bottom = $t['bottom'] ?? 20;
				$left = $t['left'] ?? 20;
				if ( ! empty( $t['linked'] ) && $t['linked'] ) {
					$css .= "\n@media (max-width: 1024px) { .saykoai-limit-modal-content { padding: {$top}{$u} !important; } }";
				} else {
					$css .= "\n@media (max-width: 1024px) { .saykoai-limit-modal-content { padding: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u} !important; } }";
				}
			}
			if ( isset( $padding_data['mobile'] ) && is_array( $padding_data['mobile'] ) ) {
				$m    = $padding_data['mobile'];
				$u    = $m['unit'] ?? 'px';
				$top  = $m['top'] ?? 16;
				$right = $m['right'] ?? 16;
				$bottom = $m['bottom'] ?? 16;
				$left = $m['left'] ?? 16;
				if ( ! empty( $m['linked'] ) && $m['linked'] ) {
					$css .= "\n@media (max-width: 640px) { .saykoai-limit-modal-content { padding: {$top}{$u} !important; } }";
				} else {
					$css .= "\n@media (max-width: 640px) { .saykoai-limit-modal-content { padding: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u} !important; } }";
				}
			}
		}
	}

	// Max Width (responsive)
	$popup_max_width = get_theme_mod( 'pmpro_limit_popup_max_width', json_encode( array(
		'desktop'        => 600,
		'tablet'         => 500,
		'mobile'         => 400,
		'_is_responsive' => true,
	) ) );

	if ( $popup_max_width ) {
		$width_data = is_string( $popup_max_width ) ? json_decode( $popup_max_width, true ) : $popup_max_width;
		if ( $width_data && is_array( $width_data ) ) {
			if ( isset( $width_data['desktop'] ) ) {
				$desktop = is_numeric( $width_data['desktop'] ) ? $width_data['desktop'] : 600;
				$css .= "\n.saykoai-limit-modal-content { max-width: {$desktop}px !important; }";
			}
			if ( isset( $width_data['tablet'] ) ) {
				$tablet = is_numeric( $width_data['tablet'] ) ? $width_data['tablet'] : 500;
				$css .= "\n@media (max-width: 1024px) { .saykoai-limit-modal-content { max-width: {$tablet}px !important; } }";
			}
			if ( isset( $width_data['mobile'] ) ) {
				$mobile = is_numeric( $width_data['mobile'] ) ? $width_data['mobile'] : 400;
				$css .= "\n@media (max-width: 640px) { .saykoai-limit-modal-content { max-width: {$mobile}px !important; } }";
			}
		}
	}

	// Text Alignment
	$popup_text_align = get_theme_mod( 'pmpro_limit_popup_text_align', json_encode( array( 'selected' => 'center' ) ) );
	if ( $popup_text_align ) {
		$align_data = is_string( $popup_text_align ) ? json_decode( $popup_text_align, true ) : $popup_text_align;
		$align      = isset( $align_data['selected'] ) ? $align_data['selected'] : 'center';
		$css .= "\n.saykoai-limit-modal-content { text-align: {$align} !important; }";
		$css .= "\n.saykoai-limit-modal-header { text-align: {$align} !important; }";
		$css .= "\n.saykoai-limit-modal-body { text-align: {$align} !important; }";
	}

	// Text Colors
	$popup_title_color = get_theme_mod( 'pmpro_limit_popup_title_color', '#1f2937' );
	if ( $popup_title_color ) {
		$css .= "\n.saykoai-limit-modal-title { color: {$popup_title_color} !important; }";
	}

	$popup_message_color = get_theme_mod( 'pmpro_limit_popup_message_color', '#4b5563' );
	if ( $popup_message_color ) {
		$css .= "\n.saykoai-limit-modal-message { color: {$popup_message_color} !important; }";
	}

	$popup_submessage_color = get_theme_mod( 'pmpro_limit_popup_submessage_color', '#6b7280' );
	if ( $popup_submessage_color ) {
		$css .= "\n.saykoai-limit-modal-submessage { color: {$popup_submessage_color} !important; }";
	}

	$popup_strong_color = get_theme_mod( 'pmpro_limit_popup_strong_color', '#111827' );
	if ( $popup_strong_color ) {
		$css .= "\n.saykoai-limit-modal-content strong { color: {$popup_strong_color} !important; }";
	}

	// Icon Color
	$popup_icon_color = get_theme_mod( 'pmpro_limit_popup_icon_color', '#ffffff' );
	if ( $popup_icon_color ) {
		$css .= "\n.saykoai-limit-modal-icon { color: {$popup_icon_color} !important; }";
	}

	// Progress Fill Background Color
	$popup_progress_fill_bg = get_theme_mod( 'pmpro_limit_popup_progress_fill_bg', '#f59e0b' );
	if ( $popup_progress_fill_bg ) {
		$css .= "\n.saykoai-limit-modal-progress-fill { background: {$popup_progress_fill_bg} !important; }";
	}

	// Progress Text Color
	$popup_progress_text_color = get_theme_mod( 'pmpro_limit_popup_progress_text_color', '#6b7280' );
	if ( $popup_progress_text_color ) {
		$css .= "\n.saykoai-limit-modal-progress-text { color: {$popup_progress_text_color} !important; }";
	}

	// Button Border Radius (responsive)
	$btn_border_radius = get_theme_mod( 'pmpro_limit_popup_btn_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px', 'linked' => true ),
		'tablet'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px', 'linked' => true ),
		'mobile'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px', 'linked' => true ),
		'_is_responsive' => true,
	) ) );

	if ( $btn_border_radius ) {
		$radius_data = is_string( $btn_border_radius ) ? json_decode( $btn_border_radius, true ) : $btn_border_radius;
		if ( $radius_data && is_array( $radius_data ) ) {
			$devices = array(
				'desktop' => array( 'max' => null, 'rule' => '.saykoai-limit-modal-btn' ),
				'tablet'  => array( 'max' => 1024, 'rule' => '.saykoai-limit-modal-btn' ),
				'mobile'  => array( 'max' => 640, 'rule' => '.saykoai-limit-modal-btn' ),
			);
			foreach ( $devices as $key => $info ) {
				if ( ! isset( $radius_data[ $key ] ) || ! is_array( $radius_data[ $key ] ) ) {
					continue;
				}
				$r   = $radius_data[ $key ];
				$u   = $r['unit'] ?? 'px';
				$tl  = $r['top'] ?? 8;
				$tr  = $r['right'] ?? 8;
				$br  = $r['bottom'] ?? 8;
				$bl  = $r['left'] ?? 8;
				$val = ! empty( $r['linked'] ) && $r['linked'] ? "{$tl}{$u}" : "{$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u}";
				$rule = "{$info['rule']} { border-radius: {$val} !important; }";
				if ( $info['max'] ) {
					$css .= "\n@media (max-width: {$info['max']}px) { {$rule} }";
				} else {
					$css .= "\n{$rule}";
				}
			}
		}
	}

	// Primary Button
	$btn_bg = get_theme_mod( 'pmpro_limit_popup_btn_bg', '#3b82f6' );
	if ( $btn_bg ) {
		$css .= "\n.saykoai-limit-modal-btn-primary { background: {$btn_bg} !important; }";
	}

	$btn_text_color = get_theme_mod( 'pmpro_limit_popup_btn_text_color', '#ffffff' );
	if ( $btn_text_color ) {
		$css .= "\n.saykoai-limit-modal-btn-primary { color: {$btn_text_color} !important; }";
	}

	// Secondary Button
	$btn_secondary_bg = get_theme_mod( 'pmpro_limit_popup_btn_secondary_bg', '#ffffff' );
	if ( $btn_secondary_bg ) {
		$css .= "\n.saykoai-limit-modal-btn-secondary { background: {$btn_secondary_bg} !important; }";
	}

	$btn_secondary_text_color = get_theme_mod( 'pmpro_limit_popup_btn_secondary_text_color', '#6b7280' );
	if ( $btn_secondary_text_color ) {
		$css .= "\n.saykoai-limit-modal-btn-secondary { color: {$btn_secondary_text_color} !important; }";
	}

	// Button Padding (responsive)
	$btn_padding = get_theme_mod( 'pmpro_limit_popup_btn_padding', json_encode( array(
		'desktop'        => array( 'top' => 12, 'right' => 24, 'bottom' => 12, 'left' => 24, 'unit' => 'px', 'linked' => false ),
		'tablet'         => array( 'top' => 12, 'right' => 24, 'bottom' => 12, 'left' => 24, 'unit' => 'px', 'linked' => false ),
		'mobile'         => array( 'top' => 12, 'right' => 24, 'bottom' => 12, 'left' => 24, 'unit' => 'px', 'linked' => false ),
		'_is_responsive' => true,
	) ) );

	if ( $btn_padding ) {
		$padding_data = is_string( $btn_padding ) ? json_decode( $btn_padding, true ) : $btn_padding;
		if ( $padding_data && is_array( $padding_data ) ) {
			$devices = array(
				'desktop' => null,
				'tablet'  => 1024,
				'mobile'  => 640,
			);
			foreach ( $devices as $key => $max ) {
				if ( ! isset( $padding_data[ $key ] ) || ! is_array( $padding_data[ $key ] ) ) {
					continue;
				}
				$p      = $padding_data[ $key ];
				$u      = $p['unit'] ?? 'px';
				$top    = $p['top'] ?? 12;
				$right  = $p['right'] ?? 24;
				$bottom = $p['bottom'] ?? 12;
				$left   = $p['left'] ?? 24;
				$val    = ! empty( $p['linked'] ) && $p['linked'] ? "{$top}{$u}" : "{$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u}";
				$rule   = ".saykoai-limit-modal-btn { padding: {$val} !important; }";
				if ( $max ) {
					$css .= "\n@media (max-width: {$max}px) { {$rule} }";
				} else {
					$css .= "\n{$rule}";
				}
			}
		}
	}

	// Button Layout Mode
	$btn_layout = get_theme_mod( 'pmpro_limit_popup_btn_layout', json_encode( array( 'selected' => 'equal' ) ) );
	if ( $btn_layout ) {
		$layout_data = is_string( $btn_layout ) ? json_decode( $btn_layout, true ) : $btn_layout;
		$layout      = isset( $layout_data['selected'] ) ? $layout_data['selected'] : 'equal';

		$css .= "\n.saykoai-limit-modal-footer { justify-content: flex-end !important; }";

		if ( $layout === 'equal' ) {
			$css .= "\n.saykoai-limit-modal-footer .saykoai-limit-modal-btn { flex: 1 1 0; }";
		} elseif ( $layout === 'secondary-large' ) {
			$css .= "\n.saykoai-limit-modal-footer .saykoai-limit-modal-btn-secondary { flex: 2 1 0; }";
			$css .= "\n.saykoai-limit-modal-footer .saykoai-limit-modal-btn-primary { flex: 1 1 0; }";
		} elseif ( $layout === 'primary-large' ) {
			$css .= "\n.saykoai-limit-modal-footer .saykoai-limit-modal-btn-secondary { flex: 1 1 0; }";
			$css .= "\n.saykoai-limit-modal-footer .saykoai-limit-modal-btn-primary { flex: 2 1 0; }";
		}
	}

	return $css;
}
