<?php
/**
 * Comments template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<div class="ts-comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="ts-comments__title">
			<?php
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'techstore-custom' ) ),
				esc_html( techstore_custom_fa_num( number_format_i18n( get_comments_number() ) ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => __( 'Previous', 'techstore-custom' ),
				'next_text' => __( 'Next', 'techstore-custom' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="ts-post-card__meta"><?php esc_html_e( 'Comments are closed.', 'techstore-custom' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'         => __( 'Leave a reply', 'techstore-custom' ),
			'label_submit'        => __( 'Submit comment', 'techstore-custom' ),
			'comment_notes_before' => '',
		)
	);
	?>
</div>
