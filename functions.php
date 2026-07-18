<?php
/** Theme functions. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once get_template_directory() . '/function/post-types.php';
require_once get_template_directory() . '/function/program-functions.php';

function tentmaker_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => __( 'Primary Menu', 'tentmaker' ) ) );
}
add_action( 'after_setup_theme', 'tentmaker_theme_setup' );

function tentmaker_enqueue_assets() {
    wp_enqueue_style( 'tentmaker-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    $file = get_template_directory() . '/assets/css/programs.css';
    if ( file_exists( $file ) ) {
        wp_enqueue_style( 'tentmaker-programs', get_template_directory_uri() . '/assets/css/programs.css', array( 'tentmaker-style' ), filemtime( $file ) );
    }
}
add_action( 'wp_enqueue_scripts', 'tentmaker_enqueue_assets' );
