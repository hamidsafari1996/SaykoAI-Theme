<?php
/**
 * Dynamic CSS: Pagination (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function saykoai_dynamic_css_pagination() {
	$css = '';

	$pagination_gap = saykoai_theme_mod( 'pagination_gap', 2 );
	if ( is_numeric( $pagination_gap ) ) {
		$css .= ' --theme-customizer-pagination-gap: ' . floatval( $pagination_gap ) . 'rem;';
	}

	$spacing_to_css = static function ( $raw, $default ) {
		$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		if ( ! is_array( $data ) ) {
			$data = $default;
		}

		$unit = isset( $data['unit'] ) && is_string( $data['unit'] ) ? $data['unit'] : ( $default['unit'] ?? 'px' );
		$top = is_numeric( $data['top'] ?? null ) ? floatval( $data['top'] ) : floatval( $default['top'] ?? 0 );
		$right = is_numeric( $data['right'] ?? null ) ? floatval( $data['right'] ) : floatval( $default['right'] ?? 0 );
		$bottom = is_numeric( $data['bottom'] ?? null ) ? floatval( $data['bottom'] ) : floatval( $default['bottom'] ?? 0 );
		$left = is_numeric( $data['left'] ?? null ) ? floatval( $data['left'] ) : floatval( $default['left'] ?? 0 );

		return "{$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit}";
	};

	// Pagination Padding
	$pagination_padding = saykoai_theme_mod( 'pagination_padding', json_encode( array(
		'desktop'        => array( 'top' => 40, 'right' => 40, 'bottom' => 40, 'left' => 40, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $pagination_padding ) {
		$spacing_data = is_string( $pagination_padding ) ? json_decode( $pagination_padding, true ) : $pagination_padding;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
					$d    = $spacing_data[ $device ];
					$u    = $d['unit'] ?? 'px';
					$top  = $d['top'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$right  = $d['right'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$bottom = $d['bottom'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$left   = $d['left'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$css .= " --theme-customizer-pagination-padding{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$val = 'desktop' === $device ? '40px 40px 40px 40px' : ( 'tablet' === $device ? '30px 30px 30px 30px' : '20px 20px 20px 20px' );
					$css .= " --theme-customizer-pagination-padding{$suffix}: {$val};";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-pagination-padding: 2rem 0;';
		$css .= ' --theme-customizer-pagination-padding-tablet: 1.5rem 0;';
		$css .= ' --theme-customizer-pagination-padding-mobile: 1rem 0;';
	}

	// Pagination Margin
	$pagination_margin = saykoai_theme_mod( 'pagination_margin', json_encode( array(
		'desktop'        => array( 'top' => 40, 'right' => 40, 'bottom' => 40, 'left' => 40, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );
	if ( $pagination_margin ) {
		$spacing_data = is_string( $pagination_margin ) ? json_decode( $pagination_margin, true ) : $pagination_margin;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
					$d    = $spacing_data[ $device ];
					$u    = $d['unit'] ?? 'px';
					$top  = $d['top'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$right  = $d['right'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$bottom = $d['bottom'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$left   = $d['left'] ?? ( 'desktop' === $device ? 40 : ( 'tablet' === $device ? 30 : 20 ) );
					$css .= " --theme-customizer-pagination-margin{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$val = 'desktop' === $device ? '40px 40px 40px 40px' : ( 'tablet' === $device ? '30px 30px 30px 30px' : '20px 20px 20px 20px' );
					$css .= " --theme-customizer-pagination-margin{$suffix}: {$val};";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-pagination-margin: 0;';
		$css .= ' --theme-customizer-pagination-margin-tablet: 0;';
		$css .= ' --theme-customizer-pagination-margin-mobile: 0;';
	}

	$current_radius = saykoai_theme_mod( 'pagination_current_border_radius', 5 );
	if ( is_numeric( $current_radius ) ) {
		$css .= ' --theme-customizer-pagination-current-border-radius: ' . floatval( $current_radius ) . 'px;';
	}

	$next_previous_radius = saykoai_theme_mod( 'pagination_next_previous_border_radius', 20 );
	if ( is_numeric( $next_previous_radius ) ) {
		$css .= ' --theme-customizer-pagination-next-previous-border-radius: ' . floatval( $next_previous_radius ) . 'px;';
	}

	$css .= ' --theme-customizer-pagination-page-numbers-color: ' . saykoai_theme_mod( 'pagination_page_n_numbers_color', '#333333' ) . ';';
	$css .= ' --theme-customizer-pagination-page-numbers-hover-color: ' . saykoai_theme_mod( 'pagination_page_numbers_hover_color', '#0073aa' ) . ';';
	$css .= ' --theme-customizer-pagination-page-numbers-active-color: ' . saykoai_theme_mod( 'pagination_page_numbers_active_color', '#005177' ) . ';';
	$css .= ' --theme-customizer-pagination-current-bg-color: ' . saykoai_theme_mod( 'pagination_current_bg_color', '#0d0606' ) . ';';
	$css .= ' --theme-customizer-pagination-current-text-color: ' . saykoai_theme_mod( 'pagination_current_text_color', '#ffffff' ) . ';';
	$css .= ' --theme-customizer-pagination-next-previous-bg-color: ' . saykoai_theme_mod( 'pagination_next_previous_bg_color', '#f0f0f0' ) . ';';
	$css .= ' --theme-customizer-pagination-next-previous-hover-bg-color: ' . saykoai_theme_mod( 'pagination_next_previous_hover_bg_color', '#e0e0e0' ) . ';';
	$css .= ' --theme-customizer-pagination-next-previous-active-bg-color: ' . saykoai_theme_mod( 'pagination_next_previous_active_bg_color', '#d0d0d0' ) . ';';

	return $css;
}
