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
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-logo">
                    <?php bloginfo( 'name' ); ?>
                </a>
            </div>
            <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'saykoai' ); ?>">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Menu', 'saykoai' ); ?></button>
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
            </nav><!-- #site-navigation -->
        </div>
    </div>
</header><!-- #sa-masthead -->
