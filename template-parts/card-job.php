<?php
/**
 * Job card — used in archive-job.php and other job listings.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_type = function_exists( 'get_field' ) ? get_field( 'type' ) : 'full-time';
$shf_loc  = function_exists( 'get_field' ) ? get_field( 'location' ) : '';
$shf_type = $shf_type ? sanitize_title( $shf_type ) : 'full-time';

$shf_labels = array(
    'full-time' => __( 'Full-time', 'student-hope' ),
    'part-time' => __( 'Part-time', 'student-hope' ),
    'volunteer' => __( 'Volunteer', 'student-hope' ),
);
?>

<article class="tile" data-type="<?php echo esc_attr( $shf_type ); ?>" style="background:#fff;">
    <h3 class="sf" style="font-size:22px;margin:0 0 8px;">
        <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
            <?php the_title(); ?>
        </a>
    </h3>
    <p style="margin:0 0 16px;font-size:14px;color:#5a4f6a;">
        <?php
        echo esc_html( $shf_labels[ $shf_type ] ?? $shf_type );
        if ( $shf_loc ) echo ' · ' . esc_html( $shf_loc );
        ?>
    </p>
    <a class="btn m" href="<?php the_permalink(); ?>" style="min-height:44px;">
        <?php esc_html_e( 'View role', 'student-hope' ); ?>
    </a>
</article>