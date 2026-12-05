# Meta Pixel, PixelYourSite & Server-Side Conversions API (CAPI) — Reusable Implementation Blueprint

> **Purpose:** Complete, production-tested technical specification and copy-paste codebase for implementing full-funnel **Meta Pixel (Browser)** + **Meta Conversions API (Server-Side CAPI)** + **PixelYourSite Integration** + **SHA-256 Advanced Matching** + **Event Deduplication** on any WordPress theme or custom web landing page.
>
> **Origin:** Extracted from `WebAssets-Taruk-Landing` (combining GyanTara's server-side CAPI + Advanced Matching blueprint with Taruk Travels' full-funnel travel conversion & dwell-time telemetry).

---

## 1. Architecture Overview

Why standard Meta Pixel plugins alone lose 30%–50% of conversions on modern landing pages:
1. **Adblockers & iOS ITP** block `connect.facebook.net/fbevents.js` in the browser.
2. **Instant Redirects (`wa.me/...`, `tel:...`, `/thank-you/`)** cancel async `fbq()` requests before the browser finishes transmitting the beacon.
3. **Low Event Match Quality (EMQ)** happens when `Lead` / `InitiateCheckout` events lack hashed PII (`em`, `ph`, `fn`, `ln`), `_fbp`, and `_fbc` cookies.
4. **Cold Traffic / Poor Lookalike Training** happens when only `PageView` and final `Lead` are tracked — Meta's algorithm needs mid-funnel intent signals (`ViewContent`, `Search`, `TravelerEngaged`, `HighIntentTraveler`, `ScrollDepth`, `InitiateCheckout`, `Contact`).

### How This System Solves Every Gap

```text
Visitor Action (Browser)
  ├── 1. Browser Pixel: fbq('track', EventName, params, { eventID })
  │      └── Re-inits pixel with Advanced Matching (em, ph, fn, ln, fbp, fbc) on Lead
  │
  └── 2. Server-Side CAPI (Bypasses Adblockers & Redirect Drops)
         ├── Form Submit: PHP AJAX handler dispatches CAPI directly BEFORE returning JSON
         ├── Single Item Load: PHP template localizer dispatches CAPI on page render
         └── Instant Micro-Events (WhatsApp, Phone, Card Click, Quote Open, 60s Dwell):
                JS fires navigator.sendBeacon('/wp-admin/admin-ajax.php?action=webassets_meta_capi')
                └── WordPress dispatches Graph API v20.0 + PixelYourSite FacebookServer
                └── Shares the EXACT SAME `eventID` → Meta deduplicates 1:1 automatically!
```

### Key Architectural Rules
- **Never Double-Fire `PageView`:** If the **PixelYourSite** (`pixel-my-site`) plugin is installed and active, `header.php` skips its inline `fbevents.js` snippet and lets PixelYourSite own `fbq('init')` + `PageView`.
- **Auto-Discovery of Credentials:** `inc/meta-pixel-tracking.php` automatically reads Pixel ID and CAPI Access Token from PixelYourSite (`\PixelYourSite\Facebook()`, `pys_facebook`, `pixelyoursite_facebook`), with Customizer fallback fields (`meta_pixel_id`, `meta_capi_token`).
- **Non-Blocking CAPI Requests:** All server-to-Meta Graph API calls use `wp_remote_post(..., ['blocking' => false, 'timeout' => 5])` so users never experience slow form submissions.
- **250ms Redirect Buffer:** After AJAX form submission, `enquiry-forms.js` fires `fbq('track', 'Lead', ..., { eventID })` with Advanced Matching and waits `250ms` before redirecting to `https://wa.me/...` or `/thank-you/`.

---

## 2. Tracked Funnel Events & Meta Ads Audience Strategy

