<?php
/**
 * Tour Packages CPT & Native Meta Box (Replaces Advanced Custom Fields)
 *
 * Keeps post_type slug 'packagesposts' and exact ch_postmeta keys
 * (off, duration, location, superb, offer_price, price) for 100% data preservation.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_packages_cpt() {
    register_post_type('PackagesPosts', [
        'labels' => [
            'name'               => __('Tour Packages', 'webassets'),
            'singular_name'      => __('Tour Package', 'webassets'),
            'add_new'            => __('Add New Package', 'webassets'),
            'add_new_item'       => __('Add New Tour Package', 'webassets'),
            'edit_item'          => __('Edit Tour Package', 'webassets'),
            'new_item'           => __('New Tour Package', 'webassets'),
            'view_item'          => __('View Tour Package', 'webassets'),
            'search_items'       => __('Search Tour Packages', 'webassets'),
            'not_found'          => __('No packages found', 'webassets'),
            'not_found_in_trash' => __('No packages found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-palmtree',
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail'],
        'taxonomies'    => ['category', 'post_tag'],
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'packages'],
    ]);
    register_taxonomy_for_object_type('category', 'PackagesPosts');
    register_taxonomy_for_object_type('post_tag', 'PackagesPosts');
}
add_action('init', 'webassets_register_packages_cpt');

/**
 * Helper to dynamically assign FontAwesome icon based on category name/slug
 */
function webassets_get_category_icon($slug, $name = '') {
    $search = strtolower($slug . ' ' . $name);
    if (strpos($search, 'honeymoon') !== false || strpos($search, 'romantic') !== false) {
        return 'fa-solid fa-ring';
    }
    if (strpos($search, 'family') !== false || strpos($search, 'leisure') !== false) {
        return 'fa-solid fa-people-roof';
    }
    if (strpos($search, 'snow') !== false || strpos($search, 'winter') !== false || strpos($search, 'adventure') !== false || strpos($search, 'ski') !== false) {
        return 'fa-solid fa-snowflake';
    }
    if (strpos($search, 'houseboat') !== false || strpos($search, 'lake') !== false || strpos($search, 'shikara') !== false) {
        return 'fa-solid fa-sailboat';
    }
    if (strpos($search, 'trek') !== false || strpos($search, 'mountain') !== false || strpos($search, 'valley') !== false) {
        return 'fa-solid fa-mountain-sun';
    }
    if (strpos($search, 'heritage') !== false || strpos($search, 'culture') !== false) {
        return 'fa-solid fa-landmark';
    }
    return 'fa-solid fa-compass';
}

/**
 * Native Meta Box replacing ACF Field Group "Package" (ID 72)
 */
