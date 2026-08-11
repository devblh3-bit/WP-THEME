<?php
/**
 * The template for displaying all single pages.
 *
 * @package MotorDZ
 */

get_header();
?>

<main class="md-container md-main-listing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-page' ); ?>>

			<header class="page-hero page-hero-tight">
				<h1 class="font-display"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-thumbnail">
					<?php the_post_thumbnail( 'engine-large', array( 'style' => 'width:100%;height:auto;opacity:.9;' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content entry-content-narrow">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'motordz' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
