<?php
/**
 * Shared default values for Comments customizer settings.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default border color for comment items and form fields.
 *
 * @return string
 */
function saykoai_get_comments_border_color_default() {
	return '#e1e8ed';
}

/**
 * Default Post Comment button background colors.
 *
 * @return array<string, string>
 */
function saykoai_get_comments_submit_bg_defaults() {
	return array(
		'bg_color'       => '#66c71c',
		'bg_hover_color' => '#52a816',
	);
}

/**
 * Default Post Comment button border colors.
 *
 * @return array<string, string>
 */
function saykoai_get_comments_submit_border_defaults() {
	return array(
		'border_color'       => '#66c71c',
		'border_hover_color' => '#52a816',
	);
}

/**
 * Default Post Comment button padding (desktop).
 *
 * @return array<string, int|string>
 */
function saykoai_get_comments_submit_padding_default_desktop() {
	return array(
		'top'    => 10,
		'right'  => 20,
		'bottom' => 10,
		'left'   => 20,
		'unit'   => 'px',
	);
}

/**
 * JSON default for responsive Post Comment button padding.
 *
 * @return string
 */
function saykoai_get_comments_submit_padding_default_json() {
	$desktop = saykoai_get_comments_submit_padding_default_desktop();

	return wp_json_encode(
		array(
			'desktop'        => $desktop,
			'tablet'         => $desktop,
			'mobile'         => $desktop,
			'_is_responsive' => true,
		)
	);
}
