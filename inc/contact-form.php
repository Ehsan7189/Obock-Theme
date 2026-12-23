<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function obock_project_types() {
	return array(
		__( 'سایت شرکتی', 'obock' ),
		__( 'سایت فروشگاهی', 'obock' ),
		__( 'سایر', 'obock' ),
	);
}

function obock_normalize_digits($text) {
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	$arabic  = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$english = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

	$text = str_replace( $persian, $english, $text );
	return str_replace( $arabic, $english, $text );
}
function obock_redirect_with_status($status) {
	$back = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/contact/' );
	}
	$back = remove_query_arg( 'obock_status', $back );

	wp_safe_redirect( add_query_arg( 'obock_status', $status, $back ) );
	exit;
}

function obock_handle_contact_form() {

	if ( ! isset( $_POST['obock_contact_nonce'] )
	     || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['obock_contact_nonce'] ) ), 'obock_contact_action' ) ) {
		obock_redirect_with_status( 'error' );
	}

	if ( ! empty( $_POST['obock_website'] ) ) {
		obock_redirect_with_status( 'sent' );
	}

	$name      = isset( $_POST['obock_name'] ) ? sanitize_text_field( wp_unslash( $_POST['obock_name'] ) ) : '';
	$phone     = isset( $_POST['obock_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['obock_phone'] ) ) : '';
	$raw_email = isset( $_POST['obock_email'] ) ? sanitize_text_field( wp_unslash( $_POST['obock_email'] ) ) : '';
	$type      = isset( $_POST['obock_type'] ) ? sanitize_text_field( wp_unslash( $_POST['obock_type'] ) ) : '';
	$message   = isset( $_POST['obock_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['obock_message'] ) ) : '';

	$email = sanitize_email( $raw_email );
	$phone = preg_replace( '/[\s\-]/', '', obock_normalize_digits( $phone ) );

	if ( ! in_array( $type, obock_project_types(), true ) ) {
		$type = '';
	}

	if ( '' === $name || '' === $message || ! preg_match( '/^\+?[0-9]{8,15}$/', $phone ) ) {
		obock_redirect_with_status( 'invalid' );
	}

	if ( '' !== $raw_email && ! is_email( $email ) ) {
		obock_redirect_with_status( 'invalid' );
	}

	$content = sprintf(
		"تلفن: %s\nایمیل: %s\nنوع پروژه: %s\n\n%s",
		$phone,
		$email,
		$type,
		$message
	);

	wp_insert_post( array(
		'post_type'    => 'obock_request',
		'post_status'  => 'private',
		'post_title'   => sprintf( __( 'درخواست از %s', 'obock' ), $name ),
		'post_content' => $content,
	) );

	$headers = array();
	if ( '' !== $email ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( __( 'درخواست جدید از %s', 'obock' ), $name ),
		$content,
		$headers
	);

	obock_redirect_with_status( 'sent' );
};

add_action( 'admin_post_nopriv_obock_contact', 'obock_handle_contact_form' );
add_action( 'admin_post_obock_contact', 'obock_handle_contact_form' );
