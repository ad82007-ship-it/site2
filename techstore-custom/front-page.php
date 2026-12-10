<?php
/**
 * Front page (homepage) template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

get_header();

$has_woo = class_exists( 'WooCommerce' );
?>

<div class="ts-container">

	<?php /* ---------------- Hero ---------------- */ ?>
	<section class="ts-section ts-section--hero" aria-label="<?php echo esc_attr__( 'Featured banner', 'techstore-custom' ); ?>">
		<div class="ts-hero">
			<div class="ts-hero__inner">
				<div class="ts-hero__content">
					<?php
					$badge = get_theme_mod( 'techstore_hero_badge', __( 'New week, new deals', 'techstore-custom' ) );
					if ( $badge ) :
						?>
						<span class="ts-hero__badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>

					<h1 class="ts-hero__title"><?php echo esc_html( get_theme_mod( 'techstore_hero_title', __( 'Technology and electronic components, delivered fast', 'techstore-custom' ) ) ); ?></h1>

					<p class="ts-hero__text"><?php echo esc_html( get_theme_mod( 'techstore_hero_text', __( 'Development boards, modules, electronic components and smart gadgets — original products with warranty and technical support.', 'techstore-custom' ) ) ); ?></p>

					<div class="ts-hero__actions">
						<?php
						$btn_text = get_theme_mod( 'techstore_hero_btn_text', __( 'Shop now', 'techstore-custom' ) );
						$btn_url  = get_theme_mod( 'techstore_hero_btn_url', '' );
						if ( ! $btn_url && $has_woo ) {
							$btn_url = wc_get_page_permalink( 'shop' );
						}
						if ( $btn_text && $btn_url ) :
							?>
							<a class="ts-btn ts-btn--lg ts-hero__btn--primary" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_text ); ?></a>
						<?php endif; ?>
						<?php if ( $has_woo ) : ?>
							<a class="ts-btn ts-btn--lg ts-hero__btn--ghost" href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php esc_html_e( 'Browse categories', 'techstore-custom' ); ?></a>
						<?php endif; ?>
					</div>
				</div>

				<div class="ts-hero__media">
					<?php
					$hero_image = get_theme_mod( 'techstore_hero_image', 0 );
					if ( $hero_image ) {
						echo wp_get_attachment_image( (int) $hero_image, 'large', false, array( 'class' => 'ts-hero__img' ) );
					} else {
						echo '<div class="ts-hero__media--empty">' . techstore_custom_get_icon( 'image', '', false ) . '</div>';
					}
					?>
				</div>
			</div>
		</div>
	</section>

	<?php
	if ( ! $has_woo ) {
		// WooCommerce is not active: show a clear notice instead of broken UI.
		?>
		<section class="ts-section">
			<div class="ts-empty-state">
				<?php techstore_custom_get_icon( 'box' ); ?>
				<h2><?php esc_html_e( 'WooCommerce is not active', 'techstore-custom' ); ?></h2>
				<p><?php esc_html_e( 'This theme needs the free WooCommerce plugin to display products, cart and checkout. Install it from the Plugins screen, then come back here.', 'techstore-custom' ); ?></p>
			</div>
		</section>
		<?php
	} else {
		?>

		<?php /* ---------------- Categories ---------------- */ ?>
		<?php techstore_custom_home_categories(); ?>

		<?php /* ---------------- Promo banners ---------------- */ ?>
		<?php
		$promos = array();
		for ( $i = 1; $i <= 2; $i++ ) {
			if ( get_theme_mod( "techstore_promo{$i}_enabled", true ) ) {
				$title = get_theme_mod( "techstore_promo{$i}_title", '' );
				if ( $title ) {
					$promos[ $i ] = array(
						'tag'   => get_theme_mod( "techstore_promo{$i}_tag", '' ),
						'title' => $title,
						'text'  => get_theme_mod( "techstore_promo{$i}_text", '' ),
						'url'   => get_theme_mod( "techstore_promo{$i}_url", '' ),
					);
				}
			}
		}
		if ( $promos ) :
			?>
			<section class="ts-section ts-section--promos">
				<div class="ts-promos">
					<?php foreach ( $promos as $i => $promo ) : ?>
						<a class="ts-promo <?php echo 1 === $i ? 'ts-promo--navy' : 'ts-promo--light'; ?>" <?php echo $promo['url'] ? 'href="' . esc_url( $promo['url'] ) . '"' : ''; ?>>
							<?php if ( $promo['tag'] ) : ?>
								<span class="ts-promo__tag"><?php echo esc_html( $promo['tag'] ); ?></span>
							<?php endif; ?>
							<span class="ts-promo__title"><?php echo esc_html( $promo['title'] ); ?></span>
							<?php if ( $promo['text'] ) : ?>
								<span class="ts-promo__text"><?php echo esc_html( $promo['text'] ); ?></span>
							<?php endif; ?>
							<?php if ( $promo['url'] ) : ?>
								<span class="ts-promo__link"><?php esc_html_e( 'View', 'techstore-custom' ); ?></span>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php /* ---------------- Latest products ---------------- */ ?>
		<?php techstore_custom_product_section( __( 'Latest products', 'techstore-custom' ), '[products limit="8" columns="4" orderby="date" order="DESC" visibility="visible"]', get_permalink( wc_get_page_id( 'shop' ) ) ); ?>

		<?php /* ---------------- Featured products ---------------- */ ?>
		<?php techstore_custom_product_section( __( 'Featured products', 'techstore-custom' ), '[products limit="8" columns="4" visibility="featured"]' ); ?>

		<?php /* ---------------- Best selling ---------------- */ ?>
		<?php techstore_custom_product_section( __( 'Best sellers', 'techstore-custom' ), '[products limit="8" columns="4" best_selling="yes"]' ); ?>

		<?php /* ---------------- On sale ---------------- */ ?>
		<?php techstore_custom_product_section( __( 'Special offers', 'techstore-custom' ), '[products limit="8" columns="4" on_sale="yes"]' ); ?>

	<?php } ?>

	<?php /* ---------------- Benefits ---------------- */ ?>
	<?php if ( get_theme_mod( 'techstore_benefits_enabled', true ) ) : ?>
		<section class="ts-section ts-section--benefits">
			<div class="ts-benefits">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php
					$b_title = get_theme_mod( "techstore_benefit{$i}_title", '' );
					if ( ! $b_title ) {
						continue;
					}
					$icons      = array( 'shield', 'truck', 'headset', 'refresh' );
					$b_text     = get_theme_mod( "techstore_benefit{$i}_text", '' );
					?>
					<div class="ts-benefit">
						<span class="ts-benefit__icon"><?php techstore_custom_get_icon( $icons[ $i - 1 ] ); ?></span>
						<h3 class="ts-benefit__title"><?php echo esc_html( $b_title ); ?></h3>
						<?php if ( $b_text ) : ?>
							<p class="ts-benefit__text"><?php echo esc_html( $b_text ); ?></p>
						<?php endif; ?>
					</div>
				<?php endfor; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php /* ---------------- Newsletter ---------------- */ ?>
	<?php if ( get_theme_mod( 'techstore_newsletter_enabled', false ) ) : ?>
		<section class="ts-section ts-section--newsletter">
			<div class="ts-newsletter">
				<div>
					<h2 class="ts-newsletter__title"><?php echo esc_html( get_theme_mod( 'techstore_newsletter_title', __( 'Stay in the loop', 'techstore-custom' ) ) ); ?></h2>
					<p class="ts-newsletter__text"><?php echo esc_html( get_theme_mod( 'techstore_newsletter_text', '' ) ); ?></p>
				</div>
				<form class="ts-newsletter__form" method="get"
					action="<?php echo esc_url( get_theme_mod( 'techstore_newsletter_action', '' ) ); ?>"
					<?php if ( ! get_theme_mod( 'techstore_newsletter_action', '' ) ) : ?>onsubmit="window.location='mailto:?subject=' + encodeURIComponent(this.email.value); return false;"<?php endif; ?>>
					<input type="email" name="email" required placeholder="<?php echo esc_attr__( 'Your email address', 'techstore-custom' ); ?>" />
					<button type="submit" class="ts-btn"><?php esc_html_e( 'Subscribe', 'techstore-custom' ); ?></button>
				</form>
			</div>
		</section>
	<?php endif; ?>

</div>

<?php
get_footer();
