<?php
/**
 * Email templates and senders.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_filter( 'wp_mail_from', function ( $email ) {
    $custom = get_theme_mod( 'shf_mail_from' );
    return $custom ?: $email;
} );

add_filter( 'wp_mail_from_name', function ( $name ) {
    return get_bloginfo( 'name' );
} );

add_filter( 'wp_mail_content_type', function () { return 'text/html'; } );

function shf_email_header() {
    $org = esc_html( get_bloginfo( 'name' ) );
    return '<div style="font-family:Arial,Helvetica,sans-serif;max-width:600px;margin:0 auto;background:#fff6e8;padding:24px;">'
         . '<div style="background:#2a1f3d;color:#ffb703;padding:20px;border-radius:16px 16px 0 0;font-size:20px;font-weight:700;">' . $org . '</div>'
         . '<div style="background:#fff;padding:24px;border-radius:0 0 16px 16px;line-height:1.6;color:#2a1f3d;">';
}

function shf_email_footer() {
    return '<p style="margin-top:24px;font-size:13px;color:#7a6a8f;">'
         . esc_html__( 'Educate · Empower · Elevate', 'student-hope' ) . '<br>'
         . esc_html( home_url() )
         . '</p></div></div>';
}

function shf_send_donation_receipt( $donation_id ) {
    $email = get_post_meta( $donation_id, '_email', true );
    if ( ! $email ) return false;

    $amount = get_post_meta( $donation_id, '_amount', true );
    $tran   = get_post_meta( $donation_id, '_portpos_invoice_id', true );
    $ref    = shf_ref_id( 'SHF-D', $donation_id );

    $subject = sprintf( __( 'Thank you — donation receipt %s', 'student-hope' ), $ref );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'Thank you for your gift.', 'student-hope' ) . '</h2>';
    $body   .= '<p>' . esc_html__( 'Your support helps a child stay in school.', 'student-hope' ) . '</p>';
    $body   .= '<table style="width:100%;border-collapse:collapse;margin:16px 0;">';
    $body   .= '<tr><td style="padding:8px 0;border-bottom:1px solid #eee;">' . esc_html__( 'Amount', 'student-hope' ) . '</td><td style="text-align:right;border-bottom:1px solid #eee;"><b>' . esc_html( shf_format_bdt( $amount ) ) . '</b></td></tr>';
    $body   .= '<tr><td style="padding:8px 0;border-bottom:1px solid #eee;">' . esc_html__( 'Reference', 'student-hope' ) . '</td><td style="text-align:right;border-bottom:1px solid #eee;"><b>' . esc_html( $ref ) . '</b></td></tr>';
    if ( $tran ) {
        $body .= '<tr><td style="padding:8px 0;border-bottom:1px solid #eee;">' . esc_html__( 'Transaction', 'student-hope' ) . '</td><td style="text-align:right;border-bottom:1px solid #eee;">' . esc_html( $tran ) . '</td></tr>';
    }
    $body   .= '</table>';
    $body   .= '<p>' . esc_html__( 'Your support changes lives.', 'student-hope' ) . '</p>';
    $body   .= shf_email_footer();

    return wp_mail( $email, $subject, $body );
}

function shf_send_admin_new_donation( $donation_id ) {
    $amount = get_post_meta( $donation_id, '_amount', true );
    $method = get_post_meta( $donation_id, '_method', true );
    $donor  = get_post_meta( $donation_id, '_donor', true );
    $email  = get_post_meta( $donation_id, '_email', true );

    $subject = __( 'New donation received', 'student-hope' );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'New donation', 'student-hope' ) . '</h2>';
    $body   .= '<p>' . sprintf( esc_html__( '%1$s donated %2$s via %3$s', 'student-hope' ), esc_html( $donor ?: $email ), esc_html( shf_format_bdt( $amount ) ), esc_html( $method ) ) . '</p>';
    $body   .= '<p><a href="' . esc_url( admin_url( 'post.php?post=' . (int) $donation_id . '&action=edit' ) ) . '">' . esc_html__( 'View in dashboard', 'student-hope' ) . '</a></p>';
    $body   .= shf_email_footer();

    wp_mail( get_option( 'admin_email' ), $subject, $body );
}

function shf_send_admin_new_student( $student_id ) {
    $title    = get_the_title( $student_id );
    $class    = get_post_meta( $student_id, 'class', true );
    $guardian = get_post_meta( $student_id, 'guardian_name', true );

    $subject = __( 'New student registration', 'student-hope' );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'New student registration', 'student-hope' ) . '</h2>';
    $body   .= '<p>' . sprintf( esc_html__( '%1$s — Class %2$s — Guardian: %3$s', 'student-hope' ), esc_html( $title ), esc_html( $class ), esc_html( $guardian ) ) . '</p>';
    $body   .= '<p><a href="' . esc_url( admin_url( 'post.php?post=' . (int) $student_id . '&action=edit' ) ) . '">' . esc_html__( 'Review student', 'student-hope' ) . '</a></p>';
    $body   .= shf_email_footer();

    wp_mail( get_option( 'admin_email' ), $subject, $body );
}

function shf_send_guardian_confirmation( $student_id ) {
    $email = get_post_meta( $student_id, 'guardian_email', true );
    if ( ! $email ) return false;

    $subject = __( 'We received your student registration', 'student-hope' );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'We received your registration.', 'student-hope' ) . '</h2>';
    $body   .= '<p>' . esc_html__( 'Our team will review the application and contact you shortly.', 'student-hope' ) . '</p>';
    $body   .= '<p><b>' . esc_html__( 'Reference', 'student-hope' ) . ':</b> ' . esc_html( shf_ref_id( 'SHF-S', $student_id ) ) . '</p>';
    $body   .= shf_email_footer();

    return wp_mail( $email, $subject, $body );
}

function shf_send_contact_admin( $data ) {
    $subject = sprintf( __( '[Contact] %s — %s', 'student-hope' ), $data['name'], $data['topic'] ?? 'Other' );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'New contact message', 'student-hope' ) . '</h2>';
    $body   .= '<p><b>' . esc_html__( 'From', 'student-hope' ) . ':</b> ' . esc_html( $data['name'] ) . ' &lt;' . esc_html( $data['email'] ) . '&gt;</p>';
    if ( ! empty( $data['phone'] ) ) {
        $body .= '<p><b>' . esc_html__( 'Phone', 'student-hope' ) . ':</b> ' . esc_html( $data['phone'] ) . '</p>';
    }
    $body   .= '<p><b>' . esc_html__( 'Topic', 'student-hope' ) . ':</b> ' . esc_html( $data['topic'] ?? 'Other' ) . '</p>';
    $body   .= '<blockquote style="border-left:3px solid #ffb703;padding:8px 16px;margin:16px 0;">' . nl2br( esc_html( $data['message'] ) ) . '</blockquote>';
    $body   .= shf_email_footer();
    wp_mail( get_option( 'admin_email' ), $subject, $body );
}

function shf_send_contact_reply( $data ) {
    if ( empty( $data['email'] ) ) return false;
    $subject = __( 'We received your message', 'student-hope' );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'Thanks for reaching out.', 'student-hope' ) . '</h2>';
    $body   .= '<p>' . sprintf( esc_html__( 'Hi %s,', 'student-hope' ), esc_html( $data['name'] ) ) . '</p>';
    $body   .= '<p>' . esc_html__( 'We received your message and will reply within 2 business days.', 'student-hope' ) . '</p>';
    $body   .= shf_email_footer();
    return wp_mail( $data['email'], $subject, $body );
}

function shf_send_job_application_admin( $data, $cv_url = '' ) {
    $subject = sprintf( __( '[Career] %s', 'student-hope' ), $data['role'] );
    $body    = shf_email_header();
    $body   .= '<h2 style="margin-top:0;">' . esc_html__( 'New job application', 'student-hope' ) . '</h2>';
    $body   .= '<p><b>' . esc_html__( 'Applicant', 'student-hope' ) . ':</b> ' . esc_html( $data['name'] ) . ' &lt;' . esc_html( $data['email'] ) . '&gt;</p>';
    if ( ! empty( $data['phone'] ) ) {
        $body .= '<p><b>' . esc_html__( 'Phone', 'student-hope' ) . ':</b> ' . esc_html( $data['phone'] ) . '</p>';
    }
    $body   .= '<p><b>' . esc_html__( 'Role', 'student-hope' ) . ':</b> ' . esc_html( $data['role'] ) . '</p>';
    if ( ! empty( $data['motivation'] ) ) {
        $body .= '<p><b>' . esc_html__( 'Motivation', 'student-hope' ) . ':</b><br>' . nl2br( esc_html( $data['motivation'] ) ) . '</p>';
    }
    if ( $cv_url ) {
        $body .= '<p><a href="' . esc_url( $cv_url ) . '">' . esc_html__( 'Download CV', 'student-hope' ) . '</a></p>';
    }
    $body   .= shf_email_footer();
    wp_mail( get_option( 'admin_email' ), $subject, $body );
}