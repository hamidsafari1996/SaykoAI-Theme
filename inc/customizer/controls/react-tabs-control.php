<?php
/**
 * Enhanced React Tabs Control for Style Organization
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Enhanced tabs control for organizing styles and options within sections using React
 */
class Saykoai_React_Tabs_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-react-tabs';

	/**
	 * Tabs configuration
	 *
	 * @var array
	 */
	public $tabs = array();

	/**
	 * Active tab
	 *
	 * @var string
	 */
	public $active_tab = '';

	/**
	 * Enable animations
	 *
	 * @var bool
	 */
	public $enable_animations = true;

	/**
	 * Tab position (top, left, right)
	 *
	 * @var string
	 */
	public $tab_position = 'top';

	/**
	 * Show tab icons
	 *
	 * @var bool
	 */
	public $show_tab_icons = true;

	/**
	 * Show tab count (number of controls in each tab)
	 *
	 * @var bool
	 */
	public $show_tab_count = false;

	/**
	 * Auto-organize controls by control type
	 *
	 * @var bool
	 */
	public $auto_organize = false;

	/**
	 * Custom CSS classes for the control
	 *
	 * @var string
	 */
	public $css_class = '';

	/**
	 * Predefined style groups for common use cases
	 *
	 * @var array
	 */
	public static $style_groups = array(
		'appearance' => array(
			'layout' => array(
				'title' => 'Layout',
				'icon' => 'dashicons-layout',
				'description' => 'Layout and positioning options',
				'controls' => array('layout', 'position', 'display', 'flex', 'grid')
			),
			'spacing' => array(
				'title' => 'Spacing',
				'icon' => 'dashicons-admin-page',
				'description' => 'Margins, padding, and spacing',
				'controls' => array('margin', 'padding', 'spacing', 'gap')
			),
			'colors' => array(
				'title' => 'Colors',
				'icon' => 'dashicons-art',
				'description' => 'Color and background settings',
				'controls' => array('color', 'background', 'border_color', 'text_color')
			),
			'typography' => array(
				'title' => 'Typography',
				'icon' => 'dashicons-editor-textcolor',
				'description' => 'Font and text settings',
				'controls' => array('font', 'text', 'typography', 'font_size', 'line_height')
			)
		),
		'content' => array(
			'general' => array(
				'title' => 'General',
				'icon' => 'dashicons-admin-generic',
				'description' => 'General content settings'
			),
			'header' => array(
				'title' => 'Header',
				'icon' => 'dashicons-admin-appearance',
				'description' => 'Header content and styling'
			),
			'footer' => array(
				'title' => 'Footer',
				'icon' => 'dashicons-admin-page',
				'description' => 'Footer content and styling'
			),
			'sidebar' => array(
				'title' => 'Sidebar',
				'icon' => 'dashicons-admin-post',
				'description' => 'Sidebar content and styling'
			)
		),
		'advanced' => array(
			'responsive' => array(
				'title' => 'Responsive',
				'icon' => 'dashicons-smartphone',
				'description' => 'Mobile and tablet specific settings'
			),
			'performance' => array(
				'title' => 'Performance',
				'icon' => 'dashicons-performance',
				'description' => 'Performance and optimization'
			),
			'seo' => array(
				'title' => 'SEO',
				'icon' => 'dashicons-search',
				'description' => 'Search engine optimization'
			),
			'custom' => array(
				'title' => 'Custom',
				'icon' => 'dashicons-admin-tools',
				'description' => 'Custom CSS and advanced options'
			)
		)
	);

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['tabs'] = $this->tabs;
		$this->json['activeTab'] = $this->active_tab;
		$this->json['id'] = $this->id;
		$this->json['section'] = $this->section;
		$this->json['isRTL'] = is_rtl();
		$this->json['language'] = get_locale();
		$this->json['availableTabs'] = array_keys($this->tabs);
		$this->json['enableAnimations'] = $this->enable_animations;
		$this->json['tabPosition'] = $this->tab_position;
		$this->json['showTabIcons'] = $this->show_tab_icons;
		$this->json['showTabCount'] = $this->show_tab_count;
		$this->json['cssClass'] = $this->css_class;
	}

	/**
	 * Get predefined style group configuration
	 *
	 * @param string $group_type Type of style group (appearance, content, advanced)
	 * @return array
	 */
	public static function get_style_group( $group_type ) {
		return isset( self::$style_groups[ $group_type ] ) ? self::$style_groups[ $group_type ] : array();
	}

	/**
	 * Create tabs from a predefined style group
	 *
	 * @param string $group_type Type of style group
	 * @param array $custom_tabs Additional custom tabs to merge
	 * @return array
	 */
	public static function create_tabs_from_group( $group_type, $custom_tabs = array() ) {
		$group = self::get_style_group( $group_type );
		return array_merge( $group, $custom_tabs );
	}

	/**
	 * Auto-organize existing controls into tabs based on control names
	 *
	 * @param string $section_id Section ID to organize
	 * @return array JavaScript commands to organize controls
	 */
	public function auto_organize_controls( $section_id ) {
		$js_commands = array();
		
		foreach ( $this->tabs as $tab_id => $tab_config ) {
			if ( isset( $tab_config['controls'] ) && is_array( $tab_config['controls'] ) ) {
				foreach ( $tab_config['controls'] as $control_pattern ) {
					$js_commands[] = sprintf(
						"jQuery('[id*=\"%s\"][id*=\"%s\"]').addClass('saykoai-tab-%s');",
						esc_js( $section_id ),
						esc_js( $control_pattern ),
						esc_js( $tab_id )
					);
				}
			}
		}
		
		return $js_commands;
	}

	/**
	 * Render control content
	 */
	public function render_content() {
		if ( empty( $this->tabs ) ) {
			return;
		}

		$tabs_id = 'tabs-' . $this->id;
		$input_id = '_customize-input-' . $this->id;
		$current_tab = $this->value() ? $this->value() : $this->active_tab;
		
		// If no active tab is set, use the first tab
		if ( empty( $current_tab ) && ! empty( $this->tabs ) ) {
			$tab_keys = array_keys( $this->tabs );
			$current_tab = reset( $tab_keys );
		}
		
		// Create a comma-separated list of available tabs for data attribute
		$available_tabs = implode(',', array_keys($this->tabs));
		
		// Convert tabs to JSON for React with enhanced configuration
		$tabs_json = wp_json_encode(array_map(function($key, $tab) {
			return array(
				'id' => $key,
				'title' => $tab['title'],
				'icon' => isset($tab['icon']) ? $tab['icon'] : '',
				'description' => isset($tab['description']) ? $tab['description'] : '',
				'content' => isset($tab['content']) ? $tab['content'] : '',
				'controls' => isset($tab['controls']) ? $tab['controls'] : array(),
			);
		}, array_keys($this->tabs), array_values($this->tabs)));
		
		// Add RTL class if needed
		$rtl_class = is_rtl() ? 'rtl' : '';
		$css_classes = trim( "saykoai-react-tabs-control {$rtl_class} {$this->css_class}" );
		?>
		<div class="<?php echo esc_attr( $css_classes ); ?>" 
			id="<?php echo esc_attr( $tabs_id ); ?>" 
			data-control-id="<?php echo esc_attr( $this->id ); ?>" 
			data-section="<?php echo esc_attr( $this->section ); ?>"
			data-active-tab="<?php echo esc_attr( $current_tab ); ?>"
			data-available-tabs="<?php echo esc_attr( $available_tabs ); ?>"
			data-is-rtl="<?php echo is_rtl() ? 'true' : 'false'; ?>"
			data-language="<?php echo esc_attr( get_locale() ); ?>"
			data-tabs="<?php echo esc_attr( $tabs_json ); ?>"
			data-enable-animations="<?php echo esc_attr( $this->enable_animations ? 'true' : 'false' ); ?>"
			data-tab-position="<?php echo esc_attr( $this->tab_position ); ?>"
			data-show-tab-icons="<?php echo esc_attr( $this->show_tab_icons ? 'true' : 'false' ); ?>"
			data-show-tab-count="<?php echo esc_attr( $this->show_tab_count ? 'true' : 'false' ); ?>">
			
			<?php if ( ! empty( $this->label ) ) : ?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $this->description ) ) : ?>
				<span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
			<?php endif; ?>
			
			<!-- Simple JavaScript tabs implementation -->
			<div class="saykoai-simple-tabs-container">
				<div class="saykoai-tab-nav">
					<?php foreach ( $this->tabs as $tab_id => $tab_config ) : ?>
						<div 
							class="saykoai-tab-button" 
							data-tab="<?php echo esc_attr( $tab_id ); ?>"
							tabindex="0"
							role="button"
							aria-pressed="false"
						>
							<?php if ( $this->show_tab_icons && ! empty( $tab_config['icon'] ) ) : ?>
								<span class="dashicons <?php echo esc_attr( $tab_config['icon'] ); ?>"></span>
							<?php endif; ?>
							<?php echo esc_html( $tab_config['title'] ); ?>
						</div>
					<?php endforeach; ?>
				</div>
				
				<?php foreach ( $this->tabs as $tab_id => $tab_config ) : ?>
					<div class="saykoai-tab-content" data-tab-content="<?php echo esc_attr( $tab_id ); ?>">
						<?php if ( ! empty( $tab_config['content'] ) ) : ?>
							<div class="saykoai-tab-content-inner">
								<?php echo wp_kses_post( $tab_config['content'] ); ?>
							</div>
						<?php endif; ?>
						<div class="tab-controls-placeholder">
							<!-- Controls will be moved here by JavaScript -->
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Hidden input removed to prevent WordPress change detection -->
		<!-- JavaScript is handled in customizer-controls.js -->
		<?php
	}

	/**
	 * Helper method to add control to specific tab
	 *
	 * @param string $control_id Control ID
	 * @param string $tab_id Tab ID
	 */
	public static function add_control_to_tab( $control_id, $tab_id ) {
		add_action( 'customize_controls_print_footer_scripts', function() use ( $control_id, $tab_id ) {
			?>
			<script>
				jQuery(document).ready(function($) {
					$('#customize-control-<?php echo esc_js( $control_id ); ?>').addClass('saykoai-tab-<?php echo esc_js( $tab_id ); ?>');
				});
			</script>
			<?php
		});
	}

	/**
	 * Helper method to create appearance tabs
	 *
	 * @return array
	 */
	public static function create_appearance_tabs() {
		return self::create_tabs_from_group( 'appearance' );
	}

	/**
	 * Helper method to create content tabs
	 *
	 * @return array
	 */
	public static function create_content_tabs() {
		return self::create_tabs_from_group( 'content' );
	}

	/**
	 * Helper method to create advanced tabs
	 *
	 * @return array
	 */
	public static function create_advanced_tabs() {
		return self::create_tabs_from_group( 'advanced' );
	}
}