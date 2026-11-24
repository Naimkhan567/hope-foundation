<?php
/**
 * Student card — used in page-dashboard.php and the admin sponsor view.
 *
 * Expects to be called inside a loop where the global $post is a student.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_class  = function_exists( 'get_field' ) ? get_field( 'class', get_the_ID() )  : get_post_meta( get_the_ID(), 'class', true );
$shf_school = function_exists( 'get_field' ) ? get_field( 'school', get_the_ID() ) : get_post_meta( get_the_ID(), 'school', true );
$shf_status = function_exists( 'get_field' ) ? get_field( 'status', get_the_ID() ) : get_post_meta( get_the_ID(), 'status', true );
?>

<div class="tile" style="background:#fff;">
    <div class="ph" style="padding:0;overflow:hidden;height:180px;margin-bottom:12px;background:#c9efe3;">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
        <?php endif; ?>
    </div>

    <b class="sf" style="font-size:20px;"><?php the_title(); ?></b><br>

    <small>
        <?php
        if ( $shf_class )  echo esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_class ) );
        if ( $shf_class && $shf_school ) echo ' · ';
        if ( $shf_school ) echo esc_html( $shf_school );
        ?>
    </small>

    <?php if ( $shf_status ) : ?>
        <p style="margin-top:8px;">
            <span class="tag"><?php echo esc_html( shf_student_status_label( $shf_status ) ); ?></span>
        </p>
    <?php endif; ?>
</div>