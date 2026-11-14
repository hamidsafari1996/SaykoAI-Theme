<?php
/**
 * Dynamic CSS Variables generation for live preview
 *
 * @package SaykoAI
 */

require_once get_parent_theme_file_path( '/inc/customizer/live-preview/helpers.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/notification.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/layout.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/colors.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/typography.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/buttons.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/scroll-to-top.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/breadcrumbs.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/comments.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/header.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/footer.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/sidebar.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/pagination.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/general/gutenberg-palette.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/single-post.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/blog.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/categories.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/author.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/search.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/pages.php' );
require_once get_parent_theme_file_path( '/inc/customizer/live-preview/sections/post-types/error-404.php' );

function saykoai_generate_css_variables() {
	$css = '';

	$css .= ':root {';

    $css .= saykoai_dynamic_css_notification();
    $css .= saykoai_dynamic_css_layout();
    $css .= saykoai_dynamic_css_colors();
    $css .= saykoai_dynamic_css_typography();
    $css .= saykoai_dynamic_css_buttons();
    $css .= saykoai_dynamic_css_scroll_to_top();
    $css .= saykoai_dynamic_css_breadcrumbs();
    $css .= saykoai_dynamic_css_comments();
    $css .= saykoai_dynamic_css_header();
    $css .= saykoai_dynamic_css_footer();
    $css .= saykoai_dynamic_css_sidebar();
    $css .= saykoai_dynamic_css_pagination();
    $css .= saykoai_dynamic_css_gutenberg_palette();

    $css .= saykoai_dynamic_css_single_post();
    $css .= saykoai_dynamic_css_blog();
    $css .= saykoai_dynamic_css_categories();
    $css .= saykoai_dynamic_css_author();
    $css .= saykoai_dynamic_css_search();
    $css .= saykoai_dynamic_css_error_404();

    $css .= ' }';

    // Apply max-width to main site elements
    $css .= "
    ";
    
    // ===========================================
    // PAGES VARIABLES
    // ===========================================

    $css .= ':root {';
    $css .= saykoai_dynamic_css_pages();
    $css .= ' }';

    return $css;
}