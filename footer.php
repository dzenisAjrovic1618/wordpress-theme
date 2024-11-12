<footer style="background-color: <?php echo get_theme_mod('footer_background_color', '#333333'); ?>;">
        <?php if (get_theme_mod('footer_logo')) : ?>
            <div class="footer-logo">
                <img src="<?php echo esc_url(get_theme_mod('footer_logo')); ?>" alt="Footer Logo">
            </div>
        <?php endif; ?>

        <p><?php echo esc_html(get_theme_mod('footer_text', '© 2024 Your Restaurant. All rights reserved.')); ?></p>

        <?php if (get_theme_mod('footer_facebook_link')) : ?>
            <p><a href="<?php echo esc_url(get_theme_mod('footer_facebook_link')); ?>" target="_blank">
                <?php _e('Follow us on Facebook', 'restaurant-theme'); ?>
            </a></p>
        <?php endif; ?>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>
