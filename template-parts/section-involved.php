<?php
/**
 * Homepage "Get involved" four-tile grid.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_tiles = array(
    array(
        'num'   => '01',
        'title' => __( 'Volunteer', 'student-hope' ),
        'body'  => __( 'Share your time and skills to support our mission.', 'student-hope' ),
        'cta'   => __( 'Join us →', 'student-hope' ),
        'url'   => home_url( '/career/' ),
        'bg'    => '#fff',
        'fg'    => '#2a1f3d',
        'cta_fg'=> '#2a1f3d',
    ),
    array(
        'num'   => '02',
        'title' => __( 'Career', 'student-hope' ),
        'body'  => __( 'Explore career opportunities and mentorship.', 'student-hope' ),
        'cta'   => __( 'Learn more →', 'student-hope' ),
        'url'   => home_url( '/career/' ),
        'bg'    => '#d2431f',
        'fg'    => '#fff',
        'cta_fg'=> '#fff',
    ),
    array(
        'num'   => '03',
        'title' => __( 'Partner with us', 'student-hope' ),
        'body'  => __( 'Build meaningful partnerships for greater impact.', 'student-hope' ),
        'cta'   => __( 'Partner now →', 'student-hope' ),
        'url'   => home_url( '/contact/' ),
        'bg'    => '#c9efe3',
        'fg'    => '#2a1f3d',
        'cta_fg'=> '#2a1f3d',
    ),
    array(
        'num'   => '04',
        'title' => __( 'Donate', 'student-hope' ),
        'body'  => __( 'Help a student continue their education.', 'student-hope' ),
        'cta'   => __( 'Donate now →', 'student-hope' ),
        'url'   => home_url( '/donate/' ),
        'bg'    => '#2a1f3d',
        'fg'    => '#fff6e8',
        'cta_fg'=> '#ffb703',
    ),
);
?>

<section id="involved" class="wrap" style="padding:56px 32px 80px;">
    <h2 style="text-align:center;"><?php esc_html_e( 'Get involved', 'student-hope' ); ?></h2>

    <div class="g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:22px;margin-top:32px;">
        <?php foreach ( $shf_tiles as $shf_t ) : ?>
            <div style="background:<?php echo esc_attr( $shf_t['bg'] ); ?>;color:<?php echo esc_attr( $shf_t['fg'] ); ?>;border:1px solid rgba(42,31,61,.2);border-radius:28px;padding:24px;box-shadow:var(--shadow-card);display:flex;flex-direction:column;justify-content:space-between;min-height:210px;">
                <div class="sf" style="font-size:44px;font-weight:700;"><?php echo esc_html( $shf_t['num'] ); ?></div>
                <div>
                    <b style="font-size:20px;"><?php echo esc_html( $shf_t['title'] ); ?></b>
                    <p style="margin:6px 0 10px;font-size:14px;"><?php echo esc_html( $shf_t['body'] ); ?></p>
                    <a href="<?php echo esc_url( $shf_t['url'] ); ?>" style="font-weight:700;color:<?php echo esc_attr( $shf_t['cta_fg'] ); ?>;text-decoration:none;">
                        <?php echo esc_html( $shf_t['cta'] ); ?>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>