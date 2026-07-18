<?php
/**
 * Performance and production hardening.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add useful image sizes for photography layouts.
 */
function ezwest_add_image_sizes() {
	add_image_size( 'ezwest-portfolio-card', 900, 1125, true );
	add_image_size( 'ezwest-hero', 2000, 1200, true );
}
add_action( 'after_setup_theme', 'ezwest_add_image_sizes' );

/**
 * Add image size labels to the editor.
 *
 * @param array $sizes Existing size labels.
 * @return array
 */
function ezwest_custom_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'ezwest-portfolio-card' => __( 'Portfolio Card', 'ezwest-photography' ),
			'ezwest-hero'           => __( 'Photography Hero', 'ezwest-photography' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'ezwest_custom_image_size_names' );

/**
 * Add async decoding to content images.
 *
 * @param array $attr Image attributes.
 * @return array
 */
function ezwest_image_attributes( $attr ) {
	if ( ! isset( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'ezwest_image_attributes' );

/**
 * Disable WordPress emoji assets on the front end.
 */
function ezwest_disable_emoji_assets() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'ezwest_disable_emoji_assets' );

/**
 * Add resource hints for local site assets only.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function ezwest_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => home_url( '/' ),
			'crossorigin' => false,
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'ezwest_resource_hints', 10, 2 );


/**
 * Add fetch priority to the front-page hero image and lazy load non-critical images.
 *
 * @param array        $attr       Image attributes.
 * @param WP_Post      $attachment Attachment object.
 * @param string|array $size       Requested image size.
 * @return array
 */
function ezwest_image_loading_strategy( $attr, $attachment, $size ) {
	if ( is_front_page() && 'ezwest-hero' === $size ) {
		$attr['fetchpriority'] = 'high';
		$attr['loading']       = 'eager';
	} elseif ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'ezwest_image_loading_strategy', 20, 3 );

/** Remove block CSS assets that are not used by logged-out visitors. */
function ezwest_trim_frontend_assets() {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'ezwest_trim_frontend_assets', 100 );

/**
 * Add defer to theme scripts without affecting WordPress core or plugins.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function ezwest_defer_theme_scripts( $tag, $handle ) {
	if ( 0 !== strpos( $handle, 'ezwest-photography-' ) || false !== strpos( $tag, ' defer' ) ) {
		return $tag;
	}
	return str_replace( ' src=', ' defer src=', $tag );
}
add_filter( 'script_loader_tag', 'ezwest_defer_theme_scripts', 10, 2 );
