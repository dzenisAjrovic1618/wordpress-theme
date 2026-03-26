<?php
// =============================================================================
// META BOXOVI – DODATNA POLJA ZA JELA (custom post type: meni)
// =============================================================================
// Dodaj ovaj fajl u functions.php pomoću:
// require_once get_template_directory() . '/inc/meta-boxes.php';
// =============================================================================


// =============================================================================
// A. VREME PRIPREME (minuti)
// =============================================================================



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





function meni_add_metabox_vreme() {
    add_meta_box(
        'meni_vreme_pripreme',
        __('Vreme pripreme', 'restaurant-theme'),
        'meni_vreme_pripreme_callback',
        'meni',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'meni_add_metabox_vreme');

function meni_vreme_pripreme_callback($post) {
    wp_nonce_field('meni_save_vreme', 'meni_vreme_nonce');
    $vreme = get_post_meta($post->ID, '_meni_vreme_pripreme', true);
    ?>
    <p style="margin:0 0 6px;">
        <label for="meni_vreme_pripreme">
            <?php _e('Vreme pripreme (minuti):', 'restaurant-theme'); ?>
        </label>
    </p>
    <input
        type="number"
        id="meni_vreme_pripreme"
        name="meni_vreme_pripreme"
        value="<?php echo esc_attr($vreme); ?>"
        min="1"
        max="300"
        step="1"
        style="width:100%; margin-top:4px;"
        placeholder="npr. 20"
    >
    <p style="color:#888; font-size:11px; margin-top:5px;">
        <?php _e('Unesite broj minuta potrebnih za pripremu jela.', 'restaurant-theme'); ?>
    </p>
    <?php
}

function meni_save_vreme($post_id) {
    if (!isset($_POST['meni_vreme_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_vreme_nonce'], 'meni_save_vreme')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['meni_vreme_pripreme'])) {
        $vreme = absint($_POST['meni_vreme_pripreme']);
        update_post_meta($post_id, '_meni_vreme_pripreme', $vreme);
    }
}
add_action('save_post', 'meni_save_vreme');


// =============================================================================
// B. KALORIJE I NUTRIJENTI
// =============================================================================

function meni_add_metabox_nutrijenti() {
    add_meta_box(
        'meni_nutrijenti',
        __('Kalorije i nutrijenti', 'restaurant-theme'),
        'meni_nutrijenti_callback',
        'meni',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'meni_add_metabox_nutrijenti');

function meni_nutrijenti_callback($post) {
    wp_nonce_field('meni_save_nutrijenti', 'meni_nutrijenti_nonce');

    $kcal       = get_post_meta($post->ID, '_meni_kcal',       true);
    $proteini   = get_post_meta($post->ID, '_meni_proteini',   true);
    $ugljeni    = get_post_meta($post->ID, '_meni_ugljeni',    true);
    $masti      = get_post_meta($post->ID, '_meni_masti',      true);
    ?>
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="padding:6px 10px 6px 0; width:50%;">
                <label for="meni_kcal"><strong><?php _e('Kalorije (kcal):', 'restaurant-theme'); ?></strong></label><br>
                <input type="number" id="meni_kcal" name="meni_kcal"
                    value="<?php echo esc_attr($kcal); ?>"
                    min="0" step="1" placeholder="npr. 450"
                    style="width:100%; margin-top:4px;">
            </td>
            <td style="padding:6px 0 6px 10px; width:50%;">
                <label for="meni_proteini"><strong><?php _e('Proteini (g):', 'restaurant-theme'); ?></strong></label><br>
                <input type="number" id="meni_proteini" name="meni_proteini"
                    value="<?php echo esc_attr($proteini); ?>"
                    min="0" step="0.1" placeholder="npr. 25"
                    style="width:100%; margin-top:4px;">
            </td>
        </tr>
        <tr>
            <td style="padding:6px 10px 6px 0;">
                <label for="meni_ugljeni"><strong><?php _e('Ugljeni hidrati (g):', 'restaurant-theme'); ?></strong></label><br>
                <input type="number" id="meni_ugljeni" name="meni_ugljeni"
                    value="<?php echo esc_attr($ugljeni); ?>"
                    min="0" step="0.1" placeholder="npr. 40"
                    style="width:100%; margin-top:4px;">
            </td>
            <td style="padding:6px 0 6px 10px;">
                <label for="meni_masti"><strong><?php _e('Masti (g):', 'restaurant-theme'); ?></strong></label><br>
                <input type="number" id="meni_masti" name="meni_masti"
                    value="<?php echo esc_attr($masti); ?>"
                    min="0" step="0.1" placeholder="npr. 15"
                    style="width:100%; margin-top:4px;">
            </td>
        </tr>
    </table>
    <p style="color:#888; font-size:11px; margin-top:6px;">
        <?php _e('Vrednosti su po jednoj porciji.', 'restaurant-theme'); ?>
    </p>
    <?php
}

function meni_save_nutrijenti($post_id) {
    if (!isset($_POST['meni_nutrijenti_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_nutrijenti_nonce'], 'meni_save_nutrijenti')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = array(
        'meni_kcal'     => '_meni_kcal',
        'meni_proteini' => '_meni_proteini',
        'meni_ugljeni'  => '_meni_ugljeni',
        'meni_masti'    => '_meni_masti',
    );

    foreach ($fields as $post_key => $meta_key) {
        if (isset($_POST[$post_key])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$post_key]));
        }
    }
}
add_action('save_post', 'meni_save_nutrijenti');