| Funnel Stage | Event Name | Type | Trigger Condition | CAPI Synced? | Deduplication Key | Purpose in Meta Ads Manager |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Awareness** | `PageView` | Standard | Automatic via PixelYourSite (or Customizer fallback) | Yes (via PYS) | PYS internal | Base pixel traffic |
| **Product / Package Interest** | `ViewContent` | Standard | 1. Single package page load (`single_package`)<br>2. Scrolling into `#packages` (`IntersectionObserver` 25%)<br>3. Clicking any package card link/image | Yes (PHP load + `sendBeacon`) | `vc_pkg_{id}_{rand}` / JS `eventId` | Retarget package viewers; train Dynamic/Catalog interest |
| **Category / Intent Niche** | `Search` | Standard | Clicking package category filter tabs (`.kht-persona-tab`) or gallery tabs (`.kht-gallery-tab`) | Browser | `search_{ts}` | Segment audiences by niche (e.g. Honeymoon vs Family) |
| **Stay / Dwell Quality** | `TravelerEngaged` | Custom | Active visible tab time reaches **15s** and **30s** (pauses when tab hidden) | Browser | `dwell_15` / `dwell_30` | Exclude bouncers from retargeting |
| **High-Intent Stay** | `HighIntentTraveler` | Custom | Active visible tab time reaches **60s** | Yes (`sendBeacon`) | `highintenttraveler_{ts}` | **Best seed for 1%–3% Lookalike Audiences** |
| **Reading Engagement** | `ScrollDepth` | Custom | Viewport scroll reaches **50%** and **75%** | Browser | `scroll_50` / `scroll_75` | Measure landing page quality & engagement |
| **Section Interest** | `DestinationViewed` / `ItineraryViewed` | Custom | `IntersectionObserver` (25%) enters `#destinations` / `#itinerary` | Yes (Destinations) | `destinationviewed_{ts}` | Mid-funnel content engagement |
| **Booking Intent Start** | `InitiateCheckout` | Standard | 1. Clicking any "Get Quote" / `#popup` trigger<br>2. First focus/change inside any `.kht-enquiry-form` | Yes (`sendBeacon`) | `initiatecheckout_{ts}` | High-intent mid-funnel conversion optimization |
| **Direct Contact** | `Contact` | Standard | Clicking any `wa.me`, `api.whatsapp.com`, or `tel:` link (includes `cta_location` & `contact_channel`) | Yes (`sendBeacon`) | `contact_{ts}` | Tracks offline-intent WhatsApp & Call leads |
| **Form Conversion** | `Lead` | Standard | Submitting any enquiry form (`inc/form-handler.php` + `enquiry-forms.js`) with SHA-256 PII | **Yes (Direct PHP)** | `lead_taruk_{post_id}` | **Primary Ad Campaign Conversion Objective** |
| **Confirmation** | `CompleteRegistration` | Standard | Landing on `/thank-you/?taruk_eid=...` after non-WhatsApp form submit | Browser | `reg_{taruk_eid}` | Secondary verification without double-counting `Lead` |

---

## 3. Complete File Inventory

### New Files Created
1. `inc/meta-pixel-tracking.php` — Core server-side CAPI engine, PixelYourSite bridge, SHA-256 normalizer/hasher, AJAX beacon receiver, and JS config localizer.
2. `assets/js/meta-tracking.js` — Frontend funnel tracker (`ViewContent`, `Search`, dwell timer, `ScrollDepth`, `InitiateCheckout`, `Contact`, `CompleteRegistration`, Advanced Matching, `sendBeacon` CAPI).

### Modified Files
3. `inc/form-handler.php` — Resolves package value, fires Server-Side CAPI `Lead` with SHA-256 PII, appends `taruk_eid` on Thank You redirect, returns `event_id` + metadata in JSON.
4. `assets/js/enquiry-forms.js` — Calls `window.TarukMetaTracker.trackLead(...)` with form PII and waits `250ms` before navigating.
5. `functions.php` — Requires `/inc/meta-pixel-tracking.php`, enqueues `assets/js/meta-tracking.js`, localizes `tarukMetaTracking`.
6. `header.php` — Disables fallback inline Pixel when PixelYourSite is active; adds `<noscript>` tag when using fallback.
7. `inc/homepage-customizer.php` — Adds optional fallback fields `meta_pixel_id` and `meta_capi_token`.
8. `index.php` — Adds `data-package-id`, `data-package-title`, and `data-package-price` to `.kht-master-card` and `.kht-card-btn-quote`.

---

## 4. Full Source Code Reference

### File 1: `inc/meta-pixel-tracking.php` (Complete File)

```php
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
```

---

### File 2: `assets/js/meta-tracking.js` (Complete File)

