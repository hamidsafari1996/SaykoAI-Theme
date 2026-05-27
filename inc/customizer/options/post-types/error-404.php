<?php
/**
 * 404 Page Section (Post Type > 404)
 *
 * @package SaykoAI
 */

class SaykoAI_404_Customizer {
    public function __construct( $wp_customize ) {
        // Add 404 section under Post Type group title (root-level)
        $wp_customize->add_section( 'saykoai_404_section', [
            'title'    => __( '404 Page', 'saykoai' ),
            'priority' => 55,
        ] );
        // 404 Page Builder Button
        $wp_customize->add_setting('error_404_builder_button', array(
            'sanitize_callback' => '__return_empty_string',
        ));

        $wp_customize->add_control('error_404_builder_button', array(
            'section' => 'saykoai_404_section',
            'label'   => __('Template Builder', 'saykoai'),
            'description' => sprintf(
                /* translators: %s: URL to edit 404 page layouts */
                __( 'Design your 404 page layout using Gutenberg blocks. %s', 'saykoai' ),
                '<br><a href="' . esc_url( admin_url('edit.php?post_type=saykoai_template') ) . '" class="flex justify-center items-center bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full !not-italic mt-3" target="_top">' . esc_html__('Open Template Builder', 'saykoai') . '</a>'
            ),
            'type'    => 'hidden',
        ));
        // Build choices from saykoai_template CPT with meta field
        $choices = [ 0 => __( '— Select Template —', 'saykoai' ) ];
        $templates = get_posts( [
            'post_type'      => 'saykoai_template',
            'post_status'    => array('publish', 'draft'),
            'posts_per_page' => 100,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'layout',
        ] );
        if ( ! empty( $templates ) && ! is_wp_error( $templates ) ) {
            foreach ( $templates as $template ) {
                // Skip null or invalid template objects
                if ( ! $template || ! is_object( $template ) || ! isset( $template->ID ) ) {
                    continue;
                }
                $choices[ (string) $template->ID ] = $template->post_title . ( 'publish' === $template->post_status ? '' : ' (' . ucfirst( $template->post_status ) . ')' );
            }
        }

        // Setting: selected 404 template
        $wp_customize->add_setting( 'error_404_template_id', [
            'default'           => 0,
            'sanitize_callback' => 'absint',
            'transport'         => 'refresh',
            'type'              => 'theme_mod',
        ] );

        // Control: select box of templates
        $wp_customize->add_control( new Saykoai_Select_Box_Control(
            $wp_customize,
            'error_404_template_id',
            [
                'label'       => __( '404 Template', 'saykoai' ),
                'description' => __( 'Choose a Template Builder item to render on the 404 page.', 'saykoai' ),
                'section'     => 'saykoai_404_section',
                'choices'     => $choices,
            ]
        ) );
    }
}


