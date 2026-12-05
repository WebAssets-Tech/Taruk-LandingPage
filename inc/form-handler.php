<?php
/**
 * Native AJAX Enquiry Form Handler (Replaces Contact Form 7 & WPCF7 Redirect)
 *
 * Processes both Hero Itinerary Planner & Popup Offer Modal submissions:
 * - Nonce + Honeypot spam validation
 * - Sanitizes all inputs
 * - Logs every submission to the native 'inquiries' CPT
 * - Sends HTML notification email via wp_mail()
 * - Returns redirect URL to the Thank You page (for Google Ads conversion tracking)
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_handle_enquiry_submission() {
    // 1. Verify AJAX Nonce
    if (!check_ajax_referer('webassets_enquiry_nonce', 'nonce', false)) {
        wp_send_json_error(['message' => __('Security verification failed. Please refresh and try again.', 'webassets')], 403);
    }

    // 2. Honeypot Anti-Spam Check
    if (!empty($_POST['website_url'])) {
        wp_send_json_error(['message' => __('Spam submission blocked.', 'webassets')], 400);
    }

    // 3. Collect & Sanitize Fields
    $form_source = isset($_POST['form_source']) ? sanitize_text_field(wp_unslash($_POST['form_source'])) : 'Website Enquiry';
    $name        = isset($_POST['traveller_name']) ? sanitize_text_field(wp_unslash($_POST['traveller_name'])) : '';
    $email       = isset($_POST['traveller_email']) ? sanitize_email(wp_unslash($_POST['traveller_email'])) : '';
    $phone       = isset($_POST['traveller_phone']) ? sanitize_text_field(wp_unslash($_POST['traveller_phone'])) : '';
    $persons     = isset($_POST['num_persons']) ? sanitize_text_field(wp_unslash($_POST['num_persons'])) : '';
    $arrival     = isset($_POST['arrival_date']) ? sanitize_text_field(wp_unslash($_POST['arrival_date'])) : '';
    $message     = isset($_POST['traveller_message']) ? sanitize_textarea_field(wp_unslash($_POST['traveller_message'])) : '';
    $package     = isset($_POST['selected_package']) ? sanitize_text_field(wp_unslash($_POST['selected_package'])) : '';

    // 4. Required Field Validation
    if (empty($name) || empty($phone)) {
        wp_send_json_error(['message' => __('Please enter your name and phone number.', 'webassets')], 422);
    }

    if ($form_source === 'Hero Trip Planner' && !empty($_POST['require_email']) && !is_email($email)) {
        wp_send_json_error(['message' => __('Please enter a valid email address.', 'webassets')], 422);
    }

    // 5. Save Lead into Native 'inquiries' CPT
    $body_lines = [
        'Form Source: ' . $form_source,
        'Name: ' . $name,
        'Phone: ' . $phone,
        'Email: ' . ($email ?: 'Not provided'),
        'No. of Persons: ' . ($persons ?: 'Not specified'),
        'Date of Arrival: ' . ($arrival ?: 'Not specified'),
    ];
    if (!empty($package)) {
        $body_lines[] = 'Selected Package: ' . $package;
    }
    if (!empty($message)) {
        $body_lines[] = 'Message: ' . $message;
    }

    $post_id = wp_insert_post([
        'post_type'    => 'inquiries',
        'post_status'  => 'publish',
        'post_title'   => sprintf('%s — %s (%s)', $name, $phone, $form_source),
        'post_content' => implode("\n", $body_lines),
    ]);

    if (!is_wp_error($post_id) && $post_id > 0) {
        update_post_meta($post_id, '_inq_name', $name);
        update_post_meta($post_id, '_inq_phone', $phone);
        update_post_meta($post_id, '_inq_email', $email);
        update_post_meta($post_id, '_inq_persons', $persons);
        update_post_meta($post_id, '_inq_arrival', $arrival);
        update_post_meta($post_id, '_inq_source', $form_source);
        if (!empty($package)) {
            update_post_meta($post_id, '_inq_package', $package);
        }
    }

    // 6. Send Email Notification via wp_mail()
    $admin_email = get_option('taruk_smtp_admin_email', get_theme_mod('contact_email', get_option('admin_email')));
    if (!is_email($admin_email)) {
        $admin_email = get_option('admin_email');
    }

    $site_name = get_theme_mod('brand_name', 'Taruk Travels');
    $subject   = sprintf('[%s] New %s from %s', $site_name, $form_source, $name);

    $html_body  = '<div style="font-family:Arial,sans-serif;max-width:600px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">';
    $html_body .= '<div style="background:#015F69;color:#ffffff;padding:18px 24px;"><h2 style="margin:0;font-size:18px;">New Travel Enquiry — ' . esc_html($site_name) . '</h2></div>';
    $html_body .= '<div style="padding:20px 24px;color:#1e293b;font-size:14px;line-height:1.6;">';
    $html_body .= '<p><strong>Source:</strong> ' . esc_html($form_source) . '</p>';
    $html_body .= '<p><strong>Name:</strong> ' . esc_html($name) . '</p>';
    $html_body .= '<p><strong>Phone:</strong> ' . esc_html($phone) . '</p>';
    if (!empty($email)) {
        $html_body .= '<p><strong>Email:</strong> ' . esc_html($email) . '</p>';
    }
    if (!empty($persons)) {
        $html_body .= '<p><strong>No. of Persons:</strong> ' . esc_html($persons) . '</p>';
    }
    if (!empty($arrival)) {
        $html_body .= '<p><strong>Date of Arrival:</strong> ' . esc_html($arrival) . '</p>';
    }
    if (!empty($package)) {
        $html_body .= '<p><strong>Package Interest:</strong> ' . esc_html($package) . '</p>';
    }
    if (!empty($message)) {
        $html_body .= '<p><strong>Message:</strong><br>' . nl2br(esc_html($message)) . '</p>';
    }
    $html_body .= '</div></div>';

    $headers = ['Content-Type: text/html; charset=UTF-8'];
    if (is_email($email)) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    @wp_mail($admin_email, $subject, $html_body, $headers);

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

    // 8. Resolve Redirect URL (WhatsApp direct routing or Thank You Page)
    if (strpos($form_source, 'WhatsApp') !== false || !empty($_POST['whatsapp_direct'])) {
        $contact_phone = get_theme_mod('contact_phone', '+91 88997 79926');
        $wa_number     = function_exists('webassets_get_phone_digits') ? webassets_get_phone_digits($contact_phone) : preg_replace('/[^0-9]/', '', $contact_phone);
        $wa_msg_lines  = [
            'Hi ' . $site_name . '! I just requested a custom itinerary:',
            '• Name: ' . $name,
            '• Phone: ' . $phone,
        ];
        if (!empty($package)) {
            $wa_msg_lines[] = '• Circuit: ' . $package;
        }
        if (!empty($arrival)) {
            $wa_msg_lines[] = '• Travel Dates: ' . $arrival;
        }
        if (!empty($persons)) {
            $wa_msg_lines[] = '• Persons: ' . $persons;
        }
        if (!empty($message)) {
            $wa_msg_lines[] = '• Note: ' . $message;
        }
        $wa_msg_lines[] = '';
        $wa_msg_lines[] = 'Please share the custom PDF itinerary and direct rates.';
        
        $redirect_url = 'https://wa.me/' . $wa_number . '?text=' . rawurlencode(implode("\n", $wa_msg_lines));
        $success_msg  = __('Enquiry saved! Connecting to our Srinagar desk on WhatsApp...', 'webassets');
    } else {
        $thankyou_page_id = absint(get_theme_mod('thankyou_page_id', 172));
        $redirect_url     = $thankyou_page_id ? get_permalink($thankyou_page_id) : '';
        if (empty($redirect_url)) {
            $ty_page      = get_page_by_path('thank-you');
            $redirect_url = $ty_page ? get_permalink($ty_page->ID) : home_url('/thank-you/');
        }
        $redirect_url = add_query_arg('taruk_eid', $lead_event_id, $redirect_url);
        $success_msg  = __('Thank you! Your enquiry has been received. Redirecting...', 'webassets');
    }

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
}
add_action('wp_ajax_webassets_enquiry', 'webassets_handle_enquiry_submission');
add_action('wp_ajax_nopriv_webassets_enquiry', 'webassets_handle_enquiry_submission');
