<?php
/**
 * Global Sidebar Template (WebAssets SOP — Properly uses wp_reset_postdata())
 *
 * @package WebAssets_Taruk_Travels
 */

$wa_phone     = '+91 88997 79926';
$wa_phone_raw = '918899779926';
$wa_url       = 'https://wa.me/' . $wa_phone_raw . '?text=' . rawurlencode('Hello Taruk Travels, I am planning a trip to Kashmir. Please share package details.');
?>
<aside id="sidebar" class="webassets-sidebar">

    <!-- Search Widget -->
    <div class="webassets-widget widget widget_search">
        <h3 class="widget-title">
            <span class="widget-title-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
            <span class="widget-title-text"><?php esc_html_e('Search Packages', 'webassets'); ?></span>
        </h3>
        <?php get_search_form(); ?>
    </div>

    <!-- VIP Travel Assistance Callout Widget -->
    <div class="webassets-widget widget widget_vip_callout">
        <div class="widget-callout-card">
            <div class="widget-callout-badge">
                <i class="fa-solid fa-shield-halved"></i> <?php esc_html_e('Direct Srinagar Operator', 'webassets'); ?>
            </div>
            <h4 class="widget-callout-title"><?php esc_html_e('Planning a Kashmir Trip?', 'webassets'); ?></h4>
            <p class="widget-callout-desc"><?php esc_html_e('Get custom itineraries, heated houseboat rates & private cab quotes in 15 mins.', 'webassets'); ?></p>
            <div class="widget-callout-actions">
                <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer" class="widget-btn-wa">
                    <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Instant WhatsApp', 'webassets'); ?>
                </a>
                <a href="tel:<?php echo esc_attr($wa_phone_raw); ?>" class="widget-btn-call">
                    <i class="fa-solid fa-phone"></i> <?php echo esc_html($wa_phone); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Top Tour Packages Widget -->
    <div class="webassets-widget widget widget_recent_entries widget_packages">
        <h3 class="widget-title">
            <span class="widget-title-icon"><i class="fa-solid fa-mountain-sun"></i></span>
            <span class="widget-title-text"><?php esc_html_e('Top Tour Packages', 'webassets'); ?></span>
        </h3>
        <ul class="widget-package-list">
            <?php
            $pkg_sidebar_query = new WP_Query([
                'post_type'      => 'PackagesPosts',
                'post_status'    => 'publish',
                'posts_per_page' => 7,
                'orderby'        => 'title',
                'order'          => 'ASC',
            ]);

            if ($pkg_sidebar_query->have_posts()) :
                while ($pkg_sidebar_query->have_posts()) :
                    $pkg_sidebar_query->the_post();
                    ?>
                    <li class="widget-package-item">
                        <a href="<?php the_permalink(); ?>" class="widget-package-link">
                            <span class="pkg-bullet"><i class="fa-solid fa-compass"></i></span>
                            <span class="pkg-name"><?php the_title(); ?></span>
                            <span class="pkg-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                        </a>
                    </li>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <li class="widget-package-item text-muted small p-2"><?php esc_html_e('No tour packages found.', 'webassets'); ?></li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Popular Kashmir Themes Widget -->
    <div class="webassets-widget widget widget_themes">
        <h3 class="widget-title">
            <span class="widget-title-icon"><i class="fa-solid fa-tags"></i></span>
            <span class="widget-title-text"><?php esc_html_e('Popular Kashmir Themes', 'webassets'); ?></span>
        </h3>
        <div class="widget-theme-pills">
            <?php
            $kw_sidebar_query = new WP_Query([
                'post_type'      => 'KeywordsPosts',
                'post_status'    => 'publish',
                'posts_per_page' => 8,
                'orderby'        => 'title',
                'order'          => 'ASC',
            ]);

            if ($kw_sidebar_query->have_posts()) :
                while ($kw_sidebar_query->have_posts()) :
                    $kw_sidebar_query->the_post();
                    ?>
                    <a href="<?php echo esc_url(home_url('/#packages')); ?>" class="widget-theme-pill">
                        <i class="fa-solid fa-sparkles"></i> <?php the_title(); ?>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>

    <?php if (is_active_sidebar('sidebar')) :
        dynamic_sidebar('sidebar');
    endif; ?>

</aside>
