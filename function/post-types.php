<?php
/** Program post type and taxonomy. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tentmaker_register_program_post_type() {
    register_post_type( 'tm_program', array(
        'labels' => array(
            'name' => __( 'Programs', 'tentmaker' ),
            'singular_name' => __( 'Program', 'tentmaker' ),
            'add_new_item' => __( 'Add New Program', 'tentmaker' ),
            'edit_item' => __( 'Edit Program', 'tentmaker' ),
            'view_item' => __( 'View Program', 'tentmaker' ),
            'all_items' => __( 'All Programs', 'tentmaker' ),
        ),
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => 'programs',
        'rewrite' => array( 'slug' => 'program', 'with_front' => false ),
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
    ) );
}
add_action( 'init', 'tentmaker_register_program_post_type' );

function tentmaker_register_program_category() {
    register_taxonomy( 'program_category', array( 'tm_program' ), array(
        'labels' => array(
            'name' => __( 'Program Categories', 'tentmaker' ),
            'singular_name' => __( 'Program Category', 'tentmaker' ),
        ),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'rewrite' => array( 'slug' => 'program-category' ),
    ) );
}
add_action( 'init', 'tentmaker_register_program_category' );
