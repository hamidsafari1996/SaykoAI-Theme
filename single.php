<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package SaykoAI
 */
get_header(); ?>

	<?php 
	$saykoai_layout_classes = saykoai_get_single_post_classes();
	$saykoai_has_sidebar = saykoai_single_post_has_sidebar();
	$saykoai_layout = saykoai_get_single_post_layout();
	$saykoai_post_id_single_main = get_queried_object_id();
	if ( $saykoai_post_id_single_main ) {
		$saykoai_layout = saykoai_normalize_layout_when_sidebar_disabled( $saykoai_layout, $saykoai_post_id_single_main );
	}
	?>
	
	<div class="single-post-wrapper <?php echo esc_attr(implode(' ', $saykoai_layout_classes)); ?>" data-layout="<?php echo esc_attr($saykoai_layout); ?>">
		
		<main id="sa-main-content" class="site-main sa-site-main content-area <?php echo esc_attr( $saykoai_has_sidebar ? 'has-sidebar' : 'no-sidebar' ); ?>" tabindex="-1">
			<?php if ( $saykoai_has_sidebar ) : ?>
				<div class="sa-single-post-row">
					<?php if ( 'left-sidebar' === $saykoai_layout ) : ?>
						<?php saykoai_sidebar(); ?>
					<?php endif; ?>
					<?php
					while ( have_posts() ) :
						the_post();

						if ( function_exists( 'saykoai_single_post_layout' ) ) {
							saykoai_single_post_layout();
						} else {
							get_template_part( 'template-parts/content', get_post_type() );
						}

					endwhile;
					?>
					<?php if ( 'right-sidebar' === $saykoai_layout ) : ?>
						<?php saykoai_sidebar(); ?>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<?php
				while ( have_posts() ) :
					the_post();

					if ( function_exists( 'saykoai_single_post_layout' ) ) {
						saykoai_single_post_layout();
					} else {
						get_template_part( 'template-parts/content', get_post_type() );
					}

				endwhile;
				?>
			<?php endif; ?>
		</main><!-- #main -->
	</div>

<?php
get_footer();