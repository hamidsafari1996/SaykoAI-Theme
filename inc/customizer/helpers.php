<?php
/**
 * SaykoAI Theme Customizer Helper Functions
 *
 * Helper functions used by the theme customizer to load and manipulate options.
 *
 * @package SaykoAI
 */

/**
 * Load and return options from a PHP file
 *
 * @param string $path Path to the options file
 * @return array|false Array of options or false if file doesn't exist
 */
function saykoai_get_options($path) {
    if (!file_exists($path)) {
        return false;
    }
    
    // Include the file and return its contents
    return include $path;
}

/**
 * Safely get a value from a nested array using dot notation
 *
 * @param array  $array   The array to search in
 * @param string $path    The path using dot notation (e.g. 'parent.child.key')
 * @param mixed  $default Default value if key doesn't exist
 * @return mixed The value or default if not found
 */
function saykoai_array_get($array, $path, $default = null) {
    // If path is empty, return the whole array
    if (empty($path)) {
        return $array;
    }
    
    // If array is not an array, return default
    if (!is_array($array)) {
        return $default;
    }
    
    // Convert dot notation to array
    $keys = explode('.', $path);
    
    // Loop through keys
    foreach ($keys as $key) {
        if (!is_array($array) || !array_key_exists($key, $array)) {
            return $default;
        }
        $array = $array[$key];
    }
    
    return $array;
}

/**
 * Merge options recursively
 *
 * @param array $array1 First array
 * @param array $array2 Second array
 * @return array Merged array
 */
function saykoai_array_merge_recursive($array1, $array2) {
    if (!is_array($array1) || !is_array($array2)) {
        return $array2;
    }
    
    foreach ($array2 as $key => $value) {
        if (is_array($value) && isset($array1[$key]) && is_array($array1[$key])) {
            $array1[$key] = saykoai_array_merge_recursive($array1[$key], $value);
        } else {
            $array1[$key] = $value;
        }
    }
    
    return $array1;
}

if ( ! function_exists( 'saykoai_sanitize_checkbox' ) ) {
    function saykoai_sanitize_checkbox($checked) {
        return (isset($checked) && true === $checked) ? true : false;
    }
}

if ( ! function_exists( 'saykoai_sanitize_select' ) ) {
    function saykoai_sanitize_select($input, $setting) {
        $choices = $setting->manager->get_control($setting->id)->choices;
        return (array_key_exists($input, $choices) ? $input : $setting->default);
    }
}

/**
 * Sanitize multi select
 *
 * @param array $values Array of values.
 * @return array Sanitized array.
 */
if ( ! function_exists( 'saykoai_sanitize_multi_select' ) ) {
    function saykoai_sanitize_multi_select($values) {
        $multi_values = !is_array($values) ? explode(',', $values) : $values;
        return !empty($multi_values) ? array_map('sanitize_text_field', $multi_values) : array();
    }
}

/**
 * Sanitize number
 *
 * @param int $number The number to sanitize.
 * @param object $setting The setting object.
 * @return int Sanitized number.
 */
if ( ! function_exists( 'saykoai_sanitize_number' ) ) {
    function saykoai_sanitize_number($number, $setting) {
        $number = absint($number);
        $min = isset($setting->manager->get_control($setting->id)->input_attrs['min']) ? 
            $setting->manager->get_control($setting->id)->input_attrs['min'] : $number;
        $max = isset($setting->manager->get_control($setting->id)->input_attrs['max']) ? 
            $setting->manager->get_control($setting->id)->input_attrs['max'] : $number;
        $step = isset($setting->manager->get_control($setting->id)->input_attrs['step']) ? 
            $setting->manager->get_control($setting->id)->input_attrs['step'] : 1;
        return ($min <= $number && $number <= $max && is_int($number / $step)) ? 
            $number : $setting->default;
    }
}

/**
 * Sanitize hex color
 *
 * @param string $color Hex color code.
 * @return string
 */
if ( ! function_exists( 'saykoai_sanitize_hex_color' ) ) {
    function saykoai_sanitize_hex_color($color) {
        if ('' === $color) {
            return '';
        }
        if (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', $color)) {
            return $color;
        }
        return '';
    }
}

/**
 * Sanitize color - accepts hex, rgb, rgba, and gradient values
 *
 * @param string $color Color value (hex, rgb, rgba, or gradient).
 * @return string
 */
