<?php
/**
 * Portfolio helper functions.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get featured homepage portfolio projects.
 *
 * @param int $count Number of projects.
 * @return WP_Query
 */
function ezwest_get_featured_portfolio_query( $count = 3 ) {
	return new WP_Query(
		array(
			'post_type'      => 'ez_portfolio',
			'posts_per_page' => absint( $count ),
			'meta_key'       => 'ez_featured_home',
			'meta_value'     => '1',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
}


/**
 * Render one portfolio archive card.
 *
 * @param int $post_id Portfolio post ID.
 * @return string
 */
function ezwest_render_portfolio_card( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'ez_portfolio' !== $post->post_type ) {
		return '';
	}

	$image      = ezwest_gallery_image_data( $post_id );
	$categories = ezwest_gallery_categories( $post_id );
	$term_names = array_values( $categories );

	ob_start();
	?>
	<article id="post-<?php echo esc_attr( $post_id ); ?>" <?php post_class( 'ez-gallery-card ez-portfolio-result', $post_id ); ?> data-ez-gallery-item data-categories="<?php echo esc_attr( implode( ' ', array_keys( $categories ) ) ); ?>">
		<?php if ( $image ) : ?>
			<button class="ez-gallery-card__media" type="button" data-ez-lightbox-open data-full="<?php echo esc_url( $image['url'] ); ?>" data-alt="<?php echo esc_attr( $image['alt'] ); ?>" data-title="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" data-caption="<?php echo esc_attr( $image['caption'] ); ?>">
				<?php echo get_the_post_thumbnail( $post_id, 'ezwest-portfolio-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="ez-gallery-card__zoom" aria-hidden="true">+</span>
				<span class="screen-reader-text"><?php echo esc_html( sprintf( __( 'Open %s in image viewer', 'ezwest-photography' ), get_the_title( $post_id ) ) ); ?></span>
			</button>
		<?php else : ?>
			<div class="ez-gallery-card__media ez-portfolio-card__placeholder" aria-hidden="true"></div>
		<?php endif; ?>
		<div class="ez-gallery-card__content">
			<?php if ( $term_names ) : ?><p><?php echo esc_html( implode( ' · ', $term_names ) ); ?></p><?php endif; ?>
			<h2><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h2>
			<?php if ( has_excerpt( $post_id ) ) : ?><div class="ez-portfolio-result__excerpt"><?php echo esc_html( get_the_excerpt( $post_id ) ); ?></div><?php endif; ?>
		</div>
	</article>
	<?php
	return (string) ob_get_clean();
}
