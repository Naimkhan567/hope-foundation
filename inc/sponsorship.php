<?php
/**
 * Auto-matching of approved students to sponsors of the same class.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Find an available sponsor of the given class and match them.
 * Returns the sponsor user ID on success, false otherwise.
 *
 * @param int $student_id
 * @return int|false
 */
function shf_match_student( $student_id ) {
    $class = (int) get_post_meta( $student_id, 'class', true );
    if ( ! $class ) return false;

    if ( get_post_meta( $student_id, 'sponsor', true ) ) {
        return (int) get_post_meta( $student_id, 'sponsor', true );
    }

    $sponsors = get_users( array(
        'role'       => 'sponsor',
        'meta_key'   => 'sponsor_active',
        'meta_value' => '1',
        'number'     => 50,
    ) );

    foreach ( $sponsors as $sponsor ) {
        $quota = max( 1, (int) ( get_user_meta( $sponsor->ID, 'sponsor_quota', true ) ?: 1 ) );

        $active_count = count( get_posts( array(
            'post_type'      => 'student',
            'posts_per_page' => -1,
            'meta_query'     => array(
                'relation' => 'AND',
                array( 'key' => 'sponsor', 'value' => $sponsor->ID ),
                array( 'key' => 'status',  'value' => 'active' ),
            ),
            'fields' => 'ids',
        ) ) );

        if ( $active_count >= $quota ) continue;

        update_post_meta( $student_id, 'sponsor', $sponsor->ID );
        update_post_meta( $student_id, 'status',  'active' );

        $sponsorship_id = wp_insert_post( array(
            'post_type'   => 'sponsorship',
            'post_status' => 'publish',
            'post_title'  => sprintf( __( 'Sponsor #%1$d → Student #%2$d', 'student-hope' ), $sponsor->ID, $student_id ),
        ) );
        update_post_meta( $sponsorship_id, '_sponsor', $sponsor->ID );
        update_post_meta( $sponsorship_id, '_student', $student_id );
        update_post_meta( $sponsorship_id, '_class',   $class );
        update_post_meta( $sponsorship_id, '_started', current_time( 'mysql' ) );

        // Notify sponsor.
        $subject = __( 'You have been matched with a student', 'student-hope' );
        $body    = '<p>' . sprintf( esc_html__( 'A Class %d student has been matched to you.', 'student-hope' ), $class ) . '</p>';
        $body   .= '<p><a href="' . esc_url( home_url( '/dashboard/' ) ) . '">' . esc_html__( 'View your dashboard', 'student-hope' ) . '</a></p>';
        wp_mail( $sponsor->user_email, $subject, $body );

        return (int) $sponsor->ID;
    }

    return false;
}

// Trigger auto-match when a student's status changes to 'approved'.
add_action( 'updated_post_meta', function ( $meta_id, $post_id, $meta_key, $meta_value ) {
    if ( 'status' !== $meta_key || 'approved' !== $meta_value ) return;
    if ( 'student' !== get_post_type( $post_id ) ) return;
    shf_match_student( $post_id );
}, 10, 4 );

add_action( 'added_post_meta', function ( $meta_id, $post_id, $meta_key, $meta_value ) {
    if ( 'status' !== $meta_key || 'approved' !== $meta_value ) return;
    if ( 'student' !== get_post_type( $post_id ) ) return;
    shf_match_student( $post_id );
}, 10, 4 );