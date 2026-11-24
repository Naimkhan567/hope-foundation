<?php
/**
 * Homepage "More ways we serve our community" bento grid.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_programs = array(
    array(
        'title'   => __( 'Healthcare', 'student-hope' ),
        'body'    => __( 'Basic health check-ups and medicine for students and their families.', 'student-hope' ),
        'bg'      => '#fff',
        'color'   => '#2a1f3d',
        'icon'    => '<path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"></path>',
    ),
    array(
        'title'   => __( 'Food & relief', 'student-hope' ),
        'body'    => __( 'Monthly food packs and emergency relief for vulnerable families.', 'student-hope' ),
        'bg'      => '#c9efe3',
        'color'   => '#2a1f3d',
        'icon'    => '<path d="M4 4v7a3 3 0 0 0 3 3v6M7 4v6M10 4v7a3 3 0 0 1-3 3M17 20V4c-2 1-3 4-3 7v3h3"></path>',
    ),
    array(
        'title'   => __( 'Clean water', 'student-hope' ),
        'body'    => __( 'Water filters and tube wells for schools in rural areas.', 'student-hope' ),
        'bg'      => '#d2431f',
        'color'   => '#fff',
        'icon'    => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"></path>',
    ),
    array(
        'title'   => __( 'Livelihood & skills', 'student-hope' ),
        'body'    => __( 'Vocational training for guardians so families can earn steadily.', 'student-hope' ),
        'bg'      => '#ffe0b2',
        'color'   => '#2a1f3d',
        'icon'    => '<path d="M3 20h18M6 20V10l6-5 6 5v10M10 20v-5h4v5"></path>',
    ),
);
?>

<section id="programs" class="wrap" style="padding:0 32px 88px;">
    <div style="text-align:center;">
        <span class="tag"><?php esc_html_e( 'Beyond the classroom', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'More ways we serve our community.', 'student-hope' ); ?></h2>
        <p style="max-width:620px;margin:0 auto;line-height:1.7;">
            <?php echo esc_html( get_theme_mod(
                'shf_home_programs',
                __( 'Education is our heart, but families need more than school. Here are the other ways we support the communities we serve.', 'student-hope' )
            ) ); ?>
        </p>
    </div>

    <div class="g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-top:40px;">
        <?php foreach ( $shf_programs as $shf_p ) : ?>
            <div style="background:<?php echo esc_attr( $shf_p['bg'] ); ?>;color:<?php echo esc_attr( $shf_p['color'] ); ?>;border:1px solid rgba(42,31,61,.2);border-radius:28px;padding:26px;box-shadow:var(--shadow-card);display:flex;flex-direction:column;gap:12px;min-height:240px;">
                <div style="width:48px;height:48px;border-radius:50%;background:#fff6e8;border:1px solid rgba(42,31,61,.2);display:flex;align-items:center;justify-content:center;">
                    <svg viewBox="0 0 24 24" aria-hidden="true" style="width:24px;height:24px;fill:none;stroke:#2a1f3d;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;">
                        <?php echo wp_kses_post( $shf_p['icon'] ); ?>
                    </svg>
                </div>
                <b class="sf" style="font-size:22px;"><?php echo esc_html( $shf_p['title'] ); ?></b>
                <p style="margin:0;line-height:1.6;font-size:14px;"><?php echo esc_html( $shf_p['body'] ); ?></p>
                <b style="margin-top:auto;font-size:14px;">
                    <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" style="color:inherit;text-decoration:none;">
                        <?php esc_html_e( 'Learn more →', 'student-hope' ); ?>
                    </a>
                </b>
            </div>
        <?php endforeach; ?>
    </div>
</section>