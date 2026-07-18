<?php
/**
 * Native booking request workflow.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return booking packages used by the form and validation layer.
 */
function ezwest_get_booking_packages() {
	return apply_filters(
		'ezwest_booking_packages',
		array(
			'essential' => array(
				'name'        => __( 'Essential Session', 'ezwest-photography' ),
				'price'       => __( 'Starting at $275', 'ezwest-photography' ),
				'description' => __( 'A focused portrait experience for individuals, couples, or graduates.', 'ezwest-photography' ),
				'features'    => array( __( 'Up to 60 minutes', 'ezwest-photography' ), __( 'One location', 'ezwest-photography' ), __( 'Curated digital gallery', 'ezwest-photography' ) ),
			),
			'signature' => array(
				'name'        => __( 'Signature Story', 'ezwest-photography' ),
				'price'       => __( 'Starting at $475', 'ezwest-photography' ),
				'description' => __( 'More time, variety, and planning for families, branding, and milestone sessions.', 'ezwest-photography' ),
				'features'    => array( __( 'Up to 2 hours', 'ezwest-photography' ), __( 'Two nearby locations', 'ezwest-photography' ), __( 'Planning consultation', 'ezwest-photography' ) ),
			),
			'event' => array(
				'name'        => __( 'Event Coverage', 'ezwest-photography' ),
				'price'       => __( 'Custom proposal', 'ezwest-photography' ),
				'description' => __( 'Flexible coverage for celebrations, corporate events, and community gatherings.', 'ezwest-photography' ),
				'features'    => array( __( 'Coverage built around your timeline', 'ezwest-photography' ), __( 'Private online gallery', 'ezwest-photography' ), __( 'Commercial licensing options', 'ezwest-photography' ) ),
			),
			'custom' => array(
				'name'        => __( 'Custom Request', 'ezwest-photography' ),
				'price'       => __( 'Let’s discuss it', 'ezwest-photography' ),
				'description' => __( 'For projects that need a tailored scope, travel, production, or special deliverables.', 'ezwest-photography' ),
				'features'    => array( __( 'Custom planning', 'ezwest-photography' ), __( 'Flexible production needs', 'ezwest-photography' ), __( 'Personalized estimate', 'ezwest-photography' ) ),
			),
		)
	);
}

