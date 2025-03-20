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
/* Hero Section */
.hero {
    position: relative;
    height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    color: #fff;
}

.hero-content {
    z-index: 2;
    max-width: 600px;
    animation: fade-down 0.5s;
}

.hero-title {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 1rem;
    text-transform: uppercase;
    color: #fff;
}

.hero-subtitle {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    color: #f1f1f1;
}

.hero-btn {
    display: inline-block;
    padding: 0.8rem 2rem;
    font-size: 1rem;
    text-transform: uppercase;
    font-weight: bold;
    color: <?php echo esc_attr($header_background_color); ?>;
    background: #fff;
    border-radius: 50px;
    text-decoration: none;
    transition: all 0.3s ease-in-out;
    z-index: 2;
}

.hero-btn:hover {
    background:<?php echo esc_attr($header_background_color); ?>;
    color: #fff;
}

.hero-bg {
    background-image: url('<?php echo esc_url(get_theme_mod('hero_background_image', '')); ?>');
    background-color: <?php echo esc_attr(get_theme_mod('hero_background_color', '#000')); ?>;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    z-index: 1;
    opacity: 0.8;
    filter: brightness(50%);
    
}
.content {
    width: 80%;
    margin: 0 auto;
}
</style>
<?php
get_sidebar(); // Sidebar
get_footer(); // Footer 
