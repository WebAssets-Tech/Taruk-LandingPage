<?php
/**
 * Kashmir Photo Gallery Section
 *
 * 100% Native, Plugin-Free WordPress Component.
 * Interactive category filters, high-res photography, and lightbox zoom
 * dynamically queried from 'tour_gallery' CPT & 'gallery_category' taxonomy with graceful fallback.
 *
 * @package WebAssets_Taruk_Travels
 */

$brand_name   = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain  = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_number = function_exists('webassets_get_phone_digits') ? webassets_get_phone_digits($phone_plain) : preg_replace('/[^0-9]/', '', $phone_plain);
$theme_uri    = get_template_directory_uri();

$gallery_fallback = [
    [
        'title'    => 'Dal Lake Heritage Houseboats at Sunset',
        'location' => 'Dal Lake, Srinagar',
        'category' => 'houseboat',
        'image'    => $theme_uri . '/assets/img/gallery/1.jpg',
    ],
    [
        'title'    => 'Apharwat Peak Snow Slopes & Ski Trails',
        'location' => 'Gulmarg (Phase 2), 3,980m',
        'category' => 'snow',
        'image'    => $theme_uri . '/assets/img/gallery/2.jpg',
    ],
    [
        'title'    => 'Crystal Clear Waters of Lidder River',
        'location' => 'Betaab Valley, Pahalgam',
        'category' => 'landscape',
        'image'    => $theme_uri . '/assets/img/gallery/3.jpg',
    ],
    [
        'title'    => 'Thajiwas Glacier & Alpine Pine Valleys',
        'location' => 'Sonamarg Golden Meadow',
        'category' => 'offbeat',
        'image'    => $theme_uri . '/assets/img/gallery/4.jpg',
    ],
    [
        'title'    => 'Rolling Green Velvet Pastures & Waterfalls',
        'location' => 'Doodhpathri Valley',
        'category' => 'landscape',
        'image'    => $theme_uri . '/assets/img/gallery/5.jpg',
    ],
    [
        'title'    => 'Habba Khatoon Pyramid Mountain Peak',
        'location' => 'Gurez Valley, Northern Border',
        'category' => 'offbeat',
        'image'    => $theme_uri . '/assets/img/gallery/6.jpg',
    ],
    [
        'title'    => 'Gondola Cable Car Floating Over Snowy Pines',
        'location' => 'Gulmarg Gondola Terminal',
        'category' => 'snow',
        'image'    => $theme_uri . '/assets/img/destinations/gulmarg.jpg',
    ],
    [
        'title'    => 'Romantic Morning Shikara Cruise in Water Lilies',
        'location' => 'Nigeen Lake & Dal Lake',
        'category' => 'honeymoon',
        'image'    => $theme_uri . '/assets/img/destinations/srinagar.jpg',
    ],
];

// Query Dynamic Tour Gallery CPT
$gallery_query = new WP_Query([
    'post_type'      => 'tour_gallery',
    'post_status'    => 'publish',
    'posts_per_page' => 16,
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
]);

$gallery_items = [];
if ($gallery_query->have_posts()) {
    while ($gallery_query->have_posts()) {
        $gallery_query->the_post();
        $p_id = get_the_ID();
        $img  = get_post_meta($p_id, '_gallery_img_url', true);
        if (empty($img) && has_post_thumbnail($p_id)) {
            $img = get_the_post_thumbnail_url($p_id, 'large');
        }
        if (empty($img)) {
            $img = $theme_uri . '/assets/img/gallery/1.jpg';
        }

        // Fetch dynamic category slugs from gallery_category taxonomy
        $assigned_terms = wp_get_post_terms($p_id, 'gallery_category', ['fields' => 'slugs']);
        $cat_meta       = get_post_meta($p_id, '_gallery_category', true);
        if (!empty($assigned_terms) && !is_wp_error($assigned_terms)) {
            $category_slugs = implode(' ', $assigned_terms);
        } else {
            $category_slugs = $cat_meta ?: 'landscape';
        }

        $gallery_items[] = [
            'title'    => get_the_title(),
            'location' => get_post_meta($p_id, '_gallery_location', true) ?: 'Kashmir Valley',
            'category' => $category_slugs,
            'image'    => function_exists('webassets_normalize_url') ? webassets_normalize_url($img) : $img,
        ];
    }
    wp_reset_postdata();
}

if (empty($gallery_items)) {
    $gallery_items = $gallery_fallback;
}

// Fetch dynamic gallery categories for tabs
$gallery_categories = get_terms([
    'taxonomy'   => 'gallery_category',
    'hide_empty' => false,
    'orderby'    => 'term_id',
    'order'      => 'ASC',
]);

$gallery_wa_text = 'Hi ' . $brand_name . '! I am viewing the Kashmir photo gallery on your website. I want to plan a trip covering these stunning locations.';
$gallery_wa_url  = 'https://wa.me/' . $phone_number . '?text=' . rawurlencode($gallery_wa_text);
?>

