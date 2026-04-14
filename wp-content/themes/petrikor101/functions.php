<?php

function support(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'support');

function my_theme_enqueue_styles() {
    wp_enqueue_style('theme-style', get_stylesheet_uri(), array(), null);
    wp_enqueue_style('tailwind', get_template_directory_uri() . '/assets/css/output.css', array('theme-style'), null);
    // wp_enqueue_script("main-js", get_template_directory_uri() . "/main.js", NULL, '1.0', true);
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');

// Register the menu location
add_action('after_setup_theme', function () {
    register_nav_menus([
        'primary' => __('Primary Menu', 'my-custom-theme'),
    ]);
});
// Registe the footer menu location
add_action('after_setup_theme', function () {
    register_nav_menus([
        'footer_sitemap' => __('Footer Sitemap', 'my-custom-theme'),
        'footer_pages'   => __('Footer Pages', 'my-custom-theme'),
    ]);
});
//js for footer
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'footer-tabs',
        get_template_directory_uri() . '/assets/js/footer-tabs.js',
        [],
        '1.0.0',
        true
    );
});

