<?php
/**
 * Default Footer Template
 *
 * @package SaykoAI
 */

 $year = gmdate( 'Y' );
 ?>
 <footer id="sa-colophon" class="site-footer sa-site-footer">
     <div class="sa-container">
         <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
         <div class="footer-widgets">
             <?php dynamic_sidebar( 'footer-1' ); ?>
         </div>
         <?php endif; ?>
         <div class="site-info">
             <?php
             printf(
                 /* translators: 1: Current year, 2: site name */
                 esc_html__( '&copy; %1$s %2$s', 'saykoai' ),
                 esc_html( $year ),
                 esc_html( get_bloginfo( 'name' ) )
             );
             echo ' | ';
             printf(
                 '<a href="%1$s" rel="nofollow noopener" class="site-link" target="_blank">%2$s</a>',
                 esc_url( 'https://saykoai.site' ),
                 esc_html__( 'SaykoAI', 'saykoai' )
             );
             ?>
         </div>
     </div>
 </footer>

