<?php
/**
 * Photo Gallery CPT, Custom Taxonomy & Native Meta Box
 *
 * Provides full WordPress Admin control over photo gallery items, categories,
 * locations, and images with zero plugins.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register 'gallery_category' hierarchical taxonomy for tour_gallery
 */
function webassets_register_gallery_taxonomy() {
    $labels = [
        'name'              => _x('Gallery Categories', 'taxonomy general name', 'webassets'),
        'singular_name'     => _x('Gallery Category', 'taxonomy singular name', 'webassets'),
        'search_items'      => __('Search Gallery Categories', 'webassets'),
        'all_items'         => __('All Gallery Categories', 'webassets'),
        'parent_item'       => __('Parent Category', 'webassets'),
        'parent_item_colon' => __('Parent Category:', 'webassets'),
        'edit_item'         => __('Edit Gallery Category', 'webassets'),
        'update_item'       => __('Update Gallery Category', 'webassets'),
        'add_new_item'      => __('Add New Gallery Category', 'webassets'),
        'new_item_name'     => __('New Gallery Category Name', 'webassets'),
        'menu_name'         => __('Gallery Categories', 'webassets'),
    ];

    register_taxonomy('gallery_category', ['tour_gallery'], [
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'gallery-category'],
    ]);
}
add_action('init', 'webassets_register_gallery_taxonomy', 0);

/**
 * Register 'tour_gallery' Post Type
 */
