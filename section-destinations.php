<?php
/**
 * Iconic Kashmir Destinations Section
 *
 * 100% Native, Plugin-Free WordPress Component.
 * Displays all major Kashmir destinations dynamically queried from 'destinations' CPT
 * with full WordPress admin management and seamless fallback.
 *
 * @package WebAssets_Taruk_Travels
 */

$brand_name   = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain  = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_number = function_exists('webassets_get_phone_digits') ? webassets_get_phone_digits($phone_plain) : preg_replace('/[^0-9]/', '', $phone_plain);
$theme_uri    = get_template_directory_uri();

// Fallback Destinations Database with verified distances, altitudes, and highlights
$destinations_fallback = [
    [
        'title'    => 'Gulmarg',
        'tag'      => 'Skiing & Snow Resort',
        'altitude' => '2,650m',
        'distance' => '51 km from SXR',
        'trips'    => '18 Curated Trips',
        'desc'     => 'Phase 1 & 2 Gondola rides to Apharwat Peak, world-class snow skiing, and snowmobiling on alpine slopes.',
        'img'      => $theme_uri . '/assets/img/destinations/gulmarg.jpg',
    ],
    [
        'title'    => 'Pahalgam',
        'tag'      => 'Valley of Shepherds',
        'altitude' => '2,130m',
        'distance' => '90 km from SXR',
        'trips'    => '16 Curated Trips',
        'desc'     => 'Scenic Betaab Valley, Aru wildlife sanctuary, Baisaran "Mini Switzerland" and trout fishing by Lidder River.',
        'img'      => $theme_uri . '/assets/img/destinations/pahalgam.jpg',
    ],
    [
        'title'    => 'Sonamarg',
        'tag'      => 'Meadow of Gold',
        'altitude' => '2,740m',
        'distance' => '80 km from SXR',
        'trips'    => '14 Curated Trips',
        'desc'     => 'Majestic Thajiwas Glacier treks, Zero Point snow adventures, Sindh River rapids and gateway to Ladakh.',
        'img'      => $theme_uri . '/assets/img/destinations/sonamarg.jpg',
    ],
    [
        'title'    => 'Srinagar',
        'tag'      => 'Heart of Kashmir',
        'altitude' => '1,585m',
        'distance' => '12 km from SXR',
        'trips'    => '22 Curated Trips',
        'desc'     => 'Heated Dal Lake houseboats, sunrise Shikara cruises, Nishat & Shalimar Mughal gardens and Old City bazaars.',
        'img'      => $theme_uri . '/assets/img/destinations/srinagar.jpg',
    ],
    [
        'title'    => 'Gurez Valley',
        'tag'      => 'Offbeat Frontier',
        'altitude' => '2,400m',
        'distance' => '125 km from SXR',
        'trips'    => '8 Curated Trips',
        'desc'     => 'Pyramid-shaped Habba Khatoon peak, crystal Kishanganga River, Dawar village and untouched border serenity.',
        'img'      => $theme_uri . '/assets/img/destinations/gurez-valley.jpg',
    ],
    [
        'title'    => 'Doodhpathri',
        'tag'      => 'Meadow of Milk',
        'altitude' => '2,730m',
        'distance' => '42 km from SXR',
        'trips'    => '10 Curated Trips',
        'desc'     => 'Velvety rolling green meadows, gushing Shaliganga cascades, fragrant deodar pines and peaceful picnics.',
        'img'      => $theme_uri . '/assets/img/destinations/doodhpathri.jpg',
    ],
    [
        'title'    => 'Leh-Ladakh',
        'tag'      => 'Land of High Passes',
        'altitude' => '3,500m',
        'distance' => '420 km from SXR',
        'trips'    => '12 Curated Trips',
        'desc'     => 'Azure Pangong Tso Lake, dramatic Nubra Valley sand dunes, Khardung La pass and historic Buddhist monasteries.',
        'img'      => $theme_uri . '/assets/img/destinations/leh-ladakh.jpg',
    ],
    [
        'title'    => 'Yusmarg',
        'tag'      => 'Meadow of Jesus',
        'altitude' => '2,396m',
        'distance' => '47 km from SXR',
        'trips'    => '6 Curated Trips',
        'desc'     => 'Quiet alpine paradise surrounded by Pir Panjal peaks, frozen Nilnag mountain lake and soothing pine forest trails.',
        'img'      => $theme_uri . '/assets/img/destinations/yusmarg.jpg',
    ],
];

// Query Dynamic Destinations CPT
$dest_query = new WP_Query([
    'post_type'      => 'destinations',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
]);

$dest_items = [];
if ($dest_query->have_posts()) {
    while ($dest_query->have_posts()) {
        $dest_query->the_post();
        $p_id = get_the_ID();
        $img = get_post_meta($p_id, '_destination_img_url', true);
        if (empty($img) && has_post_thumbnail($p_id)) {
            $img = get_the_post_thumbnail_url($p_id, 'large');
        }
        if (empty($img)) {
            $slug = get_post_field('post_name', $p_id);
            $img = $theme_uri . '/assets/img/destinations/' . $slug . '.jpg';
        }
        $dest_items[] = [
            'title'    => get_the_title(),
            'tag'      => get_post_meta($p_id, '_destination_tag', true) ?: 'Scenic Alpine Valley',
            'altitude' => get_post_meta($p_id, '_destination_altitude', true) ?: '2,500m',
            'distance' => get_post_meta($p_id, '_destination_distance', true) ?: '50 km from SXR',
            'trips'    => get_post_meta($p_id, '_destination_trips', true) ?: '10+ Curated Trips',
            'desc'     => wp_strip_all_tags(get_the_content() ?: get_the_excerpt()),
            'img'      => function_exists('webassets_normalize_url') ? webassets_normalize_url($img) : $img,
        ];
    }
    wp_reset_postdata();
}

