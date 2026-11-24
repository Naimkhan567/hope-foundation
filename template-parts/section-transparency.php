<?php
/**
 * Homepage "Building trust through transparency" + bar chart.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;padding:0 32px 88px;">
    <div>
        <span class="tag"><?php esc_html_e( 'Financial transparency', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Building trust through transparency.', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;">
            <?php esc_html_e( 'We are committed to being open and accountable. Explore our annual reports and see how your support makes a difference.', 'student-hope' ); ?>
        </p>
        <a class="btn m" href="<?php echo esc_url( home_url( '/reports/' ) ); ?>">
            <?php esc_html_e( 'View annual reports', 'student-hope' ); ?>
        </a>
    </div>

    <div style="background:#fff;border:1px solid rgba(42,31,61,.2);border-radius:28px;padding:28px;box-shadow:var(--shadow-card);">
        <b><?php esc_html_e( 'More education. A brighter future.', 'student-hope' ); ?></b>

        <div style="display:flex;align-items:flex-end;gap:14px;height:180px;margin-top:18px;border-bottom:1px solid rgba(42,31,61,.2);">
            <?php
            $shf_bars = array(
                array( 'h' => 30,  'c' => '#c9efe3' ),
                array( 'h' => 45,  'c' => '#c9efe3' ),
                array( 'h' => 60,  'c' => '#ffb703' ),
                array( 'h' => 78,  'c' => '#ffb703' ),
                array( 'h' => 100, 'c' => '#e4572e' ),
            );
            foreach ( $shf_bars as $shf_b ) :
            ?>
                <div style="flex:1;height:<?php echo esc_attr( $shf_b['h'] ); ?>%;background:<?php echo esc_attr( $shf_b['c'] ); ?>;border:1px solid rgba(42,31,61,.2);"></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>