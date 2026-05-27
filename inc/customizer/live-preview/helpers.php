<?php
/**
 * Dynamic Styles Helper Functions
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extract numeric value from raw theme mod data
 *
 * @param mixed $raw Raw value (array, number, etc.).
 * @return float|false Numeric value or false.
 */
function saykoai_extract_number( $raw ) {
	if ( is_array( $raw ) ) {
		if ( isset( $raw['values'] ) && is_array( $raw['values'] ) ) {
			if ( ! empty( $raw['unit'] ) && isset( $raw['values'][ $raw['unit'] ] ) ) {
				return floatval( $raw['values'][ $raw['unit'] ] );
			}
			foreach ( array( 'px', 'rem', 'em', 'vw', 'vh', '%', 'pt' ) as $k ) {
				if ( isset( $raw['values'][ $k ] ) && is_numeric( $raw['values'][ $k ] ) ) {
					return floatval( $raw['values'][ $k ] );
				}
			}
			foreach ( $raw['values'] as $v ) {
				if ( is_numeric( $v ) ) {
					return floatval( $v );
				}
			}
		}
		if ( isset( $raw['value'] ) && is_numeric( $raw['value'] ) ) {
			return floatval( $raw['value'] );
		}
		if ( isset( $raw['val'] ) && is_numeric( $raw['val'] ) ) {
			return floatval( $raw['val'] );
		}
		if ( isset( $raw['v'] ) && is_numeric( $raw['v'] ) ) {
			return floatval( $raw['v'] );
		}
	} elseif ( is_numeric( $raw ) ) {
		return floatval( $raw );
	}
	return false;
}

/**
 * Extract numeric value from responsive node
 *
 * @param mixed $node Node data (array or number).
 * @return float|false Numeric value or false.
 */
function saykoai_extract_number_from_node( $node ) {
	if ( is_array( $node ) ) {
		if ( isset( $node['value'] ) && is_numeric( $node['value'] ) ) {
			return (float) $node['value'];
		}
		if ( isset( $node['val'] ) && is_numeric( $node['val'] ) ) {
			return (float) $node['val'];
		}
		if ( isset( $node['v'] ) && is_numeric( $node['v'] ) ) {
			return (float) $node['v'];
		}
		return false;
	}
	if ( is_numeric( $node ) ) {
		return (float) $node;
	}
	return false;
}

/**
 * Extract unit preference from responsive data
 *
 * @param array  $data     Data array.
 * @param string $device   Device key (desktop, tablet, mobile).
 * @param string $fallback Fallback unit.
 * @return string Unit string.
 */
function saykoai_extract_unit( $data, $device, $fallback = 'px' ) {
	if ( is_array( $data ) ) {
		if ( ! empty( $data['unit'] ) && is_string( $data['unit'] ) ) {
			return $data['unit'];
		}
		if ( ! empty( $data[ $device ] ) && is_array( $data[ $device ] ) && ! empty( $data[ $device ]['unit'] ) && is_string( $data[ $device ]['unit'] ) ) {
			return $data[ $device ]['unit'];
		}
		if ( isset( $data['_is_responsive'] ) && $data['_is_responsive'] ) {
			return 'px';
		}
	}
	return $fallback;
}

/**
 * Get unit from customizer control options
 *
 * @param string $setting_name Setting name.
 * @param string $fallback     Fallback unit.
 * @return string Unit string.
 */
function saykoai_get_control_unit( $setting_name, $fallback = 'px' ) {
	global $wp_customize;
	if ( $wp_customize ) {
		$control = $wp_customize->get_control( $setting_name );
		if ( $control && isset( $control->child_options['unit'] ) ) {
			return $control->child_options['unit'];
		}
	}
	return $fallback;
}

/**
 * Generate font family CSS value from font setting
 *
 * @param string $font_family Font family key.
 * @return string Font family CSS value.
 */
function saykoai_generate_font_family_css( $font_family ) {
	if ( ! $font_family || $font_family === 'System Default' ) {
		return 'var(--theme-customizer-fallback-font-family)';
	}
	$font_manager  = SaykoAI_Font_Manager::get_instance();
	$base_family   = $font_manager->get_font_css_family( $font_family );
	$fallback      = get_theme_mod( 'fallback_font_family', 'sans-serif' );
	$allowed       = array( 'sans-serif', 'serif', 'monospace', 'cursive', 'fantasy' );
	$fallback      = in_array( $fallback, $allowed, true ) ? $fallback : 'sans-serif';
	$primary       = $base_family;
	$comma_pos     = strpos( $base_family, ',' );
	if ( $comma_pos !== false ) {
		$primary = trim( substr( $base_family, 0, $comma_pos ) );
	}
	$needs_quotes = ( strpos( $primary, ' ' ) !== false ) && ( substr( $primary, 0, 1 ) !== "'" && substr( $primary, 0, 1 ) !== '"' );
	if ( $needs_quotes ) {
		$primary = "'" . $primary . "'";
	}
	return $primary . ', ' . $fallback;
}

