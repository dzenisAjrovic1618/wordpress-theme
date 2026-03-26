<?php get_header(); ?>

<?php
$archive_bg     = get_theme_mod('header_background_color', '#264653');
$archive_fg     = get_theme_mod('header_text_color', '#ffffff');
$font_family    = get_theme_mod('site_font_family', 'Raleway');
?>

<style>
    :root {
        --brand:      <?php echo esc_attr($archive_bg); ?>;
        --brand-text: <?php echo esc_attr($archive_fg); ?>;
        --font:       '<?php echo esc_attr($font_family); ?>', sans-serif;
        --gold:       #e8c97e;
        --bg:         #faf7f2;
        --card-bg:    #ffffff;
        --radius:     12px;
        --shadow:     0 4px 24px rgba(0,0,0,0.08);
    }

    .archive-wrapper {
        font-family: var(--font);
        background: var(--bg);
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* ── Baner ── */
    .archive-banner {
        background: var(--brand);
        color: var(--brand-text);
        text-align: center;
        padding: 72px 20px 56px;
        position: relative;
        overflow: hidden;
    }
    .archive-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 40px,
            rgba(255,255,255,0.03) 40px,
            rgba(255,255,255,0.03) 80px
        );
    }
    .archive-banner h1 {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 700;
        letter-spacing: 0.04em;
        margin: 0 0 12px;
        position: relative;
    }
    .archive-banner h1 span {
        color: var(--gold);
    }
    .archive-banner p {
        font-size: 1.1rem;
        opacity: 0.8;
        margin: 0;
        position: relative;
    }

    /* ── Filter taksonomije ── */
    .archive-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        padding: 36px 20px 8px;
        max-width: 900px;
        margin: 0 auto;
    }
    .filter-btn {
        background: var(--card-bg);
        border: 2px solid var(--brand);
        color: var(--brand);
        padding: 8px 20px;
        border-radius: 50px;
        font-family: var(--font);
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .filter-btn:hover,
    .filter-btn.active {
        background: var(--brand);
        color: var(--brand-text);
    }

    /* ── Mreža kartica ── */
    .archive-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 28px;
        max-width: 1200px;
        margin: 40px auto 0;
        padding: 0 24px;
    }

    /* ── Kartica ── */
    .meni-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s, box-shadow 0.25s;
        text-decoration: none;
        color: inherit;
    }
    .meni-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 36px rgba(0,0,0,0.13);
    }
    .meni-card__image {
        width: 100%;
        aspect-ratio: 4/3;
        object-fit: cover;
        display: block;
    }
    .meni-card__image-placeholder {
        width: 100%;
        aspect-ratio: 4/3;
        background: linear-gradient(135deg, var(--brand) 0%, #1a3040 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }
    .meni-card__body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .meni-card__title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }
    .meni-card__excerpt {
        font-size: 0.9rem;
        color: #666;
        margin: 0;
        line-height: 1.5;
        flex: 1;
    }
    .meni-card__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 12px;
    }
    .meni-card__price {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--brand);
    }
    .meni-card__badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 50px;
        background: #eef7f0;
        color: #2e7d4f;
    }
    .meni-card__badge--nedostupno {
        background: #fdecea;
        color: #c0392b;
    }
    .meni-card__badge--sezonsko {
        background: #fff8e1;
        color: #b7860b;
    }

    /* ── Kartica recenzije ── */
    .review-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 28px;
        border-left: 4px solid var(--gold);
    }
    .review-card__stars {
        color: var(--gold);
        font-size: 1.3rem;
        margin-bottom: 10px;
    }
    .review-card__title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 10px;
    }
    .review-card__content {
        font-size: 0.9rem;
        color: #555;
        line-height: 1.6;
    }

    /* ── Nema rezultata ── */
    .archive-empty {
        text-align: center;
        padding: 80px 20px;
        color: #999;
        font-size: 1.1rem;
    }

    /* ── Paginacija ── */
    .archive-pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 60px;
        padding: 0 20px;
    }
    .archive-pagination .page-numbers {
        background: var(--card-bg);
        border: 2px solid var(--brand);
        color: var(--brand);
        padding: 10px 18px;
        border-radius: 8px;
        font-family: var(--font);
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .archive-pagination .page-numbers.current,
    .archive-pagination .page-numbers:hover {
        background: var(--brand);
        color: var(--brand-text);
    }
</style>

<div class="archive-wrapper">

    <?php if ( is_post_type_archive('meni') ) : ?>

        <!-- ── Arhiv menija ── -->
        <div class="archive-banner">
            <h1>Naša <span>Karta</span></h1>
            <p>Svježe, ukusno i s ljubavlju pripremljeno</p>
        </div>

        <?php
        // Filter taksonomije: Vrsta jela
        $terms = get_terms(array('taxonomy' => 'vrsta_jela', 'hide_empty' => true));
        if ($terms && !is_wp_error($terms)) :
            $current_term = get_queried_object();
        ?>
        <nav class="archive-filter">
            <a href="<?php echo esc_url(get_post_type_archive_link('meni')); ?>"
               class="filter-btn <?php echo !is_tax() ? 'active' : ''; ?>">
                Sve
            </a>
            <?php foreach ($terms as $term) : ?>
                <a href="<?php echo esc_url(get_term_link($term)); ?>"
                   class="filter-btn <?php echo (is_tax() && $current_term->term_id === $term->term_id) ? 'active' : ''; ?>">
                    <?php echo esc_html($term->name); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>

        <div class="archive-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post();
                $cena        = get_post_meta(get_the_ID(), '_meni_cena', true);
                $dostupnost  = get_post_meta(get_the_ID(), '_meni_dostupnost', true);
                $badge_class = $dostupnost === 'nedostupno' ? 'meni-card__badge--nedostupno'
                             : ($dostupnost === 'sezonsko'  ? 'meni-card__badge--sezonsko' : '');
                $badge_label = $dostupnost === 'nedostupno' ? 'Nedostupno'
                             : ($dostupnost === 'sezonsko'  ? 'Sezonsko' : 'Dostupno');
            ?>
                <a href="<?php the_permalink(); ?>" class="meni-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium', array('class' => 'meni-card__image')); ?>
                    <?php else : ?>
                        <div class="meni-card__image-placeholder">🍽️</div>
                    <?php endif; ?>

                    <div class="meni-card__body">
                        <h2 class="meni-card__title"><?php the_title(); ?></h2>
                        <?php if (has_excerpt()) : ?>
                            <p class="meni-card__excerpt"><?php the_excerpt(); ?></p>
                        <?php endif; ?>
                        <div class="meni-card__footer">
                            <?php if ($cena) : ?>
                                <span class="meni-card__price"><?php echo esc_html($cena); ?> RSD</span>
                            <?php endif; ?>
                            <span class="meni-card__badge <?php echo esc_attr($badge_class); ?>">
                                <?php echo esc_html($badge_label); ?>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endwhile;
            else : ?>
                <p class="archive-empty">Nema dostupnih jela.</p>
            <?php endif; ?>
        </div>

    <?php elseif ( is_post_type_archive('review') ) : ?>

        <!-- ── Arhiv recenzija ── -->
        <div class="archive-banner">
            <h1>Šta kažu naši <span>gosti</span></h1>
            <p>Iskrene recenzije naših zadovoljnih gostiju</p>
        </div>

        <div class="archive-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post();
                $sterne = get_post_meta(get_the_ID(), '_review_sterne', true);
            ?>
                <div class="review-card">
                    <div class="review-card__stars">
                        <?php echo str_repeat('★', intval($sterne)) . str_repeat('☆', 5 - intval($sterne)); ?>
                    </div>
                    <h2 class="review-card__title"><?php the_title(); ?></h2>
                    <div class="review-card__content"><?php the_content(); ?></div>
                </div>
            <?php endwhile;
            else : ?>
                <p class="archive-empty">Nema recenzija.</p>
            <?php endif; ?>
        </div>

    <?php else : ?>

        <!-- ── Standardni blog arhiv ── -->
        <div class="archive-banner">
            <h1><?php the_archive_title(); ?></h1>
        </div>

        <div class="archive-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="meni-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium', array('class' => 'meni-card__image')); ?>
                    <?php else : ?>
                        <div class="meni-card__image-placeholder">📝</div>
                    <?php endif; ?>
                    <div class="meni-card__body">
                        <h2 class="meni-card__title"><?php the_title(); ?></h2>
                        <p class="meni-card__excerpt"><?php the_excerpt(); ?></p>
                    </div>
                </a>
            <?php endwhile;
            else : ?>
                <p class="archive-empty">Nema objava.</p>
            <?php endif; ?>
        </div>

    <?php endif; ?>

    <!-- ── Paginacija ── -->
    <div class="archive-pagination">
        <?php echo paginate_links(array('type' => 'list')); ?>
    </div>

</div>

<?php get_footer(); ?>