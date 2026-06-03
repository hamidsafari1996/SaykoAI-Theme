<?php
defined( 'ABSPATH' ) || exit;

function saykoai_scripts() {

	wp_enqueue_style(
		'saykoai-customizer',
		get_theme_file_uri( '/inc/build/css/customizer-front.css' ),
		array( 'saykoai-dynamic-css' ),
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

