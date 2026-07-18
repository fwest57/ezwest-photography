<?php
/**
 * Native gallery and legacy portfolio compatibility helpers.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return post types that can feed the public gallery during migration.
 *
 * @return string[]
 */
function ezwest_gallery_post_types() {
	$types = array( 'ez_portfolio' );
	if ( post_type_exists( 'pt-portfolio' ) ) {
		$types[] = 'pt-portfolio';
	}
	return $types;
}

/**
 * Return normalized category labels for a portfolio post.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function ezwest_gallery_categories( $post_id ) {
	$taxonomies = array( 'ez_portfolio_category', 'pt-portfolio-category', 'portfolio-category', 'category' );
	$labels     = array();

	foreach ( $taxonomies as $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) || ! is_object_in_taxonomy( get_post_type( $post_id ), $taxonomy ) ) {
			continue;
		}
		$terms = get_the_terms( $post_id, $taxonomy );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			continue;
		}
		foreach ( $terms as $term ) {
			$labels[ sanitize_title( $term->name ) ] = $term->name;
		}
	}

	return $labels;
}

/**
 * Get the best full-size image for a gallery card.
 *
 * @param int $post_id Post ID.
 * @return array{url:string,alt:string,caption:string}|null
 */
function ezwest_gallery_image_data( $post_id ) {
	$thumbnail_id = get_post_thumbnail_id( $post_id );
	if ( ! $thumbnail_id ) {
		return null;
	}

	$url = wp_get_attachment_image_url( $thumbnail_id, 'full' );
	if ( ! $url ) {
		return null;
	}

	$alt = get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );
	if ( ! $alt ) {
		$alt = get_the_title( $post_id );
	}

	return array(
		'url'     => $url,
		'alt'     => $alt,
		'caption' => wp_get_attachment_caption( $thumbnail_id ),
	);
}

/**
 * Query native and legacy portfolio entries for the gallery page.
 *
 * @param int $count Number of posts.
 * @return WP_Query
 */
function ezwest_gallery_query( $count = 48 ) {
	return new WP_Query(
		array(
			'post_type'           => ezwest_gallery_post_types(),
			'post_status'         => 'publish',
			'posts_per_page'      => absint( $count ),
			'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}
