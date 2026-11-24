<?php
/**
 * Native Lead / Enquiries CPT (Stores All Form Submissions Safely in WP Admin)
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_inquiries_cpt() {
    register_post_type('inquiries', [
        'labels' => [
            'name'               => __('Enquiries', 'webassets'),
            'singular_name'      => __('Enquiry', 'webassets'),
            'edit_item'          => __('View Enquiry', 'webassets'),
            'search_items'       => __('Search Enquiries', 'webassets'),
            'not_found'          => __('No enquiries yet', 'webassets'),
            'not_found_in_trash' => __('No enquiries in Trash', 'webassets'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-email-alt',
        'supports'            => ['title', 'editor'],
        'capability_type'     => 'post',
        'capabilities'        => ['create_posts' => 'do_not_allow'],
        'map_meta_cap'        => true,
    ]);
}
add_action('init', 'webassets_register_inquiries_cpt');

function webassets_inquiries_columns($columns) {
    return [
        'cb'           => $columns['cb'],
        'title'        => __('Traveller', 'webassets'),
        'inq_phone'    => __('Phone', 'webassets'),
        'inq_email'    => __('Email', 'webassets'),
        'inq_persons'  => __('Persons', 'webassets'),
        'inq_arrival'  => __('Arrival Date', 'webassets'),
        'inq_source'   => __('Form', 'webassets'),
        'date'         => __('Submitted', 'webassets'),
    ];
}
add_filter('manage_inquiries_posts_columns', 'webassets_inquiries_columns');

function webassets_inquiries_column_data($column, $post_id) {
    switch ($column) {
        case 'inq_phone':
            echo esc_html(get_post_meta($post_id, '_inq_phone', true));
            break;
        case 'inq_email':
            echo esc_html(get_post_meta($post_id, '_inq_email', true) ?: '—');
            break;
        case 'inq_persons':
            echo esc_html(get_post_meta($post_id, '_inq_persons', true) ?: '—');
            break;
        case 'inq_arrival':
            echo esc_html(get_post_meta($post_id, '_inq_arrival', true) ?: '—');
            break;
        case 'inq_source':
            echo esc_html(get_post_meta($post_id, '_inq_source', true) ?: 'Website');
            break;
    }
}
add_action('manage_inquiries_posts_custom_column', 'webassets_inquiries_column_data', 10, 2);
