<?php
/**
 * Dynamic CSS: Author Page (alongside inc/customizer/options/post-types/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate author page CSS variables
 *
 * @return string CSS for author page variables (inner content of :root).
 */
function saykoai_dynamic_css_author() {
	$css = '';

	$layout_default   = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
	$author_layout_raw  = get_theme_mod( 'author_layout', $layout_default );
	$author_layout_data = is_string( $author_layout_raw ) ? json_decode( $author_layout_raw, true ) : $author_layout_raw;
	$author_layout      = isset( $author_layout_data['selected'] ) ? $author_layout_data['selected'] : 'grid';
	$css .= " --theme-customizer-author-layout: {$author_layout};";

	$card_design_default = function_exists( 'saykoai_get_archive_card_design_default' ) ? saykoai_get_archive_card_design_default() : 'editorial';
	$author_card_design  = get_theme_mod( 'author_card_design', $card_design_default );
	if ( ! in_array( $author_card_design, array( 'standard', 'editorial' ), true ) ) {
		$author_card_design = $card_design_default;
	}
	$css .= " --theme-customizer-author-card-design: {$author_card_design};";

	$show_title_default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
	$author_show_title  = get_theme_mod( 'author_show_title', $show_title_default ) ? '1' : '0';
	$css .= " --theme-customizer-author-show-title: {$author_show_title};";

	$author_show_image      = get_theme_mod( 'author_show_image', true ) ? '1' : '0';
	$author_show_post_title = get_theme_mod( 'author_show_post_title', true ) ? '1' : '0';
	$author_show_excerpt    = get_theme_mod( 'author_show_excerpt', true ) ? '1' : '0';
	$author_show_date       = get_theme_mod( 'author_show_date', true ) ? '1' : '0';
	$author_show_read_more  = get_theme_mod( 'author_show_read_more', true ) ? '1' : '0';
	$author_show_reading_time = get_theme_mod( 'author_show_reading_time', true ) ? '1' : '0';

	$css .= " --theme-customizer-author-show-image: {$author_show_image};";
	$css .= " --theme-customizer-author-show-post-title: {$author_show_post_title};";
	$css .= " --theme-customizer-author-show-excerpt: {$author_show_excerpt};";
	$css .= " --theme-customizer-author-show-date: {$author_show_date};";
	$css .= " --theme-customizer-author-show-read-more: {$author_show_read_more};";
	$css .= " --theme-customizer-author-show-reading-time: {$author_show_reading_time};";

	$author_page_title_color = get_theme_mod( 'author_page_title_color', '#1f2937' );
	$author_card_bg_color    = get_theme_mod( 'author_card_bg_color', '#ffffff' );
	$posts_per_page_default  = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 5;
	$author_posts_per_page   = get_theme_mod( 'author_posts_per_page', $posts_per_page_default );
	$css .= " --theme-customizer-author-page-title-color: {$author_page_title_color};";
	$css .= " --theme-customizer-author-card-bg-color: {$author_card_bg_color};";
	$css .= " --theme-customizer-author-posts-per-page: {$author_posts_per_page};";

	$add_alias = static function( $name, $value ) use ( &$css ) {
		if ( is_author() ) {
			$css .= " --theme-customizer-categories-{$name}: {$value};";
		}
	};
	$add_alias( 'page-title-color', $author_page_title_color );
	$add_alias( 'card-bg-color', $author_card_bg_color );

	$author_post_title_link_typography = get_theme_mod( 'author_post_title_link_typography', '' );
	if ( $author_post_title_link_typography ) {
		$data = is_array( $author_post_title_link_typography ) ? $author_post_title_link_typography : json_decode( $author_post_title_link_typography, true );
		if ( $data && is_array( $data ) ) {
			$add_typography_var = static function( $name, $value ) use ( &$css, $add_alias ) {
				$css .= " --theme-customizer-author-post-title-link-{$name}: {$value};";
				$add_alias( "post-title-link-{$name}", $value );
			};

			$font_family = $data['font_family'] ?? 'System Default';
			$add_typography_var( 'font-family', saykoai_generate_font_family_css( $font_family ) );
			$add_typography_var( 'font-weight', $data['font_weight'] ?? '400' );
			$add_typography_var( 'font-style', $data['font_style'] ?? 'normal' );

			$font_size_desktop = saykoai_extract_number_from_node( $data['font_size']['desktop'] ?? null );
			$font_size_tablet  = saykoai_extract_number_from_node( $data['font_size']['tablet'] ?? null );
			$font_size_mobile  = saykoai_extract_number_from_node( $data['font_size']['mobile'] ?? null );
			$font_size_unit    = $data['font_size']['unit'] ?? 'px';
			if ( false !== $font_size_desktop ) {
				$add_typography_var( 'font-size', "{$font_size_desktop}{$font_size_unit}" );
			}
			if ( false !== $font_size_tablet ) {
				$add_typography_var( 'font-size-tablet', "{$font_size_tablet}{$font_size_unit}" );
			}
			if ( false !== $font_size_mobile ) {
				$add_typography_var( 'font-size-mobile', "{$font_size_mobile}{$font_size_unit}" );
			}

			$line_height_desktop = saykoai_extract_number_from_node( $data['line_height']['desktop'] ?? null );
			$line_height_tablet  = saykoai_extract_number_from_node( $data['line_height']['tablet'] ?? null );
			$line_height_mobile  = saykoai_extract_number_from_node( $data['line_height']['mobile'] ?? null );
			$line_height_unit    = $data['line_height']['unit'] ?? '';
			if ( false !== $line_height_desktop ) {
				$add_typography_var( 'line-height', "{$line_height_desktop}{$line_height_unit}" );
			}
			if ( false !== $line_height_tablet ) {
				$add_typography_var( 'line-height-tablet', "{$line_height_tablet}{$line_height_unit}" );
			}
			if ( false !== $line_height_mobile ) {
				$add_typography_var( 'line-height-mobile', "{$line_height_mobile}{$line_height_unit}" );
			}

			$letter_spacing_desktop = saykoai_extract_number_from_node( $data['letter_spacing']['desktop'] ?? null );
			$letter_spacing_tablet  = saykoai_extract_number_from_node( $data['letter_spacing']['tablet'] ?? null );
			$letter_spacing_mobile  = saykoai_extract_number_from_node( $data['letter_spacing']['mobile'] ?? null );
			$letter_spacing_unit    = $data['letter_spacing']['unit'] ?? 'px';
			if ( false !== $letter_spacing_desktop ) {
				$add_typography_var( 'letter-spacing', "{$letter_spacing_desktop}{$letter_spacing_unit}" );
			}
			if ( false !== $letter_spacing_tablet ) {
				$add_typography_var( 'letter-spacing-tablet', "{$letter_spacing_tablet}{$letter_spacing_unit}" );
			}
			if ( false !== $letter_spacing_mobile ) {
				$add_typography_var( 'letter-spacing-mobile', "{$letter_spacing_mobile}{$letter_spacing_unit}" );
			}

			$text_transform = $data['text_transform'] ?? 'none';
			$add_typography_var( 'text-transform', is_array( $text_transform ) ? ( $text_transform['group1'] ?? 'none' ) : $text_transform );
			$add_typography_var( 'text-decoration', $data['text_decoration'] ?? 'none' );
		}
	}

	$add_author_archive_padding = static function() use ( &$css ) {
		$archive_page_padding = get_theme_mod( 'author_archive_page_padding', wp_json_encode( array(
			'desktop'        => array( 'top' => 6, 'right' => 0, 'bottom' => 6, 'left' => 0, 'unit' => 'rem' ),
			'tablet'         => array( 'top' => 4, 'right' => 0, 'bottom' => 4, 'left' => 0, 'unit' => 'rem' ),
			'mobile'         => array( 'top' => 2, 'right' => 0, 'bottom' => 2, 'left' => 0, 'unit' => 'rem' ),
			'_is_responsive' => true,
		) ) );
		$padding_data = is_string( $archive_page_padding ) ? json_decode( $archive_page_padding, true ) : $archive_page_padding;

		if ( ! is_array( $padding_data ) ) {
			return;
		}

		$add_spacing = static function( $suffix, $spacing ) use ( &$css ) {
			$css .= " --theme-customizer-author-archive-page-padding{$suffix}: {$spacing};";
			if ( is_author() ) {
				$css .= " --theme-customizer-archive-page-padding{$suffix}: {$spacing};";
				$css .= " --theme-customizer-categories-card-spacing{$suffix}: {$spacing};";
			}
		};

		if ( isset( $padding_data['top'], $padding_data['right'], $padding_data['bottom'], $padding_data['left'] ) ) {
			$unit    = $padding_data['unit'] ?? 'rem';
			$spacing = ( $padding_data['top'] ?? 6 ) . $unit . ' ' . ( $padding_data['right'] ?? 0 ) . $unit . ' ' . ( $padding_data['bottom'] ?? 6 ) . $unit . ' ' . ( $padding_data['left'] ?? 0 ) . $unit;
			$add_spacing( '', $spacing );
			$add_spacing( '-tablet', $spacing );
			$add_spacing( '-mobile', $spacing );
			return;
		}

		foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
			$suffix = 'desktop' === $device ? '' : '-' . $device;
			$data   = isset( $padding_data[ $device ] ) && is_array( $padding_data[ $device ] ) ? $padding_data[ $device ] : array();
			$unit   = $data['unit'] ?? 'rem';
			$top    = $data['top'] ?? ( 'desktop' === $device ? 6 : ( 'tablet' === $device ? 4 : 2 ) );
			$right  = $data['right'] ?? 0;
			$bottom = $data['bottom'] ?? ( 'desktop' === $device ? 6 : ( 'tablet' === $device ? 4 : 2 ) );
			$left   = $data['left'] ?? 0;
			$add_spacing( $suffix, "{$top}{$unit} {$right}{$unit} {$bottom}{$unit} {$left}{$unit}" );
		}
	};

	// Card border radius
	$author_card_border_radius = get_theme_mod( 'author_card_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $author_card_border_radius ) {
		$radius_data = is_string( $author_card_border_radius ) ? json_decode( $author_card_border_radius, true ) : $author_card_border_radius;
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
					$css .= " --theme-customizer-author-card-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
					$add_alias( "card-border-radius{$suffix}", "{$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u}" );
				} else {
					$css .= " --theme-customizer-author-card-border-radius{$suffix}: 8px;";
					$add_alias( "card-border-radius{$suffix}", '8px' );
				}
			}
		}
	} else {
		$css .= ' --theme-customizer-author-card-border-radius: 8px;';
		$css .= ' --theme-customizer-author-card-border-radius-tablet: 8px;';
		$css .= ' --theme-customizer-author-card-border-radius-mobile: 8px;';
	}

	// Image border radius
	$author_image_border_radius = get_theme_mod( 'author_image_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $author_image_border_radius ) {
		$img_data = is_string( $author_image_border_radius ) ? json_decode( $author_image_border_radius, true ) : $author_image_border_radius;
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
					$css .= " --theme-customizer-author-image-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
					$add_alias( "image-border-radius{$suffix}", "{$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u}" );
				} else {
					$css .= " --theme-customizer-author-image-border-radius{$suffix}: 4px;";
					$add_alias( "image-border-radius{$suffix}", '4px' );
				}
			}
		}
	}

	$author_border_style = get_theme_mod( 'author_border_style', 'none' );
	$author_border_color = get_theme_mod( 'author_border_color', '#e5e7eb' );
	$css .= " --theme-customizer-author-border-style: {$author_border_style};";
	$add_alias( 'border-style', $author_border_style );

	// Border width
	$author_border_width = get_theme_mod( 'author_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $author_border_width ) {
		$border_data = is_string( $author_border_width ) ? json_decode( $author_border_width, true ) : $author_border_width;
		if ( $border_data && is_array( $border_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $border_data[ $device ] ) && is_array( $border_data[ $device ] ) ) {
					$d   = $border_data[ $device ];
					$u   = $d['unit'] ?? 'px';
					$top = $d['top'] ?? 1;
					$right = $d['right'] ?? 1;
					$bottom = $d['bottom'] ?? 1;
					$left = $d['left'] ?? 1;
					$css .= " --theme-customizer-author-border-width{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
					$add_alias( "border-width{$suffix}", "{$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u}" );
				} else {
					$css .= " --theme-customizer-author-border-width{$suffix}: 1px;";
					$add_alias( "border-width{$suffix}", '1px' );
				}
			}
		}
	}
	$css .= " --theme-customizer-author-border-color: {$author_border_color};";
	$add_alias( 'border-color', $author_border_color );

	// Card inner padding (not grid gaps)
	$pad_default = function_exists( 'saykoai_get_archive_card_spacing_default' ) ? (int) saykoai_get_archive_card_spacing_default() : 30;
	$card_spacing_default = function_exists( 'saykoai_get_archive_card_spacing_default_json' )
		? saykoai_get_archive_card_spacing_default_json()
		: json_encode( array(
			'desktop'        => array( 'top' => $pad_default, 'right' => $pad_default, 'bottom' => $pad_default, 'left' => $pad_default, 'unit' => 'px' ),
			'tablet'         => array( 'top' => $pad_default, 'right' => $pad_default, 'bottom' => $pad_default, 'left' => $pad_default, 'unit' => 'px' ),
			'mobile'         => array( 'top' => $pad_default, 'right' => $pad_default, 'bottom' => $pad_default, 'left' => $pad_default, 'unit' => 'px' ),
			'_is_responsive' => true,
		) );
	$author_card_spacing = get_theme_mod( 'author_card_spacing', $card_spacing_default );

	if ( $author_card_spacing ) {
		$spacing_data = is_string( $author_card_spacing ) ? json_decode( $author_card_spacing, true ) : $author_card_spacing;
		if ( $spacing_data && is_array( $spacing_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $spacing_data[ $device ] ) && is_array( $spacing_data[ $device ] ) ) {
					$d   = $spacing_data[ $device ];
					$u   = $d['unit'] ?? 'px';
					$top = $d['top'] ?? $pad_default;
					$right = $d['right'] ?? $pad_default;
					$bottom = $d['bottom'] ?? $pad_default;
					$left = $d['left'] ?? $pad_default;
					$css .= " --theme-customizer-author-card-spacing{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
					$css .= " --theme-customizer-author-card-spacing-top{$suffix}: {$top}{$u};";
					$css .= " --theme-customizer-author-card-spacing-right{$suffix}: {$right}{$u};";
					$css .= " --theme-customizer-author-card-spacing-bottom{$suffix}: {$bottom}{$u};";
					$css .= " --theme-customizer-author-card-spacing-left{$suffix}: {$left}{$u};";
					$add_alias( "post-card-spacing{$suffix}", "{$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u}" );
					$add_alias( "post-card-spacing-top{$suffix}", "{$top}{$u}" );
					$add_alias( "post-card-spacing-right{$suffix}", "{$right}{$u}" );
					$add_alias( "post-card-spacing-bottom{$suffix}", "{$bottom}{$u}" );
					$add_alias( "post-card-spacing-left{$suffix}", "{$left}{$u}" );
				} else {
					$css .= " --theme-customizer-author-card-spacing{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-author-card-spacing-top{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-author-card-spacing-right{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-author-card-spacing-bottom{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-author-card-spacing-left{$suffix}: {$pad_default}px;";
					$add_alias( "post-card-spacing{$suffix}", "{$pad_default}px" );
					$add_alias( "post-card-spacing-top{$suffix}", "{$pad_default}px" );
					$add_alias( "post-card-spacing-right{$suffix}", "{$pad_default}px" );
					$add_alias( "post-card-spacing-bottom{$suffix}", "{$pad_default}px" );
					$add_alias( "post-card-spacing-left{$suffix}", "{$pad_default}px" );
				}
			}
		}
	}

	$card_gap_default  = function_exists( 'saykoai_get_archive_card_gap_default' ) ? (int) saykoai_get_archive_card_gap_default() : 25;
	$author_row_gap    = (int) get_theme_mod( 'author_row_gap', $card_gap_default );
	$author_column_gap = (int) get_theme_mod( 'author_column_gap', $card_gap_default );
	$css              .= " --theme-customizer-author-row-gap: {$author_row_gap}px;";
	$css              .= " --theme-customizer-author-column-gap: {$author_column_gap}px;";

	// Read more
	$read_more_defaults = function_exists( 'saykoai_get_archive_read_more_color_defaults' ) ? saykoai_get_archive_read_more_color_defaults() : array(
		'bg_color'           => '#66c71c',
		'bg_hover_color'     => '#52a816',
		'border_color'       => '#66c71c',
		'border_hover_color' => '#52a816',
	);
	$author_read_more_bg_color         = get_theme_mod( 'author_read_more_bg_color', $read_more_defaults['bg_color'] );
	$author_read_more_bg_hover_color   = get_theme_mod( 'author_read_more_bg_hover_color', $read_more_defaults['bg_hover_color'] );
	$author_read_more_text_color       = get_theme_mod( 'author_read_more_text_color', '#ffffff' );
	$author_read_more_text_hover_color = get_theme_mod( 'author_read_more_text_hover_color', '#ffffff' );
	$author_read_more_border_style     = get_theme_mod( 'author_read_more_border_style', 'solid' );
	$author_read_more_border_width     = get_theme_mod( 'author_read_more_border_width', 1 );
	$author_read_more_border_color     = get_theme_mod( 'author_read_more_border_color', $read_more_defaults['border_color'] );
	$author_read_more_border_hover     = get_theme_mod( 'author_read_more_border_hover_color', $read_more_defaults['border_hover_color'] );

	$css .= " --theme-customizer-author-read-more-bg-color: {$author_read_more_bg_color};";
	$css .= " --theme-customizer-author-read-more-bg-hover-color: {$author_read_more_bg_hover_color};";
	$css .= " --theme-customizer-author-read-more-text-color: {$author_read_more_text_color};";
	$css .= " --theme-customizer-author-read-more-text-hover-color: {$author_read_more_text_hover_color};";
	$css .= " --theme-customizer-author-read-more-border-style: {$author_read_more_border_style};";
	$css .= " --theme-customizer-author-read-more-border-width: {$author_read_more_border_width}px;";
	$css .= " --theme-customizer-author-read-more-border-color: {$author_read_more_border_color};";
	$css .= " --theme-customizer-author-read-more-border-hover-color: {$author_read_more_border_hover};";
	$add_alias( 'read-more-bg-color', $author_read_more_bg_color );
	$add_alias( 'read-more-bg-hover-color', $author_read_more_bg_hover_color );
	$add_alias( 'read-more-text-color', $author_read_more_text_color );
	$add_alias( 'read-more-text-hover-color', $author_read_more_text_hover_color );
	$add_alias( 'read-more-border-style', $author_read_more_border_style );
	$add_alias( 'read-more-border-width', "{$author_read_more_border_width}px" );
	$add_alias( 'read-more-border-color', $author_read_more_border_color );
	$add_alias( 'read-more-border-hover-color', $author_read_more_border_hover );

	$author_read_more_border_radius = get_theme_mod( 'author_read_more_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $author_read_more_border_radius ) {
		$radius_data = is_string( $author_read_more_border_radius ) ? json_decode( $author_read_more_border_radius, true ) : $author_read_more_border_radius;
		if ( $radius_data && is_array( $radius_data ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $radius_data[ $device ] ) && is_array( $radius_data[ $device ] ) ) {
					$d  = $radius_data[ $device ];
					$u  = $d['unit'] ?? 'px';
					$tl = ( $d['top'] ?? 4 ) . $u;
					$tr = ( $d['right'] ?? 4 ) . $u;
					$br = ( $d['bottom'] ?? 4 ) . $u;
					$bl = ( $d['left'] ?? 4 ) . $u;
					$css .= " --theme-customizer-author-read-more-border-radius{$suffix}: {$tl} {$tr} {$br} {$bl};";
					$add_alias( "read-more-border-radius{$suffix}", "{$tl} {$tr} {$br} {$bl}" );
				}
			}
		}
	}

	$author_title_color       = get_theme_mod( 'author_title_color', '#1f2937' );
	$author_title_hover_color = get_theme_mod( 'author_title_hover_color', '#2563eb' );
	$author_description_color = get_theme_mod( 'author_description_color', '#6b7280' );
	$author_date_color        = get_theme_mod( 'author_date_color', '#9ca3af' );
	$author_reading_time_color = get_theme_mod( 'author_reading_time_color', '#9ca3af' );
	$css .= " --theme-customizer-author-title-color: {$author_title_color};";
	$css .= " --theme-customizer-author-title-hover-color: {$author_title_hover_color};";
	$css .= " --theme-customizer-author-description-color: {$author_description_color};";
	$css .= " --theme-customizer-author-date-color: {$author_date_color};";
	$css .= " --theme-customizer-author-reading-time-color: {$author_reading_time_color};";
	$add_alias( 'title-color', $author_title_color );
	$add_alias( 'title-hover-color', $author_title_hover_color );
	$add_alias( 'description-color', $author_description_color );
	$add_alias( 'date-color', $author_date_color );
	$add_alias( 'reading-time-color', $author_reading_time_color );

	$post_category_defaults = function_exists( 'saykoai_get_post_category_defaults' ) ? saykoai_get_post_category_defaults() : array(
		'color'              => '#9ca3af',
		'hover_color'        => '#9ca3af',
		'bg_color'           => 'rgba(0, 0, 0, 0)',
		'bg_hover_color'     => 'rgba(0, 0, 0, 0)',
		'border_color'       => 'rgba(0, 0, 0, 0)',
		'border_hover_color' => 'rgba(0, 0, 0, 0)',
	);
	foreach ( array(
		'post-category-color'              => array( 'setting' => 'author_post_category_color', 'default' => $post_category_defaults['color'] ),
		'post-category-hover-color'        => array( 'setting' => 'author_post_category_hover_color', 'default' => $post_category_defaults['hover_color'] ),
		'post-category-bg-color'           => array( 'setting' => 'author_post_category_bg_color', 'default' => $post_category_defaults['bg_color'] ),
		'post-category-bg-hover-color'     => array( 'setting' => 'author_post_category_bg_hover_color', 'default' => $post_category_defaults['bg_hover_color'] ),
		'post-category-border-style'       => array( 'setting' => 'author_post_category_border_style', 'default' => 'none' ),
		'post-category-border-color'       => array( 'setting' => 'author_post_category_border_color', 'default' => $post_category_defaults['border_color'] ),
		'post-category-border-hover-color' => array( 'setting' => 'author_post_category_border_hover_color', 'default' => $post_category_defaults['border_hover_color'] ),
	) as $var => $config ) {
		$value = get_theme_mod( $config['setting'], $config['default'] );
		$css .= " --theme-customizer-author-{$var}: {$value};";
		$add_alias( $var, $value );
	}

	$add_spacing_aliases = static function( $setting_id, $var, $defaults ) use ( &$css, $add_alias ) {
		$value = get_theme_mod( $setting_id, wp_json_encode( array(
			'desktop' => $defaults['desktop'],
			'tablet' => $defaults['tablet'],
			'mobile' => $defaults['mobile'],
			'_is_responsive' => true,
		) ) );
		$data = is_string( $value ) ? json_decode( $value, true ) : $value;
		foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
			$suffix = 'desktop' === $device ? '' : '-' . $device;
			$d = isset( $data[ $device ] ) && is_array( $data[ $device ] ) ? $data[ $device ] : $defaults[ $device ];
			$u = $d['unit'] ?? $defaults[ $device ]['unit'];
			$spacing = ( $d['top'] ?? $defaults[ $device ]['top'] ) . $u . ' ' . ( $d['right'] ?? $defaults[ $device ]['right'] ) . $u . ' ' . ( $d['bottom'] ?? $defaults[ $device ]['bottom'] ) . $u . ' ' . ( $d['left'] ?? $defaults[ $device ]['left'] ) . $u;
			$css .= " --theme-customizer-author-{$var}{$suffix}: {$spacing};";
			$add_alias( "{$var}{$suffix}", $spacing );
		}
	};
	$add_spacing_aliases( 'author_post_category_padding', 'post-category-padding', array( 'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ), 'tablet' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ), 'mobile' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ) ) );
	$add_spacing_aliases( 'author_post_category_spacing', 'post-category-spacing', array( 'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ), 'tablet' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ), 'mobile' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ) ) );
	$add_spacing_aliases( 'author_post_category_border_width', 'post-category-border-width', array( 'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ), 'tablet' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ), 'mobile' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ) ) );
	$add_spacing_aliases( 'author_post_category_border_radius', 'post-category-border-radius', array( 'desktop' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ), 'tablet' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ), 'mobile' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ) ) );

	$add_author_archive_padding();

	if ( is_author() ) {
		$author_title_color        = get_theme_mod( 'author_title_color', '#1f2937' );
		$author_title_hover_color  = get_theme_mod( 'author_title_hover_color', '#2563eb' );
		$author_description_color  = get_theme_mod( 'author_description_color', '#6b7280' );
		$author_date_color         = get_theme_mod( 'author_date_color', '#9ca3af' );
		$author_reading_time_color = get_theme_mod( 'author_reading_time_color', '#9ca3af' );

		$css .= " --theme-customizer-categories-page-title-color: {$author_page_title_color};";
		$css .= " --theme-customizer-categories-card-bg-color: {$author_card_bg_color};";
		$css .= " --theme-customizer-categories-border-style: {$author_border_style};";
		$css .= " --theme-customizer-categories-border-color: {$author_border_color};";
		$css .= " --theme-customizer-categories-title-color: {$author_title_color};";
		$css .= " --theme-customizer-categories-title-hover-color: {$author_title_hover_color};";
		$css .= " --theme-customizer-categories-description-color: {$author_description_color};";
		$css .= " --theme-customizer-categories-date-color: {$author_date_color};";
		$css .= " --theme-customizer-categories-reading-time-color: {$author_reading_time_color};";
		$css .= ' --theme-customizer-categories-card-border-radius: var(--theme-customizer-author-card-border-radius);';
		$css .= ' --theme-customizer-categories-card-border-radius-tablet: var(--theme-customizer-author-card-border-radius-tablet);';
		$css .= ' --theme-customizer-categories-card-border-radius-mobile: var(--theme-customizer-author-card-border-radius-mobile);';
		$css .= ' --theme-customizer-categories-image-border-radius: var(--theme-customizer-author-image-border-radius);';
		$css .= ' --theme-customizer-categories-image-border-radius-tablet: var(--theme-customizer-author-image-border-radius-tablet);';
		$css .= ' --theme-customizer-categories-image-border-radius-mobile: var(--theme-customizer-author-image-border-radius-mobile);';
		$css .= ' --theme-customizer-categories-border-width: var(--theme-customizer-author-border-width);';
		$css .= ' --theme-customizer-categories-border-width-tablet: var(--theme-customizer-author-border-width-tablet);';
		$css .= ' --theme-customizer-categories-border-width-mobile: var(--theme-customizer-author-border-width-mobile);';
		$css .= ' --theme-customizer-categories-post-card-spacing: var(--theme-customizer-author-card-spacing);';
		$css .= ' --theme-customizer-categories-post-card-spacing-tablet: var(--theme-customizer-author-card-spacing-tablet);';
		$css .= ' --theme-customizer-categories-post-card-spacing-mobile: var(--theme-customizer-author-card-spacing-mobile);';
		$css .= ' --theme-customizer-categories-post-card-spacing-top: var(--theme-customizer-author-card-spacing-top);';
		$css .= ' --theme-customizer-categories-post-card-spacing-right: var(--theme-customizer-author-card-spacing-right);';
		$css .= ' --theme-customizer-categories-post-card-spacing-bottom: var(--theme-customizer-author-card-spacing-bottom);';
		$css .= ' --theme-customizer-categories-post-card-spacing-left: var(--theme-customizer-author-card-spacing-left);';
		$css .= ' --theme-customizer-categories-row-gap: var(--theme-customizer-author-row-gap);';
		$css .= ' --theme-customizer-categories-column-gap: var(--theme-customizer-author-column-gap);';

		foreach ( array(
			'post-category-color'              => array( 'setting' => 'author_post_category_color', 'default' => $post_category_defaults['color'] ),
			'post-category-hover-color'        => array( 'setting' => 'author_post_category_hover_color', 'default' => $post_category_defaults['hover_color'] ),
			'post-category-bg-color'           => array( 'setting' => 'author_post_category_bg_color', 'default' => $post_category_defaults['bg_color'] ),
			'post-category-bg-hover-color'     => array( 'setting' => 'author_post_category_bg_hover_color', 'default' => $post_category_defaults['bg_hover_color'] ),
			'post-category-border-style'       => array( 'setting' => 'author_post_category_border_style', 'default' => 'none' ),
			'post-category-border-color'       => array( 'setting' => 'author_post_category_border_color', 'default' => $post_category_defaults['border_color'] ),
			'post-category-border-hover-color' => array( 'setting' => 'author_post_category_border_hover_color', 'default' => $post_category_defaults['border_hover_color'] ),
		) as $var => $config ) {
			$css .= ' --theme-customizer-categories-' . $var . ': ' . get_theme_mod( $config['setting'], $config['default'] ) . ';';
		}
		foreach ( array(
			'post-category-padding'       => array( 'setting' => 'author_post_category_padding', 'fallback' => array( 0, 0, 0, 0, 'px' ) ),
			'post-category-spacing'       => array( 'setting' => 'author_post_category_spacing', 'fallback' => array( 0, 0, 0, 0, 'px' ) ),
			'post-category-border-width'  => array( 'setting' => 'author_post_category_border_width', 'fallback' => array( 0, 0, 0, 0, 'px' ) ),
			'post-category-border-radius' => array( 'setting' => 'author_post_category_border_radius', 'fallback' => array( 4, 4, 4, 4, 'px' ) ),
		) as $var => $config ) {
			$data = get_theme_mod( $config['setting'], '' );
			$data = is_string( $data ) ? json_decode( $data, true ) : $data;
			$data = isset( $data['desktop'] ) && is_array( $data['desktop'] ) ? $data['desktop'] : array();
			$fallback = $config['fallback'];
			$unit = $data['unit'] ?? $fallback[4];
			$css .= ' --theme-customizer-categories-' . $var . ': ' . ( $data['top'] ?? $fallback[0] ) . $unit . ' ' . ( $data['right'] ?? $fallback[1] ) . $unit . ' ' . ( $data['bottom'] ?? $fallback[2] ) . $unit . ' ' . ( $data['left'] ?? $fallback[3] ) . $unit . ';';
		}

		$css .= " --theme-customizer-categories-read-more-bg-color: {$author_read_more_bg_color};";
		$css .= " --theme-customizer-categories-read-more-bg-hover-color: {$author_read_more_bg_hover_color};";
		$css .= " --theme-customizer-categories-read-more-text-color: {$author_read_more_text_color};";
		$css .= " --theme-customizer-categories-read-more-text-hover-color: {$author_read_more_text_hover_color};";
		$css .= " --theme-customizer-categories-read-more-border-style: {$author_read_more_border_style};";
		$css .= " --theme-customizer-categories-read-more-border-width: {$author_read_more_border_width}px;";
		$css .= " --theme-customizer-categories-read-more-border-color: {$author_read_more_border_color};";
		$css .= " --theme-customizer-categories-read-more-border-hover-color: {$author_read_more_border_hover};";

	}

	return $css;
}
