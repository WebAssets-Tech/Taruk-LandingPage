<?php
/**
 * Google Reviews Showcase Section (Swiper Slider Edition)
 *
 * Replaces static testimonial grid with interactive Swiper slider
 * matching the Taruk-Travels "What Travelers Say on Google" design.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('taruk_get_google_reviews')) {
    return;
}

$is_enabled = get_theme_mod('google_reviews_enabled', true);
if (!$is_enabled) {
    return;
}

$reviews_data = taruk_get_google_reviews();
$sec_title    = get_theme_mod('google_reviews_title', __('What Travelers Say on Google', 'webassets'));
$sec_subtitle = get_theme_mod('google_reviews_subtitle', __('Authentic 5-star reviews from verified travelers who explored Kashmir with Taruk Travels.', 'webassets'));
$rating_score = !empty($reviews_data['rating']) ? $reviews_data['rating'] : '5.0';
$total_count  = !empty($reviews_data['total_reviews']) ? $reviews_data['total_reviews'] : '120+ reviews';
$raw_reviews  = !empty($reviews_data['reviews']) ? $reviews_data['reviews'] : [];

// If fewer than 6 reviews, duplicate so Swiper loop has enough slides for 3 slidesPerView
$display_reviews = $raw_reviews;
if (count($display_reviews) > 0 && count($display_reviews) < 6) {
    $display_reviews = array_merge($display_reviews, $display_reviews);
}
?>

<!-- START GOOGLE REVIEWS SECTION -->
<section id="reviews" class="trk-google-reviews-section section-padding py-5">
    <div class="container py-2">

        <!-- Header Row: Title, Trust Badge & Controls -->
        <div class="row mb-4 align-items-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="trk-google-badge mb-3">
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                    </svg>
                    <span class="small fw-bold text-dark"><?php esc_html_e('Verified Google Business Rating', 'webassets'); ?></span>
                </div>
                <h2 class="display-6 fw-bold text-dark mb-2"><?php echo esc_html($sec_title); ?></h2>
                <p class="text-muted mb-0"><?php echo esc_html($sec_subtitle); ?></p>
            </div>

            <!-- Aggregate Score Widget & Slider Arrows -->
            <div class="col-lg-6 col-md-6 col-12 mt-4 mt-lg-0 text-lg-end d-flex flex-wrap align-items-center justify-content-lg-end gap-3 trk-header-controls">
                <div class="trk-score-widget text-start">
                    <div class="fs-1 fw-bold text-dark lh-1"><?php echo esc_html($rating_score); ?></div>
                    <div>
                        <div class="text-warning small mb-1">
                            <?php for ($i = 0; $i < 5; $i++) : ?>
                                <i class="fa fa-star" style="color:#F59E0B;"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="small text-muted d-block"><?php echo esc_html($total_count); ?></span>
                    </div>
                    <?php if (!empty($reviews_data['maps_url'])) : ?>
                        <a href="<?php echo esc_url($reviews_data['maps_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm rounded-pill fw-semibold ms-2">
                            <?php esc_html_e('Google Profile', 'webassets'); ?> <i class="fa fa-external-link ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Prev / Next Slider Navigation Arrows -->
                <div class="d-flex gap-2 trk-arrows-wrap">
                    <button type="button" class="gr_arrow_prev" aria-label="<?php esc_attr_e('Previous Reviews', 'webassets'); ?>">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="gr_arrow_next" aria-label="<?php esc_attr_e('Next Reviews', 'webassets'); ?>">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Reviews Swiper Slider -->
        <?php if (!empty($display_reviews)) : ?>
        <div class="position-relative">
            <div class="swiper trk-google-reviews-slider py-3">
                <div class="swiper-wrapper">
                    <?php foreach ($display_reviews as $rev) : ?>
                        <div class="swiper-slide h-auto">
                            <div class="trk-review-card h-100">

                                <!-- Card Top: Rating Stars + Google Icon -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="text-warning small">
                                        <?php for ($s = 0; $s < ($rev['rating'] ?? 5); $s++) : ?>
                                            <i class="fa fa-star" style="color:#F59E0B;"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                    </svg>
                                </div>

                                <!-- Review Body -->
                                <p class="text-muted small lh-base mb-4 flex-grow-1 trk-review-text">
                                    “<?php echo esc_html(wp_trim_words($rev['text'], 36)); ?>”
                                </p>

                                <!-- Author Row -->
                                <div class="d-flex align-items-center gap-3 pt-3 border-top mt-auto trk-author-row">
                                    <div class="trk-review-user-icon" aria-hidden="true">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 class="mb-0 fw-bold text-dark text-truncate trk-review-author"><?php echo esc_html($rev['author_name']); ?></h6>
                                        <span class="small text-muted text-truncate d-block trk-review-loc"><?php echo esc_html($rev['relative_time_description']); ?></span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pagination Dots -->
            <div class="gr_pagination text-center mt-3"></div>
        </div>
        <?php endif; ?>

    </div>
</section>
<!-- END GOOGLE REVIEWS SECTION -->
