<?php
/**
 * MotorDZ functions and definitions.
 *
 * MotorDZ sells COMPLETE replacement engines (drop-in, not parts) for the
 * Algerian automotive market. This file wires up theme setup, asset enqueues,
 * WooCommerce integration, the engine specification meta box, AJAX cart,
 * the Customizer, helper functions and the engine inquiry form handler.
 *
 * @package MotorDZ
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'MOTORDZ_VERSION', '2.0.0' );
define( 'MOTORDZ_DIR', get_template_directory() );
define( 'MOTORDZ_URI', get_template_directory_uri() );

/**
 * Automatically resolve WooCommerce page IDs (Cart, Checkout, Shop, My Account)
 * to the currently active Polylang language.
 */
add_filter( 'woocommerce_get_cart_page_id', 'motordz_v2_polylang_wc_page_id' );
add_filter( 'woocommerce_get_checkout_page_id', 'motordz_v2_polylang_wc_page_id' );
add_filter( 'woocommerce_get_shop_page_id', 'motordz_v2_polylang_wc_page_id' );
add_filter( 'woocommerce_get_myaccount_page_id', 'motordz_v2_polylang_wc_page_id' );

function motordz_v2_polylang_wc_page_id( $page_id ) {
	if ( function_exists( 'pll_get_post' ) && $page_id > 0 ) {
		$translated = pll_get_post( $page_id );
		if ( $translated ) {
			return $translated;
		}
	}
	return $page_id;
}

/**
 * Serve language-neutral WooCommerce content under every language prefix.
 *
 * Products and product categories are deliberately NOT translated post types in
 * Polylang: an engine is the same physical part in every language, and its data
 * (K9K, 1.5 dCi, 450 HP) is language-neutral, so the shop owner enters each
 * product exactly once.
 *
 * The side effect is that Polylang only builds prefixed rewrite rules for types
 * it translates. Without this filter /ar/product/bmw/ matches no rule at all,
 * WordPress 404s it, and redirect_canonical() sends a 301 to the unprefixed
 * /product/bmw/ — dropping the visitor out of Arabic entirely and rendering the
 * whole page (header, footer, buttons) back in English.
 *
 * Adding these rule sets makes the prefixed URLs resolve to the same content
 * while keeping the request's language, so the surrounding theme UI stays
 * translated. The product itself is intentionally identical in all languages.
 *
 * The names below are permastruct names (WordPress builds the filter as
 * "{$permastruct}_rewrite_rules"), not URL slugs — 'product_cat', not the
 * 'product-category' that appears in the address bar.
 *
 * @param string[] $types Rewrite rule groups Polylang localizes.
 * @return string[]
 */
function motordz_pll_neutral_rewrite_rules( $types ) {
	foreach ( array( 'product', 'product_cat', 'product_tag', 'product_brand' ) as $type ) {
		if ( ! in_array( $type, $types, true ) ) {
			$types[] = $type;
		}
	}
	return $types;
}
add_filter( 'pll_rewrite_rules', 'motordz_pll_neutral_rewrite_rules' );

/**
 * Keep permalinks to language-neutral WooCommerce content inside the current language.
 *
 * The counterpart to motordz_pll_neutral_rewrite_rules(). That filter teaches
 * WordPress to *resolve* /ar/product/bmw/; this one makes the theme actually
 * *emit* that URL.
 *
 * Polylang's own PLL_Filters_Links::post_type_link() and ::term_link() add the
 * language prefix only when is_translated_post_type() / is_translated_taxonomy()
 * is true. Products and product categories are intentionally neutral so the shop
 * owner enters each engine once, which means Polylang skips them and
 * get_permalink() returns the bare /product/bmw/.
 *
 * The visible symptom: browsing /ar/shop/ or the Arabic homepage and clicking any
 * product card lands on the unprefixed URL, so Polylang resolves the request as
 * the default language and the entire single-product page renders in English.
 *
 * switch_language_in_link() strips whatever prefix is present and applies the
 * current one, so this is safe to run on links that are already prefixed. With
 * hide_default enabled it correctly yields an unprefixed URL in English.
 *
 * @param string $link The permalink.
 * @return string
 */
function motordz_localize_neutral_link( $link ) {
	if ( ! function_exists( 'PLL' ) || is_admin() ) {
		return $link;
	}

	$pll = PLL();

	if ( empty( $pll->curlang ) || empty( $pll->links_model ) ) {
		return $link;
	}

	return $pll->links_model->switch_language_in_link( $link, $pll->curlang );
}

/**
 * Prefix product permalinks with the language currently being browsed.
 *
 * @param string  $link Post link.
 * @param WP_Post $post Post object.
 * @return string
 */
function motordz_localize_product_link( $link, $post ) {
	if ( ! $post instanceof WP_Post || 'product' !== $post->post_type ) {
		return $link;
	}
	return motordz_localize_neutral_link( $link );
}
add_filter( 'post_type_link', 'motordz_localize_product_link', 30, 2 );

/**
 * Prefix product taxonomy archive links with the language currently being browsed.
 *
 * @param string  $link Term link.
 * @param WP_Term $term Term object.
 * @param string  $tax  Taxonomy name.
 * @return string
 */
function motordz_localize_product_term_link( $link, $term, $tax ) {
	if ( ! in_array( $tax, array( 'product_cat', 'product_tag', 'product_brand' ), true ) ) {
		return $link;
	}
	return motordz_localize_neutral_link( $link );
}
add_filter( 'term_link', 'motordz_localize_product_term_link', 30, 3 );

/**
 * Point the WooCommerce breadcrumb "Home" crumb at the current language's home page.
 *
 * WooCommerce hardcodes home_url() for the first crumb, which is always the
 * unprefixed site root. On /ar/product/bmw/ that crumb would drop the visitor
 * back into English.
 *
 * @param string $url Home URL used by the breadcrumb.
 * @return string
 */
function motordz_breadcrumb_home_url( $url ) {
	if ( function_exists( 'pll_home_url' ) ) {
		return pll_home_url();
	}
	return $url;
}
add_filter( 'woocommerce_breadcrumb_home_url', 'motordz_breadcrumb_home_url' );

/**
 * Give the language switcher a correct target on language-neutral content.
 *
 * Polylang builds each switcher link from get_translation_url(), which looks for
 * a *translated* counterpart of the queried object. Products and product
 * taxonomies have none by design, so Polylang either finds nothing — and the
 * switcher silently falls back to the language's home page, losing the visitor's
 * place — or resolves the object itself and runs the permalink through
 * motordz_localize_product_link(), which stamps it with the language currently
 * being *rendered* rather than the language being *offered*.
 *
 * Both failure modes are visible on /ar/product/bmw/: the "English" entry points
 * back at the Arabic URL and "Français" points at the French home page.
 *
 * Since the content is identical in every language, the right target is simply
 * the current URL with its prefix swapped.
 *
 * @param string|null $url  Translation URL found by Polylang, null if none.
 * @param string      $slug Language slug being offered.
 * @return string|null
 */
function motordz_neutral_translation_url( $url, $slug ) {
	if ( ! is_singular( 'product' ) && ! is_tax( array( 'product_cat', 'product_tag', 'product_brand' ) ) ) {
		return $url;
	}

	if ( ! function_exists( 'PLL' ) ) {
		return $url;
	}

	$pll = PLL();

	if ( empty( $pll->links_model ) || empty( $pll->model ) ) {
		return $url;
	}

	$language = $pll->model->get_language( $slug );

	if ( empty( $language ) ) {
		return $url;
	}

	return $pll->links_model->switch_language_in_link( pll_get_requested_url(), $language );
}
add_filter( 'pll_translation_url', 'motordz_neutral_translation_url', 10, 2 );

/**
 * Keep WooCommerce's AJAX endpoint on the current language.
 *
 * WC_AJAX::get_endpoint() builds its URL from home_url(), which always returns
 * the unprefixed site root. Every checkout refresh (update_order_review,
 * apply_coupon, get_refreshed_fragments, ...) therefore POSTs to
 * "/?wc-ajax=..." with no /ar/ or /fr/ segment. Polylang resolves the language
 * from the request URL, so those requests run in the default language and the
 * HTML they return — the whole order-review table, cart fragments, shipping
 * method labels — comes back in English and is injected into an Arabic page.
 * The visible symptom is a checkout whose billing labels are translated but
 * whose "Product / Subtotal / Shipment / Total" summary is not.
 *
 * Rewriting the endpoint through the links model puts the language segment
 * back, so the AJAX response is rendered in the same language as the page.
 *
 * @param string $url Endpoint URL built by WooCommerce.
 * @return string
 */
function motordz_wc_ajax_endpoint( $url ) {
	if ( ! function_exists( 'PLL' ) ) {
		return $url;
	}

	$pll = PLL();
	if ( empty( $pll->curlang ) || empty( $pll->links_model ) ) {
		return $url;
	}

	/*
	 * The endpoint carries a "%%endpoint%%" placeholder that WooCommerce's JS
	 * substitutes client-side. Percent signs survive switch_language_in_link()
	 * untouched, so the placeholder is safe to pass through as-is.
	 */
	return $pll->links_model->switch_language_in_link( $url, $pll->curlang );
}
add_filter( 'woocommerce_ajax_get_endpoint', 'motordz_wc_ajax_endpoint', 10, 1 );

// Force English for WooCommerce shop catalog title, orderby dropdown & breadcrumb.
add_filter( 'woocommerce_page_title', function( $title ) {
	if ( is_shop() ) {
		return __( 'Shop', 'motordz' );
	}
	return $title;
} );

