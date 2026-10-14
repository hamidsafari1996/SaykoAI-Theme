<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package SaykoAI
 */

/**
 * Whether SaykoAI Companion is available.
 *
 * Uses the plugin bootstrap class (Theme Check–compliant; do not use is_plugin_active() in themes).
 *
 * @return bool
 */
function saykoai_is_engine_active() {
	return class_exists( '\SaykoAI\Companion\Bootstrap' );
}

/**
 * Whether the theme header should render (requires Engine for per-post meta).
 *
 * @return bool
 */
function saykoai_should_show_header() {
	if ( class_exists( '\SaykoAI\Companion\Meta\PostPageMeta' ) ) {
		return \SaykoAI\Companion\Meta\PostPageMeta::should_show_header();
	}

	return true;
}

/**
 * Whether the theme footer should render (requires Engine for per-post meta).
 *
 * @return bool
 */
function saykoai_should_show_footer() {
	if ( class_exists( '\SaykoAI\Companion\Meta\PostPageMeta' ) ) {
		return \SaykoAI\Companion\Meta\PostPageMeta::should_show_footer();
	}

	return true;
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function saykoai_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

    // Add sidebar classes on single post and page templates
    if ( is_single() ) {
		// Check if sidebar is active (custom layout only)
		$active_sidebar_layout = (int) get_theme_mod('saykoai_active_sidebar_layout', 0);
		$has_custom_sidebar = $active_sidebar_layout > 0 && get_post_type( $active_sidebar_layout ) === 'sayko_sidebar';

		$post_id_single = get_queried_object_id();

		if ( $post_id_single && saykoai_is_sidebar_disabled_for_post_id( $post_id_single ) ) {
			$classes[] = 'no-sidebar';
		} elseif ( $has_custom_sidebar ) {
			$classes[] = 'has-sidebar';
		} else {
			$classes[] = 'no-sidebar';
		}
    } elseif ( is_page() ) {
        // Pages: respect layout selection + available sidebars
        $active_sidebar_layout = (int) get_theme_mod('saykoai_active_sidebar_layout', 0);
        $has_custom_sidebar = $active_sidebar_layout > 0 && get_post_type( $active_sidebar_layout ) === 'sayko_sidebar';
        
        if ( saykoai_pages_has_sidebar() && $has_custom_sidebar ) {
            $classes[] = 'has-sidebar';
        } else {
            $classes[] = 'no-sidebar';
        }
    } else {
        // Other templates
        $classes[] = 'no-sidebar';
	}

	// Add footer background type class
	$footer_bg_color = get_theme_mod('footer_bg_color', '#f8f9fa');
	$footer_bg_type = 'solid'; // default
	if (filter_var($footer_bg_color, FILTER_VALIDATE_URL) || (strpos($footer_bg_color, 'url(') !== false)) {
		$footer_bg_type = 'image';
	} elseif (strpos($footer_bg_color, 'gradient') !== false) {
		$footer_bg_type = 'gradient';
	}
	$classes[] = 'footer-bg-' . $footer_bg_type;

	// Add site background type class
	$site_background = get_theme_mod('site_background', '#ffffff');
	$site_bg_type = 'solid'; // default
	if (filter_var($site_background, FILTER_VALIDATE_URL) || (strpos($site_background, 'url(') !== false)) {
		$site_bg_type = 'image';
	} elseif (strpos($site_background, 'gradient') !== false) {
		$site_bg_type = 'gradient';
	}
	$classes[] = 'site-bg-' . $site_bg_type;

	return $classes;
}
add_filter( 'body_class', 'saykoai_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function saykoai_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'saykoai_pingback_header' );

/**
 * Render header items based on position
 *
 * @param array $items Array of header items.
 * @param string $position Position (left, center, right).
 */
function saykoai_render_header_items($items, $position) {
    // Get items position settings
    $items_position = array();
    foreach ($items as $item) {
        $item_position = get_theme_mod('header_' . $item . '_position', 'left');
        if ($item_position === $position) {
            $items_position[] = $item;
        }
    }

    // Render each item (Theme Check: use locate_template for template parts)
    foreach ( $items_position as $item ) {
        $loaded = locate_template( array( 'template-parts/header/elements/' . $item . '.php' ), true, false );
        if ( $loaded ) {
            // Template was loaded by locate_template( ..., true ).
        }
    }
}

/**
 * Get social icon SVG
 *
 * @param string $network Social network name.
 */
function saykoai_get_social_icon($network) {
    switch ($network) {
        case 'facebook':
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/></svg>';
            break;
        case 'twitter':
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M23.44 4.83c-.8.37-1.5.38-2.22.02.93-.56.98-.96 1.32-2.02-.88.52-1.86.9-2.9 1.1-.82-.88-2-1.43-3.3-1.43-2.5 0-4.55 2.04-4.55 4.54 0 .36.03.7.1 1.04-3.77-.2-7.12-2-9.36-4.75-.4.67-.6 1.45-.6 2.3 0 1.56.8 2.95 2 3.77-.74-.03-1.44-.23-2.05-.57v.06c0 2.2 1.56 4.03 3.64 4.44-.67.2-1.37.2-2.06.08.58 1.8 2.26 3.12 4.25 3.16C5.78 18.1 3.37 18.74 1 18.46c2 1.3 4.4 2.04 6.97 2.04 8.35 0 12.92-6.92 12.92-12.93 0-.2 0-.4-.02-.6.9-.63 1.96-1.22 2.56-2.14z"/></svg>';
            break;
        case 'instagram':
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>';
            break;
        case 'linkedin':
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.7 3H4.3A1.3 1.3 0 003 4.3v15.4A1.3 1.3 0 004.3 21h15.4a1.3 1.3 0 001.3-1.3V4.3A1.3 1.3 0 0019.7 3zM8.339 18.338H5.667v-8.59h2.672v8.59zM7.004 8.574a1.548 1.548 0 11-.002-3.096 1.548 1.548 0 01.002 3.096zm11.335 9.764H15.67v-4.177c0-.996-.017-2.278-1.387-2.278-1.389 0-1.601 1.086-1.601 2.206v4.249h-2.667v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.779 3.203 4.092v4.711z"/></svg>';
            break;
        case 'x':
            echo '<svg xmlns="http://www.w3.org/2000/svg" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd" clip-rule="evenodd" viewBox="0 0 512 462.799"><path fill-rule="nonzero" fill="currentColor" d="M403.229 0h78.506L310.219 196.04 512 462.799H354.002L230.261 301.007 88.669 462.799h-78.56l183.455-209.683L0 0h161.999l111.856 147.88L403.229 0zm-27.556 415.805h43.505L138.363 44.527h-46.68l283.99 371.278z"></path></svg>';
            break;
        case 'youtube':
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>';
            break;
        case 'pinterest':
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/></svg>';
            break;
        default:
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>';
    }
}

/**
 * Default menu fallback — list pages when no menu is assigned.
 */
function saykoai_default_menu() {
    echo '<ul id="primary-menu" class="primary-menu">';
    wp_list_pages(
        array(
            'title_li' => '',
        )
    );
    echo '</ul>';
}

/**
 * Check if current page is a single chat page
 * 
 * @return bool True if single chat page, false otherwise
 */
function saykoai_is_single_chat_page() {
    // Check if we're on a single saykoai_chat post type page
    if ( ! is_singular() ) {
        return false;
    }
    
    // Check if the current post type is saykoai_chat
    $post_type = get_post_type();
    if ( $post_type === 'saykoai_chat' ) {
        return true;
    }
    
    return false;
}

/**
 * LLM Single Chat layout from Customizer (narrow, wide, none).
 *
 * @return string
 */
function saykoai_get_llm_single_chat_layout() {
    $layout_raw  = get_theme_mod( 'llm_single_chat_layout', wp_json_encode( array( 'selected' => 'wide' ) ) );
    $layout_data = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    $layout      = isset( $layout_data['selected'] ) ? sanitize_key( (string) $layout_data['selected'] ) : 'wide';
    $allowed     = array( 'narrow', 'wide', 'none' );

    if ( ! in_array( $layout, $allowed, true ) ) {
        return 'wide';
    }

    return $layout;
}

/**
 * Get the header template
 * 
 * @return string Header template path
 */
function saykoai_get_header_template() {
    $template = get_theme_file_path( '/template-parts/header/default.php' );
    $active_layout_id = saykoai_get_active_header_layout_id();

    // If a header layout is selected, use dynamic template
    if ( $active_layout_id > 0 ) {
        $post = get_post( $active_layout_id );
        if ( $post ) {
            $post_type = $post->post_type;
            // Support both old 'sayko_header' post type and new 'saykoai_template' with meta
            if ( $post_type === 'sayko_header' ) {
                $template = get_theme_file_path( '/template-parts/header/dynamic.php' );
            } elseif ( $post_type === 'saykoai_template' ) {
                // Check if this template is a header type via meta field
                $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                if ( $driver_type === 'header' ) {
        $template = get_theme_file_path( '/template-parts/header/dynamic.php' );
                }
            }
        }
    }

    return apply_filters( 'saykoai_header_template', $template );
}

/**
 * Get the active header layout ID based on context
 * 
 * @return int Header layout ID, 0 if none
 */
function saykoai_get_active_header_layout_id() {
    // Check if we're on a single chat page and a custom header is selected
    if ( saykoai_is_single_chat_page() ) {
        $single_chat_header_id = (int) get_theme_mod('llm_single_chat_header', 0);
        if ( $single_chat_header_id > 0 ) {
            $post = get_post( $single_chat_header_id );
            if ( $post ) {
                $post_type = $post->post_type;
                // Verify this is a valid header
                $is_valid_header = false;
                if ( $post_type === 'sayko_header' ) {
                    $is_valid_header = true;
                } elseif ( $post_type === 'saykoai_template' ) {
                    $driver_type = get_post_meta( $single_chat_header_id, 'saykoai_template_driver_type', true );
                    if ( $driver_type === 'header' ) {
                        $is_valid_header = true;
                    }
                }
                
                if ( $is_valid_header ) {
                    return $single_chat_header_id;
                }
            }
        }
    }
    
    // Fall back to default header
    return (int) get_theme_mod('saykoai_active_header_layout', 0);
}

/**
 * Include the header template
 */
function saykoai_header() {

    // Disable header when post / page / layout-template meta asks to hide chrome (includes Gutenberg archives & 404 layout shells).
    if ( ! saykoai_should_show_header() ) {
        return;
    }



    $template = saykoai_get_header_template();
    $active_layout_id = saykoai_get_active_header_layout_id();

    if ( file_exists( $template ) ) {
        if ( basename( $template ) === 'dynamic.php' ) {
            echo '<header id="sa-masthead" class="site-header sa-site-header" data-effect="' . esc_attr(get_theme_mod('header_effects', 'default')) . '"' . (get_theme_mod('header_sticky_enabled', false) ? ' data-sticky="true"' : '') . '><div class="sa-container">';
            if ( $active_layout_id > 0 ) {
                // Render Gutenberg content of the selected header layout
                $post = get_post( $active_layout_id );
                if ( $post ) {
                    $post_type = $post->post_type;
                    // Verify this is a valid header post type
                    $is_valid_header = false;
                    if ( $post_type === 'sayko_header' ) {
                        $is_valid_header = true;
                    } elseif ( $post_type === 'saykoai_template' ) {
                        $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                        if ( $driver_type === 'header' ) {
                            $is_valid_header = true;
                        }
                    }
                    
                    if ( $is_valid_header ) {
                    $can_view = ( 'publish' === $post->post_status ) || current_user_can( 'edit_post', $active_layout_id );
                    if ( $can_view ) {
                        $content = $post->post_content;
                            if ( ! empty( $content ) ) {
                        echo do_blocks( $content );
                            }
                        }
                    }
                }
            }
            echo '</div></header>';
        } else {
            get_template_part( 'template-parts/header/default' );
        }
    }
}

/**
 * Get the active footer layout ID based on context
 * 
 * @return int Footer layout ID, 0 if none
 */
function saykoai_get_active_footer_layout_id() {
    // Check if we're on a single chat page and a custom footer is selected
    if ( saykoai_is_single_chat_page() ) {
        $single_chat_footer_id = (int) get_theme_mod('llm_single_chat_footer', 0);
        if ( $single_chat_footer_id > 0 ) {
            $post = get_post( $single_chat_footer_id );
            if ( $post ) {
                $post_type = $post->post_type;
                // Verify this is a valid footer
                $is_valid_footer = false;
                if ( $post_type === 'sayko_footer' ) {
                    $is_valid_footer = true;
                } elseif ( $post_type === 'saykoai_template' ) {
                    $driver_type = get_post_meta( $single_chat_footer_id, 'saykoai_template_driver_type', true );
                    if ( $driver_type === 'footer' ) {
                        $is_valid_footer = true;
                    }
                }
                
                if ( $is_valid_footer ) {
                    return $single_chat_footer_id;
                }
            }
        }
    }
    
    // Fall back to default footer
    return (int) get_theme_mod('saykoai_active_footer_layout', 0);
}

/**
 * Get the footer template
 * 
 * @return string Footer template path
 */
function saykoai_get_footer_template() {
    $template = get_theme_file_path( '/template-parts/footer/default.php' );
    $active_layout_id = saykoai_get_active_footer_layout_id();

    // If a footer layout is selected, use dynamic template
    if ( $active_layout_id > 0 ) {
        $post = get_post( $active_layout_id );
        if ( $post ) {
            $post_type = $post->post_type;
            // Support both old 'sayko_footer' post type and new 'saykoai_template' with meta
            if ( $post_type === 'sayko_footer' ) {
                $template = get_theme_file_path( '/template-parts/footer/dynamic.php' );
            } elseif ( $post_type === 'saykoai_template' ) {
                // Check if this template is a footer type via meta field
                $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                if ( $driver_type === 'footer' ) {
        $template = get_theme_file_path( '/template-parts/footer/dynamic.php' );
                }
            }
        }
    }

    return apply_filters( 'saykoai_footer_template', $template );
}

/**
 * Include the footer template or render blocks for selected layout
 */
function saykoai_footer() {

    if ( ! saykoai_should_show_footer() ) {
        return;
    }

    $template = saykoai_get_footer_template();
    $active_layout_id = saykoai_get_active_footer_layout_id();

    if ( file_exists( $template ) ) {
        if ( basename( $template ) === 'dynamic.php' ) {
            echo '<footer id="sa-colophon" class="site-footer sa-site-footer"><div class="sa-container">';
            if ( $active_layout_id > 0 ) {
                $post = get_post( $active_layout_id );
                if ( $post ) {
                    $post_type = $post->post_type;
                    // Verify this is a valid footer post type
                    $is_valid_footer = false;
                    if ( $post_type === 'sayko_footer' ) {
                        $is_valid_footer = true;
                    } elseif ( $post_type === 'saykoai_template' ) {
                        $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                        if ( $driver_type === 'footer' ) {
                            $is_valid_footer = true;
                        }
                    }
                    
                    if ( $is_valid_footer ) {
                    $can_view = ( 'publish' === $post->post_status ) || current_user_can( 'edit_post', $active_layout_id );
                    if ( $can_view ) {
                            $content = $post->post_content;
                            if ( ! empty( $content ) ) {
                                echo do_blocks( $content );
                            }
                        }
                    }
                }
            }
            echo '</div></footer>';
        } else {
            get_template_part( 'template-parts/footer/default' );
        }
    }
}

/**
 * Sanitize checkbox
 * 
 * @param bool $checked Whether the checkbox is checked.
 * @return bool
 */
function saykoai_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true === $checked ) ? true : false );
}