function webassets_add_package_meta_box() {
    add_meta_box(
        'webassets_package_details',
        __('Package Pricing & Details', 'webassets'),
        'webassets_render_package_meta_box',
        ['packagesposts', 'PackagesPosts'],
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'webassets_add_package_meta_box');

function webassets_render_package_meta_box($post) {
    wp_nonce_field('webassets_save_package_meta', 'webassets_package_meta_nonce');

    $duration    = get_post_meta($post->ID, 'duration', true);
    $location    = get_post_meta($post->ID, 'location', true);
    $price       = get_post_meta($post->ID, 'price', true);
    $offer_price = get_post_meta($post->ID, 'offer_price', true);
    $off         = get_post_meta($post->ID, 'off', true);
    $superb      = get_post_meta($post->ID, 'superb', true);
    $inclusions  = get_post_meta($post->ID, 'inclusions', true);
    $exclusions  = get_post_meta($post->ID, 'exclusions', true);

    $categories = get_terms([
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'exclude'    => [1], // Exclude 'Uncategorized'
        'orderby'    => 'term_id',
        'order'      => 'ASC',
    ]);

    $assigned_terms = wp_get_post_terms($post->ID, 'category', ['fields' => 'ids']);
    if (is_wp_error($assigned_terms)) {
        $assigned_terms = [];
    }

    $personas_raw = get_post_meta($post->ID, 'personas', true);
    $legacy_personas = is_array($personas_raw) ? $personas_raw : (!empty($personas_raw) ? explode(' ', $personas_raw) : []);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label><?php esc_html_e('Curated Circuit Categories (Filter Tabs)', 'webassets'); ?></label></th>
            <td>
                <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                    <fieldset style="display:flex; flex-wrap:wrap; gap:12px; margin: 4px 0 10px 0;">
                        <?php foreach ($categories as $cat) : 
                            $is_checked = in_array($cat->term_id, $assigned_terms, true) || in_array($cat->slug, $legacy_personas, true);
                            $icon_class = webassets_get_category_icon($cat->slug, $cat->name);
                        ?>
                            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; background:<?php echo $is_checked ? '#f0fdf4' : '#f8fafc'; ?>; padding:8px 14px; border:1.5px solid <?php echo $is_checked ? '#16a34a' : '#cbd5e1'; ?>; border-radius:8px; font-weight:600; color:#0f172a; transition:all 0.15s ease;">
                                <input type="checkbox" name="package_categories[]" value="<?php echo esc_attr($cat->term_id); ?>" <?php checked($is_checked); ?>>
                                <i class="<?php echo esc_attr($icon_class); ?>" style="color:#015F69;"></i>
                                <span><?php echo esc_html($cat->name); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php else : ?>
                    <p style="color:#64748b;"><?php esc_html_e('No categories found.', 'webassets'); ?></p>
                <?php endif; ?>
                <p class="description">
                    <?php esc_html_e('Select which filter tabs this package appears under on the landing page.', 'webassets'); ?>
                    <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=category&post_type=packagesposts')); ?>" target="_blank" style="font-weight:700; margin-left:8px; text-decoration:underline;">
                        <?php esc_html_e('Manage, Edit & Add Categories Here', 'webassets'); ?> &rarr;
                    </a>
                </p>
            </td>
        </tr>
        <tr>
            <th><label for="pkg_duration"><?php esc_html_e('Duration', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="pkg_duration" name="duration" value="<?php echo esc_attr($duration); ?>" class="regular-text" placeholder="e.g. 5 Nights / 6 Days">
            </td>
        </tr>
        <tr>
            <th><label for="pkg_location"><?php esc_html_e('Location / Route', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="pkg_location" name="location" value="<?php echo esc_attr($location); ?>" class="regular-text" placeholder="e.g. Srinagar • Gulmarg • Pahalgam">
            </td>
        </tr>
        <tr>
            <th><label for="pkg_price"><?php esc_html_e('Current Price (₹ P/P)', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="pkg_price" name="price" value="<?php echo esc_attr($price); ?>" class="regular-text" placeholder="e.g. 12,999">
            </td>
        </tr>
        <tr>
            <th><label for="pkg_offer_price"><?php esc_html_e('Original / Cut Price (₹)', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="pkg_offer_price" name="offer_price" value="<?php echo esc_attr($offer_price); ?>" class="regular-text" placeholder="e.g. 18,500">
            </td>
        </tr>
        <tr>
            <th><label for="pkg_off"><?php esc_html_e('Discount Percentage (%)', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="pkg_off" name="off" value="<?php echo esc_attr($off); ?>" class="small-text" placeholder="e.g. 30">
                <p class="description"><?php esc_html_e('Numeric value only (displayed as "% OFF"). Leave blank for "Best Seller" badge.', 'webassets'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="pkg_superb"><?php esc_html_e('Rating Text', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="pkg_superb" name="superb" value="<?php echo esc_attr($superb); ?>" class="regular-text" placeholder="e.g. 4.9/5 Rating (Verified)">
            </td>
        </tr>
        <tr>
            <th><label for="pkg_inclusions"><?php esc_html_e("What's Included (One per line)", 'webassets'); ?></label></th>
            <td>
                <textarea id="pkg_inclusions" name="inclusions" rows="6" class="large-text" placeholder="Accommodation in Hotels/Houseboat as per itinerary&#10;Daily Breakfast & Dinner (MAP Meal Plan)&#10;Private vehicle for all transfers & sightseeing"><?php echo esc_textarea($inclusions); ?></textarea>
                <p class="description"><?php esc_html_e('Enter one inclusion per line. Shown on the single package page.', 'webassets'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="pkg_exclusions"><?php esc_html_e("What's Excluded (One per line)", 'webassets'); ?></label></th>
            <td>
                <textarea id="pkg_exclusions" name="exclusions" rows="6" class="large-text" placeholder="Airfare / Train Tickets&#10;Lunch and personal expenses&#10;Gondola Ride Tickets (Gulmarg)"><?php echo esc_textarea($exclusions); ?></textarea>
                <p class="description"><?php esc_html_e('Enter one exclusion per line. Shown on the single package page.', 'webassets'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

function webassets_save_package_meta($post_id) {
    if (!isset($_POST['webassets_package_meta_nonce']) || !wp_verify_nonce($_POST['webassets_package_meta_nonce'], 'webassets_save_package_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = ['duration', 'location', 'price', 'offer_price', 'off', 'superb'];
    foreach ($fields as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }

    foreach (['inclusions', 'exclusions'] as $textarea_key) {
        if (isset($_POST[$textarea_key])) {
            update_post_meta($post_id, $textarea_key, sanitize_textarea_field(wp_unslash($_POST[$textarea_key])));
        }
    }

    $cat_ids = isset($_POST['package_categories']) ? array_map('intval', (array) $_POST['package_categories']) : [];
    wp_set_object_terms($post_id, $cat_ids, 'category');

    $slugs = [];
    foreach ($cat_ids as $cid) {
        $t = get_term($cid, 'category');
        if ($t && !is_wp_error($t)) {
            $slugs[] = $t->slug;
        }
    }
    update_post_meta($post_id, 'personas', implode(' ', $slugs));
}
add_action('save_post', 'webassets_save_package_meta');