add_filter( 'woocommerce_catalog_orderby', function( $options ) {
	return array(
		'menu_order' => __( 'Default sorting', 'motordz' ),
		'popularity' => __( 'Sort by popularity', 'motordz' ),
		'rating'     => __( 'Sort by average rating', 'motordz' ),
		'date'       => __( 'Sort by latest', 'motordz' ),
		'price'      => __( 'Sort by price: low to high', 'motordz' ),
		'price-desc' => __( 'Sort by price: high to low', 'motordz' ),
	);
} );

add_filter( 'woocommerce_breadcrumb_defaults', function( $defaults ) {
	$defaults['home'] = __( 'Home', 'motordz' );
	return $defaults;
} );

/* ============================================================
 * 1. THEME SETUP
 * ============================================================ */
function motordz_setup() {
        load_theme_textdomain( 'motordz', MOTORDZ_DIR . '/languages' );

        add_theme_support( 'title-tag' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'post-thumbnails' );

        // Engine-specific image sizes.
        add_image_size( 'engine-card', 400, 400, true );
        add_image_size( 'engine-large', 800, 800, true );
        add_image_size( 'engine-gallery', 600, 600, true );

        add_theme_support(
                'html5',
                array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
        );

        add_theme_support(
                'custom-logo',
                array(
                        'height'      => 60,
                        'width'       => 200,
                        'flex-width'  => true,
                        'flex-height' => true,
                )
        );

        // WooCommerce.
        add_theme_support( 'woocommerce' );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );
        remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'align-wide' );

        register_nav_menus(
                array(
                        'primary' => __( 'Primary Menu', 'motordz' ),
                        'footer'  => __( 'Footer Menu', 'motordz' ),
                )
        );
}
add_action( 'after_setup_theme', 'motordz_setup' );

/**
 * Set the content width.
 */
function motordz_content_width() {
        $GLOBALS['content_width'] = 1280;
}
add_action( 'after_setup_theme', 'motordz_content_width', 0 );

/**
 * Cache-busting version for a theme asset.
 *
 * MOTORDZ_VERSION only changes on a theme release, so every edit to a CSS or JS
 * file between releases ships behind the same ?ver= and returning visitors keep
 * the stale copy from their browser cache. Using the file's mtime means the URL
 * changes exactly when the file does.
 *
 * Falls back to MOTORDZ_VERSION if the file is unreadable.
 *
 * @param string $rel_path Path relative to the theme root, e.g. '/js/main.js'.
 * @return string Version string for wp_enqueue_*().
 */
function motordz_asset_version( $rel_path ) {
	$file = MOTORDZ_DIR . $rel_path;
	$time = file_exists( $file ) ? filemtime( $file ) : false;

	return $time ? MOTORDZ_VERSION . '.' . $time : MOTORDZ_VERSION;
}

/* ============================================================
 * 2. ENQUEUE ASSETS
 * ============================================================ */
function motordz_enqueue_assets() {
        // Theme stylesheet (compiled CSS lives in style.css).
        wp_enqueue_style( 'motordz-style', get_stylesheet_uri(), array(), motordz_asset_version( '/style.css' ) );

        // WooCommerce overrides (conditional).
        if ( class_exists( 'WooCommerce' ) ) {
                wp_enqueue_style(
                        'motordz-woocommerce',
                        MOTORDZ_URI . '/woocommerce/css/woocommerce.css',
                        array( 'motordz-style' ),
                        motordz_asset_version( '/woocommerce/css/woocommerce.css' )
                );
        }

        // Iconify (Lucide icons used inline as <span class="iconify" data-icon="lucide:...">).
        wp_enqueue_script(
                'iconify',
                'https://code.iconify.design/3/3.1.1/iconify.min.js',
                array(),
                '3.1.1',
                true
        );

        // Theme JS.
        wp_enqueue_script(
                'motordz-main',
                MOTORDZ_URI . '/js/main.js',
                array(),
                motordz_asset_version( '/js/main.js' ),
                true
        );

        wp_localize_script(
                'motordz-main',
                'motordz_ajax',
                array(
                        'ajax_url'   => admin_url( 'admin-ajax.php' ),
                        'nonce'      => wp_create_nonce( 'motordz_nonce' ),
                        'cart_url'   => class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'cart' ) : ( function_exists( 'pll_home_url' ) ? pll_home_url( 'cart' ) : home_url( '/cart/' ) ),
                        'is_wc'      => class_exists( 'WooCommerce' ) ? '1' : '0',
                        'i18n'       => array(
                                'added'        => __( 'Engine added to cart', 'motordz' ),
                                'error'        => __( 'An error occurred, please try again', 'motordz' ),
                                'sending'      => __( 'Sending...', 'motordz' ),
                                'sent'         => __( 'Your inquiry has been sent! We will contact you shortly.', 'motordz' ),
                                'toggle_light' => __( 'Switch to Light Mode', 'motordz' ),
                                'toggle_dark'  => __( 'Switch to Dark Mode', 'motordz' ),
                        ),
                )
        );

        // Comment reply on singular posts with threaded comments enabled.
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
                wp_enqueue_script( 'comment-reply' );
        }
}
add_action( 'wp_enqueue_scripts', 'motordz_enqueue_assets' );

/**
 * Output Google Fonts in <head> via a link tag (not @import).
 *
 * Latin families load always. Arabic families (referenced by --md-font-body and
 * rtl.css) are only requested when the active locale is Arabic, so LTR visitors
 * do not pay for fonts they cannot render.
 */
function motordz_google_fonts() {
        $families = array(
                'Inter:wght@300;400;500;600;700;800',
                'Space+Grotesk:wght@300;400;500;600;700',
        );

        if ( motordz_is_arabic_locale() ) {
                $families[] = 'Tajawal:wght@300;400;500;700;800';
                $families[] = 'Cairo:wght@300;400;500;600;700';
        }

        $url = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $families ) . '&display=swap';
        ?>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="<?php echo esc_url( $url ); ?>">
        <?php
}
add_action( 'wp_head', 'motordz_google_fonts', 1 );

/**
 * Whether the active locale is Arabic (any regional variant).
 *
 * @return bool
 */
function motordz_is_arabic_locale() {
        return 0 === strpos( determine_locale(), 'ar' );
}

/* ============================================================
 * 3. WIDGET AREAS
 * ============================================================ */
function motordz_widgets_init() {
        $args = array(
                'before_widget' => '<div id="%1$s" class="widget glass-panel %2$s">',
                'after_widget'  => '</div>',
                'before_title'  => '<h4 class="widget-title">',
                'after_title'   => '</h4>',
        );

        register_sidebar(
                array_merge(
                        $args,
                        array(
                                'name'        => __( 'Shop Filters', 'motordz' ),
                                'id'          => 'shop-sidebar',
                                'description' => __( 'Widget area appearing alongside engine listings in the shop.', 'motordz' ),
                        )
                )
        );

        register_sidebar(
                array_merge(
                        $args,
                        array(
                                'name'        => __( 'Footer Column 1', 'motordz' ),
                                'id'          => 'footer-1',
                                'description' => __( 'First column in footer.', 'motordz' ),
                        )
                )
        );

        register_sidebar(
                array_merge(
                        $args,
                        array(
                                'name'        => __( 'Footer Column 2', 'motordz' ),
                                'id'          => 'footer-2',
                                'description' => __( 'Second column in footer.', 'motordz' ),
                        )
                )
        );
}
add_action( 'widgets_init', 'motordz_widgets_init' );

/* ============================================================
 * 4. CUSTOM NAV WALKER — clean <a> tags only, .nav-link class
 * ============================================================ */
class MotorDZ_Nav_Walker extends Walker_Nav_Menu {

        public function start_lvl( &$output, $depth = 0, $args = null ) {}
        public function end_lvl( &$output, $depth = 0, $args = null ) {}
        public function end_el( &$output, $item, $depth = 0, $args = null ) {}

        public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
                $classes = array( 'nav-link' );
                if ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) ) {
                        $classes[] = 'current-menu-item';
                }

                $url = ! empty( $item->url ) ? $item->url : '#';
                if ( 0 === strpos( $url, '#' ) ) {
                        $url = home_url( '/' ) . $url;
                }
                $url    = esc_url( $url );
                $title  = apply_filters( 'the_title', $item->title, $item->ID );
                $target = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';

                $output .= '<a href="' . $url . '" class="' . esc_attr( implode( ' ', $classes ) ) . '"' . $target . '>' . esc_html( $title ) . '</a>';
        }
}

/**
 * Flat walker for footer menus — plain <a> tags, no nav-link class.
 */
class MotorDZ_Footer_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$url   = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a href="' . $url . '">' . esc_html( $title ) . '</a>';
	}
}

/**
 * Fallback menu when no primary menu is assigned.
 */
function motordz_default_menu() {
        $shop = class_exists( 'WooCommerce' ) && wc_get_page_id( 'shop' ) > 0 ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
        echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="nav-link">' . esc_html__( 'Home', 'motordz' ) . '</a>';
        echo '<a href="' . esc_url( $shop ) . '" class="nav-link">' . esc_html__( 'Engines', 'motordz' ) . '</a>';
        echo '<a href="' . esc_url( home_url( '/#engine-types' ) ) . '" class="nav-link">' . esc_html__( 'Categories', 'motordz' ) . '</a>';
        echo '<a href="' . esc_url( home_url( '/#how-it-works' ) ) . '" class="nav-link">' . esc_html__( 'How It Works', 'motordz' ) . '</a>';
        echo '<a href="' . esc_url( home_url( '/#contact' ) ) . '" class="nav-link">' . esc_html__( 'Contact Us', 'motordz' ) . '</a>';
}

