<?php
/**
 * Testimonials post type.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register testimonials.
 */
function ezwest_register_testimonials() {
	register_post_type(
		'ez_testimonial',
		array(
			'labels' => array(
				'name'          => __( 'Testimonials', 'ezwest-photography' ),
				'singular_name' => __( 'Testimonial', 'ezwest-photography' ),
				'add_new_item'  => __( 'Add New Testimonial', 'ezwest-photography' ),
				'edit_item'     => __( 'Edit Testimonial', 'ezwest-photography' ),
				'menu_name'     => __( 'Testimonials', 'ezwest-photography' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-format-quote',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest'        => true,
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'ezwest_register_testimonials' );

/**
 * Retrieve testimonials.
 *
 * @param int $count Number of testimonials.
 * @return WP_Query
 */
function ezwest_get_testimonials( $count = 3 ) {
	return new WP_Query(
		array(
			'post_type'      => 'ez_testimonial',
			'posts_per_page' => absint( $count ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
}
