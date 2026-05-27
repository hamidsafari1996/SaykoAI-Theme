<?php
/**
 * Extensions: Custom Fonts section
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$custom_fonts = class_exists( 'SaykoAI_Custom_Fonts' ) ? SaykoAI_Custom_Fonts::get_fonts() : array();
?>
<!-- Custom Fonts Section -->
<div class="bg-white p-6">
	<h3 class="text-lg font-semibold text-gray-900 mb-1"><?php esc_html_e( 'Custom Fonts', 'saykoai' ); ?></h3>
	<p class="text-gray-600 text-sm mb-6"><?php esc_html_e( 'Upload your own font files to use in the Customizer. WOFF2 is required; WOFF and TTF are optional fallbacks for broader browser support.', 'saykoai' ); ?></p>

	<!-- Add Font Form -->
	<div class="border border-gray-200 rounded-lg p-5 mb-6 bg-gray-50">
		<h4 class="text-sm font-medium text-gray-700 mb-4"><?php esc_html_e( 'Add Font', 'saykoai' ); ?></h4>
		<form id="saykoai-add-custom-font" class="space-y-4">
			<div>
				<label for="saykoai-font-family" class="block text-sm font-medium text-gray-700 mb-1"><?php esc_html_e( 'Font Family Name', 'saykoai' ); ?></label>
				<input type="text" id="saykoai-font-family" name="family" required class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="<?php esc_attr_e( 'e.g., My Brand Font', 'saykoai' ); ?>" />
			</div>
			<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
				<div>
					<label for="saykoai-font-file" class="block text-sm font-medium text-gray-700 mb-1"><?php esc_html_e( 'WOFF2 (required)', 'saykoai' ); ?></label>
					<input type="file" id="saykoai-font-file" name="file" accept=".woff2" required class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-saykoai-green hover:file:bg-blue-100" />
				</div>
				<div>
					<label for="saykoai-font-woff" class="block text-sm font-medium text-gray-700 mb-1"><?php esc_html_e( 'WOFF (optional)', 'saykoai' ); ?></label>
					<input type="file" id="saykoai-font-woff" name="file_woff" accept=".woff" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100" />
				</div>
				<div>
					<label for="saykoai-font-ttf" class="block text-sm font-medium text-gray-700 mb-1"><?php esc_html_e( 'TTF (optional)', 'saykoai' ); ?></label>
					<input type="file" id="saykoai-font-ttf" name="file_ttf" accept=".ttf" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100" />
				</div>
			</div>
			<div class="flex items-center gap-2">
				<label class="flex items-center gap-2 cursor-pointer">
					<input type="checkbox" id="saykoai-font-preload" name="preload" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
					<span class="text-sm font-medium text-gray-700"><?php esc_html_e( 'Preload font', 'saykoai' ); ?></span>
				</label>
			</div>
			<button type="submit" class="inline-flex items-center px-4 py-2 bg-saykoai-green text-white text-sm font-medium rounded-0 hover:bg-saykoai-dark-green transition-colors">
				<?php esc_html_e( 'Add Font', 'saykoai' ); ?>
			</button>
		</form>
		<div id="saykoai-font-message" class="mt-3 text-sm hidden"></div>
	</div>

	<!-- Custom Fonts List -->
	<div class="border border-gray-200 rounded-lg overflow-hidden">
		<div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
			<h4 class="text-sm font-medium text-gray-700"><?php esc_html_e( 'Uploaded Fonts', 'saykoai' ); ?></h4>
		</div>
		<div id="saykoai-custom-fonts-list" class="divide-y divide-gray-200">
			<?php if ( empty( $custom_fonts ) ) : ?>
				<div class="px-4 py-8 text-center text-gray-500 text-sm"><?php esc_html_e( 'No custom fonts yet. Add one above.', 'saykoai' ); ?></div>
			<?php else : ?>
				<?php foreach ( $custom_fonts as $id => $font ) : ?>
					<div class="saykoai-font-row flex items-center justify-between px-4 py-3 hover:bg-gray-50" data-id="<?php echo esc_attr( $id ); ?>">
						<div class="flex-1 min-w-0">
							<span class="font-medium text-gray-900"><?php echo esc_html( $font['family'] ); ?></span>
						</div>
						<div class="flex items-center gap-4">
							<label class="flex items-center gap-2 cursor-pointer">
								<input type="checkbox" class="saykoai-toggle-preload rounded border-gray-300 text-blue-600 focus:ring-blue-500" <?php checked( ! empty( $font['preload'] ) ); ?> data-id="<?php echo esc_attr( $id ); ?>" />
								<span class="text-sm text-gray-600"><?php esc_html_e( 'Preload', 'saykoai' ); ?></span>
							</label>
							<button type="button" class="saykoai-delete-font text-red-600 hover:text-red-800 text-sm font-medium" data-id="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Delete', 'saykoai' ); ?></button>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
	<p class="text-gray-500 text-xs mt-3"><?php esc_html_e( 'Refresh the Customizer after adding or removing fonts to see them in the typography options.', 'saykoai' ); ?></p>
</div>

<div class="flex items-center border-t px-4 border-stone-300 bg-white">
	<button class="text-gray-500 hover:text-gray-900 text-sm font-medium flex items-center gap-2 border-r border-stone-300 py-4 px-4">
		<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
		</svg>
		<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
	</button>
	<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="text-gray-500 hover:text-gray-900 text-sm font-medium flex items-center gap-2 border-r border-stone-300 py-4 px-4">
		<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
		</svg>
		<?php esc_html_e( 'Customize', 'saykoai' ); ?>
	</a>
</div>
