<?php
/**
 * Sponsor dashboard — login-protected.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Redirect anonymous users to login BEFORE any output.
if ( ! is_user_logged_in() ) {
    wp_safe_redirect( wp_login_url( get_permalink() ) );
    exit;
}

get_header();

$shf_user = wp_get_current_user();

// Fetch sponsor's students (use helper if available, else fallback query).
if ( function_exists( 'shf_get_sponsor_students' ) ) {
    $shf_students = shf_get_sponsor_students( $shf_user->ID );
} else {
    $shf_students = get_posts( array(
        'post_type'      => 'student',
        'posts_per_page' => -1,
        'meta_query'     => array(
            array( 'key' => 'sponsor', 'value' => $shf_user->ID, 'compare' => '=' ),
        ),
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'class',
        'order'          => 'ASC',
    ) );
}

// Fetch recent donations by this user's email.
$shf_donations = get_posts( array(
    'post_type'      => 'donation',
    'posts_per_page' => 10,
    'meta_query'     => array(
        array( 'key' => '_email', 'value' => $shf_user->user_email, 'compare' => '=' ),
    ),
) );
?>

<section class="wrap" style="padding:32px 32px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
        <span class="tag"><?php esc_html_e( 'Dashboard', 'student-hope' ); ?></span>
        <h1 class="sf" style="font-size:42px;line-height:1.05;margin:14px 0 0;font-weight:700;">
            <?php
            printf(
                /* translators: %s: user's first name */
                esc_html__( 'Welcome, %s.', 'student-hope' ),
                esc_html( $shf_user->display_name )
            );
            ?>
        </h1>
    </div>
    <a class="btn i" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">
        <?php esc_html_e( 'Log out', 'student-hope' ); ?>
    </a>
</section>

<section class="wrap" style="padding:0 32px 72px;">

    <h2 class="sf" style="font-size:32px;margin:16px 0 20px;"><?php esc_html_e( 'Your students', 'student-hope' ); ?></h2>

    <?php if ( empty( $shf_students ) ) : ?>
        <div class="tile" style="background:#fff;">
            <p style="font-size:16px;margin:0 0 16px;">
                <?php esc_html_e( 'You’re not sponsoring any students yet. Pick a class to start.', 'student-hope' ); ?>
            </p>
            <a class="btn m" href="<?php echo esc_url( home_url( '/register/' ) ); ?>">
                <?php esc_html_e( 'Sponsor a student', 'student-hope' ); ?>
            </a>
        </div>
    <?php else : ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;">
            <?php foreach ( $shf_students as $shf_s ) :
                $shf_class  = function_exists( 'get_field' ) ? get_field( 'class', $shf_s->ID ) : get_post_meta( $shf_s->ID, 'class', true );
                $shf_school = function_exists( 'get_field' ) ? get_field( 'school', $shf_s->ID ) : get_post_meta( $shf_s->ID, 'school', true );
                $shf_status = function_exists( 'get_field' ) ? get_field( 'status', $shf_s->ID ) : get_post_meta( $shf_s->ID, 'status', true );
            ?>
                <div class="tile" style="background:#fff;">
                    <div class="ph" style="padding:0;overflow:hidden;height:180px;margin-bottom:12px;background:#c9efe3;">
                        <?php if ( has_post_thumbnail( $shf_s ) ) : ?>
                            <?php echo get_the_post_thumbnail( $shf_s, 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                        <?php endif; ?>
                    </div>
                    <b class="sf" style="font-size:20px;"><?php echo esc_html( $shf_s->post_title ); ?></b><br>
                    <small>
                        <?php
                        if ( $shf_class ) echo esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_class ) );
                        if ( $shf_class && $shf_school ) echo ' · ';
                        if ( $shf_school ) echo esc_html( $shf_school );
                        ?>
                    </small>
                    <?php if ( $shf_status ) : ?>
                        <p style="margin-top:8px;"><span class="tag"><?php echo esc_html( ucfirst( $shf_status ) ); ?></span></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 class="sf" style="font-size:32px;margin:56px 0 20px;"><?php esc_html_e( 'Recent donations', 'student-hope' ); ?></h2>

    <?php if ( empty( $shf_donations ) ) : ?>
        <div class="tile" style="background:#fff;">
            <p style="margin:0 0 16px;"><?php esc_html_e( 'No donations recorded for this email yet.', 'student-hope' ); ?></p>
            <a class="btn m" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">
                <?php esc_html_e( 'Donate now', 'student-hope' ); ?>
            </a>
        </div>
    <?php else : ?>
        <div class="tile" style="background:#fff;padding:0;overflow:hidden;">
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:#ffe9b8;text-align:left;">
                            <th style="padding:12px;"><?php esc_html_e( 'Date', 'student-hope' ); ?></th>
                            <th style="padding:12px;"><?php esc_html_e( 'Amount', 'student-hope' ); ?></th>
                            <th style="padding:12px;"><?php esc_html_e( 'Method', 'student-hope' ); ?></th>
                            <th style="padding:12px;"><?php esc_html_e( 'Status', 'student-hope' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $shf_donations as $shf_d ) :
                            $shf_amt = get_post_meta( $shf_d->ID, '_amount', true );
                            $shf_mth = get_post_meta( $shf_d->ID, '_method', true );
                            $shf_sta = get_post_meta( $shf_d->ID, '_status', true );
                        ?>
                            <tr style="border-bottom:1px solid rgba(42,31,61,.1);">
                                <td style="padding:12px;"><?php echo esc_html( get_the_date( '', $shf_d ) ); ?></td>
                                <td style="padding:12px;"><?php echo esc_html( $shf_amt ?: '—' ); ?> BDT</td>
                                <td style="padding:12px;"><?php echo esc_html( $shf_mth ?: '—' ); ?></td>
                                <td style="padding:12px;"><?php echo esc_html( ucfirst( $shf_sta ?: 'pending' ) ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</section>

<?php get_footer(); ?>