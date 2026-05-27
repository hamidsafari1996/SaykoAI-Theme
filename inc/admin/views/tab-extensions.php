<?php
/**
 * Help & Documentation Tab Content - Two Column Layout
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="max-w-6xl mx-auto py-8 border-x-[.5px] border-stone-300 h-full px-6">
	<div class="grid grid-cols-3 gap-4">
		<!-- Left Column - Navigation Tabs -->
		<div class="">
			<div class="sticky top-6">
				<div class="p-1">
					<h3 class="text-lg font-semibold text-gray-900"><?php esc_html_e( 'Extensions', 'saykoai' ); ?></h3>
				</div>
				<nav class="space-y-1 p-4">
					<button class="help-tab-btn w-full text-left px-2 py-3 text-sm font-medium rounded-sm hover:bg-neutral-200 transition-all duration-200" data-tab="extensions">
						<div class="flex items-center">
							<?php esc_html_e( 'Custom Fonts', 'saykoai' ); ?>
						</div>
					</button>
				</nav>
			</div>
		</div>

		<!-- Right Column - Content Area -->
		<div class="lg:col-span-2">

			<!-- Extensions Tab Content -->
			<div class="help-tab-content" id="extensions-content">
				<?php include get_parent_theme_file_path( '/inc/admin/views/extensions/sections/section-typography-extensions.php' ); ?>
			</div>

		</div>
	</div>
</div> 