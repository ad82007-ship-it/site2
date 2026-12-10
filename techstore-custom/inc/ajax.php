<?php
/**
 * AJAX handlers: live product search.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'techstore_custom_localize_ajax' );
/**
 * Expose AJAX URL and nonce to the theme script.
 */
function techstore_custom_localize_ajax() {
	wp_localize_script(
		'techstore-custom-main',
		'techstoreAjax',
		array(
			'url'   => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'ts_search_nonce' ),
		)
	);
}

add_action( 'wp_ajax_ts_product_search', 'techstore_custom_ajax_product_search' );
add_action( 'wp_ajax_nopriv_ts_product_search', 'techstore_custom_ajax_product_search' );
/**
 * Live product search: returns a small list of matching products.
 */
function techstore_custom_ajax_product_search() {
	check_ajax_referer( 'ts_search_nonce', 'nonce' );

	$term = isset( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';

	if ( mb_strlen( $term ) < 2 || ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_success( array( 'html' => '' ) );
	}

	$query = new WP_Query(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			's'                   => $term,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => array(
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => 'exclude-from-catalog',
					'operator' => 'NOT IN',
				),
			),
		)
	);

	ob_start();

	if ( ! $query->have_posts() ) {
		?>
		<div class="ts-search__empty"><?php esc_html_e( 'No products found. Press Enter for a full search.', 'techstore-custom' ); ?></div>
		<?php
	} else {
		?>
		<div class="ts-search__list">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$product = wc_get_product( get_the_ID() );
				if ( ! $product ) {
					continue;
				}
				?>
				<a class="ts-search__item" href="<?php echo esc_url( get_permalink() ); ?>">
					<span class="ts-search__thumb"><?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?></span>
					<span class="ts-search__info">
						<span class="ts-search__name"><?php echo esc_html( $product->get_name() ); ?></span>
						<span class="ts-search__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
					</span>
				</a>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
			<a class="ts-search__all" href="<?php echo esc_url( add_query_arg( array( 's' => $term, 'post_type' => 'product' ), home_url( '/' ) ) ); ?>">
				<?php esc_html_e( 'View all results', 'techstore-custom' ); ?>
			</a>
		</div>
		<?php
	}

	wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
