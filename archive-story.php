<?php
/**
 * Story archive — grid of all published stories.
 *
 * Auto-used when visiting /stories/ (or the CPT's has_archive slug).
 * The static page-stories.php template (Batch 3) overrides this when
 * a page with slug `stories` exists, but this file provides a safe
 * fallback for direct CPT archive access.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<section class="wrap" style="padding:32px 32px 24px;">
    <span class="tag"><?php esc_html_e( 'Student stories', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:64px;line-height:1.02;margin:18px 0 14px;font-weight:700;max-width:860px;">
        <?php
        printf(
            wp_kses_post( __( 'Real dreams. %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'Real impact.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;line-height:1.6;max-width:600px;margin:0;">
        <?php esc_html_e( 'Read how sponsorship keeps students in school and helps them dream bigger.', 'student-hope' ); ?>
    </p>
</section>

<section style="background:#ffe9b8;padding:72px 0;">
    <div class="wrap">

        <?php if ( have_posts() ) : ?>

            <div class="g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:26px;">

                <?php
                $shf_i = 0;
                while ( have_posts() ) :
                    the_post();
                    $shf_i++;
                    $shf_offset = ( $shf_i % 2 === 0 ) ? '16px' : '0px';
                    ?>

                    <article <?php post_class( 'pol' ); ?> style="transform:none;margin-top:<?php echo esc_attr( $shf_offset ); ?>;">

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="ph" style="padding:0;overflow:hidden;height:170px;margin-bottom:14px;">
                                <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php
                        $shf_quote = function_exists( 'get_field' ) ? get_field( 'quote' ) : '';
                        if ( $shf_quote ) :
                        ?>
                            <p class="q" style="font-family:'Bricolage Grotesque','Noto Sans Bengali',sans-serif;font-weight:600;line-height:1.3;margin:0 0 12px;font-size:18px;">
                                “<?php echo esc_html( $shf_quote ); ?>”
                            </p>
                        <?php else : ?>
                            <p style="font-size:15px;line-height:1.6;margin:0 0 12px;">
                                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?>
                            </p>
                        <?php endif; ?>

                        <small>
                            <b>
                                <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
                                    <?php
                                    $shf_name  = function_exists( 'get_field' ) ? get_field( 'display_name' ) : get_the_title();
                                    $shf_class = function_exists( 'get_field' ) ? get_field( 'display_class' ) : '';
                                    echo esc_html( $shf_name );
                                    if ( $shf_class ) {
                                        echo ' · ' . esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_class ) );
                                    }
                                    ?>
                                </a>
                            </b>
                        </small>

                    </article>

                <?php endwhile; ?>

            </div>

            <div style="margin-top:48px;text-align:center;">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( '← Previous', 'student-hope' ),
                    'next_text' => __( 'Next →', 'student-hope' ),
                ) );
                ?>
            </div>

        <?php else : ?>

            <div class="tile" style="background:#fff;padding:32px;">
                <p style="font-size:18px;margin:0 0 16px;">
                    <?php esc_html_e( 'No stories published yet. Check back soon.', 'student-hope' ); ?>
                </p>
                <a class="btn m" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php esc_html_e( 'Back to home', 'student-hope' ); ?>
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:64px 0;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;">
        <div>
            <div class="sf" style="font-size:38px;font-weight:700;line-height:1.1;">
                <?php
                printf(
                    wp_kses_post( __( 'Help write the %s', 'student-hope' ) ),
                    '<em style="color:#ffb703;font-style:normal;">' . esc_html__( 'next story.', 'student-hope' ) . '</em>'
                );
                ?>
            </div>
            <p style="margin:10px 0 0;"><?php esc_html_e( 'Sponsor a student and keep a child in school.', 'student-hope' ); ?></p>
        </div>
        <a class="btn m" href="<?php echo esc_url( home_url( '/register/' ) ); ?>" style="border-color:#fff6e8;">
            <?php esc_html_e( 'Sponsor a student', 'student-hope' ); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>