/**
 * Sanitize select
 * 
 * @param string $input Select value.
 * @param object $setting Setting object.
 * @return string
 */
function saykoai_sanitize_select( $input, $setting ) {
    $input = sanitize_key( $input );
    $choices = $setting->manager->get_control( $setting->id )->choices;
    
    return ( array_key_exists( $input, $choices ) ? $input : $setting->default );
}

/**
 * Sanitize multi select
 * 
 * @param array $values Multi select values.
 * @return array
 */
function saykoai_sanitize_multi_select( $values ) {
    $multi_values = ! is_array( $values ) ? explode( ',', $values ) : $values;
    
    return ! empty( $multi_values ) ? array_map( 'sanitize_text_field', $multi_values ) : array();
}

/**
 * Get sidebar position from customizer
 */
function saykoai_get_sidebar_position() {
    $sidebar_position_raw = get_theme_mod('sidebar_position', json_encode(['selected' => 'right']));
    $sidebar_position_data = is_string($sidebar_position_raw) ? json_decode($sidebar_position_raw, true) : $sidebar_position_raw;
    return isset($sidebar_position_data['selected']) ? $sidebar_position_data['selected'] : 'right';
}

/**
 * Render dynamic sidebar layout if selected
 */
function saykoai_sidebar() {
    // Determine context and whether sidebar should be shown
    $is_single = is_single();
    $is_page   = is_page();
    
    if ( $is_single ) {
        if ( ! saykoai_single_post_has_sidebar() ) {
            return;
        }
        $layout = saykoai_get_single_post_layout();
        $scope_class = 'single-post-sidebar';
    } elseif ( $is_page ) {
        if ( ! saykoai_pages_has_sidebar() ) {
            return;
        }
        $layout = saykoai_get_pages_layout();
        $scope_class = 'page-sidebar';
    } else {
        return;
    }

    $active_layout_id = (int) get_theme_mod('saykoai_active_sidebar_layout', 0);
    
    // Get additional sidebar settings
    $sidebar_sticky_enabled = get_theme_mod('sidebar_sticky_enabled', false);
    $sidebar_visibility = get_theme_mod('sidebar_visibility', '');
    $sidebar_mobile_position_raw = get_theme_mod('sidebar_mobile_position', json_encode(['selected' => 'top']));
    $sidebar_mobile_position_data = is_string($sidebar_mobile_position_raw) ? json_decode($sidebar_mobile_position_raw, true) : $sidebar_mobile_position_raw;
    $sidebar_mobile_position = isset($sidebar_mobile_position_data['selected']) ? $sidebar_mobile_position_data['selected'] : 'top';
    
    // Build CSS classes
    $classes = array('widget-area', $scope_class);
    if ($sidebar_sticky_enabled) {
        $classes[] = 'sticky';
    }
    
    // Add layout-specific classes
    $classes[] = 'sidebar-' . str_replace('-sidebar', '', $layout);
    
    // Add visibility classes based on settings
    if ($sidebar_visibility) {
        $data = is_array($sidebar_visibility) ? $sidebar_visibility : json_decode($sidebar_visibility, true);
        if ($data && is_array($data) && isset($data['_is_responsive'])) {
            if (($data['desktop'] ?? 'visible') !== 'visible') {
                $classes[] = 'hidden-desktop';
            }
            if (($data['tablet'] ?? 'visible') !== 'visible') {
                $classes[] = 'hidden-tablet';
            }
            if (($data['mobile'] ?? 'visible') !== 'visible') {
                $classes[] = 'hidden-mobile';
            }
        }
    }
    
    $class_string = implode( ' ', $classes );

    echo '<aside id="sidebar" class="' . esc_attr( $class_string ) . '" data-position="' . esc_attr( $layout ) . '" data-mobile-position="' . esc_attr( $sidebar_mobile_position ) . '">';

    if ( $active_layout_id > 0 ) {
        $post = get_post( $active_layout_id );
        if ( $post ) {
            $post_type         = $post->post_type;
            $is_valid_sidebar  = false;
            if ( 'sayko_sidebar' === $post_type ) {
                $is_valid_sidebar = true;
            } elseif ( 'saykoai_template' === $post_type ) {
                $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                if ( 'sidebar' === $driver_type ) {
                    $is_valid_sidebar = true;
                }
            }

            if ( $is_valid_sidebar ) {
                $can_view = ( 'publish' === $post->post_status ) || current_user_can( 'edit_post', $active_layout_id );
                if ( $can_view && ! empty( $post->post_content ) ) {
                    echo do_blocks( $post->post_content );
                }
            }
        }
    }

    echo '</aside>';
}

