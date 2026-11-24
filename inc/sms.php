<?php
/**
 * SMS receipts via SSLWireless / Alpha SMS.
 *
 * Ships with a disabled stub — set SHF_SMS_ENABLED to true and fill in
 * credentials once you have a provider account.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SHF_SMS_ENABLED',   false );
define( 'SHF_SMS_API_URL',   'https://sms.api.sslwireless.com/api/v3/send-sms' );
define( 'SHF_SMS_API_TOKEN', 'your_api_token_here' );
define( 'SHF_SMS_SENDER_ID', 'StudentHope' );

function shf_send_sms( $phone, $message ) {
    if ( ! SHF_SMS_ENABLED ) {
        shf_log( 'SMS skipped (disabled): ' . $phone . ' — ' . $message );
        return false;
    }
    if ( ! shf_validate_bd_phone( $phone ) ) {
        shf_log( 'SMS invalid phone: ' . $phone );
        return false;
    }

    $response = wp_remote_post( SHF_SMS_API_URL, array(
        'timeout' => 20,
        'headers' => array(
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . SHF_SMS_API_TOKEN,
        ),
        'body' => wp_json_encode( array(
            'api_token' => SHF_SMS_API_TOKEN,
            'sid'       => SHF_SMS_SENDER_ID,
            'sms'       => $message,
            'msisdn'    => shf_sanitize_phone( $phone ),
        ) ),
    ) );

    if ( is_wp_error( $response ) ) {
        shf_log( 'SMS error: ' . $response->get_error_message() );
        return false;
    }
    return true;
}

function shf_send_sms_receipt( $phone, $donation_id ) {
    if ( ! $phone ) return false;
    $amount = get_post_meta( $donation_id, '_amount', true );
    $msg    = sprintf(
        __( 'Thank you! We received %1$s BDT. Ref: %2$s. — Student Hope Foundation', 'student-hope' ),
        number_format_i18n( (float) $amount, 0 ),
        shf_ref_id( 'SHF-D', $donation_id )
    );
    return shf_send_sms( $phone, $msg );
}

function shf_send_sms_student_receipt( $phone, $student_id ) {
    if ( ! $phone ) return false;
    $msg = sprintf(
        __( 'We received your student registration. Ref: %1$s. We will contact you soon. — Student Hope', 'student-hope' ),
        shf_ref_id( 'SHF-S', $student_id )
    );
    return shf_send_sms( $phone, $msg );
}