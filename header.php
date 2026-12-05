<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/x-icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/img/favicon.ico'); ?>">
    <link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri() . '/assets/img/favicon.png'); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/img/favicon.png'); ?>">

    <?php if (is_front_page() || is_home()) :
        $preload_hero = get_theme_mod('hero_bg_image', '');
        if (!empty($preload_hero)) : ?>
            <link rel="preload" as="image" href="<?php echo esc_url($preload_hero); ?>" fetchpriority="high">
        <?php endif;
    endif; ?>

    <?php
    // Optional Google Tag (Ads / GA4) from Customizer
    $gtag_id = trim(get_theme_mod('gtag_id', 'AW-18251181943'));
    if (!empty($gtag_id)) : ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($gtag_id); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo esc_js($gtag_id); ?>');
        </script>
    <?php endif; ?>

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

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$gtm_id = trim(get_theme_mod('gtm_id', ''));
if (!empty($gtm_id)) : ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr($gtm_id); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>

<?php
// Global Branding & Canonical NAP from WebAssets Golden Customizer
$brand_name    = get_theme_mod('brand_name', 'Taruk Travels');
$brand_tagline = get_theme_mod('brand_tagline', 'PRIVATE KASHMIR HOLIDAYS');
$phone         = get_theme_mod('contact_phone', '+91 88997 79926');
$email         = get_theme_mod('contact_email', 'Info@taruktravels.com');
$justdial_url  = get_theme_mod('social_justdial', 'https://www.justdial.com/Srinagar/Taruk-Travels-Housing-Colony/9999PX194-X194-250304200945-J1U5_BZDET');
$phone_clean   = preg_replace('/[^0-9+]/', '', $phone);
$wa_phone      = webassets_get_phone_digits($phone);
$wa_custom_url = get_theme_mod('social_whatsapp', '');
$wa_link       = !empty($wa_custom_url)
    ? $wa_custom_url
    : 'https://wa.me/' . $wa_phone . '?text=' . rawurlencode('Hi, I would like to plan a custom Kashmir tour with ' . $brand_name . '.');
?>

<!-- 1. Top Accent Shimmer Hairline -->
<div class="kht-header-accent-line"></div>

<!-- 2. Concierge Assurance Ribbon -->
<div class="kht-header-ribbon">
    <div class="container">
        <div class="kht-ribbon-inner">

            <div class="kht-ribbon-left">
                <span class="kht-ribbon-live-badge">
                    <span class="kht-ribbon-pulse"></span> <?php echo esc_html(get_theme_mod('ribbon_live_badge', 'Live from Srinagar')); ?>
                </span>
                <span class="kht-ribbon-divider"></span>
                <span class="kht-ribbon-meta" title="<?php esc_attr_e('Rated on Justdial and Google', 'webassets'); ?>">
                    <i class="fa-solid fa-star" style="color:#E29D52;"></i> <?php esc_html_e('Rated on Justdial and Google', 'webassets'); ?>
                </span>
            </div>

            <div class="kht-ribbon-center">
                <span class="kht-ribbon-privilege">
                    <i class="fa-solid fa-gem"></i> <?php echo esc_html(get_theme_mod('ribbon_center_note', 'Direct Local Operator: Heated Houseboats & Private Cab Included')); ?>
                </span>
            </div>

            <div class="kht-ribbon-right">
                <div class="kht-ribbon-hours">
                    <i class="fa-regular fa-clock"></i>
                    <span><?php echo esc_html(get_theme_mod('ribbon_hours_text', '24/7 On-Ground Support')); ?></span>
                </div>
                <span class="kht-ribbon-divider"></span>
                <a href="<?php echo esc_url($wa_link); ?>"
                   class="kht-ribbon-wa-btn"
                   target="_blank"
                   rel="noopener noreferrer"
                   title="<?php esc_attr_e('WhatsApp', 'webassets'); ?>">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span><?php esc_html_e('WhatsApp', 'webassets'); ?></span>
                </a>
            </div>

        </div>
    </div>
</div>

