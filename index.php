<?php
/**
 * Main Homepage Template — Single Source of Truth (WebAssets SOP)
 *
 * 100% Plugin-Free:
 * - Zero ACF calls (uses native get_post_meta)
 * - Zero CF7 shortcodes (uses native AJAX form handler)
 * - Zero Trustindex shortcodes (uses native 'testimonials' CPT loop)
 * - Zero DD Post Carousel shortcodes (uses native 'ReviewPosts' CPT loop)
 * - All editable copy & images managed via Appearance -> Customize
 *
 * @package WebAssets_Taruk_Travels
 */

get_header();

$brand_name = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain = get_theme_mod('contact_phone', '+91 88997 79926');
$justdial_url = get_theme_mod('social_justdial', 'https://www.justdial.com/Srinagar/Taruk-Travels-Housing-Colony/9999PX194-X194-250304200945-J1U5_BZDET');
$phone_clean = preg_replace('/[^0-9+]/', '', $phone_plain);
$phone_number = webassets_get_phone_digits($phone_plain);
$wa_custom = get_theme_mod('social_whatsapp', '');
$wa_link = !empty($wa_custom)
    ? $wa_custom
    : 'https://wa.me/' . $phone_number . '?text=' . rawurlencode('Hi, I would like to plan a custom Kashmir itinerary with ' . $brand_name . '.');

$hero_bg = get_theme_mod('hero_bg_image', '');
if (empty($hero_bg)) {
    $hero_bg = 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=1920&q=80';
}

$about_img = get_theme_mod('about_image', '');
if (empty($about_img)) {
    $about_img = 'https://images.unsplash.com/photo-1597848212624-a19eb35e2651?auto=format&fit=crop&w=800&q=80';
}
?>

