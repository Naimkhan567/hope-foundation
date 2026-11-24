<?php
/**
 * Top navigation — extracted from header.php so it can be reused
 * (e.g. in mobile-only contexts).
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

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
        $shf_links = array(
            ''         => __( 'Home', 'student-hope' ),
            'about'    => __( 'About', 'student-hope' ),
            'stories'  => __( 'Stories', 'student-hope' ),
            'register' => __( 'Sponsor', 'student-hope' ),
            'career'   => __( 'Career', 'student-hope' ),
            'contact'  => __( 'Contact', 'student-hope' ),
        );
        echo '<ul class="shf-nav-list">';
        foreach ( $shf_links as $slug => $label ) {
            $url = $slug ? home_url( '/' . $slug . '/' ) : home_url( '/' );
            printf(
                '<li><a href="%1$s"%2$s>%3$s</a></li>',
                esc_url( $url ),
                shf_is_current_page( $slug ) ? ' aria-current="page"' : '',
                esc_html( $label )
            );
        }
        echo '</ul>';
    }
    ?>

    <a class="btn m shf-nav-donate" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">
        <?php esc_html_e( 'Donate', 'student-hope' ); ?>
    </a>
</nav>