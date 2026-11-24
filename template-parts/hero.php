<?php
/**
 * Homepage hero — "Every child deserves a seat in class."
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<section class="wrap hero" style="display:grid;grid-template-columns:1.2fr 1fr;gap:40px;align-items:center;padding-top:20px;padding-bottom:48px;">
    <div>
        <span class="tag"><?php esc_html_e( 'Education for a brighter tomorrow', 'student-hope' ); ?></span>

        <h1 class="sf" style="font-size:72px;line-height:1;margin:20px 0;font-weight:700;">
            <?php
            printf(
                wp_kses_post( __( 'Every child %s a seat in class.', 'student-hope' ) ),
                '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'deserves', 'student-hope' ) . '</em>'
            );
            ?>
        </h1>

        <p style="font-size:18px;line-height:1.6;max-width:500px;margin:0 0 28px;">
            <?php esc_html_e( 'Together, we make sure underprivileged students get quality education, break the cycle of poverty, and dream bigger.', 'student-hope' ); ?>
        </p>

        <div style="display:flex;gap:16px;flex-wrap:wrap;">
            <a class="btn m" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">
                <?php esc_html_e( 'Donate Now', 'student-hope' ); ?>
            </a>
            <a class="btn" href="<?php echo esc_url( home_url( '/register/' ) ); ?>" style="background:#fff;">
                <?php esc_html_e( 'Sponsor a student', 'student-hope' ); ?>
            </a>
        </div>

        <p style="margin:18px 0 0;font-size:14px;font-weight:700;">
            <?php
            printf(
                esc_html__( 'Registered non-profit %s · Secure payments · Annual reports published', 'student-hope' ),
                esc_html( get_theme_mod( 'shf_reg_no', '[REG. NO.]' ) )
            );
            ?>
        </p>
    </div>

    <div style="position:relative;padding:0 0 24px 24px;">
        <div class="ph" style="padding:0;overflow:hidden;height:480px;border:1px solid rgba(42,31,61,.2);border-radius:240px 240px 28px 28px;box-shadow:var(--shadow-card);">
            <img src="<?php echo esc_url( SHF_URI . '/assets/img/hero-student.svg' ); ?>" alt="" style="display:block;width:100%;height:100%;object-fit:cover;">
        </div>

        <div style="position:absolute;left:-8px;bottom:0;background:#d2431f;color:#fff;border:1px solid rgba(42,31,61,.2);border-radius:24px;padding:14px 20px;box-shadow:var(--shadow-card);">
            <div class="sf" style="font-size:34px;font-weight:700;line-height:1;">
                <?php
                $count = (int) get_theme_mod( 'shf_stat_students', 25000 );
                echo esc_html( number_format_i18n( $count ) . '+' );
                ?>
            </div>
            <div style="font-size:12px;font-weight:700;">
                <?php esc_html_e( 'students supported', 'student-hope' ); ?>
            </div>
        </div>
    </div>
</section>