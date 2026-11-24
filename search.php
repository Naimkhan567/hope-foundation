<?php
/**
 * Search results template.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$shf_query = get_search_query();
?>

<section class="wrap" style="padding:32px 32px 24px;">

    <span class="tag"><?php esc_html_e( 'Search results', 'student-hope' ); ?></span>

    <h1 class="sf" style="font-size:52px;line-height:1.04;margin:18px 0 12px;font-weight:700;max-width:860px;">
        <?php
        if ( $shf_query ) {
            printf(
                /* translators: %s: search query */
                esc_html__( 'Results for “%s”', 'student-hope' ),
                esc_html( $shf_query )
            );
        } else {
            esc_html_e( 'Search', 'student-hope' );
        }
        ?>
    </h1>

    <form role="search" method="get" class="shf-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin-top:24px;max-width:520px;">
        <label for="shf-search-field" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'student-hope' ); ?></label>
        <input type="search" id="shf-search-field" class="in" name="s" value="<?php echo esc_attr( $shf_query ); ?>" placeholder="<?php esc_attr_e( 'Search stories, jobs, pages…', 'student-hope' ); ?>" style="min-height:52px;">
        <button class="btn m" type="submit" style="margin-top:12px;">
            <?php esc_html_e( 'Search', 'student-hope' ); ?>
        </button>
    </form>

</section>

<section class="wrap" style="padding:0 32px 80px;">

    <?php if ( have_posts() ) : ?>

        <p style="margin:24px 0 0;font-weight:700;">
            <?php
            printf(
                /* translators: %d: number of results */
                esc_html( _n( '%d result found', '%d results found', (int) $GLOBALS['wp_query']->found_posts, 'student-hope' ) ),
                (int) $GLOBALS['wp_query']->found_posts
            );
            ?>
        </p>

        <div class="shf-archive-grid g4" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;margin-top:24px;">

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
                        <?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? '' ); ?>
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

        <div class="tile" style="background:#fff;margin-top:32px;padding:32px;">
            <p style="font-size:18px;margin:0 0 12px;">
                <?php esc_html_e( 'Nothing matched your search. Try a different keyword.', 'student-hope' ); ?>
            </p>
            <a class="btn m" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php esc_html_e( 'Back to home', 'student-hope' ); ?>
            </a>
        </div>

    <?php endif; ?>

</section>

<?php
get_footer();