/**
 * Default single post layout slug.
 *
 * @return string
 */
function saykoai_get_single_post_layout_default() {
    return 'narrow';
}

/**
 * Default single post layout value for Customizer storage.
 *
 * @return string JSON-encoded layout value.
 */
function saykoai_get_single_post_layout_default_json() {
    return wp_json_encode(
        array(
            'selected' => saykoai_get_single_post_layout_default(),
        )
    );
}

/**
 * Get single post layout settings
 */
function saykoai_get_single_post_layout() {
    $default_layout = saykoai_get_single_post_layout_default();
    $layout_raw     = get_theme_mod( 'single_post_layout', saykoai_get_single_post_layout_default_json() );
    $layout_data    = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    $layout         = isset( $layout_data['selected'] ) ? sanitize_key( (string) $layout_data['selected'] ) : $default_layout;
    $allowed        = array( 'narrow', 'wide', 'left-sidebar', 'right-sidebar' );

    if ( ! in_array( $layout, $allowed, true ) ) {
        return $default_layout;
    }

    return $layout;
}

/**
 * Check if post title should be shown
 */
function saykoai_single_post_show_title() {
    return get_theme_mod('single_post_show_title', true);
}

/**
 * Check if post excerpt/description should be shown on single posts.
 */
function saykoai_single_post_show_excerpt() {
    return (bool) get_theme_mod( 'single_post_show_excerpt', true );
}

/**
 * Render single post excerpt below the title when enabled.
 * Only outputs a manually entered excerpt — never an auto-generated summary.
 */
function saykoai_render_single_post_excerpt() {
    if ( ! saykoai_single_post_show_excerpt() ) {
        return;
    }

    if ( ! has_excerpt() ) {
        return;
    }

    $excerpt = get_the_excerpt();
    if ( ! $excerpt ) {
        return;
    }

    echo '<p class="sa-single-excerpt entry-summary">' . wp_kses_post( $excerpt ) . '</p>';
}

/**
 * Whether comments are enabled for posts (Customizer: Single Post > General).
 *
 * @return bool
 */
function saykoai_single_post_comments_enabled_by_default() {
    return (bool) get_theme_mod( 'single_post_comments_enabled', true );
}

/**
 * Whether the comments area should be output for the current (or given) post.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function saykoai_single_post_should_display_comments( $post_id = 0 ) {
    if ( ! saykoai_single_post_comments_enabled_by_default() ) {
        return false;
    }

    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
        return false;
    }

    return comments_open( $post_id ) || (bool) get_comments_number( $post_id );
}

/**
 * Close comments on the front end for posts when the theme setting is off.
 *
 * @param bool $open    Whether comments are open.
 * @param int  $post_id Post ID.
 * @return bool
 */
function saykoai_filter_comments_open_for_posts( $open, $post_id ) {
    if ( is_admin() ) {
        return $open;
    }

    $post = get_post( $post_id );
    if ( ! $post || 'post' !== $post->post_type ) {
        return $open;
    }

    if ( ! saykoai_single_post_comments_enabled_by_default() ) {
        return false;
    }

    return $open;
}
add_filter( 'comments_open', 'saykoai_filter_comments_open_for_posts', 10, 2 );

/**
 * Close pingbacks/trackbacks for posts when comments are disabled in the theme.
 *
 * @param bool $open    Whether pings are open.
 * @param int  $post_id Post ID.
 * @return bool
 */
function saykoai_filter_pings_open_for_posts( $open, $post_id ) {
    if ( is_admin() ) {
        return $open;
    }

    $post = get_post( $post_id );
    if ( ! $post || 'post' !== $post->post_type ) {
        return $open;
    }

    if ( ! saykoai_single_post_comments_enabled_by_default() ) {
        return false;
    }

    return $open;
}
add_filter( 'pings_open', 'saykoai_filter_pings_open_for_posts', 10, 2 );

/**
 * Return no comments for posts when the theme has comments disabled.
 *
 * @param array    $comments Comments for the post.
 * @param int|WP_Post $post_id Post ID or object.
 * @return array
 */
function saykoai_filter_comments_array_for_posts( $comments, $post_id ) {
    if ( is_admin() || saykoai_single_post_comments_enabled_by_default() ) {
        return $comments;
    }

    $post = get_post( $post_id );
    if ( $post && 'post' === $post->post_type ) {
        return array();
    }

    return $comments;
}
add_filter( 'comments_array', 'saykoai_filter_comments_array_for_posts', 10, 2 );

/**
 * Default comment status for the post type when a new post is created.
 *
 * @param string $status    Default status from WordPress.
 * @param string $post_type Post type.
 * @return string 'open' or 'closed'.
 */
function saykoai_filter_default_comment_status_for_posts( $status, $post_type ) {
    if ( 'post' !== $post_type ) {
        return $status;
    }

    return saykoai_single_post_comments_enabled_by_default() ? 'open' : 'closed';
}
add_filter( 'default_comment_status', 'saykoai_filter_default_comment_status_for_posts', 10, 2 );

/**
 * Whether comment avatars should be shown (Customizer: General > Comments).
 *
 * @return bool
 */
function saykoai_comments_show_avatars() {
    return (bool) get_theme_mod( 'comments_show_avatars', true );
}

/**
 * Whether comment dates should be shown (Customizer: General > Comments).
 *
 * @return bool
 */
function saykoai_comments_show_dates() {
    return (bool) get_theme_mod( 'comments_show_dates', true );
}

/**
 * CSS class string for the comments area wrapper.
 *
 * @return string
 */
function saykoai_get_comments_form_layout() {
    $layout_raw = get_theme_mod( 'comments_form_layout', wp_json_encode( array( 'selected' => 'above' ) ) );
    if ( $layout_raw ) {
        $layout_data = is_array( $layout_raw ) ? $layout_raw : json_decode( (string) $layout_raw, true );
        if ( is_array( $layout_data ) && ! empty( $layout_data['selected'] ) ) {
            $layout = sanitize_key( (string) $layout_data['selected'] );
            if ( in_array( $layout, array( 'above', 'below' ), true ) ) {
                return $layout;
            }
        }
    }

    return 'above';
}

/**
 * CSS class string for the comments area wrapper.
 *
 * @return string
 */
function saykoai_get_comments_area_class_string() {
    $classes = array();

    if ( ! saykoai_comments_show_avatars() ) {
        $classes[] = 'comments-hide-avatars';
    }

    if ( ! saykoai_comments_show_dates() ) {
        $classes[] = 'comments-hide-dates';
    }

    return implode( ' ', $classes );
}

/**
 * Avatar size for wp_list_comments when avatars are enabled.
 *
 * @return int
 */
function saykoai_get_comments_avatar_size() {
    return saykoai_comments_show_avatars() ? 48 : 0;
}

/**
 * HTML5 comment list item callback (no "says:" suffix).
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    wp_list_comments() arguments.
 * @param int        $depth   Comment depth.
 */
