<?php
/**
 * Homepage "Our mission is simple" section.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<section id="about" class="wrap two" style="display:grid;grid-template-columns:1fr 1.1fr;gap:56px;align-items:center;padding:88px 32px;">
    <div class="pol" style="transform:none;">
        <div class="ph" style="padding:0;overflow:hidden;height:340px;">
            <img src="<?php echo esc_url( SHF_URI . '/assets/img/classroom.svg' ); ?>" alt="" style="display:block;width:100%;height:100%;object-fit:cover;">
        </div>
    </div>

    <div>
        <span class="tag"><?php esc_html_e( 'About our foundation', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Our mission is simple: education for all.', 'student-hope' ); ?></h2>

        <p style="line-height:1.7;font-size:16px;">
            <?php echo esc_html( get_theme_mod(
                'shf_home_about',
                __( 'Student Hope Foundation is a non-profit supporting underprivileged school students with education, scholarships and resources. Education is the key to a brighter, fairer and more prosperous world.', 'student-hope' )
            ) ); ?>
        </p>

        <div style="display:grid;gap:14px;margin:22px 0;">
            <?php
            $shf_pillars = array(
                array(
                    __( 'Vision', 'student-hope' ),
                    __( 'A world where every child gets quality education.', 'student-hope' ),
                ),
                array(
                    __( 'Goals', 'student-hope' ),
                    __( 'Support students, improve access, build stronger communities.', 'student-hope' ),
                ),
                array(
                    __( 'Values', 'student-hope' ),
                    __( 'Compassion, transparency and long-term impact.', 'student-hope' ),
                ),
            );
            foreach ( $shf_pillars as $shf_i => $shf_p ) :
            ?>
                <div style="display:flex;gap:16px;">
                    <b class="sf" style="font-size:28px;color:#d2431f;"><?php echo esc_html( str_pad( $shf_i + 1, 2, '0', STR_PAD_LEFT ) ); ?></b>
                    <div>
                        <b><?php echo esc_html( $shf_p[0] ); ?></b><br>
                        <?php echo esc_html( $shf_p[1] ); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a class="btn i" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">
            <?php esc_html_e( 'Read our story', 'student-hope' ); ?>
        </a>
    </div>
</section>