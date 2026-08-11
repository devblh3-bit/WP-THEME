<?php
/**
 * The Template for displaying product archives (the shop / engine catalog).
 *
 * Overrides woocommerce/archive-product.php. Adds an engine-focused page hero
 * and an optional shop-sidebar (engine filters) beside the product loop.
 *
 * @package MotorDZ
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$has_sidebar = is_active_sidebar( 'shop-sidebar' ) || function_exists( 'motordz_render_shop_filters' );
?>

<div class="page-hero">
	<div class="md-container">
		<span class="section-label"><?php esc_html_e( 'Engine Catalog', 'motordz' ); ?></span>
		<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
			<h1 class="font-display"><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>

		<?php
		$shop_desc = '';
		if ( is_shop() && wc_get_page_id( 'shop' ) ) {
			$shop_page = get_post( wc_get_page_id( 'shop' ) );
			if ( $shop_page && $shop_page->post_content ) {
				$shop_desc = $shop_page->post_content;
			}
		}
		if ( $shop_desc ) {
			echo '<p class="section-subtitle">' . esc_html( wp_strip_all_tags( wp_trim_words( $shop_desc, 30 ) ) ) . '</p>';
		} else {
			echo '<p class="section-subtitle">' . esc_html__( 'Tested & guaranteed complete engines — ready to mount. Use filters to find the compatible match for your vehicle.', 'motordz' ) . '</p>';
		}
		?>
	</div>
</div>

<?php
/**
 * woocommerce_before_main_content hook prints our .md-container wrapper open.
 */
do_action( 'woocommerce_before_main_content' );
?>

<div class="shop-layout<?php echo $has_sidebar ? ' has-sidebar' : ''; ?>">

	<div class="shop-main">
		<?php
		/*
		 * The controls bar renders in both states.
		 *
		 * It used to live inside the woocommerce_product_loop() branch, so filtering
		 * down to zero results removed the "Search Filters" button along with it. The
		 * sidebar is position:fixed off-canvas at every width and that button is the
		 * only thing that opens it, so an empty result was a dead end: no way to relax
		 * the filter, and no way to clear it short of editing the URL.
		 *
		 * WooCommerce's result count and ordering dropdown are meaningless with no
		 * products, so woocommerce_before_shop_loop only fires when there are some —
		 * the button is what has to survive.
		 */
		$md_has_products = woocommerce_product_loop();
		?>

		<div class="shop-controls-bar">
			<button type="button" id="motordz-toggle-filters" class="btn-outline motordz-filter-toggle-btn">
				<?php echo motordz_icon( 'sliders' ); // phpcs:ignore ?>
				<span><?php esc_html_e( 'Search Filters', 'motordz' ); ?></span>
			</button>
			<?php
			if ( $md_has_products ) {
				do_action( 'woocommerce_before_shop_loop' );
			}
			?>
		</div>

		<?php
		if ( $md_has_products ) {

			woocommerce_product_loop_start();

			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}

			woocommerce_product_loop_end();

			do_action( 'woocommerce_after_shop_loop' );

		} else {
			?>
			<div class="text-center empty-products-state">
				<div class="empty-products-icon"><?php echo motordz_icon( 'package-x' ); // phpcs:ignore ?></div>
				<h3 class="font-display"><?php esc_html_e( 'No matching engines found', 'motordz' ); ?></h3>
				<p class="section-subtitle"><?php esc_html_e( 'Try adjusting your filters or contact us so we can find your required engine.', 'motordz' ); ?></p>

				<?php
				/*
				 * Offer the way out directly, rather than making the visitor find the
				 * filter drawer and untick what they set. Only shown when a filter is
				 * actually responsible for the empty result — an empty shop with no
				 * filters applied has nothing to reset.
				 */
				if ( function_exists( 'motordz_has_active_filters' ) && motordz_has_active_filters() ) :
					?>
					<div class="empty-products-actions">
						<button type="button" class="btn-outline motordz-filter-toggle-btn" id="motordz-toggle-filters-empty">
							<?php echo motordz_icon( 'sliders' ); // phpcs:ignore ?>
							<span><?php esc_html_e( 'Adjust Filters', 'motordz' ); ?></span>
						</button>
						<a href="<?php echo esc_url( motordz_clear_filters_url() ); ?>" class="btn-primary">
							<?php esc_html_e( 'Clear All Filters', 'motordz' ); ?>
						</a>
					</div>
					<?php
				endif;
				?>
			</div>
			<?php
			do_action( 'woocommerce_no_products_found' );
		}
		?>
	</div>

	<?php if ( $has_sidebar ) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>

</div>

<?php
do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
