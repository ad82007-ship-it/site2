<?php
/**
 * Main fallback template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ts-container">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="ts-entry-header">
			<h1 class="ts-page-title"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'Latest articles', 'techstore-custom' ) ); ?></h1>
		</header>
	<?php endif; ?>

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
			<p><?php esc_html_e( 'There is no content to display yet.', 'techstore-custom' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
