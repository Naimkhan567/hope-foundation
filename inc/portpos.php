<?php
/**
 * PortPos (PortWallet) payment integration — direct REST API v2.
 *
 * Uses WordPress's wp_remote_post() for all HTTP calls.
 * No SDK required. Compatible with PHP 8.1+.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* -------------------------------------------------------------------------
 * 1. Configuration
 *
 * Replace the constants below with your sandbox credentials from
 * https://merchant-sandbox.portpos.com and switch SHF_PORTPOS_MODE to 'live'
 * when you are ready to accept real payments.
 * ---------------------------------------------------------------------- */

define( 'SHF_PORTPOS_APP_KEY',    'your_app_key_here' );
define( 'SHF_PORTPOS_APP_SECRET', 'your_app_secret_here' );
define( 'SHF_PORTPOS_MODE',       'sandbox' ); // 'sandbox' or 'live'.

/**
 * Get the correct API base URL depending on the current mode.
 *
 * @return string
 */
function shf_portpos_api_base() {
    return ( 'live' === SHF_PORTPOS_MODE )
        ? 'https://api.portpos.com/payment/v2/invoice'
        : 'https://api-sandbox.portpos.com/payment/v2/invoice';
}

/**
 * Get the correct hosted payment URL base depending on the current mode.
 *
 * @return string
 */
function shf_portpos_payment_base() {
    return ( 'live' === SHF_PORTPOS_MODE )
        ? 'https://payment.portpos.com/v2/invoice/'
        : 'https://ppv2.portpos.com/v2/invoice/';
}

/* -------------------------------------------------------------------------
 * 2. Create an invoice
 * ---------------------------------------------------------------------- */

/**
 * Create a PortPos invoice and return the hosted payment URL.
 *
 * @param float  $amount      Amount in BDT (minimum 10.00).
 * @param array  $customer    [ 'name', 'email', 'phone' ].
 * @param string $reference   Your internal reference (e.g., donation post ID).
 * @param string $redirect_url URL to send the customer to after payment.
 * @return string|false        Payment URL on success, false on failure.
 */
function shf_create_portpos_invoice( $amount, $customer, $reference, $redirect_url = '' ) {

    // Validate the minimum amount required by PortPos.
    if ( (float) $amount < 10.00 ) {
        shf_log( 'PortPos: Amount below minimum (10.00 BDT).' );
        return false;
    }

    // Build the Bearer token as documented for API v2.
    $timestamp     = time();
    $authorization = 'Bearer ' . base64_encode( SHF_PORTPOS_APP_KEY . ':' . md5( SHF_PORTPOS_APP_SECRET . $timestamp ) );

    if ( empty( $redirect_url ) ) {
        $redirect_url = add_query_arg(
            array(
                'type' => 'donate',
                'ref'  => $reference,
            ),
            home_url( '/thanks/' )
        );
    }

    // Build the JSON body according to the v2 specification.
    $body = array(
        'order'   => array(
            'amount'       => number_format( (float) $amount, 2, '.', '' ),
            'currency'     => 'BDT',
            'redirect_url' => $redirect_url,
            'ipn_url'      => rest_url( 'shf/v1/portpos-ipn' ),
            'reference'    => (string) $reference,
        ),
        'product' => array(
            'name'        => 'Donation to Student Hope',
            'description' => 'Support a child\'s education',
        ),
        'billing' => array(
            'customer' => array(
                'name'    => $customer['name'],
                'email'   => $customer['email'],
                'phone'   => $customer['phone'],
                'address' => array(
                    'street'  => 'Dhaka',
                    'city'    => 'Dhaka',
                    'state'   => 'Dhaka',
                    'zipcode' => '1212',
                    'country' => 'BD',
                ),
            ),
        ),
    );

    $response = wp_remote_post(
        shf_portpos_api_base(),
        array(
            'timeout' => 30,
            'headers' => array(
                'Authorization' => $authorization,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ),
            'body'    => wp_json_encode( $body ),
        )
    );

    if ( is_wp_error( $response ) ) {
        shf_log( 'PortPos init error: ' . $response->get_error_message() );
        return false;
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );

    // The v2 response wraps the invoice under a 'data' key.
    if ( empty( $data['data']['invoice_id'] ) ) {
        shf_log( 'PortPos init failed: ' . print_r( $data, true ) );
        return false;
    }

    // Store the invoice ID on the donation record for later verification.
    if ( is_numeric( $reference ) ) {
        update_post_meta(
            (int) $reference,
            '_portpos_invoice_id',
            sanitize_text_field( $data['data']['invoice_id'] )
        );
    }

    // Return the hosted payment URL.
    return shf_portpos_payment_base() . rawurlencode( $data['data']['invoice_id'] );
}

/* -------------------------------------------------------------------------
 * 3. Validate an IPN (Instant Payment Notification)
 * ---------------------------------------------------------------------- */

