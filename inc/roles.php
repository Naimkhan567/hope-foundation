<?php
/**
 * Custom roles: sponsor, staff.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'shf_register_roles' );
function shf_register_roles() {
    if ( ! get_role( 'sponsor' ) ) {
        add_role( 'sponsor', __( 'Sponsor', 'student-hope' ), array( 'read' => true ) );
    }
    if ( ! get_role( 'staff' ) ) {
        add_role( 'staff', __( 'Staff', 'student-hope' ), array(
            'read'         => true,
            'edit_posts'   => true,
            'upload_files' => true,
        ) );
    }
}

// Hide admin bar for sponsors (they use the front-end dashboard).
add_action( 'after_setup_theme', function () {
    if ( shf_user_is_sponsor() ) {
        show_admin_bar( false );
    }
} );

// Sponsors should never see wp-admin — redirect them to /dashboard/.
add_action( 'admin_init', function () {
    if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) return;
    if ( shf_user_is_sponsor() && ! current_user_can( 'manage_options' ) ) {
        wp_safe_redirect( home_url( '/dashboard/' ) );
        exit;
    }
} );