<?php
/**
 * Enqueue CSS and JS, expose SHF global to scripts.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'shf_enqueue_assets' );
function shf_enqueue_assets() {

    // Fonts (mirrors your design).
    wp_enqueue_style(
        'shf-fonts',
        'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;700;800&family=Noto+Sans+Bengali:wght@400;500;700;800&display=swap',
        array(),
        null
    );

    // CSS layers.
    wp_enqueue_style( 'shf-tokens',     SHF_URI . '/assets/css/tokens.css',     array(), SHF_VERSION );
    wp_enqueue_style( 'shf-reset',      SHF_URI . '/assets/css/reset.css',      array( 'shf-tokens' ), SHF_VERSION );
    wp_enqueue_style( 'shf-base',       SHF_URI . '/assets/css/base.css',       array( 'shf-reset' ), SHF_VERSION );
    wp_enqueue_style( 'shf-layout',     SHF_URI . '/assets/css/layout.css',     array( 'shf-base' ), SHF_VERSION );
    wp_enqueue_style( 'shf-components', SHF_URI . '/assets/css/components.css', array( 'shf-layout' ), SHF_VERSION );
    wp_enqueue_style( 'shf-forms',      SHF_URI . '/assets/css/forms.css',      array( 'shf-components' ), SHF_VERSION );
    wp_enqueue_style( 'shf-nav',        SHF_URI . '/assets/css/nav.css',        array( 'shf-components' ), SHF_VERSION );
    wp_enqueue_style( 'shf-main',       get_stylesheet_uri(),                   array( 'shf-components' ), SHF_VERSION );

    if ( is_page( 'dashboard' ) ) {
        wp_enqueue_style( 'shf-dashboard', SHF_URI . '/assets/css/dashboard.css', array( 'shf-components' ), SHF_VERSION );
    }

    // JS.
    wp_enqueue_script( 'shf-main', SHF_URI . '/assets/js/main.js', array(), SHF_VERSION, true );

    if ( is_page( 'register' ) )  wp_enqueue_script( 'shf-register', SHF_URI . '/assets/js/register.js', array( 'shf-main' ), SHF_VERSION, true );
    if ( is_page( 'donate' ) )    wp_enqueue_script( 'shf-donate',   SHF_URI . '/assets/js/donate.js',   array( 'shf-main' ), SHF_VERSION, true );
    if ( is_page( 'contact' ) )   wp_enqueue_script( 'shf-contact',  SHF_URI . '/assets/js/contact.js',  array( 'shf-main' ), SHF_VERSION, true );
    if ( is_page( 'career' ) )    wp_enqueue_script( 'shf-career',   SHF_URI . '/assets/js/career.js',   array( 'shf-main' ), SHF_VERSION, true );
    if ( is_page( 'dashboard' ) ) wp_enqueue_script( 'shf-dashboard', SHF_URI . '/assets/js/dashboard.js', array( 'shf-main' ), SHF_VERSION, true );
    if ( is_page( 'stories' ) || is_page( 'career' ) || is_post_type_archive( 'story' ) || is_post_type_archive( 'job' ) ) {
        wp_enqueue_script( 'shf-filter', SHF_URI . '/assets/js/filter.js', array( 'shf-main' ), SHF_VERSION, true );
    }

    wp_localize_script( 'shf-main', 'SHF', array(
        'restUrl'  => esc_url_raw( rest_url( 'shf/v1/' ) ),
        'nonce'    => wp_create_nonce( 'wp_rest' ),
        'homeUrl'  => home_url(),
        'loginUrl' => wp_login_url(),
        'lang'     => function_exists( 'pll_current_language' ) ? pll_current_language() : 'en',
        'currency' => 'BDT',
        'strings'  => array(
            'sending'     => __( 'Sending…', 'student-hope' ),
            'redirecting' => __( 'Redirecting…', 'student-hope' ),
        ),
    ) );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

/**
 * Inline CSS variables so theme-mod colour overrides apply.
 */
add_action( 'wp_head', function () {
    $bg  = get_theme_mod( 'shf_primary_color', '#ffb703' );
    $ink = get_theme_mod( 'shf_ink_color', '#2a1f3d' );
    echo '<style>:root{--c-amber:' . esc_attr( $bg ) . ';--c-ink:' . esc_attr( $ink ) . ';}</style>' . "\n";
}, 5 );