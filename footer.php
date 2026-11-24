<?php
/**
 * Global Footer, Popup Offer Modal (Native AJAX Form) & Floating Concierge Dock
 *
 * @package WebAssets_Taruk_Travels
 */

$brand_name = get_theme_mod('brand_name', 'Taruk Travels');
$brand_tagline = get_theme_mod('brand_tagline', 'Best Travel Planner');
$phone_plain = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_sec = get_theme_mod('contact_phone_sec', '+91 88992 22826');
$phone_clean = preg_replace('/[^0-9+]/', '', $phone_plain);
$phone_sec_clean = preg_replace('/[^0-9+]/', '', $phone_sec);
$phone_number = webassets_get_phone_digits($phone_plain);
$contact_email = get_theme_mod('contact_email', 'Info@taruktravels.com');
$contact_email_2 = get_theme_mod('contact_email_2', 'b2b@taruktravels.com');
$contact_address = get_theme_mod('contact_address', 'Bilal Colony, Near Bemina Bridge, Housing Colony, Bemina, Srinagar, Jammu and Kashmir – 190018, India');
$google_map_link = get_theme_mod('google_map_link', 'https://maps.app.goo.gl/NbUr1m1rQMqrXWu79');
$footer_logo_url = get_footer_logo();

$fb_url = get_theme_mod('social_facebook', '');
$ig_url = get_theme_mod('social_instagram', 'https://www.instagram.com/taruktravels/?hl=en');
$jd_url = get_theme_mod('social_justdial', 'https://www.justdial.com/Srinagar/Taruk-Travels-Housing-Colony/9999PX194-X194-250304200945-J1U5_BZDET');
$tw_url = get_theme_mod('social_twitter', '');
$li_url = get_theme_mod('social_linkedin', '');
$wa_url = get_theme_mod('social_whatsapp', '');
$wa_link = !empty($wa_url)
    ? $wa_url
    : 'https://wa.me/' . $phone_number . '?text=' . rawurlencode('Hi, I want to inquire about Kashmir tour packages with ' . $brand_name . '.');

$popup_bg = get_theme_mod('popup_bg_image', '');
if (empty($popup_bg)) {
    $popup_bg = 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=800&q=80';
}
$popup_delay_ms = absint(get_theme_mod('popup_delay_ms', 15000));
?>

