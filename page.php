<?php
/**
 * Generic page template.
 *
 * Used as a fallback when a page has no dedicated page-{slug}.php
 * or Template Name override.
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

    <section class="wrap shf-page-hero" style="padding:32px 32px 32px;">

        <span class="tag"><?php echo esc_html( get_the_title() ); ?></span>
        <h1 class="sf" style="font-size:60px;line-height:1.02;margin:18px 0 14px;font-weight:700;max-width:860px;">
            <?php the_title(); ?>
        </h1>

        <?php if ( has_excerpt() ) : ?>
            <p style="font-size:18px;line-height:1.6;max-width:620px;margin:0;">
                <?php echo esc_html( get_the_excerpt() ); ?>
            </p>
        <?php endif; ?>

    </section>

    <section class="wrap shf-page-body" style="padding:0 32px 80px;">
        <article <?php post_class( 'shf-page-content' ); ?> style="max-width:820px;">
            <div class="entry-content" style="line-height:1.75;font-size:16px;">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'student-hope' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </article>
    </section>

    <?php
    if ( comments_open() || get_comments_number() ) {
        echo '<section class="wrap" style="padding:0 32px 80px;max-width:820px;">';
        comments_template();
        echo '</section>';
    }
    ?>

<?php
endwhile;

get_footer();