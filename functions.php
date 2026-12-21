<?php
if(!defined('ABSPATH')) {
	exit;
}

function obock_setup() {
	load_theme_textdomain('obock', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support("html5",[
		 'search-form',
		 'gallery',
		 'script',
		 'style',
		 'caption'
    ]);
	add_theme_support( "custom-logo", [
		"width"      => 80,
		"height"     => 240,
		"flex-height"     => true,
		"flex-width"     => true,
	]);
}
add_action("after_setup_theme", "obock_setup");

function obock_scripts() {
	wp_enqueue_style(
		'obock-style'
		, get_stylesheet_uri()
		,[]
		,wp_get_theme()->get('Version')
	);
}

add_action("wp_enqueue_scripts", "obock_scripts");