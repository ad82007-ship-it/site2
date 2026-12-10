<?php
/**
 * WooCommerce wrapper: keeps WooCommerce inside the theme container so
 * native Woo templates (cart, checkout, account, single product) render
 * with the theme layout without overriding them.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ts-container ts-container--woo">
	<?php woocommerce_content(); ?>
</div>

<?php
get_footer();