/**
 * Validate an IPN request from PortPos.
 *
 * PortPos sends a POST request to your ipn_url with `invoice` and `amount`.
 * You must call their verify endpoint to confirm the payment is genuine.
 * A mismatched amount fails verification by construction.
 *
 * @param string $invoice_id The invoice ID from PortPos.
 * @param float  $amount     The amount from PortPos's IPN payload.
 * @return array|false       Verified transaction data, or false on failure.
 */
function shf_validate_portpos_ipn( $invoice_id, $amount ) {

    $timestamp     = time();
    $authorization = 'Bearer ' . base64_encode( SHF_PORTPOS_APP_KEY . ':' . md5( SHF_PORTPOS_APP_SECRET . $timestamp ) );

    // The verify endpoint is the same base URL with the invoice ID appended.
    $verify_url = trailingslashit( shf_portpos_api_base() ) . rawurlencode( $invoice_id );

    $response = wp_remote_get(
        $verify_url,
        array(
            'timeout' => 30,
            'headers' => array(
                'Authorization' => $authorization,
                'Accept'        => 'application/json',
            ),
        )
    );

    if ( is_wp_error( $response ) ) {
        shf_log( 'PortPos IPN validate error: ' . $response->get_error_message() );
        return false;
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );

    // Status 200 with a valid amount means the payment is verified.
    if ( isset( $data['status'] ) && (int) $data['status'] === 200 && ! empty( $data['data'] ) ) {

        // Confirm the amount matches what we expected.
        if ( isset( $data['data']['order']['amount'] ) && (float) $data['data']['order']['amount'] === (float) $amount ) {
            return $data['data'];
        }

        shf_log( 'PortPos IPN amount mismatch. Expected: ' . $amount . ', Got: ' . ( $data['data']['order']['amount'] ?? 'missing' ) );
    }

    shf_log( 'PortPos IPN validation failed: ' . print_r( $data, true ) );
    return false;
}

/* -------------------------------------------------------------------------
 * 4. REST endpoint — PortPos IPN callback
 * ---------------------------------------------------------------------- */

add_action( 'rest_api_init', function () {

    register_rest_route(
        'shf/v1',
        '/portpos-ipn',
        array(
            'methods'             => 'POST',
            'callback'            => 'shf_handle_portpos_ipn',
            'permission_callback' => '__return_true',
        )
    );

} );

/**
 * Handle the IPN callback from PortPos.
 *
 * @param WP_REST_Request $request
 * @return WP_REST_Response
 */
function shf_handle_portpos_ipn( WP_REST_Request $request ) {

    $invoice_id = $request->get_param( 'invoice' );
    $amount     = $request->get_param( 'amount' );

    if ( empty( $invoice_id ) || empty( $amount ) ) {
        return new WP_REST_Response(
            array(
                'status'  => 'error',
                'message' => 'Missing parameters',
            ),
            400
        );
    }

    // Verify with PortPos before trusting the notification.
    $verified = shf_validate_portpos_ipn( $invoice_id, $amount );

    if ( false === $verified ) {
        return new WP_REST_Response(
            array(
                'status'  => 'error',
                'message' => 'Verification failed',
            ),
            400
        );
    }

    // Find the donation record by invoice ID.
    $donation_id = shf_find_donation_by_invoice( $invoice_id );

    if ( ! $donation_id ) {
        return new WP_REST_Response(
            array(
                'status'  => 'error',
                'message' => 'Donation not found',
            ),
            404
        );
    }

    // Prevent double-processing if the IPN fires more than once.
    $existing_status = get_post_meta( $donation_id, '_status', true );
    if ( 'paid' === $existing_status ) {
        return new WP_REST_Response( array( 'status' => 'ok' ), 200 );
    }

    // Mark as paid.
    update_post_meta( $donation_id, '_status', 'paid' );
    update_post_meta( $donation_id, '_portpos_invoice_id', sanitize_text_field( $invoice_id ) );
    update_post_meta( $donation_id, '_paid_at', current_time( 'mysql' ) );
    update_post_meta( $donation_id, '_portpos_response', wp_json_encode( $verified ) );

    // Send the receipt email if the helper exists.
    if ( function_exists( 'shf_send_donation_receipt' ) ) {
        shf_send_donation_receipt( $donation_id );
    }

    return new WP_REST_Response( array( 'status' => 'ok' ), 200 );
}

/**
 * Find a donation post by its stored PortPos invoice ID.
 *
 * @param string $invoice_id
 * @return int Donation post ID, or 0 if not found.
 */
function shf_find_donation_by_invoice( $invoice_id ) {

    $query = new WP_Query(
        array(
            'post_type'      => 'donation',
            'posts_per_page' => 1,
            'meta_query'     => array(
                array(
                    'key'   => '_portpos_invoice_id',
                    'value' => sanitize_text_field( $invoice_id ),
                ),
            ),
            'fields'         => 'ids',
        )
    );

    return ! empty( $query->posts ) ? (int) $query->posts[0] : 0;
}