<?php
/**
 * Story card — used in the homepage stories section and archive grids.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_offset = isset( $args['offset'] ) ? (string) $args['offset'] : '0px';

$shf_quote = function_exists( 'get_field' ) ? get_field( 'quote' ) : '';
$shf_name  = function_exists( 'get_field' ) ? get_field( 'display_name' ) : get_the_title();
$shf_class = function_exists( 'get_field' ) ? get_field( 'display_class' ) : '';
?>

<article class="pol" style="transform:none;margin-top:<?php echo esc_attr( $shf_offset ); ?>;">
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="ph" style="padding:0;overflow:hidden;height:150px;margin-bottom:12px;">
            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                <?php the_post_thumbnail( 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;display:block;' ) ); ?>
            </a>
        </div>
    <?php endif; ?>

    <?php if ( $shf_quote ) : ?>
        <p class="sf" style="margin:0 0 10px;font-size:17px;font-weight:600;line-height:1.35;">
            <a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;">
                “<?php echo esc_html( $shf_quote ); ?>”
            </a>
        </p>
    <?php else : ?>
        <p style="margin:0 0 10px;font-size:15px;line-height:1.5;">
            <?php echo esc_html( shf_trim( get_the_excerpt(), 18 ) ); ?>
        </p>
    <?php endif; ?>

    <small>
        <b>
            <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
                <?php
                echo esc_html( $shf_name );
                if ( $shf_class ) {
                    echo ' · ' . esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_class ) );
                }
                ?>
            </a>
        </b>
    </small>
</article>