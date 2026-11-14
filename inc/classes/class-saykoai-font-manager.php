<?php
/**
 * SaykoAI Font Manager
 *
 * Handles dynamic font loading for both system fonts and locally hosted Google Fonts
 * Ensures GDPR compliance by not making external requests
 *
 * @package SaykoAI
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Font Manager Class
 */
class SaykoAI_Font_Manager {
    
    /**
     * Instance of this class
     *
     * @var SaykoAI_Font_Manager
     */
    private static $instance = null;
    
    
    /**
     * System fonts array
     *
     * @var array
     */
    private $system_fonts = [
        'System Default' => 'System Default',
        'Arial' => 'Arial, sans-serif',
        'Helvetica' => 'Helvetica, Arial, sans-serif',
        'Times New Roman' => '"Times New Roman", Times, serif',
        'Georgia' => 'Georgia, "Times New Roman", Times, serif',
        'Verdana' => 'Verdana, Geneva, sans-serif',
        'Courier New' => '"Courier New", Courier, monospace',
        'Impact' => 'Impact, Charcoal, sans-serif',
        'Comic Sans MS' => '"Comic Sans MS", cursive',
        'Trebuchet MS' => '"Trebuchet MS", Helvetica, sans-serif',
        'Lucida Sans Unicode' => '"Lucida Sans Unicode", "Lucida Grande", sans-serif',
        'Lucida Grande' => '"Lucida Grande", "Lucida Sans Unicode", sans-serif',
        'Tahoma' => 'Tahoma, Geneva, sans-serif',
        'Geneva' => 'Geneva, Tahoma, sans-serif',
        'Palatino' => '"Palatino Linotype", Palatino, serif',
        'Garamond' => 'Garamond, "Times New Roman", serif',
        'Bookman' => '"Bookman Old Style", serif',
        'Avant Garde' => '"Avant Garde", Avantgarde, "Century Gothic", sans-serif',
        'Optima' => 'Optima, Segoe, "Segoe UI", Candara, Calibri, Arial, sans-serif',
        'Futura' => 'Futura, "Trebuchet MS", Arial, sans-serif',
        'Roboto' => 'Roboto',
        'Inter' => 'Inter',
        'Bebas Neue' => 'Bebas Neue',
        'Bitcount Single' => 'Bitcount Single',
        'Bungee' => 'Bungee',
        'Orbitron' => 'Orbitron',
        'Lato' => 'Lato',
        'Montserrat' => 'Montserrat',
        'Oswald' => 'Oswald',
        'Silkscreen' => 'Silkscreen',
        'Space Mono' => 'Space Mono',
    ];
    
    
    /**
     * Get instance
     *
     * @return SaykoAI_Font_Manager
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        // Hook into WordPress
        add_action('wp_enqueue_scripts', [$this, 'enqueue_font_styles']);
        add_action('customize_preview_init', [$this, 'enqueue_font_styles']);
    }
    
    /**
     * Get all available fonts (system + Google Fonts)
     *
     * @return array
     */
    public function get_all_fonts() {
        // Present single-font labels for system fonts (not full stacks)
        $fonts = [];
        foreach ($this->system_fonts as $name => $stack) {
            $fonts[$name] = $name;
        }
        
        // Add custom uploaded fonts when a compatible provider is active.
        if ( class_exists( 'SaykoAI_Custom_Fonts' ) ) {
            $custom_fonts = SaykoAI_Custom_Fonts::get_font_families();
            if ( ! empty( $custom_fonts ) ) {
                $fonts = array_merge( $fonts, $custom_fonts );
            }
        }
        
        return $fonts;
    }
    
    /**
     * Get available Google Fonts (empty - Typography Extensions removed)
     *
     * @return array
     */
    public function get_available_google_fonts() {
        return [];
    }
    
    /**
     * Check if a font is a system font
     *
     * @param string $font_family
     * @return bool
     */
    public function is_system_font($font_family) {
        return array_key_exists($font_family, $this->system_fonts);
    }
    
    /**
     * Check if a font is a Google Font
     *
     * @param string $font_family
     * @return bool
     */
    public function is_google_font($font_family) {
        $google_fonts = $this->get_available_google_fonts();
        return array_key_exists($font_family, $google_fonts);
    }
    
