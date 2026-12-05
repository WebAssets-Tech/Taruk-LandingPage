<?php
/**
 * WebAssets Homepage & Global Customizer Settings
 *
 * Gives the Site Administrator full control over every landing page section,
 * header ribbon, footer text, popup offer modal, and tracking codes via
 * Appearance -> Customize — zero hardcoded copy or magic page IDs.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_homepage_customize_register($wp_customize) {

    // Helper closure for adding text/textarea/url controls cleanly
    $add_field = function ($id, $label, $section, $default = '', $type = 'text', $sanitize = 'sanitize_text_field') use ($wp_customize) {
        $wp_customize->add_setting($id, [
            'default'           => $default,
            'sanitize_callback' => $sanitize,
        ]);
        $wp_customize->add_control($id, [
            'label'   => __($label, 'webassets'),
            'section' => $section,
            'type'    => $type,
        ]);
    };

    // Helper closure for adding image upload controls cleanly
    $add_image = function ($id, $label, $section, $default = '') use ($wp_customize) {
        $wp_customize->add_setting($id, [
            'default'           => $default,
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $id, [
            'label'    => __($label, 'webassets'),
            'section'  => $section,
            'settings' => $id,
        ]));
    };

    /* ---------------------------------------------------------------------
     * 0. BRANDING & HEADER RIBBON
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_header_section', [
        'title'    => __('Header & Top Ribbon', 'webassets'),
        'priority' => 31,
    ]);

    $add_field('brand_name', 'Brand Name', 'webassets_header_section', 'Taruk Travels');
    $add_field('brand_tagline', 'Brand Subtitle / Tagline', 'webassets_header_section', 'BEST KASHMIR TOUR PLANNER');
    $add_field('ribbon_live_badge', 'Top Ribbon Left Badge', 'webassets_header_section', 'Live from Srinagar');
    $add_field('ribbon_cert_text', 'Top Ribbon Certification', 'webassets_header_section', 'J&K Tourism Certified Host');
    $add_field('ribbon_center_note', 'Top Ribbon Center Privilege Note', 'webassets_header_section', 'Direct Local Operator: Heated Houseboats & Private Cab Included');
    $add_field('ribbon_hours_text', 'Support Hours Text', 'webassets_header_section', '24/7 On-Ground Support');
    $add_field('header_cta_text', 'Header CTA Button Text', 'webassets_header_section', 'Get Quote');

    /* ---------------------------------------------------------------------
     * 1. HERO ATELIER SECTION
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_hero_section', [
        'title'    => __('Hero Section', 'webassets'),
        'priority' => 32,
    ]);

    $wp_customize->add_setting('hero_bg_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_bg_image', [
        'label'    => __('Hero Background Image', 'webassets'),
        'section'  => 'webassets_hero_section',
        'settings' => 'hero_bg_image',
    ]));

    $add_field('hero_crest_accent', 'Crest Badge Accent', 'webassets_hero_section', '100% Native Srinagar Tour Operator');
    $add_field('hero_price_tag', 'Crest Starting Price Tag', 'webassets_hero_section', 'From ₹5,999/- Direct Local Pricing');
    $add_field('hero_title_line1', 'Main Headline (Line 1)', 'webassets_hero_section', 'Handcrafted Kashmir Holidays,');
    $add_field('hero_title_line2', 'Main Headline (Gold Italic Line 2)', 'webassets_hero_section', 'Crafted Beyond the Ordinary');
    $add_field(
        'hero_subtitle',
        'Hero Subheadline',
        'webassets_hero_section',
        'Private Kashmir holiday packages, heated cedar houseboats on tranquil Dal Lake, handpicked boutique mountain resorts & experienced local drivers. Zero middleman markups.',
        'textarea',
        'sanitize_textarea_field'
    );

    // 4 Hero Experience Chips
    $default_chips = [
        1 => 'Romantic Honeymoon Packages',
        2 => 'Private Family Retreats',
        3 => 'Gulmarg Snow & Gondola',
        4 => 'Nigeen Heritage Houseboats',
    ];
    foreach ($default_chips as $idx => $chip_default) {
        $add_field("hero_chip_{$idx}", "Experience Chip {$idx}", 'webassets_hero_section', $chip_default);
    }

    $add_field('hero_call_cta', 'Primary Call CTA Label', 'webassets_hero_section', 'Speak With Destination Specialist');
    $add_field('hero_wa_cta', 'WhatsApp CTA Label', 'webassets_hero_section', 'Chat On WhatsApp (Replies in 5 mins)');
    $add_field('planner_title', 'Trip Planner Form Heading', 'webassets_hero_section', 'Design Your Tailored Kashmir Itinerary');
    $add_field(
        'planner_subtitle',
        'Trip Planner Form Subtitle',
        'webassets_hero_section',
        'Tell us your preferred dates & style — receive a transparent itinerary with verified properties within 15 minutes.',
        'textarea',
        'sanitize_textarea_field'
    );
    $add_field('planner_badge', 'Trip Planner Right Badge', 'webassets_hero_section', 'Best Direct Rate Guarantee');

    /* ---------------------------------------------------------------------
     * 2. FOUR PILLARS SECTION
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_pillars_section', [
        'title'    => __('Four Pillars Section', 'webassets'),
        'priority' => 33,
    ]);

    $default_pillars = [
        1 => ['100% Customized For You', 'Every stop, hotel standard, and meal plan is built around your individual dates and pace.', 'fa-solid fa-compass-drafting'],
        2 => ['Private Dedicated Cabs', 'Dedicated high-altitude mountain drivers throughout your stay. Never pooled or rushed.', 'fa-solid fa-car-side'],
        3 => ['Personally Verified Stays', 'Central heating, electric blankets, and spotless hygiene pre-checked by our Srinagar crew.', 'fa-solid fa-hotel'],
        4 => ['Direct Operator Rates', 'You book directly with Srinagar locals. Save up to 25% compared to online aggregators.', 'fa-solid fa-shield-halved'],
    ];

    foreach ($default_pillars as $p => $data) {
        $add_field("pillar_{$p}_title", "Pillar {$p} Title", 'webassets_pillars_section', $data[0]);
        $add_field("pillar_{$p}_desc", "Pillar {$p} Description", 'webassets_pillars_section', $data[1], 'textarea', 'sanitize_textarea_field');
        $add_field("pillar_{$p}_icon", "Pillar {$p} FontAwesome Icon Class", 'webassets_pillars_section', $data[2]);
    }

    /* ---------------------------------------------------------------------
     * 3. PACKAGES SECTION HEADER
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_packages_section', [
        'title'    => __('Packages Section', 'webassets'),
        'priority' => 34,
    ]);

    $add_field('packages_badge', 'Section Pill Badge', 'webassets_packages_section', 'The Paradise Collection');
    $add_field('packages_heading', 'Section Heading', 'webassets_packages_section', 'Janat e Kashmir <span class="gradient-teal">Tour Packages</span>', 'text', 'wp_kses_post');
    $add_field(
        'packages_lead',
        'Section Subtitle',
        'webassets_packages_section',
        'Transparent daily schedules, luxury alpine stays, private mountain vehicles, and immersive local insights curated by native hosts.',
        'textarea',
        'sanitize_textarea_field'
    );

    /* ---------------------------------------------------------------------
     * 3.5. STAYS & FLEET QUALITY PROOF SECTION
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_proof_section', [
        'title'    => __('Stays & Fleet Quality Proof', 'webassets'),
        'priority' => 34,
    ]);

    $add_field('proof_heading', 'Section Heading', 'webassets_proof_section', 'Verified On-Ground Assets: <span class="gradient-teal">Fleet, Houseboats & Resorts</span>', 'text', 'wp_kses_post');
    $add_field('proof_lead', 'Section Subtitle', 'webassets_proof_section', 'We do not outsource your trip to random brokers. Taruk Travels operates dedicated heated vehicles, personally verified houseboats, and handpicked boutique resorts.', 'textarea', 'sanitize_textarea_field');

    // Tab 1: Fleet
    $add_image('proof_fleet_img', 'Fleet Photo', 'webassets_proof_section', '');
    $add_field('proof_fleet_badge', 'Fleet Badge Text', 'webassets_proof_section', '100% Commercial Tourist Permit');
    $add_field('proof_fleet_tag', 'Fleet Mini Tag', 'webassets_proof_section', 'WINTER EQUIPPED & HEATED');
    $add_field('proof_fleet_title', 'Fleet Heading', 'webassets_proof_section', 'Self-Owned & Sanitized High-Altitude Vehicles');
    $add_field('proof_fleet_desc', 'Fleet Description', 'webassets_proof_section', 'Navigating Kashmir\'s steep mountain passes requires experienced native drivers and reliable machines. Our fleet comprises Toyota Innova Crystas, Maruti Ertigas, and Force Tempo Travellers, maintained to the highest safety and hygiene standards.', 'textarea', 'sanitize_textarea_field');
    
    $fleet_specs_def = [
        1 => ['Cabin Heating', 'Active climate heating during winter chill', 'fa-solid fa-temperature-arrow-up'],
        2 => ['Experienced Local Drivers', '10+ yrs snow & high-altitude experience', 'fa-solid fa-user-shield'],
        3 => ['All-Inclusive Fuel', 'Tolls, driver DA, and parking 100% covered', 'fa-solid fa-gas-pump'],
        4 => ['Private & Dedicated', 'Never pooled or shared with strangers', 'fa-solid fa-lock'],
    ];
    for ($f = 1; $f <= 4; $f++) {
        $add_field("proof_fleet_spec_{$f}_title", "Fleet Spec {$f} Title", 'webassets_proof_section', $fleet_specs_def[$f][0]);
        $add_field("proof_fleet_spec_{$f}_desc", "Fleet Spec {$f} Description", 'webassets_proof_section', $fleet_specs_def[$f][1]);
        $add_field("proof_fleet_spec_{$f}_icon", "Fleet Spec {$f} Icon Class", 'webassets_proof_section', $fleet_specs_def[$f][2]);
    }

    // Tab 2: Houseboats
    $add_image('proof_houseboat_img', 'Houseboat Photo', 'webassets_proof_section', '');
    $add_field('proof_houseboat_badge', 'Houseboat Badge Text', 'webassets_proof_section', 'Handcrafted Fragrant Cedarwood');
    $add_field('proof_houseboat_tag', 'Houseboat Mini Tag', 'webassets_proof_section', 'TRADITIONAL BUKHARI HEATING');
    $add_field('proof_houseboat_title', 'Houseboat Heading', 'webassets_proof_section', 'Luxury Dal & Nigeen Lake Heritage Houseboats');
    $add_field('proof_houseboat_desc', 'Houseboat Description', 'webassets_proof_section', 'No trip to Kashmir is complete without staying in a traditional Kashmiri houseboat. Our handpicked houseboats on beautiful Dal and Nigeen Lakes feature handcrafted wood carvings, chandeliers, attached bathrooms, and private sun decks overlooking the water.', 'textarea', 'sanitize_textarea_field');
    
    $hb_specs_def = [
        1 => ['Authentic Bukhari', 'Traditional woodstove heating & electric blankets', 'fa-solid fa-fire-burner'],
        2 => ['Running Hot Water', 'Guaranteed 24/7 hot water supply', 'fa-solid fa-shower'],
        3 => ['Private Shikara Access', 'Dedicated round-the-clock crossing transfers', 'fa-solid fa-sailboat'],
        4 => ['Personal Butler Care', 'Freshly brewed Kahwa and homemade dining', 'fa-solid fa-mug-hot'],
    ];
    for ($h = 1; $h <= 4; $h++) {
        $add_field("proof_houseboat_spec_{$h}_title", "Houseboat Spec {$h} Title", 'webassets_proof_section', $hb_specs_def[$h][0]);
        $add_field("proof_houseboat_spec_{$h}_desc", "Houseboat Spec {$h} Description", 'webassets_proof_section', $hb_specs_def[$h][1]);
        $add_field("proof_houseboat_spec_{$h}_icon", "Houseboat Spec {$h} Icon Class", 'webassets_proof_section', $hb_specs_def[$h][2]);
    }

    // Tab 3: Resorts
    $add_image('proof_resorts_img', 'Resorts Photo', 'webassets_proof_section', '');
    $add_field('proof_resorts_badge', 'Resorts Badge Text', 'webassets_proof_section', '4-Star Mountain Category');
    $add_field('proof_resorts_tag', 'Resorts Mini Tag', 'webassets_proof_section', 'PERSONALLY INSPECTED ROOMS');
    $add_field('proof_resorts_title', 'Resorts Heading', 'webassets_proof_section', 'Handpicked 4-Star Valley & Mountain Resorts');
    $add_field('proof_resorts_desc', 'Resorts Description', 'webassets_proof_section', 'We personally visit and verify every partner property in Gulmarg, Pahalgam, Sonamarg, and Srinagar. We inspect bed linen, heating systems, and bathroom sanitation before placing any guest.', 'textarea', 'sanitize_textarea_field');
    
    $res_specs_def = [
        1 => ['Guaranteed Heating', 'Radiators, blowers & dual electric blankets', 'fa-solid fa-temperature-high'],
        2 => ['Lavish Buffet Dining', 'Hygienic multi-cuisine breakfast & dinner', 'fa-solid fa-utensils'],
        3 => ['Scenic Valley Views', 'Balconies facing pine forests and snow peaks', 'fa-solid fa-mountain'],
        4 => ['High-Speed Wi-Fi', 'Reliable connectivity throughout your stay', 'fa-solid fa-wifi'],
    ];
    for ($r = 1; $r <= 4; $r++) {
        $add_field("proof_resorts_spec_{$r}_title", "Resorts Spec {$r} Title", 'webassets_proof_section', $res_specs_def[$r][0]);
        $add_field("proof_resorts_spec_{$r}_desc", "Resorts Spec {$r} Description", 'webassets_proof_section', $res_specs_def[$r][1]);
        $add_field("proof_resorts_spec_{$r}_icon", "Resorts Spec {$r} Icon Class", 'webassets_proof_section', $res_specs_def[$r][2]);
    }

    /* ---------------------------------------------------------------------
     * 4. WHY CHOOSE US (NATIVE ADVANTAGE)
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_why_us_section', [
        'title'    => __('Why Choose Us Section', 'webassets'),
        'priority' => 35,
    ]);

    $add_field('why_us_badge', 'Section Badge', 'webassets_why_us_section', 'The Taruk Travels Standard');
    $add_field('why_us_heading', 'Section Heading', 'webassets_why_us_section', 'Why Independent Travellers <span>Choose Local Operators</span>', 'text', 'wp_kses_post');
    $add_field(
        'why_us_desc',
        'Description',
        'webassets_why_us_section',
        'When you book through generic online aggregators, your trip is sold down a chain of 2-3 commission agents. With Taruk Travels, you communicate directly with our local Srinagar team who personally organize your private cab, room heating, and sightseeing logistics.',
        'textarea',
        'sanitize_textarea_field'
    );
    $add_field('why_us_point_1', 'Comparison Point 1', 'webassets_why_us_section', 'Zero Middlemen: 100% Direct Local Ground Pricing');
    $add_field('why_us_point_2', 'Comparison Point 2', 'webassets_why_us_section', 'Personal Room Inspections: Guaranteed Cleanliness & Heating');
    $add_field('why_us_point_3', 'Comparison Point 3', 'webassets_why_us_section', '24/7 Srinagar Native Hotlines for Route & Weather Shifts');
    $add_field('why_us_cta', 'Button Text', 'webassets_why_us_section', 'Consult With Native Trip Director');

    /* ---------------------------------------------------------------------
     * 5. HOW IT WORKS (4-STAGE PROCESS)
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_process_section', [
        'title'    => __('How It Works Section', 'webassets'),
        'priority' => 36,
    ]);

    $add_field('process_badge', 'Section Badge', 'webassets_process_section', 'Effortless Process');
    $add_field('process_heading', 'Section Heading', 'webassets_process_section', 'How Your <span class="gradient-teal">Journey Comes to Life</span>', 'text', 'wp_kses_post');
    $add_field('process_lead', 'Section Subtitle', 'webassets_process_section', 'Four straightforward stages between your first inspiration and arriving in paradise.');

    $default_stages = [
        1 => ['Share Your Vision', "Inform us of your travel dates, group size, and whether you're envisioning a cozy honeymoon, family retreat, or winter skiing."],
        2 => ['Tailored Proposal', 'Within 15 minutes, receive an itemized daily itinerary detailing boutique resorts, heritage houseboats, and private cab logistics.'],
        3 => ['Transparent Booking', 'Lock in your preferred hotels and vehicle with clear payment milestones, guaranteed voucher confirmations, and zero hidden charges.'],
        4 => ['Paradise Arrival', 'Your private driver greets you right outside Srinagar Airport. Enjoy complete 24/7 on-ground assistance till your flight home.'],
    ];

    foreach ($default_stages as $s => $stage) {
        $add_field("process_stage_{$s}_title", "Stage 0{$s} Title", 'webassets_process_section', $stage[0]);
        $add_field("process_stage_{$s}_desc", "Stage 0{$s} Description", 'webassets_process_section', $stage[1], 'textarea', 'sanitize_textarea_field');
    }

    /* ---------------------------------------------------------------------
     * 6. ABOUT / HERITAGE & COUNTERS
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_about_section', [
        'title'    => __('About & Heritage Section', 'webassets'),
        'priority' => 37,
    ]);

    $wp_customize->add_setting('about_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image', [
        'label'    => __('About Section Image', 'webassets'),
        'section'  => 'webassets_about_section',
        'settings' => 'about_image',
    ]));

    $add_field('about_badge', 'Section Tag Badge', 'webassets_about_section', 'The Native Taruk Travels Legacy');
    $add_field('about_years_num', 'Floating Years Badge Number', 'webassets_about_section', '12+');
    $add_field('about_years_label', 'Floating Years Badge Label', 'webassets_about_section', 'Years of Local Excellence');
    $add_field('about_seal_title', 'Seal Title', 'webassets_about_section', 'Govt. Registered Host');
    $add_field('about_seal_sub', 'Seal Subtitle', 'webassets_about_section', 'J&K Department of Tourism');
    $add_field('about_heading', 'About Heading', 'webassets_about_section', 'About Taruk Travels');
    $add_field(
        'about_body',
        'About Body Content (HTML allowed)',
        'webassets_about_section',
        '<p>At <strong>Taruk Travels</strong>, we are dedicated to creating comfortable, memorable, and well-planned travel experiences across the breathtaking landscapes of Jammu &amp; Kashmir. Combining deep local knowledge with personalized itinerary planning, we help our guests discover the region effortlessly.</p><p>We offer thoughtfully curated tour packages for families, couples, honeymooners, friends, and groups. From scenic destinations and heated houseboats to private cabs and guided sightseeing, we handle every detail transparently with 24/7 on-ground care.</p>',
        'textarea',
        'wp_kses_post'
    );
    $add_field('about_cta', 'About CTA Text', 'webassets_about_section', 'Speak With Our Founders');

    // 3 Stats Counters
    $default_stats = [
        1 => ['3000', '+', 'Satisfied Travellers'],
        2 => ['50', '+', 'Curated Routes'],
        3 => ['12', '+', 'Years in Hospitality'],
    ];
    foreach ($default_stats as $c => $st) {
        $add_field("stat_{$c}_number", "Counter {$c} Target Number", 'webassets_about_section', $st[0]);
        $add_field("stat_{$c}_suffix", "Counter {$c} Suffix", 'webassets_about_section', $st[1]);
        $add_field("stat_{$c}_label", "Counter {$c} Label", 'webassets_about_section', $st[2]);
    }

    /* ---------------------------------------------------------------------
     * 7. REVIEWS, DESTINATIONS, ACCREDITATIONS & PRE-FOOTER CTA
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_reviews_cta_section', [
        'title'    => __('Reviews, Partners & Pre-Footer CTA', 'webassets'),
        'priority' => 38,
    ]);

    $add_field('google_reviews_title', 'Google Reviews Heading', 'webassets_reviews_cta_section', 'What Travelers Say on Google');
    $add_field('google_reviews_subtitle', 'Google Reviews Subtitle', 'webassets_reviews_cta_section', 'Authentic 5-star reviews from verified travelers who explored Kashmir with Taruk Travels.');
    $add_field('google_rating_score', 'Google Rating Score', 'webassets_reviews_cta_section', '5.0');
    $add_field('google_total_reviews_count', 'Google Total Reviews Count', 'webassets_reviews_cta_section', '120+ reviews');
    $add_field('google_maps_url', 'Google Business Profile / Maps URL', 'webassets_reviews_cta_section', 'https://maps.app.goo.gl/NbUr1m1rQMqrXWu79');

    $add_field('faq_badge', 'FAQ Section Badge', 'webassets_reviews_cta_section', 'Travel Clarity');
    $add_field('faq_heading', 'FAQ Section Heading', 'webassets_reviews_cta_section', 'Frequently Asked <span class="gradient-teal">Kashmir Questions</span>', 'text', 'wp_kses_post');
    $add_field('faq_lead', 'FAQ Section Subtitle', 'webassets_reviews_cta_section', 'Everything you need to know about private cabs, snowfall seasons, and booking with our Bemina Srinagar desk.');

    $add_field('destinations_heading', 'Destinations Cloud Heading', 'webassets_reviews_cta_section', 'Trending Kashmir Themes & Search Keywords');
    $add_field('accreditations_badge', 'Accreditations Badge', 'webassets_reviews_cta_section', 'Recognized Credentials');
    $add_field('accreditations_heading', 'Accreditations Heading', 'webassets_reviews_cta_section', 'Officially Licensed & <span class="gradient-teal">Certified Operator</span>', 'text', 'wp_kses_post');
    $add_field('accreditations_lead', 'Accreditations Subtitle', 'webassets_reviews_cta_section', 'Travel with absolute confidence and complete legal security. Taruk Travels is an officially registered travel company approved under the Jammu & Kashmir Tourist Trade Act and certified by the Ministry of MSME, Government of India.', 'textarea', 'sanitize_textarea_field');

    // Government Accreditations Credentials
    $add_field('gov_jkt_reg_no', 'J&K Tourism Permanent Reg. No', 'webassets_reviews_cta_section', 'JKT/SRINAGAR/TA/2024-8899');
    $add_field('gov_jkt_authority', 'J&K Tourism Issuing Authority', 'webassets_reviews_cta_section', 'Directorate of Tourism, Kashmir');
    $add_field('gov_jkt_law', 'J&K Tourism Governing Law', 'webassets_reviews_cta_section', 'Under Jammu & Kashmir Tourist Trade Act (Registration & Operation)');
    $add_field('gov_jkt_division', 'J&K Tourism Division', 'webassets_reviews_cta_section', 'Srinagar TRC Division');
    $add_field('gov_jkt_status', 'J&K Tourism Verification Status', 'webassets_reviews_cta_section', 'Active & Verified');

    $add_field('gov_msme_reg_no', 'MSME Udyam Registration No', 'webassets_reviews_cta_section', 'UDYAM-JK-21-0018992');
    $add_field('gov_msme_authority', 'MSME Issuing Authority', 'webassets_reviews_cta_section', 'Ministry of MSME (Govt of India)');
    $add_field('gov_msme_type', 'MSME Registration Type', 'webassets_reviews_cta_section', 'National Udyam Enterprise Registration');
    $add_field('gov_msme_nic', 'MSME Major Activity / NIC Code', 'webassets_reviews_cta_section', 'NIC: 79110 (Tour Operator)');
    $add_field('gov_msme_class', 'MSME Enterprise Class', 'webassets_reviews_cta_section', 'Micro Enterprise');
    $add_field('gov_msme_status', 'MSME Status Label', 'webassets_reviews_cta_section', 'Udyam Registered');

    $add_field('prefooter_heading', 'Pre-Footer VIP Heading', 'webassets_reviews_cta_section', 'Ready to Experience Kashmir Privately?');
    $add_field(
        'prefooter_desc',
        'Pre-Footer VIP Description',
        'webassets_reviews_cta_section',
        'Speak directly with our local travel team. We plan custom itineraries, book the best hotels at local rates, and take care of your entire mountain transport smoothly.',
        'textarea',
        'sanitize_textarea_field'
    );

    /* ---------------------------------------------------------------------
     * 8. FOOTER SETTINGS & POPUP OFFER MODAL
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_footer_popup_section', [
        'title'    => __('Footer & Popup Offer Modal', 'webassets'),
        'priority' => 39,
    ]);

    $add_field(
        'footer_bio',
        'Footer Brand Bio',
        'webassets_footer_popup_section',
        'Crafting unforgettable memories in Kashmir for over a decade. From Dal Lake houseboats to high-altitude Gulmarg snow slopes, we are your trusted local Himalayan hosts.',
        'textarea',
        'sanitize_textarea_field'
    );
    $add_field('footer_col2_title', 'Footer Column 2 Title', 'webassets_footer_popup_section', 'Important Links');
    $add_field('footer_col3_title', 'Footer Column 3 Title', 'webassets_footer_popup_section', 'Top Destinations');
    $add_field('footer_col4_title', 'Footer Column 4 Title', 'webassets_footer_popup_section', 'Follow Us');
    $add_field('footer_legal_note', 'Footer Bottom Legal Note', 'webassets_footer_popup_section', 'Govt. Approved Tour Operator • Srinagar, Kashmir');

    // Footer Top 4 Trust Perks
    $footer_perks_def = [
        1 => ['Govt. Licensed Agency', 'Registered with J&K Tourism', 'fa-solid fa-shield-halved'],
        2 => ['24/7 On-Ground Support', 'Dedicated Srinagar Operations', 'fa-solid fa-headset'],
        3 => ['5.0★ Justdial Rating', '120+ Verified Happy Guests', 'fa-solid fa-star'],
        4 => ['Zero Hidden Costs', 'Transparent All-Inclusive Rates', 'fa-solid fa-lock'],
    ];
    for ($fp = 1; $fp <= 4; $fp++) {
        $add_field("footer_perk_{$fp}_title", "Footer Perk {$fp} Title", 'webassets_footer_popup_section', $footer_perks_def[$fp][0]);
        $add_field("footer_perk_{$fp}_desc", "Footer Perk {$fp} Subtext", 'webassets_footer_popup_section', $footer_perks_def[$fp][1]);
        $add_field("footer_perk_{$fp}_icon", "Footer Perk {$fp} Icon Class", 'webassets_footer_popup_section', $footer_perks_def[$fp][2]);
    }

    $wp_customize->add_setting('popup_bg_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'popup_bg_image', [
        'label'    => __('Popup Modal Header Image', 'webassets'),
        'section'  => 'webassets_footer_popup_section',
        'settings' => 'popup_bg_image',
    ]));

    $add_field('popup_badge', 'Popup Offer Badge', 'webassets_footer_popup_section', 'SPECIAL OFFER');
    $add_field('popup_heading', 'Popup Offer Heading', 'webassets_footer_popup_section', 'Up to <span>50% Off</span>', 'text', 'wp_kses_post');
    $add_field('popup_subtitle', 'Popup Offer Subtitle', 'webassets_footer_popup_section', 'Exclusive Kashmir Tour Packages');
    $add_field('popup_form_title', 'Popup Form Title', 'webassets_footer_popup_section', 'Limited Period Offer');
    $add_field('popup_form_sub', 'Popup Form Subtext', 'webassets_footer_popup_section', 'Enquire now & get custom itinerary with instant callback');
    $add_field('popup_delay_ms', 'Popup Auto-Open Delay (ms, 0 to disable)', 'webassets_footer_popup_section', '15000', 'number', 'absint');

    $wp_customize->add_setting('thankyou_page_id', [
        'default'           => 172,
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('thankyou_page_id', [
        'label'   => __('Thank You Redirect Page (After Form Submit)', 'webassets'),
        'section' => 'webassets_footer_popup_section',
        'type'    => 'dropdown-pages',
    ]);

    /* ---------------------------------------------------------------------
     * 9. ANALYTICS, TRACKING & RECAPTCHA
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_tracking_section', [
        'title'    => __('Analytics, Ads & ReCAPTCHA', 'webassets'),
        'priority' => 40,
    ]);

    $add_field('gtag_id', 'Google Ads / GA4 Tag ID', 'webassets_tracking_section', 'AW-18251181943');
    $add_field('gtag_conversion_id', 'Thank You Conversion Send-To ID', 'webassets_tracking_section', 'AW-17740647265/Whg-CPLSvZIcEOGWs4tC');
    $add_field('gtm_id', 'Google Tag Manager ID (optional)', 'webassets_tracking_section', '');
    $add_field('meta_pixel_id', 'Meta Pixel ID (Fallback if PixelYourSite inactive)', 'webassets_tracking_section', '');
    $add_field('meta_capi_token', 'Meta Conversions API Token (Optional fallback)', 'webassets_tracking_section', '');
    $add_field('recaptcha_site_key', 'Google ReCAPTCHA Site Key (optional)', 'webassets_tracking_section', '');

    /* ---------------------------------------------------------------------
     * 10. NATIVE SEO & METADATA (Homepage Title, Meta Desc & Verification)
     * --------------------------------------------------------------------- */
    $wp_customize->add_section('webassets_seo_section', [
        'title'    => __('SEO & Metadata', 'webassets'),
        'priority' => 41,
    ]);

    $add_field('seo_home_title', 'Homepage SEO Title Tag (< 60 chars)', 'webassets_seo_section', 'Taruk Travels — 5.0★ Tour Operator in Srinagar Kashmir');
    $add_field(
        'seo_home_desc',
        'Homepage Meta Description (< 155 chars)',
        'webassets_seo_section',
        'Handcrafted Kashmir & Ladakh holiday packages. Private cabs, luxury houseboats & custom itineraries. 5.0★ rated on Justdial. Call +91 88997 79926.',
        'textarea',
        'sanitize_textarea_field'
    );
    $wp_customize->add_setting('seo_og_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'seo_og_image', [
        'label'    => __('Default Social Share Image (Open Graph / WhatsApp Preview)', 'webassets'),
        'section'  => 'webassets_seo_section',
        'settings' => 'seo_og_image',
    ]));
    $add_field('google_site_verification', 'Google Search Console Verification Code', 'webassets_seo_section', '');
}
add_action('customize_register', 'webassets_homepage_customize_register');
