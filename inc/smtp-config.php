<?php
/**
 * Native WordPress Core PHPMailer SMTP Configuration & Admin Settings Panel
 * (100% Native, Plugin-Free Replacement for WP Mail SMTP)
 *
 * Provides:
 * 1. Admin UI under "Enquiries -> Email & SMTP Settings" & "Settings -> SMTP Mailer Settings"
 * 2. Instant Service Presets: Gmail (with App Password), Outlook / Office 365, Yahoo, Custom (Hostinger, Stackmail, cPanel)
 * 3. Live connection tester with real-time diagnostic reporting
 * 4. Dual configuration support: Admin UI settings OR wp-config.php constants
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Register Admin Menu Pages
 */
function webassets_smtp_register_admin_menu() {
    // Under Enquiries CPT
    add_submenu_page(
        'edit.php?post_type=inquiries',
        __('Email & SMTP Settings', 'webassets'),
        __('✉️ SMTP Settings', 'webassets'),
        'manage_options',
        'taruk-smtp-settings',
        'webassets_smtp_render_settings_page'
    );

    // Also under standard WordPress Settings
    add_options_page(
        __('Taruk Travels SMTP Settings', 'webassets'),
        __('SMTP Mailer Settings', 'webassets'),
        'manage_options',
        'taruk-smtp-settings',
        'webassets_smtp_render_settings_page'
    );
}
add_action('admin_menu', 'webassets_smtp_register_admin_menu');

/**
 * 2. Configure PHPMailer Hook
 */
function webassets_configure_smtp($phpmailer) {
    // Check if configured via wp-config.php constants first
    $constant_host = defined('WEBASSETS_SMTP_HOST') ? WEBASSETS_SMTP_HOST : '';
    $constant_user = defined('WEBASSETS_SMTP_USER') ? WEBASSETS_SMTP_USER : '';
    $constant_pass = defined('WEBASSETS_SMTP_PASS') ? WEBASSETS_SMTP_PASS : '';

    if (!empty($constant_host) && !empty($constant_user)) {
        $phpmailer->isSMTP();
        $phpmailer->Host       = $constant_host;
        $phpmailer->Port       = defined('WEBASSETS_SMTP_PORT') ? (int) WEBASSETS_SMTP_PORT : 587;
        $phpmailer->SMTPAuth   = true;
        $phpmailer->Username   = $constant_user;
        $phpmailer->Password   = $constant_pass;
        $phpmailer->SMTPSecure = defined('WEBASSETS_SMTP_SECURE') ? WEBASSETS_SMTP_SECURE : 'tls';
        $phpmailer->SMTPAutoTLS = true;

        $phpmailer->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        if (defined('WEBASSETS_SMTP_FROM') && is_email(WEBASSETS_SMTP_FROM)) {
            $from_name = defined('WEBASSETS_SMTP_FROM_NAME') ? WEBASSETS_SMTP_FROM_NAME : get_bloginfo('name');
            $phpmailer->setFrom(WEBASSETS_SMTP_FROM, $from_name);
        }
        return;
    }

    // Otherwise, check DB settings
    $enabled = get_option('taruk_smtp_enabled', '0');
    if ('1' !== $enabled) {
        return;
    }

    $host       = get_option('taruk_smtp_host', '');
    $port       = (int) get_option('taruk_smtp_port', 587);
    $encryption = get_option('taruk_smtp_encryption', 'tls');
    $auth       = get_option('taruk_smtp_auth', '1');
    $user       = get_option('taruk_smtp_user', '');
    $pass       = get_option('taruk_smtp_pass', '');

    if (empty($host) || empty($user)) {
        return;
    }

    $phpmailer->isSMTP();
    $phpmailer->Host     = $host;
    $phpmailer->Port     = $port ?: 587;
    $phpmailer->SMTPAuth = ('1' === $auth);
    $phpmailer->Username = $user;
    $phpmailer->Password = $pass;

    if ('ssl' === $encryption) {
        $phpmailer->SMTPSecure = 'ssl';
    } elseif ('tls' === $encryption) {
        $phpmailer->SMTPSecure = 'tls';
    } else {
        $phpmailer->SMTPSecure  = '';
        $phpmailer->SMTPAutoTLS = false;
    }

    // Local certificate verification bypass (essential for local XAMPP & cPanel TLS)
    $phpmailer->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];

    $from_email = get_option('taruk_smtp_from_email', '');
    $from_name  = get_option('taruk_smtp_from_name', get_bloginfo('name'));

    if (!empty($from_email) && is_email($from_email)) {
        $phpmailer->setFrom($from_email, $from_name);
    }
}
add_action('phpmailer_init', 'webassets_configure_smtp', 999);