if ( ! function_exists( 'saykoai_sanitize_color' ) ) {
    function saykoai_sanitize_color($color) {
        if ('' === $color) {
            return '';
        }
        
        // Clean the color value
        $color = trim($color);
        
        // Check for hex color (3 or 6 digits)
        if (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', $color)) {
            return $color;
        }
        
        // Check for rgb/rgba color
        if (preg_match('/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*(?:,\s*(0|1|0?\.\d+))?\s*\)$/', $color, $matches)) {
            $r = intval($matches[1]);
            $g = intval($matches[2]);
            $b = intval($matches[3]);
            $a = isset($matches[4]) ? floatval($matches[4]) : 1;
            
            // Validate RGB values are in range 0-255
            if ($r >= 0 && $r <= 255 && $g >= 0 && $g <= 255 && $b >= 0 && $b <= 255) {
                // Validate alpha is in range 0-1
                if ($a >= 0 && $a <= 1) {
                    // Return properly formatted color
                    if ($a < 1) {
                        return "rgba($r, $g, $b, $a)";
                    } else {
                        return "rgb($r, $g, $b)";
                    }
                }
            }
        }
        
        // Check for gradient values (linear-gradient, radial-gradient, etc.)
        if (preg_match('/^(linear-gradient|radial-gradient|conic-gradient|repeating-linear-gradient|repeating-radial-gradient)\s*\([^)]+\)$/', $color)) {
            // Basic validation for gradient syntax
            // Remove extra whitespace and normalize
            $gradient = preg_replace('/\s+/', ' ', $color);
            $gradient = trim($gradient);
            
            // Additional safety check - ensure it contains valid gradient syntax
            if (strpos($gradient, 'linear-gradient') === 0 || 
                strpos($gradient, 'radial-gradient') === 0 || 
                strpos($gradient, 'conic-gradient') === 0 ||
                strpos($gradient, 'repeating-linear-gradient') === 0 ||
                strpos($gradient, 'repeating-radial-gradient') === 0) {
                return $gradient;
            }
        }
        
        return '';
    }
}

/**
 * Get default colors for the global palette (8 swatches)
 *
 * @return array
 */
if ( ! function_exists( 'saykoai_get_global_palette_defaults' ) ) {
	function saykoai_get_global_palette_defaults() {
		return array(
			'#3B82F6', // Blue
			'#1E40AF', // Dark Blue
			'#374151', // Charcoal Grey
			'#1F2937', // Dark Blue-Grey
			'#9CA3AF', // Light Grey
			'#D1D5DB', // Lighter Grey
			'#FFFFFF', // White
			'#F9FAFB', // Off White
		);
	}
}

/**
 * Get the active global palette colors from Customizer settings
 * Falls back to defaults if not set yet.
 *
 * @return array Array of 8 hex/rgba/gradient values
 */
if ( ! function_exists( 'saykoai_get_global_palette_colors' ) ) {
	function saykoai_get_global_palette_colors() {
		$defaults = saykoai_get_global_palette_defaults();
		$colors = array();
		for ( $i = 1; $i <= 8; $i++ ) {
			$default = isset( $defaults[$i-1] ) ? $defaults[$i-1] : '#000000';
			$val = get_theme_mod( 'global_palette_' . $i, $default );
			$colors[] = is_string( $val ) ? $val : $default;
		}
		return $colors;
	}
}

/**
 * Absolute path to a compiled asset under inc/build/.
 *
 * @param string $relative_path Path relative to inc/build/.
 * @return string
 */
if ( ! function_exists( 'saykoai_get_build_asset_path' ) ) {
	function saykoai_get_build_asset_path( $relative_path ) {
		return get_parent_theme_file_path( '/inc/build/' . ltrim( $relative_path, '/' ) );
	}
}

/**
 * Public URI to a compiled asset under inc/build/.
 *
 * @param string $relative_path Path relative to inc/build/.
 * @return string
 */
if ( ! function_exists( 'saykoai_get_build_asset_uri' ) ) {
	function saykoai_get_build_asset_uri( $relative_path ) {
		return get_parent_theme_file_uri( '/inc/build/' . ltrim( $relative_path, '/' ) );
	}
}

/**
 * Cache-busting version for a compiled asset, with theme version fallback.
 *
 * @param string $relative_path Path relative to inc/build/.
 * @return int|string
 */
if ( ! function_exists( 'saykoai_get_build_asset_version' ) ) {
	function saykoai_get_build_asset_version( $relative_path ) {
		$path = saykoai_get_build_asset_path( $relative_path );
		return file_exists( $path ) ? filemtime( $path ) : SAYKOAI_VERSION;
	}
}

/**
 * Resolve the compiled Customizer controls stylesheet.
 *
 * @return string Path relative to inc/build/.
 */
if ( ! function_exists( 'saykoai_resolve_customizer_styles_asset' ) ) {
	function saykoai_resolve_customizer_styles_asset() {
		$candidates = array(
			'css/customizer-styles.css',
			'css/customizer-controls.css',
		);

		foreach ( $candidates as $relative_path ) {
			if ( file_exists( saykoai_get_build_asset_path( $relative_path ) ) ) {
				return $relative_path;
			}
		}

		return $candidates[0];
	}
}