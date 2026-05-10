<?php

function nordic_business_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}

add_action('after_setup_theme', 'nordic_business_setup');

function nordic_business_scripts() {
    wp_enqueue_style(
        'nordic-business-style',
        get_stylesheet_uri()
    );
}

add_action('wp_enqueue_scripts', 'nordic_business_scripts');