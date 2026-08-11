<?php
/**
 * The template for displaying a single blog post.
 *
 * @package MotorDZ
 */

get_header();
?>

<main class="md-container md-main-listing" id="single-post">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

			<header class="post-header">
				<div class="post-card-meta">
					<?php
					printf(
						/* translators: 1: post date, 2: author name. */
						esc_html__( '%1$s • By %2$s', 'motordz' ),
						esc_html( get_the_date() ),
						esc_html( get_the_author() )
					);
					?>
				</div>
				<h1 class="font-display"><?php the_title(); ?></h1>
				<?php if ( has_category() ) : ?>
					<div class="compat-list compat-list-post-spaced">
						<?php
						foreach ( get_the_category() as $cat ) {
							echo '<a class="compat-chip" href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
						}
						?>
					</div>
				<?php endif; ?>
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

			<?php if ( has_tag() ) : ?>
				<footer class="post-footer">
					<div class="compat-list compat-list-post">
						<?php
						foreach ( get_the_tags() as $tag ) {
							echo '<a class="spec-pill" href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">#' . esc_html( $tag->name ) . '</a>';
						}
						?>
					</div>
				</footer>
			<?php endif; ?>
		</article>

		<nav class="post-navigation">
			<?php
			$prev = get_previous_post();
			$next = get_next_post();
			if ( $prev ) {
				echo '<a class="btn-outline" href="' . esc_url( get_permalink( $prev ) ) . '">' . motordz_icon( 'chevron-left' ) . '<span>' . esc_html__( 'Previous', 'motordz' ) . '</span></a>';
			}
			if ( $next ) {
				echo '<a class="btn-outline" href="' . esc_url( get_permalink( $next ) ) . '"><span>' . esc_html__( 'Next', 'motordz' ) . '</span>' . motordz_icon( 'chevron-right' ) . '</a>';
			}
			?>
		</nav>

		<?php
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
