<?php
/**
 * Plugin Name: Rezervisanje stola za restorane
 * Plugin URI:  https://example.com
 * Description: Jednostavni plugin za rezervaciju stolova u restoranima putem WordPressa. Shortcode: [rezervacija]
 * Version:     1.0.0
 * Author:      Dženis Ajrović
 * License:     GPL2
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ──────────────────────────────────────────────
// 1. KREIRANJE TABELE U BAZI PRI AKTIVACIJI
// ──────────────────────────────────────────────
register_activation_hook( __FILE__, 'rr_kreiraj_tabelu' );

function rr_kreiraj_tabelu() {
    global $wpdb;
    $tabela  = $wpdb->prefix . 'rezervacije';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $tabela (
        id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        ime         VARCHAR(100)        NOT NULL,
        email       VARCHAR(150)        NOT NULL,
        telefon     VARCHAR(30)         NOT NULL,
        datum       DATE                NOT NULL,
        vreme       TIME                NOT NULL,
        osobe       TINYINT(3) UNSIGNED NOT NULL,
        poruka      TEXT,
        kreirano    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

// ──────────────────────────────────────────────
// 2. UČITAVANJE STILOVA
// ──────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', 'rr_ucitaj_stilove' );

function rr_ucitaj_stilove() {
    wp_enqueue_style(
        'rr-stil',
        plugin_dir_url( __FILE__ ) . 'assets/style.css',
        [],
        '1.0.0'
    );
}

// ──────────────────────────────────────────────
// 3. SHORTCODE [rezervacija]
// ──────────────────────────────────────────────
add_shortcode( 'rezervacija', 'rr_prikazi_formular' );

function rr_prikazi_formular() {
    $greske = [];
    $uspeh  = false;

    if ( isset( $_POST['rr_posalji'] ) ) {
        // Provera nonce bezbednosti
        if ( ! wp_verify_nonce( $_POST['rr_nonce'] ?? '', 'rr_rezervacija' ) ) {
            $greske[] = 'Greška bezbednosti. Molimo osvežite stranicu.';
        } else {
            // Čišćenje podataka
            $ime    = sanitize_text_field(     $_POST['rr_ime']    ?? '' );
            $email  = sanitize_email(          $_POST['rr_email']  ?? '' );
            $telefon= sanitize_text_field(     $_POST['rr_telefon']?? '' );
            $datum  = sanitize_text_field(     $_POST['rr_datum']  ?? '' );
            $vreme  = sanitize_text_field(     $_POST['rr_vreme']  ?? '' );
            $osobe  = absint(                  $_POST['rr_osobe']  ?? 0  );
            $poruka = sanitize_textarea_field( $_POST['rr_poruka'] ?? '' );

            // Validacija
            if ( empty( $ime ) )                                    $greske[] = 'Molimo unesite Vaše ime.';
            if ( ! is_email( $email ) )                             $greske[] = 'Molimo unesite ispravnu e-mail adresu.';
            if ( empty( $telefon ) )                                $greske[] = 'Molimo unesite Vaš broj telefona.';
            if ( empty( $datum ) )                                  $greske[] = 'Molimo izaberite datum.';
            if ( strtotime( $datum ) < strtotime('today') )         $greske[] = 'Datum ne može biti u prošlosti.';
            if ( empty( $vreme ) )                                  $greske[] = 'Molimo izaberite vreme.';
            if ( $osobe < 1 || $osobe > 50 )                       $greske[] = 'Molimo unesite ispravan broj osoba (1–50).';

            if ( empty( $greske ) ) {
                global $wpdb;
                $tabela = $wpdb->prefix . 'rezervacije';

                // Čuvanje u bazu
                $wpdb->insert( $tabela, [
                    'ime'    => $ime,
                    'email'  => $email,
                    'telefon'=> $telefon,
                    'datum'  => $datum,
                    'vreme'  => $vreme,
                    'osobe'  => $osobe,
                    'poruka' => $poruka,
                ], [ '%s', '%s', '%s', '%s', '%s', '%d', '%s' ] );

                // E-mail restoranu
                rr_email_restoranu( $ime, $email, $telefon, $datum, $vreme, $osobe, $poruka );

                // Potvrda gostu
                rr_email_gostu( $ime, $email, $datum, $vreme, $osobe );

                $uspeh = true;
            }
        }
    }

    ob_start();

    if ( $uspeh ) : ?>
        <div class="rr-uspeh">
            <div class="rr-uspeh-ikona">✓</div>
            <h3>Hvala Vam na rezervaciji!</h3>
            <p>Primili smo Vaš zahtev i javićemo Vam se uskoro putem e-maila ili telefona radi potvrde.</p>
        </div>
    <?php else : ?>
        <div class="rr-omotac">
            <div class="rr-zaglavlje">
                <span class="rr-oznaka">Rezervacija stola</span>
                <h2>Rezervišite Vaš sto</h2>
                <p>Radujemo se Vašem dolasku. Popunite formular i javićemo Vam se radi potvrde.</p>
            </div>

            <?php if ( ! empty( $greske ) ) : ?>
                <div class="rr-lista-gresaka">
                    <?php foreach ( $greske as $g ) : ?>
                        <p>⚠ <?php echo esc_html( $g ); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form class="rr-formular" method="post" novalidate>
                <?php wp_nonce_field( 'rr_rezervacija', 'rr_nonce' ); ?>

                <div class="rr-red rr-dve-kolone">
                    <div class="rr-polje">
                        <label for="rr_ime">Ime i prezime <span>*</span></label>
                        <input type="text" id="rr_ime" name="rr_ime"
                               value="<?php echo esc_attr( $_POST['rr_ime'] ?? '' ); ?>"
                               placeholder="Marko Marković" required>
                    </div>
                    <div class="rr-polje">
                        <label for="rr_email">E-mail adresa <span>*</span></label>
                        <input type="email" id="rr_email" name="rr_email"
                               value="<?php echo esc_attr( $_POST['rr_email'] ?? '' ); ?>"
                               placeholder="marko@primer.rs" required>
                    </div>
                </div>

                <div class="rr-red rr-dve-kolone">
                    <div class="rr-polje">
                        <label for="rr_telefon">Broj telefona <span>*</span></label>
                        <input type="tel" id="rr_telefon" name="rr_telefon"
                               value="<?php echo esc_attr( $_POST['rr_telefon'] ?? '' ); ?>"
                               placeholder="+381 60 123 4567" required>
                    </div>
                    <div class="rr-polje">
                        <label for="rr_osobe">Broj osoba <span>*</span></label>
                        <select id="rr_osobe" name="rr_osobe" required>
                            <option value="">— izaberite —</option>
                            <?php for ( $i = 1; $i <= 20; $i++ ) :
                                $sel = ( ( $_POST['rr_osobe'] ?? 0 ) == $i ) ? 'selected' : ''; ?>
                                <option value="<?php echo $i; ?>" <?php echo $sel; ?>>
                                    <?php echo $i; ?> <?php echo $i === 1 ? 'osoba' : ( $i < 5 ? 'osobe' : 'osoba' ); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="rr-red rr-dve-kolone">
                    <div class="rr-polje">
                        <label for="rr_datum">Datum <span>*</span></label>
                        <input type="date" id="rr_datum" name="rr_datum"
                               value="<?php echo esc_attr( $_POST['rr_datum'] ?? '' ); ?>"
                               min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="rr-polje">
                        <label for="rr_vreme">Vreme <span>*</span></label>
                        <select id="rr_vreme" name="rr_vreme" required>
                            <option value="">— izaberite —</option>
                            <?php
                            $vremena = [];
                            for ( $h = 11; $h <= 22; $h++ ) {
                                $vremena[] = sprintf('%02d:00', $h);
                                if ( $h < 22 ) $vremena[] = sprintf('%02d:30', $h);
                            }
                            foreach ( $vremena as $v ) :
                                $sel = ( ( $_POST['rr_vreme'] ?? '' ) === $v ) ? 'selected' : ''; ?>
                                <option value="<?php echo $v; ?>" <?php echo $sel; ?>>
                                    <?php echo $v; ?> h
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="rr-red">
                    <div class="rr-polje">
                        <label for="rr_poruka">Posebne napomene <span class="rr-opcionalno">(opciono)</span></label>
                        <textarea id="rr_poruka" name="rr_poruka" rows="3"
                                  placeholder="Alergije, proslava, stolica za dete..."><?php echo esc_textarea( $_POST['rr_poruka'] ?? '' ); ?></textarea>
                    </div>
                </div>

                <div class="rr-red">
                    <button type="submit" name="rr_posalji" class="rr-dugme">
                        Rezervišite sto
                    </button>
                </div>

                <p class="rr-napomena">* Obavezna polja. Rezervacija postaje obavezujuća nakon naše potvrde.</p>
            </form>
        </div>
    <?php endif;

    return ob_get_clean();
}

// ──────────────────────────────────────────────
// 4. E-MAIL RESTORANU
// ──────────────────────────────────────────────
function rr_email_restoranu( $ime, $email, $telefon, $datum, $vreme, $osobe, $poruka ) {
    $primalac = get_option( 'admin_email' );
    $predmet  = "Nova rezervacija stola od: $ime";
    $datum_sr = date( 'd.m.Y.', strtotime( $datum ) );

    $sadrzaj  = "Nova rezervacija stola:\n\n";
    $sadrzaj .= "Ime:      $ime\n";
    $sadrzaj .= "E-mail:   $email\n";
    $sadrzaj .= "Telefon:  $telefon\n";
    $sadrzaj .= "Datum:    $datum_sr\n";
    $sadrzaj .= "Vreme:    $vreme h\n";
    $sadrzaj .= "Osobe:    $osobe\n";
    if ( $poruka ) $sadrzaj .= "Napomena: $poruka\n";
    $sadrzaj .= "\nMolimo kontaktirajte gosta radi potvrde rezervacije.";

    wp_mail( $primalac, $predmet, $sadrzaj );
}

// ──────────────────────────────────────────────
// 5. POTVRDA E-MAILA GOSTU
// ──────────────────────────────────────────────
function rr_email_gostu( $ime, $email, $datum, $vreme, $osobe ) {
    $restoran = get_bloginfo('name');
    $predmet  = "Vaša rezervacija u restoranu $restoran";
    $datum_sr = date( 'd.m.Y.', strtotime( $datum ) );

    $sadrzaj  = "Poštovani/a $ime,\n\n";
    $sadrzaj .= "Hvala Vam na rezervaciji!\n\n";
    $sadrzaj .= "Vaši podaci:\n";
    $sadrzaj .= "  Datum:  $datum_sr\n";
    $sadrzaj .= "  Vreme:  $vreme h\n";
    $sadrzaj .= "  Osobe:  $osobe\n\n";
    $sadrzaj .= "Javićemo Vam se uskoro radi potvrde rezervacije.\n\n";
    $sadrzaj .= "Vidimo se,\n$restoran";

    wp_mail( $email, $predmet, $sadrzaj );
}

// ──────────────────────────────────────────────
// 6. ADMIN PANEL: PRIKAZ REZERVACIJA
// ──────────────────────────────────────────────
add_action( 'admin_menu', 'rr_admin_meni' );

function rr_admin_meni() {
    add_menu_page(
        'Rezervacije',
        'Rezervacije',
        'manage_options',
        'rezervacije',
        'rr_admin_stranica',
        'dashicons-calendar-alt',
        30
    );
}

function rr_admin_stranica() {
    global $wpdb;
    $tabela   = $wpdb->prefix . 'rezervacije';
    $stavke   = $wpdb->get_results( "SELECT * FROM $tabela ORDER BY datum ASC, vreme ASC" );
    ?>
    <div class="wrap">
        <h1>🍽️ Rezervacije stolova</h1>
        <?php if ( empty( $stavke ) ) : ?>
            <p>Još uvek nema rezervacija.</p>
        <?php else : ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Datum</th>
                    <th>Vreme</th>
                    <th>Osobe</th>
                    <th>Ime</th>
                    <th>E-mail</th>
                    <th>Telefon</th>
                    <th>Napomena</th>
                    <th>Primljeno</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $stavke as $r ) : ?>
                <tr>
                    <td><?php echo date( 'd.m.Y.', strtotime( $r->datum ) ); ?></td>
                    <td><?php echo esc_html( $r->vreme ); ?> h</td>
                    <td><?php echo (int) $r->osobe; ?></td>
                    <td><?php echo esc_html( $r->ime ); ?></td>
                    <td><a href="mailto:<?php echo esc_attr($r->email); ?>"><?php echo esc_html($r->email); ?></a></td>
                    <td><?php echo esc_html( $r->telefon ); ?></td>
                    <td><?php echo esc_html( $r->poruka ?: '—' ); ?></td>
                    <td><?php echo date( 'd.m.Y. H:i', strtotime( $r->kreirano ) ); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php
}