```javascript
/**
 * Taruk Travels — Meta Pixel & PixelYourSite Travel Funnel Tracker
 *
 * Captures high-signal travel intent for Meta Ads optimization & Lookalike Audiences:
 * 1. ViewContent     — Single package views, #packages collection view, package card clicks
 * 2. Search          — Category filter tabs & gallery filter selections
 * 3. TravelerEngaged — Active visible dwell time (15s, 30s) & ScrollDepth (50%, 75%)
 * 4. HighIntentTraveler — 60s active dwell time (synced to CAPI)
 * 5. InitiateCheckout   — "Get Quote" modal open & enquiry form start
 * 6. Contact            — WhatsApp & Phone call clicks across all CTAs (Browser + sendBeacon CAPI)
 * 7. Lead               — Form submissions with Advanced Matching & CAPI Event Deduplication
 */
(function ($) {
    'use strict';

    var cfg = window.tarukMetaTracking || {};
    var firedKeys = {};

    function genEventId(prefix) {
        return (prefix || 'evt') + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : '';
    }

    function normalizePhone(rawPhone) {
        var digits = String(rawPhone || '').replace(/[^0-9]/g, '').replace(/^0+/, '');
        if (digits.length === 10) {
            digits = '91' + digits;
        }
        return digits;
    }

    function findPackagePrice(pkgTitle) {
        if (!pkgTitle || !Array.isArray(cfg.packageCatalog)) {
            return cfg.defaultValue || 12500;
        }
        var needle = String(pkgTitle).toLowerCase().trim();
        for (var i = 0; i < cfg.packageCatalog.length; i++) {
            var item = cfg.packageCatalog[i];
            var title = String(item.title || '').toLowerCase();
            if (title === needle || needle.indexOf(title) !== -1 || title.indexOf(needle) !== -1) {
                return Number(item.price) || (cfg.defaultValue || 12500);
            }
        }
        return cfg.defaultValue || 12500;
    }

    function findPackageId(pkgTitle) {
        if (!pkgTitle || !Array.isArray(cfg.packageCatalog)) {
            return '';
        }
        var needle = String(pkgTitle).toLowerCase().trim();
        for (var i = 0; i < cfg.packageCatalog.length; i++) {
            var item = cfg.packageCatalog[i];
            var title = String(item.title || '').toLowerCase();
            if (title === needle || needle.indexOf(title) !== -1 || title.indexOf(needle) !== -1) {
                return item.id;
            }
        }
        return '';
    }

    /**
     * Re-init active Meta Pixel with user identity for higher Event Match Quality (EMQ).
     */
    function applyAdvancedMatching(userInfo) {
        if (typeof window.fbq !== 'function' || !userInfo) return;

        var adv = {};
        if (userInfo.email && String(userInfo.email).trim()) {
            adv.em = String(userInfo.email).toLowerCase().trim();
        }
        if (userInfo.phone) {
            var ph = normalizePhone(userInfo.phone);
            if (ph) adv.ph = ph;
        }
        if (userInfo.name && String(userInfo.name).trim()) {
            var parts = String(userInfo.name).trim().toLowerCase().split(/\s+/);
            if (parts[0]) adv.fn = parts[0];
            if (parts.length > 1) adv.ln = parts.slice(1).join(' ');
        }
        var fbp = getCookie('_fbp');
        var fbc = getCookie('_fbc');
        if (fbp) adv.fbp = fbp;
        if (fbc) adv.fbc = fbc;

        if (Object.keys(adv).length === 0) return;

        try {
            var activePixelId = cfg.pixelId || '';
            if (!activePixelId && typeof window.fbq.getState === 'function') {
                var state = window.fbq.getState();
                if (state && state.pixels && state.pixels.length > 0) {
                    activePixelId = state.pixels[0].id;
                }
            }
            if (activePixelId) {
                window.fbq('init', activePixelId, adv);
            }
        } catch (e) {
            // Safe fallback
        }
    }

    /**
     * Send server-side CAPI ping via navigator.sendBeacon / keepalive fetch
     * so rapid navigation (WhatsApp/Phone/Card click) never cancels tracking.
     */
    function sendServerCapiBeacon(eventName, eventId, customData) {
        if (!cfg.ajaxUrl || !cfg.capiNonce || !cfg.capiEnabled) return;

        try {
            var fd = new FormData();
            fd.append('action', 'webassets_meta_capi');
            fd.append('nonce', cfg.capiNonce);
            fd.append('event_name', eventName);
            fd.append('event_id', eventId);
            fd.append('event_source_url', window.location.href);
            fd.append('custom_data', JSON.stringify(customData || {}));

            if (navigator.sendBeacon) {
                navigator.sendBeacon(cfg.ajaxUrl, fd);
            } else if (window.fetch) {
                window.fetch(cfg.ajaxUrl, {
                    method: 'POST',
                    body: fd,
                    keepalive: true,
                    credentials: 'same-origin'
                }).catch(function () {});
            }
        } catch (e) {
            // Silently ignore network errors
        }
    }

    /**
     * Unified dispatcher: fires Browser fbq + optional CAPI beacon with shared eventID.
     */
    function trackMeta(method, eventName, params, opts) {
        opts = opts || {};
        var eventId = opts.eventID || genEventId(eventName.toLowerCase());

        if (opts.onceKey) {
            if (firedKeys[opts.onceKey]) return eventId;
            firedKeys[opts.onceKey] = true;
        }

        if (typeof window.fbq === 'function') {
            window.fbq(method, eventName, params || {}, { eventID: eventId });
        }

        if (opts.capi) {
            sendServerCapiBeacon(eventName, eventId, params || {});
        }

        return eventId;
    }

    /**
     * Determine human-readable CTA section for Contact / InitiateCheckout events.
     */
    function detectCtaContext($el) {
        if ($el.closest('.kht-master-card').length) {
            var $card = $el.closest('.kht-master-card');
            return {
                location: 'Package Card',
                pkgTitle: $card.attr('data-package-title') || $card.find('.kht-card-title').text().trim(),
                pkgId: $card.attr('data-package-id') || '',
                pkgPrice: Number($card.attr('data-package-price')) || 0
            };
        }
        if ($el.closest('.kht-pkg-sticky-sidebar').length) {
            return {
                location: 'Single Package Sidebar',
                pkgTitle: cfg.singlePackage ? cfg.singlePackage.title : '',
                pkgId: cfg.singlePackage ? cfg.singlePackage.id : '',
                pkgPrice: cfg.singlePackage ? Number(cfg.singlePackage.price) : 0
            };
        }
        if ($el.closest('.kht-hero-section').length) return { location: 'Hero Section' };
        if ($el.closest('.kht-header, .kht-navbar, header').length) return { location: 'Header Navbar' };
        if ($el.closest('#destinations').length) return { location: 'Destinations Section' };
        if ($el.closest('#gallery').length) return { location: 'Photo Gallery Section' };
        if ($el.closest('#itinerary').length) return { location: 'Day-by-Day Itinerary' };
        if ($el.closest('.kht-grand-vip-callout').length) return { location: 'Pre-Footer Callback Section' };
        if ($el.closest('.kht-quick-concierge-dock').length) return { location: 'Sticky Mobile Dock' };
        if ($el.closest('.kht-float-actions').length) return { location: 'Floating Concierge Button' };
        if ($el.closest('footer').length) return { location: 'Footer' };
        return { location: 'Landing Page CTA' };
    }

    // Public API for enquiry-forms.js
    window.TarukMetaTracker = {
        trackLead: function (serverData, userInfo) {
            applyAdvancedMatching(userInfo);

            var eventId = (serverData && serverData.event_id) ? serverData.event_id : genEventId('lead');
            var pkgName = (serverData && serverData.content_name) ? serverData.content_name : 'Kashmir Tour Enquiry';
            var pkgPrice = (serverData && serverData.value) ? Number(serverData.value) : findPackagePrice(pkgName);
            var pkgIds = (serverData && Array.isArray(serverData.content_ids) && serverData.content_ids.length)
                ? serverData.content_ids
                : (findPackageId(pkgName) ? [findPackageId(pkgName)] : []);

            var leadParams = {
                value: pkgPrice,
                currency: cfg.currency || 'INR',
                content_name: pkgName,
                content_category: 'Kashmir Tour Packages',
                content_type: 'product',
                form_source: (serverData && serverData.form_source) ? serverData.form_source : 'Website Enquiry'
            };
            if (pkgIds.length) {
                leadParams.content_ids = pkgIds;
            }

            // Browser Pixel event with exact same eventID sent by PHP CAPI for deduplication
            if (typeof window.fbq === 'function') {
                window.fbq('track', 'Lead', leadParams, { eventID: eventId });
            }
            return eventId;
        },
        trackCustom: trackMeta
    };

    $(document).ready(function () {
        /* -----------------------------------------------------------------
         * 1. PACKAGE VIEW TRACKING (Single Package Page & Collection Scroll)
         * ----------------------------------------------------------------- */
        if (cfg.pageType === 'single_package' && cfg.singlePackage) {
            trackMeta('track', 'ViewContent', {
                content_name: cfg.singlePackage.title,
                content_category: 'Kashmir Tour Packages',
                content_ids: [cfg.singlePackage.id],
                content_type: 'product',
                value: Number(cfg.singlePackage.price) || 12500,
                currency: cfg.currency || 'INR',
                destination: cfg.singlePackage.location || 'Kashmir'
            }, {
                eventID: cfg.singlePackage.eventId,
                onceKey: 'single_pkg_' + cfg.singlePackage.postId,
                capi: false // Already fired server-side on template load with matching eventId
            });
        }

        // Section visibility tracking on Landing Page (Packages, Destinations, Itinerary)
        if ('IntersectionObserver' in window) {
            var sectionObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    var id = entry.target.id;

                    if (id === 'packages') {
                        trackMeta('track', 'ViewContent', {
                            content_name: 'Janat e Kashmir Tour Packages',
                            content_category: 'Kashmir Tour Packages',
                            content_ids: Array.isArray(cfg.allPackageIds) ? cfg.allPackageIds : [],
                            content_type: 'product_group',
                            value: cfg.defaultValue || 12500,
                            currency: cfg.currency || 'INR'
                        }, { onceKey: 'view_packages_section', capi: true });
                    } else if (id === 'destinations') {
                        trackMeta('trackCustom', 'DestinationViewed', {
                            section: 'Iconic Kashmir Destinations',
                            content_category: 'Kashmir Travel'
                        }, { onceKey: 'view_destinations_section', capi: true });
                    } else if (id === 'itinerary') {
                        trackMeta('trackCustom', 'ItineraryViewed', {
                            section: 'Authentic 6-Day Kashmir Itinerary',
                            content_category: 'Kashmir Travel'
                        }, { onceKey: 'view_itinerary_section' });
                    }
                    sectionObserver.unobserve(entry.target);
                });
            }, { threshold: 0.25 });

            ['packages', 'destinations', 'itinerary'].forEach(function (secId) {
                var el = document.getElementById(secId);
                if (el) sectionObserver.observe(el);
            });
        }

        // Individual Package Card Click (opening full package itinerary)
        $(document).on('click', '.kht-master-card-media a, .kht-card-title a, .kht-card-btn-itinerary', function () {
            var $card = $(this).closest('.kht-master-card');
            var pkgTitle = $card.attr('data-package-title') || $card.find('.kht-card-title').text().trim();
            var pkgId = $card.attr('data-package-id') || findPackageId(pkgTitle);
            var pkgPrice = Number($card.attr('data-package-price')) || findPackagePrice(pkgTitle);

            trackMeta('track', 'ViewContent', {
                content_name: pkgTitle || 'Kashmir Tour Package',
                content_category: 'Kashmir Tour Packages',
                content_ids: pkgId ? [pkgId] : [],
                content_type: 'product',
                value: pkgPrice,
                currency: cfg.currency || 'INR'
            }, { capi: true });
        });

        // Persona & Gallery Filter Tab Clicks -> Meta Search signal
        $(document).on('click', '.kht-persona-tab, .kht-gallery-tab', function () {
            var label = $(this).text().trim();
            var filter = $(this).data('filter') || '';
            var isGallery = $(this).hasClass('kht-gallery-tab');
            trackMeta('track', 'Search', {
                search_string: label || filter,
                content_category: isGallery ? 'Kashmir Photo Gallery' : 'Kashmir Tour Package Filter'
            }, { capi: false });
        });

        /* -----------------------------------------------------------------
         * 2. ACTIVE DWELL TIME ("Who Stayed") & SCROLL DEPTH
         * ----------------------------------------------------------------- */
        var activeSeconds = 0;
        var dwellMilestones = [15, 30, 60];
        var dwellFired = {};

        var dwellInterval = window.setInterval(function () {
            if (document.visibilityState === 'hidden') return;
            activeSeconds += 1;

            dwellMilestones.forEach(function (sec) {
                if (activeSeconds >= sec && !dwellFired[sec]) {
                    dwellFired[sec] = true;
                    var eventName = (sec >= 60) ? 'HighIntentTraveler' : 'TravelerEngaged';
                    trackMeta('trackCustom', eventName, {
                        engaged_seconds: sec,
                        engaged_tier: sec + 's',
                        page_type: cfg.pageType || 'landing_page',
                        content_category: 'Kashmir Travel'
                    }, {
                        onceKey: 'dwell_' + sec,
                        capi: (sec >= 60)
                    });
                }
            });

            if (activeSeconds >= 60) {
                window.clearInterval(dwellInterval);
            }
        }, 1000);

        // Scroll Depth Milestones (50% & 75%)
        var scrollMilestones = [50, 75];
        var scrollFired = {};
        var scrollTicking = false;

        $(window).on('scroll.tarukMeta', function () {
            if (scrollTicking) return;
            scrollTicking = true;
            window.requestAnimationFrame(function () {
                var docHeight = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
                var pct = Math.round((window.scrollY / docHeight) * 100);

                scrollMilestones.forEach(function (milestone) {
                    if (pct >= milestone && !scrollFired[milestone]) {
                        scrollFired[milestone] = true;
                        trackMeta('trackCustom', 'ScrollDepth', {
                            percent_scrolled: milestone,
                            page_type: cfg.pageType || 'landing_page',
                            content_category: 'Kashmir Travel'
                        }, { onceKey: 'scroll_' + milestone });
                    }
                });
                scrollTicking = false;
            });
        });

        /* -----------------------------------------------------------------
         * 3. QUOTE MODAL & FORM START ("InitiateCheckout")
         * ----------------------------------------------------------------- */
        $(document).on('click', '[data-target="#popup"], [data-bs-target="#popup"], .kht-card-btn-quote', function () {
            var $btn = $(this);
            var ctx = detectCtaContext($btn);
            var pkgTitle = $btn.attr('data-package-title') || ctx.pkgTitle || 'Custom Kashmir Quote';
            var pkgPrice = Number($btn.attr('data-package-price')) || ctx.pkgPrice || findPackagePrice(pkgTitle);
            var pkgId = $btn.attr('data-package-id') || ctx.pkgId || findPackageId(pkgTitle);

            trackMeta('track', 'InitiateCheckout', {
                content_name: pkgTitle,
                content_category: 'Kashmir Tour Packages',
                content_ids: pkgId ? [pkgId] : [],
                content_type: 'product',
                value: pkgPrice,
                currency: cfg.currency || 'INR',
                num_items: 1,
                cta_location: ctx.location
            }, { capi: true });
        });

        // Track first interaction inside any enquiry form
        $(document).on('focus change', '.kht-enquiry-form input, .kht-enquiry-form select, .kht-enquiry-form textarea', function () {
            var $form = $(this).closest('.kht-enquiry-form');
            if ($form.data('taruk-ic-fired')) return;
            $form.data('taruk-ic-fired', true);

            var formSource = $form.find('input[name="form_source"]').val() || 'Website Form';
            var pkgField = $form.find('[name="selected_package"]').val() || (cfg.singlePackage ? cfg.singlePackage.title : 'Custom Kashmir Itinerary');
            var pkgPrice = findPackagePrice(pkgField);
            var pkgId = findPackageId(pkgField);

            trackMeta('track', 'InitiateCheckout', {
                content_name: pkgField,
                content_category: 'Kashmir Tour Packages',
                content_ids: pkgId ? [pkgId] : [],
                content_type: 'product',
                value: pkgPrice,
                currency: cfg.currency || 'INR',
                num_items: 1,
                form_source: formSource
            }, { onceKey: 'form_start_' + formSource, capi: true });
        });

        /* -----------------------------------------------------------------
         * 4. WHO CONTACTED — WHATSAPP & PHONE CALL CLICKS ("Contact")
         * ----------------------------------------------------------------- */
        $(document).on('click', 'a[href*="wa.me"], a[href*="api.whatsapp.com"]', function () {
            var $el = $(this);
            var ctx = detectCtaContext($el);
            var pkgTitle = ctx.pkgTitle || (cfg.singlePackage ? cfg.singlePackage.title : 'WhatsApp Inquiry');
            var pkgPrice = ctx.pkgPrice || (cfg.singlePackage ? Number(cfg.singlePackage.price) : findPackagePrice(pkgTitle));

            trackMeta('track', 'Contact', {
                content_name: pkgTitle,
                content_category: 'WhatsApp Enquiry',
                contact_channel: 'whatsapp',
                cta_location: ctx.location,
                value: pkgPrice,
                currency: cfg.currency || 'INR'
            }, { capi: true });
        });

        $(document).on('click', 'a[href^="tel:"]', function () {
            var $el = $(this);
            var ctx = detectCtaContext($el);
            var pkgTitle = ctx.pkgTitle || (cfg.singlePackage ? cfg.singlePackage.title : 'Phone Call Inquiry');
            var pkgPrice = ctx.pkgPrice || (cfg.singlePackage ? Number(cfg.singlePackage.price) : findPackagePrice(pkgTitle));

            trackMeta('track', 'Contact', {
                content_name: pkgTitle,
                content_category: 'Phone Call Enquiry',
                contact_channel: 'phone',
                cta_location: ctx.location,
                value: pkgPrice,
                currency: cfg.currency || 'INR'
            }, { capi: true });
        });

        /* -----------------------------------------------------------------
         * 5. THANK YOU PAGE SECONDARY CONFIRMATION ("CompleteRegistration")
         * ----------------------------------------------------------------- */
        if (cfg.pageType === 'thank_you') {
            var urlParams = new URLSearchParams(window.location.search);
            var leadEid = urlParams.get('taruk_eid');
            if (leadEid) {
                trackMeta('track', 'CompleteRegistration', {
                    content_name: 'Kashmir Tour Quote Confirmed',
                    content_category: 'Kashmir Tour Packages',
                    status: true,
                    currency: cfg.currency || 'INR'
                }, {
                    eventID: 'reg_' + leadEid,
                    onceKey: 'thankyou_reg_' + leadEid
                });
            }
        }
    });
})(jQuery);
```

