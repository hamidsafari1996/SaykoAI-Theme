<?php
/**
 * SaykoAI Theme Customizer
 *
 * @package SaykoAI
 */

// Make sure WordPress customizer classes are loaded
if (!class_exists('WP_Customize_Partial')) {
	require_once ABSPATH . WPINC . '/customize/class-wp-customize-partial.php';
}
if (!class_exists('WP_Customize_Selective_Refresh')) {
	require_once ABSPATH . WPINC . '/customize/class-wp-customize-selective-refresh.php';
}

add_action('customize_controls_print_footer_scripts', array('_WP_Editors', 'force_uncompressed_tinymce'), 1);
add_action('customize_controls_print_footer_scripts', array('_WP_Editors', 'print_default_editor_scripts'), 45);

// Load helper functions
require_once get_template_directory() . '/inc/customizer/helpers.php';
require_once get_template_directory() . '/inc/customizer/live-preview/helpers.php';

// Robust boolean option checker for Extensions visibility
if (!function_exists('saykoai_option_is_enabled')) {
    function saykoai_option_is_enabled($option_name) {
        $value = get_option($option_name, false);
        return ($value === '1' || $value === 1 || $value === true || $value === 'true' || $value === 'yes' || $value === 'on');
    }
}

// Load custom controls
require_once get_template_directory() . '/inc/customizer/controls/slider-control.php';
require_once get_template_directory() . '/inc/customizer/controls/switch-button.php';
require_once get_template_directory() . '/inc/customizer/controls/number-input.php';
require_once get_template_directory() . '/inc/customizer/controls/spacing-control.php';
require_once get_template_directory() . '/inc/customizer/controls/react-tabs-control.php';
require_once get_template_directory() . '/inc/customizer/controls/section-separator.php';
require_once get_template_directory() . '/inc/customizer/controls/responsive-control.php';
require_once get_template_directory() . '/inc/customizer/controls/color-button.php';
require_once get_template_directory() . '/inc/customizer/controls/color-button-pair.php';
require_once get_template_directory() . '/inc/customizer/controls/background-control.php';
require_once get_template_directory() . '/inc/customizer/controls/global-palette.php';
require_once get_template_directory() . '/inc/customizer/controls/font-selector.php';
require_once get_template_directory() . '/inc/customizer/controls/toggle-button-group.php';
require_once get_template_directory() . '/inc/customizer/controls/select-box.php';
require_once get_template_directory() . '/inc/customizer/controls/svg-radio-button.php';
require_once get_template_directory() . '/inc/customizer/controls/manage-options.php';
require_once get_template_directory() . '/inc/customizer/controls/openai-models-checkbox.php';

// Load section classes
require_once get_template_directory() . '/inc/customizer/options/general/general.php';
require_once get_template_directory() . '/inc/customizer/options/general/notification.php';
require_once get_template_directory() . '/inc/customizer/options/general/cursor.php';
require_once get_template_directory() . '/inc/customizer/options/general/layout.php';
require_once get_template_directory() . '/inc/customizer/options/general/buttons.php';
require_once get_template_directory() . '/inc/customizer/options/general/breadcrumbs.php';
require_once get_template_directory() . '/inc/customizer/options/general/comments-defaults.php';
require_once get_template_directory() . '/inc/customizer/options/general/comments.php';
require_once get_template_directory() . '/inc/customizer/options/general/scroll-to-top.php';
require_once get_template_directory() . '/inc/customizer/options/general/manage-options.php';
require_once get_template_directory() . '/inc/customizer/options/general/header.php';
require_once get_template_directory() . '/inc/customizer/options/general/footer.php';
require_once get_template_directory() . '/inc/customizer/options/general/typography.php';
require_once get_template_directory() . '/inc/customizer/options/general/sidebar.php';
require_once get_template_directory() . '/inc/customizer/options/general/pagination.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/single-post.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/archive-section-defaults.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/blog.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/categories.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/post-category.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/pages.php';
require_once get_template_directory() . '/inc/customizer/options/general/colors.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/author.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/search.php';
require_once get_template_directory() . '/inc/customizer/options/post-types/error-404.php';
require_once get_template_directory() . '/inc/customizer/options/core/wordpress-core.php';
// LLM options
require_once get_template_directory() . '/inc/customizer/options/llm/openai.php';
require_once get_template_directory() . '/inc/customizer/options/llm/custom-api.php';
require_once get_template_directory() . '/inc/customizer/options/llm/single-chat.php';
// PMPro options (only load if PMPro is active)
if ( function_exists( 'pmpro_getAllLevels' ) || class_exists( 'PMPro' ) ) {
	require_once get_template_directory() . '/inc/customizer/options/PMPro/general.php';
	require_once get_template_directory() . '/inc/customizer/options/PMPro/membership-login-page.php';
	require_once get_template_directory() . '/inc/customizer/options/PMPro/blocks.php';
	require_once get_template_directory() . '/inc/customizer/options/PMPro/blocks-button.php';
	require_once get_template_directory() . '/inc/customizer/options/PMPro/blocks-tag-a.php';
	require_once get_template_directory() . '/inc/customizer/options/PMPro/tables.php';
}

