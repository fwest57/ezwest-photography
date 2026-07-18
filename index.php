<?php
/**
 * Main fallback template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main ez-section">
	<div class="ez-container ez-stack">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'ez-card ez-stack' ); ?>>
					<header>
						<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
					</header>
					<div>
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>

			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No content was found.', 'ezwest-photography' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
