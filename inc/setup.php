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

/**
 * Register widget areas.
 *
 * @return void
 */
function saykoai_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'saykoai' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in the sidebar on posts and pages.', 'saykoai' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer', 'saykoai' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here to appear in the footer.', 'saykoai' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'saykoai_widgets_init' );