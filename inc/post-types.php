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

	register_post_type( 'obock_portfolio', array(
		'labels'        => array(
			'name'          => __( 'نمونه‌کارها', 'obock' ),
			'singular_name' => __( 'نمونه‌کار', 'obock' ),
			'add_new'       => __( 'افزودن', 'obock' ),
			'add_new_item'  => __( 'افزودن نمونه‌کار جدید', 'obock' ),
			'edit_item'     => __( 'ویرایش نمونه‌کار', 'obock' ),
			'all_items'     => __( 'همه نمونه‌کارها', 'obock' ),
			'not_found'     => __( 'موردی پیدا نشد.', 'obock' ),
		),
		'public'        => true,
		'has_archive'   => 'portfolio',
		'rewrite'       => array( 'slug' => 'portfolio' ),
		'menu_icon'     => 'dashicons-portfolio',
		'menu_position' => 6,
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
	) );

	register_post_type( 'obock_request', array(
		'labels'        => array(
			'name'          => __( 'درخواست‌ها', 'obock' ),
			'singular_name' => __( 'درخواست', 'obock' ),
			'all_items'     => __( 'همه درخواست‌ها', 'obock' ),
			'edit_item'     => __( 'مشاهده درخواست', 'obock' ),
			'not_found'     => __( 'هنوز درخواستی ثبت نشده.', 'obock' ),
		),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-email',
		'menu_position' => 7,
		'supports'      => array( 'title', 'editor' ),
		'capabilities'  => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'  => true,
	) );
}

add_action( 'init', 'obock_register_post_types' );

function obock_rewrite_flush() {
	obock_register_post_types();
	flush_rewrite_rules();
}

add_action( 'after_switch_theme', 'obock_rewrite_flush' );