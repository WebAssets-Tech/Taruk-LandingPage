<?php
/**
 * 6-Day Day-by-Day Kashmir Tour Itinerary (Single Row Editorial Layout)
 *
 * Each day is presented in a full-width horizontal row with authentic
 * destination imagery on the left and rich travel details on the right.
 *
 * @package WebAssets_Taruk_Travels
 */

$brand_name   = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain  = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_number = function_exists('webassets_get_phone_digits') ? webassets_get_phone_digits($phone_plain) : preg_replace('/[^0-9]/', '', $phone_plain);

$itinerary_wa_text = 'Hi ' . $brand_name . '! I am viewing the 6-Day Kashmir Vacation Itinerary on your website. I want to customize this circuit for my upcoming trip.';
$itinerary_wa_url  = 'https://wa.me/' . $phone_number . '?text=' . rawurlencode($itinerary_wa_text);

$itinerary_days = [
    [
        'day'   => 'Day 01',
        'title' => 'Arrival in Srinagar • Luxury Houseboat & Sunset Shikara Ride',
        'icon'  => 'fa-solid fa-sailboat',
        'tag'   => 'Dal Lake Serenity',
        'img'   => get_template_directory_uri() . '/assets/img/destinations/srinagar.jpg',
        'desc'  => 'Warm greeting by your private driver outside Srinagar Airport terminal. Transfer to your luxury cedarwood houseboat moored on tranquil Dal or Nigeen Lake. Sip freshly brewed Kashmiri Kahwa on the sun deck, then embark on a private sunset Shikara cruise past Char Chinar, floating flower gardens, and Nehru Park.',
        'stay'  => 'Luxury Cedarwood Houseboat (Traditional Bukhari / Heating Included)',
        'meals' => 'Dinner Included',
    ],
    [
        'day'   => 'Day 02',
        'title' => 'Srinagar to Gulmarg • Gondola Cable Car to Apharwat (14,000 ft)',
        'icon'  => 'fa-solid fa-cable-car',
        'tag'   => 'Alpine Snow Paradise',
        'img'   => get_template_directory_uri() . '/assets/img/destinations/gulmarg.jpg',
        'desc'  => 'Morning scenic drive through pine-fringed Himalayan foothills to Gulmarg. Board the world-famous Gulmarg Gondola Phase 1 (Kongdoori) and Phase 2 (Apharwat Peak at 14,000 ft). Marvel at breathtaking panoramic snowscapes, try skiing, snowboarding, or snowmobile rides on powdery alpine slopes.',
        'stay'  => '4-Star Mountain Resort in Gulmarg (Guaranteed Central Heating)',
        'meals' => 'Breakfast & Dinner Included',
    ],
    [
        'day'   => 'Day 03',
        'title' => 'Gulmarg to Pahalgam • Saffron Fields of Pampore & Apple Orchards',
        'icon'  => 'fa-solid fa-tree',
        'tag'   => 'Valley of Shepherds',
        'img'   => get_template_directory_uri() . '/assets/img/destinations/pahalgam.jpg',
        'desc'  => 'Descend from Gulmarg toward the enchanting valley of Pahalgam. En-route stop at the historic saffron fields of Pampore to experience authentic saffron harvesting, visit 9th-century Awantipora temple ruins, and drive through fragrant apple and walnut orchards alongside the roaring Lidder River.',
        'stay'  => 'Riverside Boutique Hotel in Pahalgam',
        'meals' => 'Breakfast & Dinner Included',
    ],
    [
        'day'   => 'Day 04',
        'title' => 'Pahalgam Valley Exploration • Betaab Valley, Aru & Chandanwari',
        'icon'  => 'fa-solid fa-mountain-sun',
        'tag'   => 'Scenic Alpine Wonderlands',
        'img'   => get_template_directory_uri() . '/assets/img/destinations/sonamarg.jpg',
        'desc'  => 'Full-day excursion through the crown jewels of Pahalgam: the lush green meadows of Betaab Valley, the pristine high-altitude village of Aru Valley, and the snowy riverbanks of Chandanwari (the holy Amarnath Yatra base camp). Evening riverside stroll and fresh trout dining.',
        'stay'  => 'Riverside Boutique Hotel in Pahalgam',
        'meals' => 'Breakfast & Dinner Included',
    ],
    [
        'day'   => 'Day 05',
        'title' => 'Pahalgam to Srinagar • Royal Mughal Gardens & Pari Mahal Sunset',
        'icon'  => 'fa-solid fa-monument',
        'tag'   => 'Mughal Imperial Heritage',
        'img'   => get_template_directory_uri() . '/assets/img/destinations/doodhpathri.jpg',
        'desc'  => 'Leisurely return drive to Srinagar. Guided heritage tour of terraced Mughal Gardens: Nishat Bagh ("Garden of Bliss") and Shalimar Bagh ("Abode of Love") with centuries-old Chinar trees. Ascend to Pari Mahal for panoramic sunset over Dal Lake, followed by shopping for certified Pashmina and walnut wood crafts.',
        'stay'  => 'Srinagar Premium Boutique Hotel',
        'meals' => 'Breakfast & Dinner Included',
    ],
    [
        'day'   => 'Day 06',
        'title' => 'Traditional Kashmiri Breakfast & Relaxed Airport Drop-off',
        'icon'  => 'fa-solid fa-plane-departure',
        'tag'   => 'Cherished Farewell',
        'img'   => get_template_directory_uri() . '/assets/img/destinations/yusmarg.jpg',
        'desc'  => 'Savor a final lakeside breakfast featuring traditional Kashmiri breads (Girda & Lavasa), hot Kahwa, and eggs. Your dedicated driver assists with luggage and ensures a punctual, stress-free transfer to Srinagar Airport for your journey home with unforgettable memories.',
        'stay'  => 'Journey Concludes with Lifelong Memories',
        'meals' => 'Breakfast Included',
    ],
];
?>

