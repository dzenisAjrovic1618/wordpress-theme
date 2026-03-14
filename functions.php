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
    wp_enqueue_style('restaurant-main', get_template_directory_uri() . '/assets/css/main.css');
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
        'name'          => __('Podnožje - Widget oblast', 'restaurant-theme'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'restaurant_register_widget_areas');


// =============================================================================
// 5. CUSTOMIZER – ZAGLAVLJE, PODNOŽJE, TIPOGRAFIJA, HERO
// =============================================================================

function restaurant_customize_register($wp_customize) {

    // -------------------------------------------------------------------------
    // PANEL: Zaglavlje i podnožje
    // -------------------------------------------------------------------------
    $wp_customize->add_panel('header_and_footer', array(
        'title'       => __('Zaglavlje i podnožje', 'restaurant-theme'),
        'description' => __('Prilagodite zaglavlje i podnožje sajta.', 'restaurant-theme'),
        'priority'    => 10,
    ));

    // --- Sekcija zaglavlja ---
    $wp_customize->add_section('header_section', array(
        'title'    => __('Podešavanja zaglavlja', 'restaurant-theme'),
        'panel'    => 'header_and_footer',
        'priority' => 30,
    ));

    // Boja teksta u zaglavlju
    $wp_customize->add_setting('header_text_color', array(
        'default'           => '#000000',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'header_text_color_control', array(
        'label'    => __('Boja teksta zaglavlja', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_text_color',
    )));

    // Boja pozadine zaglavlja
    $wp_customize->add_setting('header_background_color', array(
        'default'           => '#264653',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'header_background_color_control', array(
        'label'    => __('Boja pozadine zaglavlja', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_background_color',
    )));

    // Logo zaglavlja
    $wp_customize->add_setting('header_logo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'header_logo_control', array(
        'label'    => __('Otpremite logo', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_logo',
    )));

    // Širina loga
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

    // Veličina teksta zaglavlja
    $wp_customize->add_setting('header_text_size', array(
        'default'           => 32,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('header_text_size_control', array(
        'label'    => __('Veličina teksta zaglavlja (px)', 'restaurant-theme'),
        'section'  => 'header_section',
        'settings' => 'header_text_size',
        'type'     => 'number',
    ));

    // --- Sekcija podnožja ---
    $wp_customize->add_section('footer_section', array(
        'title'    => __('Podešavanja podnožja', 'restaurant-theme'),
        'panel'    => 'header_and_footer',
        'priority' => 40,
    ));

    // Tekst podnožja
    $wp_customize->add_setting('footer_text', array(
        'default'           => __('© 2025 Vaš restoran. Sva prava zadržana.', 'restaurant-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_text_control', array(
        'label'    => __('Tekst podnožja', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_text',
        'type'     => 'text',
    ));

    // Logo podnožja
    $wp_customize->add_setting('footer_logo', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo_control', array(
        'label'    => __('Otpremite logo podnožja', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_logo',
    )));

    // Boja pozadine podnožja
    $wp_customize->add_setting('footer_background_color', array(
        'default'           => '#333333',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'footer_background_color_control', array(
        'label'    => __('Boja pozadine podnožja', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_background_color',
    )));

    // Boja teksta podnožja
    $wp_customize->add_setting('footer_text_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'footer_text_color_control', array(
        'label'    => __('Boja teksta podnožja', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_text_color',
    )));

    // Slika pozadine podnožja
    $wp_customize->add_setting('footer_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_background_image_control', array(
        'label'    => __('Slika pozadine podnožja', 'restaurant-theme'),
        'section'  => 'footer_section',
        'settings' => 'footer_background_image',
    )));

    // -------------------------------------------------------------------------
    // SEKCIJA: Tipografija
    // -------------------------------------------------------------------------
    $wp_customize->add_section('typography_settings', array(
        'title'    => __('Podešavanja tipografije', 'restaurant-theme'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('site_font_family', array(
        'default'           => 'Raleway',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('site_font_family_control', array(
        'label'    => __('Porodica fontova', 'restaurant-theme'),
        'section'  => 'typography_settings',
        'settings' => 'site_font_family',
        'type'     => 'select',
        'choices'  => array(
            'Roboto'     => 'Roboto',
            'Open Sans'  => 'Open Sans',
            'Lato'       => 'Lato',
            'Montserrat' => 'Montserrat',
            'Poppins'    => 'Poppins',
            'Raleway'    => 'Raleway',
            'Nunito'     => 'Nunito',
            'Righteous'  => 'Righteous',
        ),
    ));

    // -------------------------------------------------------------------------
    // SEKCIJA: Hero
    // -------------------------------------------------------------------------
    $wp_customize->add_section('hero_section', array(
        'title'       => __('Hero sekcija', 'restaurant-theme'),
        'priority'    => 20,
        'description' => __('Prilagodite Hero sekciju na početnoj stranici.', 'restaurant-theme'),
    ));

    // Slika pozadine Hero sekcije
    $wp_customize->add_setting('hero_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image_control', array(
        'label'    => __('Slika pozadine Hero sekcije', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_background_image',
    )));

    // Boja pozadine Hero sekcije
    $wp_customize->add_setting('hero_background_color', array(
        'default'           => '#000000',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'hero_background_color_control', array(
        'label'    => __('Boja pozadine', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_background_color',
    )));

    // Naslov Hero sekcije
    $wp_customize->add_setting('hero_title', array(
        'default'           => 'Dobrodošli!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_title_control', array(
        'label'    => __('Naslov Hero sekcije', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_title',
    ));

    // Podnaslov Hero sekcije
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Uživajte u našim jelima!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_subtitle_control', array(
        'label'    => __('Podnaslov Hero sekcije', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_subtitle',
    ));

    // Tekst dugmeta (CTA)
    $wp_customize->add_setting('hero_cta_button_text', array(
        'default'           => 'Naručite odmah!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_cta_button_text_control', array(
        'label'    => __('Tekst CTA dugmeta', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_cta_button_text',
    ));

    // Link dugmeta (CTA)
    $wp_customize->add_setting('hero_cta_button_link', array(
        'default'           => '/meni',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('hero_cta_button_link_control', array(
        'label'    => __('Link CTA dugmeta', 'restaurant-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_cta_button_link',
    ));
}
add_action('customize_register', 'restaurant_customize_register');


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
// 7. META BOX – CENA jela
// =============================================================================

function meni_add_meta_box() {
    add_meta_box(
        'meni_cena',
        __('Cena', 'restaurant-theme'),
        'meni_meta_box_callback',
        'meni',
        'side'  // pojavljuje se u desnoj bočnoj traci u adminu
    );
}
add_action('add_meta_boxes', 'meni_add_meta_box');

function meni_meta_box_callback($post) {
    // Sigurnosni token
    wp_nonce_field('meni_save_cena', 'meni_cena_nonce');

    $cena = get_post_meta($post->ID, '_meni_cena', true);
    echo '<label for="meni_cena">' . __('Cena (RSD):', 'restaurant-theme') . '</label>';
    echo '<input type="text" id="meni_cena" name="meni_cena" value="' . esc_attr($cena) . '" style="width:100%; margin-top: 5px;">';
}

function meni_save_meta($post_id) {
    // Provere bezbednosti
    if (!isset($_POST['meni_cena_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_cena_nonce'], 'meni_save_cena')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['meni_cena'])) {
        update_post_meta($post_id, '_meni_cena', sanitize_text_field($_POST['meni_cena']));
    }
}
add_action('save_post', 'meni_save_meta');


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