function webassets_register_gallery_cpt() {
    register_post_type('tour_gallery', [
        'labels' => [
            'name'               => __('Photo Gallery', 'webassets'),
            'singular_name'      => __('Gallery Photo', 'webassets'),
            'add_new'            => __('Add New Photo', 'webassets'),
            'add_new_item'       => __('Add New Gallery Photo', 'webassets'),
            'edit_item'          => __('Edit Gallery Photo', 'webassets'),
            'new_item'           => __('New Gallery Photo', 'webassets'),
            'view_item'          => __('View Gallery Photo', 'webassets'),
            'search_items'       => __('Search Gallery', 'webassets'),
            'not_found'          => __('No photos found', 'webassets'),
            'not_found_in_trash' => __('No photos found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-format-gallery',
        'supports'      => ['title', 'thumbnail', 'page-attributes'],
        'taxonomies'    => ['gallery_category'],
        'show_in_rest'  => true,
    ]);
    register_taxonomy_for_object_type('gallery_category', 'tour_gallery');
}
add_action('init', 'webassets_register_gallery_cpt', 1);

/**
 * Helper to dynamically assign FontAwesome icon based on gallery category slug/name
 */
function webassets_get_gallery_category_icon($slug, $name = '') {
    $search = strtolower($slug . ' ' . $name);
    if (strpos($search, 'houseboat') !== false || strpos($search, 'lake') !== false || strpos($search, 'shikara') !== false || strpos($search, 'boat') !== false) {
        return 'fa-solid fa-sailboat';
    }
    if (strpos($search, 'snow') !== false || strpos($search, 'winter') !== false || strpos($search, 'ski') !== false || strpos($search, 'gondola') !== false) {
        return 'fa-solid fa-snowflake';
    }
    if (strpos($search, 'honeymoon') !== false || strpos($search, 'romantic') !== false || strpos($search, 'couple') !== false) {
        return 'fa-solid fa-heart';
    }
    if (strpos($search, 'offbeat') !== false || strpos($search, 'valley') !== false || strpos($search, 'trek') !== false || strpos($search, 'adventure') !== false) {
        return 'fa-solid fa-compass';
    }
    if (strpos($search, 'landscape') !== false || strpos($search, 'mountain') !== false || strpos($search, 'nature') !== false || strpos($search, 'meadow') !== false || strpos($search, 'alpine') !== false) {
        return 'fa-solid fa-mountain-sun';
    }
    if (strpos($search, 'river') !== false || strpos($search, 'water') !== false) {
        return 'fa-solid fa-water';
    }
    return 'fa-solid fa-camera-retro';
}

/**
 * Native Meta Box for Gallery Item Details
 */
function webassets_add_gallery_meta_box() {
    add_meta_box(
        'webassets_gallery_details',
        __('Photo Details & Dynamic Filter Categories', 'webassets'),
        'webassets_render_gallery_meta_box',
        'tour_gallery',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'webassets_add_gallery_meta_box');

/**
 * Render Meta Box in WordPress Admin Post Editor
 */
function webassets_render_gallery_meta_box($post) {
    wp_nonce_field('webassets_save_gallery_meta', 'webassets_gallery_meta_nonce');

    $location = get_post_meta($post->ID, '_gallery_location', true);
    $img_url  = get_post_meta($post->ID, '_gallery_img_url', true);
    $legacy_cat = get_post_meta($post->ID, '_gallery_category', true);

    // Fetch dynamic categories from gallery_category taxonomy
    $categories = get_terms([
        'taxonomy'   => 'gallery_category',
        'hide_empty' => false,
        'orderby'    => 'term_id',
        'order'      => 'ASC',
    ]);

    // Assigned taxonomy term IDs
    $assigned_terms = wp_get_post_terms($post->ID, 'gallery_category', ['fields' => 'ids']);
    if (is_wp_error($assigned_terms)) {
        $assigned_terms = [];
    }

    $manage_cat_url = admin_url('edit-tags.php?taxonomy=gallery_category&post_type=tour_gallery');
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label><?php esc_html_e('Filter Category', 'webassets'); ?></label></th>
            <td>
                <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                    <fieldset style="display:flex; flex-wrap:wrap; gap:12px; margin: 4px 0 10px 0;">
                        <?php foreach ($categories as $cat) : 
                            $is_checked = in_array($cat->term_id, $assigned_terms, true) || ($cat->slug === $legacy_cat && empty($assigned_terms));
                            $icon_class = webassets_get_gallery_category_icon($cat->slug, $cat->name);
                        ?>
                            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; background:<?php echo $is_checked ? '#f0fdf4' : '#f8fafc'; ?>; padding:8px 14px; border:1.5px solid <?php echo $is_checked ? '#16a34a' : '#cbd5e1'; ?>; border-radius:8px; font-weight:600; color:#0f172a; transition:all 0.15s ease;">
                                <input type="checkbox" name="gallery_categories[]" value="<?php echo esc_attr($cat->term_id); ?>" <?php checked($is_checked); ?>>
                                <i class="<?php echo esc_attr($icon_class); ?>" style="color:#015F69;"></i>
                                <span><?php echo esc_html($cat->name); ?></span>
                                <span style="font-size:11px; color:#64748b; font-weight:normal;">(<?php echo esc_html($cat->slug); ?>)</span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php else : ?>
                    <p style="color:#64748b; margin-bottom: 8px;">
                        <em><?php esc_html_e('No gallery categories found yet.', 'webassets'); ?></em>
                    </p>
                <?php endif; ?>

                <p class="description" style="margin-top:6px;">
                    <?php esc_html_e('Determines which filter tab this photo appears under on the landing page.', 'webassets'); ?>
                    <a href="<?php echo esc_url($manage_cat_url); ?>" target="_blank" style="font-weight:700; margin-left:8px; text-decoration:underline; color:#015F69;">
                        <?php esc_html_e('Manage, Add & Edit Categories Here', 'webassets'); ?> &rarr;
                    </a>
                </p>
            </td>
        </tr>
        <tr>
            <th><label for="gal_location"><?php esc_html_e('Photo Location', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="gal_location" name="_gallery_location" value="<?php echo esc_attr($location); ?>" class="regular-text" placeholder="e.g. Dal Lake, Srinagar or Betaab Valley, Pahalgam">
                <p class="description"><?php esc_html_e('Displayed in the photo badge overlay.', 'webassets'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="gal_img_url"><?php esc_html_e('Custom Image URL (Optional)', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="gal_img_url" name="_gallery_img_url" value="<?php echo esc_attr($img_url); ?>" class="large-text" placeholder="Leave empty to use Featured Image">
                <p class="description"><?php esc_html_e('If set, overrides the standard featured image.', 'webassets'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save Gallery Post Meta & Taxonomy Terms
 */
function webassets_save_gallery_meta($post_id) {
    if (!isset($_POST['webassets_gallery_meta_nonce']) || !wp_verify_nonce($_POST['webassets_gallery_meta_nonce'], 'webassets_save_gallery_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save Location & Custom Image URL
    if (isset($_POST['_gallery_location'])) {
        update_post_meta($post_id, '_gallery_location', sanitize_text_field($_POST['_gallery_location']));
    }
    if (isset($_POST['_gallery_img_url'])) {
        update_post_meta($post_id, '_gallery_img_url', esc_url_raw($_POST['_gallery_img_url']));
    }

    // Save Categories
    if (isset($_POST['gallery_categories']) && is_array($_POST['gallery_categories'])) {
        $cat_ids = array_map('intval', $_POST['gallery_categories']);
        wp_set_object_terms($post_id, $cat_ids, 'gallery_category');

        // Sync legacy _gallery_category meta with first term slug
        $first_term = get_term($cat_ids[0], 'gallery_category');
        if ($first_term && !is_wp_error($first_term)) {
            update_post_meta($post_id, '_gallery_category', $first_term->slug);
        }
    } else {
        // If checkboxes were unchecked
        wp_set_object_terms($post_id, [], 'gallery_category');
        delete_post_meta($post_id, '_gallery_category');
    }
}
add_action('save_post_tour_gallery', 'webassets_save_gallery_meta');
