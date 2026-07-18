<?php
/**
 * Contact form processing.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Process photography inquiries.
 */
function ezwest_process_inquiry_form() {
	if ( ! isset( $_POST['ezwest_inquiry_nonce'] ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'invalid', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['ezwest_inquiry_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'ezwest_submit_inquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'invalid', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}

	$name         = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email        = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone        = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$service      = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$event_date   = isset( $_POST['event_date'] ) ? sanitize_text_field( wp_unslash( $_POST['event_date'] ) ) : '';
	$location     = isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '';
	$budget       = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	$referral     = isset( $_POST['referral'] ) ? sanitize_text_field( wp_unslash( $_POST['referral'] ) ) : '';
	$message      = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$privacy      = isset( $_POST['privacy'] );
	$honeypot     = isset( $_POST['company_website'] ) ? sanitize_text_field( wp_unslash( $_POST['company_website'] ) ) : '';
	$redirect_url = wp_get_referer() ?: home_url( '/contact/' );

	if ( $honeypot ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'success', $redirect_url ) );
		exit;
	}

	if ( ! $name || ! is_email( $email ) || ! $service || ! $message || ! $privacy ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'missing', $redirect_url ) );
		exit;
	}

	$recipient = function_exists( 'ezwest_get_public_email' ) ? ezwest_get_public_email() : get_option( 'admin_email' );
	$subject   = sprintf(
		/* translators: %s: service type. */
		__( 'New photography inquiry: %s', 'ezwest-photography' ),
		$service
	);

	$body = array(
		__( 'New inquiry received from the EZWest Photography website.', 'ezwest-photography' ),
		'',
		sprintf( __( 'Name: %s', 'ezwest-photography' ), $name ),
		sprintf( __( 'Email: %s', 'ezwest-photography' ), $email ),
		sprintf( __( 'Phone: %s', 'ezwest-photography' ), $phone ?: __( 'Not provided', 'ezwest-photography' ) ),
		sprintf( __( 'Service: %s', 'ezwest-photography' ), $service ),
		sprintf( __( 'Preferred date: %s', 'ezwest-photography' ), $event_date ?: __( 'Not provided', 'ezwest-photography' ) ),
		sprintf( __( 'Location: %s', 'ezwest-photography' ), $location ?: __( 'Not provided', 'ezwest-photography' ) ),
		sprintf( __( 'Budget: %s', 'ezwest-photography' ), $budget ?: __( 'Not provided', 'ezwest-photography' ) ),
		sprintf( __( 'Referral source: %s', 'ezwest-photography' ), $referral ?: __( 'Not provided', 'ezwest-photography' ) ),
		'',
		__( 'Message:', 'ezwest-photography' ),
		$message,
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $recipient, $subject, implode( "\n", $body ), $headers );

	if ( $sent ) {
		$confirmation_subject = __( 'We received your photography inquiry', 'ezwest-photography' );
		$confirmation_body    = sprintf(
			/* translators: %s: inquiry sender name. */
			__( "Hello %s,\n\nThank you for contacting EZWest Photography. Your inquiry has been received and will be reviewed personally. You can expect a reply with availability and next steps.\n\nWarmly,\nEZWest Photography", 'ezwest-photography' ),
			$name
		);

		wp_mail(
			$email,
			$confirmation_subject,
			$confirmation_body,
			array( 'Content-Type: text/plain; charset=UTF-8' )
		);
	}

	wp_safe_redirect( add_query_arg( 'inquiry', $sent ? 'success' : 'failed', $redirect_url ) );
	exit;
}
add_action( 'admin_post_nopriv_ezwest_submit_inquiry', 'ezwest_process_inquiry_form' );
add_action( 'admin_post_ezwest_submit_inquiry', 'ezwest_process_inquiry_form' );
