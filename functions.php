<?php
/**
 * WebAssets Taruk Travels — Theme Functions & Core Engine
 *
 * Strictly follows the WebAssets Theme Development Guidelines (SOP):
 * - Zero page builders, zero third-party plugins required
 * - Golden Customizer API for all global branding & Canonical NAP
 * - Modular CPTs, Meta Boxes, Native SEO/Schema, AJAX forms & SMTP loaded from /inc/
 * - Core Web Vitals optimizations (script deferral, emoji bloat removal)
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================================================
 * 1. NAV WALKER & THEME SETUP
 * ========================================================================= */
function webassets_register_navwalker() {
    $walker = get_template_directory() . '/wp_bootstrap_navwalker.php';
    if (file_exists($walker)) {
        require_once $walker;
    }
}
add_action('after_setup_theme', 'webassets_register_navwalker');

function webassets_theme_setup() {
    add_theme_support('custom-logo', [
        'height'      => 100,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => ['site-title', 'site-description'],
    ]);

    add_theme_support('menus');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('custom-background', [
        'default-color' => 'FFFFFF',
    ]);

    register_nav_menus([
        'header-menu'         => __('Header Menu', 'webassets'),
        'footer-menu'         => __('Footer Menu (Important Links)', 'webassets'),
        'footer-destinations' => __('Footer Destinations Menu', 'webassets'),
        'company-links'       => __('Company Links', 'webassets'),
        'footer-strip-links'  => __('Footer Strip Links', 'webassets'),
    ]);
}
add_action('after_setup_theme', 'webassets_theme_setup');

/**
 * Automatically attach .kht-nav-link to header menu anchor tags
 */
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'header-menu') {
        $existing = isset($atts['class']) ? trim($atts['class']) : '';
        $atts['class'] = trim($existing . ' kht-nav-link');
    }
    return $atts;
}, 10, 3);

/* =========================================================================
 * 2. ENQUEUE THEME STYLES & SCRIPTS + CORE WEB VITALS POLISH
 * ========================================================================= */
function webassets_enqueue_assets() {
    $theme_uri = get_template_directory_uri();
    $ver       = '1.2.2';

    // Google Fonts (Single clean load)
    wp_enqueue_style(
        'webassets-google-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap',
        [],
        null
    );

    // Font Awesome 6.5.1 (Single clean load)
    wp_enqueue_style(
        'webassets-fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        [],
        '6.5.1'
    );

    // Core Vendor & Template CSS from /assets/css/
    wp_enqueue_style('webassets-bootstrap', $theme_uri . '/assets/css/bootstrap.min.css', [], $ver);
    wp_enqueue_style('webassets-swiper', $theme_uri . '/assets/css/swiper-bundle.min.css', [], $ver);
    wp_enqueue_style('webassets-magnific', $theme_uri . '/assets/css/magnific-popup.min.css', [], $ver);
    wp_enqueue_style('webassets-animate', $theme_uri . '/assets/css/animate.css', [], $ver);
    wp_enqueue_style('webassets-pe-icon', $theme_uri . '/assets/css/pe-icon-7-stroke.css', [], $ver);
    wp_enqueue_style('webassets-landing', $theme_uri . '/assets/css/style.css', ['webassets-bootstrap', 'webassets-swiper', 'webassets-magnific'], $ver);
    wp_enqueue_style('webassets-style', get_stylesheet_uri(), ['webassets-landing'], $ver);

    // Scripts (Using WordPress core jQuery — no duplicate jQuery!)
    wp_enqueue_script('jquery');
    wp_enqueue_script('webassets-bootstrap-js', $theme_uri . '/assets/js/bootstrap.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-swiper-js', $theme_uri . '/assets/js/swiper-bundle.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-scrollto', $theme_uri . '/assets/js/jquery.scrollTo-min.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-magnific', $theme_uri . '/assets/js/jquery.magnific-popup.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-nav', $theme_uri . '/assets/js/jquery.nav.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-wow', $theme_uri . '/assets/js/wow.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-plugins', $theme_uri . '/assets/js/plugins.js', ['jquery'], $ver, true);
    wp_enqueue_script('webassets-custom', $theme_uri . '/assets/js/custom.js', ['jquery', 'webassets-bootstrap-js', 'webassets-swiper-js'], $ver, true);

    // Meta Pixel & Conversions API Travel Funnel Tracker (Compatible with PixelYourSite)
    wp_enqueue_script('webassets-meta-tracking', $theme_uri . '/assets/js/meta-tracking.js', ['jquery'], $ver, true);
    if (function_exists('webassets_get_localized_meta_tracking_data')) {
        wp_localize_script('webassets-meta-tracking', 'tarukMetaTracking', webassets_get_localized_meta_tracking_data());
    }

    // Native AJAX Enquiry Forms & GA4 Conversion Tracking
    wp_enqueue_script('webassets-enquiry-forms', $theme_uri . '/assets/js/enquiry-forms.js', ['jquery', 'webassets-meta-tracking'], $ver, true);
    wp_localize_script('webassets-enquiry-forms', 'webassetsEnquiry', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('webassets_enquiry_nonce'),
    ]);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'webassets_enqueue_assets');

