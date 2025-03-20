<?php 



function restaurant_enqueue_scripts() {
    wp_enqueue_style('restaurant-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'restaurant_enqueue_scripts');



// Weitere Theme-spezifische Funktionen hier

function restaurant_theme_setup() {
    add_theme_support('menus');
    add_theme_support('custom-logo');
    add_theme_support('widgets');
}
add_action('after_setup_theme', 'restaurant_theme_setup');

//navbar
// Menü registrieren
function register_my_menus() {
    register_nav_menus(
      array(
        'header-menu' => __( 'Header Menu' ),
        'extra-menu' => __( 'Extra Menu' )
       )
     );
   }
   add_action( 'init', 'register_my_menus' );

   
function theme_setup() {
    // Unterstützung für das Header-Bild aktivieren
    add_theme_support('custom-header');
  }
  add_action('after_setup_theme', 'theme_setup');
  

  function mytheme_enqueue_google_fonts() {
    $font_family = get_theme_mod('site_font_family', 'Roboto'); // Standardwert

    // Map für Schriftart zu Google Fonts API URL
    $google_fonts = array(
        'Roboto'      => 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap',
        'Open Sans'   => 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap',
        'Lato'        => 'https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap',
        'Montserrat'  => 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap',
        'Poppins'     => 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap',
        'Raleway'     => 'https://fonts.googleapis.com/css2?family=Raleway:wght@400;700&display=swap',
        'Nunito'      => 'https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap',
    );

    // Prüfen, ob die Schriftart in der Liste ist
    if (array_key_exists($font_family, $google_fonts)) {
        wp_enqueue_style('google-font-' . strtolower($font_family), $google_fonts[$font_family], array(), null);
    }
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_google_fonts');




// Widget Areas registrieren
function restaurant_register_widget_areas() {
    // Sidebar Widget Area
    register_sidebar(array(
        'name'          => __('Sidebar', 'restaurant'),
        'id'            => 'sidebar-1',
        'before_widget' => '<div class="widget">',   // HTML vor jedem Widget
        'after_widget'  => '</div>',                  // HTML nach jedem Widget
        'before_title'  => '<h3 class="widget-title">', // HTML vor dem Widget-Titel
        'after_title'   => '</h3>',                    // HTML nach dem Widget-Titel
    ));

    // Footer Widget Area
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'restaurant'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">', // HTML vor jedem Widget
        'after_widget'  => '</div>',                      // HTML nach jedem Widget
        'before_title'  => '<h3 class="footer-widget-title">', // HTML vor dem Widget-Titel
        'after_title'   => '</h3>',                        // HTML nach dem Widget-Titel
    ));
}
add_action('widgets_init', 'restaurant_register_widget_areas');

function mytheme_apply_custom_font() {
    $font_family = get_theme_mod('site_font_family', 'Roboto'); // Standardwert
    ?>
    <style>
        body {
            font-family: '<?php echo esc_html($font_family); ?>', sans-serif;
        }
    </style>
    <?php
}
add_action('wp_head', 'mytheme_apply_custom_font');


function restaurant_customize_register($wp_customize) {
        // Abschnitt hinzufügen
        $wp_customize->add_section('typography_settings', array(
            'title'    => __('Typography Settings', 'mytheme'),
            'priority' => 30,
        ));
    
        // Einstellung für die Schriftart
        $wp_customize->add_setting('site_font_family', array(
            'default'           => 'Raleway', // Standard-Schriftart
            'sanitize_callback' => 'sanitize_text_field',
        ));
    
        // Kontrollfeld für die Auswahl
        $wp_customize->add_control('site_font_family_control', array(
            'label'    => __('Font Family', 'mytheme'),
            'section'  => 'typography_settings',
            'settings' => 'site_font_family',
            'type'     => 'select',
            'choices'  => array(
                'Roboto'      => 'Roboto',
                'Open Sans'   => 'Open Sans',
                'Lato'        => 'Lato',
                'Montserrat'  => 'Montserrat',
                'Poppins'     => 'Poppins',
                'Raleway'     => 'Raleway',
                'Nunito'      => 'Nunito',
            ),
        ));

    // Panel for Header and Footer
    $wp_customize->add_panel('header_and_footer', array(
        'title' => __('Header and Footer', 'restaurant-theme'),
        'description' => __('Customize your Header and Footer.', 'restaurant-theme'),
        'priority' => 10
    ));

    // Header Section
    $wp_customize->add_section('header_section', array(
        'title' => __('Header Settings', 'restaurant-theme'),
        'panel' => 'header_and_footer',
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
        'default' => '#264653',  // Default color
        'sanitize_callback' => 'sanitize_hex_color',  // Ensure valid color
        'transport' => 'refresh',  // Ensure changes are applied immediately
    ));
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

    // Header Logo Setting and Control
    $wp_customize->add_setting('header_logo', array(
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'header_logo_control', array(
        'label' => __('Upload a logo', 'restaurant'),
        'section' => 'header_section',
        'settings' => 'header_logo',
    )));

    // Header Logo Width Setting and Control
    $wp_customize->add_setting('header_logo_width', array(
        'default' => 200,
        'transport' => 'refresh',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('header_logo_width_control', array(
        'label' => __('Logo Width (px)', 'restaurant'),
        'section' => 'header_section',
        'settings' => 'header_logo_width',
        'type' => 'number',
    ));

    // Footer Section
    $wp_customize->add_section('footer_section', array(
        'title' => __('Footer Settings', 'restaurant-theme'),
        'panel' => 'header_and_footer',
        'priority' => 40
    ));

    // Footer Text Setting and Control
    $wp_customize->add_setting('footer_text', array(
        'default' => __('© 2024 Your Restaurant. All rights reserved.', 'restaurant-theme'),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    // $wp_customize->add_control('footer_text_control', array(
    //     'label' => __('Footer Text', 'restaurant-theme'),
    //     'section' => 'footer_section',
    //     'settings' => 'footer_text',
    //     'type' => 'text'
    // ));
    // $social_medias = [
    //     'facebook' => 'Facebook',
    //     'instagram' => 'Instagram',
    //     'x' => 'X',
    //     'linkedin' => 'LinkedIn'
    // ];

    // foreach ($social_medias as $key => $label) {
    //     $wp_customize->add_setting("footer_$key", array(
    //         'default' => '',
    //         'sanitize_callback' => 'esc_url_raw',
    //     ));
    //     $wp_customize->add_control("footer_$key", array(
    //         'label' => __("{$label} URL", 'restaurant-theme'),
    //         'section' => 'footer_section',
    //         'type' => 'url',
    //     ));
    // }


    // Footer Logo Upload Setting and Control
    $wp_customize->add_setting('footer_logo', array(
        'sanitize_callback' => 'esc_url_raw'
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo_control', array(
        'label' => __('Upload Footer Logo', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_logo'
    )));

    // Setting for Footer Background Color
    $wp_customize->add_setting('footer_background_color', array(
        'default' => '#333333',  // Default color
        'sanitize_callback' => 'sanitize_hex_color',  // Ensure valid color
        'transport' => 'refresh',  // Ensure changes are applied immediately
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'footer_background_color_control', array(
        'label' => __('Footer Background Color', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_background_color',
    )));

    $wp_customize->add_setting('footer_text_color', array(
        'default' => '#ffffff', // Standardfarbe
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'footer_text_color',array(
        'label' => __('Footer Text Color', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_text_color',
    )));

    // Setting for Footer Background Image
    $wp_customize->add_setting('footer_background_image', array(
        'default' => '',  // No default image
        'sanitize_callback' => 'esc_url_raw',  // Ensure valid URL
        'transport' => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_background_image_control', array(
        'label' => __('Footer Background Image', 'restaurant-theme'),
        'section' => 'footer_section',
        'settings' => 'footer_background_image',
    )));

        // Panel für Header- und Footer- Optionen
        $wp_customize->add_panel('header_and_footer', array(
            'title' => __('Header and Footer', 'restaurant'),
            'description' => __('Customize various settings for the theme.', 'restaurant'),
            'priority' => 10,
        ));
    
        // Header Section für Text-Einstellungen
        $wp_customize->add_section('header_section', array(
            'title' => __('Header Settings', 'restaurant'),
            'panel' => 'header_and_footer',
            'priority' => 30,
        ));
    
        // Header Text
        $wp_customize->add_setting('header_text', array(
            'default' => __('Welcome to Our Restaurant', 'restaurant'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'refresh',
        ));
    
        $wp_customize->add_control('header_text_control', array(
            'label' => __('Header Title Text', 'restaurant'),
            'section' => 'header_section',
            'settings' => 'header_text',
            'type' => 'text',
        ));
    
        // Schriftfarbe für Header-Text
        $wp_customize->add_setting('header_text_color', array(
            'default' => '#000000', // Standardfarbe
            'sanitize_callback' => 'sanitize_hex_color',
            'transport' => 'refresh',
        ));
    
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'header_text_color_control', array(
            'label' => __('Header Text Color', 'restaurant'),
            'section' => 'header_section',
            'settings' => 'header_text_color',
        )));
    
        // Schriftgröße für Header-Text
        $wp_customize->add_setting('header_text_size', array(
            'default' => 32, // Standardgröße in Pixel
            'sanitize_callback' => 'absint',
            'transport' => 'refresh',
        ));
    
        $wp_customize->add_control('header_text_size_control', array(
            'label' => __('Header Text Size (px)', 'restaurant'),
            'section' => 'header_section',
            'settings' => 'header_text_size',
            'type' => 'number',
        ));
    
        // Text-Ausrichtung für Header-Text
        $wp_customize->add_setting('header_text_align', array(
            'default' => 'center', // Standardausrichtung
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'refresh',
        ));
    
        $wp_customize->add_control('header_text_align_control', array(
            'label' => __('Header Text Alignment', 'restaurant'),
            'section' => 'header_section',
            'settings' => 'header_text_align',
            'type' => 'select',
            'choices' => array(
                'left' => __('Left', 'restaurant'),
                'center' => __('Center', 'restaurant'),
                'right' => __('Right', 'restaurant'),
                ),
            ));
        }
    add_action('customize_register', 'restaurant_customize_register');
    
    function hero_customize_register($wp_customize) {
        // Hero Sektion hinzufügen
        $wp_customize->add_section('hero_section', array(
            'title'       => __('Hero Section', 'restaurant-theme'),
            'priority'    => 30,
            'description' => __('Customize the Hero Section settings.', 'restaurant-theme'),
        ));
    
        // Hintergrundbild
        $wp_customize->add_setting('hero_background_image', array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image_control', array(
            'label'    => __('Hero Background Image', 'restaurant-theme'),
            'section'  => 'hero_section',
            'settings' => 'hero_background_image',
        )));
    
        // Hintergrundfarbe
        $wp_customize->add_setting('hero_background_color', array(
            'default'   => '#000000',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_background_color_control', array(
            'label'    => __('Background Color', 'restaurant-theme'),
            'section'  => 'hero_section',
            'settings' => 'hero_background_color',
        )));
    
        // Titel
        $wp_customize->add_setting('hero_title', array(
            'default'   => 'Welcome!',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control('hero_title_control', array(
            'label'    => __('Hero Title', 'restaurant-theme'),
            'section'  => 'hero_section',
            'settings' => 'hero_title',
        ));
    
        // Untertitel
        $wp_customize->add_setting('hero_subtitle', array(
            'default'   => 'Enjoy our meals!',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control('hero_subtitle_control', array(
            'label'    => __('Hero Subtitle', 'restaurant-theme'),
            'section'  => 'hero_section',
            'settings' => 'hero_subtitle',
        ));
    
         // Call-to-Action Button Text
         $wp_customize->add_setting('hero_cta_button_text', array(
            'default'   => 'Order now!',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control('hero_cta_button_text_control', array(
            'label'    => __('CTA Button Text', 'restaurant-theme'),
            'section'  => 'hero_section',
            'settings' => 'hero_cta_button_text',
        ));

        // Call-to-Action Button Link
        $wp_customize->add_setting('hero_cta_button_link', array(
            'default'   => '/menu',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control('hero_cta_button_link_control', array(
            'label'    => __('CTA Button Link', 'restaurant-theme'),
            'section'  => 'hero_section',
            'settings' => 'hero_cta_button_link',
        ));
  }

add_action('customize_register', 'hero_customize_register');

// Custom Post Type: Meni
function kreiraj_custom_post_type_meni() {
    $labels = array(
        'name'                  => 'Meni',
        'singular_name'         => 'Stavka menija',
        'menu_name'             => 'Meni',
        'name_admin_bar'        => 'Meni',
        'add_new'               => 'Dodaj novu',
        'add_new_item'          => 'Dodaj novu stavku menija',
        'new_item'              => 'Nova stavka',
        'edit_item'             => 'Uredi stavku',
        'view_item'             => 'Pogledaj stavku',
        'all_items'             => 'Sve stavke',
        'search_items'          => 'Pretraži stavke',
        'parent_item_colon'     => 'Roditeljska stavka:',
        'not_found'             => 'Nije pronađeno',
        'not_found_in_trash'    => 'Nije pronađeno u otpadu',
    );

    $args = array(
        'labels'                => $labels,
        'public'                => true,
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'meni'),
        'supports'              => array('title', 'editor', 'thumbnail'),
        'menu_icon'             => 'dashicons-coffee', // Ikona za meni
    );

    register_post_type('meni', $args);
}
add_action('init', 'kreiraj_custom_post_type_meni');
    
    function create_custom_taxonomy_dish_categories() {
        $labels = array(
            'name'              => 'Dish Categories',
            'singular_name'     => 'Dish Category',
            'search_items'      => 'Search Categories',
            'all_items'         => 'All Categories',
            'parent_item'       => 'Parent Category',
            'parent_item_colon' => 'Parent Category:',
            'edit_item'         => 'Edit Category',
            'update_item'       => 'Update Category',
            'add_new_item'      => 'Add New Category',
            'new_item_name'     => 'New Category Name',
            'menu_name'         => 'Categories',
        );
    
        $args = array(
            'labels'            => $labels,
            'hierarchical'      => true, // True = hierarchical (like Categories); False = flat (like Tags)
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'dish-category'),
        );
    
        register_taxonomy('dish_category', array('dishes'), $args);
    }
    add_action('init', 'create_custom_taxonomy_dish_categories');
    ?>