function saykoai_html5_comment_callback( $comment, $args, $depth ) {
    $GLOBALS['comment'] = $comment;
    $tag                = ( 'div' === $args['style'] ) ? 'div' : 'li';

    $commenter          = wp_get_current_commenter();
    $show_pending_links = ! empty( $commenter['comment_author'] );

    if ( $commenter['comment_author_email'] ) {
        $moderation_note = __( 'Your comment is awaiting moderation.', 'saykoai' );
    } else {
        $moderation_note = __( 'Your comment is awaiting moderation. This is a preview; your comment will be visible after it has been approved.', 'saykoai' );
    }

    ?>
    <<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( '', $comment ); ?>>
        <article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
            <footer class="comment-meta">
                <div class="comment-author vcard">
                    <?php
                    if ( 0 !== (int) $args['avatar_size'] ) {
                        echo get_avatar( $comment, (int) $args['avatar_size'] );
                    }

                    if ( '0' === $comment->comment_approved && ! $show_pending_links ) {
                        printf( '<b class="fn">%s</b>', esc_html( get_comment_author( $comment ) ) );
                    } else {
                        printf( '<b class="fn">%s</b>', get_comment_author_link( $comment ) );
                    }
                    ?>
                </div>

                <div class="comment-metadata">
                    <?php
                    printf(
                        '<a href="%s"><time datetime="%s">%s</time></a>',
                        esc_url( get_comment_link( $comment, $args ) ),
                        esc_attr( get_comment_time( 'c' ) ),
                        sprintf(
                            /* translators: 1: Comment date, 2: Comment time. */
                            esc_html__( '%1$s at %2$s', 'saykoai' ),
                            esc_html( get_comment_date( '', $comment ) ),
                            esc_html( get_comment_time() )
                        )
                    );

                    edit_comment_link( esc_html__( 'Edit', 'saykoai' ), ' <span class="edit-link">', '</span>' );
                    ?>
                </div>

                <?php if ( '0' === $comment->comment_approved ) : ?>
                    <em class="comment-awaiting-moderation"><?php echo esc_html( $moderation_note ); ?></em>
                <?php endif; ?>
            </footer>

            <div class="comment-content">
                <?php comment_text( $comment ); ?>
            </div>

            <?php
            if ( '1' === $comment->comment_approved || $show_pending_links ) {
                comment_reply_link(
                    array_merge(
                        $args,
                        array(
                            'add_below' => 'div-comment',
                            'depth'     => $depth,
                            'max_depth' => $args['max_depth'],
                            'before'    => '<div class="reply">',
                            'after'     => '</div>',
                        )
                    )
                );
            }
            ?>
        </article>
    </<?php echo esc_attr( $tag ); ?>>
    <?php
}

/**
 * Whether Template Settings disables the sidebar for this post or page.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function saykoai_is_sidebar_disabled_for_post_id( $post_id ) {
    $post_id = (int) $post_id;
    if ( $post_id <= 0 ) {
        return false;
    }
    $post = get_post( $post_id );
    if ( ! $post || ! in_array( $post->post_type, array( 'post', 'page' ), true ) ) {
        return false;
    }
    $v = get_post_meta( $post_id, 'saykoai_disable_sidebar', true );

    return ( $v === '1' || $v === true || $v === 1 );
}

/**
 * When sidebar is disabled per entry, treat sidebar layouts as full-width for markup/CSS.
 *
 * @param string $layout Layout slug from Customizer.
 * @param int    $post_id Post ID.
 * @return string
 */
function saykoai_normalize_layout_when_sidebar_disabled( $layout, $post_id ) {
    if ( ! saykoai_is_sidebar_disabled_for_post_id( $post_id ) ) {
        return $layout;
    }
    if ( in_array( $layout, array( 'left-sidebar', 'right-sidebar' ), true ) ) {
        return 'wide';
    }

    return $layout;
}

/**
 * Get single post layout classes
 */
function saykoai_get_single_post_classes() {
    $layout = saykoai_get_single_post_layout();
    $post_id = get_queried_object_id();
    if ( is_single() && $post_id ) {
        $layout = saykoai_normalize_layout_when_sidebar_disabled( $layout, $post_id );
    }
    $classes = array('single-post-layout');
    
    switch ($layout) {
        case 'narrow':
            $classes[] = 'layout-narrow';
            break;
        case 'wide':
            $classes[] = 'layout-wide';
            break;
        case 'right-sidebar':
            $classes[] = 'layout-right-sidebar';
            $classes[] = 'has-sidebar';
            break;
        case 'left-sidebar':
            $classes[] = 'layout-left-sidebar';
            $classes[] = 'has-sidebar';
            break;
    }
    
    return $classes;
}

/**
 * Check if current layout has sidebar
 */
function saykoai_single_post_has_sidebar() {
    if ( is_single() ) {
        $post_id = get_queried_object_id();
        if ( $post_id && saykoai_is_sidebar_disabled_for_post_id( $post_id ) ) {
            return false;
        }
    }
    $layout = saykoai_get_single_post_layout();
    return in_array($layout, array('right-sidebar', 'left-sidebar'));
}

/**
 * Estimate post reading time in minutes.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function saykoai_get_post_reading_time( $post_id = 0 ) {
    $post_id = $post_id ? (int) $post_id : get_the_ID();
    $content = get_post_field( 'post_content', $post_id );
    $words   = str_word_count( wp_strip_all_tags( (string) $content ) );
    $wpm     = 200;

    return max( 1, (int) ceil( $words / $wpm ) );
}

/**
 * Render breadcrumb for single post (default layout), honoring General > Breadcrumbs settings.
 *
 * Trail: [Home if option] > [Shop on WC product] > [Blog if option] > [primary taxonomy if option]. The current post title is not shown.
 */
function saykoai_render_single_post_breadcrumb() {
    if ( ! is_singular() ) {
        return;
    }

    $sep_key = 'slash';
    $icon_raw = get_theme_mod( 'breadcrumb_separator_icon', '' );
    if ( $icon_raw ) {
        $icon_data = is_array( $icon_raw ) ? $icon_raw : json_decode( (string) $icon_raw, true );
        if ( is_array( $icon_data ) && ! empty( $icon_data['selected'] ) ) {
            $sep_key = sanitize_key( (string) $icon_data['selected'] );
        }
    }
    $allowed_seps = array( 'slash', 'chevron', 'arrow' );
    if ( ! in_array( $sep_key, $allowed_seps, true ) ) {
        $sep_key = 'slash';
    }

    $show_blog = (bool) get_theme_mod( 'breadcrumb_blog_page', true );
    $show_tax  = (bool) get_theme_mod( 'breadcrumb_single_taxonomy', true );
    $show_home = (bool) get_theme_mod( 'breadcrumb_home_page', true );

    $home_label = esc_html__( 'Home', 'saykoai' );
    $home_url   = home_url( '/' );
    $blog_id    = (int) get_option( 'page_for_posts' );

    $segments = array();

    if ( $show_home ) {
        $segments[] = '<a href="' . esc_url( $home_url ) . '">' . $home_label . '</a>';
    }

    if ( function_exists( 'is_product' ) && is_product() && class_exists( 'WooCommerce' ) ) {
        $shop_id = (int) wc_get_page_id( 'shop' );
        if ( $shop_id > 0 ) {
            $segments[] = '<a href="' . esc_url( get_permalink( $shop_id ) ) . '">' . esc_html( get_the_title( $shop_id ) ) . '</a>';
        }
    }

    if ( $show_blog ) {
        if ( $blog_id > 0 ) {
            $segments[] = '<a href="' . esc_url( get_permalink( $blog_id ) ) . '">' . esc_html( get_the_title( $blog_id ) ) . '</a>';
        } else {
            $segments[] = '<span>' . esc_html__( 'Blog', 'saykoai' ) . '</span>';
        }
    }

    if ( $show_tax ) {
        $tax_segment = '';
        if ( function_exists( 'is_product' ) && is_product() && taxonomy_exists( 'product_cat' ) ) {
            $terms = get_the_terms( get_the_ID(), 'product_cat' );
            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                $term         = $terms[0];
                $tax_segment .= '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
            }
        } else {
            $categories = get_the_category();
            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                $category_links = array();
                foreach ( $categories as $category ) {
                    $category_links[] = '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a>';
                }
                $tax_segment = implode( ', ', $category_links );
            } else {
                $tax_segment .= '<span>' . esc_html__( 'Uncategorized', 'saykoai' ) . '</span>';
            }
        }
        if ( $tax_segment !== '' ) {
            $segments[] = $tax_segment;
        }
    }

    $sep_between = ' <span class="breadcrumb-separator separator" aria-hidden="true"></span> ';

    echo '<nav class="breadcrumb sa-single-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'saykoai' ) . '" data-breadcrumb-sep="' . esc_attr( $sep_key ) . '">';
    echo implode( $sep_between, array_filter( $segments ) );
    echo '</nav>';
}

/**
 * Render default single post sharing links.
 */