// =============================================================================
// C. SPICY NIVO (0–3)
// =============================================================================

function meni_add_metabox_spicy() {
    add_meta_box(
        'meni_spicy',
        __('Ljutina (Spicy nivo)', 'restaurant-theme'),
        'meni_spicy_callback',
        'meni',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'meni_add_metabox_spicy');

function meni_spicy_callback($post) {
    wp_nonce_field('meni_save_spicy', 'meni_spicy_nonce');
    $spicy = get_post_meta($post->ID, '_meni_spicy', true);

    $nivoi = array(
        '0' => '🌶️ 0 – Nije ljuto',
        '1' => '🌶️ 1 – Blago ljuto',
        '2' => '🌶️🌶️ 2 – Srednje ljuto',
        '3' => '🌶️🌶️🌶️ 3 – Veoma ljuto',
    );
    ?>
    <p style="margin:0 0 6px;">
        <label for="meni_spicy"><?php _e('Izaberite nivo ljutine:', 'restaurant-theme'); ?></label>
    </p>
    <select id="meni_spicy" name="meni_spicy" style="width:100%; margin-top:4px;">
        <?php foreach ($nivoi as $value => $label) : ?>
            <option value="<?php echo esc_attr($value); ?>" <?php selected($spicy, $value); ?>>
                <?php echo esc_html($label); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function meni_save_spicy($post_id) {
    if (!isset($_POST['meni_spicy_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_spicy_nonce'], 'meni_save_spicy')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['meni_spicy'])) {
        $allowed = array('0', '1', '2', '3');
        $value   = in_array($_POST['meni_spicy'], $allowed) ? $_POST['meni_spicy'] : '0';
        update_post_meta($post_id, '_meni_spicy', $value);
    }
}
add_action('save_post', 'meni_save_spicy');


// =============================================================================
// D. PREPORUČENO PIĆE
// =============================================================================

function meni_add_metabox_pice() {
    add_meta_box(
        'meni_pice',
        __('Preporučeno piće', 'restaurant-theme'),
        'meni_pice_callback',
        'meni',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'meni_add_metabox_pice');

function meni_pice_callback($post) {
    wp_nonce_field('meni_save_pice', 'meni_pice_nonce');
    $pice = get_post_meta($post->ID, '_meni_pice', true);

$opcije = array(
    ''                => '— Nije odabrano —',
    'domaća_limonada' => '🍋 Domaća limonada',
    'limonada_malina' => '🫐 Limonada od maline',
    'limonada_menta'  => '🌿 Limonada sa mentom',
    'sok'             => '🧃 Voćni sok',
    'sok_narandza'    => '🍊 Sok od narandže',
    'sok_jabuka'      => '🍎 Sok od jabuke',
    'sok_paradajz'    => '🍅 Sok od paradajza',
    'ledeni_čaj'      => '🧊 Ledeni čaj',
    'kafa'            => '☕ Kafa',
    'espresso'        => '☕ Espresso',
    'kapucino'        => '☕ Kapućino',
    'čaj'             => '🍵 Čaj',
    'čaj_kamilica'    => '🌼 Čaj od kamilice',
    'čaj_nana'        => '🌿 Čaj od nane',
    'voda'            => '💧 Voda',
    'voda_gazirana'   => '💧 Gazirana voda',
    'jogurt'          => '🥛 Jogurt',
    'ayran'           => '🥛 Ayran',
);
    ?>
    <p style="margin:0 0 6px;">
        <label for="meni_pice"><?php _e('Preporučeno piće uz jelo:', 'restaurant-theme'); ?></label>
    </p>
    <select id="meni_pice" name="meni_pice" style="width:100%; margin-top:4px;">
        <?php foreach ($opcije as $value => $label) : ?>
            <option value="<?php echo esc_attr($value); ?>" <?php selected($pice, $value); ?>>
                <?php echo esc_html($label); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function meni_save_pice($post_id) {
    if (!isset($_POST['meni_pice_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_pice_nonce'], 'meni_save_pice')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['meni_pice'])) {
        update_post_meta($post_id, '_meni_pice', sanitize_text_field($_POST['meni_pice']));
    }
}
add_action('save_post', 'meni_save_pice');


// =============================================================================
// E. VELIČINA PORCIJE
// =============================================================================

function meni_add_metabox_porcija() {
    add_meta_box(
        'meni_porcija',
        __('Veličina porcije', 'restaurant-theme'),
        'meni_porcija_callback',
        'meni',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'meni_add_metabox_porcija');

function meni_porcija_callback($post) {
    wp_nonce_field('meni_save_porcija', 'meni_porcija_nonce');
    $porcija = get_post_meta($post->ID, '_meni_porcija', true);

    $velicine = array(
        ''          => '— Nije odabrano —',
        'mala'      => 'S – Mala porcija',
        'standardna'=> 'M – Standardna porcija',
        'velika'    => 'L – Velika porcija',
        'xl'        => 'XL – Porodična porcija',
    );
    ?>
    <p style="margin:0 0 6px;">
        <label for="meni_porcija"><?php _e('Veličina porcije:', 'restaurant-theme'); ?></label>
    </p>
    <select id="meni_porcija" name="meni_porcija" style="width:100%; margin-top:4px;">
        <?php foreach ($velicine as $value => $label) : ?>
            <option value="<?php echo esc_attr($value); ?>" <?php selected($porcija, $value); ?>>
                <?php echo esc_html($label); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function meni_save_porcija($post_id) {
    if (!isset($_POST['meni_porcija_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_porcija_nonce'], 'meni_save_porcija')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['meni_porcija'])) {
        $allowed = array('', 'mala', 'standardna', 'velika', 'xl');
        $value   = in_array($_POST['meni_porcija'], $allowed) ? $_POST['meni_porcija'] : '';
        update_post_meta($post_id, '_meni_porcija', $value);
    }
}
add_action('save_post', 'meni_save_porcija');


// =============================================================================
// F. POSEBNA PONUDA / AKCIJA
// =============================================================================

function meni_add_metabox_akcija() {
    add_meta_box(
        'meni_akcija',
        __('Posebna ponuda / Akcija', 'restaurant-theme'),
        'meni_akcija_callback',
        'meni',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'meni_add_metabox_akcija');

function meni_akcija_callback($post) {
    wp_nonce_field('meni_save_akcija', 'meni_akcija_nonce');

    $je_akcija    = get_post_meta($post->ID, '_meni_je_akcija',    true);
    $stara_cena   = get_post_meta($post->ID, '_meni_stara_cena',   true);
    $akcija_label = get_post_meta($post->ID, '_meni_akcija_label', true);
    ?>
    <p style="margin:0 0 8px;">
        <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
            <input
                type="checkbox"
                id="meni_je_akcija"
                name="meni_je_akcija"
                value="1"
                <?php checked($je_akcija, '1'); ?>
            >
            <strong><?php _e('Ovo jelo je na akciji', 'restaurant-theme'); ?></strong>
        </label>
    </p>

    <p style="margin:0 0 6px;">
        <label for="meni_stara_cena"><?php _e('Cena pre popusta (RSD):', 'restaurant-theme'); ?></label>
    </p>
    <input
        type="text"
        id="meni_stara_cena"
        name="meni_stara_cena"
        value="<?php echo esc_attr($stara_cena); ?>"
        style="width:100%; margin-top:4px; margin-bottom:10px;"
        placeholder="npr. 1200"
    >

    <p style="margin:0 0 6px;">
        <label for="meni_akcija_label"><?php _e('Oznaka akcije:', 'restaurant-theme'); ?></label>
    </p>
    <input
        type="text"
        id="meni_akcija_label"
        name="meni_akcija_label"
        value="<?php echo esc_attr($akcija_label); ?>"
        style="width:100%; margin-top:4px;"
        placeholder='npr. "Dnevna ponuda" ili "-20%"'
    >
    <p style="color:#888; font-size:11px; margin-top:6px;">
        <?php _e('Nova (akcijska) cena se unosi u meta box "Cena" iznad.', 'restaurant-theme'); ?>
    </p>
    <?php
}

function meni_save_akcija($post_id) {
    if (!isset($_POST['meni_akcija_nonce'])) return;
    if (!wp_verify_nonce($_POST['meni_akcija_nonce'], 'meni_save_akcija')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // Checkbox – ako nije čekiran, vrednost je 0
    $je_akcija = isset($_POST['meni_je_akcija']) ? '1' : '0';
    update_post_meta($post_id, '_meni_je_akcija', $je_akcija);

    if (isset($_POST['meni_stara_cena'])) {
        update_post_meta($post_id, '_meni_stara_cena',
            sanitize_text_field($_POST['meni_stara_cena']));
    }

    if (isset($_POST['meni_akcija_label'])) {
        update_post_meta($post_id, '_meni_akcija_label',
            sanitize_text_field($_POST['meni_akcija_label']));
    }
}
add_action('save_post', 'meni_save_akcija');


// =============================================================================
// HELPER FUNKCIJA – Dohvati sve meta podatke jednog jela
// =============================================================================
// Primer upotrebe u template-u:
//
//   $meta = meni_get_all_meta($post->ID);
//   echo $meta['vreme_pripreme'] . ' min';
//   if ($meta['je_akcija']) { echo 'AKCIJA!'; }
// =============================================================================

function meni_get_all_meta($post_id) {
    return array(
        'vreme_pripreme' => get_post_meta($post_id, '_meni_vreme_pripreme', true),
        'kcal'           => get_post_meta($post_id, '_meni_kcal',           true),
        'proteini'       => get_post_meta($post_id, '_meni_proteini',       true),
        'ugljeni'        => get_post_meta($post_id, '_meni_ugljeni',        true),
        'masti'          => get_post_meta($post_id, '_meni_masti',          true),
        'spicy'          => get_post_meta($post_id, '_meni_spicy',          true),
        'pice'           => get_post_meta($post_id, '_meni_pice',           true),
        'porcija'        => get_post_meta($post_id, '_meni_porcija',        true),
        'je_akcija'      => get_post_meta($post_id, '_meni_je_akcija',      true),
        'stara_cena'     => get_post_meta($post_id, '_meni_stara_cena',     true),
        'akcija_label'   => get_post_meta($post_id, '_meni_akcija_label',   true),
    );
}