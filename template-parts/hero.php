<?php
/**
 * Template part: Hero section — Framed Workshop Window layout.
 *
 * Split layout: hero text on one side, a floating glass-framed video panel
 * with diagnostic HUD overlay on the other. Content is Customizer-driven.
 *
 * @package MotorDZ
 */

$md_badge    = motordz_get( 'hero_badge', __( 'Over 500 engines available for immediate delivery', 'motordz' ) );
$md_title    = motordz_get( 'hero_title', sprintf( '%1$s<br><span class="text-gradient-brand">%2$s</span>', __( 'Complete Engines', 'motordz' ), __( 'Ready to Mount', 'motordz' ) ) );
$md_subtitle = motordz_get( 'hero_subtitle', __( 'Factory-grade complete engines — tested, compression-checked & guaranteed. From Renault to Peugeot, Hyundai to Volkswagen, covering over 200 car models.', 'motordz' ) );

$md_shop = ( class_exists( 'WooCommerce' ) && wc_get_page_id( 'shop' ) > 0 ) ? get_permalink( wc_get_page_id( 'shop' ) ) : '#engine-types';

$md_stats = array(
        array( motordz_get( 'stat_engines', '+500' ), __( 'Engines Available', 'motordz' ) ),
        array( motordz_get( 'stat_models', '+200' ), __( 'Car Models Covered', 'motordz' ) ),
        array( motordz_get( 'stat_brands', '+35' ), __( 'Engine Brands', 'motordz' ) ),
        array( motordz_get( 'stat_warranty', '24 Months' ), __( 'Warranty', 'motordz' ) ),
);

$md_video = MOTORDZ_URI . '/assets/engine-strip.mp4';
?>

<section class="hero hero-split-wrap" id="hero">
        <div class="hero-glow"></div>
        <span class="floating-dot green d1"></span>
        <span class="floating-dot blue d2"></span>
        <span class="floating-dot green d3"></span>

        <div class="hero-split">
                <?php /* ===== TEXT COLUMN ===== */ ?>
                <div class="hero-text-col">
                        <?php /* Animation #2: hero-badge-pulse = engine idle heartbeat */ ?>
                        <span class="hero-badge hero-badge-pulse scroll-animate">
                                <span class="pulse-dot pulse-dot-fast"></span>
                                <?php echo esc_html( $md_badge ); ?>
                        </span>

                        <?php /* Animation #2: hero-title-glow = combustion breathing on the gradient line */ ?>
                        <h1 class="font-display scroll-animate" data-delay="100">
                                <?php
                                $md_title_glowsafe = str_replace( "text-gradient-brand", "text-gradient-brand hero-title-glow", $md_title );
                                echo wp_kses( $md_title_glowsafe, array( 'br' => array(), 'span' => array( 'class' => array() ) ) );
                                ?>
                        </h1>

                        <p class="hero-subtitle scroll-animate" data-delay="200"><?php echo esc_html( $md_subtitle ); ?></p>

                        <?php /* Feature #7: Compact engine search bar */ ?>
                        <form class="hero-search scroll-animate" data-delay="250" action="<?php echo esc_url( $md_shop ); ?>" method="get" role="search">
                                <div class="hero-search-input">
                                        <?php echo motordz_icon( 'search' ); // phpcs:ignore ?>
                                        <input type="search" name="s" placeholder="<?php esc_attr_e( 'Search engine code (K9K) or car model...', 'motordz' ); ?>" aria-label="<?php esc_attr_e( 'Search Engine', 'motordz' ); ?>">
                                        <input type="hidden" name="post_type" value="product">
                                        <button type="submit" class="btn-primary"><?php esc_html_e( 'Search', 'motordz' ); ?></button>
                                </div>
                        </form>

                        <div class="hero-ctas scroll-animate" data-delay="300">
                                <a href="#contact" class="btn-primary">
                                        <span><?php esc_html_e( 'Find Your Engine', 'motordz' ); ?></span>
                                        <?php echo motordz_icon( is_rtl() ? 'arrow-left' : 'arrow-right' ); // phpcs:ignore ?>
                                </a>
                                <a href="<?php echo esc_url( $md_shop ); ?>" class="btn-outline">
                                        <?php echo motordz_icon( 'layout-grid' ); // phpcs:ignore ?>
                                        <span><?php esc_html_e( 'Browse Engines', 'motordz' ); ?></span>
                                </a>
                        </div>

                        <div class="hero-stats scroll-animate" data-delay="400">
                                <?php foreach ( $md_stats as $stat ) : ?>
                                        <div class="hero-stat">
                                                <div class="hero-stat-value"><?php echo esc_html( $stat[0] ); ?></div>
                                                <div class="hero-stat-label"><?php echo esc_html( $stat[1] ); ?></div>
                                        </div>
                                <?php endforeach; ?>
                        </div>
                </div>

                <?php /* ===== FRAMED WORKSHOP WINDOW COLUMN ===== */ ?>
                <div class="workshop-frame-wrap scroll-animate" data-delay="200">
                        <div class="workshop-frame">
                                <video id="hero-engine-video" src="<?php echo esc_url( $md_video ); ?>" autoplay loop muted playsinline preload="auto"></video>
                                <div class="hud-grid"></div>
                                <div class="hud-scanline"></div>
                                <div class="hud-bracket tl"></div>
                                <div class="hud-bracket tr"></div>
                                <div class="hud-bracket bl"></div>
                                <div class="hud-bracket br"></div>
                                <div class="hud-status">
                                        <span class="hud-live-dot"></span>
                                        <span><?php esc_html_e( 'Live Inspection', 'motordz' ); ?></span>
                                </div>
                                <div class="hud-readout">
                                        <?php esc_html_e( 'Compression:', 'motordz' ); ?> <span class="hud-readout-ok">OK ✓</span>
                                </div>
                                <div class="hud-label">
                                        <?php esc_html_e( 'Pre-shipment Engine Test', 'motordz' ); ?>
                                        <span class="hud-label-icon">✓</span>
                                </div>
                        </div>
                </div>
        </div>
</section>
