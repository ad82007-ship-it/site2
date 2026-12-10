<?php
/**
 * Shared template helpers used across header, homepage and templates.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Section header with title and optional "view all" link.
 *
 * @param string $title    Section title.
 * @param string $more_url Optional link URL.
 * @param string $more_txt Optional link text.
 */
function techstore_custom_section_head( $title, $more_url = '', $more_txt = '' ) {
	?>
	<div class="ts-section__head">
		<h2 class="ts-section__title"><?php echo esc_html( $title ); ?></h2>
		<?php if ( $more_url ) : ?>
			<a class="ts-section__more" href="<?php echo esc_url( $more_url ); ?>">
				<?php echo esc_html( $more_txt ? $more_txt : __( 'View all', 'techstore-custom' ) ); ?>
				<?php techstore_custom_get_icon( 'arrow-left' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Display a WooCommerce shortcode as a homepage section, with a clean
 * empty state when there is nothing to show.
 *
 * @param string $title   Section title.
 * @param string $shortcode WooCommerce shortcode.
 * @param string $more_url Optional archive link for the section header.
 */
function techstore_custom_product_section( $title, $shortcode, $more_url = '' ) {
	$has_products = techstore_custom_shortcode_has_products( $shortcode );
	?>
	<section class="ts-section ts-section--products">
		<?php techstore_custom_section_head( $title, $has_products ? $more_url : '' ); ?>
		<?php if ( $has_products ) : ?>
			<div class="ts-products-grid">
				<?php echo do_shortcode( $shortcode ); ?>
			</div>
		<?php else : ?>
			<div class="ts-empty-state ts-empty-state--compact">
				<?php techstore_custom_get_icon( 'box' ); ?>
				<p><?php esc_html_e( 'No products in this section yet.', 'techstore-custom' ); ?></p>
			</div>
		<?php endif; ?>
	</section>
	<?php
}

/**
 * Check whether a WooCommerce products shortcode will return anything.
 * Runs a lightweight query with the same args as the shortcode.
 *
 * @param string $shortcode Shortcode string, e.g. [products limit="8" columns="4" best_selling="yes"].
 * @return bool
 */
function techstore_custom_shortcode_has_products( $shortcode ) {
	if ( ! function_exists( 'WC' ) ) {
		return false;
	}

	// Extract shortcode attributes.
	if ( ! preg_match( '/\[products([^\]]*)\]/', $shortcode, $m ) ) {
		return false;
	}

	$atts = shortcode_parse_atts( $m[1] );
	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
		'tax_query'           => array( array( 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'exclude-from-catalog', 'operator' => 'NOT IN' ) ),
	);

	if ( ! empty( $atts['best_selling'] ) ) {
		$args['meta_key'] = 'total_sales';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
	}

	if ( ! empty( $atts['on_sale'] ) ) {
		$sale_ids = array_filter( array_map( 'absint', array_merge( wc_get_product_ids_on_sale(), wc_get_product_ids_on_sale( true ) ) ) );
		if ( empty( $sale_ids ) ) {
			return false;
		}
		$args['post__in'] = $sale_ids;
	}

	if ( ! empty( $atts['category'] ) ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => array_map( 'trim', explode( ',', $atts['category'] ) ),
		);
	}

	$query = new WP_Query( $args );
	return $query->have_posts();
}

/**
 * Homepage categories grid from real WooCommerce product categories.
 */
function techstore_custom_home_categories() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}

	$hide_empty = 1; // Hide empty categories on homepage for a clean look.

	$args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => $hide_empty,
		'number'     => 8,
		'parent'     => 0,
	);

	$terms = get_terms( $args );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return;
	}
	?>
	<section class="ts-section ts-section--categories">
		<?php techstore_custom_section_head( __( 'Browse categories', 'techstore-custom' ), get_permalink( wc_get_page_id( 'shop' ) ) ); ?>
		<div class="ts-categories">
			<?php foreach ( $terms as $term ) : ?>
				<a class="ts-category-card" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
					<?php
					$thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
					if ( $thumb_id ) {
						echo wp_get_attachment_image( $thumb_id, 'thumbnail', false, array( 'alt' => esc_attr( $term->name ) ) );
					} else {
						echo '<span class="ts-category-card__icon">' . techstore_custom_get_icon( 'chip', '', false ) . '</span>';
					}
					?>
					<span class="ts-category-card__name"><?php echo esc_html( $term->name ); ?></span>
					<span class="ts-category-card__count">
						<?php
						$count = (int) $term->count;
						/* translators: %s: number of products. */
						echo esc_html( sprintf( _n( '%s product', '%s products', $count, 'techstore-custom' ), techstore_custom_fa_num( number_format_i18n( $count ) ) ) );
					?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}
