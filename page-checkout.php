<?php
/**
 * Template for displaying the WooCommerce Checkout page.
 *
 * Loaded for the English page by WordPress' page-{slug} convention, and for the
 * translated pages by motordz_wc_page_template() in functions.php — their slugs
 * ("الدفع", "commander") cannot be "checkout", so the convention alone would
 * drop them onto page.php. Renaming this file means updating that filter too.
 *
 * @package MotorDZ
 */

get_header();
?>

<main class="md-wc-main md-checkout-page">
	<div class="page-hero checkout-hero">
		<div class="md-container">
			<span class="section-label"><?php esc_html_e( 'Order Checkout', 'motordz' ); ?></span>
			<h1 class="page-title"><?php esc_html_e( 'Shipping & Payment Details', 'motordz' ); ?></h1>
			<p class="section-subtitle"><?php esc_html_e( 'Enter your details to have your complete plug-and-play engine delivered directly to your door with guaranteed quality', 'motordz' ); ?></p>
			
			<div class="checkout-trust-chips">
				<span class="checkout-trust-chip"><?php echo motordz_icon( 'shield-check' ); // phpcs:ignore ?> <?php esc_html_e( 'Fully Tested & Inspected Engines', 'motordz' ); ?></span>
				<span class="checkout-trust-chip"><?php echo motordz_icon( 'truck' ); // phpcs:ignore ?> <?php esc_html_e( 'Pallet Freight Shipping across 58 Wilayas', 'motordz' ); ?></span>
				<span class="checkout-trust-chip"><?php echo motordz_icon( 'banknote' ); // phpcs:ignore ?> <?php esc_html_e( 'Cash on Delivery upon Engine Inspection', 'motordz' ); ?></span>
			</div>
		</div>
	</div>

	<div class="md-container">
		<div class="checkout-content-wrapper">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</main>

<?php
get_footer();
