<?php
/**
 * EZWest Photography theme functions.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Configure the standalone theme.
 */
function ezwest_photography_setup() {
	load_theme_textdomain( 'ezwest-photography', get_template_directory() . '/languages' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'ezwest-photography' ),
			'footer'  => __( 'Footer Menu', 'ezwest-photography' ),
		)
	);

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-line-height' );
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'appearance-tools' );
	add_editor_style( 'assets/css/editor.css' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 480,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
			'search-form',
			'navigation-widgets',
		)
	);
}
add_action( 'after_setup_theme', 'ezwest_photography_setup' );

/**
 * Set a readable default content width.
 */
function ezwest_photography_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ezwest_photography_content_width', 1200 );
}
add_action( 'after_setup_theme', 'ezwest_photography_content_width', 0 );

/**
 * Register theme widget areas.
 */
function ezwest_photography_widgets_init() {
	$sidebars = array(
		'sidebar-1' => array(
			'name'        => __( 'Blog Sidebar', 'ezwest-photography' ),
			'description' => __( 'Widgets displayed beside blog and archive content.', 'ezwest-photography' ),
		),
		'footer-1' => array(
			'name'        => __( 'Footer', 'ezwest-photography' ),
			'description' => __( 'Optional widgets displayed in the site footer.', 'ezwest-photography' ),
		),
	);

	foreach ( $sidebars as $id => $sidebar ) {
		register_sidebar(
			array(
				'name'          => $sidebar['name'],
				'id'            => $id,
				'description'   => $sidebar['description'],
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'ezwest_photography_widgets_init' );

/**
 * Enqueue standalone theme assets.
 */
function ezwest_asset_version( $relative_path ) {
	$file = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

/**
 * Enqueue standalone theme assets.
 */
function ezwest_photography_enqueue_assets() {
	$theme_uri = get_template_directory_uri();
	$styles = array(
		'ezwest-photography-base'   => array( 'assets/css/base.css', array() ),
		'ezwest-photography'        => array( 'style.css', array( 'ezwest-photography-base' ) ),
		'ezwest-photography-header' => array( 'assets/css/header.css', array( 'ezwest-photography' ) ),
		'ezwest-photography-footer' => array( 'assets/css/footer.css', array( 'ezwest-photography' ) ),
	);
	foreach ( $styles as $handle => $asset ) {
		$url = 'style.css' === $asset[0] ? get_stylesheet_uri() : $theme_uri . '/' . $asset[0];
		wp_enqueue_style( $handle, $url, $asset[1], ezwest_asset_version( $asset[0] ) );
	}
	$conditional_styles = array(
		'ezwest-photography-contact'   => array( 'assets/css/contact.css', is_page_template( 'templates/template-contact.php' ) ),
		'ezwest-photography-booking'   => array( 'assets/css/booking.css', is_page_template( 'templates/template-booking.php' ) ),
		'ezwest-photography-services'  => array( 'assets/css/services.css', is_page_template( 'templates/template-service.php' ) ),
		'ezwest-photography-portfolio' => array( 'assets/css/portfolio.css', is_post_type_archive( 'ez_portfolio' ) || is_singular( 'ez_portfolio' ) || is_tax( 'ez_portfolio_category' ) || is_page_template( 'templates/template-gallery.php' ) ),
		'ezwest-photography-home'      => array( 'assets/css/home.css', is_front_page() ),
		'ezwest-photography-about'     => array( 'assets/css/about.css', is_page_template( 'templates/template-about.php' ) ),
		'ezwest-photography-blog'      => array( 'assets/css/blog.css', is_home() || is_archive() || is_search() || is_singular( 'post' ) ),
		'ezwest-photography-client-gallery' => array( 'assets/css/client-gallery.css', is_singular( 'ez_client_gallery' ) ),
	);
	foreach ( $conditional_styles as $handle => $asset ) {
		if ( $asset[1] ) {
			wp_enqueue_style( $handle, $theme_uri . '/' . $asset[0], array( 'ezwest-photography' ), ezwest_asset_version( $asset[0] ) );
		}
	}
	wp_enqueue_script( 'ezwest-photography-theme', $theme_uri . '/assets/js/theme.js', array(), ezwest_asset_version( 'assets/js/theme.js' ), true );
	if ( is_page_template( 'templates/template-booking.php' ) ) {
		wp_enqueue_script( 'ezwest-photography-booking', $theme_uri . '/assets/js/booking.js', array(), ezwest_asset_version( 'assets/js/booking.js' ), true );
	}
	if ( is_post_type_archive( 'ez_portfolio' ) || is_singular( 'ez_portfolio' ) || is_tax( 'ez_portfolio_category' ) || is_page_template( 'templates/template-gallery.php' ) || is_singular( 'ez_client_gallery' ) ) {
		wp_enqueue_script( 'ezwest-photography-gallery', $theme_uri . '/assets/js/gallery.js', array(), ezwest_asset_version( 'assets/js/gallery.js' ), true );
		if ( is_post_type_archive( 'ez_portfolio' ) ) {
			wp_enqueue_script( 'ezwest-photography-portfolio', $theme_uri . '/assets/js/portfolio.js', array( 'ezwest-photography-gallery' ), ezwest_asset_version( 'assets/js/portfolio.js' ), true );
			wp_localize_script( 'ezwest-photography-portfolio', 'ezwestPortfolio', array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'ezwest_portfolio' ),
				'errorText' => __( 'The portfolio could not be updated. Please try again.', 'ezwest-photography' ),
			) );
		}
	}
	if ( is_singular( 'ez_client_gallery' ) ) {
		wp_enqueue_script( 'ezwest-photography-client-gallery', $theme_uri . '/assets/js/client-gallery.js', array( 'ezwest-photography-gallery' ), ezwest_asset_version( 'assets/js/client-gallery.js' ), true );
	}
	wp_enqueue_script( 'ezwest-photography-accessibility', $theme_uri . '/assets/js/accessibility.js', array(), ezwest_asset_version( 'assets/js/accessibility.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'ezwest_photography_enqueue_assets' );

$ezwest_includes = array(
	'/inc/template-tags.php',
	'/inc/portfolio.php',
	'/inc/portfolio-meta.php',
	'/inc/portfolio-helpers.php',
	'/inc/portfolio-ajax.php',
	'/inc/gallery.php',
	'/inc/client-galleries.php',
	'/inc/contact-form.php',
	'/inc/booking.php',
	'/inc/customizer.php',
	'/inc/testimonials.php',
	'/inc/performance.php',
	'/inc/security.php',
	'/inc/seo.php',
	'/inc/schema.php',
	'/inc/homepage.php',
	'/inc/setup.php',
	'/inc/site-health.php',
	'/inc/release.php',
);

foreach ( $ezwest_includes as $ezwest_include ) {
	require_once get_template_directory() . $ezwest_include;
}
