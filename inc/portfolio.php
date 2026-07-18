<?php
/**
 * Portfolio post type and taxonomy.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register photography portfolio content.
 */
function ezwest_register_portfolio_content() {
	$labels = array(
		'name'                  => __( 'Portfolio', 'ezwest-photography' ),
		'singular_name'         => __( 'Portfolio Project', 'ezwest-photography' ),
		'add_new'               => __( 'Add New', 'ezwest-photography' ),
		'add_new_item'          => __( 'Add New Portfolio Project', 'ezwest-photography' ),
		'edit_item'             => __( 'Edit Portfolio Project', 'ezwest-photography' ),
		'new_item'              => __( 'New Portfolio Project', 'ezwest-photography' ),
		'view_item'             => __( 'View Portfolio Project', 'ezwest-photography' ),
		'search_items'          => __( 'Search Portfolio', 'ezwest-photography' ),
		'not_found'             => __( 'No portfolio projects found.', 'ezwest-photography' ),
		'not_found_in_trash'    => __( 'No portfolio projects found in Trash.', 'ezwest-photography' ),
		'menu_name'             => __( 'Portfolio', 'ezwest-photography' ),
		'featured_image'        => __( 'Project Cover Image', 'ezwest-photography' ),
		'set_featured_image'    => __( 'Set project cover image', 'ezwest-photography' ),
		'remove_featured_image' => __( 'Remove project cover image', 'ezwest-photography' ),
	);

	register_post_type(
		'ez_portfolio',
		array(
			'labels'             => $labels,
			'public'             => true,
			'has_archive'        => 'portfolio',
			'rewrite'            => array( 'slug' => 'portfolio' ),
			'menu_icon'          => 'dashicons-format-gallery',
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ),
			'publicly_queryable' => true,
		)
	);

	register_taxonomy(
		'ez_portfolio_category',
		array( 'ez_portfolio' ),
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio Categories', 'ezwest-photography' ),
				'singular_name' => __( 'Portfolio Category', 'ezwest-photography' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'portfolio-category' ),
		)
	);
}
add_action( 'init', 'ezwest_register_portfolio_content' );
