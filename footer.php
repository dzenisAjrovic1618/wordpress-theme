<?php
/**
 * Footer template
 */
?>
<footer id="colophon">
    <div class="site-info">
        <p>&copy; <?php echo date('Y'); ?> - The Gourmet Table</p>
    </div>
    <div class="">
        
    </div>
</footer>
<style>
    footer {
    background-color: <?php echo esc_attr(get_theme_mod('footer_background_color', '#333')); ?>;
    padding:20px;
    color: <?php echo esc_attr(get_theme_mod('footer_text_color', '#fff')); ?>;
    }

    footer p {
        padding:0px;
        margin:0px;
        text-align: center;
    }
</style>
<?php wp_footer(); ?>
</body>
</html>
