<?php
/**
 * Inclusions vs. Exclusions Honesty Table (Phase 3 Master Blueprint)
 *
 * 100% Native, Plugin-Free WordPress Component.
 * Eliminates the #1 traveler objection: "Are there hidden costs?"
 *
 * @package WebAssets_Taruk_Travels
 */

$brand_name   = get_theme_mod('brand_name', 'Taruk Travels');
$phone_plain  = get_theme_mod('contact_phone', '+91 88997 79926');
$phone_number = function_exists('webassets_get_phone_digits') ? webassets_get_phone_digits($phone_plain) : preg_replace('/[^0-9]/', '', $phone_plain);

$inclusions = [
    'Dedicated private heated vehicle (Innova Crysta / Ertiga / Tempo Traveller) for the entire itinerary duration.',
    'All driver allowances, night halts, parking charges, state permits, and fuel costs — zero extra driver demands.',
    '01 Night stay in a handcrafted luxury cedarwood houseboat on tranquil Dal or Nigeen Lake.',
    'Daily freshly prepared buffet breakfast and lavish multi-course dinners (MAP meal plan) at all verified properties.',
    'Complimentary 01-Hour sunset Shikara ride across Dal Lake including Char Chinar and floating market viewing.',
    'Guaranteed room heating (electric bed warmers / central heating / authentic Bukhari) in all mountain hotels.',
    'Meet & Greet assistance right outside Srinagar International Airport with dedicated luggage loading.',
    '24/7 dedicated on-ground Srinagar operations desk with instant local phone & WhatsApp support throughout your stay.',
];

$exclusions = [
    'Airfare or railway tickets to and from Srinagar (can be assisted on request).',
    'Gulmarg Gondola Phase 1 & Phase 2 cable car tickets (advance online booking assistance provided by our team).',
    'Internal union taxi services in Pahalgam (Aru Valley, Betaab Valley & Chandanwari per mandatory local union bylaws).',
    'Optional adventure activities: pony/horse rides, snowmobiles, ATV quad bikes, skiing instructors, and sledging.',
    'Monument entry fees, Mughal garden entrance tickets, and personal camera/videography permits.',
    'Personal laundry, alcoholic beverages, extra à la carte food/beverage orders, and discretionary driver tips.',
];
?>

<section class="kht-section kht-inclusions-section" id="inclusions">
    <div class="container">

        <div style="text-align: center; max-width: 820px; margin: 0 auto 50px auto;">
            <span class="kht-tag-pill gold">
                <i class="fa-solid fa-scale-balanced"></i> <?php esc_html_e('100% Price Honesty', 'webassets'); ?>
            </span>
            <h2 class="kht-section-heading">
                <?php echo wp_kses_post(get_theme_mod('inclusions_heading', 'Inclusions vs. Exclusions: <span class="gradient-teal">Zero Hidden Surprises</span>')); ?>
            </h2>
            <p class="kht-section-lead">
                <?php echo esc_html(get_theme_mod('inclusions_lead', 'Unlike generic aggregators who hide local union taxi fees and heating charges, Taruk Travels lays out every single detail upfront so you never face unexpected costs on-ground.')); ?>
            </p>
        </div>

        <div class="row g-4 kht-comparison-grid">

            <!-- Col 1: What's Included -->
            <div class="col-lg-6">
                <div class="kht-compare-card kht-card-included">
                    <div class="kht-compare-header">
                        <div class="kht-compare-icon-badge included">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <span class="kht-compare-label text-success"><?php esc_html_e('100% COVERED & INCLUDED', 'webassets'); ?></span>
                            <h3><?php esc_html_e('What Your Package Includes', 'webassets'); ?></h3>
                        </div>
                    </div>

                    <ul class="kht-compare-list">
                        <?php foreach ($inclusions as $inc) : ?>
                            <li>
                                <i class="fa-solid fa-check text-success"></i>
                                <span><?php echo esc_html($inc); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Col 2: What's Excluded -->
            <div class="col-lg-6">
                <div class="kht-compare-card kht-card-excluded">
                    <div class="kht-compare-header">
                        <div class="kht-compare-icon-badge excluded">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                        <div>
                            <span class="kht-compare-label text-danger"><?php esc_html_e('HONEST TRANSPARENCY', 'webassets'); ?></span>
                            <h3><?php esc_html_e('What Is Handled Locally', 'webassets'); ?></h3>
                        </div>
                    </div>

                    <ul class="kht-compare-list">
                        <?php foreach ($exclusions as $exc) : ?>
                            <li>
                                <i class="fa-solid fa-xmark text-danger"></i>
                                <span><?php echo esc_html($exc); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Local Taxi Union Transparency Callout -->
        <div class="kht-union-notice-card">
            <div class="kht-union-notice-icon">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div class="kht-union-notice-content">
                <h5><?php esc_html_e('Important Note on Pahalgam & Gulmarg Local Taxi Unions', 'webassets'); ?></h5>
                <p><?php esc_html_e('Under Jammu & Kashmir transport regulations, outside private vehicles (including Srinagar tourist cabs) are not permitted by local taxi unions to operate within certain inner valley routes in Pahalgam (Aru, Betaab, Chandanwari) and Sonamarg (Zero Point). These must be engaged directly through the local union taxi stand. Our driver coordinates the booking directly on-site at official government-mandated union rates with zero middleman commissions.', 'webassets'); ?></p>
            </div>
        </div>

    </div>
</section>
