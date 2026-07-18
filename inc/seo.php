<?php
/**
 * Search and social metadata fallbacks.
 *
 * SEO plugins can disable these tags through the ezwest_output_seo_meta filter.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return a concise page description.
 *
 * @return string
 */
function ezwest_get_meta_description() {
	$description = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
	} elseif ( is_author() ) {
		$description = get_the_author_meta( 'description', get_queried_object_id() );
	} elseif ( is_front_page() ) {
		$description = get_bloginfo( 'description' );
	}

	$description = preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $description ) );
	return wp_trim_words( trim( $description ), 30, '…' );
}

/**
 * Return the preferred social sharing image.
 *
 * @return string
 */
function ezwest_get_social_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
		if ( $image ) {
			return $image;
		}
	}

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	return $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : '';
}

/**
 * Output lightweight canonical, Open Graph and Twitter metadata.
 */
function ezwest_output_seo_meta() {
	if ( is_admin() || ! apply_filters( 'ezwest_output_seo_meta', true ) ) {
		return;
	}

	$title       = wp_get_document_title();
	$description = ezwest_get_meta_description();
	$image       = ezwest_get_social_image();
	$url         = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	$type        = is_singular( 'post' ) ? 'article' : 'website';

	if ( ! is_404() && ! is_search() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'ezwest_output_seo_meta', 5 );

/**
 * Prevent thin internal content types from appearing in XML sitemaps.
 *
 * @param bool   $is_excluded Current exclusion status.
 * @param string $post_type   Post type name.
 * @return bool
 */
function ezwest_exclude_private_types_from_sitemaps( $is_excluded, $post_type ) {
	if ( in_array( $post_type, array( 'ez_booking_request', 'ez_contact_message' ), true ) ) {
		return true;
	}
	return $is_excluded;
}
add_filter( 'wp_sitemaps_post_types', function ( $post_types ) {
	unset( $post_types['ez_booking_request'], $post_types['ez_contact_message'] );
	return $post_types;
} );

/**
 * Add noindex directives to utility and private views.
 *
 * @param array $robots Existing robots directives.
 * @return array
 */
function ezwest_robots_directives( $robots ) {
	if ( is_search() || is_404() || is_singular( 'ez_client_gallery' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = is_singular( 'ez_client_gallery' );
	}
	return $robots;
}
add_filter( 'wp_robots', 'ezwest_robots_directives' );
