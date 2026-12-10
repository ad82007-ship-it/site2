<?php
/**
 * TechStore Custom theme functions.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

define( 'TECHSTORE_CUSTOM_VERSION', '1.0.0' );
define( 'TECHSTORE_CUSTOM_DIR', get_template_directory() );
define( 'TECHSTORE_CUSTOM_URI', get_template_directory_uri() );

/*
 * Core theme setup, supports and includes.
 */
require_once TECHSTORE_CUSTOM_DIR . '/inc/setup.php';
require_once TECHSTORE_CUSTOM_DIR . '/inc/template-tags.php';
require_once TECHSTORE_CUSTOM_DIR . '/inc/icons.php';
require_once TECHSTORE_CUSTOM_DIR . '/inc/customizer.php';
require_once TECHSTORE_CUSTOM_DIR . '/inc/woocommerce.php';
require_once TECHSTORE_CUSTOM_DIR . '/inc/search-form.php';
require_once TECHSTORE_CUSTOM_DIR . '/inc/ajax.php';

/**
 * Register widget areas.
 */
function techstore_custom_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Shop sidebar', 'techstore-custom' ),
				'id'          => 'sidebar-shop',
				'description' => __( 'Displayed next to the shop and product archives.', 'techstore-custom' ),
			)
		)
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Blog sidebar', 'techstore-custom' ),
				'id'          => 'sidebar-blog',
				'description' => __( 'Displayed next to blog posts and pages.', 'techstore-custom' ),
			)
		)
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Footer column 1', 'techstore-custom' ),
				'id'          => 'footer-1',
				'description' => __( 'First footer widget column.', 'techstore-custom' ),
			)
		)
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Footer column 2', 'techstore-custom' ),
				'id'          => 'footer-2',
				'description' => __( 'Second footer widget column.', 'techstore-custom' ),
			)
		)
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Footer column 3', 'techstore-custom' ),
				'id'          => 'footer-3',
				'description' => __( 'Third footer widget column.', 'techstore-custom' ),
			)
		)
	);
}
add_action( 'widgets_init', 'techstore_custom_widgets_init' );