/* ============================================================
 * 5. WOOCOMMERCE INTEGRATION
 * ============================================================ */

/**
 * Route the translated cart/checkout pages to their theme templates.
 *
 * page-checkout.php and page-cart.php are slug-based templates: WordPress only
 * picks them up for the page whose slug is literally "checkout" or "cart".
 * Polylang's translations cannot share those slugs — WordPress enforces globally
 * unique page slugs regardless of language — so the Arabic page is "الدفع" and
 * the French one "commander". Neither matches, so both fall back to page.php,
 * whose .entry-content is capped at 48rem for blog prose. The result was an
 * English checkout 1232px wide against an Arabic and French one squeezed to
 * 768px: the 58/42 column split then left the order summary only 307px, the
 * shipping method label wrapped onto three lines, and the panel grew ~350px
 * taller than English while also losing the hero and trust chips the real
 * template renders.
 *
 * is_checkout()/is_cart() resolve through the woocommerce_checkout_page_id and
 * woocommerce_cart_page_id options, which Polylang already maps to the current
 * language, so matching on them keys off page IDENTITY rather than on the
 * spelling of a URL. That needs no per-page template assignment in the database
 * and keeps working when a language is added or a slug is renamed.
 *
 * NOTE: because of this filter, page-checkout.php and page-cart.php are no
 * longer loaded purely by WordPress' naming convention. Both files carry a
 * matching note at the top.
 *
 * @param string $template Template path resolved by WordPress.
 * @return string
 */
function motordz_wc_page_template( $template ) {
	if ( ! function_exists( 'is_checkout' ) ) {
		return $template;
	}

	/*
	 * Endpoints (order-received, order-pay, ...) are deliberately NOT excluded.
	 * For the English page WordPress loads page-checkout.php on those URLs
	 * anyway, through the page-{slug} convention this filter cannot override —
	 * so skipping them here would leave the English thank-you page on the
	 * checkout template while the Arabic and French ones fell back to page.php,
	 * recreating the very divergence this filter exists to remove.
	 */
	if ( is_checkout() ) {
		$found = locate_template( 'page-checkout.php' );
		if ( $found ) {
			return $found;
		}
	}

	if ( is_cart() ) {
		$found = locate_template( 'page-cart.php' );
		if ( $found ) {
			return $found;
		}
	}

	return $template;
}
add_filter( 'template_include', 'motordz_wc_page_template' );

/**
 * Render WooCommerce block product grids with the theme's engine card.
 *
 * The Cart block's empty state (and any other AbstractProductGrid block, e.g.
 * "New in store" / product-new) builds its own bare Gutenberg markup —
 * <li class="wc-block-grid__product"> with a link, image, title, price and
 * button, and nothing else. That card carries none of the engine data the shop
 * and home page show: no condition badge, warranty, brand, spec pills or
 * compatibility line, and it is styled by WooCommerce's block stylesheet rather
 * than the theme.
 *
 * WooCommerce passes the WC_Product to this filter, so the block's markup can be
 * replaced wholesale with woocommerce/content-product.php — the exact template
 * archive-product.php and the featured-engines part render. The template reads
 * from the global $post/$product (the_permalink(), the_title(), has_post_thumbnail()),
 * so the loop post has to be set up around it and restored afterwards; the block
 * renders outside the main loop and does not do that itself.
 *
 * @param string      $html    Block-generated grid item markup.
 * @param object      $data    Product data the block prepared (unused).
 * @param \WC_Product $product Product being rendered.
 * @return string Engine card markup, or the original on failure.
 */
function motordz_block_grid_engine_card( $html, $data, $product ) {
	if ( ! $product instanceof WC_Product || ! function_exists( 'wc_get_template_part' ) ) {
		return $html;
	}

	$post_object = get_post( $product->get_id() );
	if ( ! $post_object ) {
		return $html;
	}

	global $post;
	$previous_post    = $post;
	$previous_product = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;

	$post = $post_object; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	setup_postdata( $post );
	$GLOBALS['product'] = $product;

	ob_start();
	wc_get_template_part( 'content', 'product' );
	$card = ob_get_clean();

	$GLOBALS['product'] = $previous_product;
	$post               = $previous_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	if ( $post ) {
		setup_postdata( $post );
	} else {
		wp_reset_postdata();
	}

	return '' !== trim( $card ) ? $card : $html;
}
add_filter( 'woocommerce_blocks_product_grid_item_html', 'motordz_block_grid_engine_card', 10, 3 );

// Products per row (engines need larger cards).
add_filter(
        'loop_shop_columns',
        function () {
                return 3;
        },
        999
);

// Disable default WooCommerce plugin layout styles so theme woocommerce.css takes full control.
add_filter( 'woocommerce_enqueue_styles', '__return_false' );

// Products per page.
add_filter(
        'loop_shop_per_page',
        function () {
                return 9;
        },
        999
);

// Replace default WC content wrapper with a max-w container.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function motordz_wc_wrapper_start() {
        echo '<main class="md-container md-wc-main" id="main-content">';
}
add_action( 'woocommerce_before_main_content', 'motordz_wc_wrapper_start', 10 );

function motordz_wc_wrapper_end() {
        echo '</main>';
}
add_action( 'woocommerce_after_main_content', 'motordz_wc_wrapper_end', 10 );

// Currency symbol: DZD -> DZD.
add_filter(
        'woocommerce_currency_symbol',
        function ( $symbol, $currency ) {
                if ( 'DZD' === $currency ) {
                        return 'DZD';
                }
                return $symbol;
        },
        10,
        2
);

// Remove default WC sidebar (we control layout via templates).
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/* ============================================================
 * SINGLE PRODUCT — remove default WC tabs & upsells (Task 1)
 * content-single-product.php builds its own custom tab bar
 * (specs / compatibility / description+shipping / reviews).
 * Without these removes, WC's default description/reviews tabs
 * fire on top of the custom ones, duplicating content and images.
 * ============================================================ */

// Remove default WC product data tabs (description, reviews, additional info).
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );

// Remove default WC upsells (related products at priority 20 stay).
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

/* ============================================================
 * TASK 2 — WooCommerce core strings in English
 * ============================================================ */

// "Add to cart" button text on single product pages.
add_filter( 'woocommerce_product_single_add_to_cart_text', function () {
        return __( 'Add to Cart', 'motordz' );
} );

// "Add to cart" button text on loop/archive pages.
add_filter( 'woocommerce_product_add_to_cart_text', function () {
        return __( 'Add to Cart', 'motordz' );
} );

// "Sale!" badge → English "SALE".
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
        return '<span class="onsale">' . esc_html__( 'SALE', 'motordz' ) . '</span>';
}, 10, 3 );

// Quantity label.
add_filter( 'woocommerce_quantity_text', function () {
        return __( 'Quantity', 'motordz' );
} );

// "In stock" / "Out of stock" text.
add_filter( 'woocommerce_get_availability_text', function ( $text, $product ) {
        if ( $product->is_in_stock() ) {
                return __( 'Instant Shipping Available', 'motordz' );
        }
        return __( 'Currently Out of Stock', 'motordz' );
}, 10, 2 );

// "Related products" heading.
add_filter( 'woocommerce_product_related_products_heading', function () {
        return __( 'Related Engines', 'motordz' );
} );

// Cart/checkout button texts.
add_filter( 'woocommerce_order_button_text', function () {
        return __( 'Place Order', 'motordz' );
} );

/* ============================================================
 * TASK 3 — WooCommerce shop/archive strings in English
 * ============================================================ */

// Shop page title.
add_filter( 'woocommerce_page_title', function ( $title ) {
        if ( is_shop() ) {
                return __( 'Shop', 'motordz' );
        }
        return $title;
} );

// Breadcrumb defaults.
add_filter( 'woocommerce_breadcrumb_defaults', function ( $defaults ) {
        $defaults['delimiter']   = ' <span class="breadcrumb-sep">/</span> ';
        $defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" ' . ( is_single() ? 'itemprop="breadcrumb"' : '' ) . '>';
        $defaults['wrap_after']  = '</nav>';
        $defaults['before']      = '';
        $defaults['after']       = '';
        $defaults['home']        = __( 'Home', 'motordz' );
        return $defaults;
} );

// Result count text.
add_filter( 'woocommerce_result_count', function ( $html ) {
        $total = wc_get_loop_prop( 'total' );
        if ( $total > 0 ) {
                return '<p class="woocommerce-result-count">' . sprintf( __( 'Showing %d engines', 'motordz' ), $total ) . '</p>';
        }
        return '<p class="woocommerce-result-count">' . __( 'No matching engines found', 'motordz' ) . '</p>';
} );

// Catalog sorting options.
add_filter( 'woocommerce_catalog_orderby', function ( $options ) {
        return array(
                'menu_order' => __( 'Default sorting', 'motordz' ),
                'popularity' => __( 'Sort by popularity', 'motordz' ),
                'date'       => __( 'Sort by latest', 'motordz' ),
                'price'      => __( 'Sort by price: low to high', 'motordz' ),
                'price-desc' => __( 'Sort by price: high to low', 'motordz' ),
                'rating'     => __( 'Sort by average rating', 'motordz' ),
        );
} );

// Load the filter widgets.
require_once MOTORDZ_DIR . '/inc/filter-widgets.php';

/**
 * AJAX add-to-cart endpoint — returns JSON with cart count & total.
 */
