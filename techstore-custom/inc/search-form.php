<?php
/**
 * Product search form (real WooCommerce product search).
 *
 * Usage: techstore_custom_product_search_form();
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output a search form that searches WooCommerce products and, with JS
 * enabled, shows live product suggestions under the field.
 */
function techstore_custom_product_search_form() {
	$placeholder = __( 'Search products…', 'techstore-custom' );
	$field_id    = 'ts-search-' . wp_unique_id();
	?>
	<form role="search" method="get" class="ts-search-form ts-search js-ts-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $field_id ); ?>">
			<?php echo esc_html__( 'Search products', 'techstore-custom' ); ?>
		</label>
		<input
			type="search"
			id="<?php echo esc_attr( $field_id ); ?>"
			class="ts-search__input js-ts-search-input"
			name="s"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			autocomplete="off"
			minlength="2"
		/>
		<input type="hidden" name="post_type" value="product" />
		<button type="submit" class="ts-search__submit" aria-label="<?php echo esc_attr__( 'Search', 'techstore-custom' ); ?>">
			<?php techstore_custom_get_icon( 'search' ); ?>
		</button>
		<div class="ts-search__results js-ts-search-results" hidden></div>
	</form>
	<?php
}

/**
 * AJAX endpoint for live search suggestions.
 * Registered in inc/ajax.php and enqueued with the main script.
 */