/**
 * Defer non-critical scripts for better Core Web Vitals (INP / LCP)
 */
function webassets_defer_non_critical_scripts($tag, $handle, $src) {
    $defer_handles = [
        'webassets-scrollto',
        'webassets-magnific',
        'webassets-nav',
        'webassets-wow',
        'webassets-plugins',
        'webassets-custom',
    ];
    if (in_array($handle, $defer_handles, true) && strpos($tag, 'defer') === false) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'webassets_defer_non_critical_scripts', 10, 3);

/**
 * Remove unnecessary WordPress Emoji scripts/styles to save HTTP requests
 */
function webassets_disable_wp_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'webassets_disable_wp_emojis');

/* =========================================================================
 * 3. THE "GOLDEN CUSTOMIZER" BLOCK (Canonical NAP + Branding)
 * ========================================================================= */
function webassets_customize_register($wp_customize) {
    // 1. Footer Logo Section
    $wp_customize->add_section('footer_logo_section', [
        'title'    => __('Footer Logo', 'webassets'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('footer_logo', [
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'absint',
        'type'              => 'theme_mod',
    ]);

    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'footer_logo', [
        'label'     => __('Upload Footer Logo', 'webassets'),
        'section'   => 'footer_logo_section',
        'settings'  => 'footer_logo',
        'mime_type' => 'image',
    ]));

    // 2. Contact Email
    $wp_customize->add_setting('contact_email', [
        'default'           => 'Info@taruktravels.com',
        'sanitize_callback' => 'sanitize_email',
    ]);
    $wp_customize->add_control('contact_email', [
        'label'   => __('Contact Email', 'webassets'),
        'section' => 'title_tagline',
        'type'    => 'email',
    ]);

    // 3. Primary Contact Phone (Canonical NAP)
    $wp_customize->add_setting('contact_phone', [
        'default'           => '+91 88997 79926',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_phone', [
        'label'   => __('Primary Contact Phone', 'webassets'),
        'section' => 'title_tagline',
        'type'    => 'text',
    ]);

    // 4. Secondary / B2B Contact Phone
    $wp_customize->add_setting('contact_phone_sec', [
        'default'           => '+91 88992 22826',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_phone_sec', [
        'label'   => __('Secondary / B2B Phone', 'webassets'),
        'section' => 'title_tagline',
        'type'    => 'text',
    ]);

    // 5. Contact Address (Canonical NAP)
    $wp_customize->add_setting('contact_address', [
        'default'           => 'Bilal Colony, Near Bemina Bridge, Housing Colony, Bemina, Srinagar, Jammu and Kashmir – 190018, India',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_address', [
        'label'   => __('Contact Address', 'webassets'),
        'section' => 'title_tagline',
        'type'    => 'text',
    ]);

    // 6. Google Map Link
    $wp_customize->add_setting('google_map_link', [
        'default'           => 'https://maps.app.goo.gl/NbUr1m1rQMqrXWu79',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('google_map_link', [
        'label'   => __('Google Map Link', 'webassets'),
        'section' => 'title_tagline',
        'type'    => 'url',
    ]);

    // 7. Secondary / B2B Email
    $wp_customize->add_setting('contact_email_2', [
        'default'           => 'b2b@taruktravels.com',
        'sanitize_callback' => 'sanitize_email',
    ]);
    $wp_customize->add_control('contact_email_2', [
        'label'   => __('B2B / Support Email', 'webassets'),
        'section' => 'title_tagline',
        'type'    => 'email',
    ]);

    // 8. Social & Directory Profile Links
    $socials = [
        'instagram' => ['Instagram URL', 'https://www.instagram.com/taruktravels/?hl=en'],
        'justdial'  => ['Justdial Verified Profile URL', 'https://www.justdial.com/Srinagar/Taruk-Travels-Housing-Colony/9999PX194-X194-250304200945-J1U5_BZDET'],
        'facebook'  => ['Facebook URL', ''],
        'twitter'   => ['Twitter / X URL', ''],
        'linkedin'  => ['LinkedIn URL', ''],
        'whatsapp'  => ['WhatsApp URL (optional override)', ''],
    ];

    foreach ($socials as $key => $cfg) {
        $wp_customize->add_setting('social_' . $key, [
            'default'           => $cfg[1],
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control('social_' . $key, [
            'label'   => __($cfg[0], 'webassets'),
            'section' => 'title_tagline',
            'type'    => 'url',
        ]);
    }
}
add_action('customize_register', 'webassets_customize_register');

/**
 * Helper: Return Footer Logo URL from Customizer
 */
function get_footer_logo() {
    $footer_logo_id = get_theme_mod('footer_logo');
    if ($footer_logo_id) {
        return wp_get_attachment_image_url($footer_logo_id, 'full');
    }
    // Fallback to static theme asset (matches main site Taruk-Travels)
    return get_template_directory_uri() . '/assets/img/taruk-logo-white.png';
}

/**
 * Helper: Clean phone digits for tel: and wa.me links
 */
function webassets_get_phone_digits($phone = '') {
    if (empty($phone)) {
        $phone = get_theme_mod('contact_phone', '+91 88997 79926');
    }
    $digits = preg_replace('/[^0-9]/', '', $phone);
    return !empty($digits) ? $digits : '918899779926';
}

/* =========================================================================
 * 4. STANDARD SIDEBAR REGISTRATIONS
 * ========================================================================= */
function webassets_sidebar_registration() {
    register_sidebar([
        'name'          => __('Main Sidebar', 'webassets'),
        'id'            => 'sidebar',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);

    for ($i = 1; $i <= 4; $i++) {
        register_sidebar([
            'name'          => sprintf(__('Footer %d', 'webassets'), $i),
            'id'            => 'footer-' . $i,
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="kht-footer-heading">',
            'after_title'   => '</h3>',
        ]);
    }
}
add_action('widgets_init', 'webassets_sidebar_registration');

/* =========================================================================
 * 5. SECURITY & COMMENT SPAM PREVENTION
 * ========================================================================= */
function webassets_add_recaptcha_to_submit_field($submit_field, $args) {
    $site_key = get_theme_mod('recaptcha_site_key', '');
    if (!empty($site_key)) {
        $recaptcha_html = '<div class="form-input" style="margin-bottom: 16px;">
            <div class="g-recaptcha" data-sitekey="' . esc_attr($site_key) . '"></div>
        </div>';
        return $recaptcha_html . $submit_field;
    }
    return $submit_field;
}
add_filter('comment_form_submit_field', 'webassets_add_recaptcha_to_submit_field', 10, 2);

add_filter('rest_allow_anonymous_comments', '__return_false');

add_filter('xmlrpc_methods', function ($methods) {
    unset($methods['pingback.ping']);
    return $methods;
});

/* =========================================================================
 * 6. MODULAR /inc/ LOADER (CPTs, SEO/Schema, Forms, SMTP & Customizer)
 * ========================================================================= */
$webassets_inc_files = [
    '/inc/package-functions.php',
    '/inc/service-functions.php',
    '/inc/destination-functions.php',
    '/inc/gallery-functions.php',
    '/inc/keyword-functions.php',
    '/inc/accreditation-functions.php',
    '/inc/testimonial-functions.php',
    '/inc/faq-functions.php',
    '/inc/inquiry-functions.php',
    '/inc/meta-pixel-tracking.php',
    '/inc/smtp-config.php',
    '/inc/form-handler.php',
    '/inc/homepage-customizer.php',
    '/inc/seo-functions.php',
];

foreach ($webassets_inc_files as $inc_file) {
    $full_path = get_template_directory() . $inc_file;
    if (file_exists($full_path)) {
        require_once $full_path;
    }
}

/* =========================================================================
 * 7. LIVE ASSET URL AUTO-NORMALIZATION
 * Automatically maps local development asset URLs to the active site_url()
 * so hero banners, popup backgrounds, destinations & gallery images never
 * break when transitioning between local and live production environments.
 * ========================================================================= */
function webassets_normalize_url($url) {
    if (empty($url) || !is_string($url)) {
        return $url;
    }
    if (strpos($url, 'localhost') !== false || strpos($url, '127.0.0.1') !== false) {
        $search = [
            'http://localhost/Taruk%20landing',
            'http://localhost/Taruk landing',
            'https://localhost/Taruk%20landing',
            'https://localhost/Taruk landing',
            'http://127.0.0.1/Taruk%20landing',
            'http://127.0.0.1/Taruk landing',
        ];
        return str_replace($search, site_url(), $url);
    }
    return $url;
}
add_filter('theme_mod_hero_bg_image', 'webassets_normalize_url');
add_filter('theme_mod_about_image', 'webassets_normalize_url');
add_filter('theme_mod_popup_bg_image', 'webassets_normalize_url');

/**
 * Automatically maps navigation menu URLs to the active site_url()
 * Works seamlessly whether on localhost or live domain, on the homepage or subpages.
 */
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    if (!empty($atts['href'])) {
        $atts['href'] = webassets_normalize_url($atts['href']);
    }
    return $atts;
}, 10, 3);
