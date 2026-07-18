<?php
/**
 * Default archive template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<header class="ez-section ez-archive-header">
		<div class="ez-container">
			<p class="ez-eyebrow"><?php esc_html_e( 'Archive', 'ezwest-photography' ); ?></p>
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</div>
	</header>

	<section class="ez-section ez-section--light">
		<div class="ez-container">
			<?php if ( have_posts() ) : ?>
				<div class="ez-post-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'ez-post-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="ez-post-card__image">
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								</a>
							<?php endif; ?>

							<div class="ez-post-card__content">
								<p class="ez-eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
								<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
								<?php the_excerpt(); ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No content was found.', 'ezwest-photography' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
