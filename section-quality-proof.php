<?php
/**
 * Stays & Fleet Tangible Quality Proof Gallery (Phase 4 Master Blueprint)
 *
 * 100% Native, Plugin-Free WordPress Component.
 * Visual proof demonstrating real heated cabs, houseboats, and resorts,
 * fully dynamic and customizable via Appearance -> Customize.
 *
 * @package WebAssets_Taruk_Travels
 */

$brand_name   = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain  = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_number = function_exists('webassets_get_phone_digits') ? webassets_get_phone_digits($phone_plain) : preg_replace('/[^0-9]/', '', $phone_plain);

$proof_wa_text = 'Hi ' . $brand_name . '! I am viewing the stays & fleet gallery on your website. I want to check availability for heated cabs & houseboats for my dates.';
$proof_wa_url  = 'https://wa.me/' . $phone_number . '?text=' . rawurlencode($proof_wa_text);

$fleet_img_custom = get_theme_mod('proof_fleet_img', '');
$fleet_img        = !empty($fleet_img_custom) ? $fleet_img_custom : content_url('/uploads/proof/private-heated-cabs.jpg');

$houseboat_img_custom = get_theme_mod('proof_houseboat_img', '');
$houseboat_img        = !empty($houseboat_img_custom) ? $houseboat_img_custom : content_url('/uploads/proof/kashmir-houseboat-stay.jpg');

$resorts_img_custom = get_theme_mod('proof_resorts_img', '');
$resorts_img        = !empty($resorts_img_custom) ? $resorts_img_custom : content_url('/uploads/proof/mountain-resorts.jpg');

// Fleet Defaults
$fleet_specs_def = [
    1 => ['Cabin Heating', 'Active climate heating during winter chill', 'fa-solid fa-temperature-arrow-up'],
    2 => ['Experienced Local Drivers', '10+ yrs snow & high-altitude mountain experience', 'fa-solid fa-user-shield'],
    3 => ['All-Inclusive Fuel', 'Tolls, driver DA, and parking 100% covered', 'fa-solid fa-gas-pump'],
    4 => ['Private & Dedicated', 'Never pooled or shared with strangers', 'fa-solid fa-lock'],
];

// Houseboat Defaults
$hb_specs_def = [
    1 => ['Authentic Bukhari', 'Traditional woodstove heating & electric blankets', 'fa-solid fa-fire-burner'],
    2 => ['Running Hot Water', 'Guaranteed 24/7 hot water supply', 'fa-solid fa-shower'],
    3 => ['Private Shikara Access', 'Dedicated round-the-clock crossing transfers', 'fa-solid fa-sailboat'],
    4 => ['Personal Butler Care', 'Freshly brewed Kahwa and homemade dining', 'fa-solid fa-mug-hot'],
];

// Resorts Defaults
$res_specs_def = [
    1 => ['Guaranteed Heating', 'Radiators, blowers & dual electric blankets', 'fa-solid fa-temperature-high'],
    2 => ['Lavish Buffet Dining', 'Hygienic multi-cuisine breakfast & dinner', 'fa-solid fa-utensils'],
    3 => ['Scenic Valley Views', 'Balconies facing pine forests and snow peaks', 'fa-solid fa-mountain'],
    4 => ['High-Speed Wi-Fi', 'Reliable connectivity throughout your stay', 'fa-solid fa-wifi'],
];
?>

