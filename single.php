<?php get_header(); ?>

<?php the_title(); ?>

<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <div class="entry-meta">
                        <span>Published on: <?php echo get_the_date(); ?></span>
                        <span>By: <?php the_author(); ?></span>
                    </div>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>

            <?php
            // Kommentarbereich
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile;
    else :
        echo '<p>No posts found.</p>';
    endif;
    ?>
</main>
<style>
    #main-naviation{
        margin-bottom:50px;
    }
</style>

<?php get_sidebar(); ?>
<?php get_footer(); ?>