    /**
     * Get font CSS family declaration
     *
     * @param string $font_family
     * @return string
     */
    public function get_font_css_family($font_family) {
        // Handle system fonts
        if ($this->is_system_font($font_family)) {
            if ($font_family === 'System Default') {
                return '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif';
            }
            return $this->system_fonts[$font_family];
        }
        
        // Handle Google Fonts
        if ($this->is_google_font($font_family)) {
            return '"' . $font_family . '", sans-serif';
        }

        // Handle custom uploaded fonts
        if (class_exists('SaykoAI_Custom_Fonts') && SaykoAI_Custom_Fonts::is_custom_font($font_family)) {
            return '"' . $font_family . '", sans-serif';
        }
        
        // Fallback
        return $font_family;
    }
    
    /**
     * Resolve font directory path - tries multiple slug formats (kebab-case, camelCase).
     *
     * @param string $font_family Font family name.
     * @return string|false Path to font directory, or false if not found.
     */
    private function get_font_directory($font_family) {
        if (!$font_family || $font_family === 'System Default') {
            return false;
        }
        $base = get_parent_theme_file_path( '/assets/fonts' ) . '/';
        $slugs = [
            $font_family,                                     // "Space Mono" etc.
            sanitize_title( $font_family ),                   // space-mono, bebas-neue
            lcfirst( str_replace( ' ', '', ucwords( $font_family ) ) ), // spaceMono, bebasNeue
            str_replace( ' ', '', $font_family ),             // SpaceMono, BebasNeue
        ];
        foreach ($slugs as $slug) {
            if (empty($slug)) continue;
            $path = $base . $slug . '/';
            if (is_dir($path)) {
                return $path;
            }
        }
        return false;
    }

    /**
     * Check if a font has locally hosted files.
     *
     * @param string $font_family Font family name.
     * @return bool
     */
    public function has_local_font_files($font_family) {
        return $this->get_font_directory($font_family) !== false;
    }

    /**
     * Extract primary font name from a CSS font-family value.
     * e.g. "'Bebas Neue', sans-serif" -> "Bebas Neue", "Arial, sans-serif" -> "Arial"
     *
     * @param string $css_value CSS font-family value.
     * @return string|null Primary font name or null if generic.
     */
    private function parse_primary_font_from_css( $css_value ) {
        if ( empty( $css_value ) || ! is_string( $css_value ) ) {
            return null;
        }
        $css_value = trim( $css_value );
        $generics = [ 'inherit', 'initial', 'unset', 'sans-serif', 'serif', 'monospace', 'cursive', 'fantasy', 'system-ui' ];
        $pos = strpos( $css_value, ',' );
        $primary = $pos !== false ? trim( substr( $css_value, 0, $pos ) ) : $css_value;
        $primary = trim( $primary, " \t\n\r\0\x0B'\"" );
        if ( empty( $primary ) || in_array( strtolower( $primary ), $generics, true ) ) {
            return null;
        }
        return $primary;
    }

    /**
     * Block attributes that may contain font-family (SaykoAI blocks).
     * Includes parent attrs and inherited context keys (e.g. inner blocks).
     *
     * @var array
     */
    private static $block_font_attrs = [
        'buttonFontFamily',
        'promptFontFamily',
        'modelSelectorFontFamily',
        'userMessageFontFamily',
        'aiMessageFontFamily',
        'buttonTextFontFamily',
        'fontFamily',
        'editButtonFontFamily',
        'deleteButtonFontFamily',
        'saykoai/promptBox/promptFontFamily',
        'saykoai/promptBox/buttonTextFontFamily',
        'saykoai/promptBox/modelSelectorFontFamily',
    ];

