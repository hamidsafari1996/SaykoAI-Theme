<?php
/**
 * Font Selector Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom font selector control with Material UI and React
 */
class Saykoai_Font_Selector_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-font-selector';

	/**
	 * Default values
	 *
	 * @var array
	 */
	public $default = [
		'font_family' => 'System Default',
		'font_weight' => '400',
		'font_style' => 'normal',
		'font_size' => [
			'desktop' => 16,
			'tablet' => 16,
			'mobile' => 16,
			'unit' => 'px',
			'_is_responsive' => true,
		],
		'line_height' => [
			'desktop' => 1.6,
			'tablet' => 1.6,
			'mobile' => 1.6,
			'unit' => '',
			'_is_responsive' => true,
		],
		'letter_spacing' => [
			'desktop' => 0,
			'tablet' => 0,
			'mobile' => 0,
			'unit' => 'rem',
			'_is_responsive' => true,
		],
		'text_transform' => [
			'group1' => 'none',
			'group2' => 'none'
		],
		'text_decoration' => 'none',
	];

	/**
	 * Available font families
	 *
	 * @var array
	 */
	public $font_families = [];

	/**
	 * Available font weights
	 *
	 * @var array
	 */
	public $font_weights = [];

	/**
	 * Available text transformations
	 *
	 * @var array
	 */
	public $text_transforms = [];

	/**
	 * Font size options
	 *
	 * @var array
	 */
	public $font_size_options = [];

	/**
	 * Line height options
	 *
	 * @var array
	 */
	public $line_height_options = [];

	/**
	 * Letter spacing options
	 *
	 * @var array
	 */
	public $letter_spacing_options = [];

	/**
	 * Constructor
	 *
	 * @param WP_Customize_Manager $manager Customizer manager.
	 * @param string               $id      Control ID.
	 * @param array                $args    Control arguments.
	 */
	public function __construct( $manager, $id, $args = array() ) {
		parent::__construct( $manager, $id, $args );

		// Set default font families if not provided
		if ( empty( $this->font_families ) ) {
			$this->font_families = [
				'System Default' => 'System Default',
				'Arial' => 'Arial',
				'Helvetica' => 'Helvetica',
				'Times New Roman' => 'Times New Roman',
				'Georgia' => 'Georgia',
				'Verdana' => 'Verdana',
				'Courier New' => 'Courier New',
				'Impact' => 'Impact',
				'Comic Sans MS' => 'Comic Sans MS',
				'Trebuchet MS' => 'Trebuchet MS',
				'Lucida Sans Unicode' => 'Lucida Sans Unicode',
				'Lucida Grande' => 'Lucida Grande',
				'Tahoma' => 'Tahoma',
				'Geneva' => 'Geneva',

				'Roboto' => 'Roboto',
				'Inter' => 'Inter',
				'Bebas Neue' => 'Bebas Neue',
				'Bitcount Single' => 'Bitcount Single',
				'Bungee' => 'Bungee',
				'Orbitron' => 'Orbitron',
				'Lato' => 'lato',
				'montserrat' => 'montserrat',
				'oswald' => 'oswald',
				'silkscreen' => 'silkscreen',
			];
		}

		// Set default font weights if not provided
		if ( empty( $this->font_weights ) ) {
			$this->font_weights = [
				'100' => '100 (Thin)',
				'200' => '200 (Extra Light)',
				'300' => '300 (Light)',
				'400' => '400 (Regular)',
				'500' => '500 (Medium)',
				'600' => '600 (Semi Bold)',
				'700' => '700 (Bold)',
				'800' => '800 (Extra Bold)',
				'900' => '900 (Black)',
			];
		}

		// Set default text transformations if not provided
		if ( empty( $this->text_transforms ) ) {
			$this->text_transforms = [
				'none' => 'None',
				'capitalize' => 'Capitalize Each Word',
				'uppercase' => 'Uppercase',
				'lowercase' => 'Lowercase',
			];
		}

		// Set default font size options if not provided
		if ( empty( $this->font_size_options ) ) {
			$this->font_size_options = [
				'min' => 8,
				'max' => 100,
				'step' => 1,
				'unit' => 'px',
			];
		}

		// Set default line height options if not provided
		if ( empty( $this->line_height_options ) ) {
			$this->line_height_options = [
				'min' => 0.5,
				'max' => 3,
				'step' => 0.05,
				'unit' => '',
			];
		}

		// Set default letter spacing options if not provided
		if ( empty( $this->letter_spacing_options ) ) {
			$this->letter_spacing_options = [
				'min' => -2,
				'max' => 10,
				'step' => 0.1,
				'unit' => 'rem',
			];
		}
	}

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['default'] = $this->default;
		$this->json['font_families'] = $this->font_families;
		$this->json['font_weights'] = $this->font_weights;
		$this->json['text_transforms'] = $this->text_transforms;
		$this->json['font_size_options'] = $this->font_size_options;
		$this->json['line_height_options'] = $this->line_height_options;
		$this->json['letter_spacing_options'] = $this->letter_spacing_options;
	}

	/**
	 * Render control content
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		$current_value = $this->value();
		
		// Parse the saved value or use defaults
		$values = $this->default;
		if (!empty($current_value)) {
			if (is_string($current_value)) {
				$parsed_values = json_decode($current_value, true);
				if (is_array($parsed_values)) {
					$values = wp_parse_args($parsed_values, $this->default);
				}
			} elseif (is_array($current_value)) {
				$values = wp_parse_args($current_value, $this->default);
			}
		}
		
		// Convert to JSON for the React component
		$values_json = wp_json_encode($values);
		?>
		<div class="saykoai-react-font-selector-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( $values_json ); ?>"
			data-default="<?php echo esc_attr( wp_json_encode( $this->default ) ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>"
			data-font-families="<?php echo esc_attr( wp_json_encode( $this->font_families ) ); ?>"
			data-font-weights="<?php echo esc_attr( wp_json_encode( $this->font_weights ) ); ?>"
			data-text-transforms="<?php echo esc_attr( wp_json_encode( $this->text_transforms ) ); ?>"
			data-font-size-options="<?php echo esc_attr( wp_json_encode( $this->font_size_options ) ); ?>"
			data-line-height-options="<?php echo esc_attr( wp_json_encode( $this->line_height_options ) ); ?>"
			data-letter-spacing-options="<?php echo esc_attr( wp_json_encode( $this->letter_spacing_options ) ); ?>">
			
			<!-- React will render here -->
			<div class="saykoai-react-font-selector-container"></div>
			
			<!-- Hidden input for WordPress -->
			<input
				type="hidden"
				id="<?php echo esc_attr( $input_id ); ?>"
				name="<?php echo esc_attr( $this->id ); ?>"
				value="<?php echo esc_attr( $values_json ); ?>"
				<?php $this->link(); ?>
				data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>"
			/>
		</div>
		<?php
	}

	/**
	 * Sanitize the font selector values.
	 *
	 * @param mixed $value The value to sanitize.
	 * @param WP_Customize_Setting $setting The setting object.
	 * @return string Sanitized value as JSON string
	 */
	public static function sanitize_font_selector( $value, $setting ) {
		$default = [
			'font_family' => 'System Default',
			'font_weight' => '400',
			'font_style' => 'normal',
			'font_size' => [
				'desktop' => 16,
				'tablet' => 16,
				'mobile' => 16,
				'unit' => 'px',
				'_is_responsive' => true,
			],
			'line_height' => [
				'desktop' => 1.6,
				'tablet' => 1.6,
				'mobile' => 1.6,
				'unit' => '',
				'_is_responsive' => true,
			],
			'letter_spacing' => [
				'desktop' => 0,
				'tablet' => 0,
				'mobile' => 0,
				'unit' => 'rem',
				'_is_responsive' => true,
			],
			'text_transform' => [
				'group1' => 'none',
				'group2' => 'none'
			],
			'text_decoration' => 'none',
		];
		
		// If the value is already a string, parse it to an array
		if ( is_string( $value ) ) {
			$parsed = json_decode( $value, true );
			if (is_array($parsed)) {
				$value = $parsed;
			} else {
				return json_encode($default);
			}
		}
	
		// If the value is not an array, use default
		if ( ! is_array( $value ) ) {
			return json_encode($default);
		}
	
		$sanitized = wp_parse_args($value, $default);
		
		// Sanitize font family
		if (isset($sanitized['font_family'])) {
			$sanitized['font_family'] = sanitize_text_field($sanitized['font_family']);
		}
		
		// Sanitize font weight
		if (isset($sanitized['font_weight'])) {
			$sanitized['font_weight'] = sanitize_text_field($sanitized['font_weight']);
		}
		
		// Sanitize font style
		if (isset($sanitized['font_style'])) {
			$sanitized['font_style'] = in_array($sanitized['font_style'], ['normal', 'italic']) ? $sanitized['font_style'] : 'normal';
		}
		
		// Sanitize text transform
		if (isset($sanitized['text_transform'])) {
			// Handle both string and object formats for backward compatibility
			if (is_array($sanitized['text_transform'])) {
				// New object format with groups
				$text_transform_obj = $sanitized['text_transform'];
				$sanitized['text_transform'] = [
					'group1' => in_array($text_transform_obj['group1'] ?? 'none', ['none', 'capitalize', 'uppercase']) ? $text_transform_obj['group1'] : 'none',
					'group2' => 'none'
				];
			} else {
				// Legacy string format - convert to object
				$sanitized['text_transform'] = [
					'group1' => in_array($sanitized['text_transform'], ['none', 'capitalize']) ? $sanitized['text_transform'] : 'none',
					'group2' => 'none'
				];
			}
		} else {
			$sanitized['text_transform'] = [
				'group1' => 'none',
				'group2' => 'none'
			];
		}

		// Sanitize text decoration
		$allowed_decorations = ['none', 'line-through', 'underline'];
		if (isset($sanitized['text_decoration'])) {
			$sanitized['text_decoration'] = in_array($sanitized['text_decoration'], $allowed_decorations, true) ? $sanitized['text_decoration'] : 'none';
		} else {
			$sanitized['text_decoration'] = 'none';
		}
		
		// Sanitize responsive values
		foreach (['font_size', 'line_height', 'letter_spacing'] as $responsive_field) {
			if (isset($sanitized[$responsive_field]) && is_array($sanitized[$responsive_field])) {
				$responsive_value = $sanitized[$responsive_field];
				
				// Ensure it has the responsive structure
				if (!isset($responsive_value['_is_responsive'])) {
					$responsive_value['_is_responsive'] = true;
				}
				
				// Sanitize each device value
				foreach (['desktop', 'tablet', 'mobile'] as $device) {
					if (isset($responsive_value[$device])) {
						$responsive_value[$device] = is_numeric($responsive_value[$device]) ? floatval($responsive_value[$device]) : $default[$responsive_field][$device];
					} else {
						$responsive_value[$device] = $default[$responsive_field][$device];
					}
				}
				
				// Preserve the unit field if it exists
				if (isset($responsive_value['unit'])) {
					$responsive_value['unit'] = sanitize_text_field($responsive_value['unit']);
				} else {
					// Set default unit based on field type
					$default_units = [
						'font_size' => 'px',
						'line_height' => '',
						'letter_spacing' => 'rem'
					];
					$responsive_value['unit'] = $default_units[$responsive_field] ?? '';
				}
				
				$sanitized[$responsive_field] = $responsive_value;
			} else {
				$sanitized[$responsive_field] = $default[$responsive_field];
			}
		}

		// Always return as a JSON string for consistency
		return json_encode($sanitized);
	}
}