function motordz_ajax_add_to_cart() {
        check_ajax_referer( 'motordz_nonce', 'nonce' );

        if ( ! class_exists( 'WooCommerce' ) ) {
                wp_send_json_error( array( 'message' => __( 'Store is not active', 'motordz' ) ) );
        }

        $product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
        $quantity     = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;
        $variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
        $quantity     = max( 1, $quantity );

        if ( ! $product_id ) {
                wp_send_json_error( array( 'message' => __( 'Invalid engine', 'motordz' ) ) );
        }

        $product = wc_get_product( $product_id );
        if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
                wp_send_json_error( array( 'message' => __( 'This engine is currently out of stock', 'motordz' ) ) );
        }

        $variations = array();
        foreach ( $_POST as $key => $val ) {
                if ( 0 === strpos( $key, 'attribute_' ) ) {
                        $variations[ sanitize_title( $key ) ] = sanitize_text_field( wp_unslash( $val ) );
                }
        }

        $added = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variations );

        if ( ! $added ) {
                wp_send_json_error( array( 'message' => __( 'Could not add engine to cart', 'motordz' ) ) );
        }

        wp_send_json_success(
                array(
                        'message'    => __( 'Engine added to cart', 'motordz' ),
                        'cart_count' => WC()->cart->get_cart_contents_count(),
                        'cart_total' => wp_strip_all_tags( WC()->cart->get_cart_total() ),
                )
        );
}
add_action( 'wp_ajax_motordz_add_to_cart', 'motordz_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_motordz_add_to_cart', 'motordz_ajax_add_to_cart' );

/**
 * Cart fragments — update .motordz-cart-count markers after standard AJAX events.
 */
function motordz_cart_fragments( $fragments ) {
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		return $fragments;
	}
	$count = WC()->cart->get_cart_contents_count();

        ob_start();
        echo '<span class="motordz-cart-count" data-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
        $fragments['.motordz-cart-count'] = ob_get_clean();

        return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'motordz_cart_fragments' );

/**
 * The 58 Algerian wilayas (code + Arabic name) used by the checkout form.
 *
 * @return array
 */
function motordz_wilayas_list() {
        return array(
                '01 - Adrar', '02 - Chlef', '03 - Laghouat', '04 - Oum El Bouaghi',
                '05 - Batna', '06 - Bejaia', '07 - Biskra', '08 - Bechar',
                '09 - Blida', '10 - Bouira', '11 - Tamanrasset', '12 - Tebessa',
                '13 - Tlemcen', '14 - Tiaret', '15 - Tizi Ouzou', '16 - Algiers',
                '17 - Djelfa', '18 - Jijel', '19 - Setif', '20 - Saida',
                '21 - Skikda', '22 - Sidi Bel Abbes', '23 - Annaba', '24 - Guelma',
                '25 - Constantine', '26 - Medea', '27 - Mostaganem', '28 - M\'Sila',
                '29 - Mascara', '30 - Ouargla', '31 - Oran', '32 - El Bayadh',
                '33 - Illizi', '34 - Bordj Bou Arreridj', '35 - Boumerdes', '36 - El Tarf',
                '37 - Tindouf', '38 - Tissemsilt', '39 - El Oued', '40 - Khenchela',
                '41 - Souk Ahras', '42 - Tipaza', '43 - Mila', '44 - Ain Defla',
                '45 - Naama', '46 - Ain Temouchent', '47 - Ghardaia', '48 - Relizane',
                '49 - Timimoun', '50 - Bordj Badji Mokhtar', '51 - Ouled Djellal',
                '52 - Beni Abbes', '53 - In Salah', '54 - In Guezzam', '55 - Touggourt',
                '56 - Djanet', '57 - El M\'Ghair', '58 - El Meniaa',
        );
}

/* ============================================================
 * 5b. CHECKOUT — client defaults & admin order display
 * ============================================================ */

// Default customer country location to Algeria (DZ) for shipping/tax calculations.
add_filter( 'woocommerce_customer_default_location', function() {
	return 'DZ';
} );

/**
 * Display the wilaya in the admin order detail panel (HPOS compliant).
 */
function motordz_display_wilaya_in_admin( $order ) {
	if ( ! is_a( $order, 'WC_Order' ) ) {
		$order = wc_get_order( $order );
	}
	if ( ! $order ) {
		return;
	}
	$wilaya = $order->get_meta( '_billing_state' );
	if ( ! $wilaya ) {
		$wilaya = $order->get_billing_state();
	}
	if ( $wilaya ) {
		echo '<p><strong>' . esc_html__( 'State / Wilaya', 'motordz' ) . ':</strong> ' . esc_html( $wilaya ) . '</p>';
	}
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'motordz_display_wilaya_in_admin' );

/**
 * Generate a friendly order reference like MDZ-XXXXXX and attach it to the order.
 * Shown on the thank-you page and in the confirmation popup.
 */
function motordz_order_reference( $order_id ) {
        if ( ! get_post_meta( $order_id, '_motordz_reference', true ) ) {
                $ref = 'MDZ-' . strtoupper( substr( base_convert( (string) ( $order_id * 7919 + time() ), 10, 36 ), 0, 6 ) );
                update_post_meta( $order_id, '_motordz_reference', $ref );
        }
}
add_action( 'woocommerce_checkout_update_order_meta', 'motordz_order_reference' );

/**
 * Replace the default "Order received" title with a branded thank-you + reference.
 */
function motordz_thankyou_title( $title, $id ) {
        if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) && is_checkout() ) {
                $order = wc_get_order( $id );
                if ( $order ) {
                        $ref           = get_post_meta( $id, '_motordz_reference', true ) ?: 'MDZ-' . $id;
                        $formatted_ref = '<span class="order-reference-highlight">' . esc_html( $ref ) . '</span>';
                        $translated    = sprintf( __( 'Order Confirmed — Reference #%s', 'motordz' ), $formatted_ref );
                        return wp_kses(
                                $translated,
                                array(
                                        'span' => array(
                                                'class' => array(),
                                        ),
                                )
                        );
                }
        }
        return $title;
}
add_filter( 'the_title', 'motordz_thankyou_title', 10, 2 );

/* ============================================================
 * 6. LOAD INC FILES
 * ============================================================ */

/**
 * Map a condition value to its CSS modifier class.
 *
 * Defined here rather than in inc/engine-meta-box.php because that file only
 * loads when WooCommerce is active, while the shop filter widgets register
 * unconditionally.
 *
 * @param string $condition Condition value.
 * @return string
 */
function motordz_condition_class( $condition ) {
	switch ( $condition ) {
		case 'Brand New':
		case 'New':
			return 'engine-condition-new';
		case 'Rebuilt':
		case 'Refurbished':
			return 'engine-condition-rebuilt';
		case 'Tested Used':
		case 'Used':
			return 'engine-condition-used';
		default:
			return 'engine-condition-rebuilt';
	}
}

/**
 * Translate engine spec meta values (Condition & Fuel Type) into the active language.
 *
 * The stored meta value always stays English so queries and CSS class mapping
 * remain stable; only the displayed label is localized.
 *
 * @param string $value Meta value.
 * @return string Localized value.
 */
function motordz_translate_meta( $value ) {
	if ( empty( $value ) || ! is_string( $value ) ) {
		return $value;
	}
	switch ( trim( $value ) ) {
		case 'Brand New':
		case 'New':
			return __( 'Brand New', 'motordz' );
		case 'Rebuilt':
		case 'Refurbished':
			return __( 'Rebuilt', 'motordz' );
		case 'Tested Used':
		case 'Used':
			return __( 'Tested Used', 'motordz' );
		case 'Petrol':
			return __( 'Petrol', 'motordz' );
		case 'Diesel':
			return __( 'Diesel', 'motordz' );
		case 'Hybrid':
			return __( 'Hybrid', 'motordz' );
		default:
			/*
			 * Unknown values (custom meta entered by the shop owner) are looked up
			 * dynamically. translate() is used rather than __() because a variable
			 * argument cannot be extracted into the .pot file, and passing one to
			 * __() falsely signals to the string scanner that it can be.
			 */
			return translate( $value, 'motordz' ); // phpcs:ignore WordPress.WP.I18n.LowLevelTranslationFunction,WordPress.WP.I18n.NonSingularStringLiteralText
	}
}

require_once MOTORDZ_DIR . '/inc/customizer.php';
require_once MOTORDZ_DIR . '/inc/shortcodes.php';
if ( class_exists( 'WooCommerce' ) ) {
        require_once MOTORDZ_DIR . '/inc/engine-meta-box.php';
}

/* ============================================================
 * 7. HELPER FUNCTIONS
 * ============================================================ */

/**
 * Return the top engine type categories (product_cat terms) ordered by count.
 *
 * @param int $count Number of terms.
 * @return array
 */
function motordz_get_engine_types( $count = 10 ) {
        if ( ! taxonomy_exists( 'product_cat' ) ) {
                return array();
        }

        $terms = get_terms(
                array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => true,
                        'orderby'    => 'count',
                        'order'      => 'DESC',
                        'number'     => absint( $count ),
                )
        );

        if ( is_wp_error( $terms ) ) {
                return array();
        }

        // Filter out any terms with 0 count (double safety net).
        $terms = array_filter( $terms, function ( $term ) {
                return $term->count > 0;
        } );

        return array_values( $terms );
}

/**
 * Return featured WooCommerce products (engines).
 *
 * @param int $count Number of engines.
 * @return WP_Query|null
 */
