<?php
/**
 * Sponsor dashboard data helpers and admin sponsor fields.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Get the students assigned to a sponsor.
 */
function shf_get_sponsor_students( $sponsor_id = 0 ) {
    $sponsor_id = $sponsor_id ?: get_current_user_id();
    if ( ! $sponsor_id ) return array();

    return get_posts( array(
        'post_type'      => 'student',
        'posts_per_page' => -1,
        'meta_query'     => array(
            array( 'key' => 'sponsor', 'value' => (int) $sponsor_id, 'compare' => '=' ),
        ),
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'class',
        'order'          => 'ASC',
    ) );
}

/**
 * Get recent donations from a sponsor by email.
 */
function shf_get_sponsor_donations( $sponsor_id = 0, $limit = 10 ) {
    $sponsor_id = $sponsor_id ?: get_current_user_id();
    $user = get_userdata( $sponsor_id );
    if ( ! $user ) return array();

    return get_posts( array(
        'post_type'      => 'donation',
        'posts_per_page' => (int) $limit,
        'meta_query'     => array(
            array( 'key' => '_email', 'value' => $user->user_email ),
        ),
    ) );
}

/**
 * Aggregate stats for a sponsor.
 */
function shf_get_sponsor_stats( $sponsor_id = 0 ) {
    $sponsor_id = $sponsor_id ?: get_current_user_id();
    $students   = shf_get_sponsor_students( $sponsor_id );
    $donations  = shf_get_sponsor_donations( $sponsor_id, 9999 );

    $total_donated = 0;
    foreach ( $donations as $d ) {
        if ( 'paid' === get_post_meta( $d->ID, '_status', true ) ) {
            $total_donated += (float) get_post_meta( $d->ID, '_amount', true );
        }
    }

    return array(
        'students_count'  => count( $students ),
        'donations_count' => count( $donations ),
        'total_donated'   => $total_donated,
    );
}

/* -------------------------------------------------------------------------
 * Admin fields: sponsor_active + sponsor_quota on the user profile.
 * ---------------------------------------------------------------------- */

add_action( 'show_user_profile', 'shf_sponsor_user_fields' );
add_action( 'edit_user_profile', 'shf_sponsor_user_fields' );
function shf_sponsor_user_fields( $user ) {
    if ( ! in_array( 'sponsor', (array) $user->roles, true ) ) return;
    ?>
    <h2><?php esc_html_e( 'Sponsor settings', 'student-hope' ); ?></h2>
    <table class="form-table">
        <tr>
            <th><label for="shf_sponsor_active"><?php esc_html_e( 'Active sponsor', 'student-hope' ); ?></label></th>
            <td>
                <input type="checkbox" name="shf_sponsor_active" id="shf_sponsor_active" value="1" <?php checked( get_user_meta( $user->ID, 'sponsor_active', true ), '1' ); ?>>
                <p class="description"><?php esc_html_e( 'Active sponsors can be matched with students.', 'student-hope' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="shf_sponsor_quota"><?php esc_html_e( 'Student quota', 'student-hope' ); ?></label></th>
            <td>
                <input type="number" name="shf_sponsor_quota" id="shf_sponsor_quota" value="<?php echo esc_attr( get_user_meta( $user->ID, 'sponsor_quota', true ) ?: 1 ); ?>" min="0" max="100" style="width:80px;">
                <p class="description"><?php esc_html_e( 'Maximum number of active students this sponsor can support.', 'student-hope' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

add_action( 'personal_options_update', 'shf_save_sponsor_user_fields' );
add_action( 'edit_user_profile_update', 'shf_save_sponsor_user_fields' );
function shf_save_sponsor_user_fields( $user_id ) {
    if ( ! current_user_can( 'edit_user', $user_id ) ) return;
    update_user_meta( $user_id, 'sponsor_active', ! empty( $_POST['shf_sponsor_active'] ) ? '1' : '0' );
    update_user_meta( $user_id, 'sponsor_quota', max( 0, (int) ( $_POST['shf_sponsor_quota'] ?? 1 ) ) );
}