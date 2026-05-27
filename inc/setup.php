<?php
defined( 'ABSPATH' ) || exit;

function saykoai_setup() {
	load_theme_textdomain( 'saykoai', get_parent_theme_file_path( '/languages' ) );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary Menu', 'saykoai' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_theme_support( 'rtl' );
}
add_action( 'after_setup_theme', 'saykoai_setup' );

add_action( 'after_setup_theme', function () {
	$GLOBALS['content_width'] = apply_filters( 'saykoai_content_width', 640 );
}, 0 );