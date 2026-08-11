<?php
/**
 * The template for displaying archive pages.
 *
 * @package MotorDZ
 */

get_header();
?>

<div class="page-hero">
	<div class="md-container">
		<span class="section-label"><?php esc_html_e( 'Archive', 'motordz' ); ?></span>
		<h1 class="font-display"><?php the_archive_title(); ?></h1>
		<?php
		$desc = get_the_archive_description();
		if ( $desc ) {
			echo '<p class="section-subtitle">' . wp_kses_post( $desc ) . '</p>';
		}
		?>
	</div>
</div>

<main class="md-container md-main-compact">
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
		<p class="section-subtitle"><?php esc_html_e( 'No posts found in this archive.', 'motordz' ); ?></p>
	<?php endif; ?>
</main>

<?php
get_footer();
