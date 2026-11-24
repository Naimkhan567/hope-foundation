<?php
/**
 * Single post template — blog posts, generic content.
 *
 * Custom post types (story, job) ship dedicated templates
 * (single-story.php, single-job.php) and never reach this file.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    ?>

    <article <?php post_class( 'shf-single' ); ?>>

        <header class="wrap" style="padding:32px 32px 24px;">

            <span class="tag">
                <?php
                $shf_cats = get_the_category();
                if ( ! empty( $shf_cats ) ) {
                    echo esc_html( $shf_cats[0]->name );
                } else {
                    esc_html_e( 'Story', 'student-hope' );
                }
                ?>
            </span>

            <h1 class="sf" style="font-size:56px;line-height:1.04;margin:18px 0 14px;font-weight:700;max-width:860px;">
                <?php the_title(); ?>
            </h1>

            <p style="margin:0;color:#7a6a8f;font-size:14px;font-weight:700;">
                <?php
                echo esc_html(
                    sprintf(
                        /* translators: 1: post date, 2: post author */
                        __( '%1$s · by %2$s', 'student-hope' ),
                        get_the_date(),
                        get_the_author()
                    )
                );
                ?>
            </p>

        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="wrap" style="padding:0 32px 32px;">
                <div class="pol" style="padding:12px;">
                    <?php the_post_thumbnail( 'story-hero', array( 'style' => 'width:100%;height:auto;border-radius:6px;display:block;' ) ); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="wrap" style="padding:0 32px 64px;">
            <div class="shf-single-body entry-content" style="max-width:760px;line-height:1.8;font-size:17px;">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'student-hope' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </div>

        <footer class="wrap" style="padding:0 32px 64px;max-width:760px;">

            <?php if ( has_tag() ) : ?>
                <p style="margin:0 0 24px;font-size:14px;">
                    <?php the_tags( '<span class="tag">', '</span> <span class="tag">', '</span>' ); ?>
                </p>
            <?php endif; ?>

            <nav class="shf-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'student-hope' ); ?>">
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                    <div><?php previous_post_link( '%link', '← %title' ); ?></div>
                    <div style="text-align:right;"><?php next_post_link( '%link', '%title →' ); ?></div>
                </div>
            </nav>

        </footer>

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