function ezwest_register_booking_request_type() {
	register_post_type(
		'ez_booking_request',
		array(
			'labels' => array(
				'name'          => __( 'Booking Requests', 'ezwest-photography' ),
				'singular_name' => __( 'Booking Request', 'ezwest-photography' ),
				'menu_name'     => __( 'Bookings', 'ezwest-photography' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'ezwest_register_booking_request_type' );

function ezwest_booking_redirect( $status ) {
	$url = wp_get_referer() ?: ezwest_get_page_url( array( 'booking' ), '/booking/' );
	wp_safe_redirect( add_query_arg( 'booking_request', sanitize_key( $status ), $url ) . '#booking-form' );
	exit;
}

function ezwest_process_booking_request() {
	if ( empty( $_POST['ezwest_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ezwest_booking_nonce'] ) ), 'ezwest_submit_booking' ) ) {
		ezwest_booking_redirect( 'invalid' );
	}

	$honeypot = isset( $_POST['company_site'] ) ? sanitize_text_field( wp_unslash( $_POST['company_site'] ) ) : '';
	if ( $honeypot ) {
		ezwest_booking_redirect( 'success' );
	}

	$name           = isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : '';
	$email          = isset( $_POST['client_email'] ) ? sanitize_email( wp_unslash( $_POST['client_email'] ) ) : '';
	$phone          = isset( $_POST['client_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['client_phone'] ) ) : '';
	$contact_method = isset( $_POST['contact_method'] ) ? sanitize_key( wp_unslash( $_POST['contact_method'] ) ) : 'email';
	$session        = isset( $_POST['session_type'] ) ? sanitize_text_field( wp_unslash( $_POST['session_type'] ) ) : '';
	$package        = isset( $_POST['package'] ) ? sanitize_key( wp_unslash( $_POST['package'] ) ) : '';
	$date           = isset( $_POST['preferred_date'] ) ? sanitize_text_field( wp_unslash( $_POST['preferred_date'] ) ) : '';
	$alternate      = isset( $_POST['alternate_date'] ) ? sanitize_text_field( wp_unslash( $_POST['alternate_date'] ) ) : '';
	$time_window    = isset( $_POST['time_window'] ) ? sanitize_key( wp_unslash( $_POST['time_window'] ) ) : '';
	$location       = isset( $_POST['session_location'] ) ? sanitize_text_field( wp_unslash( $_POST['session_location'] ) ) : '';
	$party_size     = isset( $_POST['party_size'] ) ? absint( $_POST['party_size'] ) : 0;
	$budget         = isset( $_POST['budget_range'] ) ? sanitize_text_field( wp_unslash( $_POST['budget_range'] ) ) : '';
	$referral       = isset( $_POST['referral_source'] ) ? sanitize_text_field( wp_unslash( $_POST['referral_source'] ) ) : '';
	$details        = isset( $_POST['session_details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['session_details'] ) ) : '';
	$consent        = ! empty( $_POST['booking_consent'] );

	$allowed_sessions = array( 'Graduation', 'Portrait', 'Couples / Engagement', 'Family', 'Event', 'Commercial / Branding', 'Other' );
	$allowed_packages = array_keys( ezwest_get_booking_packages() );
	$allowed_contact  = array( 'email', 'phone', 'text' );
	$allowed_times    = array( 'morning', 'afternoon', 'evening', 'flexible' );
	$today            = wp_date( 'Y-m-d' );
	$valid_date       = (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date >= $today;
	$valid_alternate  = ! $alternate || ( (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $alternate ) && $alternate >= $today );
	$rate_key         = 'ezwest_booking_' . md5( strtolower( $email ) . '|' . ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ) );

	if ( get_transient( $rate_key ) ) {
		ezwest_booking_redirect( 'rate_limited' );
	}

	if ( ! $name || ! is_email( $email ) || ! in_array( $session, $allowed_sessions, true ) || ! in_array( $package, $allowed_packages, true ) || ! in_array( $contact_method, $allowed_contact, true ) || ! in_array( $time_window, $allowed_times, true ) || ! $valid_date || ! $valid_alternate || ! $details || ! $consent ) {
		ezwest_booking_redirect( 'missing' );
	}

	set_transient( $rate_key, 1, MINUTE_IN_SECONDS );
	$package_data = ezwest_get_booking_packages()[ $package ];
	$request_id = wp_insert_post(
		array(
			'post_type'   => 'ez_booking_request',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s — %s — %s', $name, $session, $date ),
		),
		true
	);

	if ( is_wp_error( $request_id ) ) {
		ezwest_booking_redirect( 'failed' );
	}

	$fields = compact( 'name', 'email', 'phone', 'contact_method', 'session', 'package', 'date', 'alternate', 'time_window', 'location', 'party_size', 'budget', 'referral', 'details' );
	foreach ( $fields as $key => $value ) {
		update_post_meta( $request_id, '_ez_booking_' . $key, $value );
	}
	update_post_meta( $request_id, '_ez_booking_package_name', $package_data['name'] );
	update_post_meta( $request_id, '_ez_booking_status', 'new' );
	update_post_meta( $request_id, '_ez_booking_submitted_at', current_time( 'mysql' ) );

	$recipient = function_exists( 'ezwest_get_public_email' ) ? ezwest_get_public_email() : get_option( 'admin_email' );
	$subject   = sprintf( __( 'New session request: %1$s on %2$s', 'ezwest-photography' ), $session, $date );
	$body      = array(
		__( 'A new photography session request was submitted.', 'ezwest-photography' ), '',
		'Name: ' . $name, 'Email: ' . $email, 'Phone: ' . ( $phone ?: 'Not provided' ),
		'Preferred contact: ' . ucfirst( $contact_method ), 'Session: ' . $session,
		'Package: ' . $package_data['name'], 'Preferred date: ' . $date,
		'Alternate date: ' . ( $alternate ?: 'Not provided' ), 'Preferred time: ' . ucfirst( $time_window ),
		'Location: ' . ( $location ?: 'Not provided' ), 'Party size: ' . ( $party_size ?: 'Not provided' ),
		'Budget: ' . ( $budget ?: 'Not provided' ), 'Referral: ' . ( $referral ?: 'Not provided' ), '', 'Details:', $details,
	);
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' );
	$sent = wp_mail( $recipient, $subject, implode( "\n", $body ), $headers );

	if ( $sent ) {
		wp_mail(
			$email,
			__( 'Your EZWest Photography session request', 'ezwest-photography' ),
			sprintf( __( "Hello %1$s,\n\nYour request for %2$s on %3$s has been received. This is not yet a confirmed appointment. I will review availability and contact you with pricing and next steps.\n\nThank you,\nEZWest Photography", 'ezwest-photography' ), $name, $package_data['name'], $date ),
			array( 'Content-Type: text/plain; charset=UTF-8' )
		);
	}

	ezwest_booking_redirect( $sent ? 'success' : 'saved' );
}
add_action( 'admin_post_nopriv_ezwest_submit_booking', 'ezwest_process_booking_request' );
add_action( 'admin_post_ezwest_submit_booking', 'ezwest_process_booking_request' );

function ezwest_booking_request_columns( $columns ) {
	return array(
		'cb'        => $columns['cb'],
		'title'     => __( 'Request', 'ezwest-photography' ),
		'session'   => __( 'Session', 'ezwest-photography' ),
		'package'   => __( 'Package', 'ezwest-photography' ),
		'preferred' => __( 'Preferred Date', 'ezwest-photography' ),
		'email'     => __( 'Email', 'ezwest-photography' ),
		'status'    => __( 'Status', 'ezwest-photography' ),
		'date'      => __( 'Received', 'ezwest-photography' ),
	);
}
add_filter( 'manage_ez_booking_request_posts_columns', 'ezwest_booking_request_columns' );

function ezwest_booking_request_column_content( $column, $post_id ) {
	$map = array( 'session' => '_ez_booking_session', 'package' => '_ez_booking_package_name', 'preferred' => '_ez_booking_date', 'email' => '_ez_booking_email', 'status' => '_ez_booking_status' );
	if ( isset( $map[ $column ] ) ) {
		$value = (string) get_post_meta( $post_id, $map[ $column ], true );
		if ( 'email' === $column && is_email( $value ) ) {
			echo '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( 'status' === $column ) {
			echo '<span class="ez-booking-status ez-booking-status--' . esc_attr( sanitize_html_class( $value ) ) . '">' . esc_html( ucfirst( $value ?: 'new' ) ) . '</span>';
		} else {
			echo esc_html( $value );
		}
	}
}
add_action( 'manage_ez_booking_request_posts_custom_column', 'ezwest_booking_request_column_content', 10, 2 );

function ezwest_booking_request_meta_box() {
	add_meta_box( 'ezwest-booking-details', __( 'Session Request Details', 'ezwest-photography' ), 'ezwest_render_booking_request_meta_box', 'ez_booking_request', 'normal', 'high' );
	add_meta_box( 'ezwest-booking-workflow', __( 'Booking Workflow', 'ezwest-photography' ), 'ezwest_render_booking_workflow_meta_box', 'ez_booking_request', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'ezwest_booking_request_meta_box' );

function ezwest_render_booking_request_meta_box( $post ) {
	$labels = array(
		'name' => __( 'Name', 'ezwest-photography' ), 'email' => __( 'Email', 'ezwest-photography' ), 'phone' => __( 'Phone', 'ezwest-photography' ),
		'contact_method' => __( 'Preferred contact', 'ezwest-photography' ), 'session' => __( 'Session', 'ezwest-photography' ), 'package_name' => __( 'Package', 'ezwest-photography' ),
		'date' => __( 'Preferred date', 'ezwest-photography' ), 'alternate' => __( 'Alternate date', 'ezwest-photography' ), 'time_window' => __( 'Preferred time', 'ezwest-photography' ),
		'location' => __( 'Location', 'ezwest-photography' ), 'party_size' => __( 'Number of people', 'ezwest-photography' ), 'budget' => __( 'Budget', 'ezwest-photography' ),
		'referral' => __( 'Referral source', 'ezwest-photography' ), 'details' => __( 'Details', 'ezwest-photography' ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $labels as $key => $label ) {
		$value = (string) get_post_meta( $post->ID, '_ez_booking_' . $key, true );
		if ( 'email' === $key && is_email( $value ) ) {
			$value_html = '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( 'phone' === $key && $value ) {
			$value_html = '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $value ) ) . '">' . esc_html( $value ) . '</a>';
		} else {
			$value_html = nl2br( esc_html( $value ?: '—' ) );
		}
		echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $value_html ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

function ezwest_render_booking_workflow_meta_box( $post ) {
	wp_nonce_field( 'ezwest_save_booking_workflow', 'ezwest_booking_workflow_nonce' );
	$status = (string) get_post_meta( $post->ID, '_ez_booking_status', true );
	$notes  = (string) get_post_meta( $post->ID, '_ez_booking_notes', true );
	$statuses = array( 'new' => __( 'New', 'ezwest-photography' ), 'contacted' => __( 'Contacted', 'ezwest-photography' ), 'consultation' => __( 'Consultation scheduled', 'ezwest-photography' ), 'confirmed' => __( 'Confirmed', 'ezwest-photography' ), 'completed' => __( 'Completed', 'ezwest-photography' ), 'declined' => __( 'Declined', 'ezwest-photography' ) );
	echo '<p><label for="ez_booking_status"><strong>' . esc_html__( 'Status', 'ezwest-photography' ) . '</strong></label></p><select id="ez_booking_status" name="ez_booking_status" style="width:100%">';
	foreach ( $statuses as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '" ' . selected( $status ?: 'new', $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p><label for="ez_booking_notes"><strong>' . esc_html__( 'Internal notes', 'ezwest-photography' ) . '</strong></label></p><textarea id="ez_booking_notes" name="ez_booking_notes" rows="8" style="width:100%">' . esc_textarea( $notes ) . '</textarea><p class="description">' . esc_html__( 'Notes are private and never shown to the client.', 'ezwest-photography' ) . '</p>';
}

function ezwest_save_booking_workflow( $post_id ) {
	if ( ! isset( $_POST['ezwest_booking_workflow_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ezwest_booking_workflow_nonce'] ) ), 'ezwest_save_booking_workflow' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$allowed = array( 'new', 'contacted', 'consultation', 'confirmed', 'completed', 'declined' );
	$status = isset( $_POST['ez_booking_status'] ) ? sanitize_key( wp_unslash( $_POST['ez_booking_status'] ) ) : 'new';
	$notes  = isset( $_POST['ez_booking_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ez_booking_notes'] ) ) : '';
	if ( in_array( $status, $allowed, true ) ) {
		update_post_meta( $post_id, '_ez_booking_status', $status );
	}
	update_post_meta( $post_id, '_ez_booking_notes', $notes );
}
add_action( 'save_post_ez_booking_request', 'ezwest_save_booking_workflow' );

function ezwest_booking_admin_styles() {
	$screen = get_current_screen();
	if ( $screen && 'ez_booking_request' === $screen->post_type ) {
		echo '<style>.column-status{width:115px}.ez-booking-status{display:inline-block;padding:4px 8px;border-radius:999px;background:#e5e7eb;font-weight:600}.ez-booking-status--new{background:#dbeafe;color:#1e40af}.ez-booking-status--confirmed,.ez-booking-status--completed{background:#dcfce7;color:#166534}.ez-booking-status--declined{background:#fee2e2;color:#991b1b}</style>';
	}
}
add_action( 'admin_head', 'ezwest_booking_admin_styles' );
