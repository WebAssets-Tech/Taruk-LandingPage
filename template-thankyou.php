<?php
/* Template Name: Thank you */
get_header();

$phone_plain   = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_clean   = preg_replace('/[^0-9+]/', '', $phone_plain);
$conversion_id = trim(get_theme_mod('gtag_conversion_id', 'AW-17740647265/Whg-CPLSvZIcEOGWs4tC'));
?>

<?php if (!empty($conversion_id)) : ?>
<script>
if (typeof gtag === 'function') {
    gtag('event', 'conversion', {
        'send_to': '<?php echo esc_js($conversion_id); ?>',
        'value': 1.0,
        'currency': 'INR'
    });
}
</script>
<?php endif; ?>

<div class="thankyoudiv" style="padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 col-xs-12">
                <div class="thankyoudivs">
                    <h1>
                        <?php esc_html_e('Thank you for your enquiry!', 'webassets'); ?><br>
                        <small><?php esc_html_e('Our Srinagar travel specialist will get back to you shortly.', 'webassets'); ?></small>
                    </h1>

                    <div class="mt-4">
                        <h5><?php esc_html_e('For immediate assistance, call us at:', 'webassets'); ?></h5>
                        <p class="phone" style="font-size: 20px; font-weight: 700;">
                            <i class="fa-solid fa-phone"></i>
                            &nbsp;<a href="tel:<?php echo esc_attr($phone_clean); ?>"><?php echo esc_html($phone_plain); ?></a>
                        </p>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="kht-btn-grand-gold" style="margin-top: 16px; display: inline-flex;">
                            <i class="fa-solid fa-arrow-left"></i> <?php esc_html_e('Back to Home', 'webassets'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xs-12 text-center">
                <?php if (has_post_thumbnail()) :
                    the_post_thumbnail('large', ['class' => 'img-fluid rounded']);
                endif; ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