<section class="kht-section kht-quality-proof-section" id="stays-fleet">
    <div class="container">

        <div style="text-align: center; max-width: 820px; margin: 0 auto 45px auto;">
            <span class="kht-tag-pill gold">
                <i class="fa-solid fa-camera-retro"></i> <?php esc_html_e('Real On-Ground Proof', 'webassets'); ?>
            </span>
            <h2 class="kht-section-heading">
                <?php echo wp_kses_post(get_theme_mod('proof_heading', 'Verified On-Ground Assets: <span class="gradient-teal">Fleet, Houseboats & Resorts</span>')); ?>
            </h2>
            <p class="kht-section-lead">
                <?php echo esc_html(get_theme_mod('proof_lead', 'We do not outsource your trip to random brokers. Taruk Travels operates dedicated heated vehicles, personally verified houseboats, and handpicked boutique resorts.')); ?>
            </p>
        </div>

        <!-- Proof Filter Switcher -->
        <div class="kht-proof-switcher">
            <button type="button" class="kht-proof-tab-btn active" data-proof-target="fleet">
                <i class="fa-solid fa-car-side"></i> Dedicated Heated Fleet
            </button>
            <button type="button" class="kht-proof-tab-btn" data-proof-target="houseboats">
                <i class="fa-solid fa-sailboat"></i> Dal & Nigeen Houseboats
            </button>
            <button type="button" class="kht-proof-tab-btn" data-proof-target="resorts">
                <i class="fa-solid fa-hotel"></i> 4-Star Mountain Resorts
            </button>
        </div>

        <!-- Proof Tab 1: Heated Vehicle Fleet -->
        <div class="kht-proof-pane active" id="proof-fleet">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="kht-proof-media-card">
                        <img src="<?php echo esc_url($fleet_img); ?>" alt="Taruk Travels Dedicated Heated Innova Fleet" loading="lazy">
                        <div class="kht-proof-media-badge">
                            <i class="fa-solid fa-shield-halved"></i> <?php echo esc_html(get_theme_mod('proof_fleet_badge', '100% Commercial Tourist Permit')); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="kht-proof-details">
                        <span class="kht-proof-mini-tag text-warning"><i class="fa-solid fa-snowflake"></i> <?php echo esc_html(get_theme_mod('proof_fleet_tag', 'WINTER EQUIPPED & HEATED')); ?></span>
                        <h3><?php echo esc_html(get_theme_mod('proof_fleet_title', 'Self-Owned & Sanitized High-Altitude Vehicles')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('proof_fleet_desc', 'Navigating Kashmir\'s steep mountain passes requires experienced native drivers and reliable machines. Our fleet comprises Toyota Innova Crystas, Maruti Ertigas, and Force Tempo Travellers, maintained to the highest safety and hygiene standards.')); ?></p>
                        
                        <div class="kht-proof-specs-grid">
                            <?php for ($f = 1; $f <= 4; $f++) :
                                $f_title = get_theme_mod("proof_fleet_spec_{$f}_title", $fleet_specs_def[$f][0]);
                                $f_desc  = get_theme_mod("proof_fleet_spec_{$f}_desc", $fleet_specs_def[$f][1]);
                                $f_icon  = get_theme_mod("proof_fleet_spec_{$f}_icon", $fleet_specs_def[$f][2]);
                            ?>
                                <div class="kht-proof-spec-pod">
                                    <i class="<?php echo esc_attr($f_icon); ?>"></i>
                                    <div>
                                        <strong><?php echo esc_html($f_title); ?></strong>
                                        <span><?php echo esc_html($f_desc); ?></span>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="mt-4">
                            <a href="<?php echo esc_url($proof_wa_url); ?>" target="_blank" rel="noopener noreferrer" class="kht-btn-grand-wa" style="padding: 12px 24px !important; font-size: 13.5px !important;">
                                <i class="fa-brands fa-whatsapp"></i> Inquire About Cab Availability
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proof Tab 2: Luxury Dal & Nigeen Houseboats -->
        <div class="kht-proof-pane" id="proof-houseboats">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="kht-proof-media-card">
                        <img src="<?php echo esc_url($houseboat_img); ?>" alt="Taruk Travels Luxury Dal Lake Houseboat" loading="lazy">
                        <div class="kht-proof-media-badge">
                            <i class="fa-solid fa-crown"></i> <?php echo esc_html(get_theme_mod('proof_houseboat_badge', 'Handcrafted Fragrant Cedarwood')); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="kht-proof-details">
                        <span class="kht-proof-mini-tag text-warning"><i class="fa-solid fa-fire"></i> <?php echo esc_html(get_theme_mod('proof_houseboat_tag', 'TRADITIONAL BUKHARI HEATING')); ?></span>
                        <h3><?php echo esc_html(get_theme_mod('proof_houseboat_title', 'Luxury Dal & Nigeen Lake Heritage Houseboats')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('proof_houseboat_desc', 'No trip to Kashmir is complete without staying in a traditional Kashmiri houseboat. Our handpicked houseboats on beautiful Dal and Nigeen Lakes feature handcrafted wood carvings, chandeliers, attached bathrooms, and private sun decks overlooking the water.')); ?></p>

                        <div class="kht-proof-specs-grid">
                            <?php for ($h = 1; $h <= 4; $h++) :
                                $h_title = get_theme_mod("proof_houseboat_spec_{$h}_title", $hb_specs_def[$h][0]);
                                $h_desc  = get_theme_mod("proof_houseboat_spec_{$h}_desc", $hb_specs_def[$h][1]);
                                $h_icon  = get_theme_mod("proof_houseboat_spec_{$h}_icon", $hb_specs_def[$h][2]);
                            ?>
                                <div class="kht-proof-spec-pod">
                                    <i class="<?php echo esc_attr($h_icon); ?>"></i>
                                    <div>
                                        <strong><?php echo esc_html($h_title); ?></strong>
                                        <span><?php echo esc_html($h_desc); ?></span>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="mt-4">
                            <a href="<?php echo esc_url($proof_wa_url); ?>" target="_blank" rel="noopener noreferrer" class="kht-btn-grand-wa" style="padding: 12px 24px !important; font-size: 13.5px !important;">
                                <i class="fa-brands fa-whatsapp"></i> Reserve Houseboat Room
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proof Tab 3: 4-Star Mountain Resorts -->
        <div class="kht-proof-pane" id="proof-resorts">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="kht-proof-media-card">
                        <img src="<?php echo esc_url($resorts_img); ?>" alt="Handpicked Mountain Resorts Gulmarg & Pahalgam" loading="lazy">
                        <div class="kht-proof-media-badge">
                            <i class="fa-solid fa-star"></i> <?php echo esc_html(get_theme_mod('proof_resorts_badge', '4-Star Mountain Category')); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="kht-proof-details">
                        <span class="kht-proof-mini-tag text-warning"><i class="fa-solid fa-bed"></i> <?php echo esc_html(get_theme_mod('proof_resorts_tag', 'PERSONALLY INSPECTED ROOMS')); ?></span>
                        <h3><?php echo esc_html(get_theme_mod('proof_resorts_title', 'Handpicked 4-Star Valley & Mountain Resorts')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('proof_resorts_desc', 'We personally visit and verify every partner property in Gulmarg, Pahalgam, Sonamarg, and Srinagar. We inspect bed linen, heating systems, and bathroom sanitation before placing any guest.')); ?></p>

                        <div class="kht-proof-specs-grid">
                            <?php for ($r = 1; $r <= 4; $r++) :
                                $r_title = get_theme_mod("proof_resorts_spec_{$r}_title", $res_specs_def[$r][0]);
                                $r_desc  = get_theme_mod("proof_resorts_spec_{$r}_desc", $res_specs_def[$r][1]);
                                $r_icon  = get_theme_mod("proof_resorts_spec_{$r}_icon", $res_specs_def[$r][2]);
                            ?>
                                <div class="kht-proof-spec-pod">
                                    <i class="<?php echo esc_attr($r_icon); ?>"></i>
                                    <div>
                                        <strong><?php echo esc_html($r_title); ?></strong>
                                        <span><?php echo esc_html($r_desc); ?></span>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="mt-4">
                            <a href="<?php echo esc_url($proof_wa_url); ?>" target="_blank" rel="noopener noreferrer" class="kht-btn-grand-wa" style="padding: 12px 24px !important; font-size: 13.5px !important;">
                                <i class="fa-brands fa-whatsapp"></i> Inquire About Resort Upgrades
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
