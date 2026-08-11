<?php
/**
 * Template part: Testimonials — reviews from engine buyers.
 *
 * Hardcoded reviews with star ratings, verified-buyer badges, and
 * location/role info for authenticity.
 *
 * @package MotorDZ
 */

$md_reviews = array(
        array(
                'name'     => 'Karim B.',
                'role'     => __( 'Car Owner', 'motordz' ),
                'city'     => __( 'Algiers', 'motordz' ),
                'stars'    => 5,
                'verified' => true,
                'engine'   => 'Renault K9K 1.5 dCi',
                'text'     => __( 'The Renault K9K engine arrived packaged on a pallet in excellent condition. The workshop installed it without any issue, and it is still running like new 8 months later. Highly recommended.', 'motordz' ),
        ),
        array(
                'name'     => 'Al-Amine Workshop',
                'role'     => __( 'Master Mechanic', 'motordz' ),
                'city'     => __( 'Oran', 'motordz' ),
                'stars'    => 5,
                'verified' => true,
                'engine'   => 'Peugeot DW10 2.0 HDi',
                'text'     => __( 'We have been buying engines from them for our customers for a year. The pre-shipping inspection is real — every engine comes with a compression report. That is what sets them apart.', 'motordz' ),
        ),
        array(
                'name'     => 'Sofiane L.',
                'role'     => __( 'Garage Owner', 'motordz' ),
                'city'     => __( 'Constantine', 'motordz' ),
                'stars'    => 4,
                'verified' => true,
                'engine'   => 'Volkswagen EA888 1.4 TSI',
                'text'     => __( 'A complete engine at a reasonable price with a 24-month warranty. Delivery took 5 days to Constantine and was well-organized. A smooth purchasing experience.', 'motordz' ),
        ),
);
?>

<section class="md-section" id="testimonials">
        <div class="md-container">
                <div class="section-head scroll-animate">
                        <span class="section-label"><?php esc_html_e( 'Customer Reviews', 'motordz' ); ?></span>
                        <h2 class="section-title"><?php esc_html_e( 'Proven Performance,', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'Satisfied Clients', 'motordz' ); ?></span></h2>
                        <p class="section-subtitle"><?php esc_html_e( 'Car owners and mechanics across Algeria who chose our complete engines.', 'motordz' ); ?></p>
                </div>

                <div class="testimonials-grid">
                        <?php
                        $i = 0;
                        foreach ( $md_reviews as $md_r ) :
                                $i++;
                                ?>
                                <article class="testimonial-card scroll-animate" data-delay="<?php echo esc_attr( $i * 120 ); ?>">
                                        <?php /* Verified buyer badge */ ?>
                                        <?php if ( ! empty( $md_r['verified'] ) ) : ?>
                                                <div class="testimonial-verified">
                                                        <?php echo motordz_icon( 'badge-check' ); // phpcs:ignore ?>
                                                        <span><?php esc_html_e( 'Verified Buyer', 'motordz' ); ?></span>
                                                </div>
                                        <?php endif; ?>

                                        <?php /* Star rating — fixed: no empty class="" */ ?>
                                        <div class="testimonial-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5', 'motordz' ), $md_r['stars'] ) ); ?>">
                                                <?php
                                                for ( $s = 1; $s <= 5; $s++ ) {
                                                        if ( $s <= $md_r['stars'] ) {
                                                                echo '<span>' . motordz_icon( 'star' ) . '</span>'; // phpcs:ignore
                                                        } else {
                                                                echo '<span class="empty">' . motordz_icon( 'star' ) . '</span>'; // phpcs:ignore
                                                        }
                                                }
                                                ?>
                                        </div>

                                        <p class="testimonial-text">"<?php echo esc_html( $md_r['text'] ); ?>"</p>

                                        <?php /* Engine purchased */ ?>
                                        <?php if ( ! empty( $md_r['engine'] ) ) : ?>
                                                <div class="testimonial-engine">
                                                        <?php echo motordz_icon( 'cog' ); // phpcs:ignore ?>
                                                        <span><?php echo esc_html( $md_r['engine'] ); ?></span>
                                                </div>
                                        <?php endif; ?>

                                        <div class="testimonial-author">
                                                <span class="testimonial-avatar"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $md_r['name'], 0, 1 ) : substr( $md_r['name'], 0, 1 ) ); ?></span>
                                                <div class="testimonial-author-info">
                                                        <div class="testimonial-name"><?php echo esc_html( $md_r['name'] ); ?></div>
                                                        <div class="testimonial-role">
                                                                <?php echo esc_html( $md_r['role'] ); ?>
                                                                <?php if ( ! empty( $md_r['city'] ) ) : ?>
                                                                        <span class="testimonial-city">• <?php echo esc_html( $md_r['city'] ); ?></span>
                                                                <?php endif; ?>
                                                        </div>
                                                </div>
                                        </div>
                                </article>
                        <?php endforeach; ?>
                </div>
        </div>
</section>