function motordz_get_featured_engines( $count = 6 ) {
        if ( ! class_exists( 'WooCommerce' ) ) {
                return null;
        }

        $args = array(
                'post_type'           => 'product',
                'posts_per_page'      => absint( $count ),
                'post_status'         => 'publish',
                'ignore_sticky_posts' => true,
                'tax_query'           => array(
                        array(
                                'taxonomy' => 'product_visibility',
                                'field'    => 'name',
                                'terms'    => 'featured',
                                'operator' => 'IN',
                        ),
                ),
        );

        $query = new WP_Query( $args );

        // Fall back to most recent in-stock products if nothing is flagged featured.
        if ( ! $query->have_posts() ) {
                $query = new WP_Query(
                        array(
                                'post_type'      => 'product',
                                'posts_per_page' => absint( $count ),
                                'post_status'    => 'publish',
                                'orderby'        => 'date',
                                'order'          => 'DESC',
                        )
                );
        }

        return $query;
}

/**
 * Render an Iconify (Lucide) icon span.
 *
 * @param string $icon  Lucide icon name (without the lucide: prefix).
 * @param string $class Extra classes.
 */
function motordz_icon( $icon, $class = '' ) {
        return '<span class="iconify' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" data-icon="lucide:' . esc_attr( $icon ) . '"></span>';
}

/**
 * Custom excerpt length & more string.
 */
add_filter(
        'excerpt_length',
        function () {
                return 24;
        },
        999
);
add_filter(
        'excerpt_more',
        function () {
                return '…';
        }
);

/**
 * Body classes helper.
 */
function motordz_body_classes( $classes ) {
        $classes[] = 'motordz-theme';
        if ( ! is_active_sidebar( 'shop-sidebar' ) ) {
                $classes[] = 'no-sidebar';
        }
        return $classes;
}
add_filter( 'body_class', 'motordz_body_classes' );

/* ============================================================
 * 8. ENGINE INQUIRY FORM HANDLER
 * ============================================================ */
function motordz_handle_inquiry() {
        if ( ! isset( $_POST['motordz_inquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['motordz_inquiry_nonce'] ) ), 'motordz_inquiry' ) ) {
                motordz_inquiry_redirect( 'error' );
        }

        // Honeypot.
        if ( ! empty( $_POST['motordz_hp'] ) ) {
                motordz_inquiry_redirect( 'error' );
        }

        $name      = isset( $_POST['inquiry_name'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_name'] ) ) : '';
        $phone     = isset( $_POST['inquiry_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_phone'] ) ) : '';
        $email     = isset( $_POST['inquiry_email'] ) ? sanitize_email( wp_unslash( $_POST['inquiry_email'] ) ) : '';
        $car_model = isset( $_POST['inquiry_car_model'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_car_model'] ) ) : '';
        $engine    = isset( $_POST['inquiry_engine_code'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_engine_code'] ) ) : '';
        $budget    = isset( $_POST['inquiry_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_budget'] ) ) : '';
        $message   = isset( $_POST['inquiry_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['inquiry_message'] ) ) : '';

        if ( empty( $name ) || empty( $phone ) || empty( $car_model ) ) {
                motordz_inquiry_redirect( 'invalid' );
        }

        $to      = get_option( 'admin_email' );
        $subject = sprintf( '[MotorDZ] New Engine Inquiry — %s', $car_model );

        $body  = "New engine inquiry received via website:\n\n";
        $body .= "Name: {$name}\n";
        $body .= "Phone: {$phone}\n";
        $body .= 'Email: ' . ( $email ? $email : 'N/A' ) . "\n";
        $body .= "Car Model: {$car_model}\n";
        $body .= 'Requested Engine Code: ' . ( $engine ? $engine : 'Not specified' ) . "\n";
        $body .= 'Budget: ' . ( $budget ? $budget : 'Not specified' ) . "\n";
        $body .= "Message:\n{$message}\n";

        $headers = array( 'Content-Type: text/plain; charset=UTF-8' );
        if ( $email ) {
                $clean_name = str_replace( array( "\r", "\n" ), '', $name );
                $headers[]  = 'Reply-To: ' . $clean_name . ' <' . $email . '>';
        }

        $sent = wp_mail( $to, $subject, $body, $headers );

        if ( ! $sent ) {
                error_log( '[MotorDZ Inquiry Error] Failed to send inquiry email for car model: ' . $car_model );
        }

        motordz_inquiry_redirect( $sent ? 'success' : 'error' );
}
add_action( 'admin_post_motordz_inquiry', 'motordz_handle_inquiry' );
add_action( 'admin_post_nopriv_motordz_inquiry', 'motordz_handle_inquiry' );

/**
 * Redirect back to the referring page with a status flag.
 *
 * @param string $status Status key.
 */
function motordz_inquiry_redirect( $status ) {
	$referer = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$referer = strtok( $referer, '#' );
	wp_safe_redirect( add_query_arg( 'inquiry', $status, $referer ) . '#contact' );
	exit;
}

/* ============================================================
 * 9. SECURITY HEADERS
 * ============================================================ */
function motordz_security_headers() {
        if ( headers_sent() ) {
                return;
        }
        header( 'X-Content-Type-Options: nosniff' );
        header( 'X-Frame-Options: SAMEORIGIN' );
        header( 'Referrer-Policy: strict-origin-when-cross-origin' );
}
add_action( 'send_headers', 'motordz_security_headers' );

/**
 * Pagination helper used by archive/blog templates.
 */
function motordz_pagination() {
        $links = paginate_links(
                array(
                        'type'      => 'list',
                        'mid_size'  => 1,
                        'prev_text' => motordz_icon( 'chevron-left' ),
                        'next_text' => motordz_icon( 'chevron-right' ),
                )
        );
        if ( $links ) {
                echo '<nav class="md-pagination">' . wp_kses_post( str_replace( array( '<ul class=\'page-numbers\'>', '</ul>', '<li>', '</li>' ), '', $links ) ) . '</nav>';
        }
}

/* ============================================================
 * 10. POLYLANG WC PAGE TRANSLATIONS — detect + create missing AR/FR pages
 * ============================================================ */

/**
 * Check whether WooCommerce pages have AR and FR translations.
 *
 * @return array|false Array of missing info, or false if everything exists or dependencies unavailable.
 */
function motordz_check_wc_page_translations() {
	// Bail if Polylang or WooCommerce not active.
	if ( ! function_exists( 'pll_languages_list' ) || ! function_exists( 'wc_get_page_id' ) ) {
		return false;
	}

	$langs = pll_languages_list();
	// Need en, ar, fr configured.
	if ( ! in_array( 'ar', $langs, true ) || ! in_array( 'fr', $langs, true ) ) {
		return false;
	}

	$pages_to_check = array( 'shop', 'cart', 'checkout', 'myaccount' );
	$missing        = array();

	foreach ( $pages_to_check as $page ) {
		$en_id = wc_get_page_id( $page );
		if ( $en_id <= 0 ) {
			continue; // Page doesn't exist yet.
		}

		$ar_id = function_exists( 'pll_get_post' ) ? pll_get_post( $en_id, 'ar' ) : 0;
		$fr_id = function_exists( 'pll_get_post' ) ? pll_get_post( $en_id, 'fr' ) : 0;

		if ( ! $ar_id || ! $fr_id ) {
			$missing[] = array(
				'page'  => $page,
				'en_id' => $en_id,
				'ar_id' => $ar_id,
				'fr_id' => $fr_id,
			);
		}
	}

	return empty( $missing ) ? false : $missing;
}

/**
 * Show admin notice when WC page translations are missing.
 */
function motordz_wc_translations_notice() {
	// Only show to admins on the dashboard or plugins/themes pages.
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins', 'themes' ), true ) ) {
		return;
	}

	// Check if already dismissed.
	if ( get_option( 'motordz_wc_translations_dismissed' ) ) {
		return;
	}

	$missing = motordz_check_wc_page_translations();
	if ( false === $missing ) {
		return; // Nothing missing or dependencies unavailable.
	}

	$count      = count( $missing );
	$ar_missing = 0;
	$fr_missing = 0;
	foreach ( $missing as $m ) {
		if ( ! $m['ar_id'] ) {
			$ar_missing++;
		}
		if ( ! $m['fr_id'] ) {
			$fr_missing++;
		}
	}

	$message = sprintf(
		/* translators: 1: count of WC pages, 2: AR count, 3: FR count */
		_n(
			'%1$d WooCommerce page is missing translations (%2$d AR, %3$d FR). Without them, Arabic and French shop URLs will redirect to English.',
			'%1$d WooCommerce pages are missing translations (%2$d AR, %3$d FR). Without them, Arabic and French shop URLs will redirect to English.',
			$count,
			'motordz'
		),
		$count,
		$ar_missing,
		$fr_missing
	);

	$create_url  = wp_nonce_url( admin_url( 'admin-post.php?action=motordz_create_wc_translations' ), 'motordz_create_wc_translations' );
	$dismiss_url = wp_nonce_url( admin_url( 'admin-post.php?action=motordz_dismiss_wc_translations' ), 'motordz_dismiss_wc_translations' );

	echo '<div class="notice notice-warning is-dismissible">';
	echo '<p><strong>' . esc_html__( 'MotorDZ:', 'motordz' ) . '</strong> ' . esc_html( $message ) . '</p>';
	echo '<p>';
	echo '<a href="' . esc_url( $create_url ) . '" class="button button-primary">' . esc_html__( 'Create AR/FR Translations', 'motordz' ) . '</a> ';
	echo '<a href="' . esc_url( $dismiss_url ) . '" class="button button-secondary">' . esc_html__( 'Dismiss', 'motordz' ) . '</a>';
	echo '</p>';
	echo '</div>';
}
add_action( 'admin_notices', 'motordz_wc_translations_notice' );

/**
 * Handle "Create AR/FR Translations" button click.
 */
function motordz_handle_create_wc_translations() {
	// Verify nonce.
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'motordz_create_wc_translations' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'motordz' ) );
	}

	// Verify capability.
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'motordz' ) );
	}

	$missing = motordz_check_wc_page_translations();
	if ( false === $missing ) {
		wp_safe_redirect( admin_url() );
		exit;
	}

	// Page metadata: slugs and titles matching the working wordpress site.
	$page_data = array(
		'shop'      => array(
			'ar_slug'  => 'المتجر',
			'fr_slug'  => 'boutique',
			'ar_title' => 'المتجر',
			'fr_title' => 'Boutique',
			'content'  => '',
		),
		'cart'      => array(
			'ar_slug'  => 'السلة',
			'fr_slug'  => 'panier',
			'ar_title' => 'السلة',
			'fr_title' => 'Panier',
			'content'  => '[woocommerce_cart]',
		),
		'checkout'  => array(
			'ar_slug'  => 'الدفع',
			'fr_slug'  => 'commander',
			'ar_title' => 'الدفع',
			'fr_title' => 'Commander',
			'content'  => '[woocommerce_checkout]',
		),
		'myaccount' => array(
			'ar_slug'  => 'حسابي',
			'fr_slug'  => 'mon-compte',
			'ar_title' => 'حسابي',
			'fr_title' => 'Mon compte',
			'content'  => '[woocommerce_my_account]',
		),
	);

	$created = 0;
	$linked  = 0;

	foreach ( $missing as $m ) {
		$page   = $m['page'];
		$en_id  = $m['en_id'];
		$ar_id  = $m['ar_id'];
		$fr_id  = $m['fr_id'];
		$data   = isset( $page_data[ $page ] ) ? $page_data[ $page ] : false;

		if ( ! $data ) {
			continue;
		}

		// Ensure EN page has language set.
		if ( ! pll_get_post_language( $en_id ) ) {
			pll_set_post_language( $en_id, 'en' );
		}

		// Create AR page if missing.
		if ( ! $ar_id ) {
			$ar_id = wp_insert_post(
				array(
					'post_title'   => $data['ar_title'],
					'post_name'    => $data['ar_slug'],
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_parent'  => 0,
					'menu_order'   => 0,
				),
				true
			);

			if ( ! is_wp_error( $ar_id ) ) {
				pll_set_post_language( $ar_id, 'ar' );
				$created++;
			}
		}

		// Create FR page if missing.
		if ( ! $fr_id ) {
			$fr_id = wp_insert_post(
				array(
					'post_title'   => $data['fr_title'],
					'post_name'    => $data['fr_slug'],
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_parent'  => 0,
					'menu_order'   => 0,
				),
				true
			);

			if ( ! is_wp_error( $fr_id ) ) {
				pll_set_post_language( $fr_id, 'fr' );
				$created++;
			}
		}

		// Link the translation group.
		if ( $ar_id && $fr_id && ! is_wp_error( $ar_id ) && ! is_wp_error( $fr_id ) ) {
			$translations = array(
				'en' => $en_id,
				'ar' => $ar_id,
				'fr' => $fr_id,
			);
			$result       = pll_save_post_translations( $translations );
			if ( ! empty( $result ) ) {
				$linked++;
			}
		}
	}

	// Flush rewrite rules.
	flush_rewrite_rules();

	// Set success transient.
	set_transient( 'motordz_wc_translations_created', array( 'created' => $created, 'linked' => $linked ), 45 );

	// Mark as dismissed so notice doesn't reappear.
	update_option( 'motordz_wc_translations_dismissed', true, false );

	wp_safe_redirect( admin_url() );
	exit;
}
add_action( 'admin_post_motordz_create_wc_translations', 'motordz_handle_create_wc_translations' );

/**
 * Handle dismiss button click.
 */
function motordz_handle_dismiss_wc_translations() {
	// Verify nonce.
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'motordz_dismiss_wc_translations' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'motordz' ) );
	}

	// Verify capability.
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'motordz' ) );
	}

	update_option( 'motordz_wc_translations_dismissed', true, false );
	wp_safe_redirect( admin_url() );
	exit;
}
add_action( 'admin_post_motordz_dismiss_wc_translations', 'motordz_handle_dismiss_wc_translations' );

