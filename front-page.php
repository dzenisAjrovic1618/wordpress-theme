<?php get_header(); ?>

<main>

    <!-- ===================== Hero Sekcija ===================== -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-content">
            <h1 class="hero-title">
                <?php echo esc_html( get_theme_mod('hero_title', __('Dobrodošli!', 'restaurant-theme')) ); ?>
            </h1>
            <p class="hero-subtitle">
                <?php echo esc_html( get_theme_mod('hero_subtitle', __('Uživajte u našim jelima!', 'restaurant-theme')) ); ?>
            </p>
            <?php $cta_link = get_theme_mod('hero_cta_button_link', ''); ?>
            <?php if ($cta_link) : ?>
                <a href="<?php echo esc_url($cta_link); ?>" class="hero-btn">
                    <?php echo esc_html( get_theme_mod('hero_cta_button_text', __('Naručite odmah!', 'restaurant-theme')) ); ?>
                </a>
            <?php endif; ?>
        </div>
    </section>


    <!-- ===================== O Nama Sekcija ===================== -->
    <?php
    $about_page = new WP_Query(array(
        'post_type' => 'page',
        'pagename'  => 'o-nama',
    ));
    ?>
    <?php if ($about_page->have_posts()) : ?>
        <section class="about-us">
            <?php while ($about_page->have_posts()) : $about_page->the_post(); ?>
                <h2><?php the_title(); ?></h2>
                <div class="about-us__sadrzaj">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </section>
    <?php endif; ?>


    <!-- ===================== Meni Sekcija ===================== -->
    <?php
    $meni_query = new WP_Query(array(
        'post_type'      => 'meni',
        'posts_per_page' => 6,
        'meta_query'     => array(
            array(
                // Prikazuj samo dostupna i sezonska jela, ne nedostupna
                'key'     => '_meni_dostupnost',
                'value'   => 'nedostupno',
                'compare' => '!=',
            ),
        ),
    ));
    ?>
    <?php if ($meni_query->have_posts()) : ?>
        <section class="menu-section">
            <h2><?php _e('Naš meni', 'restaurant-theme'); ?></h2>
            <div class="menu-grid">
                <?php while ($meni_query->have_posts()) : $meni_query->the_post();
                    $cena       = get_post_meta(get_the_ID(), '_meni_cena', true);
                    $dostupnost = get_post_meta(get_the_ID(), '_meni_dostupnost', true);
                    $alergeni   = get_post_meta(get_the_ID(), '_meni_alergeni', true);
                    $vrste      = get_the_terms(get_the_ID(), 'vrsta_jela');
                    $dijeta     = get_the_terms(get_the_ID(), 'dijetetske_opcije');
                    $popularnost = get_the_terms(get_the_ID(), 'popularnost');
                ?>
                    <div class="menu-item <?php echo ($dostupnost === 'sezonsko') ? 'menu-item--sezonsko' : ''; ?>">

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="menu-item__slika">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="menu-item__sadrzaj">

                            <?php if ($popularnost && !is_wp_error($popularnost)) : ?>
                                <div class="menu-item__oznake">
                                    <?php foreach ($popularnost as $oznaka) : ?>
                                        <span class="oznaka oznaka--<?php echo esc_attr($oznaka->slug); ?>">
                                            <?php echo esc_html($oznaka->name); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="menu-item__naziv"><?php the_title(); ?></h3>

                            <?php if ($vrste && !is_wp_error($vrste)) : ?>
                                <span class="menu-item__vrsta">
                                    <?php echo esc_html($vrste[0]->name); ?>
                                </span>
                            <?php endif; ?>

                            <div class="menu-item__opis">
                                <?php the_excerpt(); ?>
                            </div>

                            <?php if ($dijeta && !is_wp_error($dijeta)) : ?>
                                <div class="menu-item__dijeta">
                                    <?php foreach ($dijeta as $opcija) : ?>
                                        <span class="dijeta-oznaka">
                                            <?php echo esc_html($opcija->name); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($alergeni && is_array($alergeni)) : ?>
                                <div class="menu-item__alergeni">
                                    <small><?php _e('Alergeni: ', 'restaurant-theme'); ?>
                                        <?php echo esc_html(implode(', ', $alergeni)); ?>
                                    </small>
                                </div>
                            <?php endif; ?>

                            <div class="menu-item__footer">
                                <?php if ($cena) : ?>
                                    <span class="menu-item__cena">
                                        <?php echo esc_html($cena); ?> RSD
                                    </span>
                                <?php endif; ?>

                                <?php if ($dostupnost === 'sezonsko') : ?>
                                    <span class="menu-item__status menu-item__status--sezonsko">
                                        🍂 <?php _e('Sezonsko', 'restaurant-theme'); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <div class="menu-section__vise">
                <a href="<?php echo esc_url(get_post_type_archive_link('meni')); ?>" class="btn-vise">
                    <?php _e('Pogledaj ceo meni', 'restaurant-theme'); ?>
                </a>
            </div>
        </section>
    <?php endif; ?>


    <!-- ===================== Recenzije Sekcija ===================== -->
    <?php
    $recenzije_query = new WP_Query(array(
        'post_type'      => 'review',
        'posts_per_page' => 3, // samo 3 na početnoj
    ));
    ?>
    <?php if ($recenzije_query->have_posts()) : ?>
        <section class="recenzije-section">
            <h2><?php _e('Šta kažu naši gosti', 'restaurant-theme'); ?></h2>
            <div class="recenzije-grid">
                <?php while ($recenzije_query->have_posts()) : $recenzije_query->the_post();
                    $zvezde = get_post_meta(get_the_ID(), '_review_sterne', true);
                ?>
                    <div class="recenzija-kartica">
                        <?php if ($zvezde) : ?>
                            <div class="recenzija-kartica__zvezde">
                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <span class="zvezda <?php echo ($i <= $zvezde) ? 'zvezda--aktivna' : 'zvezda--neaktivna'; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                        <div class="recenzija-kartica__tekst">
                            <?php the_content(); ?>
                        </div>
                        <span class="recenzija-kartica__autor">
                            — <?php the_title(); ?>
                        </span>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <div class="recenzije-section__vise">
                <a href="<?php echo esc_url(get_post_type_archive_link('review')); ?>" class="btn-vise">
                    <?php _e('Pogledaj sve recenzije', 'restaurant-theme'); ?>
                </a>
            </div>
        </section>
    <?php endif; ?>


    <!-- ===================== Vesti Sekcija ===================== -->
    <?php
    $vesti_query = new WP_Query(array(
        'post_type'      => 'post',
        'posts_per_page' => 3,
    ));
    ?>
    <?php if ($vesti_query->have_posts()) : ?>
        <section class="vesti-section">
            <h2><?php _e('Vesti i novosti', 'restaurant-theme'); ?></h2>
            <div class="vesti-grid">
                <?php while ($vesti_query->have_posts()) : $vesti_query->the_post(); ?>
                    <div class="vest-kartica">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="vest-kartica__slika">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php endif; ?>
                        <div class="vest-kartica__sadrzaj">
                            <span class="vest-kartica__datum">
                                <?php echo get_the_date('d.m.Y'); ?>
                            </span>
                            <h3><?php the_title(); ?></h3>
                            <div class="vest-kartica__tekst">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="vest-kartica__link">
                                <?php _e('Pročitaj više', 'restaurant-theme'); ?>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        </section>
    <?php endif; ?>


    <!-- ===================== Kontakt Sekcija ===================== -->
    <?php
    $adresa      = get_theme_mod('kontakt_adresa', '');
    $telefon     = get_theme_mod('kontakt_telefon', '');
    $email       = get_theme_mod('kontakt_email', '');
    $radno_vreme = get_theme_mod('kontakt_radno_vreme', '');
    $naslov      = get_theme_mod('kontakt_naslov', __('Kontaktirajte nas', 'restaurant-theme'));

    // Prikazuj sekciju samo ako postoji bar jedna informacija
    if ($adresa || $telefon || $email || $radno_vreme) :
    ?>
        <section class="kontakt-section">
            <h2><?php echo esc_html($naslov); ?></h2>
            <div class="kontakt-grid">
                <?php if ($adresa) : ?>
                    <div class="kontakt-stavka">
                        <span class="kontakt-stavka__ikona">📍</span>
                        <span><?php echo esc_html($adresa); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($telefon) : ?>
                    <div class="kontakt-stavka">
                        <span class="kontakt-stavka__ikona">📞</span>
                        <a href="tel:<?php echo esc_attr($telefon); ?>">
                            <?php echo esc_html($telefon); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($email) : ?>
                    <div class="kontakt-stavka">
                        <span class="kontakt-stavka__ikona">✉️</span>
                        <a href="mailto:<?php echo esc_attr($email); ?>">
                            <?php echo esc_html($email); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($radno_vreme) : ?>
                    <div class="kontakt-stavka">
                        <span class="kontakt-stavka__ikona">🕐</span>
                        <span><?php echo esc_html($radno_vreme); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

</main>


<!-- Dinamički stilovi iz Customizera -->
<style>
    .hero-bg {
        background-image: url('<?php echo esc_url(get_theme_mod('hero_background_image', '')); ?>');
        background-color: <?php echo esc_attr(get_theme_mod('hero_background_color', '#000')); ?>;
    }
    .hero-btn {
        color: <?php echo esc_attr(get_theme_mod('header_background_color', '#264653')); ?>;
    }
    .hero-btn:hover {
        background: <?php echo esc_attr(get_theme_mod('header_background_color', '#264653')); ?>;
    }
</style>

<?php get_footer(); ?>