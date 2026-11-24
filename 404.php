<?php
/**
 * 404 — Not found.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<section class="wrap" style="padding:80px 32px 120px;text-align:center;">

    <div style="width:84px;height:84px;margin:0 auto 24px;border-radius:50%;background:#ffb703;border:1px solid rgba(42,31,61,.2);box-shadow:var(--shadow-card);display:flex;align-items:center;justify-content:center;">
        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:40px;height:40px;fill:none;stroke:#2a1f3d;stroke-width:3;stroke-linecap:round;stroke-linejoin:round;">
            <path d="M12 9v4"></path>
            <path d="M12 17h.01"></path>
            <circle cx="12" cy="12" r="10"></circle>
        </svg>
    </div>

    <span class="tag"><?php esc_html_e( '404', 'student-hope' ); ?></span>

    <h1 class="sf" style="font-size:64px;line-height:1.05;margin:18px auto 14px;font-weight:700;max-width:760px;">
        <?php
        printf(
            /* translators: %s: em-highlighted phrase */
            wp_kses_post( __( 'Page not %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'found.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>

    <p style="font-size:18px;line-height:1.6;max-width:560px;margin:0 auto 32px;">
        <?php esc_html_e( 'The page you are looking for may have moved, been renamed, or never existed. Try heading back home.', 'student-hope' ); ?>
    </p>

    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a class="btn i" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php esc_html_e( 'Back to home', 'student-hope' ); ?>
        </a>
        <a class="btn m" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">
            <?php esc_html_e( 'Donate now', 'student-hope' ); ?>
        </a>
    </div>

    <div style="margin-top:64px;max-width:520px;margin-left:auto;margin-right:auto;">
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <label for="shf-404-search" class="screen-reader-text"><?php esc_html_e( 'Search:', 'student-hope' ); ?></label>
            <input type="search" id="shf-404-search" class="in" name="s" placeholder="<?php esc_attr_e( 'Or search the site…', 'student-hope' ); ?>" style="min-height:52px;text-align:center;">
        </form>
    </div>

</section>

<?php
get_footer();