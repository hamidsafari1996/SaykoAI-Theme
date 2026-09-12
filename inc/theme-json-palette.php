<?php
/**
 * Dynamically inject Customizer settings into theme.json
 *
 * - Colors: Customizer → Colors → Global Color Palette + Base Text Color
 * - Typography: Customizer → Typography → font families and sizes
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Ensure font helper is available (used by typography injection).
if ( ! function_exists( 'saykoai_generate_font_family_css' ) ) {
	$helpers = get_parent_theme_file_path( '/inc/customizer/live-preview/helpers.php' );
	if ( file_exists( $helpers ) ) {
		require_once $helpers;
	}
}

/**
 * Get unique font families from all typography Customizer settings.
 *
 * @return array Array of font family keys (e.g. 'Roboto', 'System Default').
 */
function saykoai_get_typography_font_families() {
	$setting_ids = array(
		'base_font_typography',
		'p_typography',
		'h1_typography',
		'h2_typography',
		'h3_typography',
		'h4_typography',
		'h5_typography',
		'h6_typography',
		'button_typography',
		'quote_typography',
		'pullquote_typography',
		'figcaption_typography',
		'breadcrumbs_font_typography',
	);

	$seen = array();

	foreach ( $setting_ids as $setting_id ) {
		$default = '';

		if ( function_exists( 'saykoai_get_default_typography_json' ) ) {
			$default = saykoai_get_default_typography_json( $setting_id );
		}

		if ( '' === $default && 'breadcrumbs_font_typography' === $setting_id && function_exists( 'saykoai_get_default_breadcrumbs_font_typography_json' ) ) {
			$default = saykoai_get_default_breadcrumbs_font_typography_json();
		}

		$raw = get_theme_mod( $setting_id, $default );
		if ( ! $raw ) {
			continue;
		}
		$data = is_array( $raw ) ? $raw : json_decode( $raw, true );
		if ( ! is_array( $data ) || empty( $data['font_family'] ) ) {
			continue;
		}
		$family = $data['font_family'];
		if ( is_string( $family ) && $family !== '' && ! isset( $seen[ $family ] ) ) {
			$seen[ $family ] = true;
		}
	}

	return array_keys( $seen );
}

/**
 * Build theme.json fontFamilies from Customizer typography.
 *
 * @return array Array of { slug, fontFamily, name }.
 */
function saykoai_build_theme_json_font_families() {
	if ( ! function_exists( 'saykoai_generate_font_family_css' ) ) {
		return array();
	}

	$base_font = '';
	$base_raw  = get_theme_mod( 'base_font_typography', '' );
	if ( $base_raw ) {
		$base_data = is_array( $base_raw ) ? $base_raw : json_decode( $base_raw, true );
		if ( is_array( $base_data ) && ! empty( $base_data['font_family'] ) ) {
			$base_font = $base_data['font_family'];
		}
	}
	if ( ! $base_font ) {
		$default_json = function_exists( 'saykoai_get_default_base_font_typography' ) ? saykoai_get_default_base_font_typography() : '';
		if ( $default_json ) {
			$def = json_decode( $default_json, true );
			$base_font = isset( $def['font_family'] ) ? $def['font_family'] : 'Roboto';
		} else {
			$base_font = 'Roboto';
		}
	}

	$families = saykoai_get_typography_font_families();
	if ( empty( $families ) ) {
		$families = array( $base_font );
	}

	$result   = array();
	$used_slugs = array();

	// Always add "base" first (body font, used by styles)
	$base_css = saykoai_generate_font_family_css( $base_font );
	$result[] = array(
		'slug'       => 'base',
		'fontFamily' => $base_css,
		'name'       => $base_font === 'System Default' ? __( 'Base (System)', 'saykoai' ) : $base_font,
	);
	$used_slugs['base'] = true;

	// Add "system" when different from base (for blocks that need system stack)
	if ( $base_font !== 'System Default' ) {
		$system_css = saykoai_generate_font_family_css( 'System Default' );
		$result[]   = array(
			'slug'       => 'system',
			'fontFamily' => $system_css,
			'name'       => __( 'System Font', 'saykoai' ),
		);
		$used_slugs['system'] = true;
	}

	// Add all other unique fonts from typography settings
	foreach ( $families as $family ) {
		if ( $family === $base_font || $family === 'System Default' ) {
			continue;
		}
		$slug = sanitize_title( $family );
		if ( $slug === '' || isset( $used_slugs[ $slug ] ) ) {
			$slug = 'font-' . sanitize_title( $family );
		}
		if ( isset( $used_slugs[ $slug ] ) ) {
			continue;
		}
		$used_slugs[ $slug ] = true;
		$result[] = array(
			'slug'       => $slug,
			'fontFamily' => saykoai_generate_font_family_css( $family ),
			'name'       => $family,
		);
	}

	return $result;
}

/**
 * Build theme.json fontSizes from Customizer base typography.
 *
 * @return array Array of { slug, size, name }.
 */
