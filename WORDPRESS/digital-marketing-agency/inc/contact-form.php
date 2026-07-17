<?php
/**
 * Contact Form: handled via AJAX so the page doesn't reload.
 * Security:
 *  - Nonce check (CSRF protection)
 *  - Honeypot field (basic bot protection)
 *  - sanitize_text_field / sanitize_email / sanitize_textarea_field on every input
 *  - Server-side validation (required fields, valid email, phone format)
 *  - Escaped output when the values are echoed back into the email body
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function dma_handle_contact_form() {

	// 1. Verify nonce.
	if ( ! isset( $_POST['dma_nonce'] ) || ! wp_verify_nonce( $_POST['dma_nonce'], 'dma_contact_form_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page and try again.', 'dma' ) ), 403 );
	}

	// 2. Honeypot: if this hidden field has any value, it's a bot -> silently succeed.
	if ( ! empty( $_POST['dma_hp'] ) ) {
		wp_send_json_success( array( 'message' => __( 'Thank you!', 'dma' ) ) );
	}

	// 3. Sanitize raw input.
	$name    = isset( $_POST['name'] )    ? sanitize_text_field( wp_unslash( $_POST['name'] ) )      : '';
	$email   = isset( $_POST['email'] )   ? sanitize_email( wp_unslash( $_POST['email'] ) )           : '';
	$phone   = isset( $_POST['phone'] )   ? sanitize_text_field( wp_unslash( $_POST['phone'] ) )      : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	// 4. Validate.
	$errors = array();

	if ( empty( $name ) || mb_strlen( $name ) < 2 ) {
		$errors['name'] = __( 'Please enter your full name.', 'dma' );
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'dma' );
	}
	if ( ! empty( $phone ) && ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $phone ) ) {
		$errors['phone'] = __( 'Please enter a valid phone number.', 'dma' );
	}
	if ( empty( $message ) || mb_strlen( $message ) < 10 ) {
		$errors['message'] = __( 'Please enter a message of at least 10 characters.', 'dma' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array(
			'message' => __( 'Please correct the errors below.', 'dma' ),
			'errors'  => $errors,
		), 422 );
	}

	// 5. Send email (escaped for safe HTML output in the message body).
	$to      = get_option( 'admin_email' );
	$subject = sprintf( /* translators: %s: site name */ __( 'New Contact Form Submission - %s', 'dma' ), get_bloginfo( 'name' ) );

	$body  = '<p><strong>' . esc_html__( 'Name:', 'dma' ) . '</strong> ' . esc_html( $name ) . '</p>';
	$body .= '<p><strong>' . esc_html__( 'Email:', 'dma' ) . '</strong> ' . esc_html( $email ) . '</p>';
	$body .= '<p><strong>' . esc_html__( 'Phone:', 'dma' ) . '</strong> ' . esc_html( $phone ) . '</p>';
	$body .= '<p><strong>' . esc_html__( 'Message:', 'dma' ) . '</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => __( 'Thanks! Your message has been sent. We will get back to you shortly.', 'dma' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Sorry, something went wrong sending your message. Please try again later.', 'dma' ) ), 500 );
	}
}
add_action( 'wp_ajax_dma_contact_form', 'dma_handle_contact_form' );
add_action( 'wp_ajax_nopriv_dma_contact_form', 'dma_handle_contact_form' );