function saykoai_render_single_post_share_links() {
    $permalink      = get_permalink();
    $encoded_url    = rawurlencode( $permalink );
    $encoded_title  = rawurlencode( get_the_title() );

    $share_links = array(
        'x'        => array(
            'url'   => 'https://x.com/intent/tweet?url=' . $encoded_url . '&text=' . $encoded_title,
            'label' => 'X',
            'icon'  => 'x',
        ),
        'linkedin' => array(
            'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded_url,
            'label' => 'LinkedIn',
            'icon'  => 'linkedin',
        ),
        'facebook' => array(
            'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url,
            'label' => 'Facebook',
            'icon'  => 'facebook',
        ),
    );

    echo '<div class="sa-post-share-box" aria-label="' . esc_attr__( 'Share this post', 'saykoai' ) . '">';
    foreach ( $share_links as $key => $share_link ) {
        echo '<a class="sa-share-link sa-share-' . esc_attr( $key ) . '" href="' . esc_url( $share_link['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $share_link['label'] ) . '">';
        saykoai_get_social_icon( $share_link['icon'] );
        echo '</a>';
    }

    echo '<a href="#" class="sa-copy-post-link" data-post-link="' . esc_url( $permalink ) . '" aria-label="' . esc_attr__( 'Copy post link', 'saykoai' ) . '"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 122.88"><path d="M60.54,34.07A7.65,7.65,0,0,1,49.72,23.25l13-12.95a35.38,35.38,0,0,1,49.91,0l.07.08a35.37,35.37,0,0,1-.07,49.83l-13,12.95A7.65,7.65,0,0,1,88.81,62.34l13-13a20.08,20.08,0,0,0,0-28.23l-.11-.11a20.08,20.08,0,0,0-28.2.07l-12.95,13Zm14,3.16A7.65,7.65,0,0,1,85.31,48.05L48.05,85.31A7.65,7.65,0,0,1,37.23,74.5L74.5,37.23ZM62.1,89.05A7.65,7.65,0,0,1,72.91,99.87l-12.7,12.71a35.37,35.37,0,0,1-49.76.14l-.28-.27a35.38,35.38,0,0,1,.13-49.78L23,50A7.65,7.65,0,1,1,33.83,60.78L21.12,73.49a20.09,20.09,0,0,0,0,28.25l0,0a20.07,20.07,0,0,0,28.27,0L62.1,89.05Z"></path></svg></a>';
    echo '</div>';
}

/**
 * Render dynamic single post layout if selected, else default content template
 */
function saykoai_single_post_layout() {
    // Only render custom layout on single post pages
    if ( ! is_single() ) {
        get_template_part( 'template-parts/content', get_post_type() );
        return;
    }

    $active_layout_id = (int) get_theme_mod('saykoai_active_single_post_layout', 0);
    $layout_classes = saykoai_get_single_post_classes();
    $show_title = saykoai_single_post_show_title();

    if ( $active_layout_id > 0 ) {
        $post_obj = get_post( $active_layout_id );
        if ( $post_obj ) {
            $post_type = $post_obj->post_type;
            // Verify this is a valid single post template
            $is_valid_single_post = false;
            if ( $post_type === 'sayko_single_post' ) {
                $is_valid_single_post = true;
            } elseif ( $post_type === 'saykoai_template' ) {
                $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                if ( $driver_type === 'single_post' ) {
                    $is_valid_single_post = true;
                }
            }
            
            if ( $is_valid_single_post ) {
            $can_view = ( 'publish' === $post_obj->post_status ) || current_user_can( 'edit_post', $active_layout_id );
            if ( $can_view ) {
                    echo '<div class="' . esc_attr( implode( ' ', $layout_classes ) ) . '">';
                    // Render the template content (which may include post content blocks)
                    // The post data is already set up by the_post() in single.php
                    echo '<div class="is-layout-constrained">';
                    $content = $post_obj->post_content;
                    if ( ! empty( $content ) ) {
                        echo do_blocks( $content );
                    } else {
                        // If template is empty, show title and post content as fallback
                        echo '<article id="post-' . get_the_ID() . '" class="' . esc_attr(implode(' ', get_post_class())) . '">';
                if ( $show_title ) {
                    echo '<header class="entry-header">';
                    the_title( '<h1 class="entry-title">', '</h1>' );
                    echo '</header>';
                }
                saykoai_render_single_post_excerpt();
                echo '<div class="entry-content is-layout-constrained">';
                        the_content();
                        wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'saykoai' ),
                                'after'  => '</div>',
                            )
                        );
                echo '</div>';
                        echo '</article>';
                    }
                    echo '</div>'; // Close is-layout-constrained
                
                echo '</div>'; // Close layout container
                return;
                }
            }
        }
    }

    // Fallback to structured default single post layout (layout classes on article for sidebar pairing).
    $article_classes = array_merge(
        get_post_class( 'sa-single-default-article' ),
        $layout_classes
    );
    echo '<article id="post-' . esc_attr( (string) get_the_ID() ) . '" class="' . esc_attr( implode( ' ', $article_classes ) ) . '">';
    echo '<div class="is-layout-constrained">';
    echo '<header class="entry-header">';
    saykoai_render_single_post_breadcrumb();

    if ( $show_title ) {
        echo '<div class="entry-header">';
        the_title( '<h1 class="entry-title">', '</h1>' );
        echo '</div>';
    }

    saykoai_render_single_post_excerpt();

    $author_id = (int) get_the_author_meta( 'ID' );
    $minutes   = saykoai_get_post_reading_time( get_the_ID() );

    echo '<hr class="sa-single-divider sa-single-divider-top" />';
    echo '<div class="sa-single-meta-row">';
    echo '<div class="sa-single-meta-left">';
    echo get_avatar( $author_id, 56, '', get_the_author() );
    echo '<div class="sa-single-author-info">';
    echo '<span class="sa-single-author-name">' . esc_html( get_the_author() ) . '</span>';
    echo '<span class="sa-single-reading-time">' . esc_html(
        sprintf(
            // translators: %d is the estimated reading time in minutes.
            _n( '%d min read', '%d mins read', $minutes, 'saykoai' ),
            $minutes
        )
    ) . '</span>';
    echo '</div>';
    echo '</div>';
    echo '<div class="sa-single-meta-right">';
    saykoai_render_single_post_share_links();
    echo '</div>';
    echo '</div>';
    echo '<hr class="sa-single-divider sa-single-divider-bottom" />';

    if ( has_post_thumbnail() ) {
        $featured_image_html = get_the_post_thumbnail( get_the_ID(), 'full' );
        $featured_image_html = preg_replace( '/\s(width|height)="\d*"/i', '', (string) $featured_image_html );
        echo '<div class="sa-single-featured-image">';
        echo wp_kses_post( $featured_image_html );
        echo '</div>';
    }
    echo '</header>';
    echo '</div>';

    echo '<div class="entry-content is-layout-constrained">';
    the_content(
        sprintf(
            wp_kses(
                /* translators: %s: Name of current post. Only visible to screen readers */
                __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'saykoai' ),
                array(
                    'span' => array(
                        'class' => array(),
                    ),
                )
            ),
            wp_kses_post( get_the_title() )
        )
    );
    
    wp_link_pages(
        array(
            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'saykoai' ),
            'after'  => '</div>',
        )
    );
    echo '</div>';

    echo '<div class="is-layout-constrained">';
    echo '<div class="entry-footer sa-single-tags">';
    the_tags( '', '', '' );
    echo '</div>';
    echo '</div>';

    if ( saykoai_single_post_should_display_comments() ) {
        comments_template();
    }

    echo '<script>(function(){"use strict";document.addEventListener("click",function(e){var btn=e.target.closest(".sa-copy-post-link");if(!btn){return;}e.preventDefault();var link=btn.getAttribute("data-post-link")||"";if(!link){return;}if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(link);}else{var input=document.createElement("input");input.value=link;document.body.appendChild(input);input.select();document.execCommand("copy");document.body.removeChild(input);}btn.classList.add("copied");setTimeout(function(){btn.classList.remove("copied");},1200);});})();</script>';

    echo '</article>';
}

/**
 * Add single post and categories data attributes to body class
 */
add_filter('body_class', function($classes) {
    if (is_single()) {
        $layout = saykoai_get_single_post_layout();
        
        $classes[] = 'single-post-layout-' . $layout;
    }
    
    if (is_category() || is_tag() || is_archive()) {
        $layout = saykoai_get_categories_layout();
        $show_title = saykoai_categories_show_title();
        
        $classes[] = 'categories-layout-' . $layout;
        
        if (!$show_title) {
            $classes[] = 'categories-hide-title';
        }
        if ( ! is_author() && function_exists( 'saykoai_get_categories_card_design' ) ) {
            $classes[] = 'categories-card-design-' . saykoai_get_categories_card_design();
        }
    }

    if ( is_home() ) {
        $layout = saykoai_get_blog_layout();
        $classes[] = 'blog-layout-' . $layout;
        if ( function_exists( 'saykoai_get_archive_card_design' ) ) {
            $classes[] = 'blog-card-design-' . saykoai_get_archive_card_design( 'blog' );
        }
        if ( ! saykoai_blog_show_title() ) {
            $classes[] = 'blog-hide-title';
        }
        if ( ! get_theme_mod( 'blog_show_image', true ) ) {
            $classes[] = 'blog-hide-image';
        }
        if ( ! get_theme_mod( 'blog_show_post_title', true ) ) {
            $classes[] = 'blog-hide-post-title';
        }
        if ( ! get_theme_mod( 'blog_show_excerpt', true ) ) {
            $classes[] = 'blog-hide-excerpt';
        }
        if ( ! get_theme_mod( 'blog_show_date', true ) ) {
            $classes[] = 'blog-hide-date';
        }
        if ( ! get_theme_mod( 'blog_show_read_more', true ) ) {
            $classes[] = 'blog-hide-read-more';
        }
        if ( ! get_theme_mod( 'blog_show_reading_time', true ) ) {
            $classes[] = 'blog-hide-reading-time';
        }
    }
    if ( is_search() && function_exists( 'saykoai_get_archive_card_design' ) ) {
        $classes[] = 'search-card-design-' . saykoai_get_archive_card_design( 'search' );
    }
    
    // Add pages layout classes
    if (is_page()) {
        $layout = saykoai_get_pages_layout();
        $classes[] = 'pages-layout-' . $layout;
        
        // No need for hide classes - using PHP conditional rendering
    }
    
    // Author archive classes
    if (is_author()) {
        $layout = saykoai_get_author_layout();
        $classes[] = 'author-layout-' . $layout;
    }
    // Search archive classes
    if (is_search()) {
        $layout = saykoai_get_search_layout();
        $classes[] = 'search-layout-' . $layout;
    }
    
    return $classes;
});

