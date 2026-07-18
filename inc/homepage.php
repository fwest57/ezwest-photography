<?php
/**
 * Homepage helpers and legacy-content compatibility.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Find an attachment by preferred database ID or imported filename.
 *
 * @param int    $preferred_id Original attachment ID from the EZWest backup.
 * @param string $filename     Original uploaded filename.
 * @return int
 */
function ezwest_home_attachment_id( $preferred_id, $filename ) {
	$preferred_id = absint( $preferred_id );
	if ( $preferred_id && 'attachment' === get_post_type( $preferred_id ) ) {
		return $preferred_id;
	}

	global $wpdb;
	$like = '%' . $wpdb->esc_like( '/' . ltrim( $filename, '/' ) );
	$id   = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1",
			$like
		)
	);

	return absint( $id );
}

/**
 * Return imported homepage media from the live-site backup.
 *
 * @return array<int,array<string,mixed>>
 */
function ezwest_home_hero_media() {
	$items = array(
		array( 'id' => 4228, 'file' => 'DSC_4872a.jpg', 'alt' => __( 'EZWest graduation portrait', 'ezwest-photography' ) ),
		array( 'id' => 4232, 'file' => 'DSC_8044b.jpg', 'alt' => __( 'Graduation photography by EZWest Photography', 'ezwest-photography' ) ),
		array( 'id' => 4237, 'file' => 'DSC_7910b.jpg', 'alt' => __( 'Professional graduation portrait', 'ezwest-photography' ) ),
		array( 'id' => 4242, 'file' => 'DSC_7336c.jpg', 'alt' => __( 'Graduation session portrait', 'ezwest-photography' ) ),
	);

	foreach ( $items as &$item ) {
		$item['attachment_id'] = ezwest_home_attachment_id( $item['id'], $item['file'] );
		$item['url']           = $item['attachment_id'] ? wp_get_attachment_image_url( $item['attachment_id'], 'ezwest-hero' ) : '';
	}
	unset( $item );

	return array_values( array_filter( $items, static function ( $item ) { return ! empty( $item['url'] ); } ) );
}

/**
 * Return Frank's imported portrait.
 *
 * @return int
 */
function ezwest_home_portrait_id() {
	return ezwest_home_attachment_id( 5878, 'frank2.jpg' );
}

/**
 * Query native and legacy portfolio entries during migration.
 *
 * @param int $count Number of entries.
 * @return WP_Query
 */
function ezwest_home_work_query( $count = 8 ) {
	$post_types = array( 'ez_portfolio' );
	if ( post_type_exists( 'pt-portfolio' ) ) {
		$post_types[] = 'pt-portfolio';
	}

	return new WP_Query(
		array(
			'post_type'           => $post_types,
			'post_status'         => 'publish',
			'posts_per_page'      => absint( $count ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);
}

/**
 * Return the best image ID for a portfolio item.
 *
 * @param int $post_id Portfolio post ID.
 * @return int
 */
function ezwest_home_work_image_id( $post_id ) {
	$image_id = get_post_thumbnail_id( $post_id );
	if ( $image_id ) {
		return $image_id;
	}

	foreach ( array( '_thumbnail_id', 'thumbnail_id', 'image', 'project_image' ) as $key ) {
		$value = absint( get_post_meta( $post_id, $key, true ) );
		if ( $value && 'attachment' === get_post_type( $value ) ) {
			return $value;
		}
	}

	return 0;
}
