<?php
/**
 * AJAX portfolio filtering and pagination.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return filtered portfolio cards.
 */
function ezwest_ajax_portfolio_projects() {
	check_ajax_referer( 'ezwest_portfolio', 'nonce' );

	$page     = max( 1, absint( $_POST['page'] ?? 1 ) );
	$category = sanitize_title( wp_unslash( $_POST['category'] ?? 'all' ) );
	$per_page = 12;
	$args     = array(
		'post_type'           => 'ez_portfolio',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $page,
		'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'ignore_sticky_posts' => true,
	);

	if ( 'all' !== $category && $category ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'ez_portfolio_category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$query = new WP_Query( $args );
	$html  = '';
	foreach ( $query->posts as $project ) {
		$html .= ezwest_render_portfolio_card( $project->ID );
	}

	wp_send_json_success(
		array(
			'html'       => $html,
			'page'       => $page,
			'maxPages'   => (int) $query->max_num_pages,
			'total'      => (int) $query->found_posts,
			'hasMore'    => $page < (int) $query->max_num_pages,
			'emptyText'  => __( 'No projects were found in this category.', 'ezwest-photography' ),
		)
	);
}
add_action( 'wp_ajax_ezwest_portfolio', 'ezwest_ajax_portfolio_projects' );
add_action( 'wp_ajax_nopriv_ezwest_portfolio', 'ezwest_ajax_portfolio_projects' );
