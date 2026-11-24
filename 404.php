<?php
/**
 * 404 Not Found Template
 *
 * @package WebAssets_Taruk_Travels
 */

get_header(); ?>

<main style="padding: 100px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 72px; font-weight: 800; color: #015F69; margin-bottom: 10px;">404</h1>
        <h2 class="mb-3"><?php esc_html_e('Page Not Found', 'webassets'); ?></h2>
        <p class="text-muted mb-4"><?php esc_html_e('The page you are looking for may have moved or no longer exists.', 'webassets'); ?></p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="kht-btn-grand-gold" style="display:inline-flex;">
            <i class="fa-solid fa-house"></i> <?php esc_html_e('Return to Homepage', 'webassets'); ?>
        </a>
    </div>
</main>

<?php get_footer(); ?>
