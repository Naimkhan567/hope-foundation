<?php
/**
 * Footer template — closes .pg wrapper, prints dark footer + dock nav.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$shf_org   = get_theme_mod( 'shf_org_name', get_bloginfo( 'name' ) );
$shf_email = get_theme_mod( 'shf_email', get_option( 'admin_email' ) );
$shf_phone = get_theme_mod( 'shf_phone', '' );
$shf_addr  = get_theme_mod( 'shf_address', '' );
$shf_reg   = get_theme_mod( 'shf_reg_no', '' );
$shf_fb    = get_theme_mod( 'shf_facebook', '' );
$shf_yt    = get_theme_mod( 'shf_youtube', '' );
$shf_li    = get_theme_mod( 'shf_linkedin', '' );
?>

    </main><!-- #main -->

    <footer class="shf-footer">
        <div class="wrap">

            <div class="shf-footer-grid">

                <!-- Column 1: Brand -->
                <div>
                    <b class="sf" style="color:#fff6e8;font-size:20px;display:block;">
                        <?php echo esc_html( $shf_org ); ?>
                    </b>
                    <p style="margin:8px 0 0;line-height:1.6;">
                        <?php esc_html_e( 'Educate · Empower · Elevate', 'student-hope' ); ?>
                    </p>
                    <p style="margin:12px 0 0;line-height:1.6;">
                        <?php
                        echo esc_html(
                            sprintf(
                                /* translators: %s: registration number */
                                __( 'Registered non-profit %s · Secure payments · Annual reports published', 'student-hope' ),
                                $shf_reg ?: '[REG. NO.]'
                            )
                        );
                        ?>
                    </p>
                </div>

                <!-- Column 2: Quick links -->
                <div>
                    <b class="sf" style="color:#ffb703;font-size:16px;display:block;margin-bottom:8px;">
                        <?php esc_html_e( 'Quick links', 'student-hope' ); ?>
                    </b>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Home', 'student-hope' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'About', 'student-hope' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/stories/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Stories', 'student-hope' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/reports/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Annual reports', 'student-hope' ); ?></a>
                </div>

                <!-- Column 3: Get involved -->
                <div>
                    <b class="sf" style="color:#ffb703;font-size:16px;display:block;margin-bottom:8px;">
                        <?php esc_html_e( 'Get involved', 'student-hope' ); ?>
                    </b>
                    <a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Donate', 'student-hope' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/register/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Sponsor a student', 'student-hope' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/career/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Volunteer & careers', 'student-hope' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="shf-footer-link"><?php esc_html_e( 'Contact', 'student-hope' ); ?></a>
                </div>

                <!-- Column 4: Contact -->
                <div>
                    <b class="sf" style="color:#ffb703;font-size:16px;display:block;margin-bottom:8px;">
                        <?php esc_html_e( 'Contact', 'student-hope' ); ?>
                    </b>
                    <p style="margin:0;line-height:1.8;">
                        <?php echo esc_html( $shf_email ); ?><br>
                        <?php echo esc_html( $shf_phone ?: '[PHONE NUMBER]' ); ?><br>
                        <?php echo esc_html( $shf_addr ?: '[OFFICE ADDRESS], Dhaka' ); ?>
                    </p>
                    <p style="margin:12px 0 0;display:flex;gap:8px;flex-wrap:wrap;">
                        <?php if ( $shf_fb ) : ?>
                            <a class="shf-social" href="<?php echo esc_url( $shf_fb ); ?>" rel="noopener noreferrer" target="_blank">Facebook</a>
                        <?php endif; ?>
                        <?php if ( $shf_yt ) : ?>
                            <a class="shf-social" href="<?php echo esc_url( $shf_yt ); ?>" rel="noopener noreferrer" target="_blank">YouTube</a>
                        <?php endif; ?>
                        <?php if ( $shf_li ) : ?>
                            <a class="shf-social" href="<?php echo esc_url( $shf_li ); ?>" rel="noopener noreferrer" target="_blank">LinkedIn</a>
                        <?php endif; ?>
                    </p>
                </div>

            </div>

            <div class="shf-footer-bottom">
                <span>
                    <?php
                    echo esc_html(
                        sprintf(
                            /* translators: %d: current year */
                            __( '© %d Student Hope Foundation. All rights reserved.', 'student-hope' ),
                            (int) current_time( 'Y' )
                        )
                    );
                    ?>
                </span>
                <span>
                    <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" class="shf-footer-inline"><?php esc_html_e( 'Privacy Policy', 'student-hope' ); ?></a>
                    · <a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>" class="shf-footer-inline"><?php esc_html_e( 'Terms & Conditions', 'student-hope' ); ?></a>
                    · <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="shf-footer-inline"><?php esc_html_e( 'Contact', 'student-hope' ); ?></a>
                </span>
            </div>

        </div>
    </footer>

    <?php
    if ( file_exists( SHF_DIR . '/template-parts/nav-dock.php' ) ) {
        get_template_part( 'template-parts/nav-dock' );
    }
    ?>

</div><!-- .pg -->

<?php wp_footer(); ?>
</body>
</html>