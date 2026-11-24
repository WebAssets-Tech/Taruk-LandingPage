<?php
/**
 * Accreditations & Certified Partners CPT (Replaces DD Post Carousel Plugin)
 *
 * Preserves existing post_type slug 'ReviewPosts' where the 7 partner/accreditation
 * logos (TAFI, ADTOI, TAAI, Chamber, JK Tourism, TASK, Alliance) are stored.
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_accreditations_cpt() {
    register_post_type('ReviewPosts', [
        'labels' => [
            'name'               => __('Accreditations & Partners', 'webassets'),
            'singular_name'      => __('Accreditation', 'webassets'),
            'add_new'            => __('Add New Partner', 'webassets'),
            'add_new_item'       => __('Add New Accreditation / Partner', 'webassets'),
            'edit_item'          => __('Edit Accreditation', 'webassets'),
            'new_item'           => __('New Accreditation', 'webassets'),
            'search_items'       => __('Search Accreditations', 'webassets'),
            'not_found'          => __('No accreditations found', 'webassets'),
            'not_found_in_trash' => __('No accreditations found in Trash', 'webassets'),
        ],
        'public'        => true,
        'hierarchical'  => false,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-awards',
        'supports'      => ['title', 'thumbnail'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'webassets_register_accreditations_cpt');
