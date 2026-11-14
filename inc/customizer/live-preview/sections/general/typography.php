<?php
/**
 * Dynamic CSS: Typography (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate typography CSS variables
 *
 * @return string CSS for typography variables (inner content of :root).
 */
function saykoai_dynamic_css_typography() {
	$css = '';

	// Fallback Font Family
	$fallback_font_family = saykoai_theme_mod( 'fallback_font_family', 'sans-serif' );
	$css .= " --theme-customizer-fallback-font-family: {$fallback_font_family};";

	// Base Font Typography (use default when empty so fresh install gets Roboto)
	$base_font_default   = function_exists( 'saykoai_get_default_base_font_typography' ) ? saykoai_get_default_base_font_typography() : '';
	$base_font_typography = saykoai_theme_mod( 'base_font_typography', $base_font_default );
	if ( $base_font_typography ) {
		$data = is_array( $base_font_typography ) ? $base_font_typography : json_decode( $base_font_typography, true );
		if ( $data && is_array( $data ) ) {
			$font_family = $data['font_family'] ?? 'System Default';
			$css .= ' --theme-customizer-base-font-family: ' . saykoai_generate_font_family_css( $font_family ) . ';';

			$css .= ' --theme-customizer-base-font-weight: ' . ( $data['font_weight'] ?? '400' ) . ';';
			$css .= ' --theme-customizer-base-font-style: ' . ( $data['font_style'] ?? 'normal' ) . ';';

			$font_size_desktop = saykoai_extract_number_from_node( $data['font_size']['desktop'] ?? null );
			$font_size_tablet  = saykoai_extract_number_from_node( $data['font_size']['tablet'] ?? null );
			$font_size_mobile  = saykoai_extract_number_from_node( $data['font_size']['mobile'] ?? null );
			$font_size_unit    = $data['font_size']['unit'] ?? 'px';

			if ( $font_size_desktop !== false ) {
				$css .= " --theme-customizer-base-font-size: {$font_size_desktop}{$font_size_unit};";
				if ( $font_size_tablet !== false ) {
					$css .= " --theme-customizer-base-font-size-tablet: {$font_size_tablet}{$font_size_unit};";
				}
				if ( $font_size_mobile !== false ) {
					$css .= " --theme-customizer-base-font-size-mobile: {$font_size_mobile}{$font_size_unit};";
				}
			}

			$line_height_desktop = saykoai_extract_number_from_node( $data['line_height']['desktop'] ?? null );
			$line_height_tablet  = saykoai_extract_number_from_node( $data['line_height']['tablet'] ?? null );
			$line_height_mobile  = saykoai_extract_number_from_node( $data['line_height']['mobile'] ?? null );
			$line_height_unit    = $data['line_height']['unit'] ?? '';

			if ( $line_height_desktop !== false ) {
				$css .= " --theme-customizer-base-line-height: {$line_height_desktop}{$line_height_unit};";
				if ( $line_height_tablet !== false ) {
					$css .= " --theme-customizer-base-line-height-tablet: {$line_height_tablet}{$line_height_unit};";
				}
				if ( $line_height_mobile !== false ) {
					$css .= " --theme-customizer-base-line-height-mobile: {$line_height_mobile}{$line_height_unit};";
				}
			}

			$letter_spacing_desktop = saykoai_extract_number_from_node( $data['letter_spacing']['desktop'] ?? null );
			$letter_spacing_tablet  = saykoai_extract_number_from_node( $data['letter_spacing']['tablet'] ?? null );
			$letter_spacing_mobile  = saykoai_extract_number_from_node( $data['letter_spacing']['mobile'] ?? null );
			$letter_spacing_unit    = $data['letter_spacing']['unit'] ?? 'rem';

			if ( $letter_spacing_desktop !== false ) {
				$css .= " --theme-customizer-base-letter-spacing: {$letter_spacing_desktop}{$letter_spacing_unit};";
				if ( $letter_spacing_tablet !== false ) {
					$css .= " --theme-customizer-base-letter-spacing-tablet: {$letter_spacing_tablet}{$letter_spacing_unit};";
				}
				if ( $letter_spacing_mobile !== false ) {
					$css .= " --theme-customizer-base-letter-spacing-mobile: {$letter_spacing_mobile}{$letter_spacing_unit};";
				}
			}

			$text_transform_value = $data['text_transform'] ?? null;
			if ( is_array( $text_transform_value ) ) {
				$t1   = $text_transform_value['group1'] ?? 'none';
				$css .= " --theme-customizer-base-text-transform: {$t1};";
			} else {
				$css .= ' --theme-customizer-base-text-transform: ' . ( $text_transform_value ?? 'none' ) . ';';
			}

			$css .= ' --theme-customizer-base-text-decoration: ' . ( $data['text_decoration'] ?? 'none' ) . ';';
		}
	}

	// Typography for P, H1-H6, Button, Quote, Pullquote, Figcaption, Breadcrumbs
	$typography_settings = array(
		'p_typography'            => 'p',
		'h1_typography'           => 'h1',
		'h2_typography'           => 'h2',
		'h3_typography'           => 'h3',
		'h4_typography'           => 'h4',
		'h5_typography'           => 'h5',
		'h6_typography'           => 'h6',
		'button_typography'       => 'button',
		'quote_typography'        => 'quote',
		'pullquote_typography'    => 'pullquote',
		'figcaption_typography'   => 'figcaption',
		'breadcrumbs_font_typography' => 'breadcrumbs',
	);

	foreach ( $typography_settings as $setting_name => $prefix ) {
		$typography_default = function_exists( 'saykoai_get_default_typography_json' )
			? saykoai_get_default_typography_json( $setting_name )
			: '';

		if ( '' === $typography_default && 'breadcrumbs_font_typography' === $setting_name && function_exists( 'saykoai_get_default_breadcrumbs_font_typography_json' ) ) {
			$typography_default = saykoai_get_default_breadcrumbs_font_typography_json();
		}

		$typography_data = saykoai_theme_mod( $setting_name, $typography_default );
		if ( $typography_data ) {
			$data = is_array( $typography_data ) ? $typography_data : json_decode( $typography_data, true );
			if ( $data && is_array( $data ) ) {
				$font_family = $data['font_family'] ?? 'System Default';
				$css .= ' --theme-customizer-' . $prefix . '-font-family: ' . saykoai_generate_font_family_css( $font_family ) . ';';

				$css .= ' --theme-customizer-' . $prefix . '-font-weight: ' . ( $data['font_weight'] ?? '400' ) . ';';
				$css .= ' --theme-customizer-' . $prefix . '-font-style: ' . ( $data['font_style'] ?? 'normal' ) . ';';

				$font_size_desktop = saykoai_extract_number_from_node( $data['font_size']['desktop'] ?? null );
				$font_size_tablet  = saykoai_extract_number_from_node( $data['font_size']['tablet'] ?? null );
				$font_size_mobile  = saykoai_extract_number_from_node( $data['font_size']['mobile'] ?? null );
				$font_size_unit    = $data['font_size']['unit'] ?? 'px';

				if ( $font_size_desktop !== false ) {
					$css .= " --theme-customizer-{$prefix}-font-size: {$font_size_desktop}{$font_size_unit};";
					if ( $font_size_tablet !== false ) {
						$css .= " --theme-customizer-{$prefix}-font-size-tablet: {$font_size_tablet}{$font_size_unit};";
					}
					if ( $font_size_mobile !== false ) {
						$css .= " --theme-customizer-{$prefix}-font-size-mobile: {$font_size_mobile}{$font_size_unit};";
					}
				}

				$line_height_desktop = saykoai_extract_number_from_node( $data['line_height']['desktop'] ?? null );
				$line_height_tablet  = saykoai_extract_number_from_node( $data['line_height']['tablet'] ?? null );
				$line_height_mobile  = saykoai_extract_number_from_node( $data['line_height']['mobile'] ?? null );
				$line_height_unit    = $data['line_height']['unit'] ?? '';

				if ( $line_height_desktop !== false ) {
					$css .= " --theme-customizer-{$prefix}-line-height: {$line_height_desktop}{$line_height_unit};";
					if ( $line_height_tablet !== false ) {
						$css .= " --theme-customizer-{$prefix}-line-height-tablet: {$line_height_tablet}{$line_height_unit};";
					}
					if ( $line_height_mobile !== false ) {
						$css .= " --theme-customizer-{$prefix}-line-height-mobile: {$line_height_mobile}{$line_height_unit};";
					}
				}

				$letter_spacing_desktop = saykoai_extract_number_from_node( $data['letter_spacing']['desktop'] ?? null );
				$letter_spacing_tablet  = saykoai_extract_number_from_node( $data['letter_spacing']['tablet'] ?? null );
				$letter_spacing_mobile  = saykoai_extract_number_from_node( $data['letter_spacing']['mobile'] ?? null );
				$letter_spacing_unit    = $data['letter_spacing']['unit'] ?? 'rem';

				if ( $letter_spacing_desktop !== false ) {
					$css .= " --theme-customizer-{$prefix}-letter-spacing: {$letter_spacing_desktop}{$letter_spacing_unit};";
					if ( $letter_spacing_tablet !== false ) {
						$css .= " --theme-customizer-{$prefix}-letter-spacing-tablet: {$letter_spacing_tablet}{$letter_spacing_unit};";
					}
					if ( $letter_spacing_mobile !== false ) {
						$css .= " --theme-customizer-{$prefix}-letter-spacing-mobile: {$letter_spacing_mobile}{$letter_spacing_unit};";
					}
				}

				$text_transform_value = $data['text_transform'] ?? null;
				if ( is_array( $text_transform_value ) ) {
					$t1   = $text_transform_value['group1'] ?? 'none';
					$css .= " --theme-customizer-{$prefix}-text-transform: {$t1};";
				} else {
					$css .= ' --theme-customizer-' . $prefix . '-text-transform: ' . ( $text_transform_value ?? 'none' ) . ';';
				}

				$css .= ' --theme-customizer-' . $prefix . '-text-decoration: ' . ( $data['text_decoration'] ?? 'none' ) . ';';
			}
		}
	}

	return $css;
}