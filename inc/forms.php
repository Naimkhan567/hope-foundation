<?php
/**
 * REST endpoints for the four site forms.
 *
 *   POST /wp-json/shf/v1/register-student
 *   POST /wp-json/shf/v1/contact
 *   POST /wp-json/shf/v1/job-apply
 *   POST /wp-json/shf/v1/donate
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'rest_api_init', 'shf_register_rest_routes' );
function shf_register_rest_routes() {

    register_rest_route( 'shf/v1', '/register-student', array(
        'methods'             => 'POST',
        'callback'            => 'shf_rest_register_student',
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'shf/v1', '/contact', array(
        'methods'             => 'POST',
        'callback'            => 'shf_rest_contact',
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'shf/v1', '/job-apply', array(
        'methods'             => 'POST',
        'callback'            => 'shf_rest_job_apply',
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'shf/v1', '/donate', array(
        'methods'             => 'POST',
        'callback'            => 'shf_rest_donate',
        'permission_callback' => '__return_true',
    ) );
}

/**
 * Student registration.
 */
function shf_rest_register_student( WP_REST_Request $req ) {

    $rl = shf_rate_limit_check( 'register', 5, 60 );
    if ( is_wp_error( $rl ) ) return $rl;

    $data = shf_sanitize_json_payload( $req->get_json_params() ?: array() );

    foreach ( array( 'student_name', 'guardian_name', 'guardian_phone', 'class' ) as $f ) {
        if ( empty( $data[ $f ] ) ) {
            return new WP_Error( 'missing_field', sprintf( __( 'Missing required field: %s', 'student-hope' ), $f ), array( 'status' => 422 ) );
        }
    }
    if ( ! shf_validate_bd_phone( $data['guardian_phone'] ) ) {
        return new WP_Error( 'invalid_phone', __( 'Please enter a valid Bangladeshi phone number.', 'student-hope' ), array( 'status' => 422 ) );
    }

    $student_id = wp_insert_post( array(
        'post_type'   => 'student',
        'post_status' => 'publish',
        'post_title'  => sanitize_text_field( $data['student_name'] ),
    ), true );

    if ( is_wp_error( $student_id ) ) {
        return new WP_Error( 'insert_failed', __( 'Could not save student.', 'student-hope' ), array( 'status' => 500 ) );
    }

    $meta = array(
        'class'             => absint( $data['class'] ),
        'dob'               => sanitize_text_field( $data['student_dob'] ?? '' ),
        'gender'            => sanitize_key( $data['student_gender'] ?? 'na' ),
        'school'            => sanitize_text_field( $data['student_school'] ?? '' ),
        'why'               => sanitize_textarea_field( $data['student_why'] ?? '' ),
        'guardian_name'     => sanitize_text_field( $data['guardian_name'] ),
        'guardian_relation' => sanitize_text_field( $data['guardian_relation'] ?? '' ),
        'guardian_phone'    => shf_sanitize_phone( $data['guardian_phone'] ),
        'guardian_email'    => sanitize_email( $data['guardian_email'] ?? '' ),
        'guardian_address'  => sanitize_text_field( $data['guardian_address'] ?? '' ),
        'status'            => 'pending',
    );
    foreach ( $meta as $k => $v ) update_post_meta( $student_id, $k, $v );

    // Record the pending registration fee as a donation.
    $fee = (int) get_theme_mod( 'shf_reg_fee', 500 );
    $donation_id = wp_insert_post( array(
        'post_type'   => 'donation',
        'post_status' => 'publish',
        'post_title'  => sprintf( __( 'Registration fee — %s', 'student-hope' ), $data['student_name'] ),
    ) );
    update_post_meta( $donation_id, '_type',       'registration_fee' );
    update_post_meta( $donation_id, '_amount',     $fee );
    update_post_meta( $donation_id, '_method',     sanitize_key( $data['payment_method'] ?? '' ) );
    update_post_meta( $donation_id, '_status',     'pending' );
    update_post_meta( $donation_id, '_student',    $student_id );

    if ( function_exists( 'shf_send_admin_new_student' ) )    shf_send_admin_new_student( $student_id );
    if ( function_exists( 'shf_send_guardian_confirmation' ) ) shf_send_guardian_confirmation( $student_id );
    if ( function_exists( 'shf_send_sms_student_receipt' ) )   shf_send_sms_student_receipt( $meta['guardian_phone'], $student_id );

    $ref = shf_ref_id( 'SHF-S', $student_id );

    return rest_ensure_response( array(
        'ok'         => true,
        'student_id' => $student_id,
        'ref'        => $ref,
        'redirect'   => add_query_arg( array( 'type' => 'register', 'ref' => $ref ), home_url( '/thanks/' ) ),
    ) );
}

/**
 * Contact form.
 */
function shf_rest_contact( WP_REST_Request $req ) {

    $rl = shf_rate_limit_check( 'contact', 5, 60 );
    if ( is_wp_error( $rl ) ) return $rl;

    $data = shf_sanitize_json_payload( $req->get_json_params() ?: array() );

    if ( empty( $data['name'] ) || empty( $data['email'] ) || empty( $data['message'] ) ) {
        return new WP_Error( 'missing_field', __( 'Please fill in your name, email and message.', 'student-hope' ), array( 'status' => 422 ) );
    }
    if ( ! is_email( $data['email'] ) ) {
        return new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'student-hope' ), array( 'status' => 422 ) );
    }

    if ( function_exists( 'shf_send_contact_admin' ) ) shf_send_contact_admin( $data );
    if ( function_exists( 'shf_send_contact_reply' ) ) shf_send_contact_reply( $data );

    return rest_ensure_response( array(
        'ok'       => true,
        'redirect' => add_query_arg( 'type', 'message', home_url( '/thanks/' ) ),
    ) );
}

