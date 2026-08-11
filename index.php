<?php
/**
 * The main template file — universal fallback.
 *
 * WordPress requires every classic theme to ship an index.php. It is used
 * whenever no more-specific template (front-page, home, archive, single, page…)
 * matches the current query. For MotorDZ it renders the blog/posts index in the
 * same dark card grid used by archive.php.
 *
 * @package MotorDZ
 */

get_header();
?>

<?php if ( ! is_front_page() && ( is_home() || is_archive() || is_search() ) ) : ?>
	<div class="page-hero">
		<div class="md-container">
			<span class="section-label"><?php esc_html_e( 'Blog', 'motordz' ); ?></span>
			<h1 class="font-display">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Latest Articles', 'motordz' );
				}
				?>
			</h1>
		</div>
	</div>
<?php endif; ?>

<main class="md-container md-main-listing">
	<?php if ( have_posts() ) : ?>

		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<a href="<?php the_permalink(); ?>" class="post-card-media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'engine-card' ); ?>
						<?php else : ?>
							<span class="md-media-placeholder"><?php echo motordz_icon( 'image' ); // phpcs:ignore ?></span>
						<?php endif; ?>
					</a>
					<div class="post-card-body">
						<div class="post-card-meta"><?php echo esc_html( get_the_date() ); ?></div>
						<h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="post-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php motordz_pagination(); ?>

	<?php else : ?>
		<div class="text-center md-empty-state">
			<div class="md-empty-state-icon"><?php echo motordz_icon( 'file-text' ); // phpcs:ignore ?></div>
			<h3 class="font-display"><?php esc_html_e( 'No articles found', 'motordz' ); ?></h3>
			<p class="section-subtitle"><?php esc_html_e( 'No content has been published yet. Browse our complete engines in the shop.', 'motordz' ); ?></p>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-primary md-mt-lg">
					<?php echo motordz_icon( 'layout-grid' ); // phpcs:ignore ?>
					<span><?php esc_html_e( 'Browse Engines', 'motordz' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
