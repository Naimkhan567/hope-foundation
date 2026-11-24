<?php
/**
 * Purple gradient stats strip.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_stats = array(
    array(
        'num'   => get_theme_mod( 'shf_stat_schools', 200 ) . '+',
        'label' => __( 'Schools reached', 'student-hope' ),
    ),
    array(
        'num'   => get_theme_mod( 'shf_stat_continue', 95 ) . '%',
        'label' => __( 'Students continue their education', 'student-hope' ),
    ),
    array(
        'num'   => get_theme_mod( 'shf_stat_funds', '$2.5M+' ),
        'label' => __( 'Funds utilized', 'student-hope' ),
    ),
    array(
        'num'   => '1–10',
        'label' => __( 'Classes we sponsor', 'student-hope' ),
    ),
);
?>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:30px 0;">
    <div class="wrap st" style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;">
        <?php foreach ( $shf_stats as $shf_stat ) : ?>
            <div>
                <div class="sf" style="font-size:40px;font-weight:700;color:#ffb703;">
                    <?php echo esc_html( $shf_stat['num'] ); ?>
                </div>
                <span><?php echo esc_html( $shf_stat['label'] ); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>