    /**
     * Recursively collect font-family values from parsed blocks.
     *
     * @param array $blocks Parsed blocks.
     * @return array Font family CSS values.
     */
    private function get_fonts_from_blocks( $blocks ) {
        $fonts = [];
        foreach ( $blocks as $block ) {
            if ( ! is_array( $block ) ) {
                continue;
            }
            $attrs = isset( $block['attrs'] ) ? $block['attrs'] : [];
            foreach ( self::$block_font_attrs as $key ) {
                if ( ! empty( $attrs[ $key ] ) && is_string( $attrs[ $key ] ) ) {
                    $fonts[] = $attrs[ $key ];
                }
            }
            // Also scan any attr ending in FontFamily (camelCase) for unknown block attrs
            foreach ( $attrs as $k => $v ) {
                if ( is_string( $k ) && preg_match( '/FontFamily$/i', $k ) && ! empty( $v ) && is_string( $v ) ) {
                    $fonts[] = $v;
                }
            }
            if ( ! empty( $block['innerBlocks'] ) ) {
                $fonts = array_merge( $fonts, $this->get_fonts_from_blocks( $block['innerBlocks'] ) );
            }
            if ( ( $block['blockName'] ?? '' ) === 'core/block' && ! empty( $attrs['ref'] ) ) {
                $reusable = get_post( (int) $attrs['ref'] );
                if ( $reusable && $reusable->post_type === 'wp_block' && ! empty( $reusable->post_content ) ) {
                    $reusable_blocks = parse_blocks( $reusable->post_content );
                    $fonts = array_merge( $fonts, $this->get_fonts_from_blocks( $reusable_blocks ) );
                }
            }
        }
        return $fonts;
    }

    /**
     * Get fonts used in blocks on the current request (post content, template, etc.).
     *
     * @return array Font family names that need @font-face.
     */
    private function get_used_fonts_from_blocks() {
        $used = [];
        $contents = [];

        if ( is_singular() ) {
            $post = get_queried_object();
            if ( $post && is_a( $post, 'WP_Post' ) && ! empty( $post->post_content ) ) {
                $contents[] = $post->post_content;
            } elseif ( ( $post_id = get_queried_object_id() ) > 0 ) {
                $post = get_post( $post_id );
                if ( $post && ! empty( $post->post_content ) ) {
                    $contents[] = $post->post_content;
                }
            }
            if ( function_exists( 'post_type_exists' ) && post_type_exists( 'saykoai_chat' ) && get_post_type() === 'saykoai_chat' ) {
                $layout_id = get_theme_mod( 'saykoai_active_single_chat_layout', 0 );
                if ( $layout_id > 0 ) {
                    $layout_post = get_post( (int) $layout_id );
                    if ( $layout_post && in_array( $layout_post->post_status, [ 'publish', 'draft' ], true ) && ! empty( $layout_post->post_content ) ) {
                        $contents[] = $layout_post->post_content;
                    }
                }
            }
        } elseif ( is_home() && ! is_front_page() ) {
            global $wp_query;
            if ( ! empty( $wp_query->posts ) ) {
                foreach ( array_slice( $wp_query->posts, 0, 5 ) as $p ) {
                    if ( ! empty( $p->post_content ) ) {
                        $contents[] = $p->post_content;
                    }
                }
            }
        }

        if ( is_front_page() && get_option( 'show_on_front' ) === 'page' ) {
            $fp_id = (int) get_option( 'page_on_front' );
            if ( $fp_id > 0 ) {
                $fp = get_post( $fp_id );
                if ( $fp && ! empty( $fp->post_content ) ) {
                    $contents[] = $fp->post_content;
                }
            }
        }

        if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && function_exists( 'get_block_template' ) ) {
            $slug = is_front_page() ? 'front-page' : 'index';
            $template = get_block_template( get_stylesheet() . '//' . $slug, 'wp_template' );
            if ( $template && ! empty( $template->content ) ) {
                $contents[] = $template->content;
            }
        }

        $contents = apply_filters( 'saykoai_blocks_font_scan_content', $contents );

        $content = implode( "\n", $contents );
        if ( empty( $content ) || ! function_exists( 'parse_blocks' ) || ! has_blocks( $content ) ) {
            return $used;
        }

        $font_values = [];

        if ( function_exists( 'parse_blocks' ) ) {
            $blocks      = parse_blocks( $content );
            $font_values = $this->get_fonts_from_blocks( $blocks );
        }

        // Fallback: extract font values from raw block JSON (handles JSON-escaped quotes in custom font values)
        if ( strpos( $content, 'saykoai/' ) !== false ) {
            $pattern = '#"(?:promptFontFamily|modelSelectorFontFamily|userMessageFontFamily|aiMessageFontFamily|buttonTextFontFamily|buttonFontFamily|fontFamily|editButtonFontFamily|deleteButtonFontFamily)"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"#';
            if ( preg_match_all( $pattern, $content, $m ) ) {
                foreach ( $m[1] as $raw ) {
                    $font_values[] = str_replace( [ '\\\\', '\\"' ], [ '\\', '"' ], $raw );
                }
            }
        }

