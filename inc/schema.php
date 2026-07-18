<?php
/**
 * Structured data.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build page-aware JSON-LD graph.
 *
 * @return array
 */
function ezwest_get_schema_graph() {
	$site_url = home_url( '/' );
	$logo_id  = (int) get_theme_mod( 'custom_logo' );
	$logo     = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	$email    = function_exists( 'ezwest_get_public_email' ) ? ezwest_get_public_email() : get_option( 'admin_email' );
	$phone    = get_theme_mod( 'ezwest_phone', '' );
	$area     = get_theme_mod( 'ezwest_location', '' );
	$graph    = array();

	$business = array(
		'@type' => array( 'LocalBusiness', 'ProfessionalService' ),
		'@id'   => $site_url . '#business',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $site_url,
		'email' => sanitize_email( $email ),
	);
	if ( $logo ) {
		$business['image'] = esc_url_raw( $logo );
		$business['logo']  = esc_url_raw( $logo );
	}
	if ( $phone ) {
		$business['telephone'] = sanitize_text_field( $phone );
	}
	if ( $area ) {
		$business['areaServed'] = sanitize_text_field( $area );
	}
	$same_as = array_values( array_filter( array_map( 'esc_url_raw', array(
		get_theme_mod( 'ezwest_instagram', '' ),
		get_theme_mod( 'ezwest_facebook', '' ),
		get_theme_mod( 'ezwest_pinterest', '' ),
	) ) ) );
	if ( $same_as ) {
		$business['sameAs'] = $same_as;
	}
	$graph[] = $business;

	$website = array(
		'@type'     => 'WebSite',
		'@id'       => $site_url . '#website',
		'url'       => $site_url,
		'name'      => get_bloginfo( 'name' ),
		'publisher' => array( '@id' => $site_url . '#business' ),
	);
	$graph[] = $website;

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$url     = get_permalink( $post_id );
		$type    = is_singular( 'post' ) ? 'BlogPosting' : ( is_singular( 'ez_portfolio' ) ? 'CreativeWork' : 'WebPage' );
		$page    = array(
			'@type'      => $type,
			'@id'        => $url . '#primary',
			'url'        => $url,
			'name'       => get_the_title( $post_id ),
			'isPartOf'   => array( '@id' => $site_url . '#website' ),
			'datePublished' => get_the_date( DATE_W3C, $post_id ),
			'dateModified'  => get_the_modified_date( DATE_W3C, $post_id ),
		);
		$description = function_exists( 'ezwest_get_meta_description' ) ? ezwest_get_meta_description() : '';
		if ( $description ) {
			$page['description'] = $description;
		}
		if ( has_post_thumbnail( $post_id ) ) {
			$page['image'] = get_the_post_thumbnail_url( $post_id, 'full' );
		}
		$graph[] = $page;
	}

	return $graph;
}

/** Output the JSON-LD graph. */
function ezwest_output_business_schema() {
	if ( is_admin() || is_singular( 'ez_client_gallery' ) ) {
		return;
	}
	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => ezwest_get_schema_graph(),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
add_action( 'wp_head', 'ezwest_output_business_schema', 30 );
