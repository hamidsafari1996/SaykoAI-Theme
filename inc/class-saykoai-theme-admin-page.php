<?php
/**
 * SaykoAI theme admin page under Appearance.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the theme settings page when Companion is not installed.
 */
class SaykoAI_Theme_Admin_Page {

	const PAGE_SLUG = 'saykoai-theme';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Whether the theme admin page content should be shown.
	 *
	 * @return bool
	 */
	public static function should_show_page() {
		if ( function_exists( 'saykoai_is_engine_active' ) && saykoai_is_engine_active() ) {
			return false;
		}

		if ( class_exists( 'SaykoAI_Theme_Engine_Installer' ) ) {
			return ! SaykoAI_Theme_Engine_Installer::companion_is_installed();
		}

		return true;
	}

	/**
	 * Register the page under Appearance.
	 */
	public function register_menu() {
		if ( ! self::should_show_page() ) {
			return;
		}

		add_theme_page(
			__( 'SaykoAI', 'saykoai' ),
			__( 'SaykoAI', 'saykoai' ),
			'edit_theme_options',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Enqueue page assets.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		if ( 'appearance_page_' . self::PAGE_SLUG !== $hook ) {
			return;
		}

		if ( ! self::should_show_page() ) {
			return;
		}

		wp_enqueue_style(
			'saykoai-companion-notice',
			get_parent_theme_file_uri( '/assets/css/saykoai-companion-notice.css' ),
			array(),
			SAYKOAI_VERSION
		);

		wp_enqueue_style(
			'saykoai-theme-admin',
			get_parent_theme_file_uri( '/assets/css/saykoai-theme-admin.css' ),
			array( 'saykoai-companion-notice' ),
			SAYKOAI_VERSION
		);

		if ( function_exists( 'saykoai_boot_theme_engine_installer' ) ) {
			$installer = saykoai_boot_theme_engine_installer();
			if ( $installer ) {
				$installer->enqueue_installer_assets();
			}
		}
	}

	/**
	 * Render the admin page.
	 */
	public function render_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'saykoai' ) );
		}

		if ( ! self::should_show_page() ) {
			?>
			<div class="wrap saykoai-theme-admin">
				<h1><?php esc_html_e( 'SaykoAI', 'saykoai' ); ?></h1>
				<p><?php esc_html_e( 'SaykoAI Companion is installed. Open the SaykoAI dashboard to manage theme features.', 'saykoai' ); ?></p>
				<?php if ( saykoai_is_engine_active() ) : ?>
					<p>
						<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=saykoai-dashboard' ) ); ?>">
							<?php esc_html_e( 'Open SaykoAI Dashboard', 'saykoai' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
			<?php
			return;
		}

		$docs_url = apply_filters( 'saykoai_theme_docs_url', 'https://saykoai.site/document/' );
		$support_url = apply_filters( 'saykoai_theme_support_url', 'https://saykoai.site/support/' );
		?>
		<div class="wrap saykoai-theme-admin">
			<h1><?php esc_html_e( 'SaykoAI', 'saykoai' ); ?></h1>

			<?php
			if ( function_exists( 'saykoai_boot_theme_engine_installer' ) ) {
				$installer = saykoai_boot_theme_engine_installer();
				if ( $installer ) {
					$installer->render_install_box(
						array(
							'id'          => 'saykoai-companion-installer',
							'context'     => 'page',
							'dismissible' => false,
						)
					);
				}
			}
			?>

			<div class="saykoai-admin-card saykoai-help-card">
				<h2 class="saykoai-help-card__title"><?php esc_html_e( 'Need help or advice?', 'saykoai' ); ?></h2>

				<div class="saykoai-help-card__grid">
					<div class="saykoai-help-card__item">
						<h3 class="saykoai-help-card__item-title"><?php esc_html_e( 'Knowledge Base', 'saykoai' ); ?></h3>
						<p class="saykoai-help-card__item-text">
							<?php esc_html_e( 'Dive in deeper with our documentation and learn advanced tips and tricks about SaykoAI and its components.', 'saykoai' ); ?>
						</p>
						<a class="saykoai-help-card__link" href="<?php echo esc_url( $docs_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'View Documentation', 'saykoai' ); ?>
						</a>
					</div>

					<div class="saykoai-help-card__item">
						<h3 class="saykoai-help-card__item-title"><?php esc_html_e( 'Support', 'saykoai' ); ?></h3>
						<p class="saykoai-help-card__item-text">
							<?php esc_html_e( 'If your questions that have not been answered by our documentation or video tutorials, just drop us a line.', 'saykoai' ); ?>
						</p>
						<a class="saykoai-help-card__link" href="<?php echo esc_url( $support_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Submit a Ticket', 'saykoai' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

new SaykoAI_Theme_Admin_Page();
