<?php
/**
 * Default page template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main ez-section">
	<div class="ez-reading-width">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ez-stack' ); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<div class="entry-content ez-stack">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'ezwest-photography' ),
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
