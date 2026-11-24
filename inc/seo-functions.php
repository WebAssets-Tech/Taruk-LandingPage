<?php
/**
 * Native Plugin-Free SEO & Full JSON-LD Structured Data Engine
 *
 * Implements Taruk Travels Organic Domination & SEO Strategy (Sections 7, 8 & 17):
 * - Per-page/package native SEO Meta Box (Title, Meta Description, Keywords, Canonical)
 * - Dynamic <title>, <meta name="description">, self-referencing <link rel="canonical">
 * - Open Graph (og:*) & Twitter Card tags
 * - JSON-LD Schemas: TravelAgency + LocalBusiness, TouristTrip + Product, FAQPage, BreadcrumbList
 * - Clean Native WordPress XML Sitemaps (/wp-sitemap.xml) & robots.txt filter
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================================================
 * 1. NATIVE PER-POST SEO META BOX (Pages, Posts & Tour Packages)
 * ========================================================================= */
function webassets_add_seo_meta_box() {
    $screens = ['page', 'post', 'PackagesPosts', 'packagesposts'];
    add_meta_box(
        'webassets_seo_meta',
        __('WebAssets Native SEO Settings', 'webassets'),
        'webassets_render_seo_meta_box',
        $screens,
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'webassets_add_seo_meta_box');

function webassets_render_seo_meta_box($post) {
    wp_nonce_field('webassets_save_seo_meta', 'webassets_seo_meta_nonce');

    $seo_title = get_post_meta($post->ID, '_webassets_seo_title', true);
    $seo_desc  = get_post_meta($post->ID, '_webassets_seo_desc', true);
    $seo_kw    = get_post_meta($post->ID, '_webassets_seo_keywords', true);
    $seo_canon = get_post_meta($post->ID, '_webassets_canonical', true);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label for="wa_seo_title"><?php esc_html_e('SEO Title Tag', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="wa_seo_title" name="_webassets_seo_title" value="<?php echo esc_attr($seo_title); ?>" class="large-text" maxlength="75" placeholder="Recommended: under 60 characters">
                <p class="description"><?php esc_html_e('Overrides the browser & Google search result title. Leave blank for automatic title.', 'webassets'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="wa_seo_desc"><?php esc_html_e('Meta Description', 'webassets'); ?></label></th>
            <td>
                <textarea id="wa_seo_desc" name="_webassets_seo_desc" rows="3" class="large-text" maxlength="170" placeholder="Recommended: 120–155 characters with primary keyword & CTA"><?php echo esc_textarea($seo_desc); ?></textarea>
            </td>
        </tr>
        <tr>
            <th><label for="wa_seo_kw"><?php esc_html_e('Focus Keywords', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="wa_seo_kw" name="_webassets_seo_keywords" value="<?php echo esc_attr($seo_kw); ?>" class="large-text" placeholder="e.g. kashmir tour package, srinagar travel agency, taruk travels">
            </td>
        </tr>
        <tr>
            <th><label for="wa_seo_canon"><?php esc_html_e('Custom Canonical URL (optional)', 'webassets'); ?></label></th>
            <td>
                <input type="url" id="wa_seo_canon" name="_webassets_canonical" value="<?php echo esc_url($seo_canon); ?>" class="large-text" placeholder="Leave blank to use self-referencing permalink">
            </td>
        </tr>
    </table>
    <?php
}

function webassets_save_seo_meta($post_id) {
    if (!isset($_POST['webassets_seo_meta_nonce']) || !wp_verify_nonce($_POST['webassets_seo_meta_nonce'], 'webassets_save_seo_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['_webassets_seo_title'])) {
        update_post_meta($post_id, '_webassets_seo_title', sanitize_text_field(wp_unslash($_POST['_webassets_seo_title'])));
    }
    if (isset($_POST['_webassets_seo_desc'])) {
        update_post_meta($post_id, '_webassets_seo_desc', sanitize_textarea_field(wp_unslash($_POST['_webassets_seo_desc'])));
    }
    if (isset($_POST['_webassets_seo_keywords'])) {
        update_post_meta($post_id, '_webassets_seo_keywords', sanitize_text_field(wp_unslash($_POST['_webassets_seo_keywords'])));
    }
    if (isset($_POST['_webassets_canonical'])) {
        update_post_meta($post_id, '_webassets_canonical', esc_url_raw(wp_unslash($_POST['_webassets_canonical'])));
    }
}
add_action('save_post', 'webassets_save_seo_meta');

/* =========================================================================
 * 2. HELPER: RESOLVE CURRENT PAGE SEO METADATA
 * ========================================================================= */
function webassets_get_current_seo_meta() {
    $brand      = get_theme_mod('brand_name', 'Taruk Travels');
    $home_title = get_theme_mod('seo_home_title', 'Taruk Travels — 5.0★ Tour Operator in Srinagar Kashmir');
    $home_desc  = get_theme_mod('seo_home_desc', 'Handcrafted Kashmir & Ladakh holiday packages. Private cabs, luxury houseboats & custom itineraries. 5.0★ rated on Justdial. Call +91 88997 79926.');
    $og_default = get_theme_mod('seo_og_image', '') ?: get_theme_mod('hero_bg_image', '');

    $meta = [
        'title'       => $home_title,
        'description' => $home_desc,
        'keywords'    => 'Taruk Travels, Kashmir tour packages, Srinagar tour operator, Kashmir honeymoon package, Srinagar car rental with driver, Ladakh tour packages',
        'canonical'   => home_url('/'),
        'og_type'     => 'website',
        'og_image'    => $og_default,
    ];

    if (is_singular()) {
        $post_id     = get_queried_object_id();
        $custom_t    = get_post_meta($post_id, '_webassets_seo_title', true);
        $custom_d    = get_post_meta($post_id, '_webassets_seo_desc', true);
        $custom_kw   = get_post_meta($post_id, '_webassets_seo_keywords', true);
        $custom_can  = get_post_meta($post_id, '_webassets_canonical', true);

        $meta['title']     = !empty($custom_t) ? $custom_t : (get_the_title($post_id) . ' | ' . $brand);
        $meta['canonical'] = !empty($custom_can) ? $custom_can : get_permalink($post_id);
        $meta['og_type']   = is_singular('post') ? 'article' : 'website';

        if (!empty($custom_d)) {
            $meta['description'] = $custom_d;
        } else {
            $raw_excerpt = get_post_field('post_excerpt', $post_id) ?: get_post_field('post_content', $post_id);
            $clean_desc  = wp_trim_words(wp_strip_all_tags(strip_shortcodes($raw_excerpt)), 26, '...');
            $meta['description'] = !empty($clean_desc) ? $clean_desc : $home_desc;
        }

        if (!empty($custom_kw)) {
            $meta['keywords'] = $custom_kw;
        }

        if (has_post_thumbnail($post_id)) {
            $thumb_url = get_the_post_thumbnail_url($post_id, 'large');
            if ($thumb_url) {
                $meta['og_image'] = $thumb_url;
            }
        }
    } elseif (is_post_type_archive() || is_category() || is_tag() || is_archive()) {
        $meta['title']     = wp_strip_all_tags(get_the_archive_title()) . ' | ' . $brand;
        $meta['canonical'] = get_pagenum_link(max(1, get_query_var('paged')));
    } elseif (is_search()) {
        $meta['title']     = sprintf(__('Search: %s | %s', 'webassets'), get_search_query(), $brand);
        $meta['canonical'] = home_url('/');
    } elseif (is_404()) {
        $meta['title']     = __('Page Not Found | ', 'webassets') . $brand;
        $meta['canonical'] = home_url('/');
    }

    return $meta;
}

/**
 * Override WordPress <title> tag cleanly
 */
function webassets_filter_document_title($title) {
    $seo = webassets_get_current_seo_meta();
    return !empty($seo['title']) ? $seo['title'] : $title;
}
add_filter('pre_get_document_title', 'webassets_filter_document_title', 20);

/* =========================================================================
 * 3. OUTPUT META DESCRIPTION, CANONICAL, OPEN GRAPH & TWITTER CARDS
 * ========================================================================= */
function webassets_output_seo_head_tags() {
    // Prevent WP core from printing a duplicate canonical
    remove_action('wp_head', 'rel_canonical');

    $seo       = webassets_get_current_seo_meta();
    $brand     = get_theme_mod('brand_name', 'Taruk Travels');
    $gsc_token = trim(get_theme_mod('google_site_verification', ''));

    if (!empty($gsc_token)) {
        echo '<meta name="google-site-verification" content="' . esc_attr($gsc_token) . '">' . "\n";
    }
    if (!empty($seo['description'])) {
        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">' . "\n";
    }
    if (!empty($seo['keywords'])) {
        echo '<meta name="keywords" content="' . esc_attr($seo['keywords']) . '">' . "\n";
    }
    if (!is_404() && !is_search() && !empty($seo['canonical'])) {
        echo '<link rel="canonical" href="' . esc_url($seo['canonical']) . '">' . "\n";
    }

    // Open Graph Tags
    echo '<meta property="og:locale" content="' . esc_attr(get_locale()) . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($seo['og_type']) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($seo['title']) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($seo['description']) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($seo['canonical']) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($brand) . '">' . "\n";
    if (!empty($seo['og_image'])) {
        echo '<meta property="og:image" content="' . esc_url($seo['og_image']) . '">' . "\n";
    }

    // Twitter Cards
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($seo['title']) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($seo['description']) . '">' . "\n";
    if (!empty($seo['og_image'])) {
        echo '<meta name="twitter:image" content="' . esc_url($seo['og_image']) . '">' . "\n";
    }
}
add_action('wp_head', 'webassets_output_seo_head_tags', 1);

/* =========================================================================
 * 4. FULL JSON-LD STRUCTURED DATA PACKAGE (Section 8 of SEO Strategy)
 *    - Sitewide TravelAgency + LocalBusiness
 *    - TouristTrip + Product (on Tour Package single pages)
 *    - FAQPage (on Homepage & Tour Package single pages)
 *    - BreadcrumbList (on Inner Pages, Single Packages & Archives)
 * ========================================================================= */
function webassets_output_json_ld_schemas() {
    $brand       = get_theme_mod('brand_name', 'Taruk Travels');
    $site_url    = trailingslashit(home_url('/'));
    $phone_raw   = get_theme_mod('contact_phone', '+91 88997 79926');
    $phone_clean = preg_replace('/[^0-9+]/', '', $phone_raw);
    $email       = get_theme_mod('contact_email', 'Info@taruktravels.com');
    $hero_img    = get_theme_mod('hero_bg_image', '');
    $logo_id     = get_theme_mod('custom_logo');
    $logo_url    = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : $hero_img;

    $same_as = array_values(array_filter([
        get_theme_mod('social_instagram', 'https://www.instagram.com/taruktravels/?hl=en'),
        get_theme_mod('google_map_link', 'https://maps.app.goo.gl/NbUr1m1rQMqrXWu79'),
        get_theme_mod('social_facebook', ''),
        get_theme_mod('social_twitter', ''),
        get_theme_mod('social_linkedin', ''),
    ]));

    // 1. Sitewide TravelAgency & LocalBusiness Schema
    $agency_schema = [
        '@context'           => 'https://schema.org',
        '@type'              => ['TravelAgency', 'LocalBusiness'],
        '@id'                => $site_url . '#travelagency',
        'name'               => $brand,
        'legalName'          => $brand . ' Tour & Travel Agency',
        'url'                => $site_url,
        'description'        => get_theme_mod('seo_home_desc', 'Taruk Travels is a premier 5.0-star rated tour operator based in Bemina, Srinagar, offering customized Kashmir and Ladakh tour packages, luxury houseboat bookings, and private car rentals with native drivers.'),
        'telephone'          => $phone_clean,
        'email'              => $email,
        'priceRange'         => '₹₹ - ₹₹₹',
        'currenciesAccepted' => 'INR',
        'paymentAccepted'    => 'Cash, Credit Card, Bank Transfer, UPI',
        'address'            => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Bilal Colony, Near Bemina Bridge, Housing Colony, Bemina',
            'addressLocality' => 'Srinagar',
            'addressRegion'   => 'Jammu and Kashmir',
            'postalCode'      => '190018',
            'addressCountry'  => 'IN',
        ],
        'geo'                => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => '34.0837',
            'longitude' => '74.7675',
        ],
        'openingHoursSpecification' => [
            [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens'     => '00:00',
                'closes'    => '23:59',
            ],
        ],
        'aggregateRating'    => [
            '@type'       => 'AggregateRating',
            'ratingValue' => '5.0',
            'reviewCount' => '120',
            'bestRating'  => '5',
            'worstRating' => '1',
        ],
        'areaServed'         => [
            ['@type' => 'City', 'name' => 'Srinagar'],
            ['@type' => 'AdministrativeArea', 'name' => 'Kashmir'],
            ['@type' => 'AdministrativeArea', 'name' => 'Ladakh'],
            ['@type' => 'TouristAttraction', 'name' => 'Gulmarg'],
            ['@type' => 'TouristAttraction', 'name' => 'Pahalgam'],
            ['@type' => 'TouristAttraction', 'name' => 'Sonamarg'],
            ['@type' => 'TouristAttraction', 'name' => 'Gurez Valley'],
        ],
        'sameAs'             => $same_as,
    ];

    if (!empty($logo_url)) {
        $agency_schema['logo'] = $logo_url;
    }
    if (!empty($hero_img)) {
        $agency_schema['image'] = $hero_img;
    }

    echo '<script type="application/ld+json">' . wp_json_encode($agency_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";

    // 2. TouristTrip + Product Schema on Single Tour Package Pages
    if (is_singular(['PackagesPosts', 'packagesposts'])) {
        $pkg_id       = get_queried_object_id();
        $pkg_price    = preg_replace('/[^0-9.]/', '', (string) get_post_meta($pkg_id, 'price', true));
        $pkg_duration = get_post_meta($pkg_id, 'duration', true);
        $pkg_location = get_post_meta($pkg_id, 'location', true);
        $pkg_img      = get_the_post_thumbnail_url($pkg_id, 'large') ?: $hero_img;
        $pkg_desc     = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $pkg_id)), 35, '...');

        $trip_schema = [
            '@context'    => 'https://schema.org',
            '@type'       => ['TouristTrip', 'Product'],
            'name'        => get_the_title($pkg_id) . (!empty($pkg_duration) ? ' (' . $pkg_duration . ')' : ''),
            'description' => !empty($pkg_desc) ? $pkg_desc : ('Customized ' . get_the_title($pkg_id) . ' with private cab, verified stays, and 24/7 native ground care by ' . $brand . '.'),
            'touristType' => ['Family', 'Couple', 'Honeymoon', 'Leisure Group'],
            'provider'    => [
                '@type'     => 'TravelAgency',
                'name'      => $brand,
                'telephone' => $phone_clean,
                'url'       => $site_url,
            ],
            'aggregateRating' => [
                '@type'       => 'AggregateRating',
                'ratingValue' => '5.0',
                'reviewCount' => '120',
                'bestRating'  => '5',
            ],
        ];

        if (!empty($pkg_img)) {
            $trip_schema['image'] = $pkg_img;
        }
        if (!empty($pkg_location)) {
            $trip_schema['itinerary'] = [
                '@type'       => 'Place',
                'name'        => $pkg_location,
            ];
        }
        if (!empty($pkg_price)) {
            $trip_schema['offers'] = [
                '@type'           => 'Offer',
                'priceCurrency'   => 'INR',
                'price'           => $pkg_price,
                'priceValidUntil' => date('Y') . '-12-31',
                'availability'    => 'https://schema.org/InStock',
                'url'             => get_permalink($pkg_id),
            ];
        }

        echo '<script type="application/ld+json">' . wp_json_encode($trip_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }

    // 3. FAQPage Schema on Homepage & Single Tour Package Pages
    if (is_front_page() || is_home() || is_singular(['PackagesPosts', 'packagesposts'])) {
        $faqs = get_posts([
            'post_type'      => 'faq',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'orderby'        => 'menu_order date',
            'order'          => 'ASC',
        ]);

        if (!empty($faqs)) {
            $faq_entities = [];
            foreach ($faqs as $f) {
                $ans = trim(wp_strip_all_tags($f->post_content));
                if (!empty($f->post_title) && !empty($ans)) {
                    $faq_entities[] = [
                        '@type'          => 'Question',
                        'name'           => $f->post_title,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => $ans,
                        ],
                    ];
                }
            }

            if (!empty($faq_entities)) {
                $faq_schema = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faq_entities,
                ];
                echo '<script type="application/ld+json">' . wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
            }
        }
    }

    // 4. BreadcrumbList Schema on Inner Pages, Single Packages & Archives
    if (!is_front_page() && !is_home() && !is_404()) {
        $crumbs = [
            [
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Home',
                'item'     => $site_url,
            ],
        ];
        $pos = 2;

        if (is_singular(['PackagesPosts', 'packagesposts'])) {
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => 'Tour Packages',
                'item'     => home_url('/#packages'),
            ];
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => get_the_title(),
                'item'     => get_permalink(),
            ];
        } elseif (is_singular()) {
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => get_the_title(),
                'item'     => get_permalink(),
            ];
        } elseif (is_archive()) {
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => wp_strip_all_tags(get_the_archive_title()),
                'item'     => get_pagenum_link(max(1, get_query_var('paged'))),
            ];
        }

        $breadcrumb_schema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $crumbs,
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($breadcrumb_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}
add_action('wp_head', 'webassets_output_json_ld_schemas', 2);

/* =========================================================================
 * 5. CLEAN NATIVE WORDPRESS XML SITEMAP & ROBOTS.TXT (Zero Plugin Needed)
 * ========================================================================= */
// Keep only high-value indexable post types in /wp-sitemap.xml
add_filter('wp_sitemaps_post_types', function ($post_types) {
    $exclude = ['inquiries', 'KeywordsPosts', 'keywordsposts', 'ReviewPosts', 'reviewposts', 'testimonials', 'faq'];
    foreach ($exclude as $pt) {
        unset($post_types[$pt]);
    }
    return $post_types;
});

// Remove users sitemap to prevent username enumeration
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    if ($name === 'users') {
        return false;
    }
    return $provider;
}, 10, 2);

// Output clean robots.txt referencing native /wp-sitemap.xml
add_filter('robots_txt', function ($output, $public) {
    if ('0' == $public) {
        return $output;
    }
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /wp-admin/',
        'Allow: /wp-admin/admin-ajax.php',
        '',
        'Sitemap: ' . home_url('/wp-sitemap.xml'),
    ];
    return implode("\n", $lines) . "\n";
}, 20, 2);
