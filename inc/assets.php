<?php
defined( 'ABSPATH' ) || exit;

/**
 * Static Customizer CSS variable defaults (fresh install fallbacks).
 */
function saykoai_enqueue_customizer_variables() {
	$variables_css_path = get_parent_theme_file_path( '/assets/css/customizer-variables.css' );

	wp_enqueue_style(
		'saykoai-customizer-variables',
		get_theme_file_uri( '/assets/css/customizer-variables.css' ),
		array(),
		file_exists( $variables_css_path ) ? filemtime( $variables_css_path ) : SAYKOAI_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'saykoai_enqueue_customizer_variables', 5 );

function saykoai_scripts() {
	// Core block styles (alignments, embeds, block layout) on the frontend.
	wp_enqueue_style( 'wp-block-library' );

	wp_enqueue_style(
		'saykoai-customizer',
		get_theme_file_uri( '/inc/build/css/customizer-front.css' ),
		array( 'wp-block-library', 'saykoai-dynamic-css', 'saykoai-customizer-variables' ),
		SAYKOAI_VERSION
	);

	wp_enqueue_script(
		'saykoai-navigation',
		get_theme_file_uri( '/assets/js/navigation.js' ),
		array(),
		SAYKOAI_VERSION,
		true
	);

	wp_enqueue_script(
		'saykoai-main',
		get_theme_file_uri( '/assets/js/main.js' ),
		array( 'jquery' ),
		SAYKOAI_VERSION,
		true
	);

	wp_enqueue_script(
		'saykoai-cursor',
		get_theme_file_uri( '/inc/build/js/cursor.js' ),
		array(),
		SAYKOAI_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'saykoai_scripts', 9 );

