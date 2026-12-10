<?php
/**
 * Single post template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();

$show_sidebar = is_active_sidebar( 'sidebar-blog' );
?>

<div class="ts-container <?php echo $show_sidebar ? 'ts-layout-with-sidebar' : ''; ?>">
	<div class="ts-main-col">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<header class="ts-entry-header">
					<h1 class="ts-page-title"><?php the_title(); ?></h1>
					<div class="ts-post-card__meta">
						<?php
						echo esc_html( get_the_date() );
						echo ' · ';
						echo esc_html( get_the_author() );
						?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="ts-post-card__thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>

				<div class="ts-entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="ts-pagination">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		<?php endwhile; ?>
	</div>

	<?php if ( $show_sidebar ) : ?>
		<aside class="ts-sidebar" role="complementary">
			<?php dynamic_sidebar( 'sidebar-blog' ); ?>
		</aside>
	<?php endif; ?>
</div>

<?php
get_footer();