/**
 * Show success notice after creating translations.
 */
function motordz_wc_translations_success_notice() {
	$data = get_transient( 'motordz_wc_translations_created' );
	if ( ! $data ) {
		return;
	}

	delete_transient( 'motordz_wc_translations_created' );

	$message = sprintf(
		/* translators: 1: created count, 2: linked count */
		__( 'Successfully created %1$d pages and linked %2$d translation groups. Arabic and French shop URLs now work correctly.', 'motordz' ),
		$data['created'],
		$data['linked']
	);

	echo '<div class="notice notice-success is-dismissible">';
	echo '<p><strong>' . esc_html__( 'MotorDZ:', 'motordz' ) . '</strong> ' . esc_html( $message ) . '</p>';
	echo '</div>';
}
add_action( 'admin_notices', 'motordz_wc_translations_success_notice' );

/* ============================================================
 * 11. FEATURED IMAGE VALIDATION — warn if engine product has no photo
 * ============================================================ */
function motordz_warn_no_featured_image( $post_id ) {
        // Only check products.
        if ( get_post_type( $post_id ) !== 'product' ) {
                return;
        }
        // Skip autosave.
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
                return;
        }
        // Only warn on publish.
        if ( get_post_status( $post_id ) !== 'publish' ) {
                return;
        }
        if ( ! has_post_thumbnail( $post_id ) ) {
                set_transient( 'motordz_no_image_' . $post_id . '_' . get_locale(), true, 45 );
        }
}
add_action( 'save_post_product', 'motordz_warn_no_featured_image', 20 );

function motordz_admin_image_notice() {
        global $pagenow, $post;
        if ( ! current_user_can( 'edit_products' ) || $pagenow !== 'post.php' || ! $post || get_post_type( $post ) !== 'product' ) {
                return;
        }
        if ( get_transient( 'motordz_no_image_' . $post->ID . '_' . get_locale() ) ) {
                echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'MotorDZ:', 'motordz' ) . '</strong> ' . esc_html__( 'This engine does not have a featured image. Adding a photo is strongly recommended before publishing for best presentation in the store.', 'motordz' ) . '</p></div>';
                delete_transient( 'motordz_no_image_' . $post->ID . '_' . get_locale() );
        }
}
add_action( 'admin_notices', 'motordz_admin_image_notice' );

/* ============================================================
 * 12. ALGERIAN COD CHECKOUT FIELDS & 58 WILAYAS
 * ============================================================ */
function motordz_algerian_wilayas() {
	return array(
		'01' => '01 - Adrar',
		'02' => '02 - Chlef',
		'03' => '03 - Laghouat',
		'04' => '04 - Oum El Bouaghi',
		'05' => '05 - Batna',
		'06' => '06 - Bejaia',
		'07' => '07 - Biskra',
		'08' => '08 - Bechar',
		'09' => '09 - Blida',
		'10' => '10 - Bouira',
		'11' => '11 - Tamanrasset',
		'12' => '12 - Tebessa',
		'13' => '13 - Tlemcen',
		'14' => '14 - Tiaret',
		'15' => '15 - Tizi Ouzou',
		'16' => '16 - Algiers',
		'17' => '17 - Djelfa',
		'18' => '18 - Jijel',
		'19' => '19 - Setif',
		'20' => '20 - Saida',
		'21' => '21 - Skikda',
		'22' => '22 - Sidi Bel Abbes',
		'23' => '23 - Annaba',
		'24' => '24 - Guelma',
		'25' => '25 - Constantine',
		'26' => '26 - Medea',
		'27' => '27 - Mostaganem',
		'28' => '28 - M\'Sila',
		'29' => '29 - Mascara',
		'30' => '30 - Ouargla',
		'31' => '31 - Oran',
		'32' => '32 - El Bayadh',
		'33' => '33 - Illizi',
		'34' => '34 - Bordj Bou Arreridj',
		'35' => '35 - Boumerdes',
		'36' => '36 - El Tarf',
		'37' => '37 - Tindouf',
		'38' => '38 - Tissemsilt',
		'39' => '39 - El Oued',
		'40' => '40 - Khenchela',
		'41' => '41 - Souk Ahras',
		'42' => '42 - Tipaza',
		'43' => '43 - Mila',
		'44' => '44 - Ain Defla',
		'45' => '45 - Naama',
		'46' => '46 - Ain Temouchent',
		'47' => '47 - Ghardaia',
		'48' => '48 - Relizane',
		'49' => '49 - Timimoun',
		'50' => '50 - Bordj Badji Mokhtar',
		'51' => '51 - Ouled Djellal',
		'52' => '52 - Beni Abbes',
		'53' => '53 - In Salah',
		'54' => '54 - In Guezzam',
		'55' => '55 - Touggourt',
		'56' => '56 - Djanet',
		'57' => '57 - El M\'Ghair',
		'58' => '58 - El Meniaa',
	);
}

add_filter(
	'woocommerce_states',
	function ( $states ) {
		$states['DZ'] = motordz_algerian_wilayas();
		return $states;
	}
);

// Disable separate shipping address for COD delivery
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_false' );

