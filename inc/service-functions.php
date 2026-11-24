<?php
/**
 * Services / Why Choose Us Advantage CPT
 *
 * Preserves existing post_type slug 'ServicesPosts' (4 existing items).
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_services_cpt() {
    register_post_type('ServicesPosts', [
        'labels' => [
            'name'               => __('Services & Features', 'webassets'),
            'singular_name'      => __('Service Feature', 'webassets'),
            'add_new'            => __('Add New Feature', 'webassets'),
            'add_new_item'       => __('Add New Service Feature', 'webassets'),
            'edit_item'          => __('Edit Service Feature', 'webassets'),
            'new_item'           => __('New Service Feature', 'webassets'),
            'view_item'          => __('View Service Feature', 'webassets'),
            'search_items'       => __('Search Services', 'webassets'),
            'not_found'          => __('No services found', 'webassets'),
            'not_found_in_trash' => __('No services found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-star-filled',
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'webassets_register_services_cpt');
