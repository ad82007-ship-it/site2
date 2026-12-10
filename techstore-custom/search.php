<?php
/**
 * Search results template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();

$is_product_search = class_exists( 'WooCommerce' )
	&& isset( $_GET['post_type'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	&& 'product' === sanitize_text_field( wp_unslash( $_GET['post_type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<div class="ts-container">
	<header class="ts-entry-header">
		<h1 class="ts-page-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search results for: %s', 'techstore-custom' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>

		<?php if ( $is_product_search ) : ?>
			<ul class="products ts-products-grid columns-4">
				<?php
				while ( have_posts() ) :
					the_post();
					global $product;
					$product = wc_get_product( get_the_ID() );
					if ( ! $product ) {
						continue;
					}
					wc_get_template_part( 'content', 'product' );
				endwhile;
				?>
			</ul>
			<?php techstore_custom_pagination(); ?>
		<?php else : ?>
			<div class="ts-posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'product' === get_post_type() ) {
						continue;
					}
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
		<?php endif; ?>

	<?php else : ?>
		<div class="ts-empty-state">
			<?php techstore_custom_get_icon( 'search' ); ?>
			<h2><?php esc_html_e( 'No results found', 'techstore-custom' ); ?></h2>
			<p><?php esc_html_e( 'Try a different keyword, or browse the shop directly.', 'techstore-custom' ); ?></p>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<p><a class="ts-btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Go to shop', 'techstore-custom' ); ?></a></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