<section class="kht-section kht-gallery-section" id="gallery">
    <div class="container">

        <!-- Section Header -->
        <div class="kht-section-header-block" style="text-align: center; max-width: 820px; margin: 0 auto 40px auto;">
            <span class="kht-tag-pill gold">
                <i class="fa-solid fa-camera-retro"></i> <?php esc_html_e('Visual Memories of Paradise', 'webassets'); ?>
            </span>
            <h2 class="kht-section-heading">
                <?php echo wp_kses_post(get_theme_mod('gallery_heading', 'Real Traveler Moments: <span class="gradient-teal">Kashmir Photo Gallery</span>')); ?>
            </h2>
            <p class="kht-section-lead">
                <?php echo esc_html(get_theme_mod('gallery_lead', 'From peaceful sunrise Shikara rides on Dal Lake to the snow peaks of Gulmarg Apharwat, witness real moments captured during Taruk Travels private Kashmir tours.')); ?>
            </p>
        </div>

        <!-- Filter Category Tabs (Dynamic WordPress Taxonomy) -->
        <div class="kht-gallery-filter-tabs">
            <button type="button" class="kht-gallery-tab active" data-filter="all">
                <i class="fa-solid fa-border-all"></i> <?php esc_html_e('All Photos', 'webassets'); ?>
            </button>
            <?php if (!empty($gallery_categories) && !is_wp_error($gallery_categories)) : ?>
                <?php foreach ($gallery_categories as $gcat) : 
                    $cat_icon = function_exists('webassets_get_gallery_category_icon') 
                        ? webassets_get_gallery_category_icon($gcat->slug, $gcat->name) 
                        : 'fa-solid fa-camera';
                ?>
                    <button type="button" class="kht-gallery-tab" data-filter="<?php echo esc_attr($gcat->slug); ?>">
                        <i class="<?php echo esc_attr($cat_icon); ?>"></i> <?php echo esc_html($gcat->name); ?>
                    </button>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Fallback categories if taxonomy terms not yet configured -->
                <button type="button" class="kht-gallery-tab" data-filter="landscape">
                    <i class="fa-solid fa-mountain-sun"></i> <?php esc_html_e('Alpine Landscapes', 'webassets'); ?>
                </button>
                <button type="button" class="kht-gallery-tab" data-filter="snow">
                    <i class="fa-solid fa-snowflake"></i> <?php esc_html_e('Winter Snow & Skiing', 'webassets'); ?>
                </button>
                <button type="button" class="kht-gallery-tab" data-filter="houseboat">
                    <i class="fa-solid fa-sailboat"></i> <?php esc_html_e('Dal Lake & Houseboats', 'webassets'); ?>
                </button>
                <button type="button" class="kht-gallery-tab" data-filter="honeymoon">
                    <i class="fa-solid fa-heart"></i> <?php esc_html_e('Honeymoon Moments', 'webassets'); ?>
                </button>
                <button type="button" class="kht-gallery-tab" data-filter="offbeat">
                    <i class="fa-solid fa-compass"></i> <?php esc_html_e('Offbeat & Valleys', 'webassets'); ?>
                </button>
            <?php endif; ?>
        </div>

        <!-- Gallery Swiper Carousel -->
        <div class="kht-gallery-slider-wrap position-relative">
            <div class="swiper kht-gallery-slider">
                <div class="swiper-wrapper">
                    <?php foreach ($gallery_items as $gitem) : ?>
                        <div class="swiper-slide kht-gallery-slide" data-category="<?php echo esc_attr($gitem['category']); ?>">
                            <div class="kht-gallery-card">
                                
                                <img src="<?php echo esc_url($gitem['image']); ?>" alt="<?php echo esc_attr($gitem['title']); ?>" loading="lazy">
                                
                                <!-- Lightbox Zoom Link -->
                                <a href="<?php echo esc_url($gitem['image']); ?>" class="kht-gallery-zoom-btn popup-gallery-link" title="<?php echo esc_attr($gitem['title'] . ' — ' . $gitem['location']); ?>" aria-label="<?php esc_attr_e('View larger photo', 'webassets'); ?>">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </a>

                                <div class="kht-gallery-overlay">
                                    <span class="kht-gallery-loc-pill">
                                        <i class="fa-solid fa-location-dot"></i> <?php echo esc_html($gitem['location']); ?>
                                    </span>
                                    <h3 class="kht-gallery-title"><?php echo esc_html($gitem['title']); ?></h3>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Carousel Navigation Arrows -->
            <button type="button" class="kht-gallery-arrow kht-gallery-prev" aria-label="<?php esc_attr_e('Previous Photos', 'webassets'); ?>">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="kht-gallery-arrow kht-gallery-next" aria-label="<?php esc_attr_e('Next Photos', 'webassets'); ?>">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <!-- Carousel Pagination Dots -->
            <div class="swiper-pagination kht-gallery-pagination"></div>
        </div>

        <!-- Gallery Bottom Mini Callout -->
        <div class="kht-gallery-action-banner">
            <div class="row align-items-center g-3">
                <div class="col-lg-8 text-lg-start text-center">
                    <h4><i class="fa-solid fa-sparkles text-warning me-2"></i><?php esc_html_e('Inspired by These Real Kashmir Landscapes?', 'webassets'); ?></h4>
                    <p class="mb-0 text-muted"><?php esc_html_e('Every single spot shown above is covered in our custom tour packages with verified heated stays and private cabs.', 'webassets'); ?></p>
                </div>
                <div class="col-lg-4 text-lg-end text-center">
                    <a href="<?php echo esc_url($gallery_wa_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-warning rounded-pill px-4 py-2 fw-bold me-2">
                        <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Chat on WhatsApp', 'webassets'); ?>
                    </a>
                    <button type="button" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-bold" data-toggle="modal" data-target="#popup" data-bs-toggle="modal" data-bs-target="#popup">
                        <i class="fa-solid fa-calendar-check"></i> <?php esc_html_e('Get Quote', 'webassets'); ?>
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>
