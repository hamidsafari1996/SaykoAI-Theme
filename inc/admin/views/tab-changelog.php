<?php
/**
 * Changelog Tab Content
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Changelog data by category
$changelog_theme = array(
	'2.0.87' => array(
		'date'    => '2024-02-06',
		'changes' => array(
			'fix' => array(
				__( 'Live Search shows featured images on posts that do not have a featured image', 'saykoai' ),
				__( 'Single product gallery thumbnails require a double tap the first time the page is loaded on mobile', 'saykoai' ),
			),
		),
	),
	'2.0.86' => array(
		'date'    => '2024-01-27',
		'changes' => array(
			'improvement' => array(
				__( 'Search module - better logic for subtype in Rest API', 'saykoai' ),
			),
		),
	),
	'2.0.85' => array(
		'date'    => '2024-01-23',
		'changes' => array(
			'improvement' => array(
				__( 'Better integration with latest version of Simply Static plugin', 'saykoai' ),
				__( 'Footer logo - make sure tagline doesn\'t go outside of bounds if it\'s too long', 'saykoai' ),
				__( 'Header elements - add icon visibility option', 'saykoai' ),
				__( 'Make sure custom taxonomies can be selected for Related Posts criteria', 'saykoai' ),
				__( 'Make sure customizer reset functionality works properly in visibility option', 'saykoai' ),
				__( 'Paragraph background - change :is() pseudo selector to :where() for a lower specificity', 'saykoai' ),
				__( 'Update WooCommerce tabs.php template to the latest version', 'saykoai' ),
				__( 'WooCommerce cart and checkout blocks - make sure select fields are correctly styled', 'saykoai' ),
			),
			'fix' => array(
				__( 'Make sure color picker swatch doesn\'t go out of bounds when located in popovers', 'saykoai' ),
			),
		),
	),
);

$changelog_engine = array(
	// Add engine changelog entries here
);

$changelog_blocks = array(
	// Add blocks changelog entries here
);

// Get current theme version
$current_version = wp_get_theme()->get( 'Version' );

/**
 * Render a single changelog section
 *
 * @param array $changelog Changelog data.
 */
function saykoai_render_changelog_panel( $changelog ) {
	if ( empty( $changelog ) ) {
		echo '<p class="text-gray-500 italic">' . esc_html__( 'No entries yet.', 'saykoai' ) . '</p>';
		return;
	}
	foreach ( $changelog as $version => $data ) :
		?>
	<div class="mb-16">
		<div class="flex items-center justify-between mb-6">
			<h2 class="text-xl font-medium"><?php echo esc_html( sprintf( __( 'Version: %s', 'saykoai' ), $version ) ); ?></h2>
			<span class="text-gray-500"><?php echo esc_html( sprintf( __( 'Released on %s', 'saykoai' ), date_i18n( 'F j, Y', strtotime( $data['date'] ) ) ) ); ?></span>
		</div>

		<?php if ( ! empty( $data['changes']['fix'] ) ) : ?>
			<?php foreach ( $data['changes']['fix'] as $change ) : ?>
				<div class="flex items-start gap-3 mb-4">
					<span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-100 text-blue-800 text-xs font-medium mt-0.5 flex-shrink-0">F</span>
					<p class="text-gray-700"><?php echo esc_html( $change ); ?></p>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ( ! empty( $data['changes']['improvement'] ) ) : ?>
			<?php foreach ( $data['changes']['improvement'] as $change ) : ?>
				<div class="flex items-start gap-3 mb-4">
					<span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-yellow-100 text-yellow-800 text-xs font-medium mt-0.5 flex-shrink-0">I</span>
					<p class="text-gray-700"><?php echo esc_html( $change ); ?></p>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ( ! empty( $data['changes']['new'] ) ) : ?>
			<?php foreach ( $data['changes']['new'] as $change ) : ?>
				<div class="flex items-start gap-3 mb-4">
					<span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-green-100 text-green-800 text-xs font-medium mt-0.5 flex-shrink-0">N</span>
					<p class="text-gray-700"><?php echo esc_html( $change ); ?></p>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
		<?php
	endforeach;
}
?>

<div class="saykoai-tab-content max-w-6xl mx-auto py-8 px-5 border-x-[.5px] border-stone-300 h-full">
	<div class="flex items-center gap-4 mb-8 border-b pb-4">
		<div class="flex-grow">
			<div class="flex gap-1" role="tablist" aria-label="<?php esc_attr_e( 'Changelog categories', 'saykoai' ); ?>">
				<button type="button" role="tab" aria-selected="true" aria-controls="changelog-theme-panel" id="changelog-theme-tab" class="saykoai-changelog-tab saykoai-changelog-tab-active pr-2 font-medium text-xs transition-colors cursor-pointer">
					<?php esc_html_e( 'Theme', 'saykoai' ); ?>
				</button>
				<button type="button" role="tab" aria-selected="false" aria-controls="changelog-engine-panel" id="changelog-engine-tab" class="saykoai-changelog-tab pr-2 font-medium text-xs transition-colors cursor-pointer text-gray-600 hover:text-gray-800">
					<?php esc_html_e( 'Engine', 'saykoai' ); ?>
				</button>
				<button type="button" role="tab" aria-selected="false" aria-controls="changelog-blocks-panel" id="changelog-blocks-tab" class="saykoai-changelog-tab pr-2 font-medium text-xs transition-colors cursor-pointer text-gray-600 hover:text-gray-800">
					<?php esc_html_e( 'Blocks', 'saykoai' ); ?>
				</button>
			</div>
		</div>
		<div class="flex gap-2">
			<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
				<span class="mr-1">N</span>
				<?php esc_html_e( 'New', 'saykoai' ); ?>
			</span>
			<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
				<span class="mr-1">F</span>
				<?php esc_html_e( 'Fix', 'saykoai' ); ?>
			</span>
			<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
				<span class="mr-1">I</span>
				<?php esc_html_e( 'Improvement', 'saykoai' ); ?>
			</span>
		</div>
	</div>

	<div id="changelog-theme-panel" role="tabpanel" aria-labelledby="changelog-theme-tab" class="saykoai-changelog-panel">
		<?php saykoai_render_changelog_panel( $changelog_theme ); ?>
	</div>

	<div id="changelog-engine-panel" role="tabpanel" aria-labelledby="changelog-engine-tab" class="saykoai-changelog-panel hidden">
		<?php saykoai_render_changelog_panel( $changelog_engine ); ?>
	</div>

	<div id="changelog-blocks-panel" role="tabpanel" aria-labelledby="changelog-blocks-tab" class="saykoai-changelog-panel hidden">
		<?php saykoai_render_changelog_panel( $changelog_blocks ); ?>
	</div>
</div>
