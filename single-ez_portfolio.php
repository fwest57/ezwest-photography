<?php
/**
 * Single portfolio project template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main ez-portfolio-single">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="ez-portfolio-hero">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="ez-portfolio-hero__media">
						<?php the_post_thumbnail( 'full' ); ?>
					</div>
				<?php endif; ?>

				<div class="ez-portfolio-hero__overlay" aria-hidden="true"></div>

				<div class="ez-container ez-portfolio-hero__content">
					<?php
					$terms = get_the_terms( get_the_ID(), 'ez_portfolio_category' );
					if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) :
						?>
						<p class="ez-eyebrow"><?php echo esc_html( $terms[0]->name ); ?></p>
					<?php endif; ?>

					<h1><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>


					<?php
					$location     = get_post_meta( get_the_ID(), 'ez_location', true );
					$session_date = get_post_meta( get_the_ID(), 'ez_session_date', true );
					?>

					<?php if ( $location || $session_date ) : ?>
						<dl class="ez-portfolio-meta">
							<?php if ( $location ) : ?>
								<div>
									<dt><?php esc_html_e( 'Location', 'ezwest-photography' ); ?></dt>
									<dd><?php echo esc_html( $location ); ?></dd>
								</div>
							<?php endif; ?>

							<?php if ( $session_date ) : ?>
								<div>
									<dt><?php esc_html_e( 'Session Date', 'ezwest-photography' ); ?></dt>
									<dd><?php echo esc_html( wp_date( get_option( 'date_format' ), strtotime( $session_date ) ) ); ?></dd>
								</div>
							<?php endif; ?>
						</dl>
					<?php endif; ?>
				</div>
			</header>

			<section class="ez-section ez-section--light">
				<div class="ez-reading-width ez-portfolio-content ez-stack">
					<?php the_content(); ?>
				</div>
			</section>

			<nav class="ez-portfolio-navigation" aria-label="<?php esc_attr_e( 'Portfolio navigation', 'ezwest-photography' ); ?>">
				<div class="ez-container">
					<div><?php previous_post_link( '%link', '← %title' ); ?></div>
					<div><?php next_post_link( '%link', '%title →' ); ?></div>
				</div>
			</nav>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
