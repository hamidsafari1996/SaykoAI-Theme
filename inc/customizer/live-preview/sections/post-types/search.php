<?php
/**
 * Dynamic CSS: Search Page (alongside inc/customizer/options/post-types/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate search page CSS variables
 *
 * @return string CSS for search page variables (inner content of :root).
 */
function saykoai_dynamic_css_search() {
	$css = '';

	$read_more_defaults = function_exists( 'saykoai_get_archive_read_more_color_defaults' ) ? saykoai_get_archive_read_more_color_defaults() : array(
		'bg_color'           => '#66c71c',
		'bg_hover_color'     => '#52a816',
		'border_color'       => '#66c71c',
		'border_hover_color' => '#52a816',
	);
	$post_category_defaults = function_exists( 'saykoai_get_post_category_defaults' ) ? saykoai_get_post_category_defaults() : array(
		'color'              => '#9ca3af',
		'hover_color'        => '#9ca3af',
		'bg_color'           => 'rgba(0, 0, 0, 0)',
		'bg_hover_color'     => 'rgba(0, 0, 0, 0)',
		'border_color'       => 'rgba(0, 0, 0, 0)',
		'border_hover_color' => 'rgba(0, 0, 0, 0)',
	);

	$layout_default   = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
	$search_layout_raw  = get_theme_mod( 'search_layout', $layout_default );
	$search_layout_data = is_string( $search_layout_raw ) ? json_decode( $search_layout_raw, true ) : $search_layout_raw;
	$search_layout      = isset( $search_layout_data['selected'] ) ? $search_layout_data['selected'] : 'grid';
	$css .= " --theme-customizer-search-layout: {$search_layout};";

	$card_design_default = function_exists( 'saykoai_get_archive_card_design_default' ) ? saykoai_get_archive_card_design_default() : 'editorial';
	$search_card_design  = get_theme_mod( 'search_card_design', $card_design_default );
	if ( ! in_array( $search_card_design, array( 'standard', 'editorial' ), true ) ) {
		$search_card_design = $card_design_default;
	}
	$css .= " --theme-customizer-search-card-design: {$search_card_design};";

	$show_title_default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
	$search_show_title  = get_theme_mod( 'search_show_title', $show_title_default ) ? '1' : '0';
	$css .= " --theme-customizer-search-show-title: {$search_show_title};";

	$css .= ' --theme-customizer-search-show-image: ' . ( get_theme_mod( 'search_show_image', true ) ? '1' : '0' ) . ';';
	$css .= ' --theme-customizer-search-show-post-title: ' . ( get_theme_mod( 'search_show_post_title', true ) ? '1' : '0' ) . ';';
	$css .= ' --theme-customizer-search-show-excerpt: ' . ( get_theme_mod( 'search_show_excerpt', true ) ? '1' : '0' ) . ';';
	$css .= ' --theme-customizer-search-show-date: ' . ( get_theme_mod( 'search_show_date', true ) ? '1' : '0' ) . ';';
	$css .= ' --theme-customizer-search-show-read-more: ' . ( get_theme_mod( 'search_show_read_more', true ) ? '1' : '0' ) . ';';
	$css .= ' --theme-customizer-search-show-reading-time: ' . ( get_theme_mod( 'search_show_reading_time', true ) ? '1' : '0' ) . ';';

	$css .= ' --theme-customizer-search-page-title-color: ' . get_theme_mod( 'search_page_title_color', '#1f2937' ) . ';';
	$css .= ' --theme-customizer-search-title-color: ' . get_theme_mod( 'search_title_color', '#1f2937' ) . ';';
	$css .= ' --theme-customizer-search-title-hover-color: ' . get_theme_mod( 'search_title_hover_color', '#2563eb' ) . ';';
	$css .= ' --theme-customizer-search-description-color: ' . get_theme_mod( 'search_description_color', '#6b7280' ) . ';';
	$css .= ' --theme-customizer-search-date-color: ' . get_theme_mod( 'search_date_color', '#9ca3af' ) . ';';
	$css .= ' --theme-customizer-search-reading-time-color: ' . get_theme_mod( 'search_reading_time_color', '#9ca3af' ) . ';';
	$css .= ' --theme-customizer-search-card-bg-color: ' . get_theme_mod( 'search_card_bg_color', '#ffffff' ) . ';';
	$posts_per_page_default = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 5;
	$css .= ' --theme-customizer-search-posts-per-page: ' . get_theme_mod( 'search_posts_per_page', $posts_per_page_default ) . ';';

	foreach ( array(
		'post-category-color'              => array( 'setting' => 'search_post_category_color', 'default' => $post_category_defaults['color'] ),
		'post-category-hover-color'        => array( 'setting' => 'search_post_category_hover_color', 'default' => $post_category_defaults['hover_color'] ),
		'post-category-bg-color'           => array( 'setting' => 'search_post_category_bg_color', 'default' => $post_category_defaults['bg_color'] ),
		'post-category-bg-hover-color'     => array( 'setting' => 'search_post_category_bg_hover_color', 'default' => $post_category_defaults['bg_hover_color'] ),
		'post-category-border-style'       => array( 'setting' => 'search_post_category_border_style', 'default' => 'none' ),
		'post-category-border-color'       => array( 'setting' => 'search_post_category_border_color', 'default' => $post_category_defaults['border_color'] ),
		'post-category-border-hover-color' => array( 'setting' => 'search_post_category_border_hover_color', 'default' => $post_category_defaults['border_hover_color'] ),
	) as $var => $config ) {
		$css .= ' --theme-customizer-search-' . $var . ': ' . get_theme_mod( $config['setting'], $config['default'] ) . ';';
	}

	$add_search_typography_alias = static function( $name, $value ) use ( &$css ) {
		if ( is_search() ) {
			$css .= " --theme-customizer-categories-{$name}: {$value};";
		}
	};

	$search_post_title_link_typography = get_theme_mod( 'search_post_title_link_typography', '' );
	if ( $search_post_title_link_typography ) {
		$data = is_array( $search_post_title_link_typography ) ? $search_post_title_link_typography : json_decode( $search_post_title_link_typography, true );
		if ( $data && is_array( $data ) ) {
			$add_typography_var = static function( $name, $value ) use ( &$css, $add_search_typography_alias ) {
				$css .= " --theme-customizer-search-post-title-link-{$name}: {$value};";
				$add_search_typography_alias( "post-title-link-{$name}", $value );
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

	$add_search_archive_padding = static function() use ( &$css ) {
		$archive_page_padding = get_theme_mod( 'search_archive_page_padding', wp_json_encode( array(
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
			$css .= " --theme-customizer-archive-page-padding{$suffix}: {$spacing};";
			$css .= " --theme-customizer-categories-card-spacing{$suffix}: {$spacing};";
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
	$search_card_border_radius = get_theme_mod( 'search_card_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $search_card_border_radius ) {
		$radius = is_string( $search_card_border_radius ) ? json_decode( $search_card_border_radius, true ) : $search_card_border_radius;
		if ( $radius && is_array( $radius ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $radius[ $device ] ) && is_array( $radius[ $device ] ) ) {
					$d  = $radius[ $device ];
					$u  = $d['unit'] ?? 'px';
					$tl = $d['top'] ?? 8;
					$tr = $d['right'] ?? 8;
					$br = $d['bottom'] ?? 8;
					$bl = $d['left'] ?? 8;
					$css .= " --theme-customizer-search-card-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
				} else {
					$css .= " --theme-customizer-search-card-border-radius{$suffix}: 8px;";
				}
			}
		}
	}

	// Image border radius
	$search_image_border_radius = get_theme_mod( 'search_image_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $search_image_border_radius ) {
		$radius = is_string( $search_image_border_radius ) ? json_decode( $search_image_border_radius, true ) : $search_image_border_radius;
		if ( $radius && is_array( $radius ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $radius[ $device ] ) && is_array( $radius[ $device ] ) ) {
					$d  = $radius[ $device ];
					$u  = $d['unit'] ?? 'px';
					$tl = $d['top'] ?? 4;
					$tr = $d['right'] ?? 4;
					$br = $d['bottom'] ?? 4;
					$bl = $d['left'] ?? 4;
					$css .= " --theme-customizer-search-image-border-radius{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
				} else {
					$css .= " --theme-customizer-search-image-border-radius{$suffix}: 4px;";
				}
			}
		}
	}

	$css .= ' --theme-customizer-search-border-style: ' . get_theme_mod( 'search_border_style', 'none' ) . ';';

	// Border width
	$search_bw = get_theme_mod( 'search_border_width', json_encode( array(
		'desktop'        => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $search_bw ) {
		$bd = is_string( $search_bw ) ? json_decode( $search_bw, true ) : $search_bw;
		if ( $bd && is_array( $bd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $bd[ $device ] ) && is_array( $bd[ $device ] ) ) {
					$d  = $bd[ $device ];
					$u  = $d['unit'] ?? 'px';
					$tl = $d['top'] ?? 1;
					$tr = $d['right'] ?? 1;
					$br = $d['bottom'] ?? 1;
					$bl = $d['left'] ?? 1;
					$css .= " --theme-customizer-search-border-width{$suffix}: {$tl}{$u} {$tr}{$u} {$br}{$u} {$bl}{$u};";
				} else {
					$css .= " --theme-customizer-search-border-width{$suffix}: 1px;";
				}
			}
		}
	}

	$css .= ' --theme-customizer-search-border-color: ' . get_theme_mod( 'search_border_color', '#e5e7eb' ) . ';';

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
	$search_card_spacing = get_theme_mod( 'search_card_spacing', $card_spacing_default );

	if ( $search_card_spacing ) {
		$sd = is_string( $search_card_spacing ) ? json_decode( $search_card_spacing, true ) : $search_card_spacing;
		if ( $sd && is_array( $sd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $sd[ $device ] ) && is_array( $sd[ $device ] ) ) {
					$d      = $sd[ $device ];
					$u      = $d['unit'] ?? 'px';
					$top    = $d['top'] ?? $pad_default;
					$right  = $d['right'] ?? $pad_default;
					$bottom = $d['bottom'] ?? $pad_default;
					$left   = $d['left'] ?? $pad_default;
					$css   .= " --theme-customizer-search-card-spacing{$suffix}: {$top}{$u} {$right}{$u} {$bottom}{$u} {$left}{$u};";
					$css   .= " --theme-customizer-search-card-spacing-top{$suffix}: {$top}{$u};";
					$css   .= " --theme-customizer-search-card-spacing-right{$suffix}: {$right}{$u};";
					$css   .= " --theme-customizer-search-card-spacing-bottom{$suffix}: {$bottom}{$u};";
					$css   .= " --theme-customizer-search-card-spacing-left{$suffix}: {$left}{$u};";
				} else {
					$css .= " --theme-customizer-search-card-spacing{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-search-card-spacing-top{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-search-card-spacing-right{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-search-card-spacing-bottom{$suffix}: {$pad_default}px;";
					$css .= " --theme-customizer-search-card-spacing-left{$suffix}: {$pad_default}px;";
				}
			}
		}
	}

	$card_gap_default  = function_exists( 'saykoai_get_archive_card_gap_default' ) ? (int) saykoai_get_archive_card_gap_default() : 25;
	$search_row_gap    = (int) get_theme_mod( 'search_row_gap', $card_gap_default );
	$search_column_gap = (int) get_theme_mod( 'search_column_gap', $card_gap_default );
	$css              .= " --theme-customizer-search-row-gap: {$search_row_gap}px;";
	$css              .= " --theme-customizer-search-column-gap: {$search_column_gap}px;";

	// Read more
	$css .= ' --theme-customizer-search-read-more-bg-color: ' . get_theme_mod( 'search_read_more_bg_color', $read_more_defaults['bg_color'] ) . ';';
	$css .= ' --theme-customizer-search-read-more-bg-hover-color: ' . get_theme_mod( 'search_read_more_bg_hover_color', $read_more_defaults['bg_hover_color'] ) . ';';
	$css .= ' --theme-customizer-search-read-more-text-color: ' . get_theme_mod( 'search_read_more_text_color', '#ffffff' ) . ';';
	$css .= ' --theme-customizer-search-read-more-text-hover-color: ' . get_theme_mod( 'search_read_more_text_hover_color', '#ffffff' ) . ';';
	$css .= ' --theme-customizer-search-read-more-border-style: ' . get_theme_mod( 'search_read_more_border_style', 'solid' ) . ';';
	$css .= ' --theme-customizer-search-read-more-border-width: ' . (int) get_theme_mod( 'search_read_more_border_width', 1 ) . 'px;';
	$css .= ' --theme-customizer-search-read-more-border-color: ' . get_theme_mod( 'search_read_more_border_color', $read_more_defaults['border_color'] ) . ';';
	$css .= ' --theme-customizer-search-read-more-border-hover-color: ' . get_theme_mod( 'search_read_more_border_hover_color', $read_more_defaults['border_hover_color'] ) . ';';

	$srmr = get_theme_mod( 'search_read_more_border_radius', json_encode( array(
		'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px' ),
		'_is_responsive' => true,
	) ) );

	if ( $srmr ) {
		$rd = is_string( $srmr ) ? json_decode( $srmr, true ) : $srmr;
		if ( $rd && is_array( $rd ) ) {
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$suffix = 'desktop' === $device ? '' : '-' . $device;
				if ( isset( $rd[ $device ] ) && is_array( $rd[ $device ] ) ) {
					$d  = $rd[ $device ];
					$u  = $d['unit'] ?? 'px';
					$tl = ( $d['top'] ?? 4 ) . $u;
					$tr = ( $d['right'] ?? 4 ) . $u;
					$br = ( $d['bottom'] ?? 4 ) . $u;
					$bl = ( $d['left'] ?? 4 ) . $u;
					$css .= " --theme-customizer-search-read-more-border-radius{$suffix}: {$tl} {$tr} {$br} {$bl};";
					if ( is_search() ) {
						$css .= " --theme-customizer-categories-read-more-border-radius{$suffix}: {$tl} {$tr} {$br} {$bl};";
					}
				}
			}
		}
	}

	if ( is_search() ) {
		$css .= ' --theme-customizer-categories-page-title-color: ' . get_theme_mod( 'search_page_title_color', '#1f2937' ) . ';';
		$css .= ' --theme-customizer-categories-card-bg-color: ' . get_theme_mod( 'search_card_bg_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-border-style: ' . get_theme_mod( 'search_border_style', 'none' ) . ';';
		$css .= ' --theme-customizer-categories-border-color: ' . get_theme_mod( 'search_border_color', '#e5e7eb' ) . ';';
		$css .= ' --theme-customizer-categories-title-color: ' . get_theme_mod( 'search_title_color', '#1f2937' ) . ';';
		$css .= ' --theme-customizer-categories-title-hover-color: ' . get_theme_mod( 'search_title_hover_color', '#2563eb' ) . ';';
		$css .= ' --theme-customizer-categories-description-color: ' . get_theme_mod( 'search_description_color', '#6b7280' ) . ';';
		$css .= ' --theme-customizer-categories-date-color: ' . get_theme_mod( 'search_date_color', '#9ca3af' ) . ';';
		$css .= ' --theme-customizer-categories-reading-time-color: ' . get_theme_mod( 'search_reading_time_color', '#9ca3af' ) . ';';
		$css .= ' --theme-customizer-categories-card-border-radius: var(--theme-customizer-search-card-border-radius);';
		$css .= ' --theme-customizer-categories-card-border-radius-tablet: var(--theme-customizer-search-card-border-radius-tablet);';
		$css .= ' --theme-customizer-categories-card-border-radius-mobile: var(--theme-customizer-search-card-border-radius-mobile);';
		$css .= ' --theme-customizer-categories-image-border-radius: var(--theme-customizer-search-image-border-radius);';
		$css .= ' --theme-customizer-categories-image-border-radius-tablet: var(--theme-customizer-search-image-border-radius-tablet);';
		$css .= ' --theme-customizer-categories-image-border-radius-mobile: var(--theme-customizer-search-image-border-radius-mobile);';
		$css .= ' --theme-customizer-categories-border-width: var(--theme-customizer-search-border-width);';
		$css .= ' --theme-customizer-categories-border-width-tablet: var(--theme-customizer-search-border-width-tablet);';
		$css .= ' --theme-customizer-categories-border-width-mobile: var(--theme-customizer-search-border-width-mobile);';
		$css .= ' --theme-customizer-categories-post-card-spacing: var(--theme-customizer-search-card-spacing);';
		$css .= ' --theme-customizer-categories-post-card-spacing-tablet: var(--theme-customizer-search-card-spacing-tablet);';
		$css .= ' --theme-customizer-categories-post-card-spacing-mobile: var(--theme-customizer-search-card-spacing-mobile);';
		$css .= ' --theme-customizer-categories-row-gap: var(--theme-customizer-search-row-gap);';
		$css .= ' --theme-customizer-categories-column-gap: var(--theme-customizer-search-column-gap);';
		$css .= ' --theme-customizer-categories-read-more-bg-color: ' . get_theme_mod( 'search_read_more_bg_color', $read_more_defaults['bg_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-bg-hover-color: ' . get_theme_mod( 'search_read_more_bg_hover_color', $read_more_defaults['bg_hover_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-text-color: ' . get_theme_mod( 'search_read_more_text_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-text-hover-color: ' . get_theme_mod( 'search_read_more_text_hover_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-style: ' . get_theme_mod( 'search_read_more_border_style', 'solid' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-width: ' . (int) get_theme_mod( 'search_read_more_border_width', 1 ) . 'px;';
		$css .= ' --theme-customizer-categories-read-more-border-color: ' . get_theme_mod( 'search_read_more_border_color', $read_more_defaults['border_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-hover-color: ' . get_theme_mod( 'search_read_more_border_hover_color', $read_more_defaults['border_hover_color'] ) . ';';

		foreach ( array(
			'post-category-color'              => array( 'setting' => 'search_post_category_color', 'default' => $post_category_defaults['color'] ),
			'post-category-hover-color'        => array( 'setting' => 'search_post_category_hover_color', 'default' => $post_category_defaults['hover_color'] ),
			'post-category-bg-color'           => array( 'setting' => 'search_post_category_bg_color', 'default' => $post_category_defaults['bg_color'] ),
			'post-category-bg-hover-color'     => array( 'setting' => 'search_post_category_bg_hover_color', 'default' => $post_category_defaults['bg_hover_color'] ),
			'post-category-border-style'       => array( 'setting' => 'search_post_category_border_style', 'default' => 'none' ),
			'post-category-border-color'       => array( 'setting' => 'search_post_category_border_color', 'default' => $post_category_defaults['border_color'] ),
			'post-category-border-hover-color' => array( 'setting' => 'search_post_category_border_hover_color', 'default' => $post_category_defaults['border_hover_color'] ),
		) as $var => $config ) {
			$css .= ' --theme-customizer-categories-' . $var . ': ' . get_theme_mod( $config['setting'], $config['default'] ) . ';';
		}

		$add_search_archive_padding();
	}

	if ( is_search() ) {
		$css .= ' --theme-customizer-categories-page-title-color: ' . get_theme_mod( 'search_page_title_color', '#1f2937' ) . ';';
		$css .= ' --theme-customizer-categories-card-bg-color: ' . get_theme_mod( 'search_card_bg_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-border-style: ' . get_theme_mod( 'search_border_style', 'none' ) . ';';
		$css .= ' --theme-customizer-categories-border-color: ' . get_theme_mod( 'search_border_color', '#e5e7eb' ) . ';';
		$css .= ' --theme-customizer-categories-title-color: ' . get_theme_mod( 'search_title_color', '#1f2937' ) . ';';
		$css .= ' --theme-customizer-categories-title-hover-color: ' . get_theme_mod( 'search_title_hover_color', '#2563eb' ) . ';';
		$css .= ' --theme-customizer-categories-description-color: ' . get_theme_mod( 'search_description_color', '#6b7280' ) . ';';
		$css .= ' --theme-customizer-categories-date-color: ' . get_theme_mod( 'search_date_color', '#9ca3af' ) . ';';
		$css .= ' --theme-customizer-categories-reading-time-color: ' . get_theme_mod( 'search_reading_time_color', '#9ca3af' ) . ';';
		$css .= ' --theme-customizer-categories-card-border-radius: var(--theme-customizer-search-card-border-radius);';
		$css .= ' --theme-customizer-categories-image-border-radius: var(--theme-customizer-search-image-border-radius);';
		$css .= ' --theme-customizer-categories-border-width: var(--theme-customizer-search-border-width);';
		$css .= ' --theme-customizer-categories-post-card-spacing: var(--theme-customizer-search-card-spacing);';
		$css .= ' --theme-customizer-categories-read-more-bg-color: ' . get_theme_mod( 'search_read_more_bg_color', $read_more_defaults['bg_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-bg-hover-color: ' . get_theme_mod( 'search_read_more_bg_hover_color', $read_more_defaults['bg_hover_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-text-color: ' . get_theme_mod( 'search_read_more_text_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-text-hover-color: ' . get_theme_mod( 'search_read_more_text_hover_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-style: ' . get_theme_mod( 'search_read_more_border_style', 'solid' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-width: ' . (int) get_theme_mod( 'search_read_more_border_width', 1 ) . 'px;';
		$css .= ' --theme-customizer-categories-read-more-border-color: ' . get_theme_mod( 'search_read_more_border_color', $read_more_defaults['border_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-hover-color: ' . get_theme_mod( 'search_read_more_border_hover_color', $read_more_defaults['border_hover_color'] ) . ';';
	}

	if ( is_search() ) {
		$css .= ' --theme-customizer-categories-page-title-color: ' . get_theme_mod( 'search_page_title_color', '#1f2937' ) . ';';
		$css .= ' --theme-customizer-categories-card-bg-color: ' . get_theme_mod( 'search_card_bg_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-border-style: ' . get_theme_mod( 'search_border_style', 'none' ) . ';';
		$css .= ' --theme-customizer-categories-border-color: ' . get_theme_mod( 'search_border_color', '#e5e7eb' ) . ';';
		$css .= ' --theme-customizer-categories-title-color: ' . get_theme_mod( 'search_title_color', '#1f2937' ) . ';';
		$css .= ' --theme-customizer-categories-title-hover-color: ' . get_theme_mod( 'search_title_hover_color', '#2563eb' ) . ';';
		$css .= ' --theme-customizer-categories-description-color: ' . get_theme_mod( 'search_description_color', '#6b7280' ) . ';';
		$css .= ' --theme-customizer-categories-date-color: ' . get_theme_mod( 'search_date_color', '#9ca3af' ) . ';';
		$css .= ' --theme-customizer-categories-reading-time-color: ' . get_theme_mod( 'search_reading_time_color', '#9ca3af' ) . ';';
		$css .= ' --theme-customizer-categories-card-border-radius: var(--theme-customizer-search-card-border-radius);';
		$css .= ' --theme-customizer-categories-image-border-radius: var(--theme-customizer-search-image-border-radius);';
		$css .= ' --theme-customizer-categories-border-width: var(--theme-customizer-search-border-width);';
		$css .= ' --theme-customizer-categories-post-card-spacing: var(--theme-customizer-search-card-spacing);';
		$css .= ' --theme-customizer-categories-read-more-bg-color: ' . get_theme_mod( 'search_read_more_bg_color', $read_more_defaults['bg_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-bg-hover-color: ' . get_theme_mod( 'search_read_more_bg_hover_color', $read_more_defaults['bg_hover_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-text-color: ' . get_theme_mod( 'search_read_more_text_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-text-hover-color: ' . get_theme_mod( 'search_read_more_text_hover_color', '#ffffff' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-style: ' . get_theme_mod( 'search_read_more_border_style', 'solid' ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-width: ' . (int) get_theme_mod( 'search_read_more_border_width', 1 ) . 'px;';
		$css .= ' --theme-customizer-categories-read-more-border-color: ' . get_theme_mod( 'search_read_more_border_color', $read_more_defaults['border_color'] ) . ';';
		$css .= ' --theme-customizer-categories-read-more-border-hover-color: ' . get_theme_mod( 'search_read_more_border_hover_color', $read_more_defaults['border_hover_color'] ) . ';';
		foreach ( array(
			'post-category-color'              => array( 'setting' => 'search_post_category_color', 'default' => $post_category_defaults['color'] ),
			'post-category-hover-color'        => array( 'setting' => 'search_post_category_hover_color', 'default' => $post_category_defaults['hover_color'] ),
			'post-category-bg-color'           => array( 'setting' => 'search_post_category_bg_color', 'default' => $post_category_defaults['bg_color'] ),
			'post-category-bg-hover-color'     => array( 'setting' => 'search_post_category_bg_hover_color', 'default' => $post_category_defaults['bg_hover_color'] ),
			'post-category-border-style'       => array( 'setting' => 'search_post_category_border_style', 'default' => 'none' ),
			'post-category-border-color'       => array( 'setting' => 'search_post_category_border_color', 'default' => $post_category_defaults['border_color'] ),
			'post-category-border-hover-color' => array( 'setting' => 'search_post_category_border_hover_color', 'default' => $post_category_defaults['border_hover_color'] ),
		) as $var => $config ) {
			$css .= ' --theme-customizer-categories-' . $var . ': ' . get_theme_mod( $config['setting'], $config['default'] ) . ';';
		}
		foreach ( array(
			'post-category-padding' => array( 'setting' => 'search_post_category_padding', 'fallback' => array( 0, 0, 0, 0, 'px' ) ),
			'post-category-spacing' => array( 'setting' => 'search_post_category_spacing', 'fallback' => array( 0, 0, 0, 0, 'px' ) ),
			'post-category-border-width' => array( 'setting' => 'search_post_category_border_width', 'fallback' => array( 0, 0, 0, 0, 'px' ) ),
			'post-category-border-radius' => array( 'setting' => 'search_post_category_border_radius', 'fallback' => array( 4, 4, 4, 4, 'px' ) ),
		) as $var => $config ) {
			$data = get_theme_mod( $config['setting'], '' );
			$data = is_string( $data ) ? json_decode( $data, true ) : $data;
			$data = isset( $data['desktop'] ) && is_array( $data['desktop'] ) ? $data['desktop'] : array();
			$fallback = $config['fallback'];
			$unit = $data['unit'] ?? $fallback[4];
			$css .= ' --theme-customizer-categories-' . $var . ': ' . ( $data['top'] ?? $fallback[0] ) . $unit . ' ' . ( $data['right'] ?? $fallback[1] ) . $unit . ' ' . ( $data['bottom'] ?? $fallback[2] ) . $unit . ' ' . ( $data['left'] ?? $fallback[3] ) . $unit . ';';
		}
		$add_search_archive_padding();
	}

	return $css;
}
