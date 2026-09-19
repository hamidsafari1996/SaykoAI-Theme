<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SaykoAI
 */

if ( post_password_required() ) {
	return;
}

$saykoai_comment_count   = (int) get_comments_number();
$area_classes            = trim( 'comments-area is-layout-constrained ' . saykoai_get_comments_area_class_string() );
$saykoai_fields_below    = ( 'below' === saykoai_get_comments_form_layout() );

/**
 * Output the comment list (and related navigation / closed notice).
 */
$saykoai_render_comment_list = static function () {
	if ( ! have_comments() ) {
		return;
	}

	the_comments_navigation();
	?>
	<ol class="comment-list">
		<?php
		$list_args = array(
			'style'       => 'ol',
			'short_ping'  => true,
			'avatar_size' => saykoai_get_comments_avatar_size(),
		);

		if ( current_theme_supports( 'html5', 'comment-list' ) ) {
			$list_args['callback'] = 'saykoai_html5_comment_callback';
		}

		wp_list_comments( $list_args );
		?>
	</ol>
	<?php
	the_comments_navigation();

	if ( ! comments_open() ) :
		?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'saykoai' ); ?></p>
		<?php
	endif;
};

/**
 * Output the comment form block.
 */
$saykoai_render_comment_form = static function () {
	comment_form();
};
?>

<div id="comments" class="<?php echo esc_attr( $area_classes ); ?>">

	<h2 class="comments-count">
		<?php
		if ( 0 === $saykoai_comment_count ) {
			esc_html_e( '0 comments', 'saykoai' );
		} elseif ( 1 === $saykoai_comment_count ) {
			esc_html_e( '1 comment', 'saykoai' );
		} else {
			printf(
				/* translators: %s: comment count number. */
				esc_html( _n( '%s comment', '%s comments', $saykoai_comment_count, 'saykoai' ) ),
				esc_html( number_format_i18n( $saykoai_comment_count ) )
			);
		}
		?>
	</h2>

	<?php
	if ( $saykoai_fields_below ) {
		$saykoai_render_comment_form();
		$saykoai_render_comment_list();
	} else {
		$saykoai_render_comment_list();
		$saykoai_render_comment_form();
	}
	?>

</div>