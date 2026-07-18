<?php
/**
 * Reusable template helpers.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the URL for the first existing page slug, or a safe fallback.
 *
 * @param string[] $slugs Candidate page slugs in priority order.
 * @param string   $fallback Relative fallback path.
 * @return string
 */
function ezwest_get_page_url( $slugs, $fallback = '/' ) {
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}

	return home_url( $fallback );
}

/**
 * Accessible fallback menu used before the setup milestone creates a menu.
 */
function ezwest_primary_menu_fallback() {
	$items = array(
		__( 'Home', 'ezwest-photography' )      => home_url( '/' ),
		__( 'Gallery', 'ezwest-photography' )   => ezwest_get_page_url( array( 'gallery', 'scattered', 'portfolio' ), '/gallery/' ),
		__( 'About Me', 'ezwest-photography' )  => ezwest_get_page_url( array( 'about-me', 'about' ), '/about-me/' ),
		__( 'Contact', 'ezwest-photography' )   => ezwest_get_page_url( array( 'contacts', 'contact' ), '/contact/' ),
		__( 'Booking', 'ezwest-photography' )   => ezwest_get_page_url( array( 'booking' ), '/booking/' ),
	);

	echo '<ul class="ez-primary-menu">';
	foreach ( $items as $label => $url ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
