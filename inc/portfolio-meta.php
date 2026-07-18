<?php
/**
 * Portfolio metadata controls.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register portfolio metadata.
 */
function ezwest_register_portfolio_meta() {
	register_post_meta(
		'ez_portfolio',
		'ez_location',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'sanitize_text_field',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'ez_portfolio',
		'ez_session_date',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'sanitize_text_field',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'ez_portfolio',
		'ez_featured_home',
		array(
			'type'              => 'boolean',
			'single'            => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'ezwest_register_portfolio_meta' );

/**
 * Add portfolio details meta box.
 */
function ezwest_add_portfolio_meta_box() {
	add_meta_box(
		'ezwest-portfolio-details',
		__( 'Portfolio Details', 'ezwest-photography' ),
		'ezwest_render_portfolio_meta_box',
		'ez_portfolio',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'ezwest_add_portfolio_meta_box' );

/**
 * Render portfolio details fields.
 *
 * @param WP_Post $post Current post.
 */
function ezwest_render_portfolio_meta_box( $post ) {
	wp_nonce_field( 'ezwest_save_portfolio_meta', 'ezwest_portfolio_meta_nonce' );

	$location      = get_post_meta( $post->ID, 'ez_location', true );
	$session_date  = get_post_meta( $post->ID, 'ez_session_date', true );
	$featured_home = (bool) get_post_meta( $post->ID, 'ez_featured_home', true );
	?>
	<p>
		<label for="ez_location"><strong><?php esc_html_e( 'Location', 'ezwest-photography' ); ?></strong></label>
		<input class="widefat" id="ez_location" name="ez_location" type="text" value="<?php echo esc_attr( $location ); ?>">
	</p>

	<p>
		<label for="ez_session_date"><strong><?php esc_html_e( 'Session Date', 'ezwest-photography' ); ?></strong></label>
		<input class="widefat" id="ez_session_date" name="ez_session_date" type="date" value="<?php echo esc_attr( $session_date ); ?>">
	</p>

	<p>
		<label>
			<input name="ez_featured_home" type="checkbox" value="1" <?php checked( $featured_home ); ?>>
			<?php esc_html_e( 'Feature this project on the homepage', 'ezwest-photography' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Save portfolio details.
 *
 * @param int $post_id Post ID.
 */
function ezwest_save_portfolio_meta( $post_id ) {
	if (
		! isset( $_POST['ezwest_portfolio_meta_nonce'] ) ||
		! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['ezwest_portfolio_meta_nonce'] ) ),
			'ezwest_save_portfolio_meta'
		)
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$location = isset( $_POST['ez_location'] )
		? sanitize_text_field( wp_unslash( $_POST['ez_location'] ) )
		: '';

	$session_date = isset( $_POST['ez_session_date'] )
		? sanitize_text_field( wp_unslash( $_POST['ez_session_date'] ) )
		: '';

	update_post_meta( $post_id, 'ez_location', $location );
	update_post_meta( $post_id, 'ez_session_date', $session_date );
	update_post_meta( $post_id, 'ez_featured_home', isset( $_POST['ez_featured_home'] ) ? 1 : 0 );
}
add_action( 'save_post_ez_portfolio', 'ezwest_save_portfolio_meta' );
