<?php
/** Portfolio category archive. @package EZWest_Photography */
defined( 'ABSPATH' ) || exit;
$term = get_queried_object();
$url  = add_query_arg( 'portfolio-category', sanitize_title( $term->slug ), get_post_type_archive_link( 'ez_portfolio' ) );
wp_safe_redirect( $url, 302 );
exit;