add_action('customize_register', function($wp_customize) {
	require get_template_directory() . '/inc/classes/class-saykoai-group-title.php';
	require get_template_directory() . '/inc/classes/class-saykoai-pro-button.php';

	// Ensure WordPress recognizes our custom section type
	if (method_exists($wp_customize, 'register_section_type')) {
		$wp_customize->register_section_type('SaykoAI_Group_Title');
		$wp_customize->register_section_type('SaykoAI_Pro_Button');
	}

	$wp_customize->get_setting('blogname')->transport = 'postMessage';
	$wp_customize->get_setting('blogdescription')->transport = 'postMessage';

	if (isset($wp_customize->selective_refresh)) {
		$wp_customize->selective_refresh->add_partial('blogname', [
			'selector'        => '.site-title a',
			'render_callback' => function() { bloginfo('name'); },
		]);
		$wp_customize->selective_refresh->add_partial('blogdescription', [
			'selector'        => '.site-description',
			'render_callback' => function() { bloginfo('description'); },
		]);
	}

	// Remove default sections that we'll replace
	if (function_exists('is_shop')) {
		$wp_customize->remove_section('header_image');
		$wp_customize->remove_section('colors');
	}

	// Pro purchase button at the top of General Options
	$wp_customize->add_section(
		new SaykoAI_Pro_Button(
			$wp_customize,
			'saykoai_pro_button',
			[
				'title'           => esc_html__( 'Get SaykoAI Pro', 'saykoai' ),
				'priority'        => 0,
				'button_url'      => 'https://saykoai.site/#Pricing',
				'button_text'     => esc_html__( 'Get SaykoAI Pro', 'saykoai' ),
				'active_callback' => '__return_true',
			]
		)
	);
	$wp_customize->add_setting(
		'saykoai_pro_button_dummy',
		[
			'sanitize_callback' => '__return_empty_string',
		]
	);
	$wp_customize->add_control(
		'saykoai_pro_button_dummy',
		[
			'type'    => 'hidden',
			'section' => 'saykoai_pro_button',
		]
	);

	// Register main panels
	// Root-level non-clickable title above the first page list
	$wp_customize->add_section(
		new SaykoAI_Group_Title(
			$wp_customize,
			'saykoai_root_general_title',
			[
				'title'            => esc_html__('General Options', 'saykoai'),
				'priority'         => 1,
				'kind'             => 'option',
				'active_callback'  => '__return_true',
			]
		)
	);
	// Hidden control to ensure section is treated as non-empty and rendered
	$wp_customize->add_setting('saykoai_root_general_title_dummy', [
		'sanitize_callback' => '__return_empty_string',
	]);
	$wp_customize->add_control('saykoai_root_general_title_dummy', [
		'type'    => 'hidden',
		'section' => 'saykoai_root_general_title',
	]);

	// Removed legacy panels; sections live at root under titles

	// Root-level non-clickable title for Post Type group
	$wp_customize->add_section(
		new SaykoAI_Group_Title(
			$wp_customize,
			'saykoai_root_post_type_title',
			[
				'title'            => esc_html__('Post Type', 'saykoai'),
				'priority'         => 50,
				'kind'             => 'option',
				'active_callback'  => '__return_true',
			]
		)
	);
	$wp_customize->add_setting('saykoai_root_post_type_title_dummy', [
		'sanitize_callback' => '__return_empty_string',
	]);
	$wp_customize->add_control('saykoai_root_post_type_title_dummy', [
		'type'    => 'hidden',
		'section' => 'saykoai_root_post_type_title',
	]);

	// Root-level non-clickable title for LLM group
	$wp_customize->add_section(
		new SaykoAI_Group_Title(
			$wp_customize,
			'saykoai_root_llm_title',
			[
				'title'            => esc_html__('LLM', 'saykoai'),
				'priority'         => 10,
				'kind'             => 'option',
				'active_callback'  => '__return_true',
			]
		)
	);
	$wp_customize->add_setting('saykoai_root_llm_title_dummy', [
		'sanitize_callback' => '__return_empty_string',
	]);
	$wp_customize->add_control('saykoai_root_llm_title_dummy', [
		'type'    => 'hidden',
		'section' => 'saykoai_root_llm_title',
	]);

	// Sections under LLM are registered by their respective class files
	// OpenAI (priority 11), Custom AI Model (priority 12), Single Chat (priority 13)

	// Root-level non-clickable title for PMPro group (only if PMPro is active)
	if ( function_exists( 'pmpro_getAllLevels' ) || class_exists( 'PMPro' ) ) {
		$wp_customize->add_section(
			new SaykoAI_Group_Title(
				$wp_customize,
				'saykoai_root_pmpro_title',
				[
					'title'            => esc_html__('PMPro', 'saykoai'),
					'priority'         => 20, // After LLM (priority 10)
					'kind'             => 'option',
					'active_callback'  => '__return_true',
				]
			)
		);
		$wp_customize->add_setting('saykoai_root_pmpro_title_dummy', [
			'sanitize_callback' => '__return_empty_string',
		]);
		$wp_customize->add_control('saykoai_root_pmpro_title_dummy', [
			'type'    => 'hidden',
			'section' => 'saykoai_root_pmpro_title',
		]);
	}

	// Removed old panel-specific General Options title

	// Add Core as a special section using the group title class
	$wp_customize->add_section(
		new SaykoAI_Group_Title(
			$wp_customize,
			'core',
			[
				'title'            => esc_html__('Core', 'saykoai'),
				'priority'         => 60,
				'kind'             => 'option',
				'active_callback'  => '__return_true',
			]
		)
	);
	// Hidden control to ensure Core section is treated as non-empty and rendered
	$wp_customize->add_setting('core_dummy', [
		'sanitize_callback' => '__return_empty_string',
	]);
	$wp_customize->add_control('core_dummy', [
		'type'    => 'hidden',
		'section' => 'core',
	]);


	// Instantiate section classes (each class registers its own section and controls)
	new SaykoAI_General_Customizer($wp_customize);
	new SaykoAI_Notification_Customizer($wp_customize);
	new SaykoAI_Cursor_Customizer($wp_customize);
	new SaykoAI_Layout_Customizer($wp_customize);
	new SaykoAI_Buttons_Customizer($wp_customize);
	new SaykoAI_Breadcrumbs_Customizer($wp_customize);
	new SaykoAI_Comments_Customizer($wp_customize);
	new SaykoAI_Scroll_To_Top_Customizer($wp_customize);
	new SaykoAI_Manage_Options_Customizer($wp_customize);
	new SaykoAI_Header_Customizer($wp_customize);
	new SaykoAI_Footer_Customizer($wp_customize);
	new SaykoAI_Typography_Customizer($wp_customize);
	new SaykoAI_Sidebar_Customizer($wp_customize);
	new SaykoAI_Pagination_Customizer($wp_customize);
	new SaykoAI_Colors_Customizer($wp_customize);
	new SaykoAI_Single_Post_Customizer($wp_customize);
	new SaykoAI_Blog_Customizer($wp_customize);
	new SaykoAI_Categories_Customizer($wp_customize);
	new SaykoAI_Pages_Customizer($wp_customize);
	new SaykoAI_Author_Customizer($wp_customize);
    new SaykoAI_Search_Customizer($wp_customize);
	new SaykoAI_Post_Category_Customizer($wp_customize);
    new SaykoAI_404_Customizer($wp_customize);
	new SaykoAI_WordPress_Core_Customizer($wp_customize);
    // LLM
    new SaykoAI_LLM_OpenAI_Customizer($wp_customize);
    new SaykoAI_LLM_Custom_API_Customizer($wp_customize);
    new SaykoAI_LLM_Single_Chat_Customizer($wp_customize);
	
	// PMPro (only if active)
	if ( function_exists( 'pmpro_getAllLevels' ) || class_exists( 'PMPro' ) ) {
		new SaykoAI_PMPro_General_Customizer($wp_customize);
		// Blocks panel must be created first before membership-login-page section
		new SaykoAI_PMPro_Blocks_Customizer($wp_customize);
		new SaykoAI_PMPro_Blocks_Button_Customizer($wp_customize);
		new SaykoAI_PMPro_Blocks_Tag_A_Customizer($wp_customize);
		new SaykoAI_PMPro_Membership_Login_Page_Customizer($wp_customize);
		new SaykoAI_PMPro_Tables_Customizer($wp_customize);
	}
	// ... (instantiate other section classes as needed)

});

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
add_action('customize_preview_init', function() {
	$theme = wp_get_theme();
	$preview_script_path = get_template_directory() . '/inc/build/js/customizer-preview.js';
	$preview_script_uri = get_template_directory_uri() . '/inc/build/js/customizer-preview.js';
	
	// Enqueue the customizer preview script directly
	// Use filemtime for cache busting, but fallback to version if file doesn't exist
	$version = file_exists($preview_script_path) ? filemtime($preview_script_path) : SAYKOAI_VERSION;
	
	wp_enqueue_script(
		'saykoai-customizer-preview',
		$preview_script_uri,
		['customize-preview', 'jquery'],
		$version,
		true
	);

	wp_localize_script(
		'saykoai-customizer-preview',
		'saykoai_customizer_localizations',
		[
			'site_title'   => esc_html( get_bloginfo( 'name' ) ),
			'theme_author' => esc_html( $theme->get( 'Author' ) ),
		]
	);
});

