<?php
/**
 * Student Hope — theme bootstrap.
 *
 * Loads all inc/*.php modules in a fixed dependency order and exposes
 * theme-wide constants. Files that are not yet present are silently
 * skipped, so you can build the theme incrementally without fatal errors.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* -------------------------------------------------------------------------
 * Constants
 * ---------------------------------------------------------------------- */

if ( ! defined( 'SHF_VERSION' ) ) {
    define( 'SHF_VERSION', '1.0.0' );
}
if ( ! defined( 'SHF_DIR' ) ) {
    define( 'SHF_DIR', get_template_directory() );
}
if ( ! defined( 'SHF_URI' ) ) {
    define( 'SHF_URI', get_template_directory_uri() );
}
if ( ! defined( 'SHF_DEBUG' ) ) {
    define( 'SHF_DEBUG', defined( 'WP_DEBUG' ) && WP_DEBUG );
}

/* -------------------------------------------------------------------------
 * Load inc/ modules in dependency order
 *
 * Order matters. This is the correct order — do not change casually.
 * Files that do not exist are skipped (no fatal error).
 * ---------------------------------------------------------------------- */

$shf_include_order = array(
    'helpers.php',      // misc utilities (format_bdt, ref_id, etc.)
    'security.php',     // nonce helpers, sanitisation
    'setup.php',        // theme_setup(), menus, image sizes
    'enqueue.php',      // CSS/JS enqueue, SHF global
    'roles.php',        // sponsor role, capability tweaks
    'post-types.php',   // student, story, job, report, donation, sponsorship
    'taxonomies.php',   // story categories, job departments
    'fields.php',       // OpenFields field groups (PHP-based)
    'i18n.php',         // Multilify integration, string registration
    'email.php',        // email templates and sending helpers
    'sms.php',          // SMS receipt helper
    'portpos.php',      // PortWallet SDK init + IPN handler
    'forms.php',        // REST endpoints: register, contact, job, donate
    'sponsorship.php',  // auto-matching logic
    'dashboard.php',    // sponsor dashboard helpers
);

foreach ( $shf_include_order as $shf_file ) {
    $shf_path = SHF_DIR . '/inc/' . $shf_file;
    if ( file_exists( $shf_path ) ) {
        require_once $shf_path;
    }
}

/* -------------------------------------------------------------------------
 * Autoload vendor (PortWallet SDK)
 * ---------------------------------------------------------------------- */

$shf_vendor = SHF_DIR . '/vendor/autoload.php';
if ( file_exists( $shf_vendor ) ) {
    require_once $shf_vendor;
}

/* -------------------------------------------------------------------------
 * Always-on fallback: basic theme support
 *
 * This runs even before inc/setup.php is loaded, so the site works
 * on a fresh clone before all inc/ files are in place.
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'shf_theme_fallback_setup' ) ) {
    function shf_theme_fallback_setup() {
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
    }
}
if ( ! has_action( 'after_setup_theme' ) || ! function_exists( 'shf_theme_setup' ) ) {
    add_action( 'after_setup_theme', 'shf_theme_fallback_setup' );
}

/* -------------------------------------------------------------------------
 * Body class helpers
 * ---------------------------------------------------------------------- */

add_filter( 'body_class', 'shf_body_class' );
function shf_body_class( $classes ) {
    $classes[] = 'shf-body';

    if ( is_front_page() ) {
        $classes[] = 'shf-home';
    }

    if ( is_page( 'dashboard' ) ) {
        $classes[] = 'shf-dashboard';
    }

    if ( function_exists( 'pll_current_language' ) ) {
        $classes[] = 'lang-' . sanitize_html_class( pll_current_language() );
    } elseif ( function_exists( 'multilify_current_language' ) ) {
        $classes[] = 'lang-' . sanitize_html_class( multilify_current_language() );
    }

    return $classes;
}

/* -------------------------------------------------------------------------
 * Admin notice: missing critical files
 *
 * Shows a helpful banner to admins if any core inc/ file is missing,
 * so accidental deletions are caught early.
 * ---------------------------------------------------------------------- */

add_action( 'admin_notices', 'shf_admin_missing_files_notice' );
function shf_admin_missing_files_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $required = array(
        'setup.php',
        'enqueue.php',
        'post-types.php',
        'fields.php',
        'forms.php',
        'portpos.php',
    );

    $missing = array();
    foreach ( $required as $file ) {
        if ( ! file_exists( SHF_DIR . '/inc/' . $file ) ) {
            $missing[] = $file;
        }
    }

    if ( empty( $missing ) ) {
        return;
    }

    echo '<div class="notice notice-error is-dismissible"><p><strong>Student Hope theme:</strong> ';
    echo esc_html__( 'Missing required files:', 'student-hope' ) . ' ';
    echo '<code>' . implode( '</code>, <code>', array_map( 'esc_html', $missing ) ) . '</code>';
    echo '</p></div>';
}

/* -------------------------------------------------------------------------
 * Debug helper
 *
 * Use shf_log( $data ) from anywhere in the theme to write to debug.log.
 * Only active when WP_DEBUG is true.
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'shf_log' ) ) {
    function shf_log( $data ) {
        if ( ! SHF_DEBUG ) {
            return;
        }
        if ( is_array( $data ) || is_object( $data ) ) {
            error_log( print_r( $data, true ) );
        } else {
            error_log( (string) $data );
        }
    }
}