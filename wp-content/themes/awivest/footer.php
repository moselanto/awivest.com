<?php
/**
 * Site footer. Elementor Pro "Footer" templates replace it automatically.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer" role="contentinfo">
	<div class="container footer__grid">
		<div>
			<p class="footer__brand"><?php bloginfo( 'name' ); ?></p>
			<p><?php bloginfo( 'description' ); ?></p>
			<?php awivest_social_links(); ?>
		</div>
		<div>
			<h2 class="footer__title"><?php esc_html_e( 'Contact', 'awivest' ); ?></h2>
			<ul class="footer__list">
				<?php if ( awivest_contact( 'phone' ) ) : ?>
					<li><a href="<?php echo esc_url( awivest_tel( awivest_contact( 'phone' ) ) ); ?>"><?php echo esc_html( awivest_contact( 'phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( awivest_contact( 'email' ) ) : ?>
					<li><a href="<?php echo esc_url( 'mailto:' . antispambot( awivest_contact( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( awivest_contact( 'email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( awivest_contact( 'address' ) ) : ?>
					<li><?php echo esc_html( awivest_contact( 'address' ) ); ?></li>
				<?php endif; ?>
			</ul>
		</div>
		<div>
			<h2 class="footer__title"><?php esc_html_e( 'Useful links', 'awivest' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div><?php dynamic_sidebar( 'footer-1' ); ?></div>
		<?php endif; ?>
	</div>
	<div class="footer__bar">
		<div class="container footer__bar-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'awivest' ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'container'      => false,
					'menu_class'     => 'legal-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