/**
 * Add data attributes to body for single post and categories settings
 */
add_action('wp_head', function() {
    // Author archive data attributes
    if (is_author()) {
        $layout = saykoai_get_author_layout();
        $show_title = saykoai_author_show_title() ? '1' : '0';
        $show_image = get_theme_mod('author_show_image', true) ? '1' : '0';
        $show_post_title = get_theme_mod('author_show_post_title', true) ? '1' : '0';
        $show_excerpt = get_theme_mod('author_show_excerpt', true) ? '1' : '0';
        $show_date = get_theme_mod('author_show_date', true) ? '1' : '0';
        $show_read_more = get_theme_mod('author_show_read_more', true) ? '1' : '0';
        $show_reading_time = get_theme_mod('author_show_reading_time', true) ? '1' : '0';
        echo '<script>
            (function() { "use strict";
            document.addEventListener("DOMContentLoaded", function() {
                if (document.body) {
                    document.body.setAttribute("data-author-layout", "' . esc_js($layout) . '");
                    document.body.setAttribute("data-author-show-title", "' . $show_title . '");
                    document.body.setAttribute("data-author-show-image", "' . $show_image . '");
                    document.body.setAttribute("data-author-show-post-title", "' . $show_post_title . '");
                    document.body.setAttribute("data-author-show-excerpt", "' . $show_excerpt . '");
                    document.body.setAttribute("data-author-show-date", "' . $show_date . '");
                    document.body.setAttribute("data-author-show-read-more", "' . $show_read_more . '");
                    document.body.setAttribute("data-author-show-reading-time", "' . $show_reading_time . '");
                }
            });
            })();
        </script>';
    }
    // Search archive data attributes
    if (is_search()) {
        $layout = saykoai_get_search_layout();
        $show_title = saykoai_search_show_title() ? '1' : '0';
        $show_image = get_theme_mod('search_show_image', true) ? '1' : '0';
        $show_post_title = get_theme_mod('search_show_post_title', true) ? '1' : '0';
        $show_excerpt = get_theme_mod('search_show_excerpt', true) ? '1' : '0';
        $show_date = get_theme_mod('search_show_date', true) ? '1' : '0';
        $show_read_more = get_theme_mod('search_show_read_more', true) ? '1' : '0';
        $show_reading_time = get_theme_mod('search_show_reading_time', true) ? '1' : '0';
        echo '<script>
            (function() { "use strict";
            document.addEventListener("DOMContentLoaded", function() {
                if (document.body) {
                    document.body.setAttribute("data-search-layout", "' . esc_js($layout) . '");
                    document.body.setAttribute("data-search-show-title", "' . $show_title . '");
                    document.body.setAttribute("data-search-show-image", "' . $show_image . '");
                    document.body.setAttribute("data-search-show-post-title", "' . $show_post_title . '");
                    document.body.setAttribute("data-search-show-excerpt", "' . $show_excerpt . '");
                    document.body.setAttribute("data-search-show-date", "' . $show_date . '");
                    document.body.setAttribute("data-search-show-read-more", "' . $show_read_more . '");
                    document.body.setAttribute("data-search-show-reading-time", "' . $show_reading_time . '");
                }
            });
            })();
        </script>';
    }
    
    // Single post data attributes
    if ( is_single() ) {
        $show_excerpt = saykoai_single_post_show_excerpt() ? '1' : '0';
        echo '<script>
            (function() { "use strict";
            document.addEventListener("DOMContentLoaded", function() {
                if (document.body) {
                    document.body.setAttribute("data-single-post-show-excerpt", "' . $show_excerpt . '");
                }
            });
            })();
        </script>';
    }

    // Pages data attributes not needed - using PHP conditional rendering
});

/**
 * Get pages layout settings
 */
function saykoai_get_pages_layout() {
    $layout_raw = get_theme_mod( 'pages_layout', json_encode( array( 'selected' => 'wide' ) ) );
    $layout_data = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    return isset( $layout_data['selected'] ) ? $layout_data['selected'] : 'wide';
}

/**
 * Check if pages should show title
 */
function saykoai_pages_show_title() {
    return get_theme_mod('pages_show_title', true);
}

/**
 * Check if pages should show image
 */
function saykoai_pages_show_image() {
    return get_theme_mod('pages_show_image', true);
}

/**
 * Get pages layout classes
 */
function saykoai_get_pages_classes() {
    $layout = saykoai_get_pages_layout();
    if ( is_page() ) {
        $layout = saykoai_normalize_layout_when_sidebar_disabled( $layout, get_queried_object_id() );
    }
    $classes = array( 'page-layout' );

    switch ( $layout ) {
        case 'narrow':
            $classes[] = 'layout-narrow';
            break;
        case 'wide':
            $classes[] = 'layout-wide';
            break;
        case 'right-sidebar':
            $classes[] = 'layout-right-sidebar';
            $classes[] = 'has-sidebar';
            break;
        case 'left-sidebar':
            $classes[] = 'layout-left-sidebar';
            $classes[] = 'has-sidebar';
            break;
        default:
            $classes[] = 'layout-' . sanitize_html_class( (string) $layout );
            break;
    }

    return $classes;
}

/**
 * Check if pages layout has sidebar
 */
function saykoai_pages_has_sidebar() {
    if ( is_page() ) {
        $post_id = get_queried_object_id();
        if ( $post_id && saykoai_is_sidebar_disabled_for_post_id( $post_id ) ) {
            return false;
        }
    }
    $layout = saykoai_get_pages_layout();
    return in_array($layout, ['left-sidebar', 'right-sidebar']);
}

/**
 * Get categories layout settings
 */
function saykoai_get_categories_layout() {
    $layout_default = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
    $layout_raw = get_theme_mod( 'categories_layout', $layout_default );
    $layout_data = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    return isset( $layout_data['selected'] ) ? $layout_data['selected'] : 'grid';
}

// Search helpers
function saykoai_get_search_layout() {
    $layout_default = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
    $layout_raw = get_theme_mod( 'search_layout', $layout_default );
    $layout_data = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    return isset( $layout_data['selected'] ) ? $layout_data['selected'] : 'grid';
}

function saykoai_get_search_classes() {
    $layout = saykoai_get_search_layout();
    $classes = array('search-posts-wrapper');
    $classes[] = 'layout-' . $layout;
    $classes[] = 'card-design-' . saykoai_get_archive_card_design( 'search' );
    return $classes;
}

// Modify posts per page for search archives
add_action('pre_get_posts', function($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $ppp_default = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 6;
        $ppp = max( 1, absint( get_theme_mod( 'search_posts_per_page', $ppp_default ) ) );
        $query->set('posts_per_page', $ppp);
    }
}, 20);

/**
 * Author helpers (mirror categories)
 */
function saykoai_get_author_layout() {
    $layout_default = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
    $layout_raw = get_theme_mod( 'author_layout', $layout_default );
    $layout_data = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    return isset( $layout_data['selected'] ) ? $layout_data['selected'] : 'grid';
}

function saykoai_get_author_classes() {
    $layout = saykoai_get_author_layout();
    $classes = array('author-posts-wrapper');
    $classes[] = 'layout-' . $layout;
    $classes[] = 'card-design-' . saykoai_get_archive_card_design( 'author' );
    return $classes;
}

// Modify posts per page for author archives
add_action('pre_get_posts', function($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_author()) {
        $ppp_default = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 6;
        $ppp = max( 1, absint( get_theme_mod( 'author_posts_per_page', $ppp_default ) ) );
        $query->set('posts_per_page', $ppp);
    }
}, 20);

/**
 * Check if category title should be shown
 */
function saykoai_categories_show_title() {
    $default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
    return (bool) get_theme_mod( 'categories_show_title', $default );
}

/**
 * Check if author archive title should be shown.
 *
 * @return bool
 */
function saykoai_author_show_title() {
    $default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
    return (bool) get_theme_mod( 'author_show_title', $default );
}

/**
 * Check if search archive title should be shown.
 *
 * @return bool
 */
function saykoai_search_show_title() {
    $default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
    return (bool) get_theme_mod( 'search_show_title', $default );
}

/**
 * Get categories layout classes
 */
function saykoai_get_categories_classes() {
    $layout = saykoai_get_categories_layout();
    $classes = array('category-posts-wrapper');
    $classes[] = 'layout-' . $layout;
    $classes[] = 'card-design-' . saykoai_get_categories_card_design();
    return $classes;
}

/**
 * Blog posts index layout (Settings → Reading: Posts page, or front page with latest posts).
 *
 * @return string
 */
