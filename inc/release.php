<?php
/**
 * Release lifecycle helpers.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Store the installed theme version and refresh rewrite rules after activation.
 */
function ezwest_photography_after_switch_theme() {
	update_option( 'ezwest_photography_version', wp_get_theme()->get( 'Version' ) );
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'ezwest_photography_after_switch_theme' );

/**
 * Run lightweight version upgrades once per installed release.
 */
function ezwest_photography_maybe_upgrade() {
	$current = (string) wp_get_theme()->get( 'Version' );
	$stored  = (string) get_option( 'ezwest_photography_version', '' );

	if ( $current === $stored ) {
		return;
	}

	update_option( 'ezwest_photography_version', $current );
	flush_rewrite_rules( false );
}
add_action( 'admin_init', 'ezwest_photography_maybe_upgrade' );
