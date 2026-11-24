<?php
/**
 * Iconic Destinations CPT & Native Meta Box
 *
 * Provides full WordPress Admin control over destinations displayed on the landing page
 * including altitude, distance, trip counts, and featured imagery with zero plugins.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_destinations_cpt() {
    register_post_type('destinations', [
        'labels' => [
            'name'               => __('Destinations', 'webassets'),
            'singular_name'      => __('Destination', 'webassets'),
            'add_new'            => __('Add New Destination', 'webassets'),
            'add_new_item'       => __('Add New Destination', 'webassets'),
            'edit_item'          => __('Edit Destination', 'webassets'),
            'new_item'           => __('New Destination', 'webassets'),
            'view_item'          => __('View Destination', 'webassets'),
            'search_items'       => __('Search Destinations', 'webassets'),
            'not_found'          => __('No destinations found', 'webassets'),
            'not_found_in_trash' => __('No destinations found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-location-alt',
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'destinations'],
    ]);
}
add_action('init', 'webassets_register_destinations_cpt');

/**
 * Native Meta Box for Destination Details
 */
function webassets_add_destination_meta_box() {
    add_meta_box(
        'webassets_destination_details',
        __('Destination Specifications & Metrics', 'webassets'),
        'webassets_render_destination_meta_box',
        'destinations',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'webassets_add_destination_meta_box');

function webassets_render_destination_meta_box($post) {
    wp_nonce_field('webassets_save_destination_meta', 'webassets_destination_meta_nonce');

    $tag      = get_post_meta($post->ID, '_destination_tag', true);
    $altitude = get_post_meta($post->ID, '_destination_altitude', true);
    $distance = get_post_meta($post->ID, '_destination_distance', true);
    $trips    = get_post_meta($post->ID, '_destination_trips', true);
    $img_url  = get_post_meta($post->ID, '_destination_img_url', true);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label for="dest_tag"><?php esc_html_e('Subtitle Tag', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="dest_tag" name="_destination_tag" value="<?php echo esc_attr($tag); ?>" class="regular-text" placeholder="e.g. Skiing & Snow Resort">
                <p class="description"><?php esc_html_e('Gold badge text displayed under the destination name.', 'webassets'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="dest_altitude"><?php esc_html_e('Altitude', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="dest_altitude" name="_destination_altitude" value="<?php echo esc_attr($altitude); ?>" class="regular-text" placeholder="e.g. 2,650m or 8,690 ft">
            </td>
        </tr>
        <tr>
            <th><label for="dest_distance"><?php esc_html_e('Distance from Srinagar (SXR)', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="dest_distance" name="_destination_distance" value="<?php echo esc_attr($distance); ?>" class="regular-text" placeholder="e.g. 51 km from SXR">
            </td>
        </tr>
        <tr>
            <th><label for="dest_trips"><?php esc_html_e('Curated Trips Count', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="dest_trips" name="_destination_trips" value="<?php echo esc_attr($trips); ?>" class="regular-text" placeholder="e.g. 18 Curated Trips">
            </td>
        </tr>
        <tr>
            <th><label for="dest_img_url"><?php esc_html_e('Custom Image URL (Optional)', 'webassets'); ?></label></th>
            <td>
                <input type="text" id="dest_img_url" name="_destination_img_url" value="<?php echo esc_attr($img_url); ?>" class="large-text" placeholder="Leave empty to use Featured Image">
                <p class="description"><?php esc_html_e('If set, overrides the standard featured image.', 'webassets'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

function webassets_save_destination_meta($post_id) {
    if (!isset($_POST['webassets_destination_meta_nonce']) || !wp_verify_nonce($_POST['webassets_destination_meta_nonce'], 'webassets_save_destination_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = ['_destination_tag', '_destination_altitude', '_destination_distance', '_destination_trips', '_destination_img_url'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_destinations', 'webassets_save_destination_meta');
