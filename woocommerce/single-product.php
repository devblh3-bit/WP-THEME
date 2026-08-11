<?php
/**
 * The Template for displaying a single engine product.
 *
 * Overrides woocommerce/single-product.php. Keeps WC's standard hooks (so cart,
 * gallery, zoom and notices all work) but routes through our content-single-product.php.
 *
 * @package MotorDZ
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * woocommerce_before_main_content prints our .md-container wrapper open.
 */
do_action( 'woocommerce_before_main_content' );

while ( have_posts() ) {
	the_post();
	wc_get_template_part( 'content', 'single-product' );
}

do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
