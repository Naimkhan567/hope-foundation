<?php
/**
 * Homepage stories section — 4 most recent published stories.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_stories = new WP_Query( array(
    'post_type'      => 'story',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
) );

if ( ! $shf_stories->have_posts() ) {
    wp_reset_postdata();
    return;
}
?>

<section id="stories" style="background:#ffe9b8;padding:80px 0;">
    <div class="wrap">
        <span class="tag"><?php esc_html_e( 'Student stories', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Real dreams. Real impact.', 'student-hope' ); ?></h2>

        <div class="g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:26px;margin-top:36px;">
            <?php
            $shf_i = 0;
            while ( $shf_stories->have_posts() ) :
                $shf_stories->the_post();
                $shf_i++;
                $shf_offset = ( $shf_i % 2 === 0 ) ? '20px' : '0px';

                get_template_part( 'template-parts/card-story', null, array(
                    'offset' => $shf_offset,
                ) );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>

        <div style="margin-top:36px;text-align:center;">
            <a class="btn i" href="<?php echo esc_url( home_url( '/stories/' ) ); ?>">
                <?php esc_html_e( 'Read more stories', 'student-hope' ); ?>
            </a>
        </div>
    </div>
</section>