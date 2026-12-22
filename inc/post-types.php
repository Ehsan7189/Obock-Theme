<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function obock_register_post_types() {
	register_post_type( 'obock_service', array(
		'labels'        => array(
			'name'          => __( 'خدمات', 'obock' ),
			'singular_name' => __( 'خدمت', 'obock' ),
			'add_new'       => __( 'افزودن', 'obock' ),
			'add_new_item'  => __( 'افزودن خدمت جدید', 'obock' ),
			'edit_item'     => __( 'ویرایش خدمت', 'obock' ),
			'all_items'     => __( 'همه خدمات', 'obock' ),
			'not_found'     => __( 'موردی پیدا نشد.', 'obock' ),
		),
		'public'        => true,
		'has_archive'   => 'services',
		'rewrite'       => array( 'slug' => 'services' ),
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 5,
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
}