<?php

// =============================================================================
// 1. PODEŠAVANJE TEME
// =============================================================================

function restaurant_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');   // Obavezno za slike jela
    add_theme_support('custom-logo');
    add_theme_support('custom-header');

    register_nav_menus(array(
        'header-menu' => __('Glavni meni', 'restaurant-theme'),
        'extra-menu'  => __('Dodatni meni', 'restaurant-theme'),
    ));
}
add_action('after_setup_theme', 'restaurant_theme_setup');


// =============================================================================
// 2. STILOVI I SKRIPTE
// =============================================================================

function restaurant_enqueue_scripts() {
    // Glavni stylesheet
    wp_enqueue_style('restaurant-style', get_stylesheet_uri());

    // Sopstveni CSS
    wp_enqueue_style('restaurant-main', get_template_directory_uri() . '/assets/css/style.css');
}
add_action('wp_enqueue_scripts', 'restaurant_enqueue_scripts');


// =============================================================================
// 3. GOOGLE FONTOVI (biraju se u Customizeru)
// =============================================================================

function restaurant_enqueue_google_fonts() {
    $font_family = get_theme_mod('site_font_family', 'Raleway');

    $google_fonts = array(
        'Roboto'     => 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap',
        'Open Sans'  => 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap',
        'Lato'       => 'https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap',
        'Montserrat' => 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap',
        'Poppins'    => 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap',
        'Raleway'    => 'https://fonts.googleapis.com/css2?family=Raleway:wght@400;700&display=swap',
        'Nunito'     => 'https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap',
        'Righteous'  => 'https://fonts.googleapis.com/css2?family=Righteous&display=swap',
    );

    if (array_key_exists($font_family, $google_fonts)) {
        wp_enqueue_style(
            'google-font-' . sanitize_title($font_family),
            $google_fonts[$font_family],
            array(),
            null
        );
    }
}
add_action('wp_enqueue_scripts', 'restaurant_enqueue_google_fonts');


// Primeni izabrani font na body
function restaurant_apply_custom_font() {
    $font_family = get_theme_mod('site_font_family', 'Raleway');
    ?>
    <style>
        body {
            font-family: '<?php echo esc_html($font_family); ?>', sans-serif;
        }
    </style>
    <?php
}
add_action('wp_head', 'restaurant_apply_custom_font');


// =============================================================================
// 4. WIDGET OBLASTI
// =============================================================================

