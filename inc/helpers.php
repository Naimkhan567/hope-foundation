<?php
/**
 * General-purpose helper utilities.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Debug logger — only active when WP_DEBUG is on.
 */
if ( ! function_exists( 'shf_log' ) ) {
    function shf_log( $data ) {
        if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) return;
        if ( is_array( $data ) || is_object( $data ) ) {
            error_log( print_r( $data, true ) );
        } else {
            error_log( (string) $data );
        }
    }
}

/**
 * Generate a human-readable reference ID.
 *
 * @param string $prefix e.g. 'SHF-D' or 'SHF-S'.
 * @param int    $id     Post ID.
 * @return string        e.g. 'SHF-D-000042'.
 */
function shf_ref_id( $prefix, $id ) {
    return $prefix . '-' . str_pad( (string) (int) $id, 6, '0', STR_PAD_LEFT );
}

/**
 * Format a BDT amount for display.
 */
function shf_format_bdt( $amount ) {
    return '৳' . number_format_i18n( (float) $amount, 0 );
}

/**
 * Check if the current request is for a page with the given slug.
 */
function shf_is_current_page( $slug ) {
    $slug = trim( (string) $slug, '/' );
    if ( '' === $slug ) return is_front_page();
    return is_page( $slug );
}

/**
 * Comment callback for wp_list_comments().
 */
if ( ! function_exists( 'shf_render_comment' ) ) {
    function shf_render_comment( $comment, $args, $depth ) {
        ?>
        <li <?php comment_class( 'tile', $comment ); ?> style="background:#fff;margin-bottom:16px;padding:20px;list-style:none;">
            <article id="div-comment-<?php comment_ID(); ?>">
                <footer style="display:flex;gap:12px;align-items:center;margin-bottom:12px;">
                    <?php echo get_avatar( $comment, 40 ); ?>
                    <div>
                        <b><?php comment_author(); ?></b><br>
                        <small><?php comment_date(); ?></small>
                    </div>
                </footer>
                <div class="comment-content"><?php comment_text(); ?></div>
                <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
            </article>
        </li>
        <?php
    }
}

/**
 * Safe trim to N words.
 */
function shf_trim( $text, $words = 20 ) {
    return wp_trim_words( wp_strip_all_tags( (string) $text ), (int) $words, '…' );
}

/**
 * Strip everything except digits and leading +.
 */
function shf_sanitize_phone( $phone ) {
    return preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Is the given user (or current user) a sponsor?
 */
function shf_user_is_sponsor( $user_id = 0 ) {
    $user = $user_id ? get_userdata( $user_id ) : wp_get_current_user();
    return $user && in_array( 'sponsor', (array) $user->roles, true );
}

/**
 * Human-readable donation status.
 */
function shf_donation_status_label( $status ) {
    $map = array(
        'pending'  => __( 'Pending', 'student-hope' ),
        'paid'     => __( 'Paid', 'student-hope' ),
        'refunded' => __( 'Refunded', 'student-hope' ),
        'failed'   => __( 'Failed', 'student-hope' ),
    );
    return isset( $map[ $status ] ) ? $map[ $status ] : ucfirst( (string) $status );
}

/**
 * Human-readable student status.
 */
function shf_student_status_label( $status ) {
    $map = array(
        'pending'   => __( 'Pending review', 'student-hope' ),
        'approved'  => __( 'Approved', 'student-hope' ),
        'matched'   => __( 'Matched', 'student-hope' ),
        'active'    => __( 'Active', 'student-hope' ),
        'graduated' => __( 'Graduated', 'student-hope' ),
    );
    return isset( $map[ $status ] ) ? $map[ $status ] : ucfirst( (string) $status );
}