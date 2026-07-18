<?php
/**
 * Template Name: EZWest Gallery
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
get_header();

$gallery_query = ezwest_gallery_query();
$filters       = array();

if ( $gallery_query->have_posts() ) {
	foreach ( $gallery_query->posts as $gallery_post ) {
		foreach ( ezwest_gallery_categories( $gallery_post->ID ) as $slug => $label ) {
			$filters[ $slug ] = $label;
		}
	}
	asort( $filters, SORT_NATURAL | SORT_FLAG_CASE );
}
?>
<main id="primary" class="site-main ez-gallery-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="ez-archive-header">
			<div class="ez-container ez-portfolio-intro">
				<p class="ez-eyebrow"><?php esc_html_e( 'Selected Work', 'ezwest-photography' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</div>
		</section>
	<?php endwhile; ?>

	<section class="ez-section ez-section--light">
		<div class="ez-container">
			<?php if ( ! empty( $filters ) ) : ?>
				<div class="ez-gallery-toolbar" data-ez-gallery-toolbar>
					<p class="screen-reader-text" id="ez-gallery-filter-label"><?php esc_html_e( 'Filter gallery', 'ezwest-photography' ); ?></p>
					<div class="ez-portfolio-filters" role="group" aria-labelledby="ez-gallery-filter-label">
						<button type="button" class="is-active" data-ez-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'ezwest-photography' ); ?></button>
						<?php foreach ( $filters as $slug => $label ) : ?>
							<button type="button" data-ez-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
						<?php endforeach; ?>
					</div>
					<p class="ez-gallery-count" aria-live="polite" data-ez-gallery-count></p>
				</div>
			<?php endif; ?>

			<?php if ( $gallery_query->have_posts() ) : ?>
				<div class="ez-gallery-grid" data-ez-gallery-grid>
					<?php while ( $gallery_query->have_posts() ) : $gallery_query->the_post();
						$categories = ezwest_gallery_categories( get_the_ID() );
						$image      = ezwest_gallery_image_data( get_the_ID() );
						$category_names = array_values( $categories );
						?>
						<article class="ez-gallery-card" data-ez-gallery-item data-categories="<?php echo esc_attr( implode( ' ', array_keys( $categories ) ) ); ?>">
							<?php if ( $image ) : ?>
								<button class="ez-gallery-card__media" type="button" data-ez-lightbox-open data-full="<?php echo esc_url( $image['url'] ); ?>" data-alt="<?php echo esc_attr( $image['alt'] ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-caption="<?php echo esc_attr( $image['caption'] ); ?>">
									<?php the_post_thumbnail( 'ezwest-portfolio-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
									<span class="ez-gallery-card__zoom" aria-hidden="true">+</span>
									<span class="screen-reader-text"><?php printf( esc_html__( 'Open %s in image viewer', 'ezwest-photography' ), esc_html( get_the_title() ) ); ?></span>
								</button>
							<?php else : ?>
								<div class="ez-gallery-card__media ez-portfolio-card__placeholder" aria-hidden="true"></div>
							<?php endif; ?>
							<div class="ez-gallery-card__content">
								<?php if ( $category_names ) : ?><p><?php echo esc_html( implode( ' · ', $category_names ) ); ?></p><?php endif; ?>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="ez-gallery-empty">
					<h2><?php esc_html_e( 'Your gallery is ready for photographs.', 'ezwest-photography' ); ?></h2>
					<p><?php esc_html_e( 'Publish Portfolio projects with featured images and they will appear here automatically.', 'ezwest-photography' ); ?></p>
				</div>
			<?php endif; wp_reset_postdata(); ?>
		</div>
	</section>
</main>

<div class="ez-lightbox" data-ez-lightbox hidden role="dialog" aria-modal="true" aria-labelledby="ez-lightbox-title">
	<div class="ez-lightbox__backdrop" data-ez-lightbox-close></div>
	<div class="ez-lightbox__panel">
		<button class="ez-lightbox__close" type="button" data-ez-lightbox-close aria-label="<?php esc_attr_e( 'Close image viewer', 'ezwest-photography' ); ?>">×</button>
		<button class="ez-lightbox__nav ez-lightbox__nav--prev" type="button" data-ez-lightbox-prev aria-label="<?php esc_attr_e( 'Previous image', 'ezwest-photography' ); ?>">‹</button>
		<figure>
			<img src="" alt="" data-ez-lightbox-image>
			<figcaption><strong id="ez-lightbox-title" data-ez-lightbox-title></strong><span data-ez-lightbox-caption></span></figcaption>
		</figure>
		<button class="ez-lightbox__nav ez-lightbox__nav--next" type="button" data-ez-lightbox-next aria-label="<?php esc_attr_e( 'Next image', 'ezwest-photography' ); ?>">›</button>
	</div>
</div>
<?php get_footer(); ?>
