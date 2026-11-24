<?php
/**
 * Final CTA banner — "Let's build a brighter future together."
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:64px 0;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;">
        <div>
            <div class="sf" style="font-size:40px;font-weight:700;line-height:1.1;">
                <?php
                printf(
                    wp_kses_post( __( 'Let’s build a %s together.', 'student-hope' ) ),
                    '<em style="color:#ffb703;font-style:normal;">' . esc_html__( 'brighter future', 'student-hope' ) . '</em>'
                );
                ?>
            </div>
            <p style="margin:10px 0 0;">
                <?php esc_html_e( 'Your support can help a child stay in school and achieve their dreams.', 'student-hope' ); ?>
            </p>
        </div>
        <a class="btn m" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" style="border-color:#fff6e8;">
            <?php esc_html_e( 'Donate now', 'student-hope' ); ?>
        </a>
    </div>
</section>