<?php
/**
 * About Us template.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<section class="wrap two" style="display:grid;grid-template-columns:1.2fr 1fr;gap:48px;align-items:center;padding:20px 32px 72px;">
    <div>
        <span class="tag"><?php esc_html_e( 'About us', 'student-hope' ); ?></span>
        <h1 class="sf" style="font-size:64px;line-height:1.02;margin:18px 0;font-weight:700;">
            <?php
            printf(
                wp_kses_post( __( 'We believe a classroom can %s', 'student-hope' ) ),
                '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'change a family’s future.', 'student-hope' ) . '</em>'
            );
            ?>
        </h1>
        <p style="font-size:18px;line-height:1.6;max-width:540px;margin:0;">
            <?php esc_html_e( 'Student Hope Foundation is a non-profit supporting underprivileged school students with education, scholarships and resources, so no child has to leave school because of poverty.', 'student-hope' ); ?>
        </p>
    </div>
    <div class="ph" style="padding:0;overflow:hidden;height:400px;border:1px solid rgba(42,31,61,.2);border-radius:200px 200px 28px 28px;box-shadow:var(--shadow-card);background:url('<?php echo esc_url( SHF_URI . '/assets/img/classroom.svg' ); ?>') center/cover no-repeat #c9efe3;">
    </div>
</section>

<?php
if ( file_exists( SHF_DIR . '/template-parts/stats-bar.php' ) ) {
    get_template_part( 'template-parts/stats-bar' );
}
?>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1.2fr;gap:56px;align-items:center;padding:88px 32px;">
    <div class="pol" style="transform:none;">
        <div class="ph" style="padding:0;overflow:hidden;height:360px;background:url('<?php echo esc_url( SHF_URI . '/assets/img/students-group.svg' ); ?>') center/cover no-repeat #c9efe3;">
        </div>
    </div>
    <div>
        <span class="tag"><?php esc_html_e( 'Our story', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Why we started.', 'student-hope' ); ?></h2>
        <p style="line-height:1.75;font-size:16px;">
            <?php
            echo wp_kses_post( get_theme_mod(
                'shf_story_p1',
                __( 'Student Hope Foundation began with one student. A local schoolteacher noticed a bright child dropping out because her family could not afford school fees, books, or a uniform. A group of friends pooled resources to keep her in class — and the idea of Student Hope was born.', 'student-hope' )
            ) );
            ?>
        </p>
        <p style="line-height:1.75;font-size:16px;">
            <?php
            echo wp_kses_post( get_theme_mod(
                'shf_story_p2',
                __( 'Today we work with schools, sponsors and volunteers to keep students in class from Class 1 to Class 10, with scholarships, learning resources and mentorship.', 'student-hope' )
            ) );
            ?>
        </p>
    </div>
</section>

<section style="background:#ffe9b8;padding:80px 0;">
    <div class="wrap">
        <span class="tag"><?php esc_html_e( 'Mission, vision & values', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'What guides every decision.', 'student-hope' ); ?></h2>
        <div class="g3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:32px;">
            <div class="tile" style="background:#fff;">
                <div class="sf" style="font-size:44px;font-weight:700;">01</div>
                <b style="font-size:21px;"><?php esc_html_e( 'Our mission', 'student-hope' ); ?></b>
                <p style="line-height:1.6;margin:8px 0 0;"><?php esc_html_e( 'Support underprivileged students with education, scholarships and resources.', 'student-hope' ); ?></p>
            </div>
            <div class="tile" style="background:#c9efe3;">
                <div class="sf" style="font-size:44px;font-weight:700;">02</div>
                <b style="font-size:21px;"><?php esc_html_e( 'Our vision', 'student-hope' ); ?></b>
                <p style="line-height:1.6;margin:8px 0 0;"><?php esc_html_e( 'A world where every child gets quality education.', 'student-hope' ); ?></p>
            </div>
            <div class="tile" style="background:#d2431f;color:#fff;">
                <div class="sf" style="font-size:44px;font-weight:700;">03</div>
                <b style="font-size:21px;"><?php esc_html_e( 'Our values', 'student-hope' ); ?></b>
                <p style="line-height:1.6;margin:8px 0 0;"><?php esc_html_e( 'Compassion, transparency and long-term impact.', 'student-hope' ); ?></p>
            </div>
        </div>
        <p style="margin:28px 0 0;font-weight:700;">
            <?php esc_html_e( 'Our goals: support students, improve access to education, and build stronger communities.', 'student-hope' ); ?>
        </p>
    </div>
</section>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1fr;gap:56px;padding:88px 32px;">
    <div>
        <span class="tag"><?php esc_html_e( 'How we work', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'From sponsor to student.', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;"><?php esc_html_e( 'Every contribution follows a clear path, so supporters can see where their help goes.', 'student-hope' ); ?></p>
        <a class="btn m" href="<?php echo esc_url( home_url( '/register/' ) ); ?>"><?php esc_html_e( 'Register a student', 'student-hope' ); ?></a>
    </div>
    <div class="tl">
        <div><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Identify', 'student-hope' ); ?></b><br><?php esc_html_e( 'Schools and guardians register students who need support.', 'student-hope' ); ?></div>
        <div><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Match', 'student-hope' ); ?></b><br><?php esc_html_e( 'Each student is matched with a sponsor for their class.', 'student-hope' ); ?></div>
        <div><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Support', 'student-hope' ); ?></b><br><?php esc_html_e( 'Funds go to fees, books and learning resources.', 'student-hope' ); ?></div>
        <div style="margin:0;"><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Report', 'student-hope' ); ?></b><br><?php esc_html_e( 'We publish annual reports so every taka and dollar is accountable.', 'student-hope' ); ?></div>
    </div>
</section>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;padding:0 32px 88px;">
    <div class="tile" style="background:#c9efe3;">
        <span class="tag"><?php esc_html_e( 'Financial transparency', 'student-hope' ); ?></span>
        <h2 style="font-size:32px;"><?php esc_html_e( 'Open books, always.', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;margin:0 0 18px;"><?php esc_html_e( 'We’re committed to being open and accountable. Read our annual reports and see how your support makes a difference.', 'student-hope' ); ?></p>
        <a class="btn i" href="<?php echo esc_url( home_url( '/reports/' ) ); ?>"><?php esc_html_e( 'View annual reports', 'student-hope' ); ?></a>
    </div>
    <div class="tile" style="background:#fff;">
        <span class="tag"><?php esc_html_e( 'Partners', 'student-hope' ); ?></span>
        <h2 style="font-size:32px;"><?php esc_html_e( 'Schools, sponsors, volunteers.', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;margin:0 0 18px;"><?php esc_html_e( 'We partner with schools and organizations that share our belief in education for all.', 'student-hope' ); ?></p>
        <a class="btn m" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Partner with us', 'student-hope' ); ?></a>
    </div>
</section>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:64px 0;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;">
        <div class="sf" style="font-size:38px;font-weight:700;line-height:1.1;">
            <?php
            printf(
                wp_kses_post( __( 'Be part of a %s', 'student-hope' ) ),
                '<em style="color:#ffb703;font-style:normal;">' . esc_html__( 'brighter future.', 'student-hope' ) . '</em>'
            );
            ?>
        </div>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
            <a class="btn m" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" style="border-color:#fff6e8;"><?php esc_html_e( 'Donate now', 'student-hope' ); ?></a>
            <a class="btn" href="<?php echo esc_url( home_url( '/career/' ) ); ?>" style="color:#fff6e8;border-color:#fff6e8;"><?php esc_html_e( 'Volunteer', 'student-hope' ); ?></a>
        </div>
    </div>
</section>

<?php get_footer(); ?>