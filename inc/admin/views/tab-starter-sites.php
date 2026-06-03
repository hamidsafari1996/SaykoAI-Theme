<?php
/**
 * Starter Sites tab content.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demos     = SaykoAI_Starter_API::get_catalog();
$api_url   = SaykoAI_Starter_API::get_api_url();
$has_error = is_wp_error( $demos );
$error_msg = $has_error ? $demos->get_error_message() : '';
$demos     = $has_error ? array() : $demos;

$placeholder = get_theme_file_uri( '/assets/images/demo-placeholder.svg' );
if ( ! file_exists( get_parent_theme_file_path( '/assets/images/demo-placeholder.svg' ) ) ) {
	$placeholder = includes_url( 'images/media/default.png' );
}

$starter_btn_primary   = 'inline-flex items-center justify-center rounded-sm px-4 py-2 text-sm font-medium bg-saykoai-green text-white hover:bg-saykoai-dark-green transition-colors cursor-pointer border-0';
$starter_btn_secondary = 'inline-flex items-center justify-center rounded-sm px-4 py-2 text-sm font-medium bg-white text-saykoai-dark-gray-2 border border-gray-200 hover:bg-gray-50 transition-colors cursor-pointer';
$starter_checkbox      = 'flex items-start gap-2.5 p-3 border border-gray-200 rounded-md cursor-pointer';
$starter_checkbox_span = 'flex flex-col gap-1 text-sm text-gray-700';
?>

<div class="max-w-6xl mx-auto py-8 px-6 border-x-[.5px] border-stone-300">
	<div class="flex items-center justify-between mb-8">
		<div>
			<h2 class="text-xl font-semibold text-gray-900"><?php esc_html_e( 'Starter Sites', 'saykoai' ); ?></h2>
			<p class="text-gray-600 text-sm mt-1">
				<?php esc_html_e( 'Import a pre-built demo site in a few clicks.', 'saykoai' ); ?>
			</p>
		</div>
		<button type="button" id="saykoai-starter-refresh" class="<?php echo esc_attr( $starter_btn_secondary ); ?>">
			<?php esc_html_e( 'Refresh', 'saykoai' ); ?>
		</button>
	</div>

	<?php if ( $has_error ) : ?>
		<div class="bg-red-50 border border-red-200 rounded-lg p-6 text-red-800">
			<p><?php echo esc_html( $error_msg ); ?></p>
			<p class="text-sm mt-2">
				<?php
				printf(
					/* translators: %s: API base URL */
					esc_html__( 'Could not reach the demo catalog at %s. Make sure the reference site is running and demo-transfer-host is active.', 'saykoai' ),
					esc_html( $api_url )
				);
				?>
			</p>
		</div>
	<?php elseif ( empty( $demos ) ) : ?>
		<div class="bg-white border border-gray-200 rounded-lg p-6 text-gray-600">
			<p><?php esc_html_e( 'No starter sites are available yet.', 'saykoai' ); ?></p>
		</div>
	<?php else : ?>
		<ul class="grid grid-cols-[repeat(auto-fill,minmax(280px,1fr))] gap-6 list-none m-0 p-0" id="saykoai-starter-grid">
			<?php foreach ( $demos as $demo ) :
				$demo    = SaykoAI_Starter_API::normalize_demo_for_display( $demo );
				$slug    = $demo['slug'];
				$name    = $demo['name'];
				$thumb   = $demo['screenshot'] ? $demo['screenshot'] : $placeholder;
				$preview = $demo['preview_url'] ? $demo['preview_url'] : $demo['demo_url'];
				$plugins     = wp_json_encode( $demo['plugins'] );
				$is_installed = SaykoAI_Starter_Demo_Session::is_demo_installed( $slug );
				?>
				<li class="saykoai-starter-card group bg-white border border-gray-200 rounded-lg overflow-hidden transition-shadow hover:shadow-lg" data-slug="<?php echo esc_attr( $slug ); ?>" data-name="<?php echo esc_attr( $name ); ?>" data-plugins="<?php echo esc_attr( $plugins ); ?>" data-preview="<?php echo esc_url( $preview ); ?>" data-installed="<?php echo esc_attr( $is_installed ? '1' : '0' ); ?>">
					<div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
						<img class="w-full h-full object-cover block" src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" />
						<div class="absolute inset-0 flex items-center justify-center gap-3 bg-slate-900/55 opacity-0 transition-opacity group-hover:opacity-100">
							<?php if ( $preview ) : ?>
								<a href="<?php echo esc_url( $preview ); ?>" class="<?php echo esc_attr( $starter_btn_secondary ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Preview', 'saykoai' ); ?>
								</a>
							<?php endif; ?>
							<button type="button" class="saykoai-starter-open-import <?php echo esc_attr( $starter_btn_primary ); ?>">
								<?php echo esc_html( $is_installed ? __( 'Modify', 'saykoai' ) : __( 'Import', 'saykoai' ) ); ?>
							</button>
						</div>
					</div>
					<h3 class="text-[15px] font-semibold mx-4 mt-3 mb-2 text-gray-900"><?php echo esc_html( $name ); ?></h3>
					<?php if ( ! empty( $demo['tags'] ) ) : ?>
						<div class="flex flex-wrap gap-1.5 px-4 pb-4">
							<?php foreach ( array_slice( $demo['tags'], 0, 3 ) as $tag ) : ?>
								<span class="inline-flex items-center rounded-md bg-saykoai-green/10 px-2 py-1 text-xs font-medium text-saykoai-dark-gray ring-1 ring-inset ring-saykoai-green/20"><?php echo esc_html( $tag ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>

<div id="saykoai-starter-modal" class="fixed inset-0 z-[100000] hidden items-center justify-center" aria-hidden="true">
	<div class="saykoai-starter-modal-backdrop absolute inset-0 bg-slate-900/60"></div>
	<div class="relative w-full max-w-[560px] max-h-[calc(100vh-48px)] mx-4 bg-white rounded-lg shadow-2xl flex flex-col overflow-hidden" role="dialog" aria-modal="true" aria-labelledby="saykoai-starter-modal-title">
		<button type="button" class="saykoai-starter-modal-close absolute top-3 right-3 z-[2] w-8 h-8 border-0 bg-transparent text-2xl leading-none text-gray-400 hover:text-gray-700 cursor-pointer" aria-label="<?php esc_attr_e( 'Close', 'saykoai' ); ?>">&times;</button>

		<div class="px-8 pt-10 pb-6 overflow-y-auto text-center">
			<div class="saykoai-starter-step" data-step="content">
				<div class="flex items-center justify-center">
					<svg width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><rect x="2.5" y="14" width="35" height="3" rx="1.5" fill="#0c7ab3"/><rect x="5" y="7" width="30" height="3" rx="1.5" fill="#3497d3"/><rect x="7.5" width="25" height="3" rx="1.5" fill="#44acdf"/><path d="M25,22.67a5,5,0,0,1-10,0H0V36a3.33,3.33,0,0,0,3.33,3.33H36.67A3.33,3.33,0,0,0,40,36V22.67Z" fill="#bdc8d7"/></svg>
				</div>
				<h2 id="saykoai-starter-modal-title" class="text-[22px] font-semibold my-4 mb-2 text-gray-900"><?php esc_html_e( 'Import Content', 'saykoai' ); ?></h2>
				<p class="text-gray-500 text-sm leading-relaxed mb-6"><?php esc_html_e( 'Choose what to import from this starter site.', 'saykoai' ); ?></p>
				<div class="text-left flex flex-col gap-3">
					<label class="<?php echo esc_attr( $starter_checkbox ); ?>">
						<input class="mt-0.5 rounded border-gray-300 text-saykoai-green focus:ring-saykoai-green" type="checkbox" name="import_content" checked />
						<span class="<?php echo esc_attr( $starter_checkbox_span ); ?>"><?php esc_html_e( 'Import content', 'saykoai' ); ?></span>
					</label>
					<label class="<?php echo esc_attr( $starter_checkbox ); ?>">
						<input class="mt-0.5 rounded border-gray-300 text-saykoai-green focus:ring-saykoai-green" type="checkbox" name="import_settings" checked />
						<span class="<?php echo esc_attr( $starter_checkbox_span ); ?>"><?php esc_html_e( 'Import settings', 'saykoai' ); ?></span>
					</label>
					<label class="<?php echo esc_attr( $starter_checkbox ); ?> border-blue-200 bg-blue-50">
						<input class="mt-0.5 rounded border-gray-300 text-saykoai-green focus:ring-saykoai-green" type="checkbox" name="cleanup" checked />
						<span class="<?php echo esc_attr( $starter_checkbox_span ); ?>">
							<strong><?php esc_html_e( 'Cleanup previous settings and content', 'saykoai' ); ?></strong>
							<em class="not-italic text-xs text-gray-400"><?php esc_html_e( 'Remove previously imported content before installing this demo.', 'saykoai' ); ?></em>
						</span>
					</label>
				</div>
			</div>

			<div class="saykoai-starter-step hidden" data-step="plugins">
				<div class="flex items-center justify-center">
					<svg width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><path fill="#0C7AB3" d="M20,0v7.6c0,0.3-0.2,0.5-0.5,0.5h-1.5c-0.5-0.7-1.3-1.1-2.1-1.1c-1.5,0-2.6,1.2-2.6,2.6c0,1.5,1.2,2.6,2.6,2.6c0.8,0,1.6-0.4,2.1-1.1h1.5c0.3,0,0.5,0.2,0.5,0.5V20h8.1v-0.8c-0.8-0.7-1.3-1.7-1.3-2.8c0-2,1.7-3.7,3.7-3.7c2,0,3.7,1.7,3.7,3.7c0,1.1-0.5,2.1-1.3,2.8V20H40C40,9,31,0,20,0z"/><path fill="#3497D3" d="M20,40v-7.6c0-0.3,0.2-0.5,0.5-0.5h1.5c0.5,0.7,1.3,1.1,2.1,1.1c1.5,0,2.6-1.2,2.6-2.6c0-1.5-1.2-2.6-2.6-2.6c-0.8,0-1.6,0.4-2.1,1.1h-1.5c-0.3,0-0.5-0.2-0.5-0.5V20h-8.1v0.8c0.8,0.7,1.3,1.7,1.3,2.8c0,2-1.7,3.7-3.7,3.7c-2,0-3.7-1.7-3.7-3.7c0-1.1,0.5-2.1,1.3-2.8V20H0C0,31,9,40,20,40z"/></svg>
				</div>
				<h2 class="text-[22px] font-semibold my-4 mb-2 text-gray-900"><?php esc_html_e( 'Install & Activate Plugins', 'saykoai' ); ?></h2>
				<p class="text-gray-500 text-sm leading-relaxed mb-6"><?php esc_html_e( 'Select the plugins you want to install for this starter site.', 'saykoai' ); ?></p>
				<div class="text-left flex flex-col gap-3" id="saykoai-starter-plugins-list"></div>
			</div>

			<div class="saykoai-starter-step hidden" data-step="progress">
				<div class="flex items-center justify-center">
					<svg class="animate-spin" width="50" height="50" viewBox="0 0 50 50" aria-hidden="true"><path d="M47,38.8c0.3-1,0.5-2,0.5-3.1c0-1.1-0.2-2.1-0.5-3.1l0.2-0.1l1.8-1.7l-1.8-3.1l-2.3,0.7l-0.2,0.1c-1.4-1.5-3.3-2.7-5.4-3.1V25l-0.6-2.4h-3.5L34.5,25v0.3c-2.1,0.5-4,1.6-5.4,3.1l-0.2-0.1l-2.3-0.7l-1.8,3.1l1.7,1.7l0.2,0.1c-0.3,1-0.5,2-0.5,3.1c0,1.1,0.2,2.1,0.5,3.1l-0.2,0.1l-1.8,1.7l1.8,3.1l2.3-0.7l0.2-0.1c1.4,1.5,3.3,2.7,5.4,3.1v0.3l0.6,2.4h3.5l0.6-2.4V46c2.1-0.5,4-1.6,5.4-3.1l0.2,0.1l2.3,0.7l1.8-3.1l-1.7-1.7L47,38.8z M36.9,41.5c-3.3,0-5.9-2.6-5.9-5.9s2.6-5.9,5.9-5.9s5.9,2.6,5.9,5.9S40.1,41.5,36.9,41.5z" fill="#3497D3"/></svg>
				</div>
				<h2 class="text-[22px] font-semibold my-4 mb-2 text-gray-900"><?php esc_html_e( 'Installing…', 'saykoai' ); ?></h2>
				<p class="text-gray-500 text-sm leading-relaxed mb-6" id="saykoai-starter-progress-desc"><?php esc_html_e( 'Please be patient and do not refresh this page.', 'saykoai' ); ?></p>
				<div class="flex justify-between text-[13px] text-gray-700 mb-2">
					<span id="saykoai-starter-progress-label"><?php esc_html_e( 'Preparing…', 'saykoai' ); ?></span>
					<span id="saykoai-starter-progress-percent">0%</span>
				</div>
				<div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
					<div id="saykoai-starter-progress-fill" class="h-full w-0 bg-gradient-to-r from-saykoai-green to-saykoai-dark-green rounded-full transition-[width] duration-300 ease-in-out"></div>
				</div>
			</div>

			<div class="saykoai-starter-step saykoai-starter-step-complete hidden" data-step="complete">
				<div class="w-14 h-14 rounded-full inline-flex items-center justify-center text-[28px] font-bold mx-auto bg-green-100 text-green-600">✓</div>
				<h2 class="text-[22px] font-semibold my-4 mb-2 text-gray-900"><?php esc_html_e( 'Import Complete!', 'saykoai' ); ?></h2>
				<p class="text-gray-500 text-sm leading-relaxed mb-6"><?php esc_html_e( 'Your starter site has been imported successfully.', 'saykoai' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $starter_btn_primary ); ?>" target="_blank"><?php esc_html_e( 'View Site', 'saykoai' ); ?></a>
			</div>

			<div class="saykoai-starter-step saykoai-starter-step-error hidden" data-step="error">
				<div class="w-14 h-14 rounded-full inline-flex items-center justify-center text-[28px] font-bold mx-auto bg-red-100 text-red-600">!</div>
				<h2 class="text-[22px] font-semibold my-4 mb-2 text-gray-900"><?php esc_html_e( 'Import Failed', 'saykoai' ); ?></h2>
				<p class="text-gray-500 text-sm leading-relaxed mb-6" id="saykoai-starter-error-message"></p>
				<button type="button" class="<?php echo esc_attr( $starter_btn_primary ); ?>" id="saykoai-starter-retry"><?php esc_html_e( 'Try Again', 'saykoai' ); ?></button>
			</div>
		</div>

		<div class="saykoai-starter-modal-footer flex items-center justify-between px-6 py-4 border-t border-gray-200 bg-gray-50">
			<div class="saykoai-starter-steps-indicator flex gap-2">
				<span class="w-2 h-2 rounded-full bg-saykoai-green" data-step-index="0"></span>
				<span class="w-2 h-2 rounded-full bg-gray-300" data-step-index="1"></span>
				<span class="w-2 h-2 rounded-full bg-gray-300" data-step-index="2"></span>
			</div>
			<div class="flex gap-2">
				<button type="button" class="<?php echo esc_attr( $starter_btn_secondary ); ?>" id="saykoai-starter-back"><?php esc_html_e( 'Back', 'saykoai' ); ?></button>
				<button type="button" class="<?php echo esc_attr( $starter_btn_primary ); ?>" id="saykoai-starter-next"><?php esc_html_e( 'Next', 'saykoai' ); ?></button>
			</div>
		</div>
	</div>
</div>

<div id="saykoai-starter-success-modal" class="fixed inset-0 z-[100000] hidden items-center justify-center" aria-hidden="true">
	<div class="saykoai-starter-modal-backdrop absolute inset-0 bg-slate-900/60"></div>
	<div class="relative w-full max-w-[560px] max-h-[calc(100vh-48px)] mx-4 bg-white rounded-lg shadow-2xl flex flex-col overflow-hidden" role="dialog" aria-modal="true" aria-labelledby="saykoai-starter-success-title">
		<button type="button" class="saykoai-starter-modal-close absolute top-3 right-3 z-[2] w-8 h-8 border-0 bg-transparent text-2xl leading-none text-gray-400 hover:text-gray-700 cursor-pointer" aria-label="<?php esc_attr_e( 'Close', 'saykoai' ); ?>">&times;</button>
		<div class="px-8 pt-10 pb-6 overflow-y-auto text-center">
			<div class="w-14 h-14 rounded-full inline-flex items-center justify-center text-[28px] font-bold mx-auto bg-green-100 text-green-600">✓</div>
			<h2 id="saykoai-starter-success-title" class="text-[22px] font-semibold my-4 mb-2 text-gray-900"><?php esc_html_e( 'Import Complete!', 'saykoai' ); ?></h2>
			<p class="text-gray-500 text-sm leading-relaxed mb-6"><?php esc_html_e( 'Your starter site has been imported successfully.', 'saykoai' ); ?></p>
			<div class="flex flex-wrap gap-3 justify-center">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $starter_btn_primary ); ?>">
					<?php esc_html_e( 'View Homepage', 'saykoai' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="<?php echo esc_attr( $starter_btn_secondary ); ?>">
					<?php esc_html_e( 'Customize', 'saykoai' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