        foreach ( array_unique( $font_values ) as $css_value ) {
            $font_name = $this->parse_primary_font_from_css( $css_value );
            if ( ! $font_name ) {
                continue;
            }
            if ( $this->is_google_font( $font_name ) || $this->has_local_font_files( $font_name ) ||
                ( class_exists( 'SaykoAI_Custom_Fonts' ) && SaykoAI_Custom_Fonts::is_custom_font( $font_name ) ) ) {
                $used[] = $font_name;
            }
        }

        // Custom fonts: also check for font family name in JSON (escaped as \"Font Name\" in block attrs)
        if ( class_exists( 'SaykoAI_Custom_Fonts' ) && strpos( $content, 'saykoai/' ) !== false ) {
            $custom_families = SaykoAI_Custom_Fonts::get_font_families();
            foreach ( array_keys( $custom_families ) as $family ) {
                if ( in_array( $family, $used, true ) ) {
                    continue;
                }
                $json_escaped = '\\"' . $family . '\\"';
                if ( strpos( $content, $json_escaped ) !== false ) {
                    $used[] = $family;
                }
            }
        }

        return $used;
    }

    /**
     * Get fonts used in the current theme settings and blocks (fonts that need @font-face loading).
     *
     * @return array
     */
    public function get_used_fonts() {
        $used_fonts = [];
        $typography_settings = [
            'base_font_typography',
            'p_typography',
            'h1_typography',
            'h2_typography',
            'h3_typography',
            'h4_typography',
            'h5_typography',
            'h6_typography',
            'button_typography',
            'quote_typography',
            'pullquote_typography',
            'figcaption_typography'
        ];
        foreach ( $typography_settings as $setting ) {
            $default = function_exists( 'saykoai_get_default_typography_json' )
                ? saykoai_get_default_typography_json( $setting )
                : '';
            $typography_data = function_exists( 'saykoai_theme_mod' )
                ? saykoai_theme_mod( $setting, $default )
                : get_theme_mod( $setting, $default );
            if ( $typography_data ) {
                $data = is_array( $typography_data ) ? $typography_data : json_decode( $typography_data, true );
                if ( isset( $data['font_family'] ) && $data['font_family'] !== 'System Default' ) {
                    $font = $data['font_family'];
                    if ( $this->is_google_font( $font ) || $this->has_local_font_files( $font ) ||
                        ( class_exists( 'SaykoAI_Custom_Fonts' ) && SaykoAI_Custom_Fonts::is_custom_font( $font ) ) ) {
                        $used_fonts[] = $font;
                    }
                }
            }
        }

        $block_fonts = $this->get_used_fonts_from_blocks();
        $used_fonts = array_merge( $used_fonts, $block_fonts );
        $used_fonts = array_unique( array_values( $used_fonts ) );

        $used_fonts = apply_filters( 'saykoai_used_fonts', $used_fonts );

        return $used_fonts;
    }
    
    /**
     * Infer font weight and style from filename (e.g. Lato-Bold.woff2, BebasNeue-Regular.woff2).
     *
     * @param string $filename Base filename without path.
     * @return array{0: string, 1: string} [weight, style]
     */
    private function infer_weight_style_from_filename($filename) {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $style = 'normal';
        $weight = '400';
        $lower = strtolower($base);
        if (strpos($lower, 'italic') !== false) {
            $style = 'italic';
        }
        if (preg_match('/\b(thin|hairline)\b/i', $base)) {
            $weight = '100';
        } elseif (preg_match('/\bextralight|ultralight\b/i', $base)) {
            $weight = '200';
        } elseif (preg_match('/\blight\b/i', $base)) {
            $weight = '300';
        } elseif (preg_match('/\bregular|normal|book\b/i', $base) || preg_match('/-400(?:i)?$/i', $base)) {
            $weight = '400';
        } elseif (preg_match('/\bmedium\b/i', $base)) {
            $weight = '500';
        } elseif (preg_match('/\bsemibold|demibold|demi\b/i', $base)) {
            $weight = '600';
        } elseif (preg_match('/\bbold\b/i', $base)) {
            $weight = '700';
        } elseif (preg_match('/\bextrabold|ultrabold\b/i', $base)) {
            $weight = '800';
        } elseif (preg_match('/\bblack|heavy\b/i', $base)) {
            $weight = '900';
        } elseif (preg_match('/(\d{3})/', $base, $m)) {
            $weight = $m[1];
        }
        return [$weight, $style];
    }

    /**
     * Scan font directory for files and generate @font-face CSS (fonts not in google-fonts.json).
     *
     * @param string $font_family Font family name.
     * @param string $font_dir    Absolute path to font directory.
     * @param string $font_slug   Slug for URL (folder name).
     * @return string
     */
    private function generate_font_face_from_folder($font_family, $font_dir, $font_slug) {
        $css = '';
        $extensions = ['woff2', 'woff', 'ttf'];
        $files = [];
        foreach ($extensions as $ext) {
            $glob = glob($font_dir . '*.' . $ext);
            if ($glob) {
                foreach ($glob as $path) {
                    $files[] = basename($path);
                }
            }
        }
        $files = array_unique($files);
        $base_uri = get_parent_theme_file_uri( '/assets/fonts/' . $font_slug . '/' );
        foreach ($files as $file) {
            list($weight, $style) = $this->infer_weight_style_from_filename($file);
            $ext = pathinfo($file, PATHINFO_EXTENSION);
            $url = $base_uri . $file;
            $format = ($ext === 'woff2') ? 'woff2' : (($ext === 'woff') ? 'woff' : 'truetype');
            // Put url() first so our font is always loaded (avoids skipping when font is installed locally)
            $src_parts = [
                "url('{$url}') format('{$format}')",
                "local('{$font_family}')"
            ];
            $css .= "@font-face {\n";
            $css .= "  font-family: '{$font_family}';\n";
            $css .= "  font-style: {$style};\n";
            $css .= "  font-weight: {$weight};\n";
            $css .= "  font-display: swap;\n";
            $css .= "  src: " . implode(', ', $src_parts) . ";\n";
            $css .= "}\n\n";
        }
        return $css;
    }

    /**
     * Generate @font-face CSS for locally hosted fonts (ThemeForest compliant: no @import, wp_enqueue_style).
     *
     * @return string
     */
    public function generate_font_face_css() {
        $used_fonts = $this->get_used_fonts();
        $css = '';
        if (empty($used_fonts)) {
            return $css;
        }
        foreach ($used_fonts as $font_family) {
            // Custom uploaded fonts: output @font-face from stored data
            if (class_exists('SaykoAI_Custom_Fonts') && SaykoAI_Custom_Fonts::is_custom_font($font_family)) {
                $entries = SaykoAI_Custom_Fonts::get_entries_for_family($font_family);
                foreach ($entries as $entry) {
                    $src_parts = [];
                    if (!empty($entry['file_url'])) {
                        $src_parts[] = "url('" . esc_url($entry['file_url']) . "') format('woff2')";
                    }
                    if (!empty($entry['woff_url'])) {
                        $src_parts[] = "url('" . esc_url($entry['woff_url']) . "') format('woff')";
                    }
                    if (!empty($entry['ttf_url'])) {
                        $src_parts[] = "url('" . esc_url($entry['ttf_url']) . "') format('truetype')";
                    }
                    if (empty($src_parts)) continue;
                    $weight = isset($entry['weight']) ? $entry['weight'] : '400';
                    $style = isset($entry['style']) ? $entry['style'] : 'normal';
                    $css .= "@font-face {\n";
                    $css .= "  font-family: '{$font_family}';\n";
                    $css .= "  font-style: {$style};\n";
                    $css .= "  font-weight: {$weight};\n";
                    $css .= "  font-display: swap;\n";
                    $css .= "  src: " . implode(', ', $src_parts) . ";\n";
                    $css .= "}\n\n";
                }
                continue;
            }

            $font_dir = $this->get_font_directory($font_family);
            if (!$font_dir) {
                continue;
            }
            $font_slug = basename(rtrim($font_dir, '/'));
            // Use folder-based generation (handles Roboto-Regular.woff2, etc.) for theme fonts
            $css .= $this->generate_font_face_from_folder($font_family, $font_dir, $font_slug);
        }
        return $css;
    }
    
    /**
     * Parse font weight from variant string
     *
     * @param string $variant
     * @return string
     */
    private function parse_font_weight($variant) {
        if ($variant === 'regular') {
            return '400';
        }
        
        if ($variant === 'italic') {
            return '400';
        }
        
        // Extract numeric weight
        if (preg_match('/(\d+)/', $variant, $matches)) {
            return $matches[1];
        }
        
        return '400';
    }
    
    /**
     * Parse font style from variant string
     *
     * @param string $variant
     * @return string
     */
    private function parse_font_style($variant) {
        return strpos($variant, 'italic') !== false ? 'italic' : 'normal';
    }
    
    /**
     * Find font file for a specific variant
     *
     * @param string $font_dir
     * @param string $variant
     * @return string|false
     */
    private function find_font_file($font_dir, $variant) {
        $weight = $this->parse_font_weight($variant);
        $style = $this->parse_font_style($variant);
        
        // Possible file patterns
        $patterns = [
            $variant,
            $weight . ($style === 'italic' ? 'i' : ''),
            $weight . ($style === 'italic' ? '-italic' : ''),
            ($style === 'italic' ? 'italic' : 'regular')
        ];
        
        // Preferred file extensions
        $extensions = ['woff2', 'woff', 'ttf'];
        
        foreach ($patterns as $pattern) {
            foreach ($extensions as $ext) {
                $file_path = $font_dir . $pattern . '.' . $ext;
                if (file_exists($file_path)) {
                    return $file_path;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Get font format from file extension
     *
     * @param string $file_path
     * @return string
     */
    private function get_font_format($file_path) {
        $extension = pathinfo($file_path, PATHINFO_EXTENSION);
        
        switch ($extension) {
            case 'woff2':
                return 'woff2';
            case 'woff':
                return 'woff';
            case 'ttf':
                return 'truetype';
            case 'otf':
                return 'opentype';
            default:
                return 'truetype';
        }
    }
    
    /**
     * Enqueue font styles
     */
    public function enqueue_font_styles() {
        $font_css = $this->generate_font_face_css();
        if (empty($font_css)) {
            return;
        }

        // Attach to theme's main stylesheet (saykoai-customizer) or fallback
        $handle = 'saykoai-customizer';
        if (!wp_style_is($handle, 'enqueued') && !wp_style_is($handle, 'registered')) {
            $handle = 'saykoai-style';
        }
        if (!wp_style_is($handle, 'enqueued') && !wp_style_is($handle, 'registered')) {
            wp_register_style('saykoai-inline-fonts', false, [], null);
            wp_enqueue_style('saykoai-inline-fonts');
            $handle = 'saykoai-inline-fonts';
        }

        wp_add_inline_style($handle, $font_css);
    }
    
    /**
     * Get font categories
     *
     * @return array
     */
    public function get_font_categories() {
        $categories = [
            'system' => __('System Fonts', 'saykoai'),
        ];
        if (class_exists('SaykoAI_Custom_Fonts') && !empty(SaykoAI_Custom_Fonts::get_font_families())) {
            $categories['custom'] = __('Custom Fonts', 'saykoai');
        }
        return $categories;
    }
    
    /**
     * Search fonts
     *
     * @param string $search_term
     * @param string $category
     * @return array
     */
    public function search_fonts($search_term = '', $category = '') {
        $all_fonts = $this->get_all_fonts();
        $results = [];
        
        foreach ($all_fonts as $key => $font) {
            // Skip separators
            if (strpos($key, '---') !== false) {
                continue;
            }
            
            // Category filter
            if ($category === 'system' && !$this->is_system_font($key)) {
                continue;
            }
            
            if ($category === 'custom' && (!class_exists('SaykoAI_Custom_Fonts') || !SaykoAI_Custom_Fonts::is_custom_font($key))) {
                continue;
            }
            
            // Search filter
            if (!empty($search_term) && stripos($key, $search_term) === false) {
                continue;
            }
            
            $results[$key] = $font;
        }
        
        return $results;
    }
}
