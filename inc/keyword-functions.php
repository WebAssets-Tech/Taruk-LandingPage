<?php
/**
 * Trending Destination Keywords / Themes CPT
 *
 * Preserves existing post_type slug 'KeywordsPosts' (10 existing items).
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_keywords_cpt() {
    register_post_type('KeywordsPosts', [
        'labels' => [
            'name'               => __('Destination Themes', 'webassets'),
            'singular_name'      => __('Destination Theme', 'webassets'),
            'add_new'            => __('Add New Theme', 'webassets'),
            'add_new_item'       => __('Add New Destination Theme', 'webassets'),
            'edit_item'          => __('Edit Destination Theme', 'webassets'),
            'new_item'           => __('New Destination Theme', 'webassets'),
            'search_items'       => __('Search Themes', 'webassets'),
            'not_found'          => __('No themes found', 'webassets'),
            'not_found_in_trash' => __('No themes found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-tag',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'webassets_register_keywords_cpt');
