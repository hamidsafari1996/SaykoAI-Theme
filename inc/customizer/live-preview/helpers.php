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
	$fallback      = saykoai_theme_mod( 'fallback_font_family', 'sans-serif' );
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

/**
 * Append archive listing outer padding CSS variables (per context: blog, categories, author, search).
 *
 * @param string $css            CSS fragment to append to.
 * @param string $theme_mod_key  Theme mod key.
 * @param string $basename       Variable basename (e.g. "blog" → --theme-customizer-blog-archive-page-padding).
 */
function saykoai_dynamic_css_append_archive_page_padding( &$css, $theme_mod_key, $basename ) {
	$default_json = function_exists( 'saykoai_get_archive_page_padding_default_json' )
		? saykoai_get_archive_page_padding_default_json()
		: wp_json_encode(
			array(
				'desktop'        => array(
					'top'    => 6,
					'right'  => 1,
					'bottom' => 6,
					'left'   => 1,
					'unit'   => 'rem',
				),
				'tablet'         => array(
					'top'    => 4,
					'right'  => 1,
					'bottom' => 4,
					'left'   => 1,
					'unit'   => 'rem',
				),
				'mobile'         => array(
					'top'    => 2,
					'right'  => 1,
					'bottom' => 2,
					'left'   => 1,
					'unit'   => 'rem',
				),
				'_is_responsive' => true,
			)
		);

	$raw  = saykoai_theme_mod( $theme_mod_key, $default_json );
	$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;

	if ( ! is_array( $data ) ) {
		$data = json_decode( $default_json, true );
	}

	$var_prefix = sanitize_key( $basename ) . '-archive-page-padding';

	$fallbacks = array(
		'desktop' => array( 'top' => 6, 'right' => 1, 'bottom' => 6, 'left' => 1 ),
		'tablet'  => array( 'top' => 4, 'right' => 1, 'bottom' => 4, 'left' => 1 ),
		'mobile'  => array( 'top' => 2, 'right' => 1, 'bottom' => 2, 'left' => 1 ),
	);

	$append = static function( $suffix, $top, $right, $bottom, $left, $unit ) use ( &$css, $var_prefix ) {
		$spacing = "{$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit}";
		$css    .= " --theme-customizer-{$var_prefix}{$suffix}: {$spacing};";
	};

	if ( isset( $data['top'], $data['right'], $data['bottom'], $data['left'] ) ) {
		$unit = $data['unit'] ?? 'rem';
		$append( '', $data['top'], $data['right'], $data['bottom'], $data['left'], $unit );
		$append( '-tablet', $data['top'], $data['right'], $data['bottom'], $data['left'], $unit );
		$append( '-mobile', $data['top'], $data['right'], $data['bottom'], $data['left'], $unit );
		return;
	}

	foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
		$suffix   = 'desktop' === $device ? '' : '-' . $device;
		$fallback = $fallbacks[ $device ];
		if ( isset( $data[ $device ] ) && is_array( $data[ $device ] ) ) {
			$box    = $data[ $device ];
			$unit   = $box['unit'] ?? 'rem';
			$top    = $box['top'] ?? $fallback['top'];
			$right  = $box['right'] ?? $fallback['right'];
			$bottom = $box['bottom'] ?? $fallback['bottom'];
			$left   = $box['left'] ?? $fallback['left'];
			$append( $suffix, $top, $right, $bottom, $left, $unit );
		} else {
			$fb = $fallbacks[ $device ];
			$append( $suffix, $fb['top'], $fb['right'], $fb['bottom'], $fb['left'], 'rem' );
		}
	}
}

/**
 * Append inner post-card padding CSS variables (Design tab "Post Cards Spacing").
 *
 * @param string        $css           CSS fragment to append to.
 * @param string        $theme_mod_key Theme mod key.
 * @param string        $var_stem      e.g. "blog-post-card" → --theme-customizer-blog-post-card-spacing.
 * @param callable|null $after_device  Optional callback ( $suffix, $spacing, $top, $right, $bottom, $left ).
 */
