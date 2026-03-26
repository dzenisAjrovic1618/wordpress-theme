<?php get_header(); ?>

<?php
$brand      = get_theme_mod('header_background_color', '#264653');
$brand_text = get_theme_mod('header_text_color', '#ffffff');
$font       = get_theme_mod('site_font_family', 'Raleway');
?>

<style>
    :root {
        --brand:      <?php echo esc_attr($brand); ?>;
        --brand-text: <?php echo esc_attr($brand_text); ?>;
        --font:       '<?php echo esc_attr($font); ?>', sans-serif;
        --gold:       #e8c97e;
        --bg:         #faf7f2;
        --card-bg:    #ffffff;
        --radius:     12px;
        --shadow:     0 4px 24px rgba(0,0,0,0.08);
    }

    .single-wrapper {
        font-family: var(--font);
        background: var(--bg);
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* ── Animacije ulaska ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fade-up {
        animation: fadeUp 0.55s ease both;
    }
    .fade-up-2 { animation-delay: 0.1s; }
    .fade-up-3 { animation-delay: 0.2s; }
    .fade-up-4 { animation-delay: 0.3s; }

    /* ── Hero slika ── */
    .single-hero {
        position: relative;
        width: 100%;
        max-height: 520px;
        overflow: hidden;
        background: var(--brand);
    }
    .single-hero img {
        width: 100%;
        max-height: 520px;
        object-fit: cover;
        display: block;
        opacity: 0.88;
    }
    .single-hero__placeholder {
        width: 100%;
        height: 320px;
        background: linear-gradient(135deg, var(--brand) 0%, #1a3040 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
    }
    .single-hero__overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60%;
        background: linear-gradient(to top, rgba(0,0,0,0.65), transparent);
    }

    /* ── Glavni sadržaj ── */
    .single-content {
        max-width: 860px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ── Kartica sa informacijama ── */
    .single-info-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 36px 40px;
        margin-top: -60px;
        position: relative;
        z-index: 2;
    }

    .single-info-card__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }

    .single-info-card__title {
        font-size: clamp(1.6rem, 4vw, 2.4rem);
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.2;
    }

    .single-info-card__price {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--brand);
        white-space: nowrap;
    }

    /* ── Bedževi ── */
    .single-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .badge {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 14px;
        border-radius: 50px;
        text-decoration: none;
    }
    .badge--dostupnost {
        background: #eef7f0;
        color: #2e7d4f;
    }
    .badge--nedostupno {
        background: #fdecea;
        color: #c0392b;
    }
    .badge--sezonsko {
        background: #fff8e1;
        color: #b7860b;
    }
    .badge--takson {
        background: rgba(0,0,0,0.06);
        color: #444;
        transition: background 0.2s, color 0.2s;
    }
    .badge--takson:hover {
        background: var(--brand);
        color: var(--brand-text);
    }

    /* ── Opis ── */
    .single-description {
        font-size: 1.05rem;
        color: #444;
        line-height: 1.8;
        margin: 0;
    }

    /* ── Detalji (alergeni i sl.) ── */
    .single-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-top: 32px;
    }
    .single-detail-item {
        background: var(--bg);
        border-radius: 8px;
        padding: 16px 20px;
        border-left: 3px solid var(--gold);
    }
    .single-detail-item__label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #999;
        margin-bottom: 6px;
    }
    .single-detail-item__value {
        font-size: 0.95rem;
        font-weight: 600;
        color: #222;
    }

    /* ── Razdjelnik ── */
    .single-divider {
        border: none;
        border-top: 1px solid #ebebeb;
        margin: 32px 0;
    }

    /* ── Navigacija nazad ── */
    .single-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--brand);
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        margin: 32px 0 0;
        transition: gap 0.2s;
    }
    .single-back:hover {
        gap: 12px;
    }
    .single-back::before {
        content: '←';
        font-size: 1.1rem;
    }

    /* ── Recenzija ── */
    .single-review-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 40px;
        margin-top: 40px;
        border-left: 5px solid var(--gold);
    }
    .single-review-card__stars {
        color: var(--gold);
        font-size: 1.8rem;
        margin-bottom: 16px;
    }
    .single-review-card__title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 20px;
    }
    .single-review-card__content {
        font-size: 1rem;
        color: #555;
        line-height: 1.8;
    }

    /* ── Blog post ── */
    .single-post-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 40px;
        margin-top: 40px;
    }
    .single-post-card__meta {
        font-size: 0.85rem;
        color: #999;
        margin-bottom: 16px;
    }
    .single-post-card__title {
        font-size: clamp(1.5rem, 4vw, 2.2rem);
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 24px;
    }
    .single-post-card__content {
        font-size: 1rem;
        color: #444;
        line-height: 1.8;
    }
    .single-post-card__content p {
        margin-bottom: 1.2em;
    }
</style>

