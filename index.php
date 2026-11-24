<?php
/**
 * Ultimate fallback template.
 *
 * WordPress falls back to this file when no more-specific template
 * matches the current request. It should never appear in normal use
 * because we ship dedicated templates for every page type.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main" class="shf-main">

    <section class="wrap" style="padding:120px 32px 80px;text-align:center;">

        <?php if ( have_posts() ) : ?>

            <?php if ( is_home() && ! is_front_page() ) : ?>
                <span class="tag"><?php esc_html_e( 'Latest posts', 'student-hope' ); ?></span>
                <h1 class="sf" style="font-size:52px;margin:16px 0 40px;">
                    <?php single_post_title(); ?>
                </h1>
            <?php endif; ?>

            <div style="display:grid;gap:32px;text-align:left;max-width:820px;margin:0 auto;">

                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article <?php post_class( 'tile' ); ?> style="background:#fff;padding:32px;">

                        <h2 class="sf" style="font-size:28px;margin:0 0 12px;">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="entry-content" style="line-height:1.7;">
                            <?php the_excerpt(); ?>
                        </div>

                        <p style="margin:20px 0 0;">
                            <a class="btn m" href="<?php the_permalink(); ?>">
                                <?php esc_html_e( 'Read more', 'student-hope' ); ?>
                            </a>
                        </p>

                    </article>
                <?php endwhile; ?>

            </div>

            <div style="margin-top:40px;">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>

            <h1 class="sf" style="font-size:48px;margin:0 0 16px;">
                <?php esc_html_e( 'Nothing here yet', 'student-hope' ); ?>
            </h1>
            <p style="font-size:18px;max-width:520px;margin:0 auto 28px;">
                <?php esc_html_e( 'The page you are looking for could not be found. Try heading back home.', 'student-hope' ); ?>
            </p>
            <a class="btn m" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php esc_html_e( 'Back to home', 'student-hope' ); ?>
            </a>

        <?php endif; ?>

    </section>

</main>

<?php
get_footer();