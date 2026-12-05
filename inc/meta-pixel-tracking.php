<?php
/**
 * Meta Pixel, PixelYourSite & Conversions API (CAPI) Travel Funnel Tracker
 *
 * Designed to work seamlessly with the PixelYourSite plugin (or standalone
 * Customizer fallback) to train Meta's ad delivery algorithm and build
 * high-intent Lookalike / Custom Audiences for Kashmir travel packages:
 *
 * - ViewContent: Single Package views, Landing Page Packages section, Card clicks
 * - Search: Filter tab selections (Honeymoon / Family / Winter Snow / Gallery)
 * - TravelerEngaged & HighIntentTraveler: Active dwell time (15s / 30s / 60s) & Scroll Depth (50% / 75%)
 * - InitiateCheckout: Quote modal opens & Enquiry form engagement start
 * - Contact: WhatsApp & Phone call clicks (Browser + sendBeacon CAPI)
 * - Lead: Verified form submissions with SHA-256 Advanced Matching & Event Deduplication
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Check if PixelYourSite Facebook module is installed and enabled.
 */
function webassets_is_pys_facebook_active() {
    if (class_exists('\PixelYourSite\Facebook') && function_exists('\PixelYourSite\Facebook')) {
        try {
            $fb = \PixelYourSite\Facebook();
            if ($fb && $fb->enabled()) {
                $ids = (array) $fb->getOption('pixel_id');
                if (!empty(trim((string) ($ids[0] ?? '')))) {
                    return true;
                }
            }
        } catch (\Throwable $e) {
            // Fall through safely
        }
    }
    return false;
}

/**
 * Retrieve active Meta Pixel & CAPI configuration from PixelYourSite or Customizer fallback.
 */
function webassets_get_meta_pixel_config() {
    $pixel_id     = '';
    $capi_token   = '';
    $capi_enabled = false;
    $pys_active   = false;

    if (class_exists('\PixelYourSite\Facebook') && function_exists('\PixelYourSite\Facebook')) {
        try {
            $fb = \PixelYourSite\Facebook();
            if ($fb && $fb->enabled()) {
                $pys_active = true;
                $ids        = (array) $fb->getOption('pixel_id');
                $pixel_id   = trim((string) ($ids[0] ?? ''));
                if ($fb->isServerApiEnabled()) {
                    $capi_enabled = true;
                    $tokens       = (array) $fb->getOption('server_access_api_token');
                    $capi_token   = trim((string) ($tokens[0] ?? ''));
                }
            }
        } catch (\Throwable $e) {
            // Fall through safely
        }
    }

    // Fallback: inspect PixelYourSite WP options directly if class isn't available in current context
    if (empty($pixel_id)) {
        $pys_opts = get_option('pys_facebook');
        if (empty($pys_opts)) {
            $pys_opts = get_option('pixelyoursite_facebook');
        }
        if (is_array($pys_opts)) {
            if (!empty($pys_opts['pixel_id'])) {
                $ids      = (array) $pys_opts['pixel_id'];
                $pixel_id = trim((string) ($ids[0] ?? ''));
            }
            if (empty($capi_token) && !empty($pys_opts['server_access_api_token'])) {
                $tokens       = (array) $pys_opts['server_access_api_token'];
                $capi_token   = trim((string) ($tokens[0] ?? ''));
                $capi_enabled = !empty($capi_token);
            }
        }
    }

    // Customizer fallback (used if PixelYourSite is not configured yet)
    if (empty($pixel_id)) {
        $pixel_id = trim((string) get_theme_mod('meta_pixel_id', ''));
    }
    if (empty($capi_token)) {
        $capi_token = trim((string) get_theme_mod('meta_capi_token', ''));
        if (!empty($capi_token)) {
            $capi_enabled = true;
        }
    }

    return [
        'pys_active'   => $pys_active,
        'pixel_id'     => $pixel_id,
        'capi_enabled' => $capi_enabled || !empty($capi_token),
        'capi_token'   => $capi_token,
    ];
}

/**
 * Parse a numeric INR value from a formatted price string like "11,500" or "₹12,500".
 */
