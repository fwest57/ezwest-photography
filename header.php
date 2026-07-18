<?php
/**
 * Site header.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>(function(){try{var t=localStorage.getItem('ezwest-theme');if(!t&&window.matchMedia('(prefers-color-scheme: light)').matches){t='light';}document.documentElement.dataset.theme=t||'dark';}catch(e){document.documentElement.dataset.theme='dark';}}());</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'ezwest-photography' ); ?></a>
<header class="ez-site-header" data-ez-header>
	<div class="ez-container ez-site-header__inner">
		<div class="ez-site-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="ez-site-brand__name" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<button class="ez-nav-toggle" type="button" aria-expanded="false" aria-controls="ez-primary-navigation" data-ez-nav-toggle>
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'ezwest-photography' ); ?></span>
			<span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
		</button>

		<nav id="ez-primary-navigation" class="ez-primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'ezwest-photography' ); ?>" data-ez-navigation>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ez-primary-menu',
					'fallback_cb'    => 'ezwest_primary_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<button class="ez-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Switch color theme', 'ezwest-photography' ); ?>" aria-pressed="false" data-ez-theme-toggle>
			<span class="ez-theme-toggle__sun" aria-hidden="true">☀</span>
			<span class="ez-theme-toggle__moon" aria-hidden="true">☾</span>
		</button>

		<a class="ez-header-booking" href="<?php echo esc_url( ezwest_get_page_url( array( 'booking', 'contacts', 'contact' ), '/booking/' ) ); ?>">
			<?php esc_html_e( 'Book Now', 'ezwest-photography' ); ?>
		</a>
	</div>
</header>
