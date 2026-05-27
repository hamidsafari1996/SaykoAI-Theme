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
                /* translators: 1: Current year, 2: Theme name */
                esc_html__( 'Copyright © %1$s - WordPress Theme by %2$s', 'saykoai' ),
                $year,
                'SaykoAI'
            );
            ?>
        </div>
    </div>
</footer>