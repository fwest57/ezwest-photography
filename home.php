<?php
/**
 * The template for the posts page.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="primary" class="site-main ez-blog-index">
	<header class="ez-archive-header">
		<div class="ez-container">
			<p class="ez-eyebrow"><?php esc_html_e( 'Journal', 'ezwest-photography' ); ?></p>
			<h1><?php single_post_title(); ?></h1>
		</div>
	</header>

	<div class="ez-container ez-content-layout">
		<section class="ez-post-list" aria-label="<?php esc_attr_e( 'Blog posts', 'ezwest-photography' ); ?>">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'ez-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="ez-post-card__image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
								<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>
						<div class="ez-post-card__content">
							<p class="ez-post-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
							<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No posts have been published yet.', 'ezwest-photography' ); ?></p>
			<?php endif; ?>
		</section>

		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