<!-- 3. Main Navigation Header -->
<header class="kht-header-sanctuary" id="khtSiteHeader">
    <div class="container">
        <div class="kht-header-main-row">

            <!-- Brand Identity (Native WordPress Custom Logo) -->
            <div class="kht-header-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr($brand_name); ?>" class="kht-brand-link">
                    <?php if (has_custom_logo()) :
                        $custom_logo_id = get_theme_mod('custom_logo');
                        $logo_url       = wp_get_attachment_image_url($custom_logo_id, 'full');
                        if ($logo_url) : ?>
                            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($brand_name); ?>" class="custom-logo site-header-logo-img">
                        <?php endif;
                    else : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/taruk-logo.png'); ?>" alt="<?php echo esc_attr($brand_name); ?>" class="custom-logo site-header-logo-img">
                    <?php endif; ?>
                </a>
            </div>

            <!-- Dynamic WordPress Menu (Bootstrap Nav Walker + Smooth Scroll Fallback) -->
            <nav class="kht-header-nav" aria-label="<?php esc_attr_e('Main Navigation', 'webassets'); ?>">
                <?php
                if (has_nav_menu('header-menu')) {
                    wp_nav_menu([
                        'theme_location' => 'header-menu',
                        'container'      => false,
                        'menu_class'     => 'kht-nav-menu',
                        'fallback_cb'    => class_exists('wp_bootstrap_navwalker') ? 'wp_bootstrap_navwalker::fallback' : false,
                        'walker'         => class_exists('wp_bootstrap_navwalker') ? new wp_bootstrap_navwalker() : '',
                    ]);
                } else { ?>
                    <ul class="kht-nav-menu">
                        <li><a href="<?php echo esc_url(home_url('/#packages')); ?>" class="kht-nav-link"><?php esc_html_e('Tour Packages', 'webassets'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#destinations')); ?>" class="kht-nav-link"><?php esc_html_e('Destinations', 'webassets'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#gallery')); ?>" class="kht-nav-link"><?php esc_html_e('Photo Gallery', 'webassets'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#reviews')); ?>" class="kht-nav-link"><?php esc_html_e('Guest Reviews', 'webassets'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#why-us')); ?>" class="kht-nav-link"><?php esc_html_e('Why Choose Us', 'webassets'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#how-it-works')); ?>" class="kht-nav-link"><?php esc_html_e('How It Works', 'webassets'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#about')); ?>" class="kht-nav-link"><?php esc_html_e('About Us', 'webassets'); ?></a></li>
                    </ul>
                <?php } ?>
            </nav>

            <!-- Concierge Contact Pods & Primary CTA -->
            <div class="kht-header-actions">

                <div class="kht-contact-pod">
                    <div class="kht-pod-icon"><i class="fa-solid fa-phone-volume"></i></div>
                    <div class="kht-pod-details">
                        <span class="kht-pod-label"><?php esc_html_e('Direct Srinagar Line', 'webassets'); ?></span>
                        <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-pod-link">
                            <?php echo esc_html($phone); ?>
                        </a>
                    </div>
                </div>

                <div class="kht-contact-pod kht-contact-email-pod">
                    <div class="kht-pod-icon"><i class="fa-regular fa-envelope"></i></div>
                    <div class="kht-pod-details">
                        <span class="kht-pod-label"><?php esc_html_e('Private Inquiries', 'webassets'); ?></span>
                        <a href="mailto:<?php echo esc_attr($email); ?>" class="kht-pod-link">
                            <?php echo esc_html($email); ?>
                        </a>
                    </div>
                </div>

                <button type="button"
                        class="kht-btn-header-plan"
                        data-toggle="modal"
                        data-target="#popup"
                        data-bs-toggle="modal"
                        data-bs-target="#popup">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span><?php echo esc_html(get_theme_mod('header_cta_text', 'Get Quote')); ?></span>
                </button>

                <!-- Mobile Quick Triggers -->
                <div class="kht-header-mobile-triggers">
                    <a href="tel:<?php echo esc_attr($phone_clean); ?>" class="kht-mobile-trigger-btn phone" title="<?php esc_attr_e('Call Srinagar Desk', 'webassets'); ?>">
                        <i class="fa-solid fa-phone"></i>
                    </a>
                    <a href="<?php echo esc_url($wa_link); ?>" class="kht-mobile-trigger-btn wa" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e('Chat on WhatsApp', 'webassets'); ?>">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <button type="button"
                            class="kht-mobile-trigger-btn book"
                            data-toggle="modal"
                            data-target="#popup"
                            data-bs-toggle="modal"
                            data-bs-target="#popup"
                            title="<?php esc_attr_e('Plan Trip', 'webassets'); ?>">
                        <i class="fa-solid fa-calendar-check"></i>
                    </button>
                </div>

            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var header = document.getElementById('khtSiteHeader');
    if (!header) return;
    var stickyThreshold = header.offsetTop + 45;
    function handleScroll() {
        if (window.pageYOffset > stickyThreshold) {
            header.classList.add('kht-is-sticky');
        } else {
            header.classList.remove('kht-is-sticky');
        }
    }
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
});
</script>
