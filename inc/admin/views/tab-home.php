<?php
/**
 * Home Tab Content - Blocksy Style Design
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="max-w-6xl mx-auto py-8 px-6 border-x-[.5px] border-stone-300">

	<!-- Main Content Grid -->
	<div class="grid grid-cols-1 lg:grid-cols-1">
		<!-- Left Column - Customizer Shortcuts -->
		<div class="lg:col-span-3 pb-4">
			<h2 class="text-xl font-semibold text-gray-900 mb-6"><?php esc_html_e( 'Customizer Shortcuts', 'saykoai' ); ?></h2>
			
			<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
				<!-- Color Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Color Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Manage the colour palette, as well as setting colours for different elements of the website.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=colors' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Typography Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Typography Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Set the footer type, number of columns, spacing and colors.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=typography' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Header Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Header Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Configure the header to your liking with an easy to use drag and drop builder.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=header_panel' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Footer Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Footer Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Arrange your footer in a way that actually makes sense with our drag and drop builder.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=footer_panel' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Blog Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Blog Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Adjust your blog roll options in a single place and make it stand out in the crowd.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=blog_options' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Posts Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Posts Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Set the footer type, number of columns, spacing and colors.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=single_post' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Page Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Page Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Set the page container width, spacing, sidebar and more.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=page_options' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>

				<!-- Sidebar Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'Sidebar Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Change the sidebar behaviour and style with a nice set of options that come in handy.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=sidebar_options' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>
				<!-- LLM Options -->
				<div class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
					<h3 class="text-lg font-semibold text-gray-900 mb-3"><?php esc_html_e( 'LLM Options', 'saykoai' ); ?></h3>
					<p class="text-gray-600 text-sm mb-4 leading-relaxed">
						<?php esc_html_e( 'Change the LLM behaviour and style with a nice set of options that come in handy.', 'saykoai' ); ?>
					</p>
					<div class="flex gap-3">
						<a href="#" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-book-alt text-base mr-1"></span>
							<?php esc_html_e( 'Documentation', 'saykoai' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=sidebar_options' ) ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-primary-600 transition-colors">
							<span class="dashicons dashicons-admin-customizer text-base mr-1"></span>
							<?php esc_html_e( 'Customize', 'saykoai' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>

		<!-- Right Column - Help and Support -->
		<div class="space-y-8 bg-white rounded-sm border border-gray-200 p-6 w-full">
			<!-- Need help or advice? -->
			<div>
				<h3 class="text-lg font-semibold text-gray-900 mb-6"><?php esc_html_e( 'Need help or advice?', 'saykoai' ); ?></h3>
				<!-- Video Tutorials -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white font-bold mr-4 flex-shrink-0">
                                ▶
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 mb-2"><?php esc_html_e( 'Video Tutorials', 'saykoai' ); ?></h4>
                                <p class="text-gray-600 text-sm mb-4">
                                    <?php esc_html_e( 'Learn how to do just about anything within SaykoAI by following our byte-sized video tutorials.', 'saykoai' ); ?>
                                </p>
                                <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium" target="_blank">
                                    <?php esc_html_e( 'Watch Tutorials', 'saykoai' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Knowledge Base -->
                    <div class="p-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold mr-4 flex-shrink-0">
                                ?
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 mb-2"><?php esc_html_e( 'Knowledge Base', 'saykoai' ); ?></h4>
                                <p class="text-gray-600 text-sm mb-4">
                                    <?php esc_html_e( 'Dive in deeper with our documentation and learn advanced tips and tricks about SaykoAI and its components.', 'saykoai' ); ?>
                                </p>
                                <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium" target="_blank">
                                    <?php esc_html_e( 'View Documentation', 'saykoai' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Support -->
                    <div class="p-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center text-white font-bold mr-4 flex-shrink-0">
                                ⚙
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 mb-2"><?php esc_html_e( 'Support', 'saykoai' ); ?></h4>
                                <p class="text-gray-600 text-sm mb-4">
                                    <?php esc_html_e( 'If your questions that have not been answered by our documentation or video tutorials, just drop us a line.', 'saykoai' ); ?>
                                </p>
                                <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium" target="_blank">
                                    <?php esc_html_e( 'Submit a Ticket', 'saykoai' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>
			    </div>
		    </div>
	    </div>
</div>
