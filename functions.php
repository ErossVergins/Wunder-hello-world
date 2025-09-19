<?php
// Enqueue the stylesheet
function wunder_hello_scripts() {
    wp_enqueue_style( 'wunder-hello-style', get_stylesheet_uri() );
    wp_enqueue_style('tailwind-output', get_template_directory_uri() . '/src/output.css');
}
add_action( 'wp_enqueue_scripts', 'wunder_hello_scripts' );

register_sidebar(array(
    'name'          => __('Main Sidebar', 'helloworld'),
    'id'            => 'sidebar-1',
    'before_widget' => '<div class="mb-6">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="text-xl font-bold mb-2">',
    'after_title'   => '</h3>',
));

function helloworld_enqueue_assets() {
    // Tailwind
    wp_enqueue_style('tailwind', 'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css');

    // Swiper CSS
    wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css');

    // Swiper JS
    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js', [], null, true);

    // Initialize Swiper
    wp_add_inline_script('swiper', '
    document.addEventListener("DOMContentLoaded", function() {
        var swiper = new Swiper(".swiper", {
        loop: true,
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev"
        },
        });
    });
    ');
    }
add_action('wp_enqueue_scripts', 'helloworld_enqueue_assets');

function helloworld_register_projects_cpt() {
    $args = array(
        'label' => __('Projects', 'helloworld'),
        'public' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'projects')
    );
    register_post_type('project', $args);
}
add_action('init', 'helloworld_register_projects_cpt');
add_theme_support('post-thumbnails');

register_post_type('project', array(
    'label' => __('Projects', 'helloworld'),
    'public' => true,
    'menu_icon' => 'dashicons-portfolio',
    'supports' => array('title', 'editor', 'thumbnail'),
    'has_archive' => true,   // ✅ must be true
    'rewrite' => array('slug' => 'projects')
));

function helloworld_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Column 1', 'helloworld'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-lg font-semibold mb-2">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => __('Footer Column 2', 'helloworld'),
        'id'            => 'footer-2',
        'before_widget' => '<div class="mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-lg font-semibold mb-2">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'helloworld_widgets_init');