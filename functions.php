<?php

// safety lock
if(!defined('ABSPATH')) {
	exit;
}

require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/contact-form.php';

function obock_setup() {
	//languages
	load_theme_textdomain('obock', get_template_directory() . '/languages');
    // Title
	add_theme_support('title-tag');
	// thumbnails
    add_theme_support('post-thumbnails');
	// some HTML parts
    add_theme_support("html5",[
		 'search-form',
		 'gallery',
		 'script',
		 'style',
		 'caption'
    ]);
	// support custom logo
	add_theme_support( "custom-logo", [
		"width"      => 240,
		"height"     => 80,
		"flex-height"     => true,
		"flex-width"     => true,
	]);
	// nav menus
	register_nav_menus([
		"primary" => __('منوی اصلی', 'obock'),
		"footer" => __('منوی فوتر', 'obock')
	]);
}
add_action("after_setup_theme", "obock_setup");

// obock styles
function obock_scripts() {
	// style.css
	wp_enqueue_style(
		'obock-style'
		, get_stylesheet_uri()
		,[]
		,wp_get_theme()->get('Version')
	);
	// main style
	wp_enqueue_style(
		'obock-main-style'
		, get_stylesheet_directory_uri()."/assets/css/main-style.css",
		[]
		,wp_get_theme()->get('Version')

	);
}

add_action("wp_enqueue_scripts", "obock_scripts");