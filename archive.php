<?php get_header(); ?>

<main id="main-content" class="content">
    <header>
        <h1>Archiv: <?php the_archive_title(); ?></h1>
    </header>
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post(); ?>
            <article class="post">
                <header>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                </header>
                <div class="entry-summary">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile;
    else :
        echo '<p>No posts found</p>';
    endif;
    ?>
</main>

<?php get_footer(); ?>
