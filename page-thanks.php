<?php
/**
 * Success page for all four thank-you flows.
 *
 * Reads ?type= (register | donate | apply | message) and ?ref=
 * and renders the matching thank-you screen.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Noindex — this is a transactional page and should not rank.
add_action( 'wp_head', function () {
    echo '<meta name="robots" content="noindex,follow">' . "\n";
}, 1 );

get_header();

$shf_type = isset( $_GET['type'] ) ? sanitize_key( $_GET['type'] ) : 'donate';
$shf_ref  = isset( $_GET['ref'] )  ? sanitize_text_field( $_GET['ref'] ) : '';

$shf_map = array(
    'register' => array(
        'tag'   => __( 'Registration received', 'student-hope' ),
        'title' => __( 'Thanks for %s', 'student-hope' ),
        'em'    => __( 'registering.', 'student-hope' ),
        'body'  => __( 'We’ll review the application and reach out to the guardian.', 'student-hope' ),
        'cta1'  => array( 'label' => __( 'Back to home', 'student-hope' ), 'url' => home_url( '/' ), 'style' => 'i' ),
        'cta2'  => array( 'label' => __( 'Sponsor another student', 'student-hope' ), 'url' => home_url( '/register/' ), 'style' => 'm' ),
    ),
    'donate'   => array(
        'tag'   => __( 'Donation received', 'student-hope' ),
        'title' => __( 'Thank you for %s', 'student-hope' ),
        'em'    => __( 'giving.', 'student-hope' ),
        'body'  => __( 'Your gift will help a student stay in school. Receipt is on its way.', 'student-hope' ),
        'cta1'  => array( 'label' => __( 'Back to home', 'student-hope' ), 'url' => home_url( '/' ), 'style' => 'i' ),
        'cta2'  => array( 'label' => __( 'Share our mission', 'student-hope' ), 'url' => home_url( '/stories/' ), 'style' => 'm' ),
    ),
    'apply'    => array(
        'tag'   => __( 'Application received', 'student-hope' ),
        'title' => __( 'Thanks for %s', 'student-hope' ),
        'em'    => __( 'applying.', 'student-hope' ),
        'body'  => __( 'We’ll review your application and be in touch.', 'student-hope' ),
        'cta1'  => array( 'label' => __( 'Back to home', 'student-hope' ), 'url' => home_url( '/' ), 'style' => 'i' ),
        'cta2'  => array( 'label' => __( 'See open roles', 'student-hope' ), 'url' => home_url( '/career/' ), 'style' => 'm' ),
    ),
    'message'  => array(
        'tag'   => __( 'Message sent', 'student-hope' ),
        'title' => __( 'Thanks for %s', 'student-hope' ),
        'em'    => __( 'reaching out.', 'student-hope' ),
        'body'  => __( 'We’ll reply within 2 business days.', 'student-hope' ),
        'cta1'  => array( 'label' => __( 'Back to home', 'student-hope' ), 'url' => home_url( '/' ), 'style' => 'i' ),
        'cta2'  => array( 'label' => __( 'Read our stories', 'student-hope' ), 'url' => home_url( '/stories/' ), 'style' => 'm' ),
    ),
);

$shf_cfg = isset( $shf_map[ $shf_type ] ) ? $shf_map[ $shf_type ] : $shf_map['donate'];
?>

<section class="wrap" style="text-align:center;padding:40px 32px 100px;">

    <div style="width:84px;height:84px;margin:0 auto 24px;border-radius:50%;background:#ffb703;border:1px solid rgba(42,31,61,.2);box-shadow:var(--shadow-card);display:flex;align-items:center;justify-content:center;">
        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:40px;height:40px;fill:none;stroke:#2a1f3d;stroke-width:3;stroke-linecap:round;stroke-linejoin:round;">
            <path d="M5 12l5 5 9-10"></path>
        </svg>
    </div>

    <span class="tag"><?php echo esc_html( $shf_cfg['tag'] ); ?></span>

    <h1 class="sf" style="font-size:56px;line-height:1.05;margin:18px auto 14px;font-weight:700;max-width:760px;">
        <?php
        printf(
            wp_kses_post( $shf_cfg['title'] ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html( $shf_cfg['em'] ) . '</em>'
        );
        ?>
    </h1>

    <p style="font-size:18px;line-height:1.6;max-width:560px;margin:0 auto 12px;">
        <?php echo esc_html( $shf_cfg['body'] ); ?>
    </p>

    <?php if ( $shf_ref ) : ?>
        <p style="margin:0 auto 28px;">
            <b><?php printf( esc_html__( 'Reference: %s', 'student-hope' ), esc_html( $shf_ref ) ); ?></b>
        </p>
    <?php endif; ?>

    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a class="btn <?php echo esc_attr( $shf_cfg['cta1']['style'] ); ?>" href="<?php echo esc_url( $shf_cfg['cta1']['url'] ); ?>">
            <?php echo esc_html( $shf_cfg['cta1']['label'] ); ?>
        </a>
        <a class="btn <?php echo esc_attr( $shf_cfg['cta2']['style'] ); ?>" href="<?php echo esc_url( $shf_cfg['cta2']['url'] ); ?>">
            <?php echo esc_html( $shf_cfg['cta2']['label'] ); ?>
        </a>
    </div>

</section>

<?php get_footer(); ?>