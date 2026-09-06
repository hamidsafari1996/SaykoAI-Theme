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
         <div class="site-info">
             <?php
             printf(
                 /* translators: 1: Current year, 2: Theme name with link */
                 wp_kses(
                     __( '© %1$s SaykoAI WordPress Theme. Powered by WordPress | By %2$s', 'saykoai' ),
                     array(
                         'a' => array(
                             'href' => array(),
                             'rel'  => array(),
                         ),
                     )
                 ),
                 esc_html( $year ),
                 '<a href="' . esc_url( 'https://saykoai.site' ) . '" rel="nofollow noopener" class="site-link" target="_blank">' . esc_html__( 'SaykoAI', 'saykoai' ) . '</a>'
             );
             ?>
         </div>
     </div>
 </footer>

