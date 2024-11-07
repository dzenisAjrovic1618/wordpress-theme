<?php
get_header(); // Header
?>

<div class="content">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="post-meta">
                    <span><?php the_time('F j, Y'); ?></span> | 
                    <span><?php the_author(); ?></span>
                </div>
                <div class="post-content">
                    <?php the_excerpt(); // Auszug anzeigen ?>
                </div>
            </article>
        <?php endwhile; ?>
        
        <div class="pagination">
            <?php the_posts_pagination(); // Pagination ?>
        </div>
    <?php else : ?>
        <p>No posts found.</p>
    <?php endif; ?>
</div>

<?php
get_sidebar(); // Sidebar
get_footer(); // Footer 