function motordz_streamline_checkout_fields( $fields ) {
	// Rebuild billing array with ONLY required fields
	$billing = array();

	// 1. Full Name
	$billing['billing_first_name'] = array(
		'label'       => __( 'Full Name', 'motordz' ),
		'placeholder' => __( 'First and Last Name...', 'motordz' ),
		'required'    => true,
		'class'       => array( 'form-row-wide' ),
		'priority'    => 10,
	);

	// 2. Wilaya (State)
	$billing['billing_state'] = array(
		'type'        => 'select',
		'label'       => __( 'State / Wilaya', 'motordz' ),
		'options'     => array( '' => __( 'Select your Wilaya — 58 Wilayas', 'motordz' ) ) + motordz_algerian_wilayas(),
		'required'    => true,
		'class'       => array( 'form-row-first', 'motordz-wilaya-select-wrap' ),
		'priority'    => 20,
	);

	// 3. Baladiya (City)
	$billing['billing_city'] = array(
		'label'       => __( 'City / Commune', 'motordz' ),
		'placeholder' => __( 'City name...', 'motordz' ),
		'required'    => true,
		'class'       => array( 'form-row-last' ),
		'priority'    => 30,
	);

	// 4. Address
	$billing['billing_address_1'] = array(
		'label'       => __( 'Street Address / District', 'motordz' ),
		'placeholder' => __( 'Street name, district, or landmark...', 'motordz' ),
		'required'    => true,
		'class'       => array( 'form-row-wide' ),
		'priority'    => 40,
	);

	// 5. Phone Number
	/*
	 * The phone is the only way to reach the customer. Almost nobody here
	 * shops with an email address, so billing_email is not in this array at
	 * all and every WooCommerce customer email is silently skipped for want
	 * of a recipient. The order is confirmed by calling this number, which
	 * makes a mistyped digit the difference between a sale and a dead order
	 * — hence 'validate', which the hand-built array above would otherwise
	 * drop along with the rest of WooCommerce's field definition.
	 */
	$billing['billing_phone'] = array(
		'type'        => 'tel',
		'label'       => __( 'Phone Number', 'motordz' ),
		'placeholder' => __( '06XX XX XX XX or 07XX XX XX XX', 'motordz' ),
		'required'    => true,
		'validate'    => array( 'phone' ),
		'class'       => array( 'form-row-wide' ),
		'priority'    => 50,
	);

	$fields['billing'] = $billing;
	unset( $fields['shipping'] );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'motordz_streamline_checkout_fields', 9999 );

/**
 * Reduce an Algerian phone number to its 9-digit national significant number.
 *
 * Accepts the forms customers actually type — "0795 73 36 32", "+213 795 733 632",
 * "00213795733632" — and returns "795733632" for all three, or an empty string if
 * the input is not a plausible Algerian number.
 *
 * @param string $phone Raw phone input.
 * @return string Nine-digit NSN, or '' when it cannot be parsed.
 */
function motordz_normalize_dz_phone( $phone ) {
	// Keep digits only; the separators customers use carry no information.
	$digits = preg_replace( '/\D+/', '', (string) $phone );

	if ( '' === $digits ) {
		return '';
	}

	// International prefixes, longest first so 00213 is not read as a 0 trunk code.
	if ( 0 === strpos( $digits, '00213' ) ) {
		$digits = substr( $digits, 5 );
	} elseif ( 0 === strpos( $digits, '213' ) && strlen( $digits ) > 9 ) {
		$digits = substr( $digits, 3 );
	} elseif ( '0' === substr( $digits, 0, 1 ) ) {
		$digits = substr( $digits, 1 );
	}

	/*
	 * Algeria uses two different national lengths, so a single rule would
	 * reject one of them:
	 *
	 *   mobile   9 digits, leading 5, 6 or 7  (Ooredoo, Mobilis, Djezzy)
	 *   landline 8 digits, leading 1 to 4     (021 Algiers, 031 Oran, ...)
	 *
	 * Most customers give a mobile, but a landline is a perfectly callable
	 * number and refusing it at checkout would turn a real order away.
	 */
	if ( ! preg_match( '/^[5-7]\d{8}$/', $digits ) && ! preg_match( '/^[1-4]\d{7}$/', $digits ) ) {
		return '';
	}

	return $digits;
}

/**
 * Hold checkout to a real Algerian phone number.
 *
 * WooCommerce's own check merely confirms the string contains nothing but digits
 * and separators, so it happily accepts a number one digit short. That is worth
 * catching here in a way it would not be on an email-driven store: this number is
 * the only route to the customer, and an order that cannot be called is lost.
 *
 * Applied through WooCommerce's own filter so the error appears inline on the
 * phone field with the standard styling, rather than as a second mechanism.
 *
 * @param bool        $valid   Result of WooCommerce's default validation.
 * @param string      $phone   The submitted number.
 * @param string|null $country Country the number is being validated for.
 * @return bool
 */
function motordz_validate_dz_phone( $valid, $phone, $country = null ) {
	if ( ! $valid ) {
		return $valid;
	}

	/*
	 * Only vet Algerian numbers, so a customer ordering from abroad is not
	 * rejected by a rule written for the local numbering plan.
	 *
	 * An empty country counts as Algerian, not as unknown-therefore-foreign.
	 * This checkout removes the billing_country field entirely (the store sells
	 * only to the 58 wilayas), so WooCommerce derives the country from the
	 * customer object and passes '' when it has nothing — which is the normal
	 * case here, not the exception. Treating '' as foreign skipped this check on
	 * every single order and let a number one digit short through to an order
	 * that could never be called.
	 */
	$country = (string) $country;

	if ( '' !== $country && 'DZ' !== $country ) {
		return $valid;
	}

	return '' !== motordz_normalize_dz_phone( $phone );
}
add_filter( 'woocommerce_validate_phone', 'motordz_validate_dz_phone', 10, 3 );

/**
 * Store the phone in one consistent format.
 *
 * Customers type the same number a dozen ways. Normalising on save means the
 * admin order list, the click-to-call link and any future search all see one
 * form, so looking up "0795733632" finds an order placed as "+213 795 73 36 32".
 *
 * @param string $value Submitted phone number.
 * @return string
 */
function motordz_format_dz_phone_on_save( $value ) {
	$nsn = motordz_normalize_dz_phone( $value );

	// Leave anything unrecognised untouched; validation reports it separately.
	return '' === $nsn ? $value : '0' . $nsn;
}
add_filter( 'woocommerce_process_checkout_field_billing_phone', 'motordz_format_dz_phone_on_save' );

/* ============================================================
 * 12b. PHONE-FIRST ORDER HANDLING
 *
 * Orders here are confirmed by telephone, not by email. Checkout collects no
 * email address at all (see motordz_streamline_checkout_fields above), which
 * means every WooCommerce customer email is skipped for want of a recipient —
 * WC_Emails only sends when get_recipient() is non-empty, so this is silent
 * rather than an error. The consequences are handled here: the shop owner needs
 * the number in front of them to place the call, and the customer needs to be
 * told on screen that the call is coming, because the screen is the only
 * confirmation they will ever get.
 * ============================================================ */

/**
 * Add a Phone column to the admin orders list.
 *
 * Without it the number is one click deep inside each order, which is the wrong
 * shape for a workflow whose first step is "call the customer". Inserted before
 * the order total so it sits next to the billing name.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function motordz_order_list_phone_column( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		if ( 'order_total' === $key ) {
			$new['motordz_phone'] = __( 'Phone', 'motordz' );
		}
		$new[ $key ] = $label;
	}

	// Append if the total column was not found, so the column cannot vanish.
	if ( ! isset( $new['motordz_phone'] ) ) {
		$new['motordz_phone'] = __( 'Phone', 'motordz' );
	}

	return $new;
}
add_filter( 'woocommerce_shop_order_list_table_columns', 'motordz_order_list_phone_column' );

/**
 * Render the Phone column as a click-to-call link.
 *
 * tel: works from the desktop admin too — Windows hands it to whatever calling
 * app is registered — and costs nothing when it is not handled.
 *
 * @param string   $column Column being rendered.
 * @param WC_Order $order  Order for the current row.
 * @return void
 */
function motordz_order_list_phone_value( $column, $order ) {
	if ( 'motordz_phone' !== $column ) {
		return;
	}

	$phone = $order->get_billing_phone();

	if ( ! $phone ) {
		echo '<span aria-hidden="true">&ndash;</span><span class="screen-reader-text">' . esc_html__( 'No phone number', 'motordz' ) . '</span>';
		return;
	}

	/*
	 * The stored number is already normalised to 0XXXXXXXX by
	 * motordz_format_dz_phone_on_save(), but orders placed before that filter
	 * existed may hold any format, so the href is rebuilt rather than trusted.
	 */
	$nsn  = motordz_normalize_dz_phone( $phone );
	$href = $nsn ? '+213' . $nsn : preg_replace( '/[^\d+]/', '', $phone );

	printf(
		'<a href="tel:%1$s" class="ltr-inline">%2$s</a>',
		esc_attr( $href ),
		esc_html( $phone )
	);
}
add_action( 'woocommerce_shop_order_list_table_custom_column', 'motordz_order_list_phone_value', 10, 2 );

/**
 * Tell the customer on the thank-you page that we will call to confirm.
 *
 * This screen is the entire confirmation. There is no order email, because
 * there is no address to send one to, so anything the customer needs to know
 * has to be said here — chiefly that the order is not finished until we reach
 * them by phone, and on which number we will try.
 *
 * The number is echoed back so a mistyped digit is caught while the customer is
 * still looking at the screen, rather than after a call that never connects.
 *
 * Hooked on woocommerce_before_thankyou rather than woocommerce_thankyou so it
 * sits above the order summary. On woocommerce_thankyou it landed below the
 * fold, which is the wrong place for the only confirmation the customer gets.
 *
 * @param int $order_id Order that was just placed.
 * @return void
 */
