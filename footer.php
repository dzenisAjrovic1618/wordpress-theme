<?php
/**
 * Footer template
 */
?>
<footer id="colophon">
    <div class="site-info">
        <p><?php echo esc_html(get_theme_mod('footer_text', '© ' . date('Y') . ' Vaš restoran. Sva prava zadržana.')); ?></p>
    </div>
</footer>

<style>
    footer {
        background-color: <?php echo esc_attr(get_theme_mod('footer_background_color', '#333333')); ?>;
        color: <?php echo esc_attr(get_theme_mod('footer_text_color', '#ffffff')); ?>;
        padding: 20px 0;
        text-align: center;
    }
</style>

<?php wp_footer(); ?>
</body>
</html>