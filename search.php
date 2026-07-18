<?php
/**
 * Search results template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<header class="ez-section ez-archive-header">
		<div class="ez-container">
			<p class="ez-eyebrow"><?php esc_html_e( 'Search', 'ezwest-photography' ); ?></p>
			<h1>
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Results for “%s”', 'ezwest-photography' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<?php get_search_form(); ?>
		</div>
	</header>

	<section class="ez-section ez-section--light">
		<div class="ez-container">
			<?php if ( have_posts() ) : ?>
				<div class="ez-post-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'ez-post-card' ); ?>>
							<div class="ez-post-card__content">
								<p class="ez-eyebrow"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? __( 'Content', 'ezwest-photography' ) ); ?></p>
								<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
								<?php the_excerpt(); ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="ez-reading-width">
					<p><?php esc_html_e( 'Nothing matched your search. Try a broader term or explore the portfolio.', 'ezwest-photography' ); ?></p>
					<a class="ez-button" href="<?php echo esc_url( get_post_type_archive_link( 'ez_portfolio' ) ); ?>">
						<?php esc_html_e( 'View Portfolio', 'ezwest-photography' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
