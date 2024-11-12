<?php
function restaurant_customize_register($wp_customize) {
    // Panel for Theme Options
    $wp_customize->add_panel('theme_options', array(
        'title' => __('Theme Options', 'restaurant-theme'),
        'description' => __('Customize various settings for the theme.', 'restaurant-theme'),
        'priority' => 10
    ));

    // Header Section
    $wp_customize->add_section('header_section', array(
        'title' => __('Header Settings', 'restaurant-theme'),
        'panel' => 'theme_options',
        'priority' => 30
    ));

    // Header Text Color Setting and Control
    $wp_customize->add_setting('header_text_color', array(
        'default' => '#000000',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh'
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'header_text_color_control', array(
        'label' => __('Header Text Color', 'restaurant-theme'),
        'section' => 'header_section',
        'settings' => 'header_text_color'
    )));

    // Setting for Header Background Color
    $wp_customize->add_setting('header_background_color', array(
        'default' => '#333333',  // Default color
        'sanitize_callback' => 'sanitize_hex_color',  // Ensure valid color
        'transport' => 'refresh',  // Ensure changes are applied immediately
    ));

    // Control for Header Background Color
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'header_background_color_control', array(
        'label' => __('Header Background Color', 'restaurant-theme'),
        'section' => 'header_section',
        'settings' => 'header_background_color',
    )));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'background_image', array(
        'label' => __('Background Image', 'restaurant-theme'),
        'section' => 'header_section',
        'settings' => 'background_image_setting'
    )));

    // Header Text Setting and Control
    $wp_customize->add_setting('header_text', array(
        'default' => __('Welcome to Our Restaurant', 'restaurant-theme'),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('header_text_control', array(
        'label' => __('Header Title Text', 'restaurant-theme'),
        'section' => 'header_section',
        'settings' => 'header_text',
        'type' => 'text'
    ));

    // Footer Section
    $wp_customize->add_section('footer_section', array(
        'title' => __('Footer Settings', 'restaurant-theme'),
        'panel' => 'theme_options',
        'priority' => 40
    ));

    // Footer Background Color Setting and Control
    $wp_customize->add_setting('footer_background_color', array(
        'default' => '#333333',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh'
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'footer_background_color_control', array(
        'label' => __('Footer Background Color', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_background_color'
    )));

    // Footer Text Setting and Control
    $wp_customize->add_setting('footer_text', array(
        'default' => __('© 2024 Your Restaurant. All rights reserved.', 'restaurant-theme'),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('footer_text_control', array(
        'label' => __('Footer Text', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_text',
        'type' => 'text'
    ));

    // Footer Social Media Link Setting and Control (e.g., Facebook)
    $wp_customize->add_setting('footer_facebook_link', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw'
    ));
    $wp_customize->add_control('footer_facebook_link_control', array(
        'label' => __('Facebook URL', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_facebook_link',
        'type' => 'url'
    ));

    // Footer Logo Upload Setting and Control
    $wp_customize->add_setting('footer_logo', array(
        'sanitize_callback' => 'esc_url_raw'
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo_control', array(
        'label' => __('Upload Footer Logo', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_logo'
    )));
}
add_action('customize_register', 'restaurant_customize_register');

    ?>
