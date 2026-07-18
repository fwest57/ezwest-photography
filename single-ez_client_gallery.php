<?php
/** Single private client gallery. @package EZWest_Photography */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
	$gallery_id = get_the_ID();
	?>
	<main id="primary" class="site-main ez-client-gallery" data-ez-client-gallery="<?php echo esc_attr( $gallery_id ); ?>">
		<section class="ez-client-gallery__hero">
			<div class="ez-container">
				<p class="ez-eyebrow"><?php esc_html_e( 'Private Client Gallery', 'ezwest-photography' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( ! post_password_required() ) : ?><div class="entry-content"><?php the_content(); ?></div><?php endif; ?>
			</div>
		</section>
		<section class="ez-section ez-section--light">
			<div class="ez-container">
			<?php if ( post_password_required() ) : ?>
				<div class="ez-client-gallery__access"><?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php elseif ( ezwest_client_gallery_is_expired( $gallery_id ) ) : ?>
				<div class="ez-gallery-empty"><h2><?php esc_html_e( 'This gallery has expired.', 'ezwest-photography' ); ?></h2><p><?php esc_html_e( 'Please contact EZWest Photography if you need the gallery reopened.', 'ezwest-photography' ); ?></p></div>
			<?php else :
				$image_ids = ezwest_client_gallery_image_ids( $gallery_id );
				$proofing  = (bool) get_post_meta( $gallery_id, '_ezwest_gallery_proofing', true );
				$downloads = (bool) get_post_meta( $gallery_id, '_ezwest_gallery_downloads', true );
				$label     = get_post_meta( $gallery_id, '_ezwest_gallery_download_label', true ) ?: __( 'Download image', 'ezwest-photography' );
				?>
				<div class="ez-client-gallery__toolbar">
					<p><strong data-ez-client-count><?php echo esc_html( count( $image_ids ) ); ?></strong> <?php esc_html_e( 'photographs', 'ezwest-photography' ); ?></p>
					<?php if ( $proofing ) : ?><button class="ez-button ez-button--outline" type="button" data-ez-show-favorites aria-pressed="false"><span data-ez-favorite-count>0</span> <?php esc_html_e( 'favorites', 'ezwest-photography' ); ?></button><?php endif; ?>
				</div>
				<?php if ( $image_ids ) : ?>
				<div class="ez-client-gallery__grid" data-ez-gallery-grid>
				<?php foreach ( $image_ids as $index => $attachment_id ) :
					$full = wp_get_attachment_image_url( $attachment_id, 'full' );
					if ( ! $full ) { continue; }
					$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: sprintf( __( 'Gallery photograph %d', 'ezwest-photography' ), $index + 1 );
					$download_url = wp_nonce_url( add_query_arg( array( 'action' => 'ezwest_gallery_download', 'gallery' => $gallery_id, 'image' => $attachment_id ), admin_url( 'admin-post.php' ) ), 'ezwest_gallery_download_' . $gallery_id . '_' . $attachment_id );
					?>
					<article class="ez-client-photo" data-ez-gallery-item data-image-id="<?php echo esc_attr( $attachment_id ); ?>">
						<button class="ez-client-photo__image" type="button" data-ez-lightbox-open data-full="<?php echo esc_url( $full ); ?>" data-alt="<?php echo esc_attr( $alt ); ?>" data-title="<?php echo esc_attr( get_the_title( $attachment_id ) ); ?>" data-caption="<?php echo esc_attr( wp_get_attachment_caption( $attachment_id ) ); ?>">
							<?php echo wp_get_attachment_image( $attachment_id, 'large', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
							<span class="screen-reader-text"><?php esc_html_e( 'Open photograph in image viewer', 'ezwest-photography' ); ?></span>
						</button>
						<div class="ez-client-photo__actions">
						<?php if ( $proofing ) : ?><button type="button" class="ez-client-photo__favorite" data-ez-favorite aria-pressed="false"><span aria-hidden="true">♡</span><span class="screen-reader-text"><?php esc_html_e( 'Add photograph to favorites', 'ezwest-photography' ); ?></span></button><?php endif; ?>
						<?php if ( $downloads ) : ?><a class="ez-client-photo__download" href="<?php echo esc_url( $download_url ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">↓</a><?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
				</div>
				<?php else : ?><div class="ez-gallery-empty"><h2><?php esc_html_e( 'Photographs are being prepared.', 'ezwest-photography' ); ?></h2></div><?php endif; ?>
			<?php endif; ?>
			</div>
		</section>
	</main>
	<?php get_template_part( 'templates/part', 'lightbox' ); ?>
<?php endwhile; get_footer(); ?>
