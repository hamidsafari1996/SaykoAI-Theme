<?php
/**
 * Shared default values for Blog, Categories, Author, and Search archive sections.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default layout selection for archive sections.
 *
 * @return string JSON-encoded layout value.
 */
function saykoai_get_archive_layout_default_json() {
	return wp_json_encode(
		array(
			'selected' => 'grid',
		)
	);
}

/**
 * Default posts-per-page for archive sections.
 *
 * @return int
 */
function saykoai_get_archive_posts_per_page_default() {
	return 5;
}

/**
 * Default post card design for archive sections.
 *
 * @return string
 */
function saykoai_get_archive_card_design_default() {
	return 'editorial';
}

/**
 * Whether archive titles are shown by default.
 *
 * @return bool
 */
function saykoai_get_archive_show_title_default() {
	return false;
}

/**
 * Shared post category label defaults for archive sections.
 *
 * @return array<string, string>
 */
function saykoai_get_post_category_defaults() {
	return array(
		'color'              => '#9ca3af',
		'hover_color'        => '#9ca3af',
		'bg_color'           => 'rgba(0, 0, 0, 0)',
		'bg_hover_color'     => 'rgba(0, 0, 0, 0)',
		'border_color'       => 'rgba(0, 0, 0, 0)',
		'border_hover_color' => 'rgba(0, 0, 0, 0)',
	);
}

/**
 * Shared Read More button color defaults for archive sections.
 *
 * @return array<string, string>
 */
function saykoai_get_archive_read_more_color_defaults() {
	return array(
		'bg_color'            => '#66c71c',
		'bg_hover_color'      => '#52a816',
		'border_color'        => '#66c71c',
		'border_hover_color'  => '#52a816',
	);
}

/**
 * Default grid row/column gap between post cards (px).
 *
 * @return int
 */
function saykoai_get_archive_card_gap_default() {
	return 25;
}

/**
 * Default inner post-card spacing (padding) value (px).
 *
 * @return int
 */
function saykoai_get_archive_card_spacing_default() {
	return 30;
}

/**
 * Default inner post-card spacing (padding) JSON for Spacing controls.
 *
 * @return string
 */
function saykoai_get_archive_card_spacing_default_json() {
	$pad = saykoai_get_archive_card_spacing_default();

	return wp_json_encode(
		array(
			'desktop'        => array( 'top' => $pad, 'right' => $pad, 'bottom' => $pad, 'left' => $pad, 'linked' => false, 'unit' => 'px' ),
			'tablet'         => array( 'top' => $pad, 'right' => $pad, 'bottom' => $pad, 'left' => $pad, 'linked' => false, 'unit' => 'px' ),
			'mobile'         => array( 'top' => $pad, 'right' => $pad, 'bottom' => $pad, 'left' => $pad, 'linked' => false, 'unit' => 'px' ),
			'_is_responsive' => true,
		)
	);
}