---

### File 3: `inc/form-handler.php` (Server-Side `Lead` CAPI + Deduplicated JSON Response)

Inside `webassets_handle_enquiry_submission()` right after saving the inquiry CPT and sending email:

```php
    // 7. Resolve Package Value & Dispatch Deduplicated Server-Side Meta CAPI Lead
    $inquiry_id    = (!is_wp_error($post_id) && $post_id > 0) ? intval($post_id) : 0;
    $lead_event_id = 'lead_taruk_' . ($inquiry_id > 0 ? $inquiry_id : uniqid());
    $pkg_meta      = function_exists('webassets_extract_package_meta')
        ? webassets_extract_package_meta($package)
        : ['id' => 0, 'title' => ($package ?: $form_source), 'price' => 12500.0];

    $lead_content_name = !empty($package) ? $package : $pkg_meta['title'];
    $lead_content_ids  = !empty($pkg_meta['id']) ? ['pkg_' . $pkg_meta['id']] : [];
    $lead_value        = floatval($pkg_meta['price'] ?? 12500.0);

    if (function_exists('webassets_send_meta_capi_event')) {
        $capi_custom = [
            'value'            => $lead_value,
            'currency'         => 'INR',
            'content_name'     => $lead_content_name,
            'content_category' => 'Kashmir Tour Packages',
            'content_type'     => 'product',
            'form_source'      => $form_source,
        ];
        if (!empty($lead_content_ids)) {
            $capi_custom['content_ids'] = $lead_content_ids;
        }
        $referer_url = wp_get_referer() ?: home_url('/');
        webassets_send_meta_capi_event('Lead', $lead_event_id, $capi_custom, [
            'name'  => $name,
            'email' => $email,
            'phone' => $phone,
        ], $referer_url);
    }

    // On Thank You redirect:
    $redirect_url = add_query_arg('taruk_eid', $lead_event_id, $redirect_url);

    wp_send_json_success([
        'message'      => $success_msg,
        'redirect_url' => esc_url_raw($redirect_url),
        'inquiry_id'   => $inquiry_id,
        'event_id'     => $lead_event_id,
        'value'        => $lead_value,
        'currency'     => 'INR',
        'content_name' => $lead_content_name,
        'content_ids'  => $lead_content_ids,
        'form_source'  => $form_source,
    ]);
```

