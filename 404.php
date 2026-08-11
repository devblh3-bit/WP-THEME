<?php
/**
 * The template for displaying 404 (not found) pages.
 *
 * @package MotorDZ
 */

get_header();
?>

<main class="md-container error-404-main">
	<div class="error-404-inner">
		<div class="text-gradient-brand error-404-code">404</div>

		<div class="error-404-icon"><?php echo motordz_icon( 'cog' ); // phpcs:ignore ?></div>

		<h1 class="font-display error-404-title"><?php esc_html_e( 'Engine Not Found', 'motordz' ); ?></h1>
		<p class="section-subtitle error-404-subtitle"><?php esc_html_e( 'The page you are looking for has been moved or is no longer available. Search for your engine directly or return home.', 'motordz' ); ?></p>

		<div class="error-404-search">
			<?php get_search_form(); ?>
		</div>

		<div class="hero-ctas hero-ctas-flush">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">
				<?php echo motordz_icon( 'home' ); // phpcs:ignore ?>
				<span><?php esc_html_e( 'Back to Home', 'motordz' ); ?></span>
			</a>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-outline">
					<?php echo motordz_icon( 'layout-grid' ); // phpcs:ignore ?>
					<span><?php esc_html_e( 'Browse Engines', 'motordz' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
