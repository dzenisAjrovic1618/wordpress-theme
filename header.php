<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <?php 
    // Hintergrundfarbe aus dem Customizer holen
    $header_background_color = get_theme_mod('header_background_color', '#333333'); 
    ?>

    <header class="site-header" style="background-color: <?php echo esc_attr($header_background_color); ?>;">
        <div class="container">
            <!-- Logo -->
            <div class="site-logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>

            <!-- Navigation Menu -->
            <nav class="site-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-menu',
                    'container' => 'div',
                    'container_class' => 'menu-container',
                    'menu_class' => 'menu',
                    'fallback_cb' => 'wp_page_menu'
                ));
                ?>
            </nav>
        </div>
    </header>
