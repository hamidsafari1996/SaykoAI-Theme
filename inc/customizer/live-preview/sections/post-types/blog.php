<?php
/**
 * Dynamic CSS: blog (alongside inc/customizer/options/post-types/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate blog archive CSS variables
 *
 * @return string CSS for blog variables (inner content of :root).
 */
function saykoai_dynamic_css_blog() {
	$css = '';

	$layout_default   = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
	$blog_layout_raw  = get_theme_mod( 'blog_layout', $layout_default );
	$blog_layout_data = is_string( $blog_layout_raw ) ? json_decode( $blog_layout_raw, true ) : $blog_layout_raw;
	$blog_layout      = isset( $blog_layout_data['selected'] ) ? $blog_layout_data['selected'] : 'grid';
	$css .= " --theme-customizer-blog-layout: {$blog_layout};";

	$card_design_default = function_exists( 'saykoai_get_archive_card_design_default' ) ? saykoai_get_archive_card_design_default() : 'editorial';
	$blog_card_design    = get_theme_mod( 'blog_card_design', $card_design_default );
	if ( ! in_array( $blog_card_design, array( 'standard', 'editorial' ), true ) ) {
		$blog_card_design = $card_design_default;
	}
	$css .= " --theme-customizer-blog-card-design: {$blog_card_design};";

	$show_title_default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
	$blog_show_title    = get_theme_mod( 'blog_show_title', $show_title_default ) ? '1' : '0';
	$css .= " --theme-customizer-blog-show-title: {$blog_show_title};";

	$blog_show_image         = get_theme_mod( 'blog_show_image', true ) ? '1' : '0';
	$blog_show_post_title    = get_theme_mod( 'blog_show_post_title', true ) ? '1' : '0';
	$blog_show_excerpt       = get_theme_mod( 'blog_show_excerpt', true ) ? '1' : '0';
	$blog_show_date          = get_theme_mod( 'blog_show_date', true ) ? '1' : '0';
	$blog_show_read_more     = get_theme_mod( 'blog_show_read_more', true ) ? '1' : '0';
	$blog_show_reading_time  = get_theme_mod( 'blog_show_reading_time', true ) ? '1' : '0';

	$css .= " --theme-customizer-blog-show-image: {$blog_show_image};";
	$css .= " --theme-customizer-blog-show-post-title: {$blog_show_post_title};";
	$css .= " --theme-customizer-blog-show-excerpt: {$blog_show_excerpt};";
	$css .= " --theme-customizer-blog-show-date: {$blog_show_date};";
	$css .= " --theme-customizer-blog-show-read-more: {$blog_show_read_more};";
	$css .= " --theme-customizer-blog-show-reading-time: {$blog_show_reading_time};";

	$blog_page_title_color = get_theme_mod( 'blog_page_title_color', '#1f2937' );
	$css .= " --theme-customizer-blog-page-title-color: {$blog_page_title_color};";

	$blog_card_bg_color = get_theme_mod( 'blog_card_bg_color', '#ffffff' );
	$css .= " --theme-customizer-blog-card-bg-color: {$blog_card_bg_color};";

	$posts_per_page_default = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 5;
	$blog_posts_per_page    = get_theme_mod( 'blog_posts_per_page', $posts_per_page_default );
	$css .= " --theme-customizer-blog-posts-per-page: {$blog_posts_per_page};";

	$blog_post_title_link_typography = get_theme_mod( 'blog_post_title_link_typography', '' );
	if ( $blog_post_title_link_typography ) {
		$data = is_array( $blog_post_title_link_typography ) ? $blog_post_title_link_typography : json_decode( $blog_post_title_link_typography, true );
		if ( $data && is_array( $data ) ) {
			$font_family = $data['font_family'] ?? 'System Default';
			$css .= ' --theme-customizer-blog-post-title-link-font-family: ' . saykoai_generate_font_family_css( $font_family ) . ';';
			$css .= ' --theme-customizer-blog-post-title-link-font-weight: ' . ( $data['font_weight'] ?? '400' ) . ';';
			$css .= ' --theme-customizer-blog-post-title-link-font-style: ' . ( $data['font_style'] ?? 'normal' ) . ';';

			$font_size_desktop = saykoai_extract_number_from_node( $data['font_size']['desktop'] ?? null );
			$font_size_tablet  = saykoai_extract_number_from_node( $data['font_size']['tablet'] ?? null );
			$font_size_mobile  = saykoai_extract_number_from_node( $data['font_size']['mobile'] ?? null );
			$font_size_unit    = $data['font_size']['unit'] ?? 'px';
			if ( false !== $font_size_desktop ) {
				$css .= " --theme-customizer-blog-post-title-link-font-size: {$font_size_desktop}{$font_size_unit};";
			}
			if ( false !== $font_size_tablet ) {
				$css .= " --theme-customizer-blog-post-title-link-font-size-tablet: {$font_size_tablet}{$font_size_unit};";
			}
			if ( false !== $font_size_mobile ) {
				$css .= " --theme-customizer-blog-post-title-link-font-size-mobile: {$font_size_mobile}{$font_size_unit};";
			}

			$line_height_desktop = saykoai_extract_number_from_node( $data['line_height']['desktop'] ?? null );
			$line_height_tablet  = saykoai_extract_number_from_node( $data['line_height']['tablet'] ?? null );
			$line_height_mobile  = saykoai_extract_number_from_node( $data['line_height']['mobile'] ?? null );
			$line_height_unit    = $data['line_height']['unit'] ?? '';
			if ( false !== $line_height_desktop ) {
				$css .= " --theme-customizer-blog-post-title-link-line-height: {$line_height_desktop}{$line_height_unit};";
			}
			if ( false !== $line_height_tablet ) {
				$css .= " --theme-customizer-blog-post-title-link-line-height-tablet: {$line_height_tablet}{$line_height_unit};";
			}
			if ( false !== $line_height_mobile ) {
				$css .= " --theme-customizer-blog-post-title-link-line-height-mobile: {$line_height_mobile}{$line_height_unit};";
			}

			$letter_spacing_desktop = saykoai_extract_number_from_node( $data['letter_spacing']['desktop'] ?? null );
			$letter_spacing_tablet  = saykoai_extract_number_from_node( $data['letter_spacing']['tablet'] ?? null );
			$letter_spacing_mobile  = saykoai_extract_number_from_node( $data['letter_spacing']['mobile'] ?? null );
			$letter_spacing_unit    = $data['letter_spacing']['unit'] ?? 'px';
			if ( false !== $letter_spacing_desktop ) {
				$css .= " --theme-customizer-blog-post-title-link-letter-spacing: {$letter_spacing_desktop}{$letter_spacing_unit};";
			}
			if ( false !== $letter_spacing_tablet ) {
				$css .= " --theme-customizer-blog-post-title-link-letter-spacing-tablet: {$letter_spacing_tablet}{$letter_spacing_unit};";
			}
			if ( false !== $letter_spacing_mobile ) {
				$css .= " --theme-customizer-blog-post-title-link-letter-spacing-mobile: {$letter_spacing_mobile}{$letter_spacing_unit};";
			}

			$text_transform = $data['text_transform'] ?? 'none';
			$css .= ' --theme-customizer-blog-post-title-link-text-transform: ' . ( is_array( $text_transform ) ? ( $text_transform['group1'] ?? 'none' ) : $text_transform ) . ';';
			$css .= ' --theme-customizer-blog-post-title-link-text-decoration: ' . ( $data['text_decoration'] ?? 'none' ) . ';';
		}
	}

	// Card border radius
	$blog_card_border_radius = get_theme_mod( 'blog_card_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $blog_card_border_radius ) {
		$radius_data = is_string( $blog_card_border_radius ) ? json_decode( $blog_card_border_radius, true ) : $blog_card_border_radius;
		if ( $radius_data && is_array( $radius_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $radius_data[ $device ] ) && is_array( $radius_data[ $device ] ) ) {
					$r = $radius_data[ $device ];
					$u = $r['unit'] ?? 'px';
					$tl = $r['top'] ?? 8;
					$tr = $r['right'] ?? 8;
					$br = $r['bottom'] ?? 8;
					$bl = $r['left'] ?? 8;
					$css .= " --theme-customizer-blog-card-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
				} else {
					$css .= " --theme-customizer-blog-card-border-radius{$suffix}: 8px;";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-blog-card-border-radius: 8px;';
		$css .= ' --theme-customizer-blog-card-border-radius-tablet: 8px;';
		$css .= ' --theme-customizer-blog-card-border-radius-mobile: 8px;';
	}

	// Image border radius
	$blog_image_border_radius = get_theme_mod( 'blog_image_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $blog_image_border_radius ) {
		$img_data = is_string( $blog_image_border_radius ) ? json_decode( $blog_image_border_radius, true ) : $blog_image_border_radius;
		if ( $img_data && is_array( $img_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $img_data[ $device ] ) && is_array( $img_data[ $device ] ) ) {
					$r = $img_data[ $device ];
					$u = $r['unit'] ?? 'px';
					$tl = $r['top'] ?? 4;
					$tr = $r['right'] ?? 4;
					$br = $r['bottom'] ?? 4;
					$bl = $r['left'] ?? 4;
					$css .= " --theme-customizer-blog-image-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
				} else {
					$css .= " --theme-customizer-blog-image-border-radius{$suffix}: 4px;";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-blog-image-border-radius: 4px;';
		$css .= ' --theme-customizer-blog-image-border-radius-tablet: 4px;';
		$css .= ' --theme-customizer-blog-image-border-radius-mobile: 4px;';
	}

	$blog_border_style = get_theme_mod( 'blog_border_style', 'solid' );
	$css .= " --theme-customizer-blog-border-style: {$blog_border_style};";

	// Border width
	$blog_border_width = get_theme_mod( 'blog_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $blog_border_width ) {
		$border_data = is_string( $blog_border_width ) ? json_decode( $blog_border_width, true ) : $blog_border_width;
		if ( $border_data && is_array( $border_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-tablet';
				if ( 'mobile' === $device ) {
					$suffix = '-mobile';
				}
				if ( isset( $border_data[ $device ] ) && is_array( $border_data[ $device ] ) ) {
					$d = $border_data[ $device ];
					$u = $d['unit'] ?? 'px';
					$top    = $d['top'] ?? 1;
					$right  = $d['right'] ?? 1;
					$bottom = $d['bottom'] ?? 1;
					$left   = $d['left'] ?? 1;
					if ( 'desktop' === $device ) {
						$css .= " --theme-customizer-blog-border-width-top: {$top}{$u};";
						$css .= " --theme-customizer-blog-border-width-right: {$right}{$u};";
						$css .= " --theme-customizer-blog-border-width-bottom: {$bottom}{$u};";
						$css .= " --theme-customizer-blog-border-width-left: {$left}{$u};";
					}
					$css .= " --theme-customizer-blog-border-width{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
				} else {
					$css .= " --theme-customizer-blog-border-width{$suffix}: 1px;";
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-blog-border-width: 1px;';
		$css .= ' --theme-customizer-blog-border-width-tablet: 1px;';
		$css .= ' --theme-customizer-blog-border-width-mobile: 1px;';
	}

	$blog_border_color = get_theme_mod( 'blog_border_color', '#e5e7eb' );
	$css .= " --theme-customizer-blog-border-color: {$blog_border_color};";

	$add_responsive_spacing_vars = static function( $setting_id, $variable_name, $defaults ) use ( &$css ) {
		$value = get_theme_mod( $setting_id, wp_json_encode( array(
			'desktop'        => $defaults['desktop'],
			'tablet'         => $defaults['tablet'],
			'mobile'         => $defaults['mobile'],
			'_is_responsive' => true,
		) ) );
		$data = is_string( $value ) ? json_decode( $value, true ) : $value;

		if ( ! is_array( $data ) ) {
			$data = array();
		}

		foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
			$suffix = 'desktop' === $device ? '' : '-' . $device;
			$device_data = isset( $data[ $device ] ) && is_array( $data[ $device ] ) ? $data[ $device ] : $defaults[ $device ];
			$unit = $device_data['unit'] ?? $defaults[ $device ]['unit'];
			$top = $device_data['top'] ?? $defaults[ $device ]['top'];
			$right = $device_data['right'] ?? $defaults[ $device ]['right'];
			$bottom = $device_data['bottom'] ?? $defaults[ $device ]['bottom'];
			$left = $device_data['left'] ?? $defaults[ $device ]['left'];

			$css .= " --theme-customizer-blog-{$variable_name}{$suffix}: {$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit};";
		}
	};

	$blog_title_color        = get_theme_mod( 'blog_title_color', '#1f2937' );
	$blog_title_hover_color  = get_theme_mod( 'blog_title_hover_color', '#2563eb' );
	$post_category_defaults = function_exists( 'saykoai_get_post_category_defaults' ) ? saykoai_get_post_category_defaults() : array(
		'color'          => '#9ca3af',
		'hover_color'    => '#9ca3af',
		'bg_color'       => 'rgba(0, 0, 0, 0)',
		'bg_hover_color' => 'rgba(0, 0, 0, 0)',
	);
	$blog_post_category_color            = get_theme_mod( 'blog_post_category_color', $post_category_defaults['color'] );
	$blog_post_category_hover_color      = get_theme_mod( 'blog_post_category_hover_color', $post_category_defaults['hover_color'] );
	$blog_post_category_bg_color         = get_theme_mod( 'blog_post_category_bg_color', $post_category_defaults['bg_color'] );
	$blog_post_category_bg_hover_color   = get_theme_mod( 'blog_post_category_bg_hover_color', $post_category_defaults['bg_hover_color'] );
	$blog_post_category_border_style = get_theme_mod( 'blog_post_category_border_style', 'none' );
	$blog_post_category_border_color = get_theme_mod( 'blog_post_category_border_color', 'rgba(0, 0, 0, 0)' );
	$blog_post_category_border_hover_color = get_theme_mod( 'blog_post_category_border_hover_color', 'rgba(0, 0, 0, 0)' );
	$blog_description_color  = get_theme_mod( 'blog_description_color', '#6b7280' );
	$blog_date_color         = get_theme_mod( 'blog_date_color', '#9ca3af' );
	$blog_reading_time_color = get_theme_mod( 'blog_reading_time_color', '#9ca3af' );
	$css .= " --theme-customizer-blog-title-color: {$blog_title_color};";
	$css .= " --theme-customizer-blog-title-hover-color: {$blog_title_hover_color};";
	$css .= " --theme-customizer-blog-post-category-color: {$blog_post_category_color};";
	$css .= " --theme-customizer-blog-post-category-hover-color: {$blog_post_category_hover_color};";
	$css .= " --theme-customizer-blog-post-category-bg-color: {$blog_post_category_bg_color};";
	$css .= " --theme-customizer-blog-post-category-bg-hover-color: {$blog_post_category_bg_hover_color};";
	$css .= " --theme-customizer-blog-post-category-border-style: {$blog_post_category_border_style};";
	$css .= " --theme-customizer-blog-post-category-border-color: {$blog_post_category_border_color};";
	$css .= " --theme-customizer-blog-post-category-border-hover-color: {$blog_post_category_border_hover_color};";
	$css .= " --theme-customizer-blog-description-color: {$blog_description_color};";
	$css .= " --theme-customizer-blog-date-color: {$blog_date_color};";
	$css .= " --theme-customizer-blog-reading-time-color: {$blog_reading_time_color};";

	$add_responsive_spacing_vars( 'blog_post_category_padding', 'post-category-padding', array(
		'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
	) );
	$add_responsive_spacing_vars( 'blog_post_category_spacing', 'post-category-spacing', array(
		'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
	) );
	$add_responsive_spacing_vars( 'blog_post_category_border_width', 'post-category-border-width', array(
		'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'tablet'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
		'mobile'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ),
	) );
	$add_responsive_spacing_vars( 'blog_post_category_border_radius', 'post-category-border-radius', array(
		'desktop' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'  => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'  => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
	) );

	$read_more_defaults = function_exists( 'saykoai_get_archive_read_more_color_defaults' ) ? saykoai_get_archive_read_more_color_defaults() : array(
		'bg_color'           => '#66c71c',
		'bg_hover_color'     => '#52a816',
		'border_color'       => '#66c71c',
		'border_hover_color' => '#52a816',
	);
	$read_more_bg_color         = get_theme_mod( 'blog_read_more_bg_color', $read_more_defaults['bg_color'] );
	$read_more_bg_hover_color   = get_theme_mod( 'blog_read_more_bg_hover_color', $read_more_defaults['bg_hover_color'] );
	$read_more_text_color       = get_theme_mod( 'blog_read_more_text_color', '#ffffff' );
	$read_more_text_hover_color = get_theme_mod( 'blog_read_more_text_hover_color', '#ffffff' );
	$read_more_border_style     = get_theme_mod( 'blog_read_more_border_style', 'solid' );
	$read_more_border_width     = get_theme_mod( 'blog_read_more_border_width', 1 );
	$read_more_border_color     = get_theme_mod( 'blog_read_more_border_color', $read_more_defaults['border_color'] );
	$read_more_border_hover     = get_theme_mod( 'blog_read_more_border_hover_color', $read_more_defaults['border_hover_color'] );

	$css .= " --theme-customizer-blog-read-more-bg-color: {$read_more_bg_color};";
	$css .= " --theme-customizer-blog-read-more-bg-hover-color: {$read_more_bg_hover_color};";
	$css .= " --theme-customizer-blog-read-more-text-color: {$read_more_text_color};";
	$css .= " --theme-customizer-blog-read-more-text-hover-color: {$read_more_text_hover_color};";
	$css .= " --theme-customizer-blog-read-more-border-style: {$read_more_border_style};";
	$css .= " --theme-customizer-blog-read-more-border-width: {$read_more_border_width}px;";
	$css .= " --theme-customizer-blog-read-more-border-color: {$read_more_border_color};";
	$css .= " --theme-customizer-blog-read-more-border-hover-color: {$read_more_border_hover};";

	// Read more border radius
	$read_more_border_radius = get_theme_mod( 'blog_read_more_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $read_more_border_radius ) {
		$radius_data = is_string( $read_more_border_radius ) ? json_decode( $read_more_border_radius, true ) : $read_more_border_radius;
		if ( $radius_data && is_array( $radius_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $radius_data[ $device ] ) && is_array( $radius_data[ $device ] ) ) {
					$d   = $radius_data[ $device ];
					$u   = $d['unit'] ?? 'px';
					$tl  = ( $d['top'] ?? 4 ) . $u;
					$tr  = ( $d['right'] ?? 4 ) . $u;
					$br  = ( $d['bottom'] ?? 4 ) . $u;
					$bl  = ( $d['left'] ?? 4 ) . $u;
					$css .= " --theme-customizer-blog-read-more-border-radius{$suffix}: {$tl} {$tr} {$br} {$bl};";
				}
			}
		}
	}

	// Card inner padding (not grid gaps)
	$pad_default = function_exists( 'saykoai_get_archive_card_spacing_default' ) ? (int) saykoai_get_archive_card_spacing_default() : 30;
	$card_spacing_default = function_exists( 'saykoai_get_archive_card_spacing_default_json' )
		? saykoai_get_archive_card_spacing_default_json()
		: json_encode( array(
			'desktop'        => array( 'top' => $pad_default, 'right' => $pad_default, 'bottom' => $pad_default, 'left' => $pad_default, 'linked' => false, 'unit' => 'px' ),
			'tablet'         => array( 'top' => $pad_default, 'right' => $pad_default, 'bottom' => $pad_default, 'left' => $pad_default, 'linked' => false, 'unit' => 'px' ),
			'mobile'         => array( 'top' => $pad_default, 'right' => $pad_default, 'bottom' => $pad_default, 'left' => $pad_default, 'linked' => false, 'unit' => 'px' ),
			'_is_responsive' => true,
		) );
	$blog_card_spacing = get_theme_mod( 'blog_card_spacing', $card_spacing_default );

	if ( $blog_card_spacing ) {
		$spacing_data = is_string( $blog_card_spacing ) ? json_decode( $blog_card_spacing, true ) : $blog_card_spacing;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
					$d       = $spacing_data[ $device ];
					$u       = $d['unit'] ?? 'px';
					$top     = $d['top'] ?? $pad_default;
					$right   = $d['right'] ?? $pad_default;
					$bottom  = $d['bottom'] ?? $pad_default;
					$left    = $d['left'] ?? $pad_default;
					$css    .= " --theme-customizer-blog-post-card-spacing{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
					$css    .= " --theme-customizer-blog-post-card-spacing-top{$suffix}: {$top}{$u};";
					$css    .= " --theme-customizer-blog-post-card-spacing-right{$suffix}: {$right}{$u};";
					$css    .= " --theme-customizer-blog-post-card-spacing-bottom{$suffix}: {$bottom}{$u};";
					$css    .= " --theme-customizer-blog-post-card-spacing-left{$suffix}: {$left}{$u};";
				} else {
					$css .= " --theme-customizer-blog-post-card-spacing{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-blog-post-card-spacing-top{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-blog-post-card-spacing-right{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-blog-post-card-spacing-bottom{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-blog-post-card-spacing-left{$suffix}: {$pad_default}px;";
				}
			}
		}
	} else {
		$css .= " --theme-customizer-blog-post-card-spacing: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-tablet: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-mobile: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-top: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-right: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-bottom: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-left: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-top-tablet: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-right-tablet: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-bottom-tablet: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-left-tablet: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-top-mobile: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-right-mobile: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-bottom-mobile: {$pad_default}px;";
		$css .= " --theme-customizer-blog-post-card-spacing-left-mobile: {$pad_default}px;";
	}

	$card_gap_default = function_exists( 'saykoai_get_archive_card_gap_default' ) ? (int) saykoai_get_archive_card_gap_default() : 25;
	$blog_row_gap     = (int) get_theme_mod( 'blog_row_gap', $card_gap_default );
	$blog_column_gap  = (int) get_theme_mod( 'blog_column_gap', $card_gap_default );
	$css             .= " --theme-customizer-blog-row-gap: {$blog_row_gap}px;";
	$css             .= " --theme-customizer-blog-column-gap: {$blog_column_gap}px;";

	// Blog listing outer padding
	$archive_page_padding = get_theme_mod( 'blog_archive_page_padding', json_encode( array(
		'desktop'        => array( 'top' => 6, 'right' => 0, 'bottom' => 6, 'left' => 0, 'unit' => 'rem' ),
		'tablet'         => array( 'top' => 4, 'right' => 0, 'bottom' => 4, 'left' => 0, 'unit' => 'rem' ),
		'mobile'         => array( 'top' => 2, 'right' => 0, 'bottom' => 2, 'left' => 0, 'unit' => 'rem' ),
		'_is_responsive' => true,
	) ) );

	if ( $archive_page_padding ) {
		$spacing_data = is_string( $archive_page_padding ) ? json_decode( $archive_page_padding, true ) : $archive_page_padding;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			if ( isset( $spacing_data['top'], $spacing_data['right'], $spacing_data['bottom'], $spacing_data['left'] ) ) {
				$u       = $spacing_data['unit'] ?? 'rem';
				$top     = $spacing_data['top'];
				$right   = $spacing_data['right'];
				$bottom  = $spacing_data['bottom'];
				$left    = $spacing_data['left'];
				$spacing = "{$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u}";
				$css    .= " --theme-customizer-archive-page-padding: {$spacing};";
				$css    .= " --theme-customizer-archive-page-padding-tablet: {$spacing};";
				$css    .= " --theme-customizer-archive-page-padding-mobile: {$spacing};";
				$css    .= " --theme-customizer-blog-card-spacing: {$spacing};";
				$css    .= " --theme-customizer-blog-card-spacing-tablet: {$spacing};";
				$css    .= " --theme-customizer-blog-card-spacing-mobile: {$spacing};";
			} else {
				foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
					$suffix = 'desktop' === $device ? '' : '-' . $device;
					if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
						$d       = $spacing_data[ $device ];
						$u       = $d['unit'] ?? 'px';
						$top     = $d['top'] ?? ( 'desktop' === $device ? 6 : ( 'tablet' === $device ? 4 : 2 ) );
						$right   = $d['right'] ?? 0;
						$bottom  = $d['bottom'] ?? ( 'desktop' === $device ? 6 : ( 'tablet' === $device ? 4 : 2 ) );
						$left    = $d['left'] ?? 0;
						$spacing = "{$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u}";
						$css    .= " --theme-customizer-archive-page-padding{$suffix}: {$spacing};";
						$css    .= " --theme-customizer-blog-card-spacing{$suffix}: {$spacing};";
					} else {
						$val = 'desktop' === $device ? '6rem 0' : ( 'tablet' === $device ? '4rem 0' : '2rem 0' );
						$css .= " --theme-customizer-archive-page-padding{$suffix}: {$val};";
						$css .= " --theme-customizer-blog-card-spacing{$suffix}: {$val};";
					}
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-archive-page-padding: 6rem 0;';
		$css .= ' --theme-customizer-archive-page-padding-tablet: 4rem 0;';
		$css .= ' --theme-customizer-archive-page-padding-mobile: 2rem 0;';
		$css .= ' --theme-customizer-blog-card-spacing: 6rem 0;';
		$css .= ' --theme-customizer-blog-card-spacing-tablet: 4rem 0;';
		$css .= ' --theme-customizer-blog-card-spacing-mobile: 2rem 0;';
	}

	return $css;
}