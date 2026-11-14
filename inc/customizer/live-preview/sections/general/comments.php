<?php
/**
 * Dynamic CSS: Comments (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate comments CSS variables.
 *
 * @return string CSS for comments variables (inner content of :root).
 */
function saykoai_dynamic_css_comments() {
	$css = '';

	$comments_count_color = saykoai_theme_mod( 'comments_count_color', '#1f2937' );
	$css .= " --theme-customizer-comments-count-color: {$comments_count_color};";

	$comments_text_color = saykoai_theme_mod( 'comments_text_color', '#374151' );
	$css .= " --theme-customizer-comments-text-color: {$comments_text_color};";

	$comments_meta_color = saykoai_theme_mod( 'comments_meta_color', '#6b7280' );
	$css .= " --theme-customizer-comments-meta-color: {$comments_meta_color};";

	$comments_meta_footer_bg_color = saykoai_theme_mod( 'comments_meta_footer_bg_color', 'rgba(0, 0, 0, 0)' );
	$css .= ' --theme-customizer-comments-meta-footer-bg-color: ' . esc_attr( $comments_meta_footer_bg_color ) . ';';

	$comments_item_bg_color = saykoai_theme_mod( 'comments_item_bg_color', '#f9fafb' );
	$css .= " --theme-customizer-comments-item-bg-color: {$comments_item_bg_color};";

	$comments_border_default    = function_exists( 'saykoai_get_comments_border_color_default' ) ? saykoai_get_comments_border_color_default() : '#e1e8ed';
	$comments_item_border_color = saykoai_theme_mod( 'comments_item_border_color', $comments_border_default );
	$css .= " --theme-customizer-comments-item-border-color: {$comments_item_border_color};";

	$comments_item_border_width = saykoai_theme_mod(
		'comments_item_border_width',
		wp_json_encode(
			array(
				'desktop'        => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'unit'   => 'px',
				),
				'tablet'         => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'unit'   => 'px',
				),
				'mobile'         => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'unit'   => 'px',
				),
				'_is_responsive' => true,
			)
		)
	);

	if ( $comments_item_border_width ) {
		$border_data = is_string( $comments_item_border_width ) ? json_decode( $comments_item_border_width, true ) : $comments_item_border_width;
		if ( $border_data && is_array( $border_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-tablet';
				if ( 'mobile' === $device ) {
					$suffix = '-mobile';
				}
				if ( isset( $border_data[ $device ] ) && is_array( $border_data[ $device ] ) ) {
					$box    = $border_data[ $device ];
					$unit   = $box['unit'] ?? 'px';
					$top    = $box['top'] ?? 1;
					$right  = $box['right'] ?? 1;
					$bottom = $box['bottom'] ?? 1;
					$left   = $box['left'] ?? 1;
					if ( 'desktop' === $device ) {
						$css .= " --theme-customizer-comments-item-border-width-top: {$top}{$unit};";
						$css .= " --theme-customizer-comments-item-border-width-right: {$right}{$unit};";
						$css .= " --theme-customizer-comments-item-border-width-bottom: {$bottom}{$unit};";
						$css .= " --theme-customizer-comments-item-border-width-left: {$left}{$unit};";
					}
					$css .= " --theme-customizer-comments-item-border-width{$suffix}: {$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit};";
				} else {
					$css .= " --theme-customizer-comments-item-border-width{$suffix}: 1px;";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-comments-item-border-width: 1px;';
		$css .= ' --theme-customizer-comments-item-border-width-tablet: 1px;';
		$css .= ' --theme-customizer-comments-item-border-width-mobile: 1px;';
	}

	$comments_item_border_radius = saykoai_theme_mod( 'comments_item_border_radius', 8 );
	if ( is_numeric( $comments_item_border_radius ) ) {
		$css .= ' --theme-customizer-comments-item-border-radius: ' . (float) $comments_item_border_radius . 'px;';
	}

	$comments_side_border_width = saykoai_theme_mod( 'comments_side_border_width', 1 );
	if ( is_numeric( $comments_side_border_width ) ) {
		$css .= ' --theme-customizer-comments-side-border-width: ' . (float) $comments_side_border_width . 'px;';
	}

	$comments_side_border_color = saykoai_theme_mod( 'comments_side_border_color', $comments_border_default );
	$css .= ' --theme-customizer-comments-side-border-color: ' . esc_attr( $comments_side_border_color ) . ';';

	$comments_form_label_color = saykoai_theme_mod( 'comments_form_label_color', '#374151' );
	$css .= " --theme-customizer-comments-form-label-color: {$comments_form_label_color};";

	$comments_textarea_height = saykoai_theme_mod( 'comments_textarea_height', 120 );
	if ( is_numeric( $comments_textarea_height ) ) {
		$css .= ' --theme-customizer-comments-textarea-min-height: ' . (float) $comments_textarea_height . 'px;';
	}

	$comments_area_spacing = saykoai_theme_mod( 'comments_area_spacing', '' );
	if ( $comments_area_spacing ) {
		$data = is_string( $comments_area_spacing ) ? json_decode( $comments_area_spacing, true ) : $comments_area_spacing;
		if ( is_array( $data ) && ! empty( $data['_is_responsive'] ) ) {
			$d = saykoai_extract_number( $data['desktop']['top'] ?? $data['desktop'] ?? null );
			$t = saykoai_extract_number( $data['tablet']['top'] ?? $data['tablet'] ?? null );
			$m = saykoai_extract_number( $data['mobile']['top'] ?? $data['mobile'] ?? null );
			$unit = 'px';
			if ( isset( $data['desktop']['unit'] ) && is_string( $data['desktop']['unit'] ) ) {
				$unit = $data['desktop']['unit'];
			}

			if ( $d !== false ) {
				if ( $t === false ) {
					$t = $d;
				}
				if ( $m === false ) {
					$m = $d;
				}
				$css .= " --theme-customizer-comments-area-margin-top: {$d}{$unit};";
				$css .= " --theme-customizer-comments-area-margin-top-tablet: {$t}{$unit};";
				$css .= " --theme-customizer-comments-area-margin-top-mobile: {$m}{$unit};";
			}
		}
	}

	$comments_show_avatars = saykoai_theme_mod( 'comments_show_avatars', true ) ? '1' : '0';
	$css .= " --theme-customizer-comments-show-avatars: {$comments_show_avatars};";

	$comments_show_dates = saykoai_theme_mod( 'comments_show_dates', true ) ? '1' : '0';
	$css .= " --theme-customizer-comments-show-dates: {$comments_show_dates};";

	// Post Comment submit button.
	$css .= ' --theme-customizer-comments-submit-font-color: ' . esc_attr( saykoai_theme_mod( 'comments_submit_font_color', '#ffffff' ) ) . ';';
	$css .= ' --theme-customizer-comments-submit-font-hover-color: ' . esc_attr( saykoai_theme_mod( 'comments_submit_font_hover_color', '#ffffff' ) ) . ';';
	$submit_bg_defaults = function_exists( 'saykoai_get_comments_submit_bg_defaults' ) ? saykoai_get_comments_submit_bg_defaults() : array(
		'bg_color'       => '#66c71c',
		'bg_hover_color' => '#52a816',
	);
	$css .= ' --theme-customizer-comments-submit-bg-color: ' . esc_attr( saykoai_theme_mod( 'comments_submit_bg_color', $submit_bg_defaults['bg_color'] ) ) . ';';
	$css .= ' --theme-customizer-comments-submit-bg-hover-color: ' . esc_attr( saykoai_theme_mod( 'comments_submit_bg_hover_color', $submit_bg_defaults['bg_hover_color'] ) ) . ';';
	$css .= ' --theme-customizer-comments-submit-border-style: ' . esc_attr( saykoai_theme_mod( 'comments_submit_border_style', 'solid' ) ) . ';';

	$submit_border_width = saykoai_theme_mod( 'comments_submit_border_width', 1 );
	if ( is_numeric( $submit_border_width ) ) {
		$css .= ' --theme-customizer-comments-submit-border-width: ' . (float) $submit_border_width . 'px;';
	}

	$submit_border_defaults = function_exists( 'saykoai_get_comments_submit_border_defaults' ) ? saykoai_get_comments_submit_border_defaults() : array(
		'border_color'       => '#66c71c',
		'border_hover_color' => '#52a816',
	);
	$css .= ' --theme-customizer-comments-submit-border-color: ' . esc_attr( saykoai_theme_mod( 'comments_submit_border_color', $submit_border_defaults['border_color'] ) ) . ';';
	$css .= ' --theme-customizer-comments-submit-border-hover-color: ' . esc_attr( saykoai_theme_mod( 'comments_submit_border_hover_color', $submit_border_defaults['border_hover_color'] ) ) . ';';

	$submit_padding_default = function_exists( 'saykoai_get_comments_submit_padding_default_json' ) ? saykoai_get_comments_submit_padding_default_json() : '';
	saykoai_dynamic_css_append_responsive_sides( $css, saykoai_theme_mod( 'comments_submit_padding', $submit_padding_default ), 'comments-submit-padding' );
	saykoai_dynamic_css_append_responsive_sides( $css, saykoai_theme_mod( 'comments_submit_border_radius', '' ), 'comments-submit-border-radius' );

	return $css;
}
