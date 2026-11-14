<?php
/**
 * SaykoAI Theme Customizer - WordPress Core Settings
 *
 * @package SaykoAI
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * WordPress Core Customizer Settings
 * 
 * This class organizes WordPress core sections (Site Identity, Menus, 
 * Homepage Settings, Additional CSS, Background Image) under the "Core" title
 * in the customizer and adds custom color controls for site title and tagline.
 */
class SaykoAI_WordPress_Core_Customizer {

    /**
     * Constructor
     * 
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function __construct( $wp_customize ) {
        $this->register_sections( $wp_customize );
        $this->register_settings( $wp_customize );
    }

    /**
     * Register customizer sections
     * 
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function register_sections( $wp_customize ) {
        // WordPress core sections are already registered
    }

    /**
     * Register customizer settings
     * 
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function register_settings( $wp_customize ) {
        // Position WordPress core sections and panels under the non-clickable
        // "Core" title at the root by using priorities (no panel assignment).
        // Core title priority is 60 in customizer.php; place items right after it.

        // Site Identity (title_tagline)
        if ( $wp_customize->get_section( 'title_tagline' ) ) {
            $wp_customize->get_section( 'title_tagline' )->panel = '';
            $wp_customize->get_section( 'title_tagline' )->priority = 61;
        }

        // Menus panel (force out of any panel and locate under Core title)
        if ( $wp_customize->get_panel( 'nav_menus' ) ) {
            $wp_customize->get_panel( 'nav_menus' )->priority = 62;
        }
        // Some environments register Menus as a section instead; handle that too
        if ( $wp_customize->get_section( 'nav_menus' ) ) {
            $wp_customize->get_section( 'nav_menus' )->panel = '';
            $wp_customize->get_section( 'nav_menus' )->priority = 62;
        }

        if ( $wp_customize->get_panel( 'widgets' ) ) {
            $wp_customize->get_panel( 'widgets' )->priority = 66;
        }

        // Homepage Settings
        if ( $wp_customize->get_section( 'static_front_page' ) ) {
            $wp_customize->get_section( 'static_front_page' )->panel = '';
            $wp_customize->get_section( 'static_front_page' )->priority = 63;
        }

        // Additional CSS
        if ( $wp_customize->get_section( 'custom_css' ) ) {
            $wp_customize->get_section( 'custom_css' )->panel = '';
            $wp_customize->get_section( 'custom_css' )->priority = 64;
        }

        // (Optional) Background Image, if present
        if ( $wp_customize->get_section( 'background_image' ) ) {
            $wp_customize->get_section( 'background_image' )->panel = '';
            $wp_customize->get_section( 'background_image' )->priority = 65;
        }
        
        // Add custom settings for WordPress core sections
        
        // Site Title Color
        $wp_customize->add_setting(
            'saykoai_site_title_color',
            array(
                'default'           => '#000000',
                'transport'         => 'postMessage',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'saykoai_site_title_color',
                array(
                    'label'       => __( 'Site Title Color', 'saykoai' ),
                    'description' => __( 'Choose the color for your site title', 'saykoai' ),
                    'section'     => 'title_tagline',
                    'settings'    => 'saykoai_site_title_color',
                    'priority'    => 20,
                )
            )
        );
        
        // Site Tagline Color
        $wp_customize->add_setting(
            'saykoai_site_tagline_color',
            array(
                'default'           => '#666666',
                'transport'         => 'postMessage',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'saykoai_site_tagline_color',
                array(
                    'label'       => __( 'Site Tagline Color', 'saykoai' ),
                    'description' => __( 'Choose the color for your site tagline', 'saykoai' ),
                    'section'     => 'title_tagline',
                    'settings'    => 'saykoai_site_tagline_color',
                    'priority'    => 30,
                )
            )
        );
        
        // Display Site Title and Tagline (already exists in WordPress, but we're modifying it)
        $wp_customize->get_control( 'display_header_text' )->priority = 10;
        $wp_customize->get_control( 'display_header_text' )->label = __( 'Display Site Title and Tagline', 'saykoai' );
    }
}