<?php
/**
 * Visual Day-by-Day Vacation Timeline (Phase 3 Master Blueprint)
 *
 * 100% Native, Plugin-Free WordPress Component.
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
        'day'       => 'Day 01',
        'title'     => 'Arrival in Srinagar • Luxury Houseboat & Sunset Shikara Ride',
        'icon'      => 'fa-solid fa-sailboat',
        'tag'       => 'Dal Lake Serenity',
        'desc'      => 'Warm greeting by your private Srinagar driver right outside the terminal. Transfer to your luxury cedarwood houseboat moored on Dal or Nigeen Lake. Sip freshly brewed Kashmiri Kahwa on the sun deck, then embark on a private 1-hour sunset Shikara cruise gliding past Char Chinar, floating flower markets, and Nehru Park.',
        'stay'      => 'Luxury Cedarwood Houseboat (Traditional Bukhari / Heating Included)',
        'meals'     => 'Dinner Included',
    ],
    [
        'day'       => 'Day 02',
        'title'     => 'Srinagar to Gulmarg • Gondola Cable Car to Apharwat (14,000 ft)',
        'icon'      => 'fa-solid fa-cable-car',
        'tag'       => 'High-Altitude Snow Paradise',
        'desc'      => 'Morning scenic drive through pine-fringed Himalayan foothills to Gulmarg ("Meadow of Flowers"). Board the world-renowned Gulmarg Gondola Phase 1 (Kongdoori) and Phase 2 (Apharwat Peak at 14,000 ft). Marvel at breathtaking panoramic snowscapes, try skiing, snowboarding, or snowmobile rides on powdery alpine slopes.',
        'stay'      => '4-Star Mountain Resort in Gulmarg (Guaranteed Central Heating)',
        'meals'     => 'Breakfast & Dinner Included',
    ],
    [
        'day'       => 'Day 03',
        'title'     => 'Gulmarg to Pahalgam • Saffron Fields of Pampore & Apple Orchards',
        'icon'      => 'fa-solid fa-tree',
        'tag'       => 'Valley of Shepherds',
        'desc'      => 'Descend from Gulmarg toward the enchanting valley of Pahalgam. En-route stop at the historic saffron fields of Pampore to learn about authentic saffron harvesting, visit the 9th-century Awantipora temple ruins, and pass through fragrant apple and walnut orchards along the roaring Lidder River.',
        'stay'      => 'Riverside Boutique Hotel in Pahalgam',
        'meals'     => 'Breakfast & Dinner Included',
    ],
    [
        'day'       => 'Day 04',
        'title'     => 'Pahalgam Valley Exploration • Betaab Valley, Aru & Chandanwari',
        'icon'      => 'fa-solid fa-mountain-sun',
        'tag'       => 'Scenic Alpine Wonderlands',
        'desc'      => 'Full-day excursion through the crown jewels of Pahalgam: the lush green meadows of Betaab Valley (named after the Bollywood classic), the pristine high-altitude village of Aru Valley, and the snowy riverbanks of Chandanwari (the holy Amarnath Yatra base camp). Evening riverside stroll and trout dining.',
        'stay'      => 'Riverside Boutique Hotel in Pahalgam',
        'meals'     => 'Breakfast & Dinner Included',
    ],
    [
        'day'       => 'Day 05',
        'title'     => 'Pahalgam to Srinagar • Royal Mughal Gardens & Pari Mahal Sunset',
        'icon'      => 'fa-solid fa-monument',
        'tag'       => 'Mughal Imperial Heritage',
        'desc'      => 'Leisurely return drive to Srinagar. Embark on a guided heritage tour of the terraced Mughal Gardens: Nishat Bagh ("Garden of Bliss") and Shalimar Bagh ("Abode of Love") with centuries-old Chinar trees. Ascend to Pari Mahal for a panoramic sunset over Dal Lake, followed by shopping for certified Pashmina shawls, saffron, and walnut wood crafts.',
        'stay'      => 'Srinagar Premium Boutique Hotel',
        'meals'     => 'Breakfast & Dinner Included',
    ],
    [
        'day'       => 'Day 06',
        'title'     => 'Traditional Kashmiri Breakfast & Relaxed Airport Drop-off',
        'icon'      => 'fa-solid fa-plane-departure',
        'tag'       => 'Cherished Farewell',
        'desc'      => 'Savor a final lakeside breakfast featuring traditional Kashmiri breads (Girda & Lavasa), hot Kahwa, and eggs. Your dedicated driver assists with luggage and ensures a punctual, stress-free transfer to Srinagar Airport for your journey home with unforgettable memories.',
        'stay'      => 'Journey Concludes with Lifelong Memories',
        'meals'     => 'Breakfast Included',
    ],
];
?>

<section class="kht-section kht-itinerary-section" id="itinerary">
    <div class="container">

        <div style="text-align: center; max-width: 820px; margin: 0 auto 50px auto;">
            <span class="kht-tag-pill gold">
                <i class="fa-solid fa-route"></i> <?php esc_html_e('Authentic 6-Day Circuit', 'webassets'); ?>
            </span>
            <h2 class="kht-section-heading">
                <?php echo wp_kses_post(get_theme_mod('itinerary_heading', 'Visual Day-by-Day <span class="gradient-teal">Kashmir Vacation Timeline</span>')); ?>
            </h2>
            <p class="kht-section-lead">
                <?php echo esc_html(get_theme_mod('itinerary_lead', 'Experience exactly how your Kashmir holiday unfolds — from airport greeting to alpine gondola peaks, peaceful Dal Lake houseboats, and scenic riverside valleys.')); ?>
            </p>
        </div>

        <div class="kht-itinerary-timeline">
            <?php foreach ($itinerary_days as $idx => $d) : ?>
                <div class="kht-itinerary-card">
                    <div class="kht-itinerary-badge-col">
                        <span class="kht-itinerary-day-num"><?php echo esc_html($d['day']); ?></span>
                        <div class="kht-itinerary-icon-wrap">
                            <i class="<?php echo esc_attr($d['icon']); ?>"></i>
                        </div>
                    </div>

                    <div class="kht-itinerary-content-col">
                        <div class="kht-itinerary-header">
                            <div>
                                <span class="kht-itinerary-tag"><?php echo esc_html($d['tag']); ?></span>
                                <h3 class="kht-itinerary-title"><?php echo esc_html($d['title']); ?></h3>
                            </div>
                        </div>

                        <p class="kht-itinerary-desc"><?php echo esc_html($d['desc']); ?></p>

                        <div class="kht-itinerary-meta-strip">
                            <span><i class="fa-solid fa-bed text-warning"></i> <strong>Stay:</strong> <?php echo esc_html($d['stay']); ?></span>
                            <span><i class="fa-solid fa-utensils text-success"></i> <strong>Meals:</strong> <?php echo esc_html($d['meals']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Customization Banner -->
        <div class="kht-itinerary-custom-banner">
            <div class="kht-itinerary-custom-text">
                <h4><i class="fa-solid fa-wand-magic-sparkles"></i> Need to Customize This Itinerary?</h4>
                <p>Want to add Sonamarg Glacier, Doodhpathri, or change duration to 4 Nights or 8 Nights? Every itinerary is 100% tailor-made for your specific dates, family pace, and budget.</p>
            </div>
            <div class="kht-itinerary-custom-actions">
                <a href="<?php echo esc_url($itinerary_wa_url); ?>" target="_blank" rel="noopener noreferrer" class="kht-btn-grand-wa" style="padding: 13px 26px !important; font-size: 14px !important;">
                    <i class="fa-brands fa-whatsapp"></i> Customize on WhatsApp
                </a>
                <button type="button"
                        class="kht-btn-grand-gold"
                        style="padding: 13px 26px !important; font-size: 14px !important;"
                        data-toggle="modal"
                        data-target="#popup"
                        data-bs-toggle="modal"
                        data-bs-target="#popup">
                    <i class="fa-solid fa-file-pdf"></i> Get PDF Itinerary
                </button>
            </div>
        </div>

    </div>
</section>