---

### File 4: `assets/js/enquiry-forms.js` (Browser `Lead` + Advanced Matching + Redirect Delay)

Inside `.kht-enquiry-form` AJAX `success`:

```javascript
// Fire Meta Pixel Lead with Advanced Matching & Deduplicated EventID
if (window.TarukMetaTracker && typeof window.TarukMetaTracker.trackLead === 'function') {
    window.TarukMetaTracker.trackLead(res.data || {}, {
        name: $form.find('[name="traveller_name"]').val() || '',
        phone: $form.find('[name="traveller_phone"]').val() || '',
        email: $form.find('[name="traveller_email"]').val() || ''
    });
}

if (res.data && res.data.redirect_url) {
    // Brief 250ms delay ensures browser Meta Pixel beacon completes before navigating
    setTimeout(function () {
        window.location.href = res.data.redirect_url;
    }, 250);
}
```

---

### File 5: `functions.php` (Loader & Localization)

1. Load `/inc/meta-pixel-tracking.php` inside the `/inc/` loader array:
```php
    '/inc/meta-pixel-tracking.php',
```
2. Enqueue `assets/js/meta-tracking.js` before `enquiry-forms.js` and localize `tarukMetaTracking`:
```php
    // Meta Pixel & Conversions API Travel Funnel Tracker (Compatible with PixelYourSite)
    wp_enqueue_script('webassets-meta-tracking', $theme_uri . '/assets/js/meta-tracking.js', ['jquery'], $ver, true);
    if (function_exists('webassets_get_localized_meta_tracking_data')) {
        wp_localize_script('webassets-meta-tracking', 'tarukMetaTracking', webassets_get_localized_meta_tracking_data());
    }

    // Native AJAX Enquiry Forms & GA4 Conversion Tracking
    wp_enqueue_script('webassets-enquiry-forms', $theme_uri . '/assets/js/enquiry-forms.js', ['jquery', 'webassets-meta-tracking'], $ver, true);
```

