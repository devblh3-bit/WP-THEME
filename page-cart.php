<?php
/**
 * Template for displaying the WooCommerce Cart page.
 *
 * Loaded for the English page by WordPress' page-{slug} convention, and for the
 * translated pages by motordz_wc_page_template() in functions.php — their slugs
 * ("السلة", "panier") cannot be "cart", so the convention alone would drop them
 * onto page.php. Renaming this file means updating that filter too.
 *
 * @package MotorDZ
 */

get_header();
?>

<main class="md-wc-main md-cart-page">
	<div class="page-hero cart-hero">
		<div class="md-container">
			<span class="section-label"><?php esc_html_e( 'Engine Cart', 'motordz' ); ?></span>
			<h1 class="page-title"><?php esc_html_e( 'Shopping Cart', 'motordz' ); ?></h1>
			<p class="section-subtitle"><?php esc_html_e( 'Review your selected engines and proceed to checkout quickly and securely', 'motordz' ); ?></p>
		</div>
	</div>

	<div class="md-container">
		<div class="cart-content-wrapper">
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