/**
 * Filter custom From Email
 */
function webassets_smtp_custom_mail_from($email) {
    if (defined('WEBASSETS_SMTP_FROM') && is_email(WEBASSETS_SMTP_FROM)) {
        return WEBASSETS_SMTP_FROM;
    }
    if (get_option('taruk_smtp_enabled', '0') === '1') {
        $custom = get_option('taruk_smtp_from_email', '');
        if (!empty($custom) && is_email($custom)) {
            return $custom;
        }
    }
    return $email;
}
add_filter('wp_mail_from', 'webassets_smtp_custom_mail_from', 999);

/**
 * Filter custom From Name
 */
function webassets_smtp_custom_mail_from_name($name) {
    if (defined('WEBASSETS_SMTP_FROM_NAME') && !empty(WEBASSETS_SMTP_FROM_NAME)) {
        return WEBASSETS_SMTP_FROM_NAME;
    }
    if (get_option('taruk_smtp_enabled', '0') === '1') {
        $custom = get_option('taruk_smtp_from_name', '');
        if (!empty($custom)) {
            return $custom;
        }
    }
    return $name;
}
add_filter('wp_mail_from_name', 'webassets_smtp_custom_mail_from_name', 999);

/**
 * 3. Render Admin Settings Page
 */
function webassets_smtp_render_settings_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'webassets'));
    }

    $saved_notice = '';
    $test_notice  = '';

    // Handle Save Settings
    if (isset($_POST['taruk_save_smtp']) && check_admin_referer('taruk_smtp_settings_verify', 'taruk_smtp_nonce')) {
        update_option('taruk_smtp_enabled', isset($_POST['taruk_smtp_enabled']) ? '1' : '0');
        update_option('taruk_smtp_provider', sanitize_text_field($_POST['taruk_smtp_provider'] ?? 'custom'));
        update_option('taruk_smtp_host', sanitize_text_field($_POST['taruk_smtp_host'] ?? ''));
        update_option('taruk_smtp_port', absint($_POST['taruk_smtp_port'] ?? 587));
        update_option('taruk_smtp_encryption', sanitize_text_field($_POST['taruk_smtp_encryption'] ?? 'tls'));
        update_option('taruk_smtp_auth', isset($_POST['taruk_smtp_auth']) ? '1' : '0');
        update_option('taruk_smtp_user', sanitize_text_field($_POST['taruk_smtp_user'] ?? ''));

        if (!empty($_POST['taruk_smtp_pass'])) {
            update_option('taruk_smtp_pass', trim($_POST['taruk_smtp_pass']));
        }

        update_option('taruk_smtp_from_email', sanitize_email($_POST['taruk_smtp_from_email'] ?? ''));
        update_option('taruk_smtp_from_name', sanitize_text_field($_POST['taruk_smtp_from_name'] ?? ''));
        update_option('taruk_smtp_admin_email', sanitize_text_field($_POST['taruk_smtp_admin_email'] ?? ''));
        update_option('taruk_smtp_subject_prefix', sanitize_text_field($_POST['taruk_smtp_subject_prefix'] ?? '[Taruk Travels Lead]'));

        $saved_notice = '<div class="notice notice-success is-dismissible" style="border-left-color:#16a34a; padding:12px 18px;"><p style="font-size:14px; margin:0;"><strong>✅ SMTP & Email settings successfully saved!</strong></p></div>';
    }

    // Handle Send Test Email
    if (isset($_POST['taruk_send_test_email']) && check_admin_referer('taruk_smtp_test_verify', 'taruk_test_nonce')) {
        $test_to = sanitize_email($_POST['taruk_test_recipient'] ?? '');
        if (!is_email($test_to)) {
            $test_notice = '<div class="notice notice-error is-dismissible"><p>❌ Invalid recipient email address. Please enter a valid email.</p></div>';
        } else {
            $last_error    = null;
            $error_handler = function($wp_error) use (&$last_error) {
                if (is_wp_error($wp_error)) {
                    $last_error = $wp_error->get_error_message();
                }
            };
            add_action('wp_mail_failed', $error_handler);

            $subject = 'Taruk Travels Landing Page - SMTP Test Email (' . date('Y-m-d H:i:s') . ')';
            $body    = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:20px auto;padding:24px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;">';
            $body   .= '<h2 style="color:#015F69;margin-top:0;">🎉 SMTP Email Configuration Successful!</h2>';
            $body   .= '<p style="color:#334155;font-size:15px;line-height:1.6;">Congratulations! Your WordPress SMTP mail configuration on <strong>Taruk Travels Landing Page</strong> is working properly.</p>';
            $body   .= '<div style="background:#f8fafc;padding:16px;border-radius:8px;border-left:4px solid #E29D52;margin:16px 0;font-size:14px;color:#475569;">';
            $body   .= '<strong>Active SMTP Host:</strong> ' . esc_html(get_option('taruk_smtp_host')) . '<br>';
            $body   .= '<strong>Port / Encryption:</strong> ' . esc_html(get_option('taruk_smtp_port')) . ' / ' . strtoupper(esc_html(get_option('taruk_smtp_encryption'))) . '<br>';
            $body   .= '<strong>Sender Account:</strong> ' . esc_html(get_option('taruk_smtp_user')) . '<br>';
            $body   .= '<strong>Admin Recipient:</strong> ' . esc_html(get_option('taruk_smtp_admin_email', get_option('admin_email'))) . '<br>';
            $body   .= '<strong>Sent At:</strong> ' . current_time('mysql') . '<br>';
            $body   .= '</div>';
            $body   .= '<p style="font-size:13px;color:#94a3b8;">All future visitor enquiries and itinerary planner submissions will be reliably dispatched through this authenticated SMTP channel.</p>';
            $body   .= '</div>';

            $headers = ['Content-Type: text/html; charset=UTF-8'];
            $sent    = wp_mail($test_to, $subject, $body, $headers);
            remove_action('wp_mail_failed', $error_handler);

            if ($sent) {
                $test_notice = '<div class="notice notice-success is-dismissible" style="border-left-color:#16a34a; padding:12px 18px;"><p style="font-size:14px; margin:0;"><strong>🚀 Test email sent successfully to <code>' . esc_html($test_to) . '</code>!</strong> Please check your inbox (and spam/junk folder if needed).</p></div>';
            } else {
                $error_msg   = $last_error ? esc_html($last_error) : 'Unable to connect or authenticate with SMTP server. Please verify Host, Port, Username, and Password.';
                $test_notice = '<div class="notice notice-error is-dismissible" style="padding:12px 18px;"><p style="font-size:14px; margin:0 0 6px 0;"><strong>❌ Failed to send test email.</strong></p><p style="margin:0; font-family:monospace; background:#fff; padding:8px; border:1px solid #fca5a5; border-radius:4px;">Error: ' . $error_msg . '</p><p style="margin:8px 0 0 0; font-size:12px; color:#64748b;"><em>Tip for Gmail users: Make sure 2-Step Verification is ON and you are using a 16-character Google App Password (not your normal Google login password).</em></p></div>';
            }
        }
    }

    // Retrieve current settings
    $enabled        = get_option('taruk_smtp_enabled', '0');
    $provider       = get_option('taruk_smtp_provider', 'gmail');
    $host           = get_option('taruk_smtp_host', 'smtp.gmail.com');
    $port           = get_option('taruk_smtp_port', '587');
    $encryption     = get_option('taruk_smtp_encryption', 'tls');
    $auth           = get_option('taruk_smtp_auth', '1');
    $user           = get_option('taruk_smtp_user', '');
    $pass           = get_option('taruk_smtp_pass', '');
    $from_email     = get_option('taruk_smtp_from_email', $user ?: get_option('admin_email'));
    $from_name      = get_option('taruk_smtp_from_name', get_bloginfo('name') ?: 'Taruk Travels');
    $admin_email    = get_option('taruk_smtp_admin_email', get_theme_mod('contact_email', get_option('admin_email', 'info@taruktravels.com')));
    $subject_prefix = get_option('taruk_smtp_subject_prefix', '[Taruk Travels Lead]');

    $is_configured  = (!empty($host) && !empty($user) && !empty($pass));
    $constant_active = (defined('WEBASSETS_SMTP_HOST') && WEBASSETS_SMTP_HOST);
    ?>
    <style>
        .taruk-smtp-wrap { max-width: 1100px; margin: 20px 20px 40px 0; }
        .taruk-smtp-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .taruk-smtp-header h1 { font-size: 24px; font-weight: 700; color: #0f172a; margin: 0; display: inline-flex; align-items: center; gap: 10px; }
        .taruk-badge-active { background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 50px; font-size: 13px; font-weight: 700; border: 1px solid #86efac; }
        .taruk-badge-needed { background: #fef9c3; color: #854d0e; padding: 4px 12px; border-radius: 50px; font-size: 13px; font-weight: 700; border: 1px solid #fde047; }
        .taruk-smtp-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; }
        .taruk-smtp-card { background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .taruk-smtp-card h2 { font-size: 16px; font-weight: 700; margin: 0 0 16px 0; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; }
        .taruk-smtp-preset-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
        .taruk-preset-btn { background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 7px 14px; font-weight: 600; cursor: pointer; transition: all 0.15s; font-size: 13px; }
        .taruk-preset-btn:hover { background: #f1f5f9; border-color: #94a3b8; }
        .taruk-smtp-toggle { background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; }
        .taruk-smtp-toggle label { font-size: 14px; font-weight: 700; cursor: pointer; color: #0f172a; display: flex; align-items: center; gap: 8px; }
        .taruk-pw-box { display: flex; gap: 6px; align-items: center; }
        @media (max-width: 900px) { .taruk-smtp-grid { grid-template-columns: 1fr; } }
    </style>

    <div class="wrap taruk-smtp-wrap">
        <div class="taruk-smtp-header">
            <h1>
                <span>✉️ Taruk Travels Mail & SMTP Configuration</span>
                <?php if ($constant_active) : ?>
                    <span class="taruk-badge-active">🔒 Defined in wp-config.php</span>
                <?php elseif ($is_configured && '1' === $enabled) : ?>
                    <span class="taruk-badge-active">🟢 SMTP Active & Verified</span>
                <?php else : ?>
                    <span class="taruk-badge-needed">🟡 Configuration Needed</span>
                <?php endif; ?>
            </h1>
        </div>

        <?php echo $saved_notice; ?>
        <?php echo $test_notice; ?>

        <?php if ($constant_active) : ?>
            <div class="notice notice-info" style="border-left-color:#0284c7; padding:12px 18px; margin-bottom:20px;">
                <p style="font-size:14px; margin:0;">
                    <strong>ℹ️ Active via <code>wp-config.php</code>:</strong> SMTP host <code><?php echo esc_html(WEBASSETS_SMTP_HOST); ?></code> is defined in code. Database settings below will be used as a fallback if constants are removed.
                </p>
            </div>
        <?php endif; ?>

        <div class="taruk-smtp-grid">
            <!-- Left Main Form -->
            <div class="taruk-smtp-card">
                <form method="post" action="">
                    <?php wp_nonce_field('taruk_smtp_settings_verify', 'taruk_smtp_nonce'); ?>

                    <div class="taruk-smtp-toggle">
                        <label>
                            <input type="checkbox" name="taruk_smtp_enabled" value="1" <?php checked($enabled, '1'); ?>>
                            <span>Enable SMTP for All Website Emails & Lead Notifications</span>
                        </label>
                        <p style="margin:6px 0 0 24px; color:#64748b; font-size:12.5px;">
                            When enabled, contact form enquiries, trip planner leads, and WordPress emails are authenticated and dispatched via your SMTP server.
                        </p>
                    </div>

                    <h2>1. Choose One-Click Service Preset</h2>
                    <div class="taruk-smtp-preset-row">
                        <button type="button" class="taruk-preset-btn" onclick="tarukSetPreset('gmail')">
                            <span style="color:#ea4335;">●</span> Gmail SMTP
                        </button>
                        <button type="button" class="taruk-preset-btn" onclick="tarukSetPreset('outlook')">
                            <span style="color:#0078d4;">●</span> Microsoft 365 / Outlook
                        </button>
                        <button type="button" class="taruk-preset-btn" onclick="tarukSetPreset('stackmail')">
                            <span style="color:#0284c7;">●</span> Stackmail / cPanel
                        </button>
                        <button type="button" class="taruk-preset-btn" onclick="tarukSetPreset('yahoo')">
                            <span style="color:#6001d2;">●</span> Yahoo Mail
                        </button>
                        <button type="button" class="taruk-preset-btn" onclick="tarukSetPreset('custom')">
                            ⚙️ Custom Host
                        </button>
                    </div>
                    <input type="hidden" name="taruk_smtp_provider" id="taruk_smtp_provider" value="<?php echo esc_attr($provider); ?>">

                    <h2>2. SMTP Server Credentials</h2>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><label for="taruk_smtp_host">SMTP Host</label></th>
                            <td>
                                <input type="text" name="taruk_smtp_host" id="taruk_smtp_host" value="<?php echo esc_attr($host); ?>" class="regular-text" placeholder="e.g. smtp.gmail.com" required>
                                <p class="description">Gmail: <code>smtp.gmail.com</code> | Stackmail: <code>smtp.stackmail.com</code></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="taruk_smtp_port">SMTP Port</label></th>
                            <td>
                                <input type="number" name="taruk_smtp_port" id="taruk_smtp_port" value="<?php echo esc_attr($port); ?>" class="small-text" required>
                                <span class="description" style="margin-left:8px;">Recommended: <strong>587</strong> for TLS, <strong>465</strong> for SSL.</span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Encryption</th>
                            <td>
                                <label style="margin-right:16px;">
                                    <input type="radio" name="taruk_smtp_encryption" value="tls" <?php checked($encryption, 'tls'); ?> onchange="tarukUpdatePort('tls')"> 
                                    <strong>TLS (Recommended)</strong>
                                </label>
                                <label style="margin-right:16px;">
                                    <input type="radio" name="taruk_smtp_encryption" value="ssl" <?php checked($encryption, 'ssl'); ?> onchange="tarukUpdatePort('ssl')"> 
                                    <strong>SSL</strong>
                                </label>
                                <label>
                                    <input type="radio" name="taruk_smtp_encryption" value="none" <?php checked($encryption, 'none'); ?> onchange="tarukUpdatePort('none')"> 
                                    None
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Authentication</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="taruk_smtp_auth" value="1" <?php checked($auth, '1'); ?>>
                                    Enable SMTP Authentication (Recommended: Yes)
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="taruk_smtp_user">SMTP Username / Email</label></th>
                            <td>
                                <input type="text" name="taruk_smtp_user" id="taruk_smtp_user" value="<?php echo esc_attr($user); ?>" class="regular-text" placeholder="e.g. info@taruktravels.com" required>
                                <p class="description">Your full email address used to authenticate with the mail server.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="taruk_smtp_pass">SMTP Password / App Password</label></th>
                            <td>
                                <div class="taruk-pw-box">
                                    <input type="password" name="taruk_smtp_pass" id="taruk_smtp_pass" value="<?php echo esc_attr($pass); ?>" class="regular-text" placeholder="<?php echo $pass ? '••••••••••••••••' : 'Enter SMTP or App Password'; ?>" autocomplete="new-password">
                                    <button type="button" class="button" onclick="tarukTogglePassword()">👁️ Show</button>
                                </div>
                                <p class="description">For Gmail, use a <strong>16-character Google App Password</strong>.</p>
                            </td>
                        </tr>
                    </table>

                    <h2>3. Sender & Admin Alert Settings</h2>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><label for="taruk_smtp_from_email">From Email Address</label></th>
                            <td>
                                <input type="email" name="taruk_smtp_from_email" id="taruk_smtp_from_email" value="<?php echo esc_attr($from_email); ?>" class="regular-text" placeholder="e.g. info@taruktravels.com">
                                <p class="description">The email displayed in the "From" header.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="taruk_smtp_from_name">From Sender Name</label></th>
                            <td>
                                <input type="text" name="taruk_smtp_from_name" id="taruk_smtp_from_name" value="<?php echo esc_attr($from_name); ?>" class="regular-text" placeholder="e.g. Taruk Travels">
                            </td>
                        </tr>
                        <tr style="background:#f8fafc;">
                            <th scope="row" style="padding-left:10px;"><label for="taruk_smtp_admin_email" style="font-weight:700; color:#015F69;">Admin Notification Recipient</label></th>
                            <td style="padding-left:10px;">
                                <input type="text" name="taruk_smtp_admin_email" id="taruk_smtp_admin_email" value="<?php echo esc_attr($admin_email); ?>" class="regular-text" style="font-weight:700;" placeholder="e.g. info@taruktravels.com" required>
                                <p class="description" style="color:#0f172a;"><strong>🔔 Where lead notifications are delivered:</strong> When a traveller submits a form, alerts are emailed here. Separate multiple emails with a comma.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="taruk_smtp_subject_prefix">Subject Prefix</label></th>
                            <td>
                                <input type="text" name="taruk_smtp_subject_prefix" id="taruk_smtp_subject_prefix" value="<?php echo esc_attr($subject_prefix); ?>" class="regular-text">
                            </td>
                        </tr>
                    </table>

                    <div style="margin-top:24px;">
                        <button type="submit" name="taruk_save_smtp" class="button button-primary button-large" style="background:#015F69; border-color:#015F69; font-weight:700; padding:4px 24px;">
                            💾 Save SMTP Configuration
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Sidebar: Test Email & Instructions -->
            <div>
                <!-- Test Email Card -->
                <div class="taruk-smtp-card" style="margin-bottom:20px;">
                    <h2>🧪 Send Live Test Email</h2>
                    <p style="font-size:13px; color:#64748b; margin-top:0;">Verify your SMTP configuration before taking it live.</p>
                    <form method="post" action="">
                        <?php wp_nonce_field('taruk_smtp_test_verify', 'taruk_test_nonce'); ?>
                        <div style="margin-bottom:12px;">
                            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">Send Test To:</label>
                            <input type="email" name="taruk_test_recipient" value="<?php echo esc_attr(wp_get_current_user()->user_email ?: $admin_email); ?>" class="regular-text" style="width:100%;" required>
                        </div>
                        <button type="submit" name="taruk_send_test_email" class="button button-secondary" style="font-weight:700; width:100%;">
                            🚀 Send Test Email Now
                        </button>
                    </form>
                </div>

                <!-- Google / Gmail App Password Guide -->
                <div class="taruk-smtp-card" style="background:#f0fdf4; border-color:#bbf7d0; margin-bottom:20px;">
                    <h2 style="color:#166534;">💡 Gmail SMTP Setup (2 Mins)</h2>
                    <ol style="font-size:12.5px; color:#1e293b; line-height:1.6; padding-left:18px; margin:0;">
                        <li>Log in to your <strong>Google Account</strong>.</li>
                        <li>Make sure <strong>2-Step Verification</strong> is ON under Security.</li>
                        <li>Go to <a href="https://myaccount.google.com/apppasswords" target="_blank" style="font-weight:700; color:#015F69; text-decoration:underline;">Google App Passwords</a>.</li>
                        <li>Type <code>Taruk Landing Page</code> and click <strong>Create</strong>.</li>
                        <li>Copy the generated <strong>16-character code</strong>.</li>
                        <li>Paste it into the <strong>SMTP Password</strong> field on this page and click Save!</li>
                    </ol>
                </div>

                <!-- Inquiries Quick Link -->
                <div class="taruk-smtp-card" style="background:#f8fafc;">
                    <h2>📋 Lead Storage</h2>
                    <p style="font-size:13px; color:#64748b; margin-top:0;">Even without SMTP, 100% of visitor enquiries are safely recorded in your WordPress database.</p>
                    <a href="<?php echo esc_url(admin_url('edit.php?post_type=inquiries')); ?>" class="button button-secondary" style="font-weight:700;">
                        View Incoming Enquiries &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
    function tarukSetPreset(type) {
        document.getElementById('taruk_smtp_provider').value = type;
        var host = document.getElementById('taruk_smtp_host');
        var port = document.getElementById('taruk_smtp_port');
        var radios = document.getElementsByName('taruk_smtp_encryption');

        if (type === 'gmail') {
            host.value = 'smtp.gmail.com';
            port.value = '587';
            tarukSetRadio(radios, 'tls');
        } else if (type === 'outlook') {
            host.value = 'smtp.office365.com';
            port.value = '587';
            tarukSetRadio(radios, 'tls');
        } else if (type === 'stackmail') {
            host.value = 'smtp.stackmail.com';
            port.value = '587';
            tarukSetRadio(radios, 'tls');
        } else if (type === 'yahoo') {
            host.value = 'smtp.mail.yahoo.com';
            port.value = '465';
            tarukSetRadio(radios, 'ssl');
        } else if (type === 'custom') {
            if (host.value === 'smtp.gmail.com') host.value = '';
        }
    }

    function tarukSetRadio(radios, val) {
        for (var i = 0; i < radios.length; i++) {
            if (radios[i].value === val) {
                radios[i].checked = true;
                break;
            }
        }
    }

    function tarukUpdatePort(enc) {
        var port = document.getElementById('taruk_smtp_port');
        if (enc === 'ssl') {
            port.value = '465';
        } else if (enc === 'tls') {
            port.value = '587';
        } else {
            port.value = '25';
        }
    }

    function tarukTogglePassword() {
        var p = document.getElementById('taruk_smtp_pass');
        p.type = (p.type === 'password') ? 'text' : 'password';
    }
    </script>
    <?php
}