/**
 * Append responsive top/right/bottom/left CSS variables from a spacing theme mod.
 *
 * @param string $css        CSS string reference.
 * @param mixed  $raw        Theme mod value (JSON string or array).
 * @param string $var_prefix Variable name without --theme-customizer- prefix (e.g. comments-submit-padding).
 */
function saykoai_dynamic_css_append_responsive_sides( &$css, $raw, $var_prefix ) {
	if ( ! $raw ) {
		return;
	}

	$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
	if ( ! is_array( $data ) || empty( $data['_is_responsive'] ) ) {
		return;
	}

	$devices = array(
		'desktop' => '',
		'tablet'  => '-tablet',
		'mobile'  => '-mobile',
	);

	foreach ( $devices as $device => $suffix ) {
		if ( empty( $data[ $device ] ) || ! is_array( $data[ $device ] ) ) {
			continue;
		}

		$box  = $data[ $device ];
		$unit = ( isset( $box['unit'] ) && is_string( $box['unit'] ) ) ? $box['unit'] : 'px';

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $box[ $side ] ) && is_numeric( $box[ $side ] ) ) {
				$css .= " --theme-customizer-{$var_prefix}-{$side}{$suffix}: {$box[$side]}{$unit};";
			}
		}
	}
}

/**
 * Append per-side and shorthand responsive spacing variables (e.g. border-width).
 *
 * @param string $css        CSS string reference.
 * @param mixed  $raw        Theme mod value (JSON string or array).
 * @param string $var_prefix Variable name without --theme-customizer- prefix.
 */
function saykoai_dynamic_css_append_responsive_spacing_shorthand( &$css, $raw, $var_prefix ) {
	saykoai_dynamic_css_append_responsive_sides( $css, $raw, $var_prefix );

	if ( ! $raw ) {
		return;
	}

	$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
	if ( ! is_array( $data ) || empty( $data['_is_responsive'] ) ) {
		return;
	}

	$devices = array(
		'desktop' => '',
		'tablet'  => '-tablet',
		'mobile'  => '-mobile',
	);

	foreach ( $devices as $device => $suffix ) {
		if ( empty( $data[ $device ] ) || ! is_array( $data[ $device ] ) ) {
			continue;
		}

		$box    = $data[ $device ];
		$unit   = ( isset( $box['unit'] ) && is_string( $box['unit'] ) ) ? $box['unit'] : 'px';
		$top    = $box['top'] ?? 0;
		$right  = $box['right'] ?? 0;
		$bottom = $box['bottom'] ?? 0;
		$left   = $box['left'] ?? 0;

		$css .= " --theme-customizer-{$var_prefix}{$suffix}: {$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit};";
	}
}

if ( ! function_exists( 'saykoai_get_default_breadcrumbs_font_typography_json' ) ) {
	/**
	 * Default JSON for breadcrumbs_font_typography (Customizer + sanitizer shape).
	 *
	 * Used when the theme mod is not stored yet so :root breadcrumb typography variables still output.
	 *
	 * @return string JSON string.
	 */
	function saykoai_get_default_breadcrumbs_font_typography_json() {
		return wp_json_encode(
			array(
				'font_family'     => 'System Default',
				'font_weight'     => '400',
				'font_style'      => 'normal',
				'font_size'       => array(
					'desktop'        => 14,
					'tablet'         => 14,
					'mobile'         => 13,
					'unit'           => 'px',
					'_is_responsive' => true,
				),
				'line_height'     => array(
					'desktop'        => 1.5,
					'tablet'         => 1.5,
					'mobile'         => 1.4,
					'unit'           => '',
					'_is_responsive' => true,
				),
				'letter_spacing'  => array(
					'desktop'        => 0,
					'tablet'         => 0,
					'mobile'         => 0,
					'unit'           => 'rem',
					'_is_responsive' => true,
				),
				'text_transform'  => array(
					'group1' => 'none',
					'group2' => 'none',
				),
				'text_decoration' => 'none',
			)
		);
	}
}
