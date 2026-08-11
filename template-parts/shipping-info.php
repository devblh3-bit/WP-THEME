<?php
/**
 * Template part: Shipping info — specialized heavy freight for engines.
 *
 * @package MotorDZ
 */

$md_threshold = motordz_get( 'free_shipping_threshold', '200,000' );
$md_note      = motordz_get( 'shipping_note', __( 'Palletized shipping to all wilayas — delivery within 3 to 7 days', 'motordz' ) );
$md_monthly   = motordz_get( 'monthly_engines', '+120 Engines' );
$md_image     = motordz_get( 'shipping_image', '' );

$md_points = array(
	array( 'package', __( 'Wooden Pallet Packaging', 'motordz' ), __( 'Every engine is mounted on a pallet and tightly shrink-wrapped to support heavy weight (80–300 kg) during transit.', 'motordz' ) ),
	array( 'map', __( 'Nationwide Freight Delivery', 'motordz' ), __( 'All 58 wilayas covered with a reliable heavy freight logistics network from warehouse directly to your workshop.', 'motordz' ) ),
	array( 'shield', __( 'Insured Transit', 'motordz' ), __( 'Engines are fully insured throughout transit — any transport damage is 100% covered by us.', 'motordz' ) ),
);
?>

<section class="md-section" id="shipping">
	<div class="md-container">
		<div class="shipping-wrap">

			<div class="scroll-animate">
				<span class="section-label"><?php esc_html_e( 'Shipping & Delivery', 'motordz' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Specialized Freight', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'For Heavy Engines', 'motordz' ); ?></span></h2>
				<p class="section-subtitle section-subtitle-flush"><?php echo esc_html( $md_note ); ?></p>

				<div class="shipping-features">
					<?php foreach ( $md_points as $md_p ) : ?>
						<div class="shipping-feature">
							<div class="shipping-feature-icon"><?php echo motordz_icon( $md_p[0] ); // phpcs:ignore ?></div>
							<div>
								<h4 class="shipping-feature-title"><?php echo esc_html( $md_p[1] ); ?></h4>
								<p class="shipping-feature-desc"><?php echo esc_html( $md_p[2] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="shipping-stats-row">
					<div class="shipping-stat">
						<span class="shipping-stat-value"><?php echo esc_html( $md_threshold ); ?> <span class="shipping-stat-currency"><?php echo esc_html( function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : __( 'DZD', 'motordz' ) ); ?></span></span>
						<span class="shipping-stat-label"><?php esc_html_e( 'Free Shipping Threshold', 'motordz' ); ?></span>
					</div>
					<div class="shipping-stat">
						<span class="shipping-stat-value"><?php echo esc_html( $md_monthly ); ?></span>
						<span class="shipping-stat-label"><?php esc_html_e( 'Shipped Monthly', 'motordz' ); ?></span>
					</div>
				</div>
			</div>

			<div class="shipping-media scroll-animate" data-delay="150">
				<?php if ( $md_image ) : ?>
					<img src="<?php echo esc_url( $md_image ); ?>" alt="<?php esc_attr_e( 'Palletized Engine Shipping', 'motordz' ); ?>">
				<?php else : ?>
					<div class="shipping-media-placeholder">
						<span class="shipping-media-placeholder-icon"><?php echo motordz_icon( 'truck' ); // phpcs:ignore ?></span>
						<span class="shipping-media-placeholder-text"><?php esc_html_e( 'Heavy Freight To All Wilayas', 'motordz' ); ?></span>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
