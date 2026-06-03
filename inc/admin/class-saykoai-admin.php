<?php
/**
 * SaykoAI Admin Dashboard
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SaykoAI Admin class
 */
class SaykoAI_Admin {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ), 1 );
		add_action( 'admin_head', array( $this, 'admin_menu_icon_styles' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts' ) );
		add_action( 'wp_ajax_saykoai_toggle_option', array( $this, 'ajax_toggle_option' ) );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'SaykoAI Dashboard', 'saykoai' ),
			__( 'SaykoAI', 'saykoai' ),
			'manage_options',
			'saykoai-dashboard',
			array( $this, 'admin_page' ),
			get_theme_file_uri( '/assets/images/saykologo.svg' ),
			2
		);

		// Dashboard submenu
		add_submenu_page(
			'saykoai-dashboard',
			__( 'Dashboard', 'saykoai' ),
			__( 'Dashboard', 'saykoai' ),
			'manage_options',
			'saykoai-dashboard',
			array( $this, 'admin_page' )
		);
	}

	/**
	 * Output inline styles so the custom menu icon matches other admin icons (20px)
	 * Uses ::after to render the icon for consistent size inside and outside the dashboard panel.
	 */
	public function admin_menu_icon_styles() {
		$icon_url = esc_url( get_theme_file_uri( '/assets/images/saykologo.svg' ) );
		echo '<style type="text/css">
			#adminmenu li#toplevel_page_saykoai-dashboard .wp-menu-image {
				position: relative;
				background: none !important;
			}
			#adminmenu li#toplevel_page_saykoai-dashboard .wp-menu-image img {
				display: none !important;
			}
			#adminmenu li#toplevel_page_saykoai-dashboard .wp-menu-image::after {
				content: "" !important;
				display: block !important;
				position: absolute;
				left: 50%;
				top: 50%;
				transform: translate(-50%, -50%);
				width: 20px !important;
				height: 20px !important;
				background-image: url(' . wp_json_encode( $icon_url ) . ');
				background-size: 20px 20px !important;
				background-position: center;
				background-repeat: no-repeat;
			}
		</style>';
	}

	/**
	 * Enqueue admin scripts and styles
	 */
	public function admin_enqueue_scripts( $hook ) {
		// Only load styles and scripts on the SaykoAI dashboard page
		if ( 'toplevel_page_saykoai-dashboard' !== $hook && 'saykoai-dashboard_page_saykoai-dashboard' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'common' );
		wp_enqueue_style( 'saykoai-admin', get_theme_file_uri( '/assets/css/backend/admin-min.css' ), array( 'common' ), SAYKOAI_VERSION );

		// Enqueue admin dashboard script
		wp_enqueue_script(
			'saykoai-admin-dashboard',
			get_theme_file_uri( '/inc/build/js/admin-dashboard.js' ),
			array( 'jquery' ),
			SAYKOAI_VERSION,
			true
		);

		// Enqueue jQuery (should already be loaded, but ensure it)
		wp_enqueue_script( 'jquery' );

		// Localize script for admin dashboard (custom fonts, changelog, etc.)
		$current_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'home';

		if ( 'starter-sites' === $current_tab ) {

			wp_enqueue_script(
				'saykoai-starter-sites',
				get_theme_file_uri( '/inc/build/js/starter-sites.js' ),
				array( 'jquery' ),
				SAYKOAI_VERSION,
				true
			);

			wp_localize_script(
				'saykoai-starter-sites',
				'saykoaiStarterSites',
				array(
					'ajax_url'  => admin_url( 'admin-ajax.php' ),
					'nonce'     => wp_create_nonce( 'saykoai_starter_sites' ),
					'home_url'  => home_url( '/' ),
					'pluginMap'        => SaykoAI_Admin::get_starter_plugin_names(),
					'requiredPlugins'  => SaykoAI_Admin::get_starter_required_plugins(),
					'bundledPlugins'   => SaykoAI_Admin::get_starter_bundled_plugins(),
					'i18n'      => array(
						'import_content'       => __( 'Import Content', 'saykoai' ),
						'import_content_desc'  => __( 'This will import posts, pages, comments, navigation menus, custom fields, terms and custom posts.', 'saykoai' ),
						'import_settings'      => __( 'Import Settings', 'saykoai' ),
						'import_settings_desc' => __( 'Import theme customizer settings and widgets.', 'saykoai' ),
						'cleanup'              => __( 'Cleanup previous settings and content', 'saykoai' ),
						'cleanup_desc'         => __( 'This option will remove the previous imported content and will perform a fresh and clean install.', 'saykoai' ),
						'plugins_title'        => __( 'Install & Activate Plugins', 'saykoai' ),
						'plugins_desc'         => __( 'The following plugins are required for this starter site in order to work properly.', 'saykoai' ),
						'installing'           => __( 'Installing', 'saykoai' ),
						'installing_desc'      => __( 'Please be patient and do not refresh this page. The import process may take a while depending on your server.', 'saykoai' ),
						'back'                 => __( 'Back', 'saykoai' ),
						'next'                 => __( 'Next', 'saykoai' ),
						'install'              => __( 'Install', 'saykoai' ),
						'preview'              => __( 'Preview', 'saykoai' ),
						'import'               => __( 'Import', 'saykoai' ),
						'modify'               => __( 'Modify', 'saykoai' ),
						'close'                => __( 'Close', 'saykoai' ),
						'view_site'            => __( 'View Site', 'saykoai' ),
						'retry'                => __( 'Try Again', 'saykoai' ),
						'complete'             => __( 'Import Complete!', 'saykoai' ),
						'complete_desc'        => __( 'Your starter site has been imported successfully.', 'saykoai' ),
						'error'                => __( 'Import Failed', 'saykoai' ),
						'generic_error'        => __( 'Something went wrong during the import. Please try again.', 'saykoai' ),
						'fetching'             => __( 'Fetching demo package…', 'saykoai' ),
						'registering'          => __( 'Preparing demo…', 'saykoai' ),
						'plugins_step'         => __( 'Installing plugins…', 'saykoai' ),
						'erase_step'           => __( 'Cleaning previous content…', 'saykoai' ),
						'options_step'         => __( 'Importing settings…', 'saykoai' ),
						'widgets_step'         => __( 'Importing widgets…', 'saykoai' ),
						'content_step'         => __( 'Importing content…', 'saykoai' ),
						'finish_step'          => __( 'Finishing import…', 'saykoai' ),
					),
				)
			);
		}

		wp_localize_script( 'saykoai-admin-dashboard', 'saykoaiAdminDashboard', array(
			'ajax_url'     => admin_url( 'admin-ajax.php' ),
			'font_nonce'   => wp_create_nonce( 'saykoai_custom_fonts' ),
			'toggle_nonce' => wp_create_nonce( 'saykoai_admin_toggle' ),
			'i18n'         => array(
				'preload'          => __( 'Preload', 'saykoai' ),
				'delete_font'      => __( 'Delete this font?', 'saykoai' ),
				'no_fonts_yet'     => __( 'No custom fonts yet. Add one above.', 'saykoai' ),
				'error_label'      => __( 'Error', 'saykoai' ),
				'request_failed'   => __( 'Request failed.', 'saykoai' ),
				'select_woff2'     => __( 'Please select a .woff2 font file.', 'saykoai' ),
				'font_added'       => __( 'Font added successfully.', 'saykoai' ),
				'upload_failed'    => __( 'Upload failed.', 'saykoai' ),
				'uploading'        => __( 'Uploading...', 'saykoai' ),
				'add_font'         => __( 'Add Font', 'saykoai' ),
				'delete_btn'       => __( 'Delete', 'saykoai' ),
			),
		) );
	}

	/**
	 * Plugins always shown in the starter sites import wizard.
	 *
	 * @return string[]
	 */
	public static function get_starter_required_plugins() {
		return apply_filters(
			'saykoai_starter_required_plugins',
			array(
				'saykoai-blocks',
				'saykoai-engine',
			)
		);
	}

	/**
	 * Bundled plugins not available on WordPress.org.
	 *
	 * @return string[]
	 */
	public static function get_starter_bundled_plugins() {
		return apply_filters(
			'saykoai_starter_bundled_plugins',
			array(
				'saykoai-blocks',
				'saykoai-engine',
			)
		);
	}

	/**
	 * Human-readable plugin names for starter sites wizard.
	 *
	 * @return array<string, string>
	 */
	public static function get_starter_plugin_names() {
		return array(
			'gutenberg'                                      => 'Gutenberg',
			'stackable-ultimate-gutenberg-blocks'            => 'Stackable - Gutenberg Blocks',
			'wpforms-lite'                                   => 'WPForms - Contact Form',
			'woocommerce'                                    => 'WooCommerce',
			'elementor'                                      => 'Elementor',
			'advanced-custom-fields'                         => 'Advanced Custom Fields (ACF)',
			'greenshift-animation-and-page-builder-blocks'   => 'Greenshift – Gutenberg Blocks',
			'greenshiftquery'                                => 'Greenshift Query',
			'saykoai-blocks'                                 => 'SaykoAI Blocks',
			'saykoai-engine'                                 => 'SaykoAI Engine',
			'fluentform'                                     => 'Fluent Forms',
			'translatepress-multilingual'                    => 'TranslatePress',
		);
	}

	/**
	 * AJAX handler to toggle boolean options from admin toggles
	 */
	public function ajax_toggle_option() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'saykoai' ) ), 403 );
		}
		check_ajax_referer( 'saykoai_admin_toggle', 'nonce' );
		$option = isset( $_POST['option'] ) ? sanitize_key( wp_unslash( $_POST['option'] ) ) : '';
		$value  = isset( $_POST['value'] ) ? absint( wp_unslash( $_POST['value'] ) ) : 0;
		// Whitelist options that can be toggled
		$allowed = array(
			'saykoai_enable_product_reviews',
		);
		if ( ! in_array( $option, $allowed, true ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid option', 'saykoai' ) ), 400 );
		}
		update_option( $option, (bool) $value );
		wp_send_json_success( array( 'saved' => true ) );
	}

	/**
	 * Get current tab
	 */
	private function get_current_tab() {
		$tabs = $this->get_tabs();
		$tab  = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'home';
		return array_key_exists( $tab, $tabs ) ? $tab : 'home';
	}

	/**
	 * Get available tabs
	 */
	private function get_tabs() {
		return array(
			'home'           => __( 'Home', 'saykoai' ),
			'starter-sites'  => __( 'Starter Sites', 'saykoai' ),
			'extensions'     => __( 'Extensions', 'saykoai' ),
			'useful-plugins' => __( 'Useful Plugins', 'saykoai' ),
			'changelog'      => __( 'Changelog', 'saykoai' ),
		);
	}

	/**
	 * Render admin page
	 */
	public function admin_page() {
		$current_tab = $this->get_current_tab();
		$tabs = $this->get_tabs();
		?>
		<div class="wrap">
			<!-- Header Section with Logo and Description - Above all tabs -->
			<div class="bg-gray-100 -mx-5 -mt-2">
				<div class="max-w-6xl mx-auto px-6 border-x-[.5px] border-stone-300 pt-24 pb-10">
					<div class="text-center">
						<div class="flex items-center justify-center mb-6">
							<div class="flex items-center justify-center">
								<svg width="130" height="38" viewBox="0 0 130 38" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9.184 30.192C8.56533 30.192 7.92533 30.1707 7.264 30.128C6.624 30.1067 5.96267 30.064 5.28 30C4.61867 29.9147 3.98933 29.8293 3.392 29.744C2.79467 29.6373 2.25067 29.52 1.76 29.392V25.648C2.4 25.712 3.12533 25.7653 3.936 25.808C4.74667 25.8507 5.58933 25.8827 6.464 25.904C7.33867 25.9253 8.17067 25.936 8.96 25.936C9.77067 25.936 10.464 25.872 11.04 25.744C11.6373 25.5947 12.096 25.3493 12.416 25.008C12.736 24.6453 12.896 24.1547 12.896 23.536V22.672C12.896 21.968 12.6827 21.4347 12.256 21.072C11.8507 20.688 11.264 20.496 10.496 20.496H8.48C6.21867 20.496 4.48 20.0053 3.264 19.024C2.06933 18.0213 1.472 16.3253 1.472 13.936V12.784C1.472 10.48 2.13333 8.79467 3.456 7.728C4.77867 6.66133 6.66667 6.128 9.12 6.128C9.99467 6.128 10.8587 6.17067 11.712 6.256C12.5867 6.34133 13.4187 6.448 14.208 6.576C15.0187 6.68266 15.712 6.8 16.288 6.928V10.672C15.3067 10.608 14.208 10.544 12.992 10.48C11.7973 10.416 10.688 10.384 9.664 10.384C8.93867 10.384 8.288 10.4587 7.712 10.608C7.15733 10.736 6.73067 10.992 6.432 11.376C6.13333 11.76 5.984 12.304 5.984 13.008V13.648C5.984 14.48 6.21867 15.0773 6.688 15.44C7.15733 15.8027 7.85067 15.984 8.768 15.984H11.104C12.5333 15.984 13.7067 16.2507 14.624 16.784C15.5627 17.296 16.256 18.0107 16.704 18.928C17.1733 19.8453 17.408 20.8907 17.408 22.064V23.408C17.408 25.264 17.056 26.6827 16.352 27.664C15.6693 28.6453 14.7093 29.3173 13.472 29.68C12.256 30.0213 10.8267 30.192 9.184 30.192ZM24.3158 30.192C23.0144 30.192 21.9584 29.808 21.1478 29.04C20.3371 28.272 19.9318 27.2053 19.9318 25.84V24.304C19.9318 23.0027 20.3904 21.936 21.3078 21.104C22.2251 20.2507 23.6544 19.824 25.5958 19.824H29.9798V18.64C29.9798 18.1067 29.8838 17.6693 29.6918 17.328C29.4998 16.9653 29.1371 16.7093 28.6038 16.56C28.0918 16.3893 27.3024 16.304 26.2358 16.304H21.0838V13.552C21.9158 13.296 22.8758 13.072 23.9638 12.88C25.0731 12.688 26.4064 12.592 27.9638 12.592C29.3931 12.592 30.6091 12.7627 31.6118 13.104C32.6358 13.4453 33.4038 14.032 33.9158 14.864C34.4491 15.696 34.7158 16.848 34.7158 18.32V30H30.9718L30.2038 28.176C30.0544 28.3467 29.7984 28.5387 29.4358 28.752C29.0731 28.9653 28.6251 29.1893 28.0918 29.424C27.5798 29.6373 26.9931 29.8187 26.3318 29.968C25.6918 30.1173 25.0198 30.192 24.3158 30.192ZM26.7158 26.896C26.9291 26.896 27.1638 26.8747 27.4198 26.832C27.6971 26.768 27.9744 26.704 28.2517 26.64C28.5504 26.5547 28.8171 26.48 29.0518 26.416C29.3078 26.3307 29.5104 26.256 29.6598 26.192C29.8304 26.128 29.9371 26.0853 29.9798 26.064V22.064L27.0998 22.256C26.2678 22.32 25.6491 22.5333 25.2438 22.896C24.8598 23.2587 24.6678 23.7493 24.6678 24.368V25.072C24.6678 25.4987 24.7531 25.8507 24.9238 26.128C25.1158 26.4053 25.3611 26.608 25.6598 26.736C25.9798 26.8427 26.3318 26.896 26.7158 26.896ZM43.6375 37.584L45.4935 30C44.5335 30 43.6908 29.8187 42.9655 29.456C42.2402 29.0933 41.6322 28.5813 41.1415 27.92C40.6722 27.2373 40.3095 26.3947 40.0535 25.392L36.8215 12.816H41.7495L44.4695 24.432C44.5762 24.8373 44.7148 25.1573 44.8855 25.392C45.0562 25.6267 45.2375 25.7973 45.4295 25.904C45.6215 25.9893 45.7922 26.0533 45.9415 26.096C46.1122 26.1173 46.2402 26.128 46.3255 26.128L49.4295 12.816H54.2295L49.1095 34.416L47.5735 37.584H43.6375ZM56.4803 30V5.584H61.2163V18.768H63.2323L67.0083 12.816H71.8083L66.7523 20.912L72.3203 30H67.5203L63.1683 23.056H61.2163V30H56.4803ZM97.669 30L105.093 6.32H111.077L118.501 30H113.573L112.069 25.04H104.005L102.533 30H97.669ZM105.125 20.784H110.949L108.037 10.384L105.125 20.784ZM121.079 30V6.32H125.815V30H121.079Z" fill="#454E5C"/>
								<g clip-path="url(#paint0_angular_111_2_clip_path)" data-figma-skip-parse="true"><g transform="matrix(0 0.012 -0.0125 0 84.5 21)"><foreignObject x="-1083.33" y="-1083.33" width="2166.67" height="2166.67"><div xmlns="http://www.w3.org/1999/xhtml" style="background:conic-gradient(from 90deg,rgba(238, 80, 145, 1) 0deg,rgba(138, 80, 216, 1) 90deg,rgba(25, 159, 215, 1) 180deg,rgba(102, 199, 28, 1) 270deg,rgba(252, 121, 66, 1) 360deg);height:100%;width:100%;opacity:1"></div></foreignObject></g></g><ellipse cx="84.5" cy="21" rx="12.5" ry="12" data-figma-gradient-fill="{&#34;type&#34;:&#34;GRADIENT_ANGULAR&#34;,&#34;stops&#34;:[{&#34;color&#34;:{&#34;r&#34;:0.93333333730697632,&#34;g&#34;:0.31372550129890442,&#34;b&#34;:0.56862747669219971,&#34;a&#34;:1.0},&#34;position&#34;:0.0},{&#34;color&#34;:{&#34;r&#34;:0.54117649793624878,&#34;g&#34;:0.31372550129890442,&#34;b&#34;:0.84705883264541626,&#34;a&#34;:1.0},&#34;position&#34;:0.250},{&#34;color&#34;:{&#34;r&#34;:0.098039217293262482,&#34;g&#34;:0.62352943420410156,&#34;b&#34;:0.84313726425170898,&#34;a&#34;:1.0},&#34;position&#34;:0.50},{&#34;color&#34;:{&#34;r&#34;:0.40000000596046448,&#34;g&#34;:0.78039216995239258,&#34;b&#34;:0.10980392247438431,&#34;a&#34;:1.0},&#34;position&#34;:0.750},{&#34;color&#34;:{&#34;r&#34;:0.98823529481887817,&#34;g&#34;:0.47450980544090271,&#34;b&#34;:0.25882354378700256,&#34;a&#34;:1.0},&#34;position&#34;:1.0}],&#34;stopsVar&#34;:[{&#34;color&#34;:{&#34;r&#34;:0.93333333730697632,&#34;g&#34;:0.31372550129890442,&#34;b&#34;:0.56862747669219971,&#34;a&#34;:1.0},&#34;position&#34;:0.0},{&#34;color&#34;:{&#34;r&#34;:0.54117649793624878,&#34;g&#34;:0.31372550129890442,&#34;b&#34;:0.84705883264541626,&#34;a&#34;:1.0},&#34;position&#34;:0.250},{&#34;color&#34;:{&#34;r&#34;:0.098039217293262482,&#34;g&#34;:0.62352943420410156,&#34;b&#34;:0.84313726425170898,&#34;a&#34;:1.0},&#34;position&#34;:0.50},{&#34;color&#34;:{&#34;r&#34;:0.40000000596046448,&#34;g&#34;:0.78039216995239258,&#34;b&#34;:0.10980392247438431,&#34;a&#34;:1.0},&#34;position&#34;:0.750},{&#34;color&#34;:{&#34;r&#34;:0.98823529481887817,&#34;g&#34;:0.47450980544090271,&#34;b&#34;:0.25882354378700256,&#34;a&#34;:1.0},&#34;position&#34;:1.0}],&#34;transform&#34;:{&#34;m00&#34;:1.5893203179434762e-15,&#34;m01&#34;:-25.0,&#34;m02&#34;:97.0,&#34;m10&#34;:24.0,&#34;m11&#34;:2.7072240255760979e-15,&#34;m12&#34;:9.0},&#34;opacity&#34;:1.0,&#34;blendMode&#34;:&#34;NORMAL&#34;,&#34;visible&#34;:true}"/>
								<defs>
								<clipPath id="paint0_angular_111_2_clip_path"><ellipse cx="84.5" cy="21" rx="12.5" ry="12"/></clipPath></defs>
								</svg>
							</div>
						</div>
						<p class="text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed">
							<?php esc_html_e( 'The most innovative, intuitive and lightning fast WordPress theme. Build your next web project visually, in no time.', 'saykoai' ); ?>
						</p>
					</div>
				</div>
			</div>

			<!-- Clean Blocksy-style Navigation -->
			<div class="bg-gray-100 border-y-[.5px] border-stone-300 -mx-5">
				<div class="max-w-6xl mx-auto px-6 border-x-[.5px] border-stone-300">
					<nav class="flex justify-center" aria-label="Tabs">
						<?php foreach ( $tabs as $tab_key => $tab_name ) : 
							$active_class = $current_tab === $tab_key ? 'border-blue-500 text-black' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300';
						?>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=saykoai-dashboard&tab=' . $tab_key ) ); ?>" 
							   class="<?php echo esc_attr( $active_class ); ?> whitespace-nowrap py-4 px-10 border-l-[.5px] border-stone-300 font-medium text-sm transition-colors text-center">
								<?php echo esc_html( $tab_name ); ?>
							</a>
						<?php endforeach; ?>
						<span class="border-l-[.5px] border-stone-300"></span>
					</nav>
				</div>
			</div>

			<!-- Tab Content -->
			<div class="tab-content bg-gray-100 -mx-5 px-5 h-full">
				<?php $this->render_tab_content( $current_tab ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render tab content
	 */
	private function render_tab_content( $tab ) {
		$view_file = get_parent_theme_file_path( '/inc/admin/views/tab-' . $tab . '.php' );
		
		if ( file_exists( $view_file ) ) {
			include $view_file;
		} else {
			echo '<div class="notice notice-error"><p>' . sprintf( 
				/* translators: %s: tab name */
				esc_html__( 'View file for "%s" tab not found.', 'saykoai' ), 
				esc_html( $tab ) 
			) . '</p></div>';
		}
	}
}

// Initialize the admin class
new SaykoAI_Admin();