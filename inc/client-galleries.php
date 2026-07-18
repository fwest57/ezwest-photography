<?php
/**
 * Private client galleries, proofing and controlled downloads.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/** Register the private client gallery post type. */
function ezwest_register_client_gallery_post_type() {
	register_post_type(
		'ez_client_gallery',
		array(
			'labels' => array(
				'name'          => __( 'Client Galleries', 'ezwest-photography' ),
				'singular_name' => __( 'Client Gallery', 'ezwest-photography' ),
				'add_new_item'  => __( 'Add Client Gallery', 'ezwest-photography' ),
				'edit_item'     => __( 'Edit Client Gallery', 'ezwest-photography' ),
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'menu_icon'           => 'dashicons-format-gallery',
			'rewrite'             => array( 'slug' => 'client-gallery' ),
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'ezwest_register_client_gallery_post_type' );

/** Register gallery image and delivery settings. */
function ezwest_register_client_gallery_meta() {
	register_post_meta(
		'ez_client_gallery',
		'_ezwest_gallery_images',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			),
			'sanitize_callback' => 'ezwest_sanitize_attachment_ids',
			'auth_callback'     => function () { return current_user_can( 'edit_posts' ); },
		)
	);
}
add_action( 'init', 'ezwest_register_client_gallery_meta' );

/** Sanitize attachment ID arrays. */
function ezwest_sanitize_attachment_ids( $value ) {
	if ( ! is_array( $value ) ) {
		$value = preg_split( '/\s*,\s*/', (string) $value );
	}
	return array_values( array_filter( array_unique( array_map( 'absint', $value ) ) ) );
}

/** Add the gallery delivery metabox. */
function ezwest_add_client_gallery_metabox() {
	add_meta_box(
		'ezwest-client-gallery-delivery',
		__( 'Client Gallery Delivery', 'ezwest-photography' ),
		'ezwest_render_client_gallery_metabox',
		'ez_client_gallery',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ezwest_add_client_gallery_metabox' );

/** Render client gallery settings. */
function ezwest_render_client_gallery_metabox( $post ) {
	wp_nonce_field( 'ezwest_save_client_gallery', 'ezwest_client_gallery_nonce' );
	$images          = ezwest_sanitize_attachment_ids( get_post_meta( $post->ID, '_ezwest_gallery_images', true ) );
	$downloads       = (bool) get_post_meta( $post->ID, '_ezwest_gallery_downloads', true );
	$proofing        = '' !== get_post_meta( $post->ID, '_ezwest_gallery_proofing', true ) ? (bool) get_post_meta( $post->ID, '_ezwest_gallery_proofing', true ) : true;
	$download_label  = get_post_meta( $post->ID, '_ezwest_gallery_download_label', true );
	$expiry          = get_post_meta( $post->ID, '_ezwest_gallery_expiry', true );
	?>
	<p><?php esc_html_e( 'Use WordPress password protection in the Publish panel to require a client password.', 'ezwest-photography' ); ?></p>
	<p>
		<label for="ezwest-gallery-images"><strong><?php esc_html_e( 'Image attachment IDs', 'ezwest-photography' ); ?></strong></label><br>
		<input class="widefat" id="ezwest-gallery-images" name="ezwest_gallery_images" value="<?php echo esc_attr( implode( ',', $images ) ); ?>" placeholder="123, 124, 125">
		<small><?php esc_html_e( 'Enter comma-separated Media Library attachment IDs in the desired display order.', 'ezwest-photography' ); ?></small>
	</p>
	<p><label><input type="checkbox" name="ezwest_gallery_proofing" value="1" <?php checked( $proofing ); ?>> <?php esc_html_e( 'Allow clients to mark favorites', 'ezwest-photography' ); ?></label></p>
	<p><label><input type="checkbox" name="ezwest_gallery_downloads" value="1" <?php checked( $downloads ); ?>> <?php esc_html_e( 'Allow individual image downloads', 'ezwest-photography' ); ?></label></p>
	<p>
		<label for="ezwest-gallery-download-label"><strong><?php esc_html_e( 'Download label', 'ezwest-photography' ); ?></strong></label><br>
		<input class="widefat" id="ezwest-gallery-download-label" name="ezwest_gallery_download_label" value="<?php echo esc_attr( $download_label ); ?>" placeholder="<?php esc_attr_e( 'Download high-resolution image', 'ezwest-photography' ); ?>">
	</p>
	<p>
		<label for="ezwest-gallery-expiry"><strong><?php esc_html_e( 'Gallery expiration date', 'ezwest-photography' ); ?></strong></label><br>
		<input type="date" id="ezwest-gallery-expiry" name="ezwest_gallery_expiry" value="<?php echo esc_attr( $expiry ); ?>">
	</p>
	<?php
}

/** Save gallery delivery settings. */
function ezwest_save_client_gallery_metabox( $post_id ) {
	if ( ! isset( $_POST['ezwest_client_gallery_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ezwest_client_gallery_nonce'] ) ), 'ezwest_save_client_gallery' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$images = isset( $_POST['ezwest_gallery_images'] ) ? ezwest_sanitize_attachment_ids( wp_unslash( $_POST['ezwest_gallery_images'] ) ) : array();
	update_post_meta( $post_id, '_ezwest_gallery_images', $images );
	update_post_meta( $post_id, '_ezwest_gallery_proofing', isset( $_POST['ezwest_gallery_proofing'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_ezwest_gallery_downloads', isset( $_POST['ezwest_gallery_downloads'] ) ? '1' : '0' );
	$label = isset( $_POST['ezwest_gallery_download_label'] ) ? sanitize_text_field( wp_unslash( $_POST['ezwest_gallery_download_label'] ) ) : '';
	update_post_meta( $post_id, '_ezwest_gallery_download_label', $label );
	$expiry = isset( $_POST['ezwest_gallery_expiry'] ) ? sanitize_text_field( wp_unslash( $_POST['ezwest_gallery_expiry'] ) ) : '';
	if ( $expiry && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $expiry ) ) {
		$expiry = '';
	}
	update_post_meta( $post_id, '_ezwest_gallery_expiry', $expiry );
}
add_action( 'save_post_ez_client_gallery', 'ezwest_save_client_gallery_metabox' );

/** Return gallery image IDs. */
function ezwest_client_gallery_image_ids( $post_id ) {
	return ezwest_sanitize_attachment_ids( get_post_meta( $post_id, '_ezwest_gallery_images', true ) );
}

/** Determine whether a gallery has expired. */
function ezwest_client_gallery_is_expired( $post_id ) {
	$expiry = get_post_meta( $post_id, '_ezwest_gallery_expiry', true );
	return $expiry && current_time( 'Y-m-d' ) > $expiry;
}

/** Download a permitted attachment after checking gallery access. */
function ezwest_client_gallery_download() {
	$gallery_id    = isset( $_GET['gallery'] ) ? absint( $_GET['gallery'] ) : 0;
	$attachment_id = isset( $_GET['image'] ) ? absint( $_GET['image'] ) : 0;
	$nonce         = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! $gallery_id || ! $attachment_id || ! wp_verify_nonce( $nonce, 'ezwest_gallery_download_' . $gallery_id . '_' . $attachment_id ) ) {
		wp_die( esc_html__( 'This download link is invalid.', 'ezwest-photography' ), '', array( 'response' => 403 ) );
	}
	if ( 'publish' !== get_post_status( $gallery_id ) || 'ez_client_gallery' !== get_post_type( $gallery_id ) ) {
		wp_die( esc_html__( 'This gallery is unavailable.', 'ezwest-photography' ), '', array( 'response' => 404 ) );
	}
	if ( post_password_required( $gallery_id ) || ezwest_client_gallery_is_expired( $gallery_id ) || ! get_post_meta( $gallery_id, '_ezwest_gallery_downloads', true ) ) {
		wp_die( esc_html__( 'Downloads are not available for this gallery.', 'ezwest-photography' ), '', array( 'response' => 403 ) );
	}
	if ( ! in_array( $attachment_id, ezwest_client_gallery_image_ids( $gallery_id ), true ) ) {
		wp_die( esc_html__( 'This image does not belong to the requested gallery.', 'ezwest-photography' ), '', array( 'response' => 403 ) );
	}
	$file = get_attached_file( $attachment_id );
	if ( ! $file || ! is_readable( $file ) ) {
		wp_die( esc_html__( 'The image file could not be found.', 'ezwest-photography' ), '', array( 'response' => 404 ) );
	}
	nocache_headers();
	header( 'Content-Type: ' . ( get_post_mime_type( $attachment_id ) ?: 'application/octet-stream' ) );
	header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( basename( $file ) ) . '"' );
	header( 'Content-Length: ' . filesize( $file ) );
	readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_readfile
	exit;
}
add_action( 'admin_post_nopriv_ezwest_gallery_download', 'ezwest_client_gallery_download' );
add_action( 'admin_post_ezwest_gallery_download', 'ezwest_client_gallery_download' );