function restaurant_register_widget_areas() {
    register_sidebar(array(
        'name'          => __('Bočna traka', 'restaurant-theme'),
        'id'            => 'sidebar-1',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer - Widget oblast', 'restaurant-theme'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'restaurant_register_widget_areas');


// =============================================================================
// 5. CUSTOMIZER
// =============================================================================

function restaurant_customize_register($wp_customize) {

    // =========================================================================
    // PANEL: General Settings
    // =========================================================================
    $wp_customize->add_panel('general_settings', array(
        'title'       => __('General Settings', 'restaurant-theme'),
        'description' => __('Opšta podešavanja sajta.', 'restaurant-theme'),
        'priority'    => 10,
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Typography
    // -------------------------------------------------------------------------
    $wp_customize->add_section('typography_settings', array(
        'title'    => __('Typography', 'restaurant-theme'),
        'panel'    => 'general_settings',
        'priority' => 10,
    ));

    $wp_customize->add_setting('site_font_family', array(
        'default'           => 'Raleway',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('site_font_family_control', array(
        'label'       => __('Body Font', 'restaurant-theme'),
        'description' => __('Font koji se koristi za tekst na sajtu.', 'restaurant-theme'),
        'section'     => 'typography_settings',
        'settings'    => 'site_font_family',
        'type'        => 'select',
        'choices'     => array(
            'Raleway'     => 'Raleway',
            'Roboto'      => 'Roboto',
            'Open Sans'   => 'Open Sans',
            'Lato'        => 'Lato',
            'Montserrat'  => 'Montserrat',
            'Poppins'     => 'Poppins',
            'Nunito'      => 'Nunito',
            'Righteous'   => 'Righteous',
        ),
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Color Theme
    // -------------------------------------------------------------------------
    $wp_customize->add_section('color_theme_settings', array(
        'title'       => __('Color Theme', 'restaurant-theme'),
        'panel'       => 'general_settings',
        'priority'    => 20,
        'description' => __('Izaberite jednu od predefinisanih paleta boja.', 'restaurant-theme'),
    ));

    $wp_customize->add_setting('color_theme', array(
        'default'           => 'warm_rustic',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('color_theme_control', array(
        'label'   => __('Paleta boja', 'restaurant-theme'),
        'section' => 'color_theme_settings',
        'settings'=> 'color_theme',
        'type'    => 'select',
        'choices' => array(
            'warm_rustic'  => 'Toplo & Rustikalno (braon/zlatna)',
            'dark_elegant' => 'Tamno & Elegantno (crna/zlatna)',
            'fresh_green'  => 'Sveže & Prirodno (zelena/krem)',
            'mediterranean'=> 'Mediteransko (plava/bela)',
            'bold_red'     => 'Smelo & Klasično (crvena/crna)',
            'light_cream'  => 'Svetla Krema (svetlo/bež)',
            'soft_linen'   => 'Meki Lan (svetlo/braon)',
            'warm_ivory'   => 'Topla Slonova Kost (svetlo/zlatna)',
            'pale_sage'    => 'Bleda Žalfija (svetlo/zelena)',
        ),
    ));


    // =========================================================================
    // PANEL: Header & Footer
    // =========================================================================
    $wp_customize->add_panel('header_and_footer', array(
        'title'       => __('Header i Footer', 'restaurant-theme'),
        'description' => __('Prilagodite Header i Footer sajta.', 'restaurant-theme'),
        'priority'    => 20,
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Header
    // -------------------------------------------------------------------------
    $wp_customize->add_section('header_section', array(
        'title'    => __('Podešavanja Header-a', 'restaurant-theme'),
        'panel'    => 'header_and_footer',
        'priority' => 10,
    ));

    // Logo
    $wp_customize->add_setting('header_logo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'header_logo_control', array(
        'label'    => __('Logo', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_logo',
    )));

    // Logo širina
    $wp_customize->add_setting('header_logo_width', array(
        'default'           => 200,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('header_logo_width_control', array(
        'label'    => __('Širina loga (px)', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_logo_width',
        'type'     => 'number',
    ));

    // Sticky header
    $wp_customize->add_setting('header_sticky', array(
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('header_sticky_control', array(
        'label'       => __('Sticky Header', 'restaurant-theme'),
        'description' => __('Header ostaje vidljiv pri skrolovanju.', 'restaurant-theme'),
        'section'     => 'header_section',
        'settings'    => 'header_sticky',
        'type'        => 'checkbox',
    ));

    // Nav font size
    $wp_customize->add_setting('header_nav_font_size', array(
        'default'           => 16,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('header_nav_font_size_control', array(
        'label'    => __('Veličina fonta navigacije (px)', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_nav_font_size',
        'type'     => 'number',
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Footer
    // -------------------------------------------------------------------------
    $wp_customize->add_section('footer_section', array(
        'title'    => __('Podešavanja Footer-a', 'restaurant-theme'),
        'panel'    => 'header_and_footer',
        'priority' => 20,
    ));

    // Footer tekst
    $wp_customize->add_setting('footer_text', array(
        'default'           => __('© 2025 Vaš restoran. Sva prava zadržana.', 'restaurant-theme'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('footer_text_control', array(
        'label'    => __('Copyright tekst', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_text',
        'type'     => 'text',
    ));

    // Footer logo
    $wp_customize->add_setting('footer_logo', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo_control', array(
        'label'    => __('Footer Logo', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_logo',
    )));

    // Social Media
    $wp_customize->add_setting('footer_instagram', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('footer_instagram_control', array(
        'label'    => __('Instagram URL', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_instagram',
        'type'     => 'url',
    ));

    $wp_customize->add_setting('footer_facebook', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('footer_facebook_control', array(
        'label'    => __('Facebook URL', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_facebook',
        'type'     => 'url',
    ));

    $wp_customize->add_setting('footer_tripadvisor', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('footer_tripadvisor_control', array(
        'label'    => __('TripAdvisor URL', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_tripadvisor',
        'type'     => 'url',
    ));


    // =========================================================================
    // PANEL: Restaurant Info
    // =========================================================================
    $wp_customize->add_panel('restaurant_info', array(
        'title'       => __('Restaurant Info', 'restaurant-theme'),
        'description' => __('Informacije o restoranu koje se prikazuju na sajtu.', 'restaurant-theme'),
        'priority'    => 30,
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Kontakt
    // -------------------------------------------------------------------------
    $wp_customize->add_section('kontakt_section', array(
        'title'    => __('Kontakt informacije', 'restaurant-theme'),
        'panel'    => 'restaurant_info',
        'priority' => 10,
    ));

    $wp_customize->add_setting('kontakt_naslov', array(
        'default'           => __('Kontaktirajte nas', 'restaurant-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('kontakt_naslov_control', array(
        'label'    => __('Naslov sekcije', 'restaurant-theme'),
        'section'  => 'kontakt_section',
        'settings' => 'kontakt_naslov',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('kontakt_adresa', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('kontakt_adresa_control', array(
        'label'    => __('Adresa', 'restaurant-theme'),
        'section'  => 'kontakt_section',
        'settings' => 'kontakt_adresa',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('kontakt_telefon', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('kontakt_telefon_control', array(
        'label'    => __('Telefon', 'restaurant-theme'),
        'section'  => 'kontakt_section',
        'settings' => 'kontakt_telefon',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('kontakt_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('kontakt_email_control', array(
        'label'    => __('Email', 'restaurant-theme'),
        'section'  => 'kontakt_section',
        'settings' => 'kontakt_email',
        'type'     => 'email',
    ));

    $wp_customize->add_setting('kontakt_radno_vreme', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('kontakt_radno_vreme_control', array(
        'label'       => __('Radno vreme', 'restaurant-theme'),
        'description' => __('npr. Pon–Pet: 10:00–22:00', 'restaurant-theme'),
        'section'     => 'kontakt_section',
        'settings'    => 'kontakt_radno_vreme',
        'type'        => 'text',
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Hero
    // -------------------------------------------------------------------------
    $wp_customize->add_section('hero_section', array(
        'title'       => __('Hero sekcija', 'restaurant-theme'),
        'panel'       => 'restaurant_info',
        'priority'    => 20,
        'description' => __('Prilagodite Hero sekciju na početnoj stranici.', 'restaurant-theme'),
    ));

    $wp_customize->add_setting('hero_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image_control', array(
        'label'    => __('Slika pozadine', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_background_image',
    )));

    $wp_customize->add_setting('hero_overlay_opacity', array(
        'default'           => 55,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_overlay_opacity_control', array(
        'label'       => __('Zatamnjenost pozadine (%)', 'restaurant-theme'),
        'description' => __('0 = providno, 100 = potpuno crno', 'restaurant-theme'),
        'section'     => 'hero_section',
        'settings'    => 'hero_overlay_opacity',
        'type'        => 'number',
        'input_attrs' => array('min' => 0, 'max' => 100, 'step' => 5),
    ));

    $wp_customize->add_setting('hero_title', array(
        'default'           => 'Dobrodošli!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_title_control', array(
        'label'    => __('Naslov', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_title',
    ));

    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Uživajte u našim jelima!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_subtitle_control', array(
        'label'    => __('Podnaslov', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_subtitle',
    ));

    $wp_customize->add_setting('hero_cta_button_text', array(
        'default'           => 'Naručite odmah!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_cta_button_text_control', array(
        'label'    => __('Tekst dugmeta', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_cta_button_text',
    ));

    $wp_customize->add_setting('hero_cta_button_link', array(
        'default'           => '/meni',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_cta_button_link_control', array(
        'label'    => __('Link dugmeta', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_cta_button_link',
        'type'     => 'url',
    ));
}
add_action('customize_register', 'restaurant_customize_register');


// =============================================================================
// 5b. COLOR THEME – CSS Variablen dynamisch ausgeben
// =============================================================================

function restaurant_output_color_theme() {
    $theme = get_theme_mod('color_theme', 'warm_rustic');

    $palettes = array(
        'warm_rustic' => array(
            '--color-bg'            => '#FAF6F1',
            '--color-bg-dark'       => '#1C1008',
            '--color-primary'       => '#6B4226',
            '--color-primary-light' => '#A0632A',
            '--color-accent'        => '#C8873A',
            '--color-accent-light'  => '#E8B87A',
            '--color-text'          => '#2C1A0E',
            '--color-text-light'    => '#7A5C45',
            '--color-border'        => '#D9C4A8',
            '--color-section-bg'    => '#F5EDE0',
        ),
        'dark_elegant' => array(
            '--color-bg'            => '#1A1A1A',
            '--color-bg-dark'       => '#0D0D0D',
            '--color-primary'       => '#C9A84C',
            '--color-primary-light' => '#E2C272',
            '--color-accent'        => '#F0D080',
            '--color-accent-light'  => '#F5E0A0',
            '--color-text'          => '#F0EAD6',
            '--color-text-light'    => '#B0A080',
            '--color-border'        => '#333333',
            '--color-section-bg'    => '#242424',
        ),
        'fresh_green' => array(
            '--color-bg'            => '#F4F9F4',
            '--color-bg-dark'       => '#1A2E1A',
            '--color-primary'       => '#2E7D32',
            '--color-primary-light' => '#4CAF50',
            '--color-accent'        => '#8BC34A',
            '--color-accent-light'  => '#CDDC39',
            '--color-text'          => '#1B2E1B',
            '--color-text-light'    => '#5A7A5A',
            '--color-border'        => '#C8E6C9',
            '--color-section-bg'    => '#E8F5E9',
        ),
        'mediterranean' => array(
            '--color-bg'            => '#F5F8FA',
            '--color-bg-dark'       => '#0D1B2A',
            '--color-primary'       => '#1565C0',
            '--color-primary-light' => '#1976D2',
            '--color-accent'        => '#42A5F5',
            '--color-accent-light'  => '#90CAF9',
            '--color-text'          => '#0D1B2A',
            '--color-text-light'    => '#4A6080',
            '--color-border'        => '#BBDEFB',
            '--color-section-bg'    => '#E3F2FD',
        ),
        'bold_red' => array(
            '--color-bg'            => '#FAFAFA',
            '--color-bg-dark'       => '#1A0000',
            '--color-primary'       => '#C62828',
            '--color-primary-light' => '#E53935',
            '--color-accent'        => '#FF5252',
            '--color-accent-light'  => '#FF8A80',
            '--color-text'          => '#1A0000',
            '--color-text-light'    => '#6A3030',
            '--color-border'        => '#FFCDD2',
            '--color-section-bg'    => '#FFF3F3',
        ),'light_cream' => array(
            '--color-bg'            => '#FFFDF9',
            '--color-bg-dark'       => '#2C2416',
            '--color-primary'       => '#8B5E3C',
            '--color-primary-light' => '#B07D52',
            '--color-accent'        => '#D4A056',
            '--color-accent-light'  => '#ECC97E',
            '--color-text'          => '#2C1A0E',
            '--color-text-light'    => '#8A6A50',
            '--color-border'        => '#EAD9C0',
            '--color-section-bg'    => '#FBF5EC',
            '--color-white'         => '#FFFFFF',
        ),
        
        'soft_linen' => array(
            '--color-bg'            => '#F9F5F0',
            '--color-bg-dark'       => '#1E1810',
            '--color-primary'       => '#5C4033',
            '--color-primary-light' => '#7A5548',
            '--color-accent'        => '#A0785A',
            '--color-accent-light'  => '#C4A882',
            '--color-text'          => '#2A1F1A',
            '--color-text-light'    => '#7A6055',
            '--color-border'        => '#E0CDB8',
            '--color-section-bg'    => '#F3EDE4',
            '--color-white'         => '#FFFFFF',
            '--color-black'         => 'rgba(0,0,0,0)',
        ),
        
        'warm_ivory' => array(
            '--color-bg'            => '#FEFAF4',
            '--color-bg-dark'       => '#241A0A',
            '--color-primary'       => '#9C6B35',
            '--color-primary-light' => '#BF8C52',
            '--color-accent'        => '#E8B96A',
            '--color-accent-light'  => '#F5D49A',
            '--color-text'          => '#2E1F0A',
            '--color-text-light'    => '#9A7A50',
            '--color-border'        => '#EDD8B0',
            '--color-section-bg'    => '#FBF3E2',
            '--color-white'         => '#FFFFFF',
        ),
        
        'pale_sage' => array(
            '--color-bg'            => '#F6F8F4',
            '--color-bg-dark'       => '#1A2018',
            '--color-primary'       => '#4A6741',
            '--color-primary-light' => '#6A8A60',
            '--color-accent'        => '#A8C090',
            '--color-accent-light'  => '#C8DAB8',
            '--color-text'          => '#1E2A1A',
            '--color-text-light'    => '#607058',
            '--color-border'        => '#C8D8B8',
            '--color-section-bg'    => '#EDF2E8',
            '--color-white'         => '#FFFFFF',
        ),
    );

    $colors = isset($palettes[$theme]) ? $palettes[$theme] : $palettes['warm_rustic'];

    // Navigation font size
    $nav_font_size = get_theme_mod('header_nav_font_size', 16);

    // Hero overlay
    $overlay = get_theme_mod('hero_overlay_opacity', 55);
    $overlay_decimal = $overlay / 100;

    echo '<style id="restaurant-dynamic-css">' . "\n";
    echo ':root {' . "\n";
    foreach ($colors as $var => $value) {
        echo '    ' . esc_attr($var) . ': ' . esc_attr($value) . ';' . "\n";
    }
    echo '}' . "\n";

    // Navigation color & font size
    echo '.main-navigation .menu li a { color: var(--color-bg); font-size: ' . absint($nav_font_size) . 'px; }' . "\n";

    // Hero overlay opacity
    echo '.hero-bg { filter: brightness(' . (1 - $overlay_decimal) . '); }' . "\n";

    // Sticky header
    if (get_theme_mod('header_sticky', false)) {
        echo '.site-header { position: sticky; top: 0; z-index: 999; }' . "\n";
        echo '.hero { margin-top: 0; }' . "\n";
    }

    echo '</style>' . "\n";
}
add_action('wp_head', 'restaurant_output_color_theme');

// =============================================================================
// 6. CUSTOM POST TYPE – MENI
// =============================================================================

function kreiraj_custom_post_type_meni() {
    $labels = array(
        'name'               => __('Meni', 'restaurant-theme'),
        'singular_name'      => __('Stavka menija', 'restaurant-theme'),
        'menu_name'          => __('Meni', 'restaurant-theme'),
        'add_new'            => __('Dodaj novo jelo', 'restaurant-theme'),
        'add_new_item'       => __('Dodaj novu stavku menija', 'restaurant-theme'),
        'edit_item'          => __('Uredi stavku', 'restaurant-theme'),
        'view_item'          => __('Pogledaj stavku', 'restaurant-theme'),
        'all_items'          => __('Sve stavke', 'restaurant-theme'),
        'search_items'       => __('Pretraži stavke', 'restaurant-theme'),
        'not_found'          => __('Nije pronađeno nijedno jelo', 'restaurant-theme'),
        'not_found_in_trash' => __('Nema jela u korpi', 'restaurant-theme'),
    );

    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'has_archive' => true,
        'rewrite'     => array('slug' => 'meni'),
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'   => 'dashicons-coffee',
    );

    register_post_type('meni', $args);
}
add_action('init', 'kreiraj_custom_post_type_meni');

// =============================================================================
// 8. CUSTOM POST TYPE – RECENZIJE
// =============================================================================

function restaurant_custom_post_type_review() {
    $labels = array(
        'name'               => __('Recenzije', 'restaurant-theme'),
        'singular_name'      => __('Recenzija', 'restaurant-theme'),
        'menu_name'          => __('Recenzije', 'restaurant-theme'),
        'add_new'            => __('Dodaj recenziju', 'restaurant-theme'),
        'add_new_item'       => __('Dodaj novu recenziju', 'restaurant-theme'),
        'edit_item'          => __('Uredi recenziju', 'restaurant-theme'),
        'all_items'          => __('Sve recenzije', 'restaurant-theme'),
        'not_found'          => __('Nije pronađena nijedna recenzija', 'restaurant-theme'),
    );

    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor'),
        'menu_icon'   => 'dashicons-star-filled',
        'has_archive' => false,
    );

    register_post_type('review', $args);
}
add_action('init', 'restaurant_custom_post_type_review');


// =============================================================================
// 9. META BOX – ZVEZDE za recenzije
// =============================================================================

function review_add_meta_box() {
    add_meta_box(
        'review_sterne',
        __('Ocena (zvezde)', 'restaurant-theme'),
        'review_meta_box_callback',
        'review',
        'side'
    );
}
add_action('add_meta_boxes', 'review_add_meta_box');

function review_meta_box_callback($post) {
    wp_nonce_field('review_save_sterne', 'review_sterne_nonce');

    $sterne = get_post_meta($post->ID, '_review_sterne', true);
    echo '<label for="review_sterne">' . __('Broj zvezda (1–5):', 'restaurant-theme') . '</label>';
    echo '<select id="review_sterne" name="review_sterne" style="width:100%; margin-top:5px;">';
    for ($i = 1; $i <= 5; $i++) {
        $selected = selected($sterne, $i, false);
        echo '<option value="' . $i . '"' . $selected . '>' . $i . ' ★</option>';
    }
    echo '</select>';
}

function review_save_meta($post_id) {
    if (!isset($_POST['review_sterne_nonce'])) return;
    if (!wp_verify_nonce($_POST['review_sterne_nonce'], 'review_save_sterne')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['review_sterne'])) {
        update_post_meta($post_id, '_review_sterne', absint($_POST['review_sterne']));
    }
}
add_action('save_post', 'review_save_meta');


// taksonomije

function restaurant_register_taxonomies() {
    register_taxonomy('vrsta_jela', 'meni', array(
        'label'        => __('Vrsta jela', 'restaurant-theme'),
        'hierarchical' => true,
        'rewrite'      => array('slug' => 'vrsta-jela'),
    ));

    register_taxonomy('dijetetske_opcije', 'meni', array(
        'label'        => __('Dijetetske opcije', 'restaurant-theme'),
        'hierarchical' => false,
        'rewrite'      => array('slug' => 'dijeta'),
    ));

    register_taxonomy('popularnost', 'meni', array(
        'label'        => __('Popularnost', 'restaurant-theme'),
        'hierarchical' => false,
        'rewrite'      => array('slug' => 'popularnost'),
    ));
}
add_action('init', 'restaurant_register_taxonomies');


// meta box za dostupnost i alergene

function meni_add_extra_meta_boxes() {
    add_meta_box(
        'meni_dostupnost',
        __('Dostupnost', 'restaurant-theme'),
        'meni_dostupnost_callback',
        'meni',
        'side'
    );
    add_meta_box(
        'meni_alergeni',
        __('Alergeni', 'restaurant-theme'),
        'meni_alergeni_callback',
        'meni',
        'normal'
    );
}
add_action('add_meta_boxes', 'meni_add_extra_meta_boxes');

function meni_dostupnost_callback($post) {
    wp_nonce_field('meni_save_extra', 'meni_extra_nonce');
    $dostupnost = get_post_meta($post->ID, '_meni_dostupnost', true);
    echo '<select name="meni_dostupnost" style="width:100%">';
    echo '<option value="dostupno"'   . selected($dostupnost, 'dostupno', false)   . '>Dostupno</option>';
    echo '<option value="sezonsko"'   . selected($dostupnost, 'sezonsko', false)   . '>Sezonsko</option>';
    echo '<option value="nedostupno"' . selected($dostupnost, 'nedostupno', false) . '>Nedostupno</option>';
    echo '</select>';
}

function meni_alergeni_callback($post) {
    $alergeni = get_post_meta($post->ID, '_meni_alergeni', true);
    $value = is_array($alergeni) ? implode(', ', $alergeni) : $alergeni;
    echo '<input type="text" name="meni_alergeni" value="' . esc_attr($value) . '" style="width:100%" placeholder="npr. gluten, laktoza">';
}

function meni_save_extra_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!isset($_POST['meni_extra_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_extra_nonce'], 'meni_save_extra')) return;

    if (isset($_POST['meni_dostupnost'])) {
        update_post_meta($post_id, '_meni_dostupnost',
            sanitize_text_field($_POST['meni_dostupnost']));
    }
    if (isset($_POST['meni_alergeni'])) {
        $alergeni = array_map('sanitize_text_field',
            explode(',', $_POST['meni_alergeni']));
        update_post_meta($post_id, '_meni_alergeni', $alergeni);
    }
}
add_action('save_post', 'meni_save_extra_meta');

require_once get_template_directory() . '/meta-boxes.php';