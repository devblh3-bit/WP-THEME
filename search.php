<?php
/**
 * The template for displaying search results.
 *
 * @package MotorDZ
 */

get_header();
?>

<div class="page-hero">
	<div class="md-container">
		<span class="section-label"><?php esc_html_e( 'Search Results', 'motordz' ); ?></span>
		<h1 class="font-display">
			<?php
			/* translators: %s: search query. */
			printf(
				wp_kses( __( 'Results for: <span class="text-gradient-brand">%s</span>', 'motordz' ), array( 'span' => array( 'class' => array() ) ) ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<div class="search-page-form-wrap"><?php get_search_form(); ?></div>
	</div>
</div>

<main class="md-container md-main-compact">
	<?php if ( have_posts() ) : ?>
		<ul class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();

				// Engine products get a richer card.
				if ( 'product' === get_post_type() && class_exists( 'WooCommerce' ) ) {
					global $product;
					$product = wc_get_product( get_the_ID() );
					wc_get_template_part( 'content', 'product' );
					continue;
				}
				?>
				<li <?php post_class( 'post-card' ); ?>>
					<a href="<?php the_permalink(); ?>" class="post-card-media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'engine-card' ); ?>
						<?php else : ?>
							<span class="md-media-placeholder"><?php echo motordz_icon( 'file-text' ); // phpcs:ignore ?></span>
						<?php endif; ?>
					</a>
					<div class="post-card-body">
						<div class="post-card-meta"><?php echo esc_html( get_post_type() ); ?> • <?php echo esc_html( get_the_date() ); ?></div>
						<h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="post-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>

		<?php motordz_pagination(); ?>

	<?php else : ?>
		<div class="text-center md-empty-state">
			<div class="md-empty-state-icon"><?php echo motordz_icon( 'search-x' ); // phpcs:ignore ?></div>
			<h3 class="font-display"><?php esc_html_e( 'No results found', 'motordz' ); ?></h3>
			<p class="section-subtitle"><?php esc_html_e( 'Try searching by engine code or car model, or browse all engines.', 'motordz' ); ?></p>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-primary md-mt-lg">
					<?php echo motordz_icon( 'layout-grid' ); // phpcs:ignore ?>
					<span><?php esc_html_e( 'Browse All Engines', 'motordz' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
