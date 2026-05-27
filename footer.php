<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package SaykoAI
 */

?>

</div><!-- #page -->
<?php saykoai_footer(); ?>

<?php
// Scroll to Top Button
if (get_theme_mod('enable_scroll_to_top', true)) {
    $icon_data = get_theme_mod('scroll_to_top_icon', '');
    $selected_icon = 'arrow_up';
    if ($icon_data) {
        $icon_array = is_array($icon_data) ? $icon_data : json_decode($icon_data, true);
        if ($icon_array && isset($icon_array['selected'])) {
            $selected_icon = $icon_array['selected'];
        }
    }
    ?>
    <button id="scroll-to-top" class="scroll-to-top" aria-label="<?php esc_attr_e('Back to top', 'saykoai'); ?>">
        <svg class="scroll-to-top-icon" width="100%" height="100%" viewBox="0 0 100 70" fill="currentColor">
            <?php
            $icon_paths = array(
                'arrow_up' => '<path d="M50,22.5l-0.8,0.7L38.6,33.9l1.5,1.5l8.8-8.8v20.9h2.1V26.6l8.8,8.8l1.5-1.5L50.8,23.2L50,22.5z"></path>',
                'chevron_up' => '<path d="M60.2,34.2C59.9,34.8,59.5,35,59,35h-4.6c0,0-0.8,10.9-1.1,11.4c-0.5,0.6-1.9,1.1-3.3,1.1c-1.2,0-2.9-0.4-3.4-1.1c-0.4-0.5-1-11.4-1-11.4H41c-0.5,0-0.9-0.2-1.2-0.8c-0.1-0.5-0.1-1,0.1-1.4c3.5-5.1,9-10,9.3-10.1c0.2-0.1,0.6-0.2,0.9-0.2s0.6,0.1,0.8,0.2c0.2,0.1,5.7,4.9,9.2,10.1C60.3,33.4,60.4,33.9,60.2,34.2z"></path>',
                'caret_up' => '<path d="M50,21c0,0-6.2,4.1-6.2,13.5c0,0.2,0,0.3,0,0.5c-1.1,0.9-3.1,2.7-3.1,4.2c0,1.9,1.9,5.7,1.9,5.7l3.4-4.3l0.9,2.2h6.2l0.9-2.2l3.4,4.3c0,0,1.9-3.8,1.9-5.7c0-1.5-2.1-3.4-3.1-4.2c0-0.2,0-0.3,0-0.5C56.2,25.1,50,21,50,21zM50,28.3c1.1,0,2.1,0.9,2.1,2.1s-0.9,2.1-2.1,2.1s-2.1-0.9-2.1-2.1S48.9,28.3,50,28.3zM47.3,43.8c-0.3,0.3-0.4,0.7-0.4,1.2c0,2,3.1,4,3.1,4s3.1-2,3.1-4c0-0.4-0.2-0.8-0.4-1.2h-0.9c0,0.1,0.1,0.2,0.1,0.2c0,1.4-1.9,2.1-1.9,2.1s-1.9-0.7-1.9-2.1c0-0.1,0-0.2,0.1-0.2H47.3z"></path>',
                'angle_up' => '<path d="M43.1 39.7l6.9-6.9 6.9 6.9c.5.6 1.1.6 1.6 0s.5-1.1 0-1.7l-7.8-7.8c-.2-.2-.5-.4-.8-.4s-.6.1-.8.4L41.4 38c-.5.5-.5 1.1 0 1.7.6.6 1.1.6 1.7 0z"></path>',
                'double_up' => '<path d="M41.9 41.7h16.2c.2 0 .3 0 .5-.1.1-.1.3-.2.3-.3.1-.2.1-.3.1-.5s-.1-.3-.2-.5l-8.1-11.7c-.2-.2-.4-.4-.7-.4s-.6.1-.7.4l-8.1 11.7c-.1.1-.2.3-.2.5s0 .3.1.5c.1.1.2.3.3.3.2.1.3.1.5.1zm8.1-11l6.4 9.2H43.6l6.4-9.2z"></path>',
                'triangle_up' => '<path d="M41.9 41.7h16.2c.2 0 .3 0 .5-.1.1-.1.3-.2.3-.3.1-.2.1-.3.1-.5s-.1-.3-.2-.5l-8.1-11.7c-.2-.2-.4-.4-.7-.4s-.6.1-.7.4l-8.1 11.7c-.1.1-.2.3-.2.5s0 .3.1.5c.1.1.2.3.3.3.2.1.3.1.5.1z"></path>'
            );
            
            $default_path = $icon_paths['arrow_up'];
            $selected_path = isset($icon_paths[$selected_icon]) ? $icon_paths[$selected_icon] : $default_path;
            echo wp_kses( $selected_path, array( 'path' => array( 'd' => array() ) ) );
            ?>
        </svg>
    </button>
    <?php
}
?>
<?php wp_footer(); ?>

</body>
</html>
