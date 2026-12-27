<?php
/**
 * Default Header Template
 *
 * Simple header: site name (logo) on the left, menu on the right.
 *
 * @package SaykoAI
 */
$header_effect = get_theme_mod( 'header_effects', 'default' );
$header_sticky = get_theme_mod( 'header_sticky_enabled', false );
?>
<header id="sa-masthead" class="site-header sa-site-header sa-header-default"
    data-effect="<?php echo esc_attr( $header_effect ); ?>"
    <?php if ( $header_sticky ) : ?>data-sticky="true"<?php endif; ?>>
    <div class="sa-container">
        <div class="sa-header-inner">
            <div class="sa-header-brand">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-logo">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                <?php endif; ?>
            </div>
            <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'saykoai' ); ?>">
                <button class="menu-toggle" aria-controls="primary-menu-panel" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'saykoai' ); ?>">
                    <span class="menu-toggle-bar" aria-hidden="true"></span>
                    <span class="menu-toggle-bar" aria-hidden="true"></span>
                </button>
                <div class="menu-overlay" hidden></div>
                <div id="primary-menu-panel" class="menu-panel">
                    <button type="button" class="menu-close" aria-label="<?php esc_attr_e( 'Close menu', 'saykoai' ); ?>">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'menu-1',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'primary-menu',
                            'container'      => false,
                            'fallback_cb'    => 'saykoai_default_menu',
                        )
                    );
                    ?>
                </div>
            </nav><!-- #site-navigation -->
        </div>
    </div>
</header><!-- #sa-masthead -->