<!-- =====================================================================
     DAY-BY-DAY ITINERARY MASTER CIRCUIT (SINGLE ROWS FORMAT)
     ===================================================================== -->
<section class="kht-section kht-experience-hub-section" id="itinerary">
    <!-- Anchor preservation for direct links -->
    <span id="inclusions" class="kht-anchor-offset"></span>

    <div class="container">

        <!-- Unified Section Header -->
        <div class="kht-hub-header">
            <span class="kht-tag-pill gold">
                <i class="fa-solid fa-route"></i> <?php esc_html_e('Handcrafted Kashmir Experience', 'webassets'); ?>
            </span>
            <h2 class="kht-section-heading">
                Authentic 6-Day <span class="gradient-teal">Day-by-Day Itinerary</span>
            </h2>
            <p class="kht-section-lead">
                Explore Kashmir at the perfect pace. Each day is meticulously planned with native chauffeurs, heated mountain stays, and private Shikara sunsets.
            </p>
        </div>

        <!-- Single Rows Day-Wise Itinerary Format (Image on Left, Content on Right) -->
        <div class="kht-itinerary-rows-list">
            <?php foreach ($itinerary_days as $idx => $d) : ?>
                <article class="kht-itinerary-row-card">
                    <!-- Left Side: Experience Image -->
                    <div class="kht-itinerary-row-media">
                        <img src="<?php echo esc_url($d['img']); ?>" alt="<?php echo esc_attr($d['title']); ?>" loading="lazy">
                        <div class="kht-itinerary-day-badge">
                            <span class="day-num"><?php echo esc_html($d['day']); ?></span>
                        </div>
                    </div>

                    <!-- Right Side: Itinerary Editorial Content -->
                    <div class="kht-itinerary-row-content">
                        <div class="kht-itinerary-row-head">
                            <div class="kht-itinerary-row-tag-line">
                                <span class="kht-itinerary-row-tag">
                                    <i class="<?php echo esc_attr($d['icon']); ?>"></i> <?php echo esc_html($d['tag']); ?>
                                </span>
                            </div>
                            <h3 class="kht-itinerary-row-title"><?php echo esc_html($d['title']); ?></h3>
                        </div>

                        <p class="kht-itinerary-row-desc"><?php echo esc_html($d['desc']); ?></p>

                        <div class="kht-itinerary-row-meta">
                            <div class="meta-item">
                                <i class="fa-solid fa-bed text-warning"></i>
                                <span><strong>Stay:</strong> <?php echo esc_html($d['stay']); ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="fa-solid fa-utensils text-success"></i>
                                <span><strong>Meals:</strong> <?php echo esc_html($d['meals']); ?></span>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Customization Bar -->
        <div class="kht-itinerary-custom-banner">
            <div class="kht-itinerary-custom-text">
                <h4><i class="fa-solid fa-wand-magic-sparkles"></i> <?php esc_html_e('Need to Customize This Tour Plan?', 'webassets'); ?></h4>
                <p><?php esc_html_e('Want 4 Nights or 8 Nights, or wish to add Sonamarg Glacier & Doodhpathri? Every Kashmir itinerary is 100% tailor-made for your specific dates, travel pace, and budget.', 'webassets'); ?></p>
            </div>
            <div class="kht-itinerary-custom-actions">
                <a href="<?php echo esc_url($itinerary_wa_url); ?>" target="_blank" rel="noopener noreferrer" class="kht-btn-grand-wa">
                    <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Customize on WhatsApp', 'webassets'); ?>
                </a>
                <button type="button"
                        class="kht-btn-grand-gold"
                        data-toggle="modal"
                        data-target="#popup"
                        data-bs-toggle="modal"
                        data-bs-target="#popup">
                    <i class="fa-solid fa-file-pdf"></i> <?php esc_html_e('Get PDF Itinerary', 'webassets'); ?>
                </button>
            </div>
        </div>

    </div>
</section>