---

### File 6: `header.php` (Zero-Conflict PixelYourSite Guard)

```php
    <?php
    // Optional Meta Pixel Fallback from Customizer (Skipped automatically when PixelYourSite is active)
    $pys_active = function_exists('webassets_is_pys_facebook_active') && webassets_is_pys_facebook_active();
    $pixel_id   = trim(get_theme_mod('meta_pixel_id', ''));
    if (!$pys_active && !empty($pixel_id)) : ?>
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
            document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '<?php echo esc_js($pixel_id); ?>');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?php echo esc_attr($pixel_id); ?>&ev=PageView&noscript=1" alt="" /></noscript>
    <?php endif; ?>
```

---

### File 7: `inc/homepage-customizer.php` (Customizer Fallback Fields)

```php
    $add_field('meta_pixel_id', 'Meta Pixel ID (Fallback if PixelYourSite inactive)', 'webassets_tracking_section', '');
    $add_field('meta_capi_token', 'Meta Conversions API Token (Optional fallback)', 'webassets_tracking_section', '');
```

---

### File 8: `index.php` (Catalog Data Attributes on Product/Package Cards)

Add `data-*` attributes so JS reads exact IDs and numeric prices without brittle text scraping:

```php
$pkg_numeric_price = preg_replace('/[^0-9.]/', '', (string) $pkg_price);
?>
<div class="kht-master-card"
    data-persona="<?php echo esc_attr($pkg_slugs_str); ?>"
    data-package-id="pkg_<?php echo (int) $pkg_id; ?>"
    data-package-title="<?php echo esc_attr($pkg_title); ?>"
    data-package-price="<?php echo esc_attr($pkg_numeric_price ?: '12500'); ?>">
```
And on the quote button:
```php
<button type="button" class="kht-card-btn-quote"
    data-package-id="pkg_<?php echo (int) $pkg_id; ?>"
    data-package-title="<?php the_title_attribute(); ?>"
    data-package-price="<?php echo esc_attr($pkg_numeric_price ?: '12500'); ?>"
    data-toggle="modal" data-target="#popup" data-bs-toggle="modal" data-bs-target="#popup">
```