function saykoai_build_theme_json_font_sizes() {
	$base_raw = get_theme_mod( 'base_font_typography', '' );
	$default  = function_exists( 'saykoai_get_default_base_font_typography' ) ? saykoai_get_default_base_font_typography() : '';
	if ( ! $base_raw ) {
		$base_raw = $default;
	}
	$size_px = 16;
	$unit    = 'px';
	if ( $base_raw ) {
		$data = is_array( $base_raw ) ? $base_raw : json_decode( $base_raw, true );
		if ( is_array( $data ) && isset( $data['font_size'] ) ) {
			$fs   = $data['font_size'];
			$num  = isset( $fs['desktop'] ) ? (float) $fs['desktop'] : 16;
			$size_px = $num > 0 ? $num : 16;
			$unit = isset( $fs['unit'] ) ? $fs['unit'] : 'px';
		}
	}

	$normal = $size_px . $unit;
	$small  = ( 0.875 * $size_px ) . $unit;
	$large  = ( 1.5 * $size_px ) . $unit;
	$huge   = ( 2.5 * $size_px ) . $unit;

	return array(
		array( 'slug' => 'small', 'size' => $small, 'name' => __( 'Small', 'saykoai' ) ),
		array( 'slug' => 'normal', 'size' => $normal, 'name' => __( 'Normal', 'saykoai' ) ),
		array( 'slug' => 'large', 'size' => $large, 'name' => __( 'Large', 'saykoai' ) ),
		array( 'slug' => 'huge', 'size' => $huge, 'name' => __( 'Huge', 'saykoai' ) ),
	);
}

/**
 * Merge Customizer colors and typography into theme.json data.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data object.
 * @return WP_Theme_JSON_Data Modified theme JSON data.
 */
function saykoai_theme_json_inject_customizer_data( $theme_json ) {
	$new_settings = array();

	// Colors: All 8 Global Color Palette + Site Background for "background" preset
	if ( function_exists( 'saykoai_get_global_palette_colors' ) ) {
		$colors = saykoai_get_global_palette_colors();
		$slugs  = array( 'primary', 'secondary', 'base', 'base-dark', 'neutral', 'neutral-light', 'white', 'off-white' );
		$names  = array(
			__( 'Primary', 'saykoai' ),
			__( 'Secondary', 'saykoai' ),
			__( 'Base', 'saykoai' ),
			__( 'Base Dark', 'saykoai' ),
			__( 'Neutral', 'saykoai' ),
			__( 'Neutral Light', 'saykoai' ),
			__( 'White', 'saykoai' ),
			__( 'Off White', 'saykoai' ),
		);
		$palette = array();
		for ( $i = 0; $i < 8; $i++ ) {
			$color = isset( $colors[ $i ] ) && is_string( $colors[ $i ] ) ? $colors[ $i ] : '';
			if ( $color !== '' ) {
				$palette[] = array( 'slug' => $slugs[ $i ], 'color' => $color, 'name' => $names[ $i ] );
			}
		}
		// "background" preset from Site Background (body/canvas); separate from Global Palette slot 8
		$site_bg  = get_theme_mod( 'site_background', '#ffffff' );
		$bg_color = '#ffffff';
		if ( is_string( $site_bg ) && $site_bg !== '' ) {
			if ( filter_var( $site_bg, FILTER_VALIDATE_URL ) || strpos( $site_bg, 'url(' ) !== false ) {
				$bg_color = get_theme_mod( 'site_background_base_color', '#ffffff' );
			} elseif ( strpos( $site_bg, 'gradient' ) !== false ) {
				$bg_color = get_theme_mod( 'site_background_base_color', '#ffffff' );
			} else {
				$bg_color = $site_bg;
			}
		}
		$palette[] = array( 'slug' => 'background', 'color' => $bg_color, 'name' => __( 'Background', 'saykoai' ) );
		// Text color
		$text_color = get_theme_mod( 'base_text_color', '#3A4F66' );
		if ( is_string( $text_color ) && $text_color !== '' ) {
			$palette[] = array( 'slug' => 'text', 'color' => $text_color, 'name' => __( 'Text', 'saykoai' ) );
		}
		if ( ! empty( $palette ) ) {
			$new_settings['color'] = array( 'palette' => $palette );
		}
	}

	// Typography: font families and sizes
	$font_families = saykoai_build_theme_json_font_families();
	$font_sizes    = saykoai_build_theme_json_font_sizes();
	if ( ! empty( $font_families ) ) {
		$new_settings['typography'] = array(
			'fontFamilies' => $font_families,
			'fontSizes'    => $font_sizes,
		);
	}

	if ( empty( $new_settings ) ) {
		return $theme_json;
	}

	$new_data = array(
		'version'  => 3,
		'settings' => $new_settings,
	);

	$theme_json = $theme_json->update_with( $new_data );

	// Override body styles: Site Background from Customizer (not --wp--preset so GreenShift cannot override)
	$site_bg   = get_theme_mod( 'site_background', '#ffffff' );
	$bg_color  = '#ffffff';
	if ( is_string( $site_bg ) && $site_bg !== '' ) {
		if ( filter_var( $site_bg, FILTER_VALIDATE_URL ) || strpos( $site_bg, 'url(' ) !== false ) {
			$bg_color = get_theme_mod( 'site_background_base_color', '#ffffff' );
		} elseif ( strpos( $site_bg, 'gradient' ) !== false ) {
			$bg_color = get_theme_mod( 'site_background_base_color', '#ffffff' );
		} else {
			$bg_color = $site_bg;
		}
	}
	$styles_update = array(
		'color' => array(
			'background' => $bg_color,
			'text'       => 'var(--wp--preset--color--text, #3A4F66)',
		),
	);
	if ( ! empty( $font_families ) ) {
		$styles_update['typography'] = array(
			'fontFamily' => 'var(--wp--preset--font-family--base)',
			'fontSize'   => 'var(--wp--preset--font-size--normal)',
		);
	}
	$theme_json = $theme_json->update_with( array(
		'version' => 3,
		'styles'  => $styles_update,
	) );

	return $theme_json;
}
add_filter( 'wp_theme_json_data_theme', 'saykoai_theme_json_inject_customizer_data' );
