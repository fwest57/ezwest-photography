<?php
/**
 * Conservative front-end security and privacy hardening.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/** Remove version disclosure and unnecessary discovery links. */
function ezwest_harden_head_output() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
}
add_action( 'init', 'ezwest_harden_head_output' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Protect authenticated and sensitive responses from MIME sniffing.
 */
function ezwest_send_security_headers() {
	if ( headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );

	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}

	if ( is_singular( 'ez_client_gallery' ) || is_post_type_archive( 'ez_client_gallery' ) ) {
		header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
		header( 'Cache-Control: private, no-store, max-age=0', true );
	}
}
add_action( 'send_headers', 'ezwest_send_security_headers' );

/**
 * Add rel protections to links created through WordPress content filters.
 *
 * @param string $text HTML content.
 * @return string
 */
function ezwest_secure_target_blank_links( $text ) {
	return wp_targeted_link_rel( $text );
}
add_filter( 'the_content', 'ezwest_secure_target_blank_links', 20 );
add_filter( 'widget_text_content', 'ezwest_secure_target_blank_links', 20 );
