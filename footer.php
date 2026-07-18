<?php
/**
 * Site footer.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="ez-site-footer">
	<div class="ez-container ez-site-footer__grid">
		<div>
			<p class="ez-eyebrow"><?php bloginfo( 'name' ); ?></p>
			<h2><?php esc_html_e( 'Photography with presence, purpose, and personality.', 'ezwest-photography' ); ?></h2>
			<p><?php esc_html_e( 'Serving Houston-area graduates, families, professionals, and events with a relaxed, professional experience.', 'ezwest-photography' ); ?></p>
		</div>

		<div>
			<h3><?php esc_html_e( 'Explore', 'ezwest-photography' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'ez-footer-links',
					'fallback_cb'    => 'ezwest_primary_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</div>

		<div>
			<h3><?php esc_html_e( 'Start Here', 'ezwest-photography' ); ?></h3>
			<ul class="ez-footer-links">
				<li><a href="<?php echo esc_url( ezwest_get_page_url( array( 'gallery', 'scattered', 'portfolio' ), '/gallery/' ) ); ?>"><?php esc_html_e( 'View the Gallery', 'ezwest-photography' ); ?></a></li>
				<li><a href="<?php echo esc_url( ezwest_get_page_url( array( 'about-me', 'about' ), '/about-me/' ) ); ?>"><?php esc_html_e( 'About Frank', 'ezwest-photography' ); ?></a></li>
				<li><a href="<?php echo esc_url( ezwest_get_page_url( array( 'contacts', 'contact' ), '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'ezwest-photography' ); ?></a></li>
				<li><a href="<?php echo esc_url( ezwest_get_page_url( array( 'booking' ), '/booking/' ) ); ?>"><?php esc_html_e( 'Book a Session', 'ezwest-photography' ); ?></a></li>
			</ul>
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<div class="ez-footer-widgets"><?php dynamic_sidebar( 'footer-1' ); ?></div>
			<?php endif; ?>
		</div>
	</div>

	<div class="ez-container ez-site-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'ezwest-photography' ); ?></p>
		<button class="ez-back-to-top" type="button" data-ez-back-to-top><?php esc_html_e( 'Back to top', 'ezwest-photography' ); ?> <span aria-hidden="true">↑</span></button>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