function webassets_parse_inr_price($raw_price, $default = 12500.0) {
    $digits = preg_replace('/[^0-9.]/', '', (string) $raw_price);
    $val    = is_numeric($digits) ? floatval($digits) : 0.0;
    return ($val > 0) ? $val : floatval($default);
}

/**
 * Resolve package metadata (ID, title, numeric price, duration, location) by post ID or title/label.
 */
function webassets_extract_package_meta($package_ref = '') {
    $pkg_id       = 0;
    $pkg_title    = is_string($package_ref) ? trim($package_ref) : '';
    $pkg_price    = 12500.0;
    $pkg_duration = '';
    $pkg_location = 'Kashmir';

    if (is_numeric($package_ref) && intval($package_ref) > 0) {
        $post = get_post(intval($package_ref));
        if ($post && in_array(strtolower($post->post_type), ['packagesposts'], true)) {
            $pkg_id    = $post->ID;
            $pkg_title = $post->post_title;
        }
    } elseif (!empty($pkg_title)) {
        $packages = get_posts([
            'post_type'      => ['PackagesPosts', 'packagesposts'],
            'post_status'    => 'publish',
            'numberposts'    => 20,
        ]);
        $needle = strtolower($pkg_title);
        foreach ($packages as $p) {
            $p_title_low = strtolower($p->post_title);
            if ($p_title_low === $needle || strpos($needle, $p_title_low) !== false || strpos($p_title_low, $needle) !== false) {
                $pkg_id    = $p->ID;
                $pkg_title = $p->post_title;
                break;
            }
        }
    }

    if ($pkg_id > 0) {
        $pkg_price    = webassets_parse_inr_price(get_post_meta($pkg_id, 'price', true), 12500.0);
        $pkg_duration = (string) get_post_meta($pkg_id, 'duration', true);
        $pkg_location = (string) (get_post_meta($pkg_id, 'location', true) ?: 'Kashmir');
    }

    return [
        'id'       => $pkg_id,
        'title'    => $pkg_title ?: 'Custom Kashmir Tour Package',
        'price'    => $pkg_price,
        'duration' => $pkg_duration,
        'location' => $pkg_location,
    ];
}

/**
 * Get the visitor's real IP address safely behind proxies/CDNs.
 */
