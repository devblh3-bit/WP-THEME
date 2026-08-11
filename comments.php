<?php
/**
 * The template for displaying comments.
 *
 * @package MotorDZ
 */

if ( post_password_required() ) {
	return;
}

/**
 * Custom comment markup callback.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Arguments.
 * @param int        $depth   Depth.
 */
function motordz_comment_callback( $comment, $args, $depth ) {
	?>
	<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'md-comment' ); ?>>
		<article class="glass-panel md-comment-card">
			<div class="md-comment-header">
				<span class="testimonial-avatar md-comment-avatar"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( get_comment_author(), 0, 1 ) : substr( get_comment_author(), 0, 1 ) ); ?></span>
				<div>
					<div class="testimonial-name md-comment-name"><?php comment_author(); ?></div>
					<div class="testimonial-role">
						<?php
						printf(
							/* translators: 1: date, 2: time. */
							esc_html__( '%1$s at %2$s', 'motordz' ),
							esc_html( get_comment_date() ),
							esc_html( get_comment_time() )
						);
						?>
					</div>
				</div>
			</div>

			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="testimonial-role md-comment-pending"><?php esc_html_e( 'Your comment is awaiting moderation.', 'motordz' ); ?></p>
			<?php endif; ?>

			<div class="comment-content entry-content md-comment-body">
				<?php comment_text(); ?>
			</div>

			<div class="md-comment-reply">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'depth'      => $depth,
							'max_depth'  => $args['max_depth'],
							'reply_text' => motordz_icon( 'reply' ) . ' ' . esc_html__( 'Reply', 'motordz' ),
							'class'      => 'spec-pill',
						)
					)
				);
				?>
			</div>
		</article>
	<?php
	// Note: closing </li> is handled by WP via end-callback.
}
?>

<section id="comments" class="comments-area comments-area-wrap">

	<?php if ( have_comments() ) : ?>
		<h2 class="font-display comments-title">
			<?php
			$md_count = get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s Comment', '%s Comments', $md_count, 'motordz' ) ),
				esc_html( number_format_i18n( $md_count ) )
			);
			?>
		</h2>

		<ol class="comment-list comment-list-plain">
			<?php
			wp_list_comments(
				array(
					'callback'    => 'motordz_comment_callback',
					'style'       => 'ol',
					'avatar_size' => 0,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => motordz_icon( 'chevron-left' ) . esc_html__( 'Older Comments', 'motordz' ),
				'next_text' => esc_html__( 'Newer Comments', 'motordz' ) . motordz_icon( 'chevron-right' ),
			)
		);
		?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="woocommerce-info"><?php esc_html_e( 'Comments are closed.', 'motordz' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'         => 'contact-form',
			'title_reply'        => esc_html__( 'Leave a Comment', 'motordz' ),
			'title_reply_before' => '<h3 class="font-display comment-reply-title">',
			'title_reply_after'  => '</h3>',
			'label_submit'       => esc_html__( 'Post Comment', 'motordz' ),
			'class_submit'       => 'btn-primary',
			'comment_field'      => '<div class="form-field form-field-mb"><label class="form-label" for="comment">' . esc_html__( 'Your Comment', 'motordz' ) . ' <span class="req">*</span></label><textarea id="comment" name="comment" rows="5" required></textarea></div>',
		)
	);
	?>
</section>
