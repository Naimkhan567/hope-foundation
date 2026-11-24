<?php
/**
 * Header template — opening <html>, <head>, site chrome.
 *
 * Shared by every page. Outputs the logo, primary navigation,
 * language switcher and opens the `.pg` wrapper that every
 * template closes in footer.php.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="shf-skip screen-reader-text" href="#main">
    <?php esc_html_e( 'Skip to content', 'student-hope' ); ?>
</a>

<div class="pg" id="top">

    <header class="shf-header wrap" style="display:flex;align-items:center;justify-content:space-between;height:84px;">

        <div style="display:flex;align-items:center;gap:12px;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;align-items:center;gap:12px;text-decoration:none;" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">

                <span class="sf" style="width:44px;height:44px;background:#ffb703;border:1px solid rgba(42,31,61,.2);border-radius:50% 50% 50% 8px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:22px;" aria-hidden="true">H</span>

                <span class="sf" style="font-weight:700;font-size:20px;line-height:1;color:#2a1f3d;">
                    <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Student Hope' ); ?>
                    <span style="display:block;font-family:'Plus Jakarta Sans','Noto Sans Bengali',sans-serif;font-size:10px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;margin-top:4px;">
                        <?php esc_html_e( 'Educate · Empower · Elevate', 'student-hope' ); ?>
                    </span>
                </span>

            </a>
        </div>

        <nav class="topnav" aria-label="<?php esc_attr_e( 'Main navigation', 'student-hope' ); ?>">

            <?php
            if ( has_nav_menu( 'primary' ) ) {

                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'shf-nav-list',
                    'menu_id'        => 'shf-primary-menu',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ) );

            } else {

                /**
                 * Fallback menu — used before the admin has assigned a menu
                 * to the "primary" location. Mirrors the design's nav.
                 */
                $shf_fallback_links = array(
                    ''         => __( 'Home', 'student-hope' ),
                    'about'    => __( 'About', 'student-hope' ),
                    'stories'  => __( 'Stories', 'student-hope' ),
                    'register' => __( 'Sponsor', 'student-hope' ),
                    'career'   => __( 'Career', 'student-hope' ),
                    'contact'  => __( 'Contact', 'student-hope' ),
                );

                echo '<ul class="shf-nav-list">';
                foreach ( $shf_fallback_links as $shf_slug => $shf_label ) {
                    $shf_url  = $shf_slug ? home_url( '/' . $shf_slug . '/' ) : home_url( '/' );
                    $shf_curr = shf_is_current_page( $shf_slug );
                    printf(
                        '<li><a href="%1$s"%2$s>%3$s</a></li>',
                        esc_url( $shf_url ),
                        $shf_curr ? ' aria-current="page"' : '',
                        esc_html( $shf_label )
                    );
                }
                echo '</ul>';
            }
            ?>

            <a class="btn m shf-nav-donate" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">
                <?php esc_html_e( 'Donate', 'student-hope' ); ?>
            </a>

        </nav>

        <?php
        if ( file_exists( SHF_DIR . '/template-parts/language-switcher.php' ) ) {
            get_template_part( 'template-parts/language-switcher' );
        }
        ?>

    </header>

    <main id="main" class="shf-main">