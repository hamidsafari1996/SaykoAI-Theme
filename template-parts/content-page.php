<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SaykoAI
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

		<?php if ( saykoai_pages_show_title() || ( saykoai_pages_show_image() && has_post_thumbnail() ) ) : ?>
			<header class="entry-header is-layout-constrained">
				<?php if ( saykoai_pages_show_title() ) : ?>
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				<?php endif; ?>
				<?php if ( saykoai_pages_show_image() ) : ?>
					<?php saykoai_post_thumbnail(); ?>
				<?php endif; ?>
			</header>
		<?php endif; ?>

	<div class="entry-content is-layout-constrained">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'saykoai' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->

	<?php if ( get_edit_post_link() ) : ?>
		<div class="entry-footer is-layout-constrained">
			<?php
			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'saykoai' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</div><!-- .entry-footer -->
	<?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
