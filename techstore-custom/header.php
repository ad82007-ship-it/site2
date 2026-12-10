<?php
/**
 * Header template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#ts-content"><?php esc_html_e( 'Skip to content', 'techstore-custom' ); ?></a>

<header class="ts-header">
	<div class="ts-container ts-header__top">
		<div class="ts-brand">
			<?php if ( has_custom_logo() ) : ?>
				<span class="ts-brand__logo"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<a class="ts-brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="ts-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					<?php
					$tagline = get_bloginfo( 'description' );
					if ( $tagline ) :
						?>
						<span class="ts-brand__tagline"><?php echo esc_html( $tagline ); ?></span>
					<?php endif; ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="ts-search ts-search--desktop">
			<?php techstore_custom_product_search_form(); ?>
		</div>

		<div class="ts-header__actions">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="ts-header-action" href="<?php echo esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ); ?>">
					<?php techstore_custom_get_icon( 'user' ); ?>
					<span class="ts-header-action__label"><?php echo esc_html( is_user_logged_in() ? __( 'Account', 'techstore-custom' ) : __( 'Sign in', 'techstore-custom' ) ); ?></span>
				</a>
				<?php techstore_custom_cart_link(); ?>
			<?php endif; ?>

			<button class="ts-nav-toggle" aria-expanded="false" aria-controls="ts-mobile-nav">
				<?php techstore_custom_get_icon( 'menu' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'techstore-custom' ); ?></span>
			</button>
		</div>
	</div>

	<nav class="ts-nav" aria-label="<?php echo esc_attr__( 'Primary menu', 'techstore-custom' ); ?>">
		<div class="ts-container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ts-nav__list',
					'fallback_cb'    => 'techstore_custom_menu_fallback',
				)
			);
			?>
		</div>
	</nav>
</header>

<div class="ts-mobile-nav" id="ts-mobile-nav">
	<div class="ts-mobile-nav__search">
		<?php techstore_custom_product_search_form(); ?>
	</div>
	<nav aria-label="<?php echo esc_attr__( 'Mobile menu', 'techstore-custom' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'ts-mobile-nav__menu',
				'fallback_cb'    => 'techstore_custom_menu_fallback',
			)
		);
		?>
	</nav>
</div>

<main id="ts-content" class="ts-main">