<div class="kht-landing-wrap">

    <!-- =====================================================================
         1. HERO ATELIER & DIRECT WHATSAPP LEAD CAPTURE (PHASE 1)
         ===================================================================== -->
    <section class="kht-hero-atelier">
        <div class="kht-hero-atelier__bg">
            <img src="<?php echo esc_url($hero_bg); ?>"
                alt="<?php echo esc_attr($brand_name . ' — Kashmir Alpine Valleys'); ?>" fetchpriority="high"
                decoding="async">
        </div>
        <div class="kht-hero-atelier__scrim"></div>

        <div class="kht-hero-atelier__inner">
            <div class="container">
                <div class="row align-items-center g-4 kht-hero-split-row">

                    <!-- Left Column: High-Converting Value Proposition -->
                    <div class="col-lg-7">
                        <div class="kht-hero-content-col">
                            <div class="kht-hero-crest-badge">
                                <span class="accent"><i class="fa-solid fa-mountain-sun"></i>
                                    <?php echo esc_html(get_theme_mod('hero_crest_accent', '100% Native Srinagar Tour Operator')); ?></span>
                                <span class="price-tag"><i class="fa-solid fa-shield-halved"></i>
                                    <?php echo esc_html(get_theme_mod('hero_price_tag', 'J&K Tourism Registered')); ?></span>
                            </div>

                            <h1 class="kht-hero-grand-title">
                                <?php echo esc_html(get_theme_mod('hero_title_line1', 'Handcrafted Kashmir Holiday Packages')); ?><br>
                                <span
                                    class="italic-gold"><?php echo esc_html(get_theme_mod('hero_title_line2', 'with Private Heated Cabs & Luxury Houseboats')); ?></span>
                            </h1>

                            <p class="kht-hero-grand-sub">
                                <?php echo esc_html(get_theme_mod('hero_subtitle', 'Private Kashmir holiday packages, heated cedar houseboats on tranquil Dal Lake, handpicked boutique mountain resorts & experienced local drivers. Zero middleman markups.')); ?>
                            </p>

                            <!-- 3 High-Conversion Checkmark Assurances (Blueprint Principle) -->
                            <!-- <div class="kht-hero-assurances">
                                <div class="kht-hero-assurance-item">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span><?php echo esc_html(get_theme_mod('hero_assurance_1', 'Zero Hidden Driver / Fuel Charges')); ?></span>
                                </div>
                                <div class="kht-hero-assurance-item">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span><?php echo esc_html(get_theme_mod('hero_assurance_2', 'Heated 4-Star Mountain Resorts & Houseboats')); ?></span>
                                </div>
                                <div class="kht-hero-assurance-item">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span><?php echo esc_html(get_theme_mod('hero_assurance_3', 'Free Flexible Date Rescheduling')); ?></span>
                                </div>
                            </div> -->
                            <!-- 
                            <div class="kht-hero-experience-bar">
                                <?php
                                $chip_icons = [
                                    1 => 'fa-solid fa-ring',
                                    2 => 'fa-solid fa-mountain-sun',
                                    3 => 'fa-solid fa-snowflake',
                                    4 => 'fa-solid fa-sailboat',
                                ];
                                $chip_defaults = [
                                    1 => 'Romantic Honeymoon Packages',
                                    2 => 'Private Family Retreats',
                                    3 => 'Gulmarg Snow & Gondola',
                                    4 => 'Nigeen Heritage Houseboats',
                                ];
                                for ($c = 1; $c <= 4; $c++):
                                    $chip_text = get_theme_mod("hero_chip_{$c}", $chip_defaults[$c]);
                                    if (empty($chip_text)) {
                                        continue;
                                    }
                                    ?>
                                    <span class="kht-exp-chip"><i class="<?php echo esc_attr($chip_icons[$c]); ?>"></i>
                                        <?php echo esc_html($chip_text); ?></span>
                                <?php endfor; ?>
                            </div> -->

                            <div class="kht-hero-master-actions">
                                <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-btn-grand-gold">
                                    <i class="fa-solid fa-phone"></i>
                                    <?php echo esc_html(get_theme_mod('hero_call_cta', 'Speak with Expert')); ?>
                                </a>
                                <a href="<?php echo esc_url($wa_link); ?>" class="kht-btn-grand-wa" target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <?php echo esc_html(get_theme_mod('hero_wa_cta', 'WhatsApp')); ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Floating Direct WhatsApp Lead Capture Card (Friction-Free) -->
                    <div class="col-lg-5">
                        <div class="kht-quick-quote-card">
                            <div class="kht-qq-header">
                                <div class="kht-qq-badge">
                                    <i class="fa-solid fa-bolt"></i> 15-Min Response Guarantee
                                </div>
                                <h3 class="kht-qq-title">
                                    <?php echo esc_html(get_theme_mod('planner_title', 'Get Custom Kashmir Itinerary')); ?>
                                </h3>
                                <p class="kht-qq-sub">
                                    <?php echo esc_html(get_theme_mod('planner_subtitle', 'Personalized PDF itinerary & direct rates delivered to your WhatsApp in 15 minutes.')); ?>
                                </p>
                            </div>

                            <form class="kht-enquiry-form kht-qq-form" method="post" novalidate>
                                <input type="hidden" name="form_source" value="Hero Quick Quote WhatsApp">
                                <input type="hidden" name="whatsapp_direct" value="1">
                                <input type="text" name="website_url" class="kht-hp-field" tabindex="-1"
                                    autocomplete="off">

                                <div class="mb-3">
                                    <label class="kht-form-label"><i class="fa-solid fa-compass"></i>
                                        <?php esc_html_e('Select Tour Package', 'webassets'); ?></label>
                                    <select name="selected_package" class="form-select kht-custom-select" required>
                                        <?php
                                        $hero_packages_query = new WP_Query([
                                            'post_type' => 'PackagesPosts',
                                            'post_status' => 'publish',
                                            'posts_per_page' => 12,
                                        ]);
                                        if ($hero_packages_query->have_posts()):
                                            $hp_idx = 0;
                                            while ($hero_packages_query->have_posts()):
                                                $hero_packages_query->the_post();
                                                $hp_id = get_the_ID();
                                                $hp_dur = get_post_meta($hp_id, 'duration', true);
                                                $hp_name = get_the_title();
                                                $hp_val = $hp_name . (!empty($hp_dur) ? ' (' . $hp_dur . ')' : '');
                                                ?>
                                                <option value="<?php echo esc_attr($hp_val); ?>" <?php echo ($hp_idx === 1) ? 'selected' : ''; ?>>
                                                    <?php echo esc_html($hp_val); ?>
                                                </option>
                                                <?php
                                                $hp_idx++;
                                            endwhile;
                                            wp_reset_postdata();
                                        else: ?>
                                            <option value="Romantic Honeymoon Special (5N/6D)">Romantic Honeymoon Special
                                                (5N / 6D)</option>
                                            <option value="Classic Family Leisure (6N/7D)" selected>Classic Family Leisure
                                                (6N / 7D)</option>
                                            <option value="Winter Snow & Adventure (4N/5D)">Winter Snow & Adventure (4N /
                                                5D)</option>
                                        <?php endif; ?>
                                        <option value="Customized Tour Package (Flexible Days)">Customized Tour Package
                                            (Flexible Days)</option>
                                    </select>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-12 col-lg-6 mb-2 mb-lg-0">
                                        <label class="kht-form-label"><i class="fa-regular fa-calendar"></i> Travel
                                            Dates / Month</label>
                                        <input type="text" name="arrival_date" class="form-control"
                                            placeholder="e.g. Dec, Jan, Next Wk" required>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label class="kht-form-label"><i class="fa-solid fa-users"></i> Travelers
                                            Count</label>
                                        <input type="text" name="num_persons" class="form-control"
                                            placeholder="e.g. 2 Adults, 1 Kid" required>
                                    </div>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-12 col-lg-6 mb-2 mb-lg-0">
                                        <label class="kht-form-label"><i class="fa-solid fa-user"></i> Your Name
                                            *</label>
                                        <input type="text" name="traveller_name" class="form-control"
                                            placeholder="Your Name" required>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label class="kht-form-label"><i class="fa-brands fa-whatsapp text-success"></i>
                                            WhatsApp No. *</label>
                                        <input type="tel" name="traveller_phone" class="form-control"
                                            placeholder="+91 Phone" required>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <button type="submit" class="kht-btn-quick-quote-submit">
                                        <i class="fa-brands fa-whatsapp"></i> Get Custom Itinerary on WhatsApp &rarr;
                                    </button>
                                </div>

                                <div class="kht-form-feedback" role="alert" aria-live="polite"></div>

                                <div class="kht-qq-footer-meta">
                                    <span><i class="fa-solid fa-shield-halved"></i> 100% Privacy</span>
                                    <span><i class="fa-solid fa-award"></i> Direct Srinagar Rates</span>
                                    <span><i class="fa-solid fa-bolt"></i> Zero Middlemen</span>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         2. FOUR PILLARS OF NATIVE CARE / RISK REVERSAL TRUST STRIP (PHASE 2)
         ===================================================================== -->
    <div class="kht-pillars-dock">
        <div class="container">
            <div class="kht-pillars-grid">
                <?php
                $pillar_svg_files = [
                    1 => 'google-g.svg',
                    2 => 'trusted-driver.svg',
                    3 => 'verified-hotel.svg',
                    4 => 'support-247.svg',
                ];
                $pillar_defaults = [
                    1 => ['★ 5.0/5 Star Rated', '120+ Verified Justdial & Google Reviews from delighted voyagers.', 'google'],
                    2 => ['Trusted Drivers', 'Experienced native chauffeurs for smooth mountain transit.', 'car'],
                    3 => ['Verified Hotels', 'Handpicked 4★ & 5★ luxury mountain resorts and houseboats.', 'hotel'],
                    4 => ['24/7 Support', 'Native coordinators guide your journey from airport greeting to departure.', 'headset'],
                ];
                for ($p = 1; $p <= 4; $p++):
                    $p_title = get_theme_mod("pillar_{$p}_title", $pillar_defaults[$p][0]);
                    $p_desc = get_theme_mod("pillar_{$p}_desc", $pillar_defaults[$p][1]);
                    $p_icon = get_theme_mod("pillar_{$p}_icon", $pillar_defaults[$p][2]);
                    if (empty($p_title)) {
                        continue;
                    }
                    $svg_name = isset($pillar_svg_files[$p]) ? $pillar_svg_files[$p] : '';
                    $svg_path = $svg_name ? get_template_directory() . '/assets/img/pillars/' . $svg_name : '';
                    ?>
                    <div class="kht-pillar-cell kht-pillar-cell-<?php echo (int) $p; ?>">
                        <div class="kht-pillar-icon-wrap kht-pillar-icon-<?php echo (int) $p; ?>">
                            <?php if (!empty($svg_path) && file_exists($svg_path)) : ?>
                                <?php echo file_get_contents($svg_path); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php else : ?>
                                <i class="<?php echo esc_attr($p_icon); ?>"></i>
                            <?php endif; ?>
                        </div>
                        <div class="kht-pillar-content">
                            <div class="kht-pillar-num">ASSURANCE 0<?php echo (int) $p; ?></div>
                            <h4><?php echo esc_html($p_title); ?></h4>
                            <!-- <p><?php echo esc_html($p_desc); ?></p> -->
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <!-- =====================================================================
         3. THE SIGNATURE COLLECTION — TOUR PACKAGES & PERSONA CIRCUITS (PHASE 2)
         ===================================================================== -->
    <section class="kht-section kht-curated-packages" id="packages">
        <div class="container">

            <div style="text-align: center; max-width: 780px; margin: 0 auto 35px auto;">
                <span class="kht-tag-pill gold">
                    <i class="fa-solid fa-sparkles"></i>
                    <?php echo esc_html(get_theme_mod('packages_badge', 'The Paradise Collection')); ?>
                </span>
                <h2 class="kht-section-heading">
                    <?php echo wp_kses_post(get_theme_mod('packages_heading', 'Janat e Kashmir <span class="gradient-teal">Tour Packages</span>')); ?>
                </h2>
                <p class="kht-section-lead">
                    <?php echo esc_html(get_theme_mod('packages_lead', 'Transparent daily schedules, luxury alpine stays, private heated vehicles, and zero middleman markups curated by native hosts.')); ?>
                </p>
            </div>

            <!-- Persona Filter Tabs (100% Dynamic from Categories) -->
            <div class="kht-persona-filter-tabs">
                <button type="button" class="kht-persona-tab active" data-filter="all">
                    <i class="fa-solid fa-layer-group"></i> <?php esc_html_e('All Tour Packages', 'webassets'); ?>
                </button>
                <?php
                $filter_categories = get_terms([
                    'taxonomy' => 'category',
                    'hide_empty' => false,
                    'exclude' => [1], // Exclude 'Uncategorized'
                    'orderby' => 'term_id',
                    'order' => 'ASC',
                ]);

                if (!empty($filter_categories) && !is_wp_error($filter_categories)):
                    foreach ($filter_categories as $fcat):
                        $fcat_icon = function_exists('webassets_get_category_icon') ? webassets_get_category_icon($fcat->slug, $fcat->name) : 'fa-solid fa-compass';
                        ?>
                        <button type="button" class="kht-persona-tab" data-filter="<?php echo esc_attr($fcat->slug); ?>">
                            <i class="<?php echo esc_attr($fcat_icon); ?>"></i> <?php echo esc_html($fcat->name); ?>
                        </button>
                    <?php endforeach;
                else: ?>
                    <button type="button" class="kht-persona-tab" data-filter="romantic-honeymoon">
                        <i class="fa-solid fa-ring"></i> Romantic Honeymoon (5N / 6D)
                    </button>
                    <button type="button" class="kht-persona-tab" data-filter="classic-family-leisure">
                        <i class="fa-solid fa-people-roof"></i> Classic Family Leisure (6N / 7D)
                    </button>
                    <button type="button" class="kht-persona-tab" data-filter="winter-snow-adventure">
                        <i class="fa-solid fa-snowflake"></i> Winter Snow & Adventure (4N / 5D)
                    </button>
                <?php endif; ?>
            </div>

            <div class="kht-packages-container">
                <?php
                $packages_query = new WP_Query([
                    'post_type' => 'PackagesPosts',
                    'post_status' => 'publish',
                    'posts_per_page' => 12,
                ]);

                if ($packages_query->have_posts()):
                    while ($packages_query->have_posts()):
                        $packages_query->the_post();
                        $pkg_id = get_the_ID();
                        $pkg_title = get_the_title();
                        $pkg_off = get_post_meta($pkg_id, 'off', true);
                        $pkg_duration = get_post_meta($pkg_id, 'duration', true);
                        $pkg_location = get_post_meta($pkg_id, 'location', true);
                        $pkg_superb = get_post_meta($pkg_id, 'superb', true);
                        $pkg_offer_price = get_post_meta($pkg_id, 'offer_price', true);
                        $pkg_price = get_post_meta($pkg_id, 'price', true);

                        // Dynamically pull category slugs assigned to this package
                        $pkg_terms = wp_get_post_terms($pkg_id, 'category');
                        $pkg_slugs = [];
                        if (!empty($pkg_terms) && !is_wp_error($pkg_terms)) {
                            foreach ($pkg_terms as $t) {
                                if ($t->term_id !== 1) {
                                    $pkg_slugs[] = $t->slug;
                                }
                            }
                        }
                        // Also include personas post meta if set for backward compatibility
                        $pkg_persona_meta = get_post_meta($pkg_id, 'personas', true);
                        if (!empty($pkg_persona_meta)) {
                            $meta_items = is_array($pkg_persona_meta) ? $pkg_persona_meta : explode(' ', $pkg_persona_meta);
                            foreach ($meta_items as $mi) {
                                $pkg_slugs[] = $mi;
                                if ($mi === 'honeymoon')
                                    $pkg_slugs[] = 'romantic-honeymoon';
                                if ($mi === 'family')
                                    $pkg_slugs[] = 'classic-family-leisure';
                                if ($mi === 'adventure')
                                    $pkg_slugs[] = 'winter-snow-adventure';
                            }
                        }
                        if (empty($pkg_slugs)) {
                            $pkg_slugs = ['classic-family-leisure'];
                        }
                        $pkg_slugs_str = implode(' ', array_unique(array_filter($pkg_slugs)));

                        $pkg_wa_text = 'Hi ' . $brand_name . '! I am interested in booking "' . $pkg_title . '" (₹' . $pkg_price . '). Please share the day-by-day itinerary and best rates.';
                        $pkg_wa_url = 'https://wa.me/' . $phone_number . '?text=' . rawurlencode($pkg_wa_text);
                        $pkg_numeric_price = preg_replace('/[^0-9.]/', '', (string) $pkg_price);
                        ?>
                        <div class="kht-master-card"
                            data-persona="<?php echo esc_attr($pkg_slugs_str); ?>"
                            data-package-id="pkg_<?php echo (int) $pkg_id; ?>"
                            data-package-title="<?php echo esc_attr($pkg_title); ?>"
                            data-package-price="<?php echo esc_attr($pkg_numeric_price ?: '12500'); ?>">
                            <div class="kht-master-card-media">
                                <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                    <?php if (has_post_thumbnail()):
                                        the_post_thumbnail('medium_large', ['loading' => 'lazy', 'decoding' => 'async']);
                                    else: ?>
                                        <img src="https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=600&q=80"
                                            alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async">
                                    <?php endif; ?>
                                </a>

                                <div class="kht-card-floating-tags">
                                    <?php if (!empty($pkg_off)): ?>
                                        <span class="kht-card-deal-badge">
                                            <i class="fa-solid fa-bolt"></i> <?php echo esc_html($pkg_off); ?>% OFF
                                        </span>
                                    <?php else: ?>
                                        <span class="kht-card-deal-badge"><i class="fa-solid fa-fire"></i>
                                            <?php esc_html_e('Best Seller', 'webassets'); ?></span>
                                    <?php endif; ?>

                                    <?php if (!empty($pkg_duration)): ?>
                                        <span class="kht-card-duration-badge">
                                            <i class="fa-regular fa-clock"></i> <?php echo esc_html($pkg_duration); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($pkg_location)): ?>
                                    <div class="kht-card-location-badge">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <span><?php echo esc_html($pkg_location); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="kht-master-card-body">
                                <h3 class="kht-card-title">
                                    <a href="<?php the_permalink(); ?>"
                                        style="color:inherit;text-decoration:none;"><?php the_title(); ?></a>
                                </h3>

                                <div class="kht-card-pricing-strip">
                                    <div class="kht-card-rating-block">
                                        <div class="stars">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <span
                                            class="score-text"><?php echo esc_html(!empty($pkg_superb) ? $pkg_superb : '4.9/5 Rating (Verified)'); ?></span>
                                    </div>

                                    <div class="kht-card-price-block">
                                        <?php if (!empty($pkg_offer_price)): ?>
                                            <div class="kht-card-price-cut">₹<?php echo esc_html($pkg_offer_price); ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($pkg_price)): ?>
                                            <div class="kht-card-price-val">₹<?php echo esc_html($pkg_price); ?> <sub>P/P</sub>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="kht-card-description">
                                    <?php
                                    if (has_excerpt()) {
                                        echo wp_kses_post(get_the_excerpt());
                                    } else {
                                        the_content();
                                    }
                                    ?>
                                </div>

                                <div class="kht-card-perks-matrix">
                                    <div class="kht-card-perk-item"><i class="fa-solid fa-car"></i>
                                        <?php esc_html_e('Dedicated Cab', 'webassets'); ?></div>
                                    <div class="kht-card-perk-item"><i class="fa-solid fa-utensils"></i>
                                        <?php esc_html_e('Breakfast & Dinner', 'webassets'); ?></div>
                                    <div class="kht-card-perk-item"><i class="fa-solid fa-mountain"></i>
                                        <?php esc_html_e('Guided Sightseeing', 'webassets'); ?></div>
                                    <div class="kht-card-perk-item"><i class="fa-solid fa-hotel"></i>
                                        <?php esc_html_e('Handpicked Stays', 'webassets'); ?></div>
                                </div>

                                <div class="kht-card-actions">
                                    <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-card-btn-call"
                                        title="<?php esc_attr_e('Call Direct', 'webassets'); ?>">
                                        <i class="fa-solid fa-phone"></i>
                                    </a>
                                    <a href="<?php echo esc_url($pkg_wa_url); ?>" target="_blank" rel="noopener noreferrer"
                                        class="kht-card-btn-wa" title="<?php esc_attr_e('Chat on WhatsApp', 'webassets'); ?>">
                                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                    </a>
                                    <button type="button" class="kht-card-btn-quote"
                                        data-package-id="pkg_<?php echo (int) $pkg_id; ?>"
                                        data-package-title="<?php the_title_attribute(); ?>"
                                        data-package-price="<?php echo esc_attr($pkg_numeric_price ?: '12500'); ?>"
                                        data-toggle="modal"
                                        data-target="#popup" data-bs-toggle="modal" data-bs-target="#popup">
                                        <i class="fa-solid fa-file-invoice"></i> <?php esc_html_e('Get Quote', 'webassets'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         4. ICONIC KASHMIR DESTINATIONS (PHASE 2)
         ===================================================================== -->
    <?php get_template_part('section-destinations'); ?>

    <!-- =====================================================================
         5. REAL TRAVELER MOMENTS PHOTO GALLERY (PHASE 2)
         ===================================================================== -->
    <?php get_template_part('section-gallery'); ?>

    <!-- =====================================================================
         6. GOOGLE & JUSTDIAL REVIEWS SHOWCASE (PHASE 2)
         ===================================================================== -->
    <?php get_template_part('section-google-reviews'); ?>

    <!-- =====================================================================
         7. CONSOLIDATED 6-DAY CIRCUIT & INCLUSIONS MASTER HUB (PHASE 3)
         ===================================================================== -->
    <?php get_template_part('section-itinerary-inclusions'); ?>

    <!-- =====================================================================
         8. STAYS & FLEET TANGIBLE QUALITY PROOF (PHASE 3) - REAL ON-GROUND PROOF
         (Temporarily commented out - display hidden)
         ===================================================================== -->
    <?php /* get_template_part('section-quality-proof'); */ ?>

    <!-- =====================================================================
         9. THE NATIVE SRINAGAR ADVANTAGE (SERVICES CPT BENTO)
         ===================================================================== -->
    <section class="kht-section kht-native-advantage" id="why-us">
        <div class="container">
            <div class="kht-advantage-bento">

                <div class="kht-advantage-lead">
                    <span class="kht-tag-pill gold"
                        style="background: rgba(226,157,82,0.2) !important; border-color: rgba(226,157,82,0.4) !important; color: #FFC585 !important;">
                        <i class="fa-solid fa-shield-halved"></i>
                        <?php echo esc_html(get_theme_mod('why_us_badge', 'The Taruk Travels Standard')); ?>
                    </span>
                    <h2><?php echo wp_kses_post(get_theme_mod('why_us_heading', 'Why Independent Travellers <span>Choose Local Operators</span>')); ?>
                    </h2>
                    <p><?php echo esc_html(get_theme_mod('why_us_desc', 'When you book through generic online aggregators, your trip is sold down a chain of 2-3 commission agents. With Taruk Travels, you communicate directly with our local Srinagar team who personally organize your private cab, room heating, and sightseeing logistics.')); ?>
                    </p>

                    <div class="kht-compare-box">
                        <?php
                        $why_defaults = [
                            1 => 'Zero Middlemen: 100% Direct Local Ground Pricing',
                            2 => 'Personal Room Inspections: Guaranteed Cleanliness & Heating',
                            3 => '24/7 Srinagar Native Hotlines for Route & Weather Shifts',
                        ];
                        for ($w = 1; $w <= 3; $w++):
                            $point = get_theme_mod("why_us_point_{$w}", $why_defaults[$w]);
                            if (empty($point)) {
                                continue;
                            }
                            ?>
                            <div class="kht-compare-row">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><?php echo esc_html($point); ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-btn-grand-gold"
                        style="padding: 14px 28px !important; font-size: 14.5px !important;">
                        <i class="fa-solid fa-phone"></i>
                        <?php echo esc_html(get_theme_mod('why_us_cta', 'Consult With Native Trip Director')); ?>
                    </a>
                </div>

                <div class="kht-services-grid">
                    <?php
                    $services_query = new WP_Query([
                        'post_type' => 'ServicesPosts',
                        'post_status' => 'publish',
                        'posts_per_page' => 4,
                    ]);
                    $card_index = 1;

                    if ($services_query->have_posts()):
                        while ($services_query->have_posts()):
                            $services_query->the_post();
                            ?>
                            <div class="kht-service-item-card">
                                <span class="kht-service-item-index">0<?php echo (int) $card_index++; ?></span>
                                <div class="kht-service-icon-pod">
                                    <?php if (has_post_thumbnail()):
                                        the_post_thumbnail('thumbnail', ['loading' => 'lazy', 'decoding' => 'async']);
                                    else: ?>
                                        <i class="fa-solid fa-mountain" style="font-size: 22px;"></i>
                                    <?php endif; ?>
                                </div>
                                <h5><?php the_title(); ?></h5>
                                <div><?php the_content(); ?></div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         10. 3-STEP LOW-FRICTION BOOKING FLOW & 20% DEPOSIT POLICY (PHASE 4)
         ===================================================================== -->
    <section class="kht-section kht-journey-blueprint" id="how-it-works">
        <div class="container">
            <div style="text-align: center; max-width: 820px; margin: 0 auto 50px auto;">
                <span class="kht-tag-pill">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <?php echo esc_html(get_theme_mod('process_badge', 'Low-Friction Booking')); ?>
                </span>
                <h2 class="kht-section-heading">
                    <?php echo wp_kses_post(get_theme_mod('process_heading', 'How It Works: <span class="gradient-teal">3 Simple Steps</span>')); ?>
                </h2>
                <p class="kht-section-lead">
                    <?php echo esc_html(get_theme_mod('process_lead', 'Book with 100% confidence. Only 20% advance token deposit required — pay the remaining 80% balance upon arrival in Srinagar.')); ?>
                </p>
            </div>

            <div class="kht-3step-grid">
                <?php
                $step_data = [
                    1 => [
                        'title' => 'Share Your Dates & Vision',
                        'desc' => 'Tell us your dates, group size, and travel style via WhatsApp or quick form. No rigid packages — everything is 100% customized around your individual pace.',
                        'icon' => 'fa-solid fa-calendar-check',
                        'badge' => 'Quick 2-Min Inquiry',
                    ],
                    2 => [
                        'title' => 'Receive Custom PDF Itinerary',
                        'desc' => 'Within 15 minutes, receive an itemized proposal with verified 4-star heated hotels, dedicated private cab, and direct local operator rates.',
                        'icon' => 'fa-solid fa-file-invoice-dollar',
                        'badge' => '15-Min Response Guarantee',
                    ],
                    3 => [
                        'title' => 'Lock with 20% Token Deposit',
                        'desc' => 'Confirm your reservation with just a 20% advance token. Pay the remaining 80% balance only after checking in at your Srinagar hotel!',
                        'icon' => 'fa-solid fa-shield-halved',
                        'badge' => '80% Balance on Check-in',
                    ],
                ];

                for ($s = 1; $s <= 3; $s++):
                    $st = $step_data[$s];
                    ?>
                    <div class="kht-step-card<?php echo ($s === 3) ? ' kht-step-card-featured' : ''; ?>">
                        <div class="kht-step-top">
                            <span class="kht-step-pill">STEP 0<?php echo (int) $s; ?></span>
                            <div class="kht-step-icon-pod">
                                <i class="<?php echo esc_attr($st['icon']); ?>"></i>
                            </div>
                        </div>
                        <h3 class="kht-step-title"><?php echo esc_html($st['title']); ?></h3>
                        <p class="kht-step-desc"><?php echo esc_html($st['desc']); ?></p>
                        <div class="kht-step-bottom-meta">
                            <span class="kht-step-tag<?php echo ($s === 3) ? ' highlight-green' : ''; ?>">
                                <i
                                    class="<?php echo ($s === 3) ? 'fa-solid fa-circle-check text-success' : 'fa-solid fa-bolt text-warning'; ?>"></i>
                                <?php echo esc_html($st['badge']); ?>
                            </span>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         11. HERITAGE & ABOUT SECTION + ANIMATED COUNTERS (CUSTOMIZER DRIVEN)
         ===================================================================== -->
    <section class="kht-section kht-heritage-editorial" id="about">
        <div class="container">
            <div class="kht-heritage-dual">

                <div class="kht-heritage-media-col">
                    <div class="kht-heritage-photo-frame">
                        <img src="<?php echo esc_url($about_img); ?>" alt="<?php echo esc_attr($brand_name); ?>"
                            class="kht-about-img" loading="lazy" decoding="async">
                    </div>

                    <div class="kht-heritage-badge-float">
                        <strong><?php echo esc_html(get_theme_mod('about_years_num', '12+')); ?></strong>
                        <span><?php echo esc_html(get_theme_mod('about_years_label', 'Years of Local Excellence')); ?></span>
                    </div>

                    <div class="kht-heritage-seal-bottom">
                        <div class="kht-heritage-seal-icon">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div class="kht-heritage-seal-text">
                            <strong><?php echo esc_html(get_theme_mod('about_seal_title', 'Govt. Registered Host')); ?></strong>
                            <span><?php echo esc_html(get_theme_mod('about_seal_sub', 'J&K Department of Tourism')); ?></span>
                        </div>
                    </div>
                </div>

                <div class="kht-heritage-text-col">
                    <span class="kht-tag-pill gold">
                        <i class="fa-solid fa-award"></i>
                        <?php echo esc_html(get_theme_mod('about_badge', 'The Native Taruk Travels Legacy')); ?>
                    </span>

                    <h2 class="kht-section-heading" style="text-align: left !important;">
                        <?php echo esc_html(get_theme_mod('about_heading', 'About Taruk Travels')); ?>
                    </h2>

                    <div class="kht-heritage-body-content">
                        <?php echo wp_kses_post(get_theme_mod('about_body', '<p>At <strong>Taruk Travels</strong>, we are dedicated to creating comfortable, memorable, and well-planned travel experiences across the breathtaking landscapes of Jammu &amp; Kashmir.</p>')); ?>
                    </div>

                    <div class="kht-heritage-counter-strip">
                        <?php
                        $stat_defaults = [
                            1 => ['3000', '+', 'Satisfied Travellers'],
                            2 => ['50', '+', 'Curated Routes'],
                            3 => ['12', '+', 'Years in Hospitality'],
                        ];
                        for ($k = 1; $k <= 3; $k++):
                            $st_num = get_theme_mod("stat_{$k}_number", $stat_defaults[$k][0]);
                            $st_suffix = get_theme_mod("stat_{$k}_suffix", $stat_defaults[$k][1]);
                            $st_label = get_theme_mod("stat_{$k}_label", $stat_defaults[$k][2]);
                            ?>
                            <div class="kht-counter-cell">
                                <div class="kht-counter-number" data-target="<?php echo esc_attr($st_num); ?>"
                                    data-suffix="<?php echo esc_attr($st_suffix); ?>">
                                    <?php echo esc_html(number_format((int) $st_num) . $st_suffix); ?>
                                </div>
                                <span><?php echo esc_html($st_label); ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-btn-grand-gold"
                        style="padding: 15px 32px !important;">
                        <i class="fa-solid fa-phone-volume"></i>
                        <?php echo esc_html(get_theme_mod('about_cta', 'Speak With Our Founders')); ?> &nbsp;&rarr;
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         12. RECOGNIZED ACCREDITATIONS & GOVT LICENSES (NATIVE CPT)
         ===================================================================== -->
    <?php get_template_part('section-accreditations'); ?>

    <!-- =====================================================================
         13. FREQUENTLY ASKED QUESTIONS (NATIVE FAQ CPT + FAQPage JSON-LD)
         ===================================================================== -->
    <?php
    $faq_query = new WP_Query([
        'post_type' => 'faq',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'menu_order date',
        'order' => 'ASC',
    ]);
    if ($faq_query->have_posts()): ?>
        <section class="kht-section kht-faq-section" id="faq">
            <div class="container">
                <div style="text-align: center; max-width: 780px; margin: 0 auto 42px auto;">
                    <span class="kht-tag-pill">
                        <i class="fa-solid fa-circle-question"></i>
                        <?php echo esc_html(get_theme_mod('faq_badge', 'Travel Clarity')); ?>
                    </span>
                    <h2 class="kht-section-heading">
                        <?php echo wp_kses_post(get_theme_mod('faq_heading', 'Frequently Asked <span class="gradient-teal">Kashmir Questions</span>')); ?>
                    </h2>
                    <p class="kht-section-lead">
                        <?php echo esc_html(get_theme_mod('faq_lead', 'Everything you need to know about private cabs, snowfall seasons, and booking with our Bemina Srinagar desk.')); ?>
                    </p>
                </div>

                <div class="kht-faq-list" style="max-width: 880px; margin: 0 auto;">
                    <?php
                    $faq_idx = 0;
                    while ($faq_query->have_posts()):
                        $faq_query->the_post();
                        $faq_idx++;
                        $is_open = ($faq_idx === 1);
                        ?>
                        <div class="kht-faq-item<?php echo $is_open ? ' is-open' : ''; ?>">
                            <button type="button" class="kht-faq-trigger"
                                aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
                                <span><?php the_title(); ?></span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>
                            <div class="kht-faq-panel" <?php echo $is_open ? '' : 'hidden'; ?>>
                                <div class="kht-faq-answer"><?php the_content(); ?></div>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- =====================================================================
         14. GRAND PRE-FOOTER VIP CALLOUT & INSTANT CALLBACK (PHASE 5)
         ===================================================================== -->
    <div class="kht-grand-vip-callout">
        <div class="container">
            <div class="kht-callout-row">

                <div class="kht-callout-editorial">
                    <h2><?php echo esc_html(get_theme_mod('prefooter_heading', 'Ready to Experience Kashmir Privately?')); ?>
                    </h2>
                    <p><?php echo esc_html(get_theme_mod('prefooter_desc', 'Speak directly with our local travel team. We plan custom itineraries, book the best hotels at local rates, and take care of your entire mountain transport smoothly.')); ?>
                    </p>

                    <!-- Quick Callback Form (Blueprint Urgency Closer) -->
                    <form class="kht-enquiry-form kht-quick-callback-form" method="post" novalidate>
                        <input type="hidden" name="form_source" value="Pre-Footer Quick Callback WhatsApp">
                        <input type="hidden" name="whatsapp_direct" value="1">
                        <input type="hidden" name="traveller_name" value="Quick Callback Traveler">
                        <input type="text" name="website_url" class="kht-hp-field" tabindex="-1" autocomplete="off">

                        <div class="kht-callback-input-group">
                            <input type="tel" name="traveller_phone" class="form-control"
                                placeholder="<?php esc_attr_e('Enter WhatsApp / Phone Number', 'webassets'); ?>"
                                required>
                            <button type="submit" class="kht-btn-callback-submit">
                                <i class="fa-solid fa-phone-volume"></i>
                                <?php esc_html_e('Request Call Back (10 Mins)', 'webassets'); ?>
                            </button>
                        </div>
                        <div class="kht-form-feedback" role="alert" aria-live="polite"></div>
                    </form>
                </div>

                <div class="kht-callout-actions">
                    <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-callout-btn-dial">
                        <i class="fa-solid fa-phone"></i>
                        <?php echo esc_html($phone_plain); ?>
                    </a>

                    <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer"
                        class="kht-callout-btn-chat">
                        <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Instant WhatsApp Chat', 'webassets'); ?>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- 11. Sticky Mobile Concierge Dock (Persistent 50/50 Dual Split - Phase 5) -->
    <div class="kht-quick-concierge-dock">
        <div class="kht-quick-dock-inner kht-dual-dock">
            <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-quick-dock-btn call-desk">
                <i class="fa-solid fa-phone"></i> <span><?php esc_html_e('Call Srinagar Desk', 'webassets'); ?></span>
            </a>
            <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer"
                class="kht-quick-dock-btn wa-chat">
                <i class="fa-brands fa-whatsapp"></i> <span><?php esc_html_e('Chat on WhatsApp', 'webassets'); ?></span>
            </a>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var counters = document.querySelectorAll('.kht-counter-number');
        if (!counters.length) return;
        var hasRun = false;

        function runCounters() {
            counters.forEach(function (counter) {
                var target = parseInt(counter.getAttribute('data-target'), 10) || 0;
                var suffix = counter.getAttribute('data-suffix') || '';
                var count = 0;
                var duration = 1600;
                var stepTime = Math.max(Math.floor(duration / Math.max(target, 1)), 12);

                var timer = setInterval(function () {
                    count += Math.ceil(target / (duration / stepTime));
                    if (count >= target) {
                        counter.innerText = target.toLocaleString() + suffix;
                        clearInterval(timer);
                    } else {
                        counter.innerText = count.toLocaleString() + suffix;
                    }
                }, stepTime);
            });
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting && !hasRun) {
                    hasRun = true;
                    runCounters();
                    observer.disconnect();
                }
            }, { threshold: 0.25 });

            var aboutSection = document.querySelector('.kht-heritage-editorial');
            if (aboutSection) observer.observe(aboutSection);
        } else {
            runCounters();
        }
    });
</script>

<?php get_footer(); ?>