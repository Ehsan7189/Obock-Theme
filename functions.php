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


}