function saykoai_dynamic_css_append_archive_card_spacing( &$css, $theme_mod_key, $var_stem, $after_device = null ) {
	$pad_default = function_exists( 'saykoai_get_archive_card_spacing_default' )
		? (int) saykoai_get_archive_card_spacing_default()
		: 15;

	$default_json = function_exists( 'saykoai_get_archive_card_spacing_default_json' )
		? saykoai_get_archive_card_spacing_default_json()
		: wp_json_encode(
			array(
				'desktop'        => array(
					'top'    => $pad_default,
					'right'  => $pad_default,
					'bottom' => $pad_default,
					'left'   => $pad_default,
					'unit'   => 'px',
				),
				'tablet'         => array(
					'top'    => $pad_default,
					'right'  => $pad_default,
					'bottom' => $pad_default,
					'left'   => $pad_default,
					'unit'   => 'px',
				),
				'mobile'         => array(
					'top'    => $pad_default,
					'right'  => $pad_default,
					'bottom' => $pad_default,
					'left'   => $pad_default,
					'unit'   => 'px',
				),
				'_is_responsive' => true,
			)
		);

	$raw  = saykoai_theme_mod( $theme_mod_key, $default_json );
	$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;

	if ( ! is_array( $data ) ) {
		$data = json_decode( $default_json, true );
	}

	$var_stem = sanitize_key( $var_stem );

	$output_device = static function( $suffix, $top, $right, $bottom, $left, $unit ) use ( &$css, $var_stem, $after_device ) {
		$spacing = "{$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit}";
		$css    .= " --theme-customizer-{$var_stem}-spacing{$suffix}: {$spacing};";
		$css    .= " --theme-customizer-{$var_stem}-spacing-top{$suffix}: {$top}{$unit};";
		$css    .= " --theme-customizer-{$var_stem}-spacing-right{$suffix}: {$right}{$unit};";
		$css    .= " --theme-customizer-{$var_stem}-spacing-bottom{$suffix}: {$bottom}{$unit};";
		$css    .= " --theme-customizer-{$var_stem}-spacing-left{$suffix}: {$left}{$unit};";
		if ( is_callable( $after_device ) ) {
			call_user_func( $after_device, $suffix, $spacing, "{$top}{$unit}", "{$right}{$unit}", "{$bottom}{$unit}", "{$left}{$unit}" );
		}
	};

	foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
		$suffix = 'desktop' === $device ? '' : '-' . $device;
		if ( isset( $data[ $device ] ) && is_array( $data[ $device ] ) ) {
			$box    = $data[ $device ];
			$unit   = $box['unit'] ?? 'px';
			$top    = $box['top'] ?? $pad_default;
			$right  = $box['right'] ?? $pad_default;
			$bottom = $box['bottom'] ?? $pad_default;
			$left   = $box['left'] ?? $pad_default;
			$output_device( $suffix, $top, $right, $bottom, $left, $unit );
		} else {
			$output_device( $suffix, $pad_default, $pad_default, $pad_default, $pad_default, 'px' );
		}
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

if ( ! function_exists( 'saykoai_value_looks_like_color' ) ) {
	/**
	 * Whether a value looks like a CSS color or gradient.
	 *
	 * @param mixed $value Raw value.
	 * @return bool
	 */
	function saykoai_value_looks_like_color( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return false;
		}

		return (bool) preg_match( '/^(#|rgb|rgba|hsl|hsla|hwb|lab|lch|oklab|oklch|color|linear-gradient|radial-gradient|conic-gradient|repeating-linear-gradient|repeating-radial-gradient|var\()/i', $value );
	}
}

