<?php
/**
 * Guest Reviews / Testimonials CPT (Replaces Trustindex Google Reviews Plugin)
 *
 * Stores verified customer reviews natively in WordPress with star rating,
 * review date, source label, and optional reviewer photo URL.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_testimonials_cpt() {
    register_post_type('testimonials', [
        'labels' => [
            'name'               => __('Guest Reviews', 'webassets'),
            'singular_name'      => __('Guest Review', 'webassets'),
            'add_new'            => __('Add New Review', 'webassets'),
            'add_new_item'       => __('Add New Guest Review', 'webassets'),
            'edit_item'          => __('Edit Guest Review', 'webassets'),
            'new_item'           => __('New Guest Review', 'webassets'),
            'search_items'       => __('Search Guest Reviews', 'webassets'),
            'not_found'          => __('No guest reviews found', 'webassets'),
            'not_found_in_trash' => __('No guest reviews found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-format-quote',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'webassets_register_testimonials_cpt');

function webassets_add_testimonial_meta_box() {
    add_meta_box(
        'webassets_testimonial_meta',
        __('Review Details', 'webassets'),
        'webassets_render_testimonial_meta_box',
        'testimonials',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'webassets_add_testimonial_meta_box');

function webassets_render_testimonial_meta_box($post) {
    wp_nonce_field('webassets_save_testimonial_meta', 'webassets_testimonial_meta_nonce');

    $rating     = get_post_meta($post->ID, '_review_rating', true) ?: '5';
    $date       = get_post_meta($post->ID, '_review_date', true);
    $source     = get_post_meta($post->ID, '_review_source', true) ?: 'Google Verified Review';
    $avatar_url = get_post_meta($post->ID, '_review_avatar_url', true);
    ?>
    <p>
        <label for="review_rating"><strong><?php esc_html_e('Star Rating (1–5)', 'webassets'); ?></strong></label><br>
        <input type="number" id="review_rating" name="_review_rating" min="1" max="5" step="0.5" value="<?php echo esc_attr($rating); ?>" style="width:100%;">
    </p>
    <p>
        <label for="review_date"><strong><?php esc_html_e('Review Date', 'webassets'); ?></strong></label><br>
        <input type="date" id="review_date" name="_review_date" value="<?php echo esc_attr($date); ?>" style="width:100%;">
    </p>
    <p>
        <label for="review_source"><strong><?php esc_html_e('Source / Badge', 'webassets'); ?></strong></label><br>
        <input type="text" id="review_source" name="_review_source" value="<?php echo esc_attr($source); ?>" style="width:100%;">
    </p>
    <p>
        <label for="review_avatar_url"><strong><?php esc_html_e('Reviewer Photo URL (optional)', 'webassets'); ?></strong></label><br>
        <input type="url" id="review_avatar_url" name="_review_avatar_url" value="<?php echo esc_url($avatar_url); ?>" style="width:100%;" placeholder="https://...">
        <span class="description"><?php esc_html_e('Used if no Featured Image is set.', 'webassets'); ?></span>
    </p>
    <?php
}

function webassets_save_testimonial_meta($post_id) {
    if (!isset($_POST['webassets_testimonial_meta_nonce']) || !wp_verify_nonce($_POST['webassets_testimonial_meta_nonce'], 'webassets_save_testimonial_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['_review_rating'])) {
        $rating = min(5, max(1, floatval($_POST['_review_rating'])));
        update_post_meta($post_id, '_review_rating', $rating);
    }
    if (isset($_POST['_review_date'])) {
        update_post_meta($post_id, '_review_date', sanitize_text_field(wp_unslash($_POST['_review_date'])));
    }
    if (isset($_POST['_review_source'])) {
        update_post_meta($post_id, '_review_source', sanitize_text_field(wp_unslash($_POST['_review_source'])));
    }
    if (isset($_POST['_review_avatar_url'])) {
        update_post_meta($post_id, '_review_avatar_url', esc_url_raw(wp_unslash($_POST['_review_avatar_url'])));
    }
}
add_action('save_post_testimonials', 'webassets_save_testimonial_meta');

/**
 * Fetch Structured Reviews for Google Reviews Showcase Slider
 *
 * @return array
 */
function taruk_get_google_reviews() {
    $biz_name      = get_theme_mod('google_business_name', 'Taruk Travels Srinagar');
    $rating_score  = get_theme_mod('google_rating_score', '5.0');
    $reviews_count = get_theme_mod('google_total_reviews_count', '120+ reviews');
    $maps_url      = get_theme_mod('google_maps_url', 'https://maps.app.goo.gl/NbUr1m1rQMqrXWu79');
    if (empty($maps_url)) {
        $maps_url = get_theme_mod('google_map_link', 'https://maps.app.goo.gl/NbUr1m1rQMqrXWu79');
    }
    $write_rev_url = $maps_url;

    $db_reviews  = [];
    $testi_posts = get_posts([
        'post_type'      => ['testimonials', 'testimonial'],
        'posts_per_page' => 12,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    if (!empty($testi_posts)) {
        foreach ($testi_posts as $tp) {
            $rating_meta = get_post_meta($tp->ID, '_review_rating', true);
            if (!$rating_meta) {
                $rating_meta = get_post_meta($tp->ID, '_testimonial_rating', true);
            }
            $star_val    = $rating_meta ? (int) round(floatval($rating_meta)) : 5;
            $date_meta   = get_post_meta($tp->ID, '_review_date', true);
            $avatar_meta = get_post_meta($tp->ID, '_review_avatar_url', true);
            $thumb_url   = has_post_thumbnail($tp->ID) ? get_the_post_thumbnail_url($tp->ID, 'thumbnail') : $avatar_meta;

            $date_label = !empty($date_meta) ? date_i18n('M j, Y', strtotime($date_meta)) : 'Verified Kashmir Traveler';

            $db_reviews[] = [
                'author_name'               => html_entity_decode(sanitize_text_field($tp->post_title)),
                'profile_photo_url'         => $thumb_url,
                'rating'                    => $star_val,
                'relative_time_description' => $date_label,
                'text'                      => wp_strip_all_tags($tp->post_content),
                'author_url'                => $maps_url,
            ];
        }
    }

    return [
        'source'           => 'testimonials_cpt',
        'business_name'    => $biz_name,
        'rating'           => $rating_score,
        'total_reviews'    => $reviews_count,
        'maps_url'         => $maps_url,
        'write_review_url' => $write_rev_url,
        'reviews'          => $db_reviews,
    ];
}