function motordz_thankyou_call_notice( $order_id ) {
	$order = wc_get_order( $order_id );

	if ( ! $order ) {
		return;
	}

	/*
	 * A failed order gets WooCommerce's "payment declined, try again" notice.
	 * Promising a confirmation call on top of that would be telling the customer
	 * the order is in hand when it is not.
	 */
	if ( $order->has_status( 'failed' ) ) {
		return;
	}

	$phone = $order->get_billing_phone();

	if ( ! $phone ) {
		return;
	}

	?>
	<div class="motordz-call-notice">
		<div class="motordz-call-notice__icon"><?php echo motordz_icon( 'phone' ); // phpcs:ignore ?></div>
		<div class="motordz-call-notice__body">
			<h3><?php esc_html_e( 'We will call you to confirm your order', 'motordz' ); ?></h3>
			<p>
				<?php esc_html_e( 'One of our team will telephone you shortly to confirm the engine, the delivery address and the total before we dispatch. Please keep your phone nearby.', 'motordz' ); ?>
			</p>
			<p class="motordz-call-notice__number">
				<?php esc_html_e( 'We will call:', 'motordz' ); ?>
				<strong dir="ltr"><?php echo esc_html( $phone ); ?></strong>
			</p>
			<p class="motordz-call-notice__hint">
				<?php esc_html_e( 'Is this number wrong? Contact us with your order reference and we will correct it.', 'motordz' ); ?>
			</p>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_before_thankyou', 'motordz_thankyou_call_notice', 5 );

/**
 * Suppress the Cash on Delivery "instructions" paragraph on the thank-you page.
 *
 * That field holds a single free-text string in wp_options, entered once in the
 * WooCommerce admin — here, an Arabic sentence saying the shop will call before
 * dispatch. Being a stored option it is not translatable, so it printed as
 * Arabic on the English and French pages too.
 *
 * It is the same message motordz_thankyou_call_notice() now renders, from the
 * theme catalogs, in the visitor's own language and with the number shown back.
 * Rather than leave the two side by side, the untranslated original is dropped.
 *
 * Front end only. The filter runs on every get_option() call, so without the
 * is_admin() guard the WooCommerce settings screen would render the field empty
 * and write that empty value back to the database the next time the shop owner
 * saved the page — silently destroying their text. The stored option is never
 * modified; only its display on the storefront is suppressed.
 *
 * Only the known stored value is matched: if the shop owner rewrites the
 * instructions to say something else, that new text is left to display.
 */
add_filter(
	'option_woocommerce_cod_settings',
	function ( $settings ) {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return $settings;
		}

		if ( is_array( $settings )
			&& isset( $settings['instructions'] )
			&& 'سيتم التواصل معك لتأكيد الطلب قبل الشحن' === trim( $settings['instructions'] )
		) {
			$settings['instructions'] = '';
		}

		return $settings;
	}
);

/**
 * Show product thumbnails in Classic Checkout table rows.
 */
add_filter( 'woocommerce_cart_item_name', function( $name, $cart_item, $cart_item_key ) {
	if ( ! is_checkout() || is_wc_endpoint_url() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $name;
	}
	$_product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
	if ( $_product && $_product->exists() ) {
		$thumbnail = $_product->get_image( array( 44, 44 ), array( 'class' => 'checkout-item-thumb' ) );
		return '<div class="checkout-item-title-wrap">' . $thumbnail . '<span class="checkout-item-title-text">' . $name . '</span></div>';
	}
	return $name;
}, 10, 3 );

/**
 * Translate "Free shipping" label to English.
 */
add_filter( 'woocommerce_cart_shipping_method_full_label', function( $label, $method ) {
	if ( 'free_shipping' === $method->method_id ) {
		return __( 'Free Express Shipping (58 Wilayas)', 'motordz' );
	}
	return $label;
}, 10, 2 );

/**
 * Translate the Cash on Delivery gateway title and description.
 *
 * A payment gateway's title and description are stored once in
 * wp_options (woocommerce_cod_settings) as free text entered in the WooCommerce
 * admin, so they render in whatever language the shop owner typed — English
 * here — on every checkout regardless of the current locale. This is the same
 * situation as the free-shipping label above, and it gets the same treatment:
 * the stored English is matched and swapped for the catalog translation at
 * display time, leaving the option untouched.
 *
 * Only the stock values are matched. If the shop owner rewrites the title in
 * the admin, the custom text is shown as typed rather than being silently
 * replaced.
 */
add_filter( 'woocommerce_gateway_title', function( $title, $id ) {
	if ( 'cod' === $id && 'Cash on Delivery' === $title ) {
		return __( 'Cash on Delivery', 'motordz' );
	}
	return $title;
}, 10, 2 );

add_filter( 'woocommerce_gateway_description', function( $description, $id ) {
	/*
	 * WooCommerce runs the stored description through wp_kses_post() BEFORE
	 * applying this filter, which encodes the bare ampersand in "inspection &
	 * delivery" as "&amp;". Comparing against the raw option value alone would
	 * therefore never match, so the incoming string is decoded first.
	 */
	if ( 'cod' === $id && 'Pay in cash upon engine inspection & delivery.' === html_entity_decode( $description, ENT_QUOTES, 'UTF-8' ) ) {
		return __( 'Pay in cash upon engine inspection & delivery.', 'motordz' );
	}
	return $description;
}, 10, 2 );

/**
 * Translate Checkout Privacy Policy Text into English.
 */
add_filter( 'woocommerce_get_privacy_policy_text', function( $text ) {
	return __( 'Your personal data will be used to process your order and coordinate engine shipping in accordance with our privacy policy.', 'motordz' );
} );

/* ============================================================
 * 13. POLYLANG DYNAMIC STRING REGISTRATION
 * ============================================================ */
/**
 * Register translatable Customizer values with Polylang's string translation.
 *
 * Only settings whose value is human-readable prose is listed. URLs (social
 * profiles, images) and numeric thresholds are deliberately excluded: they are
 * not language-dependent, and registering them clutters the translator UI with
 * strings that must be copied verbatim.
 *
 * The registered value is the CURRENT theme mod, so re-saving the Customizer in
 * a different language is what makes a string appear for translation. Keys must
 * match the setting ids registered in inc/customizer.php.
 */
function motordz_register_polylang_strings() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	// setting id => translator-facing label. Multiline values pass $multiline = true.
	$keys = array(
		'address'                => array( 'Address', false ),
		'contact_form_shortcode' => array( 'Contact Form Shortcode', false ),
		'email'                  => array( 'Email', false ),
		'hero_badge'             => array( 'Hero Badge', false ),
		'hero_subtitle'          => array( 'Hero Subtitle', true ),
		'hero_title'             => array( 'Hero Title', true ),
		'hours'                  => array( 'Business Hours', false ),
		'monthly_engines'        => array( 'Monthly Shipped Count', false ),
		'phone'                  => array( 'Phone Number', false ),
		'shipping_note'          => array( 'Shipping Note', true ),
		'stat_brands'            => array( 'Stat Brands', false ),
		'stat_engines'           => array( 'Stat Engines', false ),
		'stat_models'            => array( 'Stat Models', false ),
		'stat_warranty'          => array( 'Stat Warranty', false ),
		'warranty_text'          => array( 'Warranty Guarantee Text', true ),
		'warranty_tiers'         => array( 'Warranty Tiers', true ),
	);

	foreach ( $keys as $key => $args ) {
		$val = get_theme_mod( $key );
		if ( ! empty( $val ) && is_string( $val ) ) {
			pll_register_string( 'motordz_' . $key, $val, 'MotorDZ Theme Options', $args[1] );
		}
	}
}
add_action( 'init', 'motordz_register_polylang_strings' );

/**
 * Localize product category names without duplicating the terms.
 *
 * product_cat is intentionally NOT a translated taxonomy: one "Petrol Engines"
 * term keeps a single product set, one archive URL and one stock count per
 * category, which is what the shop owner wants to maintain. The cost is that
 * the term NAME is stored once, in English, and would otherwise render in
 * English on the Arabic and French pages.
 *
 * The stock category names already exist as msgids in the theme catalogs (they
 * are the same strings used by motordz_static_engine_types()), so they are run
 * through gettext here. Names the shop owner invents later simply fall through
 * unchanged — add them to the .po files to translate them.
 *
 * translate() is used rather than __() because the argument is a variable: a
 * variable cannot be extracted by the string scanner, and passing one to __()
 * would falsely signal that it can be.
 *
 * @param string $name Term name.
 * @param WP_Term|int|null $term Term object, when available.
 * @return string
 */
function motordz_translate_product_cat_name( $name, $term = null ) {
	if ( ! is_string( $name ) || '' === $name ) {
		return $name;
	}

	// Only touch product categories; other taxonomies are translated by Polylang.
	if ( $term instanceof WP_Term && 'product_cat' !== $term->taxonomy ) {
		return $name;
	}

	return translate( $name, 'motordz' ); // phpcs:ignore WordPress.WP.I18n.LowLevelTranslationFunction,WordPress.WP.I18n.NonSingularStringLiteralText
}
add_filter( 'term_name', 'motordz_translate_product_cat_name', 10, 2 );

/**
 * Localize the category name in single-term contexts (archive titles, widgets).
 *
 * @param WP_Term|mixed $term Term object.
 * @return WP_Term|mixed
 */
function motordz_translate_term_object( $term ) {
	if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy && ! is_admin() ) {
		$term->name = translate( $term->name, 'motordz' ); // phpcs:ignore WordPress.WP.I18n.LowLevelTranslationFunction,WordPress.WP.I18n.NonSingularStringLiteralText
	}
	return $term;
}
add_filter( 'get_product_cat', 'motordz_translate_term_object' );


