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