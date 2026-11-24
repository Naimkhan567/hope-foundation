<?php
/**
 * Single job template — individual job listing detail view.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

while ( have_posts() ) :
    the_post();

    $shf_type     = function_exists( 'get_field' ) ? get_field( 'type' )     : '';
    $shf_location = function_exists( 'get_field' ) ? get_field( 'location' ) : '';
    $shf_is_open  = function_exists( 'get_field' ) ? get_field( 'is_open' )  : true;
?>

<article <?php post_class( 'shf-single-job' ); ?>>

    <section class="wrap" style="padding:32px 32px 24px;">

        <p style="margin:0 0 8px;font-size:14px;font-weight:700;">
            <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" style="color:#b4440f;text-decoration:none;">
                ← <?php esc_html_e( 'All open roles', 'student-hope' ); ?>
            </a>
        </p>

        <span class="tag">
            <?php echo $shf_is_open !== false ? esc_html__( 'Open role', 'student-hope' ) : esc_html__( 'Closed', 'student-hope' ); ?>
        </span>

        <h1 class="sf" style="font-size:60px;line-height:1.04;margin:18px 0 14px;font-weight:700;max-width:860px;">
            <?php the_title(); ?>
        </h1>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px;">
            <?php if ( $shf_type ) : ?>
                <span style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;background:#ffe9b8;color:#2a1f3d;font-weight:700;font-size:14px;">
                    <?php echo esc_html( $shf_type ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $shf_location ) : ?>
                <span style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;background:#c9efe3;color:#2a1f3d;font-weight:700;font-size:14px;">
                    <?php echo esc_html( $shf_location ); ?>
                </span>
            <?php endif; ?>
        </div>

    </section>

    <section class="wrap" style="padding:0 32px 56px;">
        <div class="entry-content" style="max-width:820px;line-height:1.8;font-size:17px;">
            <?php the_content(); ?>
        </div>
    </section>

    <section class="wrap" style="padding:0 32px 80px;">
        <div class="tile" style="background:#2a1f3d;color:#fff6e8;">
            <h2 class="sf" style="font-size:28px;margin:0 0 12px;color:#ffb703;">
                <?php esc_html_e( 'Ready to apply?', 'student-hope' ); ?>
            </h2>
            <p style="line-height:1.7;margin:0 0 20px;">
                <?php esc_html_e( 'Fill in the application form on our Career page. It takes about 5 minutes.', 'student-hope' ); ?>
            </p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <a class="btn m" href="<?php echo esc_url( home_url( '/career/#apply' ) ); ?>" style="border-color:#fff6e8;">
                    <?php esc_html_e( 'Apply now', 'student-hope' ); ?>
                </a>
                <a class="btn" href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" style="color:#fff6e8;border-color:#fff6e8;">
                    <?php esc_html_e( 'See other roles', 'student-hope' ); ?>
                </a>
            </div>
        </div>
    </section>

    <?php
    // Other open roles.
    $shf_others = new WP_Query( array(
        'post_type'      => 'job',
        'posts_per_page' => 3,
        'post__not_in'   => array( get_the_ID() ),
        'meta_query'     => array(
            'relation' => 'OR',
            array( 'key' => 'is_open', 'value' => '1', 'compare' => '=' ),
            array( 'key' => 'is_open', 'compare' => 'NOT EXISTS' ),
        ),
    ) );

    if ( $shf_others->have_posts() ) :
    ?>
        <section class="wrap" style="padding:0 32px 80px;">
            <h2 class="sf" style="font-size:32px;margin:0 0 24px;">
                <?php esc_html_e( 'Other open roles', 'student-hope' ); ?>
            </h2>
            <div class="g3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
                <?php while ( $shf_others->have_posts() ) : $shf_others->the_post();
                    $shf_o_type = function_exists( 'get_field' ) ? get_field( 'type' ) : '';
                    $shf_o_loc  = function_exists( 'get_field' ) ? get_field( 'location' ) : '';
                ?>
                    <article class="tile" style="background:#fff;">
                        <h3 class="sf" style="font-size:20px;margin:0 0 6px;">
                            <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        <small>
                            <?php
                            echo esc_html( $shf_o_type ?: 'Full-time' );
                            if ( $shf_o_loc ) echo ' · ' . esc_html( $shf_o_loc );
                            ?>
                        </small>
                    </article>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; wp_reset_postdata(); ?>

</article>

<?php
endwhile;
get_footer();