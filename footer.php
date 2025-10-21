</main>
<!-- End Main Content Area -->

<!-- Site Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <p>
                    &copy; <?php echo date('Y'); ?> 
                    <a href="<?php echo esc_url(home_url('/')); ?>" style="color: #ecf0f1; text-decoration: none;">
                        <?php bloginfo('name'); ?>
                    </a>
                    | כל הזכויות שמורות
                </p>
                <p style="margin-top: 10px; font-size: 0.9rem; opacity: 0.8;">
                    <?php 
                    // Display site description if it exists
                    $description = get_bloginfo('description', 'display');
                    if ($description) {
                        echo esc_html($description);
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>