function saykoai_get_blog_layout() {
    $layout_default = function_exists( 'saykoai_get_archive_layout_default_json' ) ? saykoai_get_archive_layout_default_json() : wp_json_encode( array( 'selected' => 'grid' ) );
    $layout_raw = get_theme_mod( 'blog_layout', $layout_default );
    $layout_data = is_string( $layout_raw ) ? json_decode( $layout_raw, true ) : $layout_raw;
    return isset( $layout_data['selected'] ) ? $layout_data['selected'] : 'grid';
}

/**
 * @return bool
 */
function saykoai_blog_show_title() {
    $default = function_exists( 'saykoai_get_archive_show_title_default' ) ? saykoai_get_archive_show_title_default() : false;
    return (bool) get_theme_mod( 'blog_show_title', $default );
}

/**
 * Excerpt from the page assigned as Posts page (Settings → Reading).
 *
 * @return string Plain-text excerpt or empty string.
 */
function saykoai_get_posts_page_excerpt() {
    $page_id = (int) get_option( 'page_for_posts' );
    if ( $page_id <= 0 || ! is_home() ) {
        return '';
    }

    $post = get_post( $page_id );
    if ( ! $post || 'page' !== $post->post_type || ! has_excerpt( $post ) ) {
        return '';
    }

    return trim( (string) get_the_excerpt( $post ) );
}

/**
 * Blog index archive title and optional Posts page excerpt.
 */
function saykoai_render_blog_archive_header() {
    if ( is_front_page() ) {
        echo '<h1 class="page-title category-title">' . esc_html( get_bloginfo( 'name' ) ) . '</h1>';
    } else {
        echo '<h1 class="page-title category-title">' . esc_html( single_post_title( '', false ) ) . '</h1>';
    }

    $excerpt = saykoai_get_posts_page_excerpt();
    if ( '' !== $excerpt ) {
        echo '<p class="archive-description posts-page-excerpt">' . esc_html( $excerpt ) . '</p>';
    }
}

/**
 * Wrapper classes for the blog listing (matches archive card markup expectations).
 *
 * @return string[]
 */
function saykoai_get_blog_classes() {
    $layout = saykoai_get_blog_layout();
    return array(
        'category-posts-wrapper',
        'blog-posts-wrapper',
        'layout-' . $layout,
        'card-design-' . saykoai_get_archive_card_design( 'blog' ),
    );
}

/**
 * Post card visual design for archive and search result cards.
 *
 * @return string 'standard'|'editorial'
 */
function saykoai_get_archive_context_prefix() {
    if ( is_author() ) {
        return 'author';
    }
    if ( is_search() ) {
        return 'search';
    }
    if ( is_home() ) {
        return 'blog';
    }
    return 'categories';
}

function saykoai_get_archive_card_design( $prefix = '' ) {
    $prefix  = $prefix ?: saykoai_get_archive_context_prefix();
    $default = function_exists( 'saykoai_get_archive_card_design_default' ) ? saykoai_get_archive_card_design_default() : 'standard';
    $design  = get_theme_mod( "{$prefix}_card_design", $default );
    return in_array( $design, array( 'standard', 'editorial' ), true ) ? $design : $default;
}

function saykoai_get_categories_card_design() {
    return saykoai_get_archive_card_design( 'categories' );
}

/**
 * Heading tag for archive post card titles.
 *
 * @param string $prefix Archive context prefix.
 * @return string
 */
