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
    $header_background_color = get_theme_mod('header_background_color', '#264653'); 
    $font_family = get_theme_mod('header_font_family', 'Arial, sans-serif');
    $header_text_color = get_theme_mod('header_text_color', '#ffffff');
    $header_logo_width = get_theme_mod('header_logo_width', 200);
    ?>

    <header class="site-header">
        <!-- Navigation Menu -->
        <div class="main-navigation">

                <?php if (get_theme_mod('header_logo')) : ?>
                    <a href="/wordpress">
                        <img src="<?php echo esc_url(get_theme_mod('header_logo')); ?>" alt="Logo" style="max-width: <?php echo esc_attr(get_theme_mod('header_logo_width', 200)); ?>px; height: auto;">
                    </a>
                    <?php endif; ?>
                    <?php
                    wp_nav_menu( array( 'theme_location' => 'header-menu' ) );
                    ?>
        </div>
    </header>
<style>
.main-navigation {
}
.site-header a {
    font-family: <?php echo esc_attr($font_family);?>;
}
</style>