if ( ! function_exists( 'saykoai_sanitize_css_string' ) ) {
	/**
	 * Strip characters that must not appear in a CSS custom-property value.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function saykoai_sanitize_css_string( $value ) {
		$value = wp_strip_all_tags( (string) $value );
		$value = str_ireplace( array( 'expression', 'javascript:', 'vbscript:', 'behavior:', '-moz-binding' ), '', $value );
		$value = preg_replace( '/[^a-zA-Z0-9_\-#.,:%\s()\'\"\/\\\\]/', '', $value );

		return is_string( $value ) ? $value : '';
	}
}

if ( ! function_exists( 'saykoai_revalidate_mod_array' ) ) {
	/**
	 * Recursively re-validate stored Customizer array/JSON data.
	 *
	 * @param mixed $data Raw array.
	 * @return array
	 */
	function saykoai_revalidate_mod_array( $data ) {
		if ( ! is_array( $data ) ) {
			return array();
		}

		$allowed_units = array( 'px', 'rem', 'em', '%', 'vw', 'vh', 'pt', 'ch', 'ex', '' );
		$out           = array();

		foreach ( $data as $key => $item ) {
			$clean_key = is_int( $key ) ? $key : preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) $key );

			if ( is_array( $item ) ) {
				$out[ $clean_key ] = saykoai_revalidate_mod_array( $item );
				continue;
			}

			if ( is_bool( $item ) ) {
				$out[ $clean_key ] = $item;
				continue;
			}

			if ( is_int( $item ) || is_float( $item ) ) {
				$out[ $clean_key ] = $item;
				continue;
			}

			if ( is_numeric( $item ) ) {
				$out[ $clean_key ] = $item + 0;
				continue;
			}

			$as_string = saykoai_sanitize_css_string( $item );

			if ( 'unit' === $clean_key ) {
				$out[ $clean_key ] = in_array( $as_string, $allowed_units, true ) ? $as_string : 'px';
				continue;
			}

			if ( saykoai_value_looks_like_color( $as_string ) && function_exists( 'saykoai_sanitize_color' ) ) {
				$color = saykoai_sanitize_color( $as_string );
				$out[ $clean_key ] = '' !== $color ? $color : $as_string;
				continue;
			}

			$out[ $clean_key ] = $as_string;
		}

		return $out;
	}
}

if ( ! function_exists( 'saykoai_revalidate_theme_mod_value' ) ) {
	/**
	 * Re-validate a stored theme_mod before it is printed into CSS.
	 *
	 * @param mixed $value   Stored value.
	 * @param mixed $default Default used when the setting was read.
	 * @return mixed
	 */
	function saykoai_revalidate_theme_mod_value( $value, $default ) {
		if ( is_bool( $default ) ) {
			return ( true === $value || 1 === $value || '1' === $value || 'true' === $value || 'yes' === $value || 'on' === $value );
		}

		if ( is_int( $default ) ) {
			return (int) $value;
		}

		if ( is_float( $default ) ) {
			return (float) $value;
		}

		if ( is_array( $value ) ) {
			return saykoai_revalidate_mod_array( $value );
		}

		if ( is_numeric( $value ) && ! is_string( $value ) ) {
			return $value + 0;
		}

		if ( ! is_string( $value ) ) {
			return $default;
		}

		$trim = trim( $value );
		if ( '' === $trim ) {
			return $default;
		}

		$first = $trim[0];
		if ( '{' === $first || '[' === $first ) {
			$decoded = json_decode( $trim, true );
			if ( is_array( $decoded ) ) {
				return wp_json_encode( saykoai_revalidate_mod_array( $decoded ) );
			}
		}

		if ( saykoai_value_looks_like_color( $trim ) || ( is_string( $default ) && saykoai_value_looks_like_color( $default ) ) ) {
			if ( function_exists( 'saykoai_sanitize_color' ) ) {
				$color = saykoai_sanitize_color( $trim );
				if ( '' !== $color ) {
					return $color;
				}
			}

			$hex = sanitize_hex_color( $trim );
			if ( $hex ) {
				return $hex;
			}

			return is_string( $default ) ? $default : '';
		}

		if ( preg_match( '#^(https?:)?//#i', $trim ) ) {
			return esc_url_raw( $trim );
		}

		return saykoai_sanitize_css_string( $trim );
	}
}

if ( ! function_exists( 'saykoai_theme_mod' ) ) {
	/**
	 * Read a theme_mod and re-validate it for CSS output.
	 *
	 * @param string $name    Theme mod name.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	function saykoai_theme_mod( $name, $default = false ) {
		return saykoai_revalidate_theme_mod_value( get_theme_mod( $name, $default ), $default );
	}
}

if ( ! function_exists( 'saykoai_finalize_dynamic_css' ) ) {
	/**
	 * Final pass over generated dynamic CSS before enqueue.
	 *
	 * @param string $css CSS.
	 * @return string
	 */
	function saykoai_finalize_dynamic_css( $css ) {
		$css = wp_strip_all_tags( (string) $css );
		$css = str_ireplace( array( 'expression(', 'javascript:', 'vbscript:', 'behavior:', '-moz-binding' ), '', $css );

		return $css;
	}
}
