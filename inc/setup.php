<?php
/**
 * Theme setup: supports, menus, image sizes, widgets.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', 'shf_theme_setup' );
function shf_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'script', 'style' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 44,
        'width'       => 44,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'align-wide' );

    add_image_size( 'story-card', 400, 300, true );
    add_image_size( 'story-hero', 800, 600, true );
    add_image_size( 'hero-large', 1200, 800, true );

    load_theme_textdomain( 'student-hope', SHF_DIR . '/languages' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'student-hope' ),
        'footer'  => __( 'Footer Menu', 'student-hope' ),
    ) );
}

add_action( 'widgets_init', 'shf_widgets_init' );
function shf_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer 1', 'student-hope' ),
        'id'            => 'footer-1',
        'description'   => __( 'Appears in the footer.', 'student-hope' ),
        'before_widget' => '<div id="%1$s" class="shf-footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<b class="sf" style="color:#ffb703;font-size:16px;display:block;margin-bottom:8px;">',
        'after_title'   => '</b>',
    ) );
}

if ( ! isset( $GLOBALS['content_width'] ) ) {
    $GLOBALS['content_width'] = 1180;
}

add_filter( 'excerpt_length', function () { return 30; }, 999 );
add_filter( 'excerpt_more',  function () { return '…'; } );

// Remove emoji bloat.
add_action( 'init', function () {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );

// Remove generator meta tag.
remove_action( 'wp_head', 'wp_generator' );