function webassets_get_visitor_ip() {
    $headers = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($headers as $key) {
        if (!empty($_SERVER[$key])) {
            $parts = explode(',', (string) $_SERVER[$key]);
            $ip    = trim($parts[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '';
}

/**
 * Normalize Indian/international phone digits for Meta SHA-256 hashing.
 */
function webassets_normalize_phone_for_meta($raw_phone) {
    $digits = preg_replace('/[^0-9]/', '', (string) $raw_phone);
    $digits = ltrim($digits, '0');
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }
    return $digits;
}

/**
 * Send a deduplicated Server-Side Meta Conversions API (CAPI) event.
 * Dispatches through PixelYourSite FacebookServer (if enabled) and/or direct Meta Graph API
 * with SHA-256 hashed user_data so Event Match Quality (EMQ) stays high.
 */
function webassets_send_meta_capi_event($event_name, $event_id, $custom_data = [], $user_data_raw = [], $event_source_url = '') {
    $cfg = webassets_get_meta_pixel_config();
    if (empty($cfg['pixel_id'])) {
        return false;
    }

    if (empty($event_source_url)) {
        $scheme           = is_ssl() ? 'https://' : 'http://';
        $host             = $_SERVER['HTTP_HOST'] ?? '';
        $uri              = $_SERVER['REQUEST_URI'] ?? '/';
        $event_source_url = $host ? ($scheme . $host . $uri) : home_url('/');
    }

    // 1. Dispatch via PixelYourSite Server API if available & enabled
    if ($cfg['pys_active'] && $cfg['capi_enabled'] && class_exists('\PixelYourSite\SingleEvent') && function_exists('\PixelYourSite\FacebookServer')) {
        try {
            $pys_event = new \PixelYourSite\SingleEvent('', '');
            if (!empty($custom_data)) {
                $pys_event->addParams($custom_data);
            }
            $pys_event->addPayload([
                'name'             => $event_name,
                'eventID'          => $event_id,
                'woo_order'        => 0,
                'edd_order'        => 0,
                'pixelIds'         => [$cfg['pixel_id']],
                'event_source_url' => $event_source_url,
            ]);
            \PixelYourSite\FacebookServer()->sendEventsNow([$pys_event]);
        } catch (\Throwable $e) {
            // Silently ignore if PYS internal structure varies
        }
    }

    // 2. Direct enriched Graph API call with hashed PII + fbp/fbc (deduplicated by identical event_id)
    if (!empty($cfg['capi_token'])) {
        $email = isset($user_data_raw['email']) ? strtolower(trim((string) $user_data_raw['email'])) : '';
        $phone = isset($user_data_raw['phone']) ? webassets_normalize_phone_for_meta($user_data_raw['phone']) : '';
        $name  = isset($user_data_raw['name']) ? trim((string) $user_data_raw['name']) : '';

        $fn = '';
        $ln = '';
        if (!empty($name)) {
            $name_parts = preg_split('/\s+/', strtolower($name), 2);
            $fn         = $name_parts[0] ?? '';
            $ln         = $name_parts[1] ?? '';
        }

        $ip = webassets_get_visitor_ip();
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $user_data = array_filter([
            'em'                => !empty($email) ? [hash('sha256', $email)] : null,
            'ph'                => !empty($phone) ? [hash('sha256', $phone)] : null,
            'fn'                => !empty($fn) ? [hash('sha256', $fn)] : null,
            'ln'                => !empty($ln) ? [hash('sha256', $ln)] : null,
            'country'           => [hash('sha256', 'in')],
            'client_ip_address' => !empty($ip) ? $ip : null,
            'client_user_agent' => !empty($ua) ? $ua : null,
            'fbp'               => !empty($_COOKIE['_fbp']) ? sanitize_text_field((string) $_COOKIE['_fbp']) : null,
            'fbc'               => !empty($_COOKIE['_fbc']) ? sanitize_text_field((string) $_COOKIE['_fbc']) : null,
        ]);

        $event_payload = [
            'event_name'       => sanitize_text_field($event_name),
            'event_time'       => time(),
            'event_id'         => sanitize_text_field($event_id),
            'event_source_url' => esc_url_raw($event_source_url),
            'action_source'    => 'website',
            'user_data'        => $user_data,
        ];
        if (!empty($custom_data)) {
            $event_payload['custom_data'] = $custom_data;
        }

        wp_remote_post(
            'https://graph.facebook.com/v20.0/' . rawurlencode($cfg['pixel_id']) . '/events?access_token=' . rawurlencode($cfg['capi_token']),
            [
                'method'   => 'POST',
                'headers'  => ['Content-Type' => 'application/json'],
                'body'     => wp_json_encode(['data' => [$event_payload]]),
                'timeout'  => 5,
                'blocking' => false,
            ]
        );
    }

    return true;
}

/**
 * Lightweight CAPI beacon endpoint for browser micro-conversions
 * (ViewContent, Contact, InitiateCheckout, HighIntentTraveler)
 * so adblockers or immediate WhatsApp/tel app switches never drop conversions.
 */
function webassets_ajax_meta_capi() {
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'webassets_meta_capi_nonce')) {
        wp_send_json_error(['message' => 'Invalid nonce'], 403);
    }

    $allowed_events = ['ViewContent', 'Search', 'InitiateCheckout', 'Contact', 'HighIntentTraveler', 'TravelerEngaged', 'DestinationViewed'];
    $event_name     = isset($_POST['event_name']) ? sanitize_text_field(wp_unslash($_POST['event_name'])) : '';
    $event_id       = isset($_POST['event_id']) ? sanitize_text_field(wp_unslash($_POST['event_id'])) : '';
    $source_url     = isset($_POST['event_source_url']) ? esc_url_raw(wp_unslash($_POST['event_source_url'])) : '';

    if (empty($event_name) || empty($event_id) || !in_array($event_name, $allowed_events, true)) {
        wp_send_json_error(['message' => 'Invalid event'], 400);
    }

    $custom_data = [];
    if (!empty($_POST['custom_data'])) {
        $decoded = json_decode(wp_unslash((string) $_POST['custom_data']), true);
        if (is_array($decoded)) {
            foreach ($decoded as $k => $v) {
                $clean_k = sanitize_key((string) $k);
                if (is_array($v)) {
                    $custom_data[$clean_k] = array_map('sanitize_text_field', $v);
                } elseif (is_numeric($v)) {
                    $custom_data[$clean_k] = $v + 0;
                } else {
                    $custom_data[$clean_k] = sanitize_text_field((string) $v);
                }
            }
        }
    }

    webassets_send_meta_capi_event($event_name, $event_id, $custom_data, [], $source_url);
    wp_send_json_success(['sent' => true]);
}
add_action('wp_ajax_webassets_meta_capi', 'webassets_ajax_meta_capi');
add_action('wp_ajax_nopriv_webassets_meta_capi', 'webassets_ajax_meta_capi');

/**
 * Build dynamic tracking payload localized to frontend JS (`window.tarukMetaTracking`).
 * Also dispatches Server-Side ViewContent on single package pages with shared eventID.
 */
function webassets_get_localized_meta_tracking_data() {
    $cfg          = webassets_get_meta_pixel_config();
    $packages     = get_posts([
        'post_type'   => ['PackagesPosts', 'packagesposts'],
        'post_status' => 'publish',
        'numberposts' => 20,
    ]);
    $pkg_catalog  = [];
    $all_pkg_ids  = [];

    foreach ($packages as $p) {
        $p_price = webassets_parse_inr_price(get_post_meta($p->ID, 'price', true), 12500.0);
        $p_dur   = (string) get_post_meta($p->ID, 'duration', true);
        $p_loc   = (string) get_post_meta($p->ID, 'location', true);
        $pkg_catalog[] = [
            'id'       => 'pkg_' . $p->ID,
            'postId'   => $p->ID,
            'title'    => $p->post_title,
            'price'    => $p_price,
            'duration' => $p_dur,
            'location' => $p_loc,
        ];
        $all_pkg_ids[] = 'pkg_' . $p->ID;
    }

    $page_type = 'page';
    if (is_front_page() || is_home()) {
        $page_type = 'landing_page';
    } elseif (is_singular(['PackagesPosts', 'packagesposts'])) {
        $page_type = 'single_package';
    } elseif (is_page_template('template-thankyou.php') || is_page('thank-you')) {
        $page_type = 'thank_you';
    }

    $single_package = null;
    if ($page_type === 'single_package') {
        $pkg_id    = get_queried_object_id();
        $pkg_meta  = webassets_extract_package_meta($pkg_id);
        $vc_eid    = 'vc_pkg_' . $pkg_id . '_' . substr(md5(uniqid((string) $pkg_id, true)), 0, 8);
        $single_package = [
            'id'          => 'pkg_' . $pkg_id,
            'postId'      => $pkg_id,
            'title'       => $pkg_meta['title'],
            'price'       => $pkg_meta['price'],
            'duration'    => $pkg_meta['duration'],
            'location'    => $pkg_meta['location'],
            'eventId'     => $vc_eid,
        ];

        // Fire Server-Side ViewContent immediately on single package load (deduplicates with browser JS via $vc_eid)
        webassets_send_meta_capi_event('ViewContent', $vc_eid, [
            'content_name'     => $pkg_meta['title'],
            'content_category' => 'Kashmir Tour Packages',
            'content_ids'      => ['pkg_' . $pkg_id],
            'content_type'     => 'product',
            'value'            => $pkg_meta['price'],
            'currency'         => 'INR',
            'destination'      => $pkg_meta['location'],
        ]);
    }

    return [
        'ajaxUrl'       => admin_url('admin-ajax.php'),
        'capiNonce'     => wp_create_nonce('webassets_meta_capi_nonce'),
        'pixelId'       => $cfg['pixel_id'],
        'pysActive'     => $cfg['pys_active'],
        'capiEnabled'   => $cfg['capi_enabled'],
        'pageType'      => $page_type,
        'allPackageIds' => $all_pkg_ids,
        'packageCatalog'=> $pkg_catalog,
        'singlePackage' => $single_package,
        'defaultValue'  => 12500,
        'currency'      => 'INR',
    ];
}
