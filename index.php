<?php
get_header(); // Header
?>


<div class="content">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
        <?php endwhile; ?>
    <?php else : ?>
    <?php endif; ?>
    <?php 
 if (is_front_page()) : ?>
  <?php
  ?>
  <?php
  $button_text = get_theme_mod('hero_cta_button_text', __('Order now!', 'restaurant-theme'));
  $button_link = get_theme_mod('hero_cta_button_link', '/menu');
  $header_background_color = get_theme_mod('header_background_color', ''); 
  ?>
<!-- Hero Section -->
    <div class="hero">
    <!-- Background Image -->
        <div class="hero-bg">
        </div>

    <!-- Hero Content -->
        <div class="hero-content">
        <h1 class="hero-title"><?php echo esc_html(get_theme_mod('hero_title', 'Welcome!')); ?></h1>
        <p class="hero-subtitle"><?php echo esc_html(get_theme_mod('hero_subtitle', 'Enjoy our meals!')); ?></p>
    <a href="<?php echo esc_url(get_theme_mod('hero_cta_button_link', '')); ?>" class="hero-btn">
        <?php echo esc_html(get_theme_mod('hero_cta_button_text', 'Order now!')); ?>
    </a>
    </div>
</div>
  <?php endif; ?>
</div>

<style>
.hero-btn {
    color: <?php echo esc_attr($header_background_color); ?>;

}

.hero-btn:hover {
    background:<?php echo esc_attr($header_background_color); ?>;
    color: #fff; /*CHANGE THIS TO PHP*/
}

.hero-bg {
    background-image: url('<?php echo esc_url(get_theme_mod('hero_background_image', '')); ?>');
    background-color: <?php echo esc_attr(get_theme_mod('hero_background_color', '#000')); ?>;
    
}
.content {
    width: 80%;
    margin: 0 auto;
}
</style>
<?php
get_sidebar(); // Sidebar
get_footer(); // Footer 
