<?php
/**
 * Block & Theme Support Features
 *
 * @package SaykoAI
 */

add_action( 'after_setup_theme', function() {

    // Enable support for block styles
    add_theme_support( 'wp-block-styles' );

    // Enable support for wide and full align images
    add_theme_support( 'align-wide' );

    // Enable support for responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Enable support for editor styles
    add_theme_support( 'editor-styles' );

    // Load editor styles
    add_editor_style( 'inc/build/css/customizer-styles.css' );
    add_editor_style( 'inc/build/css/editor-template-settings-styles.css' );

    // Register block patterns (you can add your own later)
    if ( function_exists( 'register_block_pattern' ) ) {
        register_block_pattern(
            'saykoai/sample-pattern',
            [
                'title'       => __( 'Sample Pattern', 'saykoai' ),
                'description' => __( 'A sample block pattern for SaykoAI theme.', 'saykoai' ),
                'content'     => "<!-- wp:paragraph --><p>Sample content here</p><!-- /wp:paragraph -->",
            ]
        );
    }

    // Register block styles (example for core/paragraph)
    if ( function_exists( 'register_block_style' ) ) {
        register_block_style(
            'core/paragraph',
            [
                'name'  => 'highlight',
                'label' => __( 'Highlight', 'saykoai' ),
            ]
        );
    }
});

// Template Settings sidebar (post/page/saykoai_template)
add_action( 'enqueue_block_editor_assets', function() {
    $screen = get_current_screen();
    if ( ! $screen || ! $screen->is_block_editor() ) {
        return;
    }
    $allowed = array( 'saykoai_template', 'post', 'page' );
    if ( ! in_array( $screen->post_type, $allowed, true ) ) {
        return;
    }

    $script_path = get_parent_theme_file_path( '/inc/build/js/editor-template-settings.js' );
    $style_path = get_parent_theme_file_path( '/inc/build/css/editor-template-settings-styles.css' );
    if ( ! file_exists( $script_path ) ) {
        return;
    }

    wp_enqueue_style(
        'saykoai-template-settings-sidebar-styles',
        get_parent_theme_file_uri( '/inc/build/css/editor-template-settings-styles.css' ),
        array(),
        file_exists( $style_path ) ? filemtime( $style_path ) : wp_get_theme()->get( 'Version' )
    );

    wp_enqueue_script(
        'saykoai-template-settings-sidebar',
        get_parent_theme_file_uri( '/inc/build/js/editor-template-settings.js' ),
        array( 'wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-i18n', 'wp-editor' ),
        filemtime( $script_path ),
        true
    );
});