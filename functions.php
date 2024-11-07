<?php 

function restaurant_enqueue_scripts() {
    wp_enqueue_style('restaurant-style', get_stylesheet_uri());
    wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/custom.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'restaurant_enqueue_scripts');

function restaurant_theme_setup() {
    add_theme_support('menus');
    add_theme_support('custom-logo');
    add_theme_support('widgets');
}
add_action('after_setup_theme', 'restaurant_theme_setup');

// appearance -> widgets -> MAIN SIDEBAR
function restaurant_widgets_init() {
    register_sidebar(array(
        'name' => 'Main Sidebar',
        'id' => 'main-sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'restaurant_widgets_init');

?>