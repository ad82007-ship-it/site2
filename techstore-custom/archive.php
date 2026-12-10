<?php
/**
 * Generic archive template (categories, tags, dates, authors).
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ts-container">
	<header class="ts-entry-header">
		<?php the_archive_title( '<h1 class="ts-page-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="ts-post-card__meta">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="ts-posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>
		<?php techstore_custom_pagination(); ?>
	<?php else : ?>
		<div class="ts-empty-state">
			<h2><?php esc_html_e( 'Nothing found', 'techstore-custom' ); ?></h2>
			<p><?php esc_html_e( 'There is no content in this archive yet.', 'techstore-custom' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
