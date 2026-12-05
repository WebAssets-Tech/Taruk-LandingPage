<?php
/**
 * Single Tour Package Template (single-packagesposts.php)
 *
 * SEO-optimized landing page for every individual Kashmir / Ladakh Tour Package:
 * - Visual Breadcrumbs (matches BreadcrumbList JSON-LD)
 * - Native Pricing, Discount, Duration & Route Hero
 * - Itinerary / Package Body (with automatic SEO fallback if editor body is empty)
 * - Transparent Inclusions & Exclusions Table
 * - Dynamic FAQ Accordion (matches FAQPage JSON-LD)
 * - Sticky Direct Booking Sidebar (Native AJAX Quote Form + Call/WhatsApp + 5.0★ Trust Card)
 *
 * @package WebAssets_Taruk_Travels
 */

get_header();

$brand_name   = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain  = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_clean  = preg_replace('/[^0-9+]/', '', $phone_plain);
$phone_number = webassets_get_phone_digits($phone_plain);
$justdial_url = get_theme_mod('social_justdial', 'https://www.justdial.com/Srinagar/Taruk-Travels-Housing-Colony/9999PX194-X194-250304200945-J1U5_BZDET');

if (have_posts()) :
    while (have_posts()) :
        the_post();
        $pkg_id          = get_the_ID();
        $pkg_title       = get_the_title();
        $pkg_off         = get_post_meta($pkg_id, 'off', true);
        $pkg_duration    = get_post_meta($pkg_id, 'duration', true);
        $pkg_location    = get_post_meta($pkg_id, 'location', true);
        $pkg_superb      = get_post_meta($pkg_id, 'superb', true) ?: '5.0★ Rated (Verified)';
        $pkg_offer_price = get_post_meta($pkg_id, 'offer_price', true);
        $pkg_price       = get_post_meta($pkg_id, 'price', true);
        $wa_pkg_link     = 'https://wa.me/' . $phone_number . '?text=' . rawurlencode('Hi ' . $brand_name . ', I am interested in the "' . $pkg_title . '" package. Please share the detailed itinerary and best direct rate.');
        ?>

        <!-- Breadcrumb Bar -->
        <nav class="kht-pkg-breadcrumbs" aria-label="Breadcrumb">
            <div class="container">
                <ol>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'webassets'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><?php esc_html_e('Tour Packages', 'webassets'); ?></a></li>
                    <li aria-current="page"><?php echo esc_html($pkg_title); ?></li>
                </ol>
            </div>
        </nav>

        <!-- Single Package Main Layout -->
        <main class="kht-pkg-single-wrap">
            <div class="container">
                <div class="row">

                    <!-- Left Column: Media, Itinerary, Inclusions & FAQ -->
                    <div class="col-lg-8 col-md-12 mb-4">

                        <div class="kht-pkg-hero-card">
                            <div class="kht-pkg-hero-media">
                                <?php if (has_post_thumbnail()) :
                                    the_post_thumbnail('large', ['fetchpriority' => 'high', 'decoding' => 'async']);
                                else : ?>
                                    <img src="https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=1200&q=80" alt="<?php the_title_attribute(); ?>" fetchpriority="high">
                                <?php endif; ?>

                                <div class="kht-pkg-hero-badges">
                                    <?php if (!empty($pkg_off)) : ?>
                                        <span class="kht-card-deal-badge"><i class="fa-solid fa-bolt"></i> <?php echo esc_html($pkg_off); ?>% OFF</span>
                                    <?php else : ?>
                                        <span class="kht-card-deal-badge"><i class="fa-solid fa-fire"></i> <?php esc_html_e('Best Seller', 'webassets'); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($pkg_duration)) : ?>
                                        <span class="kht-card-duration-badge"><i class="fa-regular fa-clock"></i> <?php echo esc_html($pkg_duration); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="kht-pkg-hero-head">
                                <h1><?php echo esc_html($pkg_title); ?></h1>
                                <div class="kht-pkg-meta-strip">
                                    <?php if (!empty($pkg_location)) : ?>
                                        <span><i class="fa-solid fa-location-dot"></i> <?php echo esc_html($pkg_location); ?></span>
                                    <?php endif; ?>
                                    <span><i class="fa-solid fa-star" style="color:#F59E0B;"></i> <?php echo esc_html($pkg_superb); ?></span>
                                    <span><i class="fa-solid fa-shield-halved"></i> <?php esc_html_e('100% Native Srinagar Operations', 'webassets'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Package Overview & Itinerary -->
                        <section class="kht-pkg-section-box">
                            <h2><i class="fa-solid fa-route"></i> <?php esc_html_e('Package Overview & Itinerary Highlights', 'webassets'); ?></h2>
                            <div class="kht-pkg-body-content">
                                <?php
                                $raw_content = trim(wp_strip_all_tags(get_the_content()));
                                if (!empty($raw_content)) :
                                    the_content();
                                else : ?>
                                    <p><?php printf(esc_html__('Experience an unforgettable %s curated directly by %s — Srinagar’s 5.0★ rated native tour operator based at Bemina Bridge.', 'webassets'), esc_html($pkg_title), esc_html($brand_name)); ?></p>
                                    <p><?php esc_html_e('Your journey includes private airport pick-up and drop-off, sanitized dedicated mountain vehicle with an experienced local driver, personally verified hotels and Dal Lake houseboat stays, daily breakfast & dinner, and 24/7 on-ground Srinagar support.', 'webassets'); ?></p>
                                <?php endif; ?>
                            </div>
                        </section>

                        <!-- Transparent Inclusions & Exclusions -->
                        <?php
                        $raw_inc = trim((string) get_post_meta($pkg_id, 'inclusions', true));
                        $raw_exc = trim((string) get_post_meta($pkg_id, 'exclusions', true));
                        $pkg_inclusions = !empty($raw_inc) ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw_inc))) : [
                            __('Srinagar Airport pick-up & drop-off in private sanitized vehicle', 'webassets'),
                            __('Handpicked, verified hotel & Dal Lake houseboat accommodation', 'webassets'),
                            __('Daily Breakfast & Dinner (MAP Meal Plan)', 'webassets'),
                            __('Complimentary 1-Hour Shikara ride on Dal Lake', 'webassets'),
                            __('All toll taxes, parking fees, fuel & driver allowances', 'webassets'),
                            __('24/7 Srinagar on-ground support & Gondola guidance', 'webassets'),
                        ];
                        $pkg_exclusions = !empty($raw_exc) ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw_exc))) : [
                            __('Airfare / train tickets to and from Srinagar', 'webassets'),
                            __('Gulmarg Gondola Phase 1 & Phase 2 cable car tickets', 'webassets'),
                            __('Local union cab charges inside Pahalgam (Aru/Betaab/Chandanwari)', 'webassets'),
                            __('Pony rides, snow sledging, skiing gear & personal expenses', 'webassets'),
                            __('Travel insurance or costs due to weather/road closures', 'webassets'),
                        ];
                        ?>
                        <section class="kht-pkg-section-box">
                            <h2><i class="fa-solid fa-list-check"></i> <?php esc_html_e('Transparent Inclusions & Exclusions', 'webassets'); ?></h2>
                            <div class="kht-inc-exc-grid">
                                <div class="kht-inc-box">
                                    <h3><i class="fa-solid fa-circle-check"></i> <?php esc_html_e("What's Included", 'webassets'); ?></h3>
                                    <ul>
                                        <?php foreach ($pkg_inclusions as $inc_item) : ?>
                                            <li><?php echo esc_html($inc_item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="kht-exc-box">
                                    <h3><i class="fa-solid fa-circle-xmark"></i> <?php esc_html_e("What's Excluded", 'webassets'); ?></h3>
                                    <ul>
                                        <?php foreach ($pkg_exclusions as $exc_item) : ?>
                                            <li><?php echo esc_html($exc_item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </section>

                        <!-- Dynamic FAQ Accordion (Matches FAQPage JSON-LD) -->
                        <?php
                        $pkg_faqs = new WP_Query([
                            'post_type'      => 'faq',
                            'post_status'    => 'publish',
                            'posts_per_page' => 6,
                            'orderby'        => 'menu_order date',
                            'order'          => 'ASC',
                        ]);
                        if ($pkg_faqs->have_posts()) : ?>
                        <section class="kht-pkg-section-box">
                            <h2><i class="fa-solid fa-circle-question"></i> <?php esc_html_e('Frequently Asked Questions', 'webassets'); ?></h2>
                            <div class="kht-faq-list">
                                <?php
                                $f_idx = 0;
                                while ($pkg_faqs->have_posts()) :
                                    $pkg_faqs->the_post();
                                    $f_idx++;
                                    $is_open = ($f_idx === 1);
                                    ?>
                                    <div class="kht-faq-item<?php echo $is_open ? ' is-open' : ''; ?>">
                                        <button type="button" class="kht-faq-trigger" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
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
                        </section>
                        <?php endif; ?>

                    </div>

                    <!-- Right Column: Sticky Price + Native AJAX Booking Form -->
                    <div class="col-lg-4 col-md-12">
                        <aside class="kht-pkg-sticky-sidebar">

                            <div class="kht-pkg-price-card">
                                <div class="kht-pkg-price-top">
                                    <span class="label"><?php esc_html_e('Direct Local Operator Rate', 'webassets'); ?></span>
                                    <div class="price-row">
                                        <?php if (!empty($pkg_price)) : ?>
                                            <strong class="curr">₹<?php echo esc_html($pkg_price); ?></strong>
                                            <span class="per"><?php esc_html_e('/ person', 'webassets'); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($pkg_offer_price)) : ?>
                                            <span class="cut">₹<?php echo esc_html($pkg_offer_price); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="sub"><?php esc_html_e('Zero middlemen • Customizable dates & hotels', 'webassets'); ?></p>
                                </div>

                                <form class="kht-enquiry-form kht-sidebar-form" method="post" novalidate>
                                    <input type="hidden" name="form_source" value="Single Package Enquiry">
                                    <input type="hidden" name="selected_package" value="<?php echo esc_attr($pkg_title); ?>">
                                    <input type="text" name="website_url" class="kht-hp-field" tabindex="-1" autocomplete="off">

                                    <div class="mb-2">
                                        <input type="text" name="traveller_name" class="form-control" placeholder="<?php esc_attr_e('Your Full Name *', 'webassets'); ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <input type="tel" name="traveller_phone" class="form-control" placeholder="<?php esc_attr_e('Phone / WhatsApp *', 'webassets'); ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <input type="email" name="traveller_email" class="form-control" placeholder="<?php esc_attr_e('Email Address', 'webassets'); ?>">
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <input type="text" name="num_persons" class="form-control" placeholder="<?php esc_attr_e('Persons *', 'webassets'); ?>" required>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <input type="date" name="arrival_date" class="form-control" aria-label="<?php esc_attr_e('Arrival Date', 'webassets'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="traveller_message" rows="2" class="form-control" placeholder="<?php esc_attr_e('Hotel preference or custom request...', 'webassets'); ?>"></textarea>
                                    </div>
                                    <button type="submit" class="kht-sidebar-submit"><?php esc_html_e('Get Free PDF Itinerary & Quote', 'webassets'); ?></button>
                                    <div class="kht-form-feedback" role="alert" aria-live="polite"></div>
                                </form>

                                <div class="kht-pkg-quick-actions">
                                    <a href="<?php echo esc_url($wa_pkg_link); ?>" target="_blank" rel="noopener noreferrer" class="kht-pkg-wa-btn">
                                        <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Chat on WhatsApp', 'webassets'); ?>
                                    </a>
                                    <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-pkg-call-btn">
                                        <i class="fa-solid fa-phone"></i> <?php echo esc_html($phone_plain); ?>
                                    </a>
                                </div>

                                <div class="kht-pkg-trust-mini">
                                    <i class="fa-solid fa-star" style="color:#F59E0B;"></i>
                                    <span>
                                        <strong><?php esc_html_e('Rated on Justdial and Google', 'webassets'); ?></strong>
                                    </span>
                                </div>
                            </div>

                        </aside>
                    </div>

                </div>

                <!-- Related Kashmir Packages -->
                <?php
                $related_query = new WP_Query([
                    'post_type'      => 'PackagesPosts',
                    'post_status'    => 'publish',
                    'posts_per_page' => 3,
                    'post__not_in'   => [$pkg_id],
                ]);
                if ($related_query->have_posts()) : ?>
                <section class="kht-related-packages mt-5">
                    <h2 class="mb-4" style="font-size:26px;font-weight:800;color:#091F22;"><?php esc_html_e('Explore More Kashmir Tour Packages', 'webassets'); ?></h2>
                    <div class="kht-packages-container">
                        <?php
                        while ($related_query->have_posts()) :
                            $related_query->the_post();
                            $r_id       = get_the_ID();
                            $r_price    = get_post_meta($r_id, 'price', true);
                            $r_duration = get_post_meta($r_id, 'duration', true);
                            ?>
                            <div class="kht-master-card">
                                <div class="kht-master-card-media">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()) :
                                            the_post_thumbnail('medium_large', ['loading' => 'lazy', 'decoding' => 'async']);
                                        endif; ?>
                                    </a>
                                    <?php if (!empty($r_duration)) : ?>
                                        <div class="kht-card-floating-tags">
                                            <span class="kht-card-duration-badge"><i class="fa-regular fa-clock"></i> <?php echo esc_html($r_duration); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="kht-master-card-body">
                                    <h3 class="kht-card-title"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a></h3>
                                    <?php if (!empty($r_price)) : ?>
                                        <div class="kht-card-price-val mb-3">₹<?php echo esc_html($r_price); ?> <sub>P/P</sub></div>
                                    <?php endif; ?>
                                    <a href="<?php the_permalink(); ?>" class="kht-card-btn-call" style="display:inline-flex;justify-content:center;width:100%;">
                                        <?php esc_html_e('View Itinerary →', 'webassets'); ?>
                                    </a>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </section>
                <?php endif; ?>

            </div>
        </main>

        <?php
    endwhile;
endif;

get_footer();
