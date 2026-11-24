<?php
/**
 * Register custom post types: student, story, job, report, donation, sponsorship.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'shf_register_post_types' );
function shf_register_post_types() {

    register_post_type( 'student', array(
        'labels' => array(
            'name'          => __( 'Students', 'student-hope' ),
            'singular_name' => __( 'Student', 'student-hope' ),
            'add_new_item'  => __( 'Add new student', 'student-hope' ),
            'edit_item'     => __( 'Edit student', 'student-hope' ),
            'search_items'  => __( 'Search students', 'student-hope' ),
            'not_found'     => __( 'No students yet', 'student-hope' ),
        ),
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-welcome-learn-more',
        'menu_position'   => 5,
        'supports'        => array( 'title', 'thumbnail' ),
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'has_archive'     => false,
        'rewrite'         => false,
        'show_in_rest'    => false,
    ) );

    register_post_type( 'story', array(
        'labels' => array(
            'name'          => __( 'Stories', 'student-hope' ),
            'singular_name' => __( 'Story', 'student-hope' ),
            'add_new_item'  => __( 'Add new story', 'student-hope' ),
            'edit_item'     => __( 'Edit story', 'student-hope' ),
        ),
        'public'        => true,
        'has_archive'   => 'stories',
        'rewrite'       => array( 'slug' => 'stories', 'with_front' => false ),
        'menu_icon'     => 'dashicons-format-quote',
        'menu_position' => 6,
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
        'show_in_rest'  => true,
    ) );

    register_post_type( 'job', array(
        'labels' => array(
            'name'          => __( 'Jobs', 'student-hope' ),
            'singular_name' => __( 'Job', 'student-hope' ),
            'add_new_item'  => __( 'Add new job', 'student-hope' ),
            'edit_item'     => __( 'Edit job', 'student-hope' ),
        ),
        'public'        => true,
        'has_archive'   => 'careers',
        'rewrite'       => array( 'slug' => 'careers', 'with_front' => false ),
        'menu_icon'     => 'dashicons-businessman',
        'menu_position' => 7,
        'supports'      => array( 'title', 'editor' ),
        'show_in_rest'  => true,
    ) );

    register_post_type( 'report', array(
        'labels' => array(
            'name'          => __( 'Annual Reports', 'student-hope' ),
            'singular_name' => __( 'Annual Report', 'student-hope' ),
            'add_new_item'  => __( 'Add new report', 'student-hope' ),
            'edit_item'     => __( 'Edit report', 'student-hope' ),
        ),
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => array( 'slug' => 'reports', 'with_front' => false ),
        'menu_icon'     => 'dashicons-media-document',
        'menu_position' => 8,
        'supports'      => array( 'title' ),
        'show_in_rest'  => true,
    ) );

    register_post_type( 'donation', array(
        'labels' => array(
            'name'          => __( 'Donations', 'student-hope' ),
            'singular_name' => __( 'Donation', 'student-hope' ),
        ),
        'public'         => false,
        'show_ui'        => true,
        'show_in_menu'   => true,
        'menu_icon'      => 'dashicons-heart',
        'menu_position'  => 9,
        'supports'       => array( 'title' ),
        'capabilities'   => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap'   => true,
    ) );

    register_post_type( 'sponsorship', array(
        'labels' => array(
            'name'          => __( 'Sponsorships', 'student-hope' ),
            'singular_name' => __( 'Sponsorship', 'student-hope' ),
        ),
        'public'         => false,
        'show_ui'        => true,
        'show_in_menu'   => true,
        'menu_icon'      => 'dashicons-networking',
        'menu_position'  => 10,
        'supports'       => array( 'title' ),
        'capabilities'   => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap'   => true,
    ) );
}

// Flush rewrite rules on theme activation so /stories/, /careers/ etc. work.
add_action( 'after_switch_theme', function () {
    shf_register_post_types();
    flush_rewrite_rules();
} );

// Admin columns: student list.
add_filter( 'manage_student_posts_columns', function ( $cols ) {
    $cols['s_class']   = __( 'Class', 'student-hope' );
    $cols['s_status']  = __( 'Status', 'student-hope' );
    $cols['s_sponsor'] = __( 'Sponsor', 'student-hope' );
    return $cols;
} );
add_action( 'manage_student_posts_custom_column', function ( $col, $post_id ) {
    if ( 's_class' === $col )  echo esc_html( get_post_meta( $post_id, 'class', true ) );
    if ( 's_status' === $col ) echo esc_html( shf_student_status_label( get_post_meta( $post_id, 'status', true ) ) );
    if ( 's_sponsor' === $col ) {
        $uid = (int) get_post_meta( $post_id, 'sponsor', true );
        if ( $uid ) {
            $u = get_userdata( $uid );
            echo $u ? esc_html( $u->display_name ) : '—';
        } else {
            echo '—';
        }
    }
}, 10, 2 );

// Admin columns: donation list.
add_filter( 'manage_donation_posts_columns', function ( $cols ) {
    $cols['d_amount'] = __( 'Amount', 'student-hope' );
    $cols['d_status'] = __( 'Status', 'student-hope' );
    $cols['d_method'] = __( 'Method', 'student-hope' );
    return $cols;
} );
add_action( 'manage_donation_posts_custom_column', function ( $col, $post_id ) {
    if ( 'd_amount' === $col ) echo esc_html( get_post_meta( $post_id, '_amount', true ) . ' BDT' );
    if ( 'd_status' === $col ) echo esc_html( shf_donation_status_label( get_post_meta( $post_id, '_status', true ) ) );
    if ( 'd_method' === $col ) echo esc_html( get_post_meta( $post_id, '_method', true ) );
}, 10, 2 );