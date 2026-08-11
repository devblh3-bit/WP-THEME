<?php
/**
 * Template part: Compact trust bar (condensed "Why Choose MotorDZ").
 *
 * Sits directly under the hero — 4 trust signals in a horizontal strip:
 * pre-shipping inspection, real warranty, palletized shipping, expert support.
 *
 * @package MotorDZ
 */

$md_trust = array(
        array(
                'icon'  => 'activity',
                'title' => __( 'Tested Before Shipping', 'motordz' ),
                'desc'  => __( 'Compression, leaks & rotation', 'motordz' ),
        ),
        array(
                'icon'  => 'shield-check',
                'title' => __( 'Real Warranty', 'motordz' ),
                'desc'  => __( 'Up to 24 Months', 'motordz' ),
        ),
        array(
                'icon'  => 'truck',
                'title' => __( 'Palletized Shipping', 'motordz' ),
                'desc'  => __( 'All 58 Wilayas', 'motordz' ),
        ),
        array(
                'icon'  => 'headphones',
                'title' => __( 'Expert Support', 'motordz' ),
                'desc'  => __( 'Before & After Purchase', 'motordz' ),
        ),
);
?>

<section class="trust-bar-section">
        <div class="md-container">
                <div class="trust-bar-grid">
                        <?php foreach ( $md_trust as $md_item ) : ?>
                                <div class="trust-bar-item">
                                        <div class="trust-bar-icon"><?php echo motordz_icon( $md_item['icon'] ); // phpcs:ignore ?></div>
                                        <div class="trust-bar-text">
                                                <div class="trust-bar-title"><?php echo esc_html( $md_item['title'] ); ?></div>
                                                <div class="trust-bar-desc"><?php echo esc_html( $md_item['desc'] ); ?></div>
                                        </div>
                                </div>
                        <?php endforeach; ?>
                </div>
        </div>
</section>
