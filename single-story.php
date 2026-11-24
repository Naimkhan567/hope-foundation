<?php
/**
 * Single story template — individual student story detail view.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

while ( have_posts() ) :
    the_post();

    // ACF / OpenFields field reads, guarded.
    $shf_quote  = function_exists( 'get_field' ) ? get_field( 'quote' )         : '';
    $shf_name   = function_exists( 'get_field' ) ? get_field( 'display_name' )  : get_the_title();
    $shf_class  = function_exists( 'get_field' ) ? get_field( 'display_class' ) : '';
    $shf_student_id = function_exists( 'get_field' ) ? get_field( 'student' )   : 0;
?>

<article <?php post_class( 'shf-single-story' ); ?>>

    <section class="wrap" style="padding:32px 32px 24px;">

        <p style="margin:0 0 8px;font-size:14px;font-weight:700;">
            <a href="<?php echo esc_url( home_url( '/stories/' ) ); ?>" style="color:#b4440f;text-decoration:none;">
                ← <?php esc_html_e( 'All stories', 'student-hope' ); ?>
            </a>
        </p>

        <span class="tag"><?php esc_html_e( 'Student story', 'student-hope' ); ?></span>

        <h1 class="sf" style="font-size:60px;line-height:1.04;margin:18px 0 14px;font-weight:700;max-width:860px;">
            <?php the_title(); ?>
        </h1>

        <?php if ( $shf_name || $shf_class ) : ?>
            <p style="font-size:16px;font-weight:700;color:#5a4f6a;margin:0;">
                <?php
                if ( $shf_name )  echo esc_html( $shf_name );
                if ( $shf_name && $shf_class ) echo ' · ';
                if ( $shf_class ) echo esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_class ) );
                ?>
            </p>
        <?php endif; ?>

    </section>

    <section class="wrap two" style="display:grid;grid-template-columns:1fr 1.1fr;gap:48px;align-items:start;padding:0 32px 64px;">

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="pol" style="transform:none;">
                <div class="ph" style="padding:0;overflow:hidden;height:auto;min-height:360px;background:#c9efe3;border-radius:6px;">
                    <?php the_post_thumbnail( 'story-hero', array( 'style' => 'width:100%;height:auto;display:block;' ) ); ?>
                </div>
            </div>
        <?php else : ?>
            <div class="pol" style="transform:none;">
                <div class="ph" style="height:360px;background:repeating-linear-gradient(135deg,#ffe3c9 0 12px,#ffeedd 12px 24px);display:flex;align-items:center;justify-content:center;color:#5a5340;font-size:13px;">
                    <?php esc_html_e( 'Photo coming soon', 'student-hope' ); ?>
                </div>
            </div>
        <?php endif; ?>

        <div>
            <?php if ( $shf_quote ) : ?>
                <div style="background:#2a1f3d;color:#fff6e8;border-radius:32px;padding:32px;box-shadow:var(--shadow-card);margin-bottom:28px;">
                    <span class="tag" style="background:#ffb703;color:#2a1f3d;"><?php esc_html_e( 'In their words', 'student-hope' ); ?></span>
                    <p class="q" style="font-family:'Bricolage Grotesque','Noto Sans Bengali',sans-serif;font-weight:600;font-size:28px;line-height:1.3;margin:16px 0 0;">
                        “<?php echo esc_html( $shf_quote ); ?>”
                    </p>
                </div>
            <?php endif; ?>

            <div class="entry-content" style="line-height:1.8;font-size:17px;">
                <?php the_content(); ?>
            </div>
        </div>

    </section>

    <?php if ( $shf_student_id ) :
        // If this story is linked to a student, surface the class for sponsor matching.
        $shf_s_class = function_exists( 'get_field' ) ? get_field( 'class', $shf_student_id ) : get_post_meta( $shf_student_id, 'class', true );
        $shf_s_school = function_exists( 'get_field' ) ? get_field( 'school', $shf_student_id ) : get_post_meta( $shf_student_id, 'school', true );
        if ( $shf_s_class ) :
    ?>
        <section class="wrap" style="padding:0 32px 64px;">
            <div class="tile" style="background:#c9efe3;">
                <span class="tag"><?php esc_html_e( 'Sponsor a student like this one', 'student-hope' ); ?></span>
                <h2 style="font-size:28px;margin:14px 0 8px;">
                    <?php esc_html_e( 'Help another child in the same class.', 'student-hope' ); ?>
                </h2>
                <p style="line-height:1.7;margin:0 0 18px;">
                    <?php
                    printf(
                        esc_html__( 'There are more Class %1$s students waiting for a sponsor%2$s. A small monthly contribution keeps them in school.', 'student-hope' ),
                        '<b>' . esc_html( $shf_s_class ) . '</b>',
                        $shf_s_school ? ' (' . esc_html( $shf_s_school ) . ')' : ''
                    );
                    ?>
                </p>
                <a class="btn m" href="<?php echo esc_url( home_url( '/register/' ) ); ?>">
                    <?php esc_html_e( 'Sponsor a student', 'student-hope' ); ?>
                </a>
            </div>
        </section>
    <?php endif; endif; ?>

    <section class="wrap" style="padding:0 32px 80px;">
        <h2 class="sf" style="font-size:32px;margin:0 0 24px;">
            <?php esc_html_e( 'More stories', 'student-hope' ); ?>
        </h2>

        <?php
        // Show 3 other stories (exclude current).
        $shf_more = new WP_Query( array(
            'post_type'      => 'story',
            'posts_per_page' => 3,
            'post__not_in'   => array( get_the_ID() ),
            'orderby'        => 'rand',
        ) );

        if ( $shf_more->have_posts() ) :
        ?>
            <div class="g3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;">
                <?php while ( $shf_more->have_posts() ) : $shf_more->the_post(); ?>
                    <article class="pol" style="transform:none;">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="ph" style="padding:0;overflow:hidden;height:170px;margin-bottom:14px;">
                                <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php
                        $shf_m_quote = function_exists( 'get_field' ) ? get_field( 'quote' ) : '';
                        if ( $shf_m_quote ) :
                        ?>
                            <p class="q" style="font-family:'Bricolage Grotesque','Noto Sans Bengali',sans-serif;font-weight:600;line-height:1.3;margin:0 0 12px;font-size:17px;">
                                “<?php echo esc_html( $shf_m_quote ); ?>”
                            </p>
                        <?php endif; ?>

                        <small>
                            <b>
                                <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
                                    <?php
                                    $shf_m_name  = function_exists( 'get_field' ) ? get_field( 'display_name' ) : get_the_title();
                                    $shf_m_class = function_exists( 'get_field' ) ? get_field( 'display_class' ) : '';
                                    echo esc_html( $shf_m_name );
                                    if ( $shf_m_class ) {
                                        echo ' · ' . esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_m_class ) );
                                    }
                                    ?>
                                </a>
                            </b>
                        </small>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e( 'No other stories yet.', 'student-hope' ); ?></p>
        <?php endif; wp_reset_postdata(); ?>
    </section>

    <?php
    if ( comments_open() || get_comments_number() ) {
        echo '<section class="wrap" style="padding:0 32px 80px;max-width:760px;">';
        comments_template();
        echo '</section>';
    }
    ?>

</article>

<?php
endwhile;
get_footer();