<?php
/**
 * Generic archive template — categories, tags, authors, dates.
 *
 * CPT archives (story, job) ship dedicated templates
 * (archive-story.php, archive-job.php) and never reach this file.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<section class="wrap" style="padding:32px 32px 24px;">

    <span class="tag"><?php esc_html_e( 'Archive', 'student-hope' ); ?></span>

    <h1 class="sf" style="font-size:56px;line-height:1.04;margin:18px 0 12px;font-weight:700;max-width:860px;">
        <?php the_archive_title(); ?>
    </h1>

    <?php the_archive_description( '<div class="shf-archive-desc" style="max-width:620px;line-height:1.7;">', '</div>' ); ?>

</section>

<section class="wrap" style="padding:0 32px 80px;">

    <?php if ( have_posts() ) : ?>

        <div class="shf-archive-grid g4" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;margin-top:32px;">

            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article <?php post_class( 'pol' ); ?> style="padding:12px;background:#fff;">

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="ph" style="padding:0;overflow:hidden;height:170px;margin-bottom:14px;">
                            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                <?php the_post_thumbnail( 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <h2 class="sf" style="font-size:20px;margin:0 0 8px;line-height:1.3;">
                        <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <p style="font-size:14px;line-height:1.6;margin:0 0 12px;color:#5a4f6a;">
                        <?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
                    </p>

                    <small style="font-weight:700;">
                        <?php echo esc_html( get_the_date() ); ?>
                    </small>

                </article>
            <?php endwhile; ?>

        </div>

        <div style="margin-top:40px;">
            <?php the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '← Previous', 'student-hope' ),
                'next_text' => __( 'Next →', 'student-hope' ),
            ) ); ?>
        </div>

    <?php else : ?>

        <p style="font-size:18px;padding:32px 0;">
            <?php esc_html_e( 'No posts found.', 'student-hope' ); ?>
        </p>

    <?php endif; ?>

</section>

<?php
get_footer();