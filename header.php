<?php
/**
 * The header for MotorDZ.
 *
 * Outputs the <head>, opening <body>, the fixed navigation bar (logo, menu,
 * search trigger, cart), the mobile menu panel and the search overlay.
 *
 * @package MotorDZ
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="profile" href="https://gmpg.org/xfn/11">
        <?php wp_head(); ?>
        <script>
        // Apply saved theme before paint to prevent flash of wrong theme.
        (function() {
                try {
                        var saved = localStorage.getItem('motordz-theme');
                        if (!saved) {
                                saved = '<?php echo esc_js( get_theme_mod( 'motordz_default_theme', 'dark' ) ); ?>';
                        }
                        document.documentElement.setAttribute('data-theme', saved);
                } catch (e) {
                        document.documentElement.setAttribute('data-theme', 'dark');
                }
        })();
        </script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'motordz' ); ?></a>

<header class="site-header nav-blur" id="site-header">
        <div class="md-container">
                <div class="nav-inner">

                        <div class="site-branding">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
			<img src="<?php echo esc_url( MOTORDZ_URI . '/assets/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo-img" width="260" height="84" />
		</a>
	<?php endif; ?>
</div>

                        <nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'motordz' ); ?>">
                                <?php
                                if ( has_nav_menu( 'primary' ) ) {
                                        wp_nav_menu(
                                                array(
                                                        'theme_location' => 'primary',
                                                        'container'      => false,
                                                        'items_wrap'     => '%3$s',
                                                        'walker'         => new MotorDZ_Nav_Walker(),
                                                        'depth'          => 1,
                                                )
                                        );
                                } else {
                                        motordz_default_menu();
                                }
                                ?>
                        </nav>

                        <div class="nav-actions">
				<?php if ( function_exists('pll_the_languages') ) : ?>
				<div class="lang-switcher desktop-only">
					<button type="button" class="nav-icon-btn lang-toggle" aria-label="<?php esc_attr_e( 'Change Language', 'motordz' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="iconify"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
					</button>
					<ul class="lang-dropdown">
						<?php pll_the_languages( array( 'show_flags' => 1, 'show_names' => 1, 'hide_current' => 1, 'hide_if_empty' => 0 ) ); ?>
					</ul>
				</div>
				<?php endif; ?>

				<button type="button" class="nav-icon-btn theme-toggle desktop-only" id="theme-toggle" aria-label="<?php esc_attr_e( 'Toggle Theme', 'motordz' ); ?>" title="<?php esc_attr_e( 'Toggle light/dark mode', 'motordz' ); ?>">
					<span class="theme-toggle-dark"><?php echo motordz_icon( 'sun' ); // phpcs:ignore ?></span>
					<span class="theme-toggle-light is-hidden"><?php echo motordz_icon( 'moon' ); // phpcs:ignore ?></span>
				</button>

                                <button type="button" class="nav-icon-btn" id="search-toggle" aria-label="<?php esc_attr_e( 'Search', 'motordz' ); ?>">
                                        <?php echo motordz_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>

                                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                                        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="nav-icon-btn" aria-label="<?php esc_attr_e( 'Cart', 'motordz' ); ?>">
                                                <?php echo motordz_icon( 'shopping-cart' ); // phpcs:ignore ?>
                                                <span class="motordz-cart-count" data-count="<?php echo esc_attr( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?>"><?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span>
                                        </a>
                                <?php endif; ?>

                                <button type="button" class="nav-icon-btn mobile-menu-toggle" id="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Menu', 'motordz' ); ?>" aria-expanded="false">
                                        <?php echo motordz_icon( 'menu' ); // phpcs:ignore ?>
                                </button>
                        </div>

                </div>
        </div>
</header>

<!-- Mobile menu -->
<div class="menu-overlay" id="menu-overlay"></div>
<aside class="mobile-menu" id="mobile-menu" aria-hidden="true">
        <div class="mobile-menu-header">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                        <img src="<?php echo esc_url( MOTORDZ_URI . '/assets/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo-img" width="160" height="52" />
                </a>
                <button type="button" class="nav-icon-btn" id="mobile-menu-close" aria-label="<?php esc_attr_e( 'Close', 'motordz' ); ?>">
                        <?php echo motordz_icon( 'x' ); // phpcs:ignore ?>
                </button>
        </div>
		
		<div class="mobile-menu-utils">
			<?php if ( function_exists('pll_the_languages') ) : ?>
				<ul class="mobile-lang-switcher">
					<?php pll_the_languages( array( 'show_flags' => 1, 'show_names' => 1, 'hide_current' => 1, 'hide_if_empty' => 0 ) ); ?>
				</ul>
			<?php endif; ?>
			
			<button type="button" class="nav-icon-btn theme-toggle" aria-label="<?php esc_attr_e( 'Toggle Theme', 'motordz' ); ?>" title="<?php esc_attr_e( 'Toggle light/dark mode', 'motordz' ); ?>">
				<span class="theme-toggle-dark"><?php echo motordz_icon( 'sun' ); // phpcs:ignore ?></span>
				<span class="theme-toggle-light is-hidden"><?php echo motordz_icon( 'moon' ); // phpcs:ignore ?></span>
			</button>
		</div>

        <nav aria-label="<?php esc_attr_e( 'Mobile Menu', 'motordz' ); ?>">
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu(
                                array(
                                        'theme_location' => 'primary',
                                        'container'      => false,
                                        'items_wrap'     => '%3$s',
                                        'walker'         => new MotorDZ_Nav_Walker(),
                                        'depth'          => 1,
                                )
                        );
                } else {
                        motordz_default_menu();
                }
                ?>
        </nav>
        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn-primary btn-block mt-auto">
                        <?php echo motordz_icon( 'shopping-cart' ); // phpcs:ignore ?>
                        <span><?php esc_html_e( 'View Cart', 'motordz' ); ?></span>
                </a>
        <?php endif; ?>
</aside>

<!-- Search overlay -->
<div class="search-overlay" id="search-overlay" aria-hidden="true">
        <button type="button" class="search-overlay-close" id="search-close" aria-label="<?php esc_attr_e( 'Close Search', 'motordz' ); ?>">
                <?php echo motordz_icon( 'x' ); // phpcs:ignore ?>
        </button>
        <div class="search-overlay-inner">
                <?php get_search_form(); ?>
        </div>
</div>

<div id="main-content">
