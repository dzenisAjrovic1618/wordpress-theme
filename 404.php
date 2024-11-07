<?php
// 404.php - Template for displaying 404 Not Found page
get_header(); // Include the WordPress header
?>

<div class="error-404 not-found" style="text-align: center; padding: 50px;">
    <h1 style="font-size: 3em; color: #333;">Page Not Found</h1>
    <p style="font-size: 1.2em; color: #666;">Sorry, but the page you were looking for could not be found.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" style="display: inline-block; padding: 10px 20px; background-color: #0073aa; color: #fff; text-decoration: none; border-radius: 5px; margin-top: 20px;">
        Back to Home
    </a>
</div>

<?php
get_footer(); // Include the WordPress footer
?>
