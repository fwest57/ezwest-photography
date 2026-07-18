<?php
/**
 * Template Name: EZWest About
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
get_header();
$booking_url = ezwest_get_page_url( array( 'booking', 'contact' ), '/booking/' );
$gallery_url = ezwest_get_page_url( array( 'gallery', 'portfolio' ), '/gallery/' );
?>
<main id="primary" class="site-main ez-about-page">
<?php while ( have_posts() ) : the_post(); ?>
	<section class="ez-about-hero"><div class="ez-container ez-about-hero__grid"><div class="ez-about-hero__content"><p class="ez-eyebrow"><?php esc_html_e( 'Meet the Photographer', 'ezwest-photography' ); ?></p><h1><?php the_title(); ?></h1><p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Creating polished, personal photographs with calm direction and a genuine interest in the people being photographed.', 'ezwest-photography' ) ); ?></p></div><div class="ez-about-hero__media"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'ezwest-hero' ); } else { echo '<span aria-hidden="true"></span>'; } ?></div></div></section>
	<section class="ez-section ez-about-story"><div class="ez-container ez-about-story__grid"><aside><p class="ez-eyebrow"><?php esc_html_e( 'My Approach', 'ezwest-photography' ); ?></p><h2><?php esc_html_e( 'Professional photographs should still feel personal.', 'ezwest-photography' ); ?></h2></aside><article class="entry-content"><?php the_content(); ?></article></div></section>
	<section class="ez-section ez-about-values"><div class="ez-container"><div class="ez-section-heading"><p class="ez-eyebrow"><?php esc_html_e( 'The Experience', 'ezwest-photography' ); ?></p><h2><?php esc_html_e( 'What guides every session.', 'ezwest-photography' ); ?></h2></div><div class="ez-about-values__grid"><article><span>01</span><h3><?php esc_html_e( 'Comfort First', 'ezwest-photography' ); ?></h3><p><?php esc_html_e( 'Clear direction and an easy pace help you settle in, move naturally, and look like yourself.', 'ezwest-photography' ); ?></p></article><article><span>02</span><h3><?php esc_html_e( 'Intentional Craft', 'ezwest-photography' ); ?></h3><p><?php esc_html_e( 'Lighting, composition, location, and editing are handled deliberately from beginning to end.', 'ezwest-photography' ); ?></p></article><article><span>03</span><h3><?php esc_html_e( 'Lasting Value', 'ezwest-photography' ); ?></h3><p><?php esc_html_e( 'The goal is a collection that feels relevant now and meaningful years from now.', 'ezwest-photography' ); ?></p></article></div></div></section>
	<section class="ez-section ez-about-cta"><div class="ez-container"><p class="ez-eyebrow"><?php esc_html_e( 'Ready When You Are', 'ezwest-photography' ); ?></p><h2><?php esc_html_e( 'Let’s create something that feels unmistakably yours.', 'ezwest-photography' ); ?></h2><div><a class="ez-button" href="<?php echo esc_url( $booking_url ); ?>"><?php esc_html_e( 'Start Planning', 'ezwest-photography' ); ?></a><a class="ez-button ez-button--secondary" href="<?php echo esc_url( $gallery_url ); ?>"><?php esc_html_e( 'View the Work', 'ezwest-photography' ); ?></a></div></div></section>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
