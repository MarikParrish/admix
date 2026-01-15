<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define('WPTEST_THEME_VERSION', time());

function wptest_scripts(){
    wp_enqueue_style('wptest-style', get_stylesheet_uri(), array(), WPTEST_THEME_VERSION);

    wp_enqueue_script( 'wptest-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), WPTEST_THEME_VERSION, true );
}

add_action( 'wp_enqueue_scripts', 'wptest_scripts' );

function wptest_register_faq() {
    register_post_type( 'faq', array(
        'labels' => array(
            'name'          => 'FAQ',
            'singular_name' => 'FAQ Item',
            'menu_name'     => 'FAQ',
        ),
        'public'      => true,
        'menu_icon'   => 'dashicons-format-chat',
        'supports'    => array( 'title', 'editor' ),
        'rewrite'     => array( 'slug' => 'faq' )
    ));
}
add_action( 'init', 'wptest_register_faq' );

function wptest_header_menu(){
    register_nav_menus(array(
        'header_menu' => 'Header Menu'
    ));

    add_theme_support('title-tag');
}

add_action('after_setup_theme', 'wptest_header_menu');