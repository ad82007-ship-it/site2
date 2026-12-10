<?php
/**
 * Footer template.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="ts-footer">
	<div class="ts-container">
		<div class="ts-footer__widgets">
			<div class="ts-footer__about">
				<?php if ( has_custom_logo() ) : ?>
					<span class="ts-brand__logo"><?php the_custom_logo(); ?></span>
				<?php else : ?>
					<h3 class="ts-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h3>
				<?php endif; ?>
				<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
				<?php
				$socials = array(
					'telegram'  => 'Telegram',
					'instagram' => 'Instagram',
					'aparat'    => 'Aparat',
					'linkedin'  => 'LinkedIn',
					'x'         => 'X (Twitter)',
					'youtube'   => 'YouTube',
				);
				$links = array();
				foreach ( $socials as $key => $label ) {
					$url = get_theme_mod( "techstore_social_{$key}", '' );
					if ( $url ) {
						$links[ $key ] = array(
							'url'   => $url,
							'label' => $label,
						);
					}
				}
				if ( $links ) :
					?>
					<div class="ts-social">
						<?php foreach ( $links as $key => $data ) : ?>
							<a href="<?php echo esc_url( $data['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
								<?php techstore_custom_get_icon( 'social-' . $key ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<?php if ( is_active_sidebar( "footer-{$i}" ) ) : ?>
					<div class="ts-footer__col">
						<?php dynamic_sidebar( "footer-{$i}" ); ?>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>

		<div class="ts-footer__bar">
			<div class="ts-footer__copyright">
				<?php
				/* translators: 1: year, 2: site name. */
				echo esc_html( sprintf( __( '© %1$s %2$s. All rights reserved.', 'techstore-custom' ), techstore_custom_fa_num( date_i18n( 'Y' ) ), get_bloginfo( 'name' ) ) );
				?>
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'ts-footer__menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
