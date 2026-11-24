<?php
/**
 * Comments template.
 *
 * Renders the comment list and the comment form. Only shown when
 * comments are enabled on a page or post.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// If the post is password protected, don't show comments.
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="shf-comments">

    <?php if ( have_comments() ) : ?>

        <h2 class="sf" style="font-size:32px;margin:0 0 24px;">
            <?php
            $shf_comment_count = get_comments_number();
            printf(
                /* translators: %s: comment count */
                esc_html( _n( '%s comment', '%s comments', $shf_comment_count, 'student-hope' ) ),
                esc_html( number_format_i18n( $shf_comment_count ) )
            );
            ?>
        </h2>

        <ol class="comment-list" style="list-style:none;padding:0;margin:0 0 48px;">

            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
                'callback'    => 'shf_render_comment',
            ) );
            ?>

        </ol>

        <?php
        the_comments_pagination( array(
            'prev_text' => __( '← Previous', 'student-hope' ),
            'next_text' => __( 'Next →', 'student-hope' ),
        ) );
        ?>

        <?php if ( ! comments_open() ) : ?>
            <p class="tile" style="background:#ffe9b8;padding:16px 20px;margin:0 0 32px;">
                <?php esc_html_e( 'Comments are closed.', 'student-hope' ); ?>
            </p>
        <?php endif; ?>

    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'          => __( 'Leave a comment', 'student-hope' ),
        'title_reply_before'   => '<h2 id="reply-title" class="sf" style="font-size:32px;margin:0 0 16px;">',
        'title_reply_after'    => '</h2>',
        'class_form'           => 'shf-comment-form',
        'comment_field'        => '<p class="comment-form-comment"><label class="f" for="comment">' . esc_html__( 'Comment', 'student-hope' ) . '</label><textarea id="comment" class="in" name="comment" rows="6" required></textarea></p>',
        'class_submit'         => 'btn m',
        'submit_button'        => '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" />',
        'label_submit'         => __( 'Post comment', 'student-hope' ),
        'fields'               => array(
            'author' => '<p class="comment-form-author"><label class="f" for="author">' . esc_html__( 'Name', 'student-hope' ) . ' <span class="required">*</span></label><input id="author" class="in" name="author" type="text" required></p>',
            'email'  => '<p class="comment-form-email"><label class="f" for="email">' . esc_html__( 'Email', 'student-hope' ) . ' <span class="required">*</span></label><input id="email" class="in" name="email" type="email" required></p>',
            'url'    => '<p class="comment-form-url"><label class="f" for="url">' . esc_html__( 'Website', 'student-hope' ) . '</label><input id="url" class="in" name="url" type="url"></p>',
        ),
    ) );
    ?>

</div><!-- #comments -->