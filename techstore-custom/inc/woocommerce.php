<?php
/**
 * WooCommerce integration: hooks, wrappers, AJAX pieces.
 *
 * All cart, checkout and account behaviour stays native WooCommerce —
 * this file only adjusts markup and styling around it.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare WooCommerce support.
 */
add_action( 'after_setup_theme', 'techstore_custom_woo_support' );
function techstore_custom_woo_support() {
	add_theme_support( 'woocommerce' );
}

/* -------------------------------------------------------------------------
 * Layout wrappers around WooCommerce pages
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

add_action( 'woocommerce_before_main_content', 'techstore_custom_woo_wrapper_start', 10 );
function techstore_custom_woo_wrapper_start() {
	$with_sidebar = ( is_shop() || is_product_category() || is_product_tag() )
		&& is_active_sidebar( 'sidebar-shop' );

	echo '<div class="' . esc_attr( $with_sidebar ? 'ts-layout-with-sidebar ts-woo-wrap' : 'ts-woo-wrap' ) . '">';
	echo '<div class="ts-woo-main">';
}

add_action( 'woocommerce_after_main_content', 'techstore_custom_woo_wrapper_end', 10 );
function techstore_custom_woo_wrapper_end() {
	echo '</div>';

	if ( ( is_shop() || is_product_category() || is_product_tag() ) && is_active_sidebar( 'sidebar-shop' ) ) {
		echo '<aside class="ts-sidebar" role="complementary">';
		dynamic_sidebar( 'sidebar-shop' );
		echo '</aside>';
	}

	echo '</div>';
}

/**
 * Custom breadcrumb args.
 *
 * @param array $args Breadcrumb args.
 * @return array
 */
function techstore_custom_breadcrumb_args( $args ) {
	$args['delimiter']   = '<span class="ts-crumb-sep">/</span>';
	$args['wrap_before'] = '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'techstore-custom' ) . '">';
	$args['wrap_after']  = '</nav>';
	$args['home']        = __( 'Home', 'techstore-custom' );
	return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'techstore_custom_breadcrumb_args' );

/* -------------------------------------------------------------------------
 * Shop page header: title + description without default duplicates
 * ---------------------------------------------------------------------- */

/**
 * Move sale badge inside the image wrapper position and keep native markup.
 */
add_filter( 'woocommerce_sale_flash', 'techstore_custom_sale_flash' );
function techstore_custom_sale_flash( $html ) {
	$html = str_replace( 'onsale', 'onsale ts-sale-badge', $html );
	return $html;
}

/**
 * Loop: show rating above the title for a consistent card layout.
 */
add_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );

/**
 * Change number of products per row / page.
 */
add_filter( 'loop_shop_columns', 'techstore_custom_loop_columns' );
function techstore_custom_loop_columns() {
	return 4;
}

add_filter( 'loop_shop_per_page', 'techstore_custom_loop_per_page' );
function techstore_custom_loop_per_page() {
	return 12;
}

/* -------------------------------------------------------------------------
 * Cart: update header count via native Woo fragments
 * ---------------------------------------------------------------------- */

/**
 * Refresh the header cart badge through native Woo cart fragments.
 *
 * @param array $fragments Fragment selector => HTML.
 * @return array
 */
function techstore_custom_cart_fragment( $fragments ) {
	$fragments['span.ts-cart-count'] = techstore_custom_cart_badge_html();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'techstore_custom_cart_fragment' );

/**
 * Header cart link (icon + count + label).
 */
function techstore_custom_cart_link() {
	if ( ! function_exists( 'WC' ) ) {
		return;
	}
	$label = __( 'Cart', 'techstore-custom' );
	printf(
		'<a class="ts-header-action ts-cart-link" href="%1$s" title="%2$s"><span class="ts-cart-icon" data-icon="cart">%3$s%4$s</span><span class="ts-header-action__label">%5$s</span></a>',
		esc_url( wc_get_cart_url() ),
		esc_attr__( 'View shopping cart', 'techstore-custom' ),
		techstore_custom_get_icon( 'cart', '', false ),
		techstore_custom_cart_badge_html(),
		esc_html( $label )
	);
}

/**
 * Cart badge markup as a string (for fragments and links).
 *
 * @return string
 */
function techstore_custom_cart_badge_html() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '';
	}
	$count = WC()->cart->get_cart_contents_count();
	return sprintf(
		'<span class="ts-cart-count" data-count="%1$d" aria-hidden="true">%2$s</span>',
		(int) $count,
		$count > 0 ? esc_html( techstore_custom_fa_num( $count ) ) : ''
	);
}

/* -------------------------------------------------------------------------
 * Products per page via AJAX needs the badge re-rendered; keep native
 * WooCommerce wc-cart-fragments behaviour (auto enqueued by Woo).
 * ---------------------------------------------------------------------- */

/**
 * Persian numerals helper for front-end display strings.
 *
 * @param mixed $number Number or string.
 * @return string
 */
function techstore_custom_fa_num( $number ) {
	$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $en, $fa, (string) $number );
}

/* -------------------------------------------------------------------------
 * Empty states
 * ---------------------------------------------------------------------- */

/**
 * Friendly empty state when a category/search has no products.
 */
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found', 10 );
add_action( 'woocommerce_no_products_found', 'techstore_custom_no_products_found', 10 );
function techstore_custom_no_products_found() {
	$is_search = is_search();
	?>
	<div class="ts-empty-state">
		<?php techstore_custom_get_icon( 'box' ); ?>
		<h2><?php echo esc_html( $is_search ? __( 'No products found', 'techstore-custom' ) : __( 'Nothing here yet', 'techstore-custom' ) ); ?></h2>
		<p>
			<?php
			if ( $is_search ) {
				esc_html_e( 'No products matched your search. Try a different keyword or browse the categories.', 'techstore-custom' );
			} else {
				esc_html_e( 'Products will appear here as soon as they are added in the store.', 'techstore-custom' );
			}
			?>
		</p>
		<?php if ( $is_search ) : ?>
			<form role="search" method="get" class="ts-search ts-search--page" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" class="ts-search__input" placeholder="<?php echo esc_attr__( 'Search products…', 'techstore-custom' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
				<input type="hidden" name="post_type" value="product" />
				<button type="submit" class="ts-search__submit" aria-label="<?php echo esc_attr__( 'Search', 'techstore-custom' ); ?>">
					<?php techstore_custom_get_icon( 'search' ); ?>
				</button>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Loop "add to cart" text — consistent strings for simple/variable/etc.
 * ---------------------------------------------------------------------- */

add_filter( 'woocommerce_product_add_to_cart_text', 'techstore_custom_add_to_cart_text', 10, 2 );
function techstore_custom_add_to_cart_text( $text, $product ) {
	if ( $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return __( 'Add to cart', 'techstore-custom' );
	}
	return $text;
}
