<?php
/**
 * Frequently Asked Questions (FAQ) CPT — Powers On-Page Accordion & FAQPage JSON-LD
 *
 * @package WebAssets_Taruk_Travels
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_faq_cpt() {
    register_post_type('faq', [
        'labels' => [
            'name'               => __('FAQs', 'webassets'),
            'singular_name'      => __('FAQ', 'webassets'),
            'add_new'            => __('Add New FAQ', 'webassets'),
            'add_new_item'       => __('Add New FAQ', 'webassets'),
            'edit_item'          => __('Edit FAQ', 'webassets'),
            'new_item'           => __('New FAQ', 'webassets'),
            'search_items'       => __('Search FAQs', 'webassets'),
            'not_found'          => __('No FAQs found', 'webassets'),
            'not_found_in_trash' => __('No FAQs found in Trash', 'webassets'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'exclude_from_search' => true,
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => ['title', 'editor', 'page-attributes'],
        'show_in_rest'        => true,
    ]);
}
add_action('init', 'webassets_register_faq_cpt');