function saykoai_get_archive_post_title_tag( $prefix = '' ) {
    $prefix = $prefix ?: saykoai_get_archive_context_prefix();
    $tag    = get_theme_mod( "{$prefix}_post_title_tag", 'h5' );

    return in_array( $tag, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ? $tag : 'h5';
}

/**
 * Selected Template Builder post ID for Gutenberg category/archive layout.
 *
 * @return int
 */
function saykoai_get_categories_gutenberg_layout_post_id() {
    $id = absint( get_theme_mod( 'saykoai_active_category_layout', '' ) );
    if ( ! $id ) {
        $id = absint( get_theme_mod( 'saykoai_active_category_layout_template', '' ) );
    }
    return $id;
}

function saykoai_get_archive_gutenberg_layout_post_id( $prefix = '' ) {
    $prefix = $prefix ?: saykoai_get_archive_context_prefix();
    if ( 'categories' === $prefix ) {
        return saykoai_get_categories_gutenberg_layout_post_id();
    }
    return absint( get_theme_mod( "saykoai_active_{$prefix}_layout", '' ) );
}

/**
 * Whether the current categories-style archive uses the Gutenberg Template Builder layout.
 *
 * @return bool
 */
function saykoai_categories_archive_is_gutenberg_layout() {
    if ( is_home() ) {
        return false;
    }
    return ! is_author() && ! is_search() && saykoai_get_categories_layout() === 'gutenberg';
}

function saykoai_archive_is_gutenberg_layout() {
    if ( is_author() ) {
        return 'gutenberg' === saykoai_get_author_layout();
    }
    if ( is_search() ) {
        return 'gutenberg' === saykoai_get_search_layout();
    }
    if ( is_home() ) {
        return 'gutenberg' === saykoai_get_blog_layout();
    }
    return saykoai_categories_archive_is_gutenberg_layout();
}

/**
 * Render block template for category-style archives when layout is Gutenberg.
 *
 * The main query stays the archive query so Query Loop blocks resolve correctly.
 *
 * @param bool $show_title Whether to output archive title/description (Customizer).
 * @return bool True when template output ran (caller should skip the default archive loop).
 */
function saykoai_render_categories_gutenberg_archive( $show_title ) {
    if ( ! saykoai_archive_is_gutenberg_layout() ) {
        return false;
    }

    $template_id = saykoai_get_archive_gutenberg_layout_post_id();
    if ( ! $template_id ) {
        return false;
    }

    $post = get_post( $template_id );
    if ( ! $post ) {
        return false;
    }

    $is_valid_layout = false;
    if ( 'sayko_template' === $post->post_type ) {
        $is_valid_layout = true;
    } elseif ( 'saykoai_template' === $post->post_type ) {
        $driver_type = get_post_meta( $template_id, 'saykoai_template_driver_type', true );
        $is_valid_layout = ( 'layout' === $driver_type );
    }

    if ( ! $is_valid_layout ) {
        return false;
    }

    $can_view = ( 'publish' === $post->post_status ) || current_user_can( 'edit_post', $template_id );
    if ( ! $can_view ) {
        return false;
    }

    $content = $post->post_content;
    if ( '' === trim( (string) $content ) ) {
        return false;
    }

    if ( $show_title ) {
        if ( is_author() ) {
            echo '<h1 class="page-title author-title">' . esc_html( get_the_author() ) . '</h1>';
            $desc = get_the_author_meta( 'description' );
            if ( $desc ) {
                echo '<p class="archive-description author-description">' . esc_html( $desc ) . '</p>';
            }
        } elseif ( is_search() ) {
            echo '<h1 class="page-title search-title">' . esc_html( get_search_query() ) . '</h1>';
        } elseif ( is_home() ) {
            saykoai_render_blog_archive_header();
        } elseif ( is_category() ) {
            echo '<h1 class="page-title category-title">' . esc_html( single_cat_title( '', false ) ) . '</h1>';
        } else {
            the_archive_title( '<h1 class="page-title category-title">', '</h1>' );
        }
        if ( ! is_home() ) {
            the_archive_description( '<p class="archive-description">', '</p>' );
        }
    }

    echo '<div class="saykoai-archive-gutenberg-entry entry-content">';
    if ( function_exists( 'do_blocks' ) ) {
        echo do_blocks( $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted Gutenberg layout content.
    } else {
        echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted Gutenberg layout content.
    }
    echo '</div>';

    return true;
}

/**
 * HTML for all categories on an archive post card.
 *
 * @param int    $post_id    Post ID.
 * @param string $item_class CSS class for each category item.
 * @return string
 */
function saykoai_get_archive_card_categories_html( $post_id, $item_class = 'post-category' ) {
	$categories = get_the_category( $post_id );
	$item_class = sanitize_html_class( $item_class );

	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return '<span class="' . esc_attr( $item_class ) . '">' . esc_html__( 'Uncategorized', 'saykoai' ) . '</span>';
	}

	$items = array();
	foreach ( $categories as $category ) {
		$link = get_category_link( $category->term_id );
		$name = $category->name;
		if ( $link && ! is_wp_error( $link ) ) {
			$items[] = '<span class="' . esc_attr( $item_class ) . '"><a href="' . esc_url( $link ) . '">' . esc_html( $name ) . '</a></span>';
		} else {
			$items[] = '<span class="' . esc_attr( $item_class ) . '">' . esc_html( $name ) . '</span>';
		}
	}

	return implode( '', $items );
}

/**
 * Render a single archive post card (standard or editorial by Customizer setting).
 *
 * @param string $layout Archive layout slug.
 */
function saykoai_render_archive_post_card( $layout = 'normal' ) {
    if ( 'editorial' === saykoai_get_archive_card_design() ) {
        saykoai_render_archive_post_card_editorial( $layout );
        return;
    }
    saykoai_render_archive_post_card_standard( $layout );
}

/**
 * Standard post card markup (existing design).
 *
 * @param string $layout Archive layout slug.
 */
function saykoai_render_archive_post_card_standard( $layout = 'normal' ) {
    $prefix            = saykoai_get_archive_context_prefix();
    $post_id           = get_the_ID();
    $post_title        = get_the_title( $post_id );
    $post_excerpt      = get_the_excerpt( $post_id );
    $post_permalink    = get_permalink();
    $post_thumbnail    = get_the_post_thumbnail( $post_id, 'medium' );
    $post_date         = get_the_date();
    $reading_time      = saykoai_get_post_reading_time( $post_id );
    $show_image        = (bool) get_theme_mod( "{$prefix}_show_image", true );
    $show_post_title   = (bool) get_theme_mod( "{$prefix}_show_post_title", true );
    $show_excerpt      = (bool) get_theme_mod( "{$prefix}_show_excerpt", true );
    $show_date         = (bool) get_theme_mod( "{$prefix}_show_date", true );
    $show_reading_time = (bool) get_theme_mod( "{$prefix}_show_reading_time", true );
    $post_title_tag    = saykoai_get_archive_post_title_tag( $prefix );
    $categories_html   = saykoai_get_archive_card_categories_html( $post_id, 'post-category' );

    $is_normal_layout = ( 'normal' === $layout );
    $card_class       = $is_normal_layout ? 'post-card post-card-modern post-card-normal' : 'post-card post-card-modern';

    echo '<article class="' . esc_attr( $card_class ) . '" id="post-' . esc_attr( $post_id ) . '">';

    if ( $show_image && $post_thumbnail ) {
        echo '<div class="post-thumbnail">';
        echo '<a href="' . esc_url( $post_permalink ) . '">' . $post_thumbnail . '</a>';
        echo '</div>';
    }

    echo '<div class="post-content">';
    echo '<div class="post-meta-row">';
    echo '<div class="post-categories">' . $categories_html . '</div>';
    if ( ! $is_normal_layout && $show_date ) {
        echo '<span class="post-date post-meta">' . esc_html( $post_date ) . '</span>';
    }
    echo '</div>';
    if ( $show_post_title ) {
        echo '<' . tag_escape( $post_title_tag ) . ' class="post-title"><a href="' . esc_url( $post_permalink ) . '">' . esc_html( $post_title ) . '</a></' . tag_escape( $post_title_tag ) . '>';
    }
    if ( $show_excerpt && $post_excerpt ) {
        echo '<p class="post-excerpt">' . wp_kses_post( $post_excerpt ) . '</p>';
    }
    if ( $show_reading_time ) {
        echo '<span class="post-reading-time"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10.012 10.012 0 0 0 12 2Zm0 18a8 8 0 1 1 8-8 8.009 8.009 0 0 1-8 8Zm.5-13h-2v6l5.25 3.15 1-1.64-4.25-2.51Z"/></svg>' . esc_html( sprintf( _n( '%d min read', '%d mins read', $reading_time, 'saykoai' ), $reading_time ) ) . '</span>';
    }
    echo '</div>';
    echo '</article>';
}

/**
 * Editorial “hero” card: image with category badge, metadata line, title, excerpt, text read more link.
 *
 * @param string $layout Archive layout slug.
 */
function saykoai_render_archive_post_card_editorial( $layout = 'normal' ) {
    $prefix            = saykoai_get_archive_context_prefix();
    $post_id           = get_the_ID();
    $post_title        = get_the_title( $post_id );
    $post_excerpt      = get_the_excerpt( $post_id );
    $post_permalink    = get_permalink();
    $post_thumbnail    = get_the_post_thumbnail( $post_id, 'large' );
    $post_date         = get_the_date();
    $reading_time      = saykoai_get_post_reading_time( $post_id );
    $show_image        = (bool) get_theme_mod( "{$prefix}_show_image", true );
    $show_post_title   = (bool) get_theme_mod( "{$prefix}_show_post_title", true );
    $show_excerpt      = (bool) get_theme_mod( "{$prefix}_show_excerpt", true );
    $show_date         = (bool) get_theme_mod( "{$prefix}_show_date", true );
    $show_reading_time = (bool) get_theme_mod( "{$prefix}_show_reading_time", true );
    $show_read_more    = (bool) get_theme_mod( "{$prefix}_show_read_more", true );
    $read_more_text    = get_theme_mod( "{$prefix}_read_more_text", __( 'Read More', 'saykoai' ) );
    $post_title_tag    = saykoai_get_archive_post_title_tag( $prefix );
    $categories_html   = saykoai_get_archive_card_categories_html( $post_id, 'post-category-badge' );
    $categories_inline = saykoai_get_archive_card_categories_html( $post_id, 'post-category-inline' );

    $card_class = 'post-card-2 post-card-modern post-card-editorial';
    if ( 'normal' === $layout ) {
        $card_class .= ' post-card-editorial--in-normal-layout';
    }

    echo '<article class="' . esc_attr( $card_class ) . '" id="post-' . esc_attr( $post_id ) . '">';

    $has_featured_block = ( $show_image && $post_thumbnail );

    if ( $has_featured_block ) {
        echo '<div class="post-thumbnail post-thumbnail--editorial">';
        echo '<a class="post-thumbnail-link" href="' . esc_url( $post_permalink ) . '">' . $post_thumbnail . '</a>';
        echo '<div class="post-category-badges">' . $categories_html . '</div>';
        echo '</div>';
    }

    echo '<div class="post-content post-content--editorial">';

    $meta_bits = array();
    if ( ! $has_featured_block ) {
        $meta_bits[] = '<span class="post-categories post-categories--inline">' . $categories_inline . '</span>';
    }
    if ( $show_date ) {
        $meta_bits[] = '<span class="post-date post-meta">' . esc_html( $post_date ) . '</span>';
    }
    if ( $show_reading_time ) {
        $meta_bits[] = '<span class="post-reading-time-inline">' . esc_html( sprintf( _n( '%d min read', '%d mins read', $reading_time, 'saykoai' ), $reading_time ) ) . '</span>';
    }
    if ( ! empty( $meta_bits ) ) {
        echo '<p class="post-meta-line">';
        echo implode( '<span class="post-meta-sep" aria-hidden="true"> · </span>', $meta_bits );
        echo '</p>';
    }

    if ( $show_post_title ) {
        echo '<' . tag_escape( $post_title_tag ) . ' class="post-title post-title--editorial"><a href="' . esc_url( $post_permalink ) . '">' . esc_html( $post_title ) . '</a></' . tag_escape( $post_title_tag ) . '>';
    }
    if ( $show_excerpt && $post_excerpt ) {
        echo '<p class="post-excerpt post-excerpt--editorial">' . wp_kses_post( $post_excerpt ) . '</p>';
    }
    if ( $show_read_more && $read_more_text ) {
        echo '<a class="read-more read-more--editorial" href="' . esc_url( $post_permalink ) . '">';
        echo esc_html( $read_more_text ) . ' <span class="read-more-arrow" aria-hidden="true">→</span>';
        echo '</a>';
    }
    echo '</div>';
    echo '</article>';
}

/**
 * Modify posts per page for category/archive pages based on customizer setting
 */
add_action('pre_get_posts', function($query) {
    if (!is_admin() && $query->is_main_query()) {
        if ( $query->is_home() ) {
            $ppp_default = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 6;
            $posts_per_page = max( 1, absint( get_theme_mod( 'blog_posts_per_page', $ppp_default ) ) );
            $query->set( 'posts_per_page', $posts_per_page );
        } elseif ( ( $query->is_category() || $query->is_tag() || $query->is_archive() ) && ! $query->is_author() && ! $query->is_search() ) {
            $ppp_default = function_exists( 'saykoai_get_archive_posts_per_page_default' ) ? saykoai_get_archive_posts_per_page_default() : 6;
            $posts_per_page = max( 1, absint( get_theme_mod( 'categories_posts_per_page', $ppp_default ) ) );
            $query->set('posts_per_page', $posts_per_page);
        }
    }
});

/**
 * Force SaykoAI single post builder to take priority over other single post templates
 */
add_filter('template_include', function($template) {
    if ( is_singular('post') ) {
        $active_layout_id = (int) get_theme_mod('saykoai_active_single_post_layout', 0);
        if ( $active_layout_id > 0 ) {
            $post_obj = get_post( $active_layout_id );
            if ( $post_obj ) {
                $post_type = $post_obj->post_type;
                $is_valid = false;
                if ( $post_type === 'sayko_single_post' ) {
                    $is_valid = true;
                } elseif ( $post_type === 'saykoai_template' ) {
                    $driver_type = get_post_meta( $active_layout_id, 'saykoai_template_driver_type', true );
                    if ( $driver_type === 'single_post' ) {
                        $is_valid = true;
                    }
                }
                
                if ( $is_valid ) {
            $our_single = get_theme_file_path( '/single.php' );
            if ( file_exists( $our_single ) ) {
                return $our_single;
                    }
                }
            }
        }
    }
    return $template;
}, 9999);

// Remove custom template meta box from post edit screen (if any)
add_action('admin_menu', function() {
    remove_meta_box('pageparentdiv', 'post', 'side');
});

add_filter('theme_post_templates', function($templates, $theme, $post, $post_type) {
    if ($post_type === 'post') {
        return array(); // Returning empty array means no template will be displayed
    }
    return $templates;
}, 10, 4);