/**
 * Job application — accepts multipart FormData with an optional CV file.
 */
function shf_rest_job_apply( WP_REST_Request $req ) {

    $rl = shf_rate_limit_check( 'apply', 5, 60 );
    if ( is_wp_error( $rl ) ) return $rl;

    $params = $req->get_params();
    $data = array(
        'name'       => sanitize_text_field( $params['name'] ?? '' ),
        'email'      => sanitize_email( $params['email'] ?? '' ),
        'phone'      => sanitize_text_field( $params['phone'] ?? '' ),
        'role'       => sanitize_text_field( $params['role'] ?? '' ),
        'motivation' => sanitize_textarea_field( $params['motivation'] ?? '' ),
    );

    if ( empty( $data['name'] ) || empty( $data['email'] ) || empty( $data['role'] ) ) {
        return new WP_Error( 'missing_field', __( 'Please fill in all required fields.', 'student-hope' ), array( 'status' => 422 ) );
    }

    $application_id = wp_insert_post( array(
        'post_type'   => 'job',
        'post_status' => 'private',
        'post_title'  => 'APP: ' . $data['name'] . ' — ' . $data['role'],
    ) );

    foreach ( $data as $k => $v ) {
        update_post_meta( $application_id, '_' . $k, $v );
    }

    $cv_url = '';
    if ( ! empty( $_FILES['cv'] ) && ! empty( $_FILES['cv']['tmp_name'] ) ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        $upload = wp_handle_upload( $_FILES['cv'], array( 'test_form' => false ) );
        if ( empty( $upload['error'] ) ) {
            $cv_url = $upload['url'];
            update_post_meta( $application_id, '_cv_url', esc_url_raw( $cv_url ) );
        }
    }

    if ( function_exists( 'shf_send_job_application_admin' ) ) {
        shf_send_job_application_admin( $data, $cv_url );
    }

    $ref = shf_ref_id( 'APP', $application_id );

    return rest_ensure_response( array(
        'ok'       => true,
        'ref'      => $ref,
        'redirect' => add_query_arg( array( 'type' => 'apply', 'ref' => $ref ), home_url( '/thanks/' ) ),
    ) );
}

/**
 * Donation — creates a record and kicks off PortPos.
 */
function shf_rest_donate( WP_REST_Request $req ) {

    $rl = shf_rate_limit_check( 'donate', 10, 60 );
    if ( is_wp_error( $rl ) ) return $rl;

    $data   = shf_sanitize_json_payload( $req->get_json_params() ?: array() );
    $amount = isset( $data['amount'] ) ? (float) $data['amount'] : 0;

    if ( $amount < 10 ) {
        return new WP_Error( 'min_amount', __( 'Minimum donation is 10 BDT.', 'student-hope' ), array( 'status' => 422 ) );
    }
    if ( empty( $data['donor_name'] ) || empty( $data['donor_email'] ) ) {
        return new WP_Error( 'missing_field', __( 'Please fill in your name and email.', 'student-hope' ), array( 'status' => 422 ) );
    }
    if ( ! is_email( $data['donor_email'] ) ) {
        return new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'student-hope' ), array( 'status' => 422 ) );
    }

    $donation_id = wp_insert_post( array(
        'post_type'   => 'donation',
        'post_status' => 'publish',
        'post_title'  => sprintf( __( 'Donation — %s BDT', 'student-hope' ), number_format_i18n( $amount ) ),
    ) );

    update_post_meta( $donation_id, '_type',      sanitize_text_field( $data['frequency'] ?? 'one-time' ) );
    update_post_meta( $donation_id, '_amount',    $amount );
    update_post_meta( $donation_id, '_donor',     sanitize_text_field( $data['donor_name'] ) );
    update_post_meta( $donation_id, '_email',     sanitize_email( $data['donor_email'] ) );
    update_post_meta( $donation_id, '_phone',     shf_sanitize_phone( $data['donor_phone'] ?? '' ) );
    update_post_meta( $donation_id, '_method',    sanitize_key( $data['payment_method'] ?? '' ) );
    update_post_meta( $donation_id, '_anonymous', ! empty( $data['anonymous'] ) ? 1 : 0 );
    update_post_meta( $donation_id, '_status',    'pending' );

    if ( ! function_exists( 'shf_create_portpos_invoice' ) ) {
        return new WP_Error( 'no_gateway', __( 'Payment gateway not configured.', 'student-hope' ), array( 'status' => 500 ) );
    }

    $pretty_ref = shf_ref_id( 'SHF-D', $donation_id );

    // Pass the numeric donation ID as PortPos reference (used to store invoice ID meta).
    // Pass the pretty reference in the redirect URL for display.
    $payment_url = shf_create_portpos_invoice(
        $amount,
        array(
            'name'  => $data['donor_name'],
            'email' => $data['donor_email'],
            'phone' => shf_sanitize_phone( $data['donor_phone'] ?? '01700000000' ),
        ),
        (string) $donation_id,
        add_query_arg( array( 'type' => 'donate', 'ref' => $pretty_ref ), home_url( '/thanks/' ) )
    );

    if ( ! $payment_url ) {
        return new WP_Error( 'gateway_error', __( 'Could not start payment. Please try again.', 'student-hope' ), array( 'status' => 500 ) );
    }

    return rest_ensure_response( array(
        'ok'          => true,
        'donation_id' => $donation_id,
        'ref'         => $pretty_ref,
        'gateway_url' => $payment_url,
    ) );
}