<footer class="kht-footer">

    <!-- Top Trust Pillars Bar (Dynamic via Customizer) -->
    <div class="kht-footer-perks">
        <div class="container">
            <div class="kht-footer-perks-grid">
                <?php
                $footer_perks_def = [
                    1 => ['Govt. Licensed Agency', 'Registered with J&K Tourism', 'fa-solid fa-shield-halved'],
                    2 => ['24/7 On-Ground Support', 'Dedicated Srinagar Operations', 'fa-solid fa-headset'],
                    3 => ['5.0★ Justdial Rating', '120+ Verified Happy Guests', 'fa-solid fa-star'],
                    4 => ['Zero Hidden Costs', 'Transparent All-Inclusive Rates', 'fa-solid fa-lock'],
                ];
                for ($fp = 1; $fp <= 4; $fp++):
                    $p_title = get_theme_mod("footer_perk_{$fp}_title", $footer_perks_def[$fp][0]);
                    $p_desc = get_theme_mod("footer_perk_{$fp}_desc", $footer_perks_def[$fp][1]);
                    $p_icon = get_theme_mod("footer_perk_{$fp}_icon", $footer_perks_def[$fp][2]);
                    if (empty($p_title))
                        continue;
                    ?>
                    <div class="kht-footer-perk-item">
                        <i class="<?php echo esc_attr($p_icon); ?>"></i>
                        <div>
                            <strong><?php echo esc_html($p_title); ?></strong>
                            <span><?php echo esc_html($p_desc); ?></span>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <!-- Main Footer Columns -->
    <div class="kht-footer-main">
        <div class="container">
            <div class="row gy-4">

                <!-- Col 1: Brand & Contact Info -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="kht-footer-brand-wrap">
                        <?php if ($footer_logo_url): ?>
                            <div class="kht-footer-logo-wrap">
                                <img src="<?php echo esc_url($footer_logo_url); ?>"
                                    alt="<?php echo esc_attr($brand_name); ?>" class="kht-footer-logo-img">
                            </div>
                        <?php else:
                            $brand_parts = explode(' ', $brand_name, 2);
                            ?>
                            <div class="kht-footer-logo-box">
                                <i class="fa-solid fa-mountain-sun"></i>
                                <div>
                                    <h3><?php echo esc_html($brand_parts[0]); ?><?php if (!empty($brand_parts[1])): ?><span><?php echo esc_html(' ' . $brand_parts[1]); ?></span><?php endif; ?>
                                    </h3>
                                    <p><?php echo esc_html($brand_tagline); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <p class="kht-footer-bio">
                            <?php echo esc_html(get_theme_mod('footer_bio', 'Crafting unforgettable memories in Kashmir for over a decade. From Dal Lake houseboats to high-altitude Gulmarg snow slopes, we are your trusted local Himalayan hosts.')); ?>
                        </p>

                        <div class="kht-footer-contact-list">
                            <div class="kht-footer-contact-item">
                                <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                                <div class="text">
                                    <span><?php esc_html_e('Head Office', 'webassets'); ?></span>
                                    <?php if (!empty($google_map_link)): ?>
                                        <a href="<?php echo esc_url($google_map_link); ?>" target="_blank"
                                            rel="noopener noreferrer"><?php echo esc_html($contact_address); ?></a>
                                    <?php else: ?>
                                        <p><?php echo esc_html($contact_address); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="kht-footer-contact-item">
                                <div class="icon"><i class="fa-solid fa-headset"></i></div>
                                <div class="text">
                                    <span><?php esc_html_e('Official Contact & 24/7 Desk', 'webassets'); ?></span>
                                    <a href="tel:<?php echo esc_attr($phone_clean); ?>">
                                        <i class="fa-solid fa-phone" style="font-size:11px;margin-right:6px;opacity:0.8;"></i><?php echo esc_html($phone_plain); ?>
                                    </a>
                                    <?php if (!empty($contact_email)): ?>
                                        <a href="mailto:<?php echo esc_attr($contact_email); ?>">
                                            <i class="fa-regular fa-envelope" style="font-size:11px;margin-right:6px;opacity:0.8;"></i><?php echo esc_html($contact_email); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="kht-footer-contact-item">
                                <div class="icon"><i class="fa-solid fa-briefcase"></i></div>
                                <div class="text">
                                    <span><?php esc_html_e('B2B Partner & Trade Desk', 'webassets'); ?></span>
                                    <?php if (!empty($phone_sec)): ?>
                                        <a href="tel:<?php echo esc_attr($phone_sec_clean); ?>">
                                            <i class="fa-solid fa-phone" style="font-size:11px;margin-right:6px;opacity:0.8;"></i><?php echo esc_html($phone_sec); ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!empty($contact_email_2)): ?>
                                        <a href="mailto:<?php echo esc_attr($contact_email_2); ?>">
                                            <i class="fa-regular fa-envelope" style="font-size:11px;margin-right:6px;opacity:0.8;"></i><?php echo esc_html($contact_email_2); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Important Links (Widget -> WP Menu -> Clean Fallback) -->
                <div class="col-lg-2 col-md-6 col-sm-6 mb-4">
                    <?php if (is_active_sidebar('footer-2')):
                        dynamic_sidebar('footer-2');
                    else: ?>
                        <h3 class="kht-footer-heading">
                            <?php echo esc_html(get_theme_mod('footer_col2_title', 'Important Links')); ?>
                        </h3>
                        <?php if (has_nav_menu('footer-menu')):
                            wp_nav_menu([
                                'theme_location' => 'footer-menu',
                                'container' => false,
                                'menu_class' => 'kht-footer-links',
                            ]);
                        else:
                            $policy_page = get_page_by_path('privacy-policy') ?: get_page_by_path('privicy-policy');
                            $terms_page = get_page_by_path('terms-and-conditions');
                            $cancel_page = get_page_by_path('cancellation-policy');
                            ?>
                            <ul class="kht-footer-links">
                                <li><a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-chevron-right"></i>
                                        <?php esc_html_e('Home', 'webassets'); ?></a></li>
                                <?php if ($policy_page): ?>
                                    <li><a href="<?php echo esc_url(get_permalink($policy_page->ID)); ?>"><i
                                                class="fa-solid fa-chevron-right"></i>
                                            <?php esc_html_e('Privacy Policy', 'webassets'); ?></a></li>
                                <?php endif; ?>
                                <?php if ($terms_page): ?>
                                    <li><a href="<?php echo esc_url(get_permalink($terms_page->ID)); ?>"><i
                                                class="fa-solid fa-chevron-right"></i>
                                            <?php esc_html_e('Terms & Conditions', 'webassets'); ?></a></li>
                                <?php endif; ?>
                                <?php if ($cancel_page): ?>
                                    <li><a href="<?php echo esc_url(get_permalink($cancel_page->ID)); ?>"><i
                                                class="fa-solid fa-chevron-right"></i>
                                            <?php esc_html_e('Cancellation Policy', 'webassets'); ?></a></li>
                                <?php endif; ?>
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i>
                                        <?php esc_html_e('Tour Packages', 'webassets'); ?></a></li>
                                <li><a href="tel:<?php echo esc_attr($phone_clean); ?>"><i
                                            class="fa-solid fa-chevron-right"></i>
                                        <?php esc_html_e('Contact Us', 'webassets'); ?></a></li>
                            </ul>
                        <?php endif;
                    endif; ?>
                </div>

                <!-- Col 3: Top Destinations (Widget -> WP Menu -> CPT Fallback) -->
                <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                    <?php if (is_active_sidebar('footer-3')):
                        dynamic_sidebar('footer-3');
                    else: ?>
                        <h3 class="kht-footer-heading">
                            <?php echo esc_html(get_theme_mod('footer_col3_title', 'Top Destinations')); ?>
                        </h3>
                        <?php if (has_nav_menu('footer-destinations')):
                            wp_nav_menu([
                                'theme_location' => 'footer-destinations',
                                'container' => false,
                                'menu_class' => 'kht-footer-links',
                            ]);
                        else: ?>
                            <ul class="kht-footer-links">
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i> Srinagar &amp; Dal Lake</a></li>
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i> Gulmarg Gondola &amp; Ski</a></li>
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i> Pahalgam &amp; Betaab Valley</a></li>
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i> Sonamarg Thajiwas Glacier</a></li>
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i> Doodhpathri Valley of Milk</a></li>
                                <li><a href="<?php echo esc_url(home_url('/#packages')); ?>"><i
                                            class="fa-solid fa-chevron-right"></i> Yusmarg Meadow Tours</a></li>
                            </ul>
                        <?php endif;
                    endif; ?>
                </div>

                <!-- Col 4: Social Connect & Quick Helpdesk -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <?php if (is_active_sidebar('footer-4')):
                        dynamic_sidebar('footer-4');
                    else: ?>
                        <h3 class="kht-footer-heading">
                            <?php echo esc_html(get_theme_mod('footer_col4_title', 'Follow Us')); ?>
                        </h3>
                        <p class="kht-footer-social-desc">
                            <?php esc_html_e('Connect with us for live Kashmir snowfall alerts, travel stories & special discounts.', 'webassets'); ?>
                        </p>

                        <div class="kht-footer-social-deck">
                            <?php if (!empty($ig_url)): ?>
                                <a href="<?php echo esc_url($ig_url); ?>" target="_blank" rel="noopener noreferrer"
                                    class="kht-soc-link" title="Instagram @taruktravels"><i
                                        class="fa-brands fa-instagram"></i></a>
                            <?php endif; ?>
                            <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer"
                                class="kht-soc-link wa" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                            <?php if (!empty($google_map_link)): ?>
                                <a href="<?php echo esc_url($google_map_link); ?>" target="_blank" rel="noopener noreferrer"
                                    class="kht-soc-link" title="Google Maps Office Location"><i
                                        class="fa-solid fa-location-dot"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($fb_url)): ?>
                                <a href="<?php echo esc_url($fb_url); ?>" target="_blank" rel="noopener noreferrer"
                                    class="kht-soc-link" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($tw_url)): ?>
                                <a href="<?php echo esc_url($tw_url); ?>" target="_blank" rel="noopener noreferrer"
                                    class="kht-soc-link" title="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($li_url)): ?>
                                <a href="<?php echo esc_url($li_url); ?>" target="_blank" rel="noopener noreferrer"
                                    class="kht-soc-link" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                            <?php endif; ?>
                        </div>

                        <div class="kht-footer-helpdesk-card">
                            <div class="kht-helpdesk-icon"><i class="fa-solid fa-phone-volume"></i></div>
                            <div>
                                <span><?php esc_html_e('Instant Booking Desk', 'webassets'); ?></span>
                                <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="dynamic-phone-link">
                                    <?php echo esc_html($phone_plain); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="kht-footer-bottom">
        <div class="container">
            <div class="kht-footer-bottom-inner">
                <div class="kht-footer-copy-text">
                    &copy; <?php echo esc_html(date('Y')); ?> <strong><?php echo esc_html($brand_name); ?></strong>.
                    <?php esc_html_e('All rights reserved.', 'webassets'); ?>
                </div>
                <div class="kht-footer-center-credit">
                    <span><?php esc_html_e('Designed and Developed by', 'webassets'); ?> <a
                            href="https://webassets.tech" target="_blank" rel="noopener noreferrer">WebAssets</a></span>
                </div>
                <div class="kht-bottom-legal-links">
                    <span><i class="fa-solid fa-shield-halved text-success"></i>
                        <?php echo esc_html(get_theme_mod('footer_legal_note', 'Govt. Approved Tour Operator • Srinagar, Kashmir')); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================================
         POPUP OFFER MODAL (#popup) — Native Plugin-Free AJAX Form
         ===================================================================== -->
    <div class="modal fade kht-offer-modal" id="popup" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content kht-modal-content">

                <div class="modal-header kht-modal-header"
                    style="background-image:url('<?php echo esc_url($popup_bg); ?>');">
                    <button type="button" class="close kht-modal-close" data-dismiss="modal" data-bs-dismiss="modal"
                        aria-label="<?php esc_attr_e('Close', 'webassets'); ?>">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <div class="kht-modal-header-overlay"></div>
                    <div class="kht-modal-header-text">
                        <span class="kht-modal-badge"><i class="fa-solid fa-bolt"></i>
                            <?php echo esc_html(get_theme_mod('popup_badge', 'SPECIAL OFFER')); ?></span>
                        <h2><?php echo wp_kses_post(get_theme_mod('popup_heading', 'Up to <span>50% Off</span>')); ?>
                        </h2>
                        <p><?php echo esc_html(get_theme_mod('popup_subtitle', 'Exclusive Kashmir Tour Packages')); ?>
                        </p>
                    </div>
                </div>

                <div class="modal-body kht-modal-body">
                    <div class="kht-form-intro">
                        <h3><?php echo esc_html(get_theme_mod('popup_form_title', 'Limited Period Offer')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('popup_form_sub', 'Enquire now & get custom itinerary with instant callback')); ?>
                        </p>
                    </div>

                    <form class="kht-enquiry-form" method="post" novalidate>
                        <input type="hidden" name="form_source" value="Popup Offer Modal">
                        <input type="hidden" name="selected_package" value="">
                        <input type="text" name="website_url" class="kht-hp-field" tabindex="-1" autocomplete="off">

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="text" name="traveller_name" class="form-control"
                                    placeholder="<?php esc_attr_e('Your Name *', 'webassets'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="tel" name="traveller_phone" class="form-control"
                                    placeholder="<?php esc_attr_e('Your Phone *', 'webassets'); ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label for="popup_arrival"><?php esc_html_e('Date of Arrival:', 'webassets'); ?></label>
                                <input type="date" id="popup_arrival" name="arrival_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label
                                    for="popup_persons"><?php esc_html_e('Number of Persons:', 'webassets'); ?></label>
                                <input type="text" id="popup_persons" name="num_persons" class="form-control"
                                    placeholder="<?php esc_attr_e('No. of Persons', 'webassets'); ?>" required>
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-6 mb-2">
                                <input type="text" name="traveller_message" class="form-control"
                                    placeholder="<?php esc_attr_e('Message / Preferences', 'webassets'); ?>">
                            </div>
                            <div class="col-md-6 mb-2 text-center">
                                <button type="submit"
                                    class="btn btn-info btn-lg"><?php esc_html_e('Send Me Details', 'webassets'); ?></button>
                            </div>
                        </div>

                        <div class="kht-form-feedback" role="alert" aria-live="polite"></div>
                    </form>
                </div>

                <div class="modal-footer kht-modal-footer">
                    <div class="kht-privacy-points">
                        <span><i class="fa-solid fa-shield-halved"></i>
                            <?php esc_html_e('Your contact details are 100% safe', 'webassets'); ?></span>
                        <span><i class="fa-solid fa-circle-check"></i>
                            <?php esc_html_e('Used only to assist with your travel enquiry', 'webassets'); ?></span>
                    </div>
                    <button type="button" class="kht-modal-close-btn" data-dismiss="modal"
                        data-bs-dismiss="modal"><?php esc_html_e('Close', 'webassets'); ?></button>
                </div>

            </div>
        </div>
    </div>

    <!-- Floating Call & WhatsApp Action Buttons -->
    <div class="kht-float-btns">
        <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-float-btn kht-float-call"
            title="<?php esc_attr_e('Call Us Now', 'webassets'); ?>">
            <span class="kht-float-tooltip"><?php esc_html_e('Call Us Now', 'webassets'); ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="white" viewBox="0 0 24 24">
                <path
                    d="M6.6 10.8c1.2 2.4 3 4.2 5.4 5.4l1.8-1.8c.3-.3.9-.3 1.2-.1 1.2.6 2.4 1.2 3.6 1.5.3 0 .6.3.6.6v2.7c0 .3-.3.6-.6.6-9 0-16.2-7.2-16.2-16.2 0-.3.3-.6.6-.6H5c.3 0 .6.3.6.6.3 1.2.6 2.4 1.5 3.6.2.3.2.9-.1 1.2l-1.8 1.8z" />
            </svg>
        </a>

        <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer"
            class="kht-float-btn kht-float-wa" title="<?php esc_attr_e('WhatsApp Chat', 'webassets'); ?>">
            <span class="kht-float-tooltip"><?php esc_html_e('Chat with us', 'webassets'); ?></span>
            <span class="kht-float-wa-dot"></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="white" viewBox="0 0 24 24">
                <path
                    d="M12 2C6.5 2 2 6.4 2 11.9c0 2.1.6 4 1.7 5.6L2 22l4.6-1.6c1.5.9 3.3 1.4 5.3 1.4 5.5 0 10-4.5 10-10S17.5 2 12 2zm.1 17.5c-1.6 0-3.1-.4-4.4-1.2l-.3-.2-2.6.9.9-2.5-.2-.3c-.8-1.3-1.3-2.8-1.3-4.3 0-4.4 3.6-7.9 8-7.9s8 3.5 8 7.9-3.6 7.9-8.1 7.9zm4.6-5.9c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2s-.8 1-1 1.2c-.2.1-.4.1-.7 0-.3-.2-1.2-.4-2.3-1.5-.8-.7-1.4-1.6-1.6-1.9-.2-.3 0-.5.1-.7.2-.2.3-.4.5-.5.1-.2.2-.3.3-.5.1-.2.1-.3 0-.5s-.7-1.7-.9-2.4c-.2-.7-.5-.6-.7-.6h-.6c-.2 0-.5.1-.7.3-.2.2-1 1-1 2.4s1 2.8 1.2 3c.2.2 2 3.2 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.5-.6 1.7-1.2s.2-1.1.1-1.2c-.1-.2-.2-.3-.5-.4z" />
            </svg>
        </a>
    </div>

</footer>

<?php if ($popup_delay_ms > 0 && !is_page_template('template-thankyou.php')): ?>
    <script>
        jQuery(document).ready(function ($) {
            setTimeout(function () {
                if ($('#popup').length && typeof $('#popup').modal === 'function') {
                    $('#popup').modal('show');
                }
            }, <?php echo (int) $popup_delay_ms; ?>);
        });
    </script>
<?php endif; ?>

<?php wp_footer(); ?>
</body>

</html>