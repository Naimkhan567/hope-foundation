<?php
/**
 * Report card — used in page-reports.php.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_year = function_exists( 'get_field' ) ? get_field( 'year' ) : get_post_meta( get_the_ID(), 'year', true );
$shf_file = function_exists( 'get_field' ) ? get_field( 'file' ) : get_post_meta( get_the_ID(), 'file', true );
?>

<div class="tile" style="background:#fff;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
    <div>
        <b class="sf" style="font-size:22px;">
            <?php
            echo $shf_year
                ? esc_html( sprintf( __( '%s Annual Report', 'student-hope' ), $shf_year ) )
                : esc_html( get_the_title() );
            ?>
        </b><br>
        <small>PDF</small>
    </div>
    <?php if ( $shf_file ) : ?>
        <a class="btn m" href="<?php echo esc_url( $shf_file ); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e( 'Download', 'student-hope' ); ?>
        </a>
    <?php else : ?>
        <span class="btn" style="background:#eee;cursor:not-allowed;border-color:#ccc;box-shadow:none;">
            <?php esc_html_e( 'Coming soon', 'student-hope' ); ?>
        </span>
    <?php endif; ?>
</div>