---

## 5. How to Replicate This System on Any New Website / App

When deploying this system to a different domain (e.g., **Hotel Booking**, **SaaS**, **NGO Donations**, **E-Commerce**, **Real Estate**, **Education**):

### Step 1: Map Your Industry Parameters
Replace the domain-specific identifiers in `inc/meta-pixel-tracking.php` and `assets/js/meta-tracking.js`:
1. **Post Type / Catalog Source**: Change `PackagesPosts` → your CPT (`tour_packages`, `causes`, `properties`, `products`, `courses`).
2. **Price Meta Key & Default Value**: Change `get_post_meta($id, 'price', true)` and `12500.0` → your item price key and currency (`INR` / `USD`).
3. **Section IDs & Selectors**: Update CSS selectors in `assets/js/meta-tracking.js`:
   - Collection container (`#packages`)
   - Card container (`.kht-master-card`)
   - Filter tabs (`.kht-persona-tab`)
   - Modal / Quote triggers (`[data-target="#popup"]`)
   - Lead form class (`.kht-enquiry-form`)
4. **Form Field Names**: Map `traveller_name`, `traveller_phone`, `traveller_email` in both `enquiry-forms.js` and `form-handler.php`.
5. **Phone Country Code**: In `webassets_normalize_phone_for_meta()` and JS `normalizePhone()`, adjust `'91'` if targeting a country outside India.
6. **Paid Payment Websites (like GyanTara Razorpay)**:
   - Fire `InitiateCheckout` with Advanced Matching right when the user clicks "Pay / Donate" before opening the payment gateway modal.
   - Fire `Purchase` (and `Donate` for NGOs) **both** on the verified server callback/receipt page (`wp_remote_post` CAPI with SHA-256 PII + `_fbp`/`_fbc`) **and** in the receipt page `<script>` using the exact `transaction_id` as `eventID`.

