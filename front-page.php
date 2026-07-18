<?php
/**
 * Photography-focused front page.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
get_header();

$gallery_url      = ezwest_get_page_url( array( 'gallery', 'scattered', 'home-portfolio', 'portfolio' ), '/gallery/' );
$booking_url      = ezwest_get_page_url( array( 'booking', 'contact', 'contacts' ), '/booking/' );
$about_url        = ezwest_get_page_url( array( 'about-me', 'about' ), '/about-me/' );
$services_url     = ezwest_get_page_url( array( 'services' ), '/services/' );
$blog_url         = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
$hero_media       = ezwest_home_hero_media();
$portrait_id      = ezwest_home_portrait_id();
$work_query       = ezwest_home_work_query( 8 );
$testimonial_query = ezwest_get_testimonials( 3 );
$journal_query    = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
?>
<main id="primary" class="site-main ez-home">
	<section class="ez-hero" aria-labelledby="ez-hero-title">
		<div class="ez-hero__media" aria-hidden="true">
			<?php foreach ( $hero_media as $index => $media ) : ?>
				<div class="ez-hero__slide<?php echo 0 === $index ? ' is-active' : ''; ?>" style="background-image:url('<?php echo esc_url( $media['url'] ); ?>')"></div>
			<?php endforeach; ?>
		</div>
		<div class="ez-hero__shade" aria-hidden="true"></div>
		<div class="ez-container ez-hero__content">
			<p class="ez-eyebrow"><?php esc_html_e( 'Houston Graduation & Portrait Photographer', 'ezwest-photography' ); ?></p>
			<h1 id="ez-hero-title" class="ez-hero__title"><?php esc_html_e( 'Your milestone deserves more than a snapshot.', 'ezwest-photography' ); ?></h1>
			<p class="ez-hero__intro"><?php esc_html_e( 'Relaxed, professional photography that captures the confidence, personality, and emotion behind every achievement.', 'ezwest-photography' ); ?></p>
			<div class="ez-hero__actions">
				<a class="ez-button ez-button--primary" href="<?php echo esc_url( $booking_url ); ?>"><?php esc_html_e( 'Book Your Session', 'ezwest-photography' ); ?></a>
				<a class="ez-button ez-button--outline" href="<?php echo esc_url( $gallery_url ); ?>"><?php esc_html_e( 'Explore the Gallery', 'ezwest-photography' ); ?></a>
			</div>
		</div>
		<a class="ez-hero__scroll" href="#featured-work"><span><?php esc_html_e( 'View the work', 'ezwest-photography' ); ?></span><span aria-hidden="true">↓</span></a>
	</section>

	<section id="featured-work" class="ez-section ez-featured-work" aria-labelledby="ez-featured-work-title">
		<div class="ez-container">
			<div class="ez-featured-work__header">
				<div><p class="ez-eyebrow"><?php esc_html_e( 'Selected Work', 'ezwest-photography' ); ?></p><h2 id="ez-featured-work-title"><?php esc_html_e( 'Real people. Real milestones. Artfully preserved.', 'ezwest-photography' ); ?></h2></div>
				<a class="ez-text-link" href="<?php echo esc_url( $gallery_url ); ?>"><?php esc_html_e( 'View all work', 'ezwest-photography' ); ?><span aria-hidden="true">→</span></a>
			</div>
			<?php if ( $work_query->have_posts() ) : ?>
				<div class="ez-home-gallery">
					<?php while ( $work_query->have_posts() ) : $work_query->the_post(); $image_id = ezwest_home_work_image_id( get_the_ID() ); ?>
						<article class="ez-home-gallery__item"><a href="<?php the_permalink(); ?>">
							<?php if ( $image_id ) : echo wp_get_attachment_image( $image_id, 'ezwest-portfolio-card', false, array( 'loading' => 'lazy' ) ); else : ?><span class="ez-home-gallery__placeholder"></span><?php endif; ?>
							<span class="ez-home-gallery__caption"><span><?php the_title(); ?></span></span>
						</a></article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="ez-featured-work__empty"><p><?php esc_html_e( 'Published portfolio projects will appear here automatically.', 'ezwest-photography' ); ?></p></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="ez-section ez-home-services" aria-labelledby="ez-home-services-title">
		<div class="ez-container">
			<div class="ez-section-heading ez-section-heading--split"><div><p class="ez-eyebrow"><?php esc_html_e( 'Photography Services', 'ezwest-photography' ); ?></p><h2 id="ez-home-services-title"><?php esc_html_e( 'An experience designed around your story.', 'ezwest-photography' ); ?></h2></div><p><?php esc_html_e( 'Clear direction, professional lighting, and polished final images—without making the session feel stiff or complicated.', 'ezwest-photography' ); ?></p></div>
			<div class="ez-home-services__grid">
				<?php
				$services = array(
					array( '01', __( 'Graduations', 'ezwest-photography' ), __( 'Campus and studio portraits that celebrate the work, personality, and pride behind the achievement.', 'ezwest-photography' ), '/graduations/' ),
					array( '02', __( 'Portraits', 'ezwest-photography' ), __( 'Confident, expressive portraits for individuals, families, professionals, and personal brands.', 'ezwest-photography' ), '/portraits/' ),
					array( '03', __( 'Events', 'ezwest-photography' ), __( 'Thoughtful coverage of the people, atmosphere, details, and moments that shape your event.', 'ezwest-photography' ), '/events/' ),
					array( '04', __( 'Weddings', 'ezwest-photography' ), __( 'Calm, attentive storytelling that preserves both the important moments and everything between them.', 'ezwest-photography' ), '/weddings/' ),
				);
				foreach ( $services as $service ) : ?>
					<article class="ez-service-card"><span><?php echo esc_html( $service[0] ); ?></span><h3><?php echo esc_html( $service[1] ); ?></h3><p><?php echo esc_html( $service[2] ); ?></p><a href="<?php echo esc_url( home_url( $service[3] ) ); ?>"><?php esc_html_e( 'Explore service', 'ezwest-photography' ); ?> <span aria-hidden="true">→</span></a></article>
				<?php endforeach; ?>
			</div>
			<a class="ez-text-link ez-home-services__all" href="<?php echo esc_url( $services_url ); ?>"><?php esc_html_e( 'View all services', 'ezwest-photography' ); ?><span aria-hidden="true">→</span></a>
		</div>
	</section>

	<section class="ez-section ez-about-home" aria-labelledby="ez-about-home-title">
		<div class="ez-container ez-about-home__grid">
			<div class="ez-about-home__media"><?php if ( $portrait_id ) : echo wp_get_attachment_image( $portrait_id, 'large', false, array( 'loading' => 'lazy', 'alt' => __( 'Frank of EZWest Photography', 'ezwest-photography' ) ) ); else : ?><div class="ez-about-home__placeholder" aria-hidden="true"></div><?php endif; ?></div>
			<div class="ez-about-home__content"><p class="ez-eyebrow"><?php esc_html_e( 'The Photographer', 'ezwest-photography' ); ?></p><h2 id="ez-about-home-title"><?php esc_html_e( 'I’m Frank, the eye behind EZWest Photography.', 'ezwest-photography' ); ?></h2><p><?php esc_html_e( 'The best photographs are not simply well posed—they carry the energy, confidence, and connection of the people in them. I make the process comfortable, collaborative, and purposeful from planning through delivery.', 'ezwest-photography' ); ?></p><div class="ez-stats" aria-label="<?php esc_attr_e( 'EZWest Photography experience', 'ezwest-photography' ); ?>"><div><strong>140+</strong><span><?php esc_html_e( 'Finished sessions', 'ezwest-photography' ); ?></span></div><div><strong>105+</strong><span><?php esc_html_e( 'Studio sessions', 'ezwest-photography' ); ?></span></div><div><strong>230+</strong><span><?php esc_html_e( 'Happy clients', 'ezwest-photography' ); ?></span></div></div><a class="ez-text-link" href="<?php echo esc_url( $about_url ); ?>"><?php esc_html_e( 'Meet Frank', 'ezwest-photography' ); ?><span aria-hidden="true">→</span></a></div>
		</div>
	</section>

	<section class="ez-section ez-process" aria-labelledby="ez-process-title"><div class="ez-container"><div class="ez-section-heading"><p class="ez-eyebrow"><?php esc_html_e( 'What to Expect', 'ezwest-photography' ); ?></p><h2 id="ez-process-title"><?php esc_html_e( 'A clear process from first message to final gallery.', 'ezwest-photography' ); ?></h2></div><ol class="ez-process__grid"><li><span>01</span><h3><?php esc_html_e( 'Plan', 'ezwest-photography' ); ?></h3><p><?php esc_html_e( 'We choose the right session, location, timing, wardrobe direction, and visual goals.', 'ezwest-photography' ); ?></p></li><li><span>02</span><h3><?php esc_html_e( 'Photograph', 'ezwest-photography' ); ?></h3><p><?php esc_html_e( 'You receive confident direction while the session stays natural, relaxed, and true to you.', 'ezwest-photography' ); ?></p></li><li><span>03</span><h3><?php esc_html_e( 'Deliver', 'ezwest-photography' ); ?></h3><p><?php esc_html_e( 'Your strongest images are carefully selected, refined, and delivered in a polished online gallery.', 'ezwest-photography' ); ?></p></li></ol></div></section>

	<?php if ( $testimonial_query->have_posts() ) : ?>
	<section class="ez-section ez-testimonials" aria-labelledby="ez-testimonials-title"><div class="ez-container"><div class="ez-section-heading"><p class="ez-eyebrow"><?php esc_html_e( 'Client Notes', 'ezwest-photography' ); ?></p><h2 id="ez-testimonials-title"><?php esc_html_e( 'Kind words from people in front of the lens.', 'ezwest-photography' ); ?></h2></div><div class="ez-testimonials__grid"><?php while ( $testimonial_query->have_posts() ) : $testimonial_query->the_post(); ?><blockquote><div class="ez-testimonial__quote"><?php echo wp_kses_post( wpautop( has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 40 ) ) ); ?></div><cite><?php the_title(); ?></cite></blockquote><?php endwhile; wp_reset_postdata(); ?></div></div></section>
	<?php endif; ?>

	<?php if ( $journal_query->have_posts() ) : ?>
	<section class="ez-section ez-journal" aria-labelledby="ez-journal-title"><div class="ez-container"><div class="ez-section-heading ez-section-heading--split"><div><p class="ez-eyebrow"><?php esc_html_e( 'From the Journal', 'ezwest-photography' ); ?></p><h2 id="ez-journal-title"><?php esc_html_e( 'Sessions, stories, and practical photography guidance.', 'ezwest-photography' ); ?></h2></div><a class="ez-text-link" href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Visit the blog', 'ezwest-photography' ); ?><span aria-hidden="true">→</span></a></div><div class="ez-journal__grid"><?php while ( $journal_query->have_posts() ) : $journal_query->the_post(); ?><article class="ez-journal-card"><a class="ez-journal-card__image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); } else { echo '<span aria-hidden="true"></span>'; } ?></a><div><p><?php echo esc_html( get_the_date() ); ?></p><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><a class="ez-text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read story', 'ezwest-photography' ); ?><span aria-hidden="true">→</span></a></div></article><?php endwhile; wp_reset_postdata(); ?></div></div></section>
	<?php endif; ?>

	<section class="ez-section ez-cta" aria-labelledby="ez-cta-title"><div class="ez-container ez-cta__inner"><div><p class="ez-eyebrow"><?php esc_html_e( 'Your Story Starts Here', 'ezwest-photography' ); ?></p><h2 id="ez-cta-title"><?php esc_html_e( 'Let’s plan photographs you’ll be proud to keep.', 'ezwest-photography' ); ?></h2></div><a class="ez-button ez-button--dark" href="<?php echo esc_url( $booking_url ); ?>"><?php esc_html_e( 'Check Availability', 'ezwest-photography' ); ?></a></div></section>
</main>
<?php get_footer(); ?>
