<?php
/**
 * Theme setup: supports, scripts, menus.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menus.
 */
function techstore_custom_setup() {
	load_theme_textdomain( 'techstore-custom', TECHSTORE_CUSTOM_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 800, 450, true );

	// WooCommerce product gallery features.
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'techstore-custom' ),
			'footer'  => __( 'Footer menu', 'techstore-custom' ),
		)
	);
}
add_action( 'after_setup_theme', 'techstore_custom_setup' );

/**
 * True when locally hosted Vazirmatn files are present.
 * See README.txt for how to add the font files.
 *
 * @return bool
 */
function techstore_custom_has_local_fonts() {
	return file_exists( TECHSTORE_CUSTOM_DIR . '/assets/fonts/Vazirmatn-Regular.woff2' );
}

/**
 * Enqueue styles and scripts.
 */
function techstore_custom_scripts() {
	if ( techstore_custom_has_local_fonts() ) {
		wp_enqueue_style(
			'techstore-custom-fonts',
			TECHSTORE_CUSTOM_URI . '/assets/css/fonts.css',
			array(),
			TECHSTORE_CUSTOM_VERSION
		);
	}
	// Without local files the CSS font stack falls back to system fonts;
	// nothing external is ever loaded.

	wp_enqueue_style(
		'techstore-custom-style',
		get_stylesheet_uri(),
		array(),
		TECHSTORE_CUSTOM_VERSION
	);

	if ( is_rtl() ) {
		wp_style_add_data( 'techstore-custom-style', 'rtl', 'replace' );
	}

	wp_enqueue_script(
		'techstore-custom-main',
		TECHSTORE_CUSTOM_URI . '/assets/js/main.js',
		array(),
		TECHSTORE_CUSTOM_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'techstore_custom_scripts' );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function techstore_custom_body_classes( $classes ) {
	$classes[] = 'ts-theme';
	return $classes;
}
add_filter( 'body_class', 'techstore_custom_body_classes' );

/**
 * Trim excerpt length on the front end.
 *
 * @param int $length Excerpt word count.
 * @return int
 */
function techstore_custom_excerpt_length( $length ) {
	return is_admin() ? $length : 22;
}
add_filter( 'excerpt_length', 'techstore_custom_excerpt_length' );

/**
 * Theme pagination markup (posts, archives, comments).
 */
function techstore_custom_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( 'Previous', 'techstore-custom' ),
			'next_text' => __( 'Next', 'techstore-custom' ),
			'class'     => 'ts-pagination',
		)
	);
}

/**
 * Replace excerpt [...] with a Persian-friendly ellipsis.
 *
 * @param string $more Excerpt suffix.
 * @return string
 */
function techstore_custom_excerpt_more( $more ) {
	return is_admin() ? $more : ' …';
}
add_filter( 'excerpt_more', 'techstore_custom_excerpt_more' );

/**
 * Fallback primary menu when none is assigned.
 *
 * @param array $args wp_nav_menu args.
 */
function techstore_custom_menu_fallback( $args ) {
	$items = array(
		__( 'Home', 'techstore-custom' ) => home_url( '/' ),
	);

	if ( class_exists( 'WooCommerce' ) ) {
		$items[ __( 'Shop', 'techstore-custom' ) ] = wc_get_page_permalink( 'shop' );
		$account                                   = get_permalink( wc_get_page_id( 'myaccount' ) );
		if ( $account ) {
			$items[ __( 'My account', 'techstore-custom' ) ] = $account;
		}
	}

	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : '';
	printf( '<ul class="%s">', esc_attr( $class ) );
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
