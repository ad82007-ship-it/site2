<?php
/**
 * 404 template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ts-container">
	<div class="ts-404">
		<div class="ts-404__code" aria-hidden="true"><?php echo esc_html( techstore_custom_fa_num( '404' ) ); ?></div>
		<h1><?php esc_html_e( 'Page not found', 'techstore-custom' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for does not exist or has moved. Try a search:', 'techstore-custom' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:24px;">
			<a class="ts-btn ts-btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'techstore-custom' ); ?></a>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="ts-btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Go to shop', 'techstore-custom' ); ?></a>
			<?php endif; ?>
		</p>
	</div>
</div>

<?php
get_footer();
