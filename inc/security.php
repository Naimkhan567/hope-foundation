<?php
/**
 * Security helpers: rate limiting, sanitisation, phone/email validation.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Simple transient-based rate limiter, per IP, per bucket.
 *
 * @param string $bucket Key namespace.
 * @param int    $limit  Max requests per window.
 * @param int    $window Window in seconds.
 * @return true|WP_Error
 */
function shf_rate_limit_check( $bucket, $limit = 5, $window = 60 ) {
    $ip  = shf_get_client_ip();
    $key = 'shf_rl_' . md5( $bucket . '|' . $ip );
    $count = (int) get_transient( $key );
    if ( $count >= $limit ) {
        return new WP_Error(
            'rate_limited',
            __( 'Too many attempts. Please try again in a minute.', 'student-hope' ),
            array( 'status' => 429 )
        );
    }
    set_transient( $key, $count + 1, $window );
    return true;
}

/**
 * Best-effort client IP — respects common proxies.
 */
function shf_get_client_ip() {
    foreach ( array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ) as $k ) {
        if ( ! empty( $_SERVER[ $k ] ) ) {
            $parts = explode( ',', (string) $_SERVER[ $k ] );
            return trim( $parts[0] );
        }
    }
    return '0.0.0.0';
}

/**
 * Validate a Bangladeshi mobile number.
 * Accepts: 01XXXXXXXXX, +8801XXXXXXXXX, 8801XXXXXXXXX.
 */
function shf_validate_bd_phone( $phone ) {
    $p = shf_sanitize_phone( $phone );
    return (bool) preg_match( '/^(?:\+?88)?01[3-9]\d{8}$/', $p );
}

/**
 * Recursively sanitise an array payload from JSON.
 */
function shf_sanitize_json_payload( $data ) {
    if ( ! is_array( $data ) ) return array();
    $out = array();
    foreach ( $data as $k => $v ) {
        $key = sanitize_key( $k );
        if ( is_array( $v ) ) {
            $out[ $key ] = shf_sanitize_json_payload( $v );
        } elseif ( is_numeric( $v ) ) {
            $out[ $key ] = $v + 0;
        } else {
            $out[ $key ] = sanitize_text_field( (string) $v );
        }
    }
    return $out;
}

/**
 * Honeypot check — forms include a hidden 'website' field that bots fill.
 */
function shf_honeypot_check( $data ) {
    if ( ! empty( $data['website'] ) ) {
        return new WP_Error(
            'honeypot',
            __( 'Submission blocked.', 'student-hope' ),
            array( 'status' => 400 )
        );
    }
    return true;
}