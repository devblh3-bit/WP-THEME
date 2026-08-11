<?php
/**
 * Template part: Featured engines.
 *
 * 3-column grid of engine cards. With WooCommerce active it pulls real featured
 * products (rendered via content-product.php so the engine spec pills appear).
 * Without WooCommerce it shows three realistic Algerian-market fallback engines.
 *
 * @package MotorDZ
 */

$md_query = motordz_get_featured_engines( 6 );
$md_shop  = ( class_exists( 'WooCommerce' ) && wc_get_page_id( 'shop' ) > 0 ) ? get_permalink( wc_get_page_id( 'shop' ) ) : '#';
?>

<section class="md-section relative overflow-hidden" id="featured-engines">
        <div class="hero-glow hero-glow-engines"></div>

        <div class="md-container relative md-container-front">
                <div class="section-head scroll-animate">
                        <div class="flex-between">
                                <div>
                                        <span class="section-label"><?php esc_html_e( 'Most Requested', 'motordz' ); ?></span>
                                        <h2 class="section-title"><?php esc_html_e( 'Featured', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'Engines', 'motordz' ); ?></span></h2>
                                </div>
                                <a href="<?php echo esc_url( $md_shop ); ?>" class="btn-outline">
                                        <span><?php esc_html_e( 'View All Engines', 'motordz' ); ?></span>
                                        <?php echo motordz_icon( is_rtl() ? 'arrow-left' : 'arrow-right' ); // phpcs:ignore ?>
                                </a>
                        </div>
                </div>

                <ul class="engines-grid">
                        <?php if ( $md_query && $md_query->have_posts() ) : ?>
                                <?php
                                while ( $md_query->have_posts() ) :
                                        $md_query->the_post();
                                        global $product;
                                        if ( $product ) {
                                                wc_get_template_part( 'content', 'product' );
                                        }
                                endwhile;
                                wp_reset_postdata();
                                ?>
                        <?php else : ?>
                                <?php
                                // Static fallback — realistic complete-engine listings for the market.
                                $md_fallback = array(
                                        array(
                                                'brand'     => 'RENAULT',
                                                'title'     => 'Renault K9K 1.5 dCi Engine — Symbol & Logan',
                                                'specs'     => array( '1.5L', '90 HP', 'Diesel' ),
                                                'compat'    => 'Symbol, Logan, Sandero, Clio',
                                                'price'     => '185,000 DZD',
                                                'old'       => '210,000 DZD',
                                                'condition' => array( 'Rebuilt', 'engine-condition-rebuilt' ),
                                                'warranty'  => '12 Months Warranty',
                                                'icon'      => 'cog',
                                        ),
                                        array(
                                                'brand'     => 'PEUGEOT / CITROEN',
                                                'title'     => 'Peugeot 2.0 HDi Engine (DW10TD) — 206, 307, Partner',
                                                'specs'     => array( '2.0L', '110 HP', 'Diesel' ),
                                                'compat'    => '206, 307, 406, Partner, Berlingo',
                                                'price'     => '215,000 DZD',
                                                'old'       => '',
                                                'condition' => array( 'New / Zero KM', 'engine-condition-new' ),
                                                'warranty'  => '24 Months Warranty',
                                                'icon'      => 'check-circle',
                                        ),
                                        array(
                                                'brand'     => 'VOLKSWAGEN',
                                                'title'     => 'Volkswagen 1.9 TDI Engine (BKC / BXE / BLS) — Golf & Caddy',
                                                'specs'     => array( '1.9L', '105 HP', 'Diesel' ),
                                                'compat'    => 'Golf 5, Caddy, Leon, Octavia',
                                                'price'     => '240,000 DZD',
                                                'old'       => '265,000 DZD',
                                                'condition' => array( 'Rebuilt', 'engine-condition-rebuilt' ),
                                                'warranty'  => '18 Months Warranty',
                                                'icon'      => 'shield',
                                        ),
                                        array(
                                                'brand'     => 'HYUNDAI / KIA',
                                                'title'     => 'Hyundai 1.4 CRDi Engine (D4FC) — Accent & Rio',
                                                'specs'     => array( '1.4L', '90 HP', 'Diesel' ),
                                                'compat'    => 'Accent RB, i20, Rio, Cerato',
                                                'price'     => '195,000 DZD',
                                                'old'       => '',
                                                'condition' => array( 'Tested Used', 'engine-condition-used' ),
                                                'warranty'  => '6 Months Warranty',
                                                'icon'      => 'clock',
                                        ),
                                );

                                foreach ( $md_fallback as $md_e ) :
                                        ?>
                                        <li class="engine-card scroll-animate">
                                                <div class="engine-card-media">
                                                        <div class="engine-card-media-placeholder">
                                                                <?php echo motordz_icon( $md_e['icon'] ); // phpcs:ignore ?>
                                                        </div>
                                                        <span class="engine-card-condition <?php echo esc_attr( $md_e['condition'][1] ); ?>"><?php echo esc_html( $md_e['condition'][0] ); ?></span>
                                                        <span class="engine-card-warranty warranty-badge"><?php echo motordz_icon( 'shield-check' ); // phpcs:ignore ?> <?php echo esc_html( $md_e['compat'] ); ?></span>
                                                </div>
                                                <div class="engine-card-body">
                                                        <div class="engine-card-brand"><?php echo esc_html( $md_e['brand'] ); ?></div>
                                                        <h3 class="engine-card-title"><a href="#contact"><?php echo esc_html( $md_e['title'] ); ?></a></h3>
                                                        <div class="engine-spec-pills">
                                                                <?php foreach ( $md_e['specs'] as $md_sp ) : ?>
                                                                        <span class="spec-pill"><?php echo esc_html( $md_sp ); ?></span>
                                                                <?php endforeach; ?>
                                                        </div>
                                                        <div class="engine-card-compat"><strong><?php esc_html_e( 'Fits:', 'motordz' ); ?></strong> <?php echo esc_html( $md_e['compat'] ); ?></div>
                                                        <div class="engine-card-footer">
                                                                <div class="engine-card-price">
                                                                        <?php echo esc_html( $md_e['price'] ); ?>
                                                                        <?php if ( ! empty( $md_e['old'] ) ) : ?><del><?php echo esc_html( $md_e['old'] ); ?></del><?php endif; ?>
                                                                </div>
                                                                <a href="#contact" class="engine-add-btn">
                                                                        <?php echo motordz_icon( 'shopping-cart' ); // phpcs:ignore ?>
                                                                        <span><?php esc_html_e( 'Order Now', 'motordz' ); ?></span>
                                                                </a>
                                                        </div>
                                                </div>
                                        </li>
                                <?php endforeach; ?>
                        <?php endif; ?>
                </ul>
        </div>
</section>