### Step 2: Replicating in Non-WordPress Apps (Laravel / Node / Next.js / Custom PHP)
1. **Keep the exact same two-channel pattern**:
   - Client JS generates `eventId`, fires `fbq(method, eventName, params, { eventID })`, and uses `navigator.sendBeacon('/api/meta-capi', ...)` for exit clicks (`wa.me`, `tel:`, outbound checkout).
   - Backend `/api/meta-capi` and form/order endpoints compute `hash('sha256', ...)` on normalized `em`, `ph`, `fn`, `ln`, attach `client_ip_address`, `client_user_agent`, `fbp`, `fbc`, and POST to `https://graph.facebook.com/v20.0/{PIXEL_ID}/events?access_token={TOKEN}` asynchronously.

---

## 6. Meta Events Manager & PixelYourSite Setup Checklist

1. **Install & Activate PixelYourSite (`pixel-my-site`)** in WordPress Admin.
2. Enter your **Meta Pixel ID** and **Conversions API (CAPI) Access Token** inside PixelYourSite → Meta Pixel settings, and enable **Conversions API**.
3. Verify zero duplicate `PageView` events using **Meta Pixel Helper** Chrome extension and **Events Manager → Test Events**.
4. Confirm deduplication status shows **"Deduplicated"** (Browser + Server both received with identical `Event ID`) on:
   - `ViewContent` (Single Package page)
   - `InitiateCheckout` (Quote button / Form focus)
   - `Contact` (WhatsApp & Call button clicks)
   - `Lead` (Form submissions)
5. **Build High-Performing Custom & Lookalike Audiences**:
   - **Audience A (Hot Leads):** `Lead` OR `Contact` in last 30–180 days (exclude from cold prospecting!).
   - **Audience B (Retargeting Pool):** `ViewContent` OR `HighIntentTraveler` (60s+) OR `InitiateCheckout` in last 14–30 days (exclude Audience A).
   - **Lookalike Audiences:** Create **1% and 1%–3% Lookalikes** from `Lead` (highest value) and `HighIntentTraveler` (largest volume high-quality seed).
6. **Campaign Optimization Goal:** Set Sales / Leads Ad Sets to optimize for **`Lead`** (and optionally run a WhatsApp/Call secondary campaign optimizing for **`Contact`**).
