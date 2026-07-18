<?php
/**
 * Default single-post template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main ez-section ez-section--light">
	<div class="ez-reading-width">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ez-stack' ); ?>>
				<header class="entry-header">
					<p class="ez-eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-thumbnail">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>

			<?php
			the_post_navigation();
			comments_template();
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