/**
 * Enqueue JavaScripts & CSS for Customizer controls
 * 
 * Only loads these scripts in the customizer admin panel
 */
add_action('customize_controls_enqueue_scripts', function() {
	$theme = wp_get_theme();

	wp_enqueue_editor();
	
	// Enqueue Dashicons for tab icons
	wp_enqueue_style('dashicons');

	$customizer_styles_asset = saykoai_resolve_customizer_styles_asset();
	$customizer_styles_path  = saykoai_get_build_asset_path( $customizer_styles_asset );
	$customizer_controls_js  = saykoai_get_build_asset_path( 'js/customizer-controls.js' );
	$customizer_settings_js  = saykoai_get_build_asset_path( 'js/customizer-settings.js' );

	if ( ! file_exists( $customizer_styles_path ) ) {
		add_action(
			'customize_controls_print_footer_scripts',
			static function () {
				printf(
					'<div class="notice notice-error"><p>%s</p></div>',
					esc_html__( 'SaykoAI theme assets are missing. Run npm run build in the theme directory, then reload the Customizer.', 'saykoai' )
				);
			},
			1
		);
	} else {
		wp_enqueue_style(
			'saykoai-customizer-styles',
			saykoai_get_build_asset_uri( $customizer_styles_asset ),
			array(),
			saykoai_get_build_asset_version( $customizer_styles_asset )
		);

		// Remove the default arrow pseudo-element from our non-clickable title sections
		wp_add_inline_style(
			'saykoai-customizer-styles',
			'.control-section-saykoai-group-title .accordion-section-title::after,'
			. '.saykoai-group-title .accordion-section-title::after,'
			. '.saykoai-option-title .accordion-section-title::after,'
			. '.saykoai-group-divider .accordion-section-title::after { content: none !important; display: none !important; }'
			. '.control-section-saykoai-group-title .accordion-section-title { cursor: default; }'
		);
	}

	// Enqueue our custom scripts
	if ( file_exists( $customizer_controls_js ) ) {
		wp_enqueue_script(
			'saykoai-customizer-controls',
			saykoai_get_build_asset_uri( 'js/customizer-controls.js' ),
			array( 'jquery', 'customize-controls', 'wp-element', 'wp-i18n' ),
			saykoai_get_build_asset_version( 'js/customizer-controls.js' ),
			true
		);
	}

	if ( file_exists( $customizer_settings_js ) ) {
		wp_enqueue_script(
			'saykoai-customizer-settings',
			saykoai_get_build_asset_uri( 'js/customizer-settings.js' ),
			array( 'jquery', 'customize-controls', 'saykoai-customizer-controls' ),
			saykoai_get_build_asset_version( 'js/customizer-settings.js' ),
			true
		);
	}

	// Enqueue consolidated customizer controls JavaScript
	$controls_script_path = get_template_directory() . '/assets/js/customizer-controls.js';
	if ( file_exists( $controls_script_path ) ) {
		wp_enqueue_script(
			'saykoai-customizer-controls-standalone',
			get_template_directory_uri() . '/assets/js/customizer-controls.js',
			array( 'jquery', 'customize-controls' ),
			filemtime( $controls_script_path ),
			false
		);
	}
});