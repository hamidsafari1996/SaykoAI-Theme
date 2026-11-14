<?php
/**
 * 404 Page Section (Post Type > 404)
 *
 * @package SaykoAI
 */

class SaykoAI_404_Customizer {
    public function __construct( $wp_customize ) {
        $wp_customize->add_section( 'saykoai_404_section', [
            'title'    => __( '404 Page', 'saykoai' ),
            'priority' => 55,
        ] );
    }
}
