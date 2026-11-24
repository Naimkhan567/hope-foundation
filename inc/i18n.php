<?php
/**
 * Multilingual integration (Polylang or Multilify).
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', function () {
    load_theme_textdomain( 'student-hope', SHF_DIR . '/languages' );
} );

function shf_current_lang() {
    if ( function_exists( 'pll_current_language' ) ) return pll_current_language();
    if ( function_exists( 'multilify_current_language' ) ) return multilify_current_language();
    $locale = get_locale();
    return strpos( $locale, 'bn' ) === 0 ? 'bn' : 'en';
}

function shf_is_bengali() {
    return 'bn' === shf_current_lang();
}

add_filter( 'body_class', function ( $classes ) {
    $classes[] = 'lang-' . shf_current_lang();
    if ( shf_is_bengali() ) $classes[] = 'is-bengali';
    return $classes;
} );

// Register strings with Polylang if present.
add_action( 'init', function () {
    if ( function_exists( 'pll_register_string' ) ) {
        pll_register_string( 'shf-tagline',     'Educate · Empower · Elevate', 'student-hope' );
        pll_register_string( 'shf-footer-copy', 'All rights reserved.',       'student-hope' );
    }
} );