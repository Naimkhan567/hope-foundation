<?php
/**
 * Annual reports page.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$shf_reports = new WP_Query( array(
    'post_type'      => 'report',
    'posts_per_page' => 20,
    'post_status'    => 'publish',
    'meta_key'       => 'year',
    'orderby'        => 'meta_value_num',
    'order'          => 'DESC',
) );
?>

<section class="wrap" style="padding:20px 32px 48px;">
    <span class="tag"><?php esc_html_e( 'Annual reports', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:60px;line-height:1.04;margin:18px 0 14px;font-weight:700;max-width:860px;">
        <?php
        printf(
            wp_kses_post( __( 'Open books, %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'always.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;line-height:1.6;max-width:600px;margin:0;">
        <?php esc_html_e( 'We publish annual reports so every taka and dollar is accountable.', 'student-hope' ); ?>
    </p>
</section>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:34px 0;">
    <div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">
        <?php
        $shf_stats = array(
            array( '25,000+', __( 'Students supported', 'student-hope' ) ),
            array( '200+',    __( 'Schools reached', 'student-hope' ) ),
            array( '95%',     __( 'Continue their education', 'student-hope' ) ),
            array( '$2.5M+',  __( 'Funds utilized', 'student-hope' ) ),
        );
        foreach ( $shf_stats as $shf_s ) :
        ?>
            <div>
                <div class="sf" style="font-size:42px;font-weight:700;color:#ffb703;"><?php echo esc_html( $shf_s[0] ); ?></div>
                <span><?php echo esc_html( $shf_s[1] ); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="wrap" style="padding:72px 32px 24px;">
    <h2><?php esc_html_e( 'Download our reports', 'student-hope' ); ?></h2>

    <?php if ( $shf_reports->have_posts() ) : ?>
        <?php while ( $shf_reports->have_posts() ) : $shf_reports->the_post();
            $shf_year = function_exists( 'get_field' ) ? get_field( 'year' ) : '';
            $shf_file = function_exists( 'get_field' ) ? get_field( 'file' ) : '';
        ?>
            <div class="tile" style="background:#fff;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
                <div>
                    <b class="sf" style="font-size:22px;">
                        <?php echo esc_html( $shf_year ? sprintf( __( '%s Annual Report', 'student-hope' ), $shf_year ) : get_the_title() ); ?>
                    </b><br>
                    <small>PDF</small>
                </div>
                <?php if ( $shf_file ) : ?>
                    <a class="btn m" href="<?php echo esc_url( $shf_file ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e( 'Download', 'student-hope' ); ?>
                    </a>
                <?php else : ?>
                    <span class="btn" style="background:#eee;cursor:not-allowed;"><?php esc_html_e( 'Coming soon', 'student-hope' ); ?></span>
                <?php endif; ?>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>
    <?php else : ?>
        <div class="tile" style="background:#fff;">
            <p><?php esc_html_e( 'No reports published yet. Check back soon.', 'student-hope' ); ?></p>
        </div>
    <?php endif; ?>
</section>

<section class="wrap lay" style="display:grid;grid-template-columns:1fr 1fr;gap:32px;padding:24px 32px 72px;">
    <div class="tile" style="background:#c9efe3;">
        <h2 class="sf" style="font-size:26px;margin:0 0 10px;"><?php esc_html_e( 'Where funds go', 'student-hope' ); ?></h2>
        <?php
        $shf_funds = array(
            array( __( 'Tuition & fees', 'student-hope' ),       get_theme_mod( 'shf_fund_tuition', '70%' ) ),
            array( __( 'Books & supplies', 'student-hope' ),     get_theme_mod( 'shf_fund_books', '15%' ) ),
            array( __( 'Mentorship & support', 'student-hope' ), get_theme_mod( 'shf_fund_mentor', '10%' ) ),
            array( __( 'Operations', 'student-hope' ),           get_theme_mod( 'shf_fund_ops', '5%' ) ),
        );
        foreach ( $shf_funds as $shf_f ) :
        ?>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1.5px dashed #b4440f;">
                <span><?php echo esc_html( $shf_f[0] ); ?></span>
                <b><?php echo esc_html( $shf_f[1] ); ?></b>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="tile" style="background:#fff;">
        <h2 class="sf" style="font-size:26px;margin:0 0 10px;"><?php esc_html_e( 'Audit & compliance', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;margin:0;">
            <?php
            echo wp_kses_post( get_theme_mod(
                'shf_audit_text',
                __( 'Financial statements are reviewed annually by an independent auditor. Contact us for the full auditor’s report.', 'student-hope' )
            ) );
            ?>
        </p>
    </div>
</section>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:56px 0;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;">
        <div class="sf" style="font-size:34px;font-weight:700;"><?php esc_html_e( 'Questions about our finances?', 'student-hope' ); ?></div>
        <a class="btn m" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact us', 'student-hope' ); ?></a>
    </div>
</section>

<?php get_footer(); ?>