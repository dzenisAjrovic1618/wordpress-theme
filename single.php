<?php
get_header();
?>

<main id="main-content">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('restaurant-post'); ?>>
                <header class="post-header">
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    <div class="post-meta">
                        <span class="post-date"><?php echo get_the_date(); ?></span>
                        <span class="post-author"><?php echo __('By', 'textdomain'); ?> <?php the_author(); ?></span>
                    </div>
                </header>

                <div class="post-thumbnail">
                    <?php if (has_post_thumbnail()) {
                        the_post_thumbnail('large');
                    } ?>
                </div>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <footer class="post-footer">
                    <div class="post-categories">
                        <?php _e('Categories:', 'textdomain'); ?> <?php the_category(', '); ?>
                    </div>
                    <div class="post-tags">
                        <?php the_tags(__('Tags: ', 'textdomain'), ', '); ?>
                    </div>
                </footer>
            </article>

            <nav class="post-navigation">
                <div class="nav-previous"><?php previous_post_link('%link', __('&laquo; Previous Post', 'textdomain')); ?></div>
                <div class="nav-next"><?php next_post_link('%link', __('Next Post &raquo;', 'textdomain')); ?></div>
            </nav>

            <?php if (comments_open() || get_comments_number()) :
                comments_template();
            endif; ?>
            
        <?php endwhile; else : ?>
            <p><?php _e('Sorry, no posts found.', 'textdomain'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php
get_sidebar();
get_footer();
?>
