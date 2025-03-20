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
    $header_background_color = get_theme_mod('header_background_color', ''); 
    ?>

    <header class="site-header" style="background-color: <?php echo esc_attr($header_background_color); ?>;">
        <div class="container">
        <?php if (get_theme_mod('header_logo')) : ?>
    <div class="header-logo">
        <img src="<?php echo esc_url(get_theme_mod('header_logo')); ?>" alt="Logo" style="max-width: <?php echo esc_attr(get_theme_mod('header_logo_width', 200)); ?>px; height: auto;">
    </div>
        <?php endif; ?>


    <!-- Navigation Menu -->
    <nav class="main-navigation">
    <?php
        wp_nav_menu( array( 'theme_location' => 'header-menu' ) );
    ?>
</nav>


    </div>
</header>
<style>
  /* Animation */
  @keyframes textZoom {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.2);
            }
        }


    .menu {
        color: #fff;
        size:10px;
        height:30px;
    }
    .main-navigation {
        padding: 10px;
        height:30px;
        background-color:<?php $header_background_color = get_theme_mod('header_background_color', '');?>;
        /* visibility:visible; */
}

.main-navigation .menu {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center; /* Menü zentrieren */
    align-items: center;    /* Vertikal zentrieren */
    
}

.main-navigation .menu li {
    margin: 0 15px;
}

.main-navigation .menu li a {
    color: white;
    text-decoration: none;
    font-size: 16px;
    padding: 5px 10px;
    transition: transform 0.13s ease-in-out;
    transform: scale(1);
    display: inline-block; /* Ensure transform works */


}

.main-navigation .menu li a:hover {
    transform: scale(1.2);
}

</style>