<div class="single-wrapper">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <?php
    $post_type = get_post_type();
    ?>

    <?php if ($post_type === 'meni') : ?>

        <!-- ── Detaljna stranica jela ── -->

        <?php if (has_post_thumbnail()) : ?>
            <div class="single-hero fade-up">
                <?php the_post_thumbnail('large'); ?>
                <div class="single-hero__overlay"></div>
            </div>
        <?php else : ?>
            <div class="single-hero">
                <div class="single-hero__placeholder">🍽️</div>
            </div>
        <?php endif; ?>

        <div class="single-content">

            <a href="<?php echo esc_url(get_post_type_archive_link('meni')); ?>" class="single-back fade-up">
                Nazad na jelovnik
            </a>

            <?php
            $cena       = get_post_meta(get_the_ID(), '_meni_cena', true);
            $dostupnost = get_post_meta(get_the_ID(), '_meni_dostupnost', true);
            $alergeni   = get_post_meta(get_the_ID(), '_meni_alergeni', true);
            $taksoni    = get_the_terms(get_the_ID(), 'vrsta_jela');
            $dijeta     = get_the_terms(get_the_ID(), 'dijetetske_opcije');

            $badge_class = $dostupnost === 'nedostupno' ? 'badge--nedostupno'
                         : ($dostupnost === 'sezonsko'  ? 'badge--sezonsko' : 'badge--dostupnost');
            $badge_label = $dostupnost === 'nedostupno' ? 'Nedostupno'
                         : ($dostupnost === 'sezonsko'  ? 'Sezonsko' : 'Dostupno');
            ?>

            <div class="single-info-card fade-up fade-up-2">

                <div class="single-info-card__top">
                    <h1 class="single-info-card__title"><?php the_title(); ?></h1>
                    <?php if ($cena) : ?>
                        <span class="single-info-card__price"><?php echo esc_html($cena); ?> RSD</span>
                    <?php endif; ?>
                </div>

                <!-- Bedževi -->
                <div class="single-badges">
                    <span class="badge <?php echo esc_attr($badge_class); ?>">
                        <?php echo esc_html($badge_label); ?>
                    </span>
                    <?php if ($taksoni && !is_wp_error($taksoni)) : ?>
                        <?php foreach ($taksoni as $term) : ?>
                            <a href="<?php echo esc_url(get_term_link($term)); ?>" class="badge badge--takson">
                                <?php echo esc_html($term->name); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if ($dijeta && !is_wp_error($dijeta)) : ?>
                        <?php foreach ($dijeta as $term) : ?>
                            <a href="<?php echo esc_url(get_term_link($term)); ?>" class="badge badge--takson">
                                🌿 <?php echo esc_html($term->name); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <hr class="single-divider">

                <!-- Opis jela -->
                <?php if (get_the_content()) : ?>
                    <p class="single-description fade-up fade-up-3">
                        <?php the_content(); ?>
                    </p>
                    <hr class="single-divider">
                <?php endif; ?>

                <!-- Detalji: alergeni itd. -->
                <div class="single-details fade-up fade-up-4">
                    <?php if ($alergeni) :
                        $alergeni_str = is_array($alergeni) ? implode(', ', $alergeni) : $alergeni;
                    ?>
                        <div class="single-detail-item">
                            <div class="single-detail-item__label">Alergeni</div>
                            <div class="single-detail-item__value"><?php echo esc_html($alergeni_str); ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($cena) : ?>
                        <div class="single-detail-item">
                            <div class="single-detail-item__label">Cena</div>
                            <div class="single-detail-item__value"><?php echo esc_html($cena); ?> RSD</div>
                        </div>
                    <?php endif; ?>
                    <div class="single-detail-item">
                        <div class="single-detail-item__label">Dostupnost</div>
                        <div class="single-detail-item__value"><?php echo esc_html($badge_label); ?></div>
                    </div>
                </div>

            </div>
        </div>

    <?php elseif ($post_type === 'review') : ?>

        <!-- ── Detaljna stranica recenzije ── -->
        <div class="single-content">

            <a href="<?php echo esc_url(get_post_type_archive_link('review')); ?>" class="single-back fade-up">
                Nazad na recenzije
            </a>

            <?php $sterne = get_post_meta(get_the_ID(), '_review_sterne', true); ?>

            <div class="single-review-card fade-up fade-up-2">
                <div class="single-review-card__stars">
                    <?php echo str_repeat('★', intval($sterne)) . str_repeat('☆', 5 - intval($sterne)); ?>
                </div>
                <h1 class="single-review-card__title"><?php the_title(); ?></h1>
                <div class="single-review-card__content"><?php the_content(); ?></div>
            </div>

        </div>

    <?php else : ?>

        <!-- ── Standardni blog post ── -->

        <?php if (has_post_thumbnail()) : ?>
            <div class="single-hero fade-up">
                <?php the_post_thumbnail('large'); ?>
                <div class="single-hero__overlay"></div>
            </div>
        <?php endif; ?>

        <div class="single-content">

            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="single-back fade-up">
                Nazad na blog
            </a>

            <div class="single-post-card fade-up fade-up-2">
                <div class="single-post-card__meta">
                    <?php echo get_the_date(); ?> · <?php the_author(); ?>
                </div>
                <h1 class="single-post-card__title"><?php the_title(); ?></h1>
                <div class="single-post-card__content"><?php the_content(); ?></div>
            </div>

        </div>

    <?php endif; ?>

<?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>