<?php
/**
 * Portfolio archive template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
get_header();

$terms = get_terms( array( 'taxonomy' => 'ez_portfolio_category', 'hide_empty' => true ) );
?>
<main id="primary" class="site-main ez-portfolio-archive">
	<section class="ez-section ez-section--dark">
		<div class="ez-container ez-portfolio-intro">
			<p class="ez-eyebrow"><?php esc_html_e( 'Selected Work', 'ezwest-photography' ); ?></p>
			<h1><?php post_type_archive_title(); ?></h1>
			<p><?php esc_html_e( 'Explore weddings, portraits, graduations, and events photographed with a natural, polished style.', 'ezwest-photography' ); ?></p>
		</div>
	</section>

	<section class="ez-section ez-section--light">
		<div class="ez-container" data-ez-portfolio-app>
			<div class="ez-gallery-toolbar">
				<nav class="ez-portfolio-filters" aria-label="<?php esc_attr_e( 'Portfolio categories', 'ezwest-photography' ); ?>">
					<button type="button" class="is-active" data-ez-portfolio-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'ezwest-photography' ); ?></button>
					<?php if ( ! is_wp_error( $terms ) ) : foreach ( $terms as $term ) : ?>
						<button type="button" data-ez-portfolio-filter="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $term->name ); ?></button>
					<?php endforeach; endif; ?>
				</nav>
				<p class="ez-gallery-count" aria-live="polite" data-ez-portfolio-status><?php printf( esc_html( _n( '%s project', '%s projects', $wp_query->found_posts, 'ezwest-photography' ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) ); ?></p>
			</div>

			<div class="ez-gallery-grid ez-portfolio-ajax-grid" data-ez-gallery-grid data-ez-portfolio-grid aria-live="polite" aria-busy="false">
				<?php while ( have_posts() ) : the_post(); echo ezwest_render_portfolio_card( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endwhile; ?>
			</div>
			<p class="ez-portfolio-empty" data-ez-portfolio-empty hidden><?php esc_html_e( 'No projects were found in this category.', 'ezwest-photography' ); ?></p>
			<?php if ( $wp_query->max_num_pages > 1 ) : ?>
				<div class="ez-portfolio-load-more-wrap"><button class="ez-button ez-button--dark" type="button" data-ez-portfolio-more><?php esc_html_e( 'Load more work', 'ezwest-photography' ); ?></button></div>
			<?php endif; ?>
			<noscript><?php the_posts_pagination(); ?></noscript>
		</div>
	</section>
</main>
<?php get_template_part( 'templates/part', 'lightbox' ); get_footer(); ?>