if (empty($dest_items)) {
    $dest_items = $destinations_fallback;
}
?>

<section class="kht-section kht-destinations-section" id="destinations">
    <div class="container">

        <!-- Section Header -->
        <div class="kht-section-header-block" style="text-align: center; max-width: 820px; margin: 0 auto 45px auto;">
            <span class="kht-tag-pill gold">
                <i class="fa-solid fa-compass"></i> <?php esc_html_e('Famous Valleys & Destinations', 'webassets'); ?>
            </span>
            <h2 class="kht-section-heading">
                <?php echo wp_kses_post(get_theme_mod('destinations_heading', 'Iconic Kashmir Destinations: <span class="gradient-teal">Where Do You Want to Journey?</span>')); ?>
            </h2>
            <p class="kht-section-lead">
                <?php echo esc_html(get_theme_mod('destinations_lead', 'From world-famous gondola rides in Gulmarg to serene cedar houseboats on Dal Lake and untouched meadows in Gurez — explore Kashmir with experienced local drivers and private heated cabs.')); ?>
            </p>
        </div>

        <!-- 8 Destinations Grid (Dynamic CPT Query) -->
        <div class="row g-4 kht-destinations-grid">
            <?php foreach ($dest_items as $dest) :
                $wa_dest_text = 'Hi ' . $brand_name . '! I am interested in visiting ' . $dest['title'] . ' (' . $dest['tag'] . '). Please share best package rates and itinerary options.';
                $wa_dest_url  = 'https://wa.me/' . $phone_number . '?text=' . rawurlencode($wa_dest_text);
            ?>
                <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                    <div class="kht-dest-card">
                        
                        <!-- Destination Media Frame -->
                        <div class="kht-dest-card-media">
                            <img src="<?php echo esc_url($dest['img']); ?>" alt="<?php echo esc_attr($dest['title'] . ' — ' . $dest['tag']); ?>" loading="lazy">
                            <div class="kht-dest-card-scrim"></div>
                            
                            <!-- Badges -->
                            <div class="kht-dest-badges-top">
                                <span class="kht-dest-dist-badge">
                                    <i class="fa-solid fa-route"></i> <?php echo esc_html($dest['distance']); ?>
                                </span>
                                <span class="kht-dest-alt-badge">
                                    <i class="fa-solid fa-mountain"></i> <?php echo esc_html($dest['altitude']); ?>
                                </span>
                            </div>

                            <div class="kht-dest-trips-chip">
                                <i class="fa-solid fa-fire"></i> <?php echo esc_html($dest['trips']); ?>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="kht-dest-card-body">
                            <div class="kht-dest-tagline"><?php echo esc_html($dest['tag']); ?></div>
                            <h3 class="kht-dest-title"><?php echo esc_html($dest['title']); ?></h3>
                            <p class="kht-dest-desc"><?php echo esc_html($dest['desc']); ?></p>

                            <!-- Card Quick Actions -->
                            <div class="kht-dest-actions">
                                <a href="<?php echo esc_url($wa_dest_url); ?>" target="_blank" rel="noopener noreferrer" class="kht-btn-dest-wa" title="<?php esc_attr_e('Inquire on WhatsApp', 'webassets'); ?>">
                                    <i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span>
                                </a>
                                <button type="button"
                                        class="kht-btn-dest-plan"
                                        data-toggle="modal"
                                        data-target="#popup"
                                        data-bs-toggle="modal"
                                        data-bs-target="#popup"
                                        title="<?php esc_attr_e('Plan Trip', 'webassets'); ?>">
                                    <i class="fa-solid fa-calendar-check"></i> <span>Plan Trip</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- SEO Keyword Themes Pill Cloud -->
        <div class="kht-dest-keywords-wrap">
            <div class="kht-dest-keywords-header">
                <h5><i class="fa-solid fa-hashtag text-warning me-2"></i><?php esc_html_e('Popular Kashmir Themes & Curated Searches', 'webassets'); ?></h5>
                <span class="small text-muted"><?php esc_html_e('Quick Inspiration for Custom Itineraries', 'webassets'); ?></span>
            </div>
            <div class="kht-cloud-pills-wrap">
                <?php
                $keywords_query = new WP_Query([
                    'post_type'      => 'KeywordsPosts',
                    'post_status'    => 'publish',
                    'posts_per_page' => 16,
                ]);
                if ($keywords_query->have_posts()) :
                    while ($keywords_query->have_posts()) :
                        $keywords_query->the_post();
                        ?>
                        <span class="kht-cloud-chip">
                            <i class="fa-solid fa-hashtag"></i>
                            <?php the_title(); ?>
                            <i class="fa-solid fa-arrow-up-right-from-square arrow"></i>
                        </span>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>

    </div>
</section>
