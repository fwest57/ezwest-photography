<?php
/**
 * Template Name: Photography Service
 * Template Post Type: page
 *
 * Reusable service-page template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$page_slug = get_post_field( 'post_name', get_the_ID() );

	$service_data = array(
		'weddings' => array(
			'eyebrow'     => __( 'Wedding Photography', 'ezwest-photography' ),
			'headline'    => __( 'Honest moments, artfully preserved.', 'ezwest-photography' ),
			'intro'       => __( 'From quiet preparations to the final dance, every chapter is photographed with intention and a calm, unobtrusive approach.', 'ezwest-photography' ),
			'category'    => 'weddings',
			'package_one' => __( 'Essential Wedding', 'ezwest-photography' ),
			'package_two' => __( 'Signature Wedding', 'ezwest-photography' ),
			'package_thr' => __( 'Full Story', 'ezwest-photography' ),
		),
		'portraits' => array(
			'eyebrow'     => __( 'Portrait Photography', 'ezwest-photography' ),
			'headline'    => __( 'Portraits that feel like you.', 'ezwest-photography' ),
			'intro'       => __( 'Relaxed direction, natural expression, and thoughtful lighting come together to create images with confidence and personality.', 'ezwest-photography' ),
			'category'    => 'portraits',
			'package_one' => __( 'Mini Portrait', 'ezwest-photography' ),
			'package_two' => __( 'Signature Portrait', 'ezwest-photography' ),
			'package_thr' => __( 'Personal Brand', 'ezwest-photography' ),
		),
		'graduations' => array(
			'eyebrow'     => __( 'Graduation Photography', 'ezwest-photography' ),
			'headline'    => __( 'Celebrate the work behind the moment.', 'ezwest-photography' ),
			'intro'       => __( 'Graduation sessions designed to honor the milestone, showcase personality, and create images worth sharing for years.', 'ezwest-photography' ),
			'category'    => 'graduations',
			'package_one' => __( 'Campus Mini', 'ezwest-photography' ),
			'package_two' => __( 'Graduate Story', 'ezwest-photography' ),
			'package_thr' => __( 'Friends Session', 'ezwest-photography' ),
		),
		'events' => array(
			'eyebrow'     => __( 'Event Photography', 'ezwest-photography' ),
			'headline'    => __( 'Coverage that captures the energy.', 'ezwest-photography' ),
			'intro'       => __( 'Professional event coverage focused on authentic interactions, important details, and the moments that define the experience.', 'ezwest-photography' ),
			'category'    => 'events',
			'package_one' => __( 'Two-Hour Coverage', 'ezwest-photography' ),
			'package_two' => __( 'Half-Day Coverage', 'ezwest-photography' ),
			'package_thr' => __( 'Full Event Story', 'ezwest-photography' ),
		),
	);

	$service = isset( $service_data[ $page_slug ] ) ? $service_data[ $page_slug ] : array(
		'eyebrow'     => get_the_title(),
		'headline'    => get_the_title(),
		'intro'       => has_excerpt() ? get_the_excerpt() : __( 'Professional photography tailored to your story, your goals, and your experience.', 'ezwest-photography' ),
		'category'    => '',
		'package_one' => __( 'Essential', 'ezwest-photography' ),
		'package_two' => __( 'Signature', 'ezwest-photography' ),
		'package_thr' => __( 'Complete', 'ezwest-photography' ),
	);

	$hero_style = has_post_thumbnail()
		? sprintf( ' style="background-image:url(%s)"', esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ) )
		: '';
	?>

	<main id="primary" class="site-main ez-service-page">
		<section class="ez-service-hero"<?php echo wp_kses_post( $hero_style ); ?>>
			<div class="ez-service-hero__overlay" aria-hidden="true"></div>
			<div class="ez-container ez-service-hero__content">
				<p class="ez-eyebrow"><?php echo esc_html( $service['eyebrow'] ); ?></p>
				<h1><?php echo esc_html( $service['headline'] ); ?></h1>
				<p><?php echo esc_html( $service['intro'] ); ?></p>
				<div class="ez-service-hero__actions">
					<a class="ez-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
						<?php esc_html_e( 'Book a Consultation', 'ezwest-photography' ); ?>
					</a>
					<a class="ez-button ez-button--secondary" href="#packages">
						<?php esc_html_e( 'View Packages', 'ezwest-photography' ); ?>
					</a>
				</div>
			</div>
		</section>

		<section class="ez-section ez-section--light">
			<div class="ez-reading-width ez-service-copy ez-stack">
				<?php the_content(); ?>
			</div>
		</section>

		<section id="packages" class="ez-section ez-service-packages" aria-labelledby="ez-service-packages-title">
			<div class="ez-container">
				<div class="ez-service-section-heading">
					<p class="ez-eyebrow"><?php esc_html_e( 'Photography Packages', 'ezwest-photography' ); ?></p>
					<h2 id="ez-service-packages-title"><?php esc_html_e( 'Choose the experience that fits your story.', 'ezwest-photography' ); ?></h2>
				</div>

				<div class="ez-service-package-grid">
					<?php
					$packages = array(
						array(
							'title' => $service['package_one'],
							'items' => array(
								__( 'Pre-session planning', 'ezwest-photography' ),
								__( 'Professional photography coverage', 'ezwest-photography' ),
								__( 'Curated online gallery', 'ezwest-photography' ),
							),
						),
						array(
							'title' => $service['package_two'],
							'items' => array(
								__( 'Extended coverage time', 'ezwest-photography' ),
								__( 'Multiple locations or looks', 'ezwest-photography' ),
								__( 'Expanded edited gallery', 'ezwest-photography' ),
							),
						),
						array(
							'title' => $service['package_thr'],
							'items' => array(
								__( 'Custom timeline and consultation', 'ezwest-photography' ),
								__( 'Complete storytelling coverage', 'ezwest-photography' ),
								__( 'Priority gallery delivery', 'ezwest-photography' ),
							),
						),
					);

					foreach ( $packages as $index => $package ) :
						?>
						<article class="ez-service-package<?php echo 1 === $index ? ' is-featured' : ''; ?>">
							<?php if ( 1 === $index ) : ?>
								<p class="ez-service-package__badge"><?php esc_html_e( 'Most Popular', 'ezwest-photography' ); ?></p>
							<?php endif; ?>
							<h3><?php echo esc_html( $package['title'] ); ?></h3>
							<ul>
								<?php foreach ( $package['items'] as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
								<?php esc_html_e( 'Request Details', 'ezwest-photography' ); ?> →
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="ez-section ez-section--light">
			<div class="ez-container">
				<div class="ez-service-section-heading ez-service-section-heading--dark">
					<p class="ez-eyebrow"><?php esc_html_e( 'Related Work', 'ezwest-photography' ); ?></p>
					<h2><?php esc_html_e( 'See the experience in photographs.', 'ezwest-photography' ); ?></h2>
				</div>

				<?php
				$portfolio_args = array(
					'post_type'      => 'ez_portfolio',
					'posts_per_page' => 3,
					'no_found_rows'  => true,
				);

				if ( $service['category'] ) {
					$portfolio_args['tax_query'] = array(
						array(
							'taxonomy' => 'ez_portfolio_category',
							'field'    => 'slug',
							'terms'    => $service['category'],
						),
					);
				}

				$service_projects = new WP_Query( $portfolio_args );
				?>

				<?php if ( $service_projects->have_posts() ) : ?>
					<div class="ez-service-portfolio-grid">
						<?php while ( $service_projects->have_posts() ) : $service_projects->the_post(); ?>
							<article class="ez-service-project">
								<a href="<?php the_permalink(); ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'ezwest-portfolio-card', array( 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<div class="ez-service-project__placeholder" aria-hidden="true"></div>
									<?php endif; ?>
									<span><?php the_title(); ?></span>
								</a>
							</article>
						<?php endwhile; ?>
					</div>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Related portfolio projects will appear here after they are published.', 'ezwest-photography' ); ?></p>
				<?php endif; ?>

				<div class="ez-service-portfolio-link">
					<a class="ez-button ez-button--secondary" href="<?php echo esc_url( get_post_type_archive_link( 'ez_portfolio' ) ); ?>">
						<?php esc_html_e( 'Explore the Portfolio', 'ezwest-photography' ); ?>
					</a>
				</div>
			</div>
		</section>

		<section class="ez-service-cta">
			<div class="ez-container">
				<p class="ez-eyebrow"><?php esc_html_e( 'Let’s Create Something Lasting', 'ezwest-photography' ); ?></p>
				<h2><?php esc_html_e( 'Ready to plan your photography experience?', 'ezwest-photography' ); ?></h2>
				<a class="ez-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php esc_html_e( 'Start the Conversation', 'ezwest-photography' ); ?>
				</a>
			</div>
		</section>
	</main>

	<?php
endwhile;

get_footer();
