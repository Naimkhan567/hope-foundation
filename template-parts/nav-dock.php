<?php
/**
 * Bottom mobile dock — Home, Stories, Donate (gift), Sponsor, More.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$shf_current = '';

if ( is_front_page() )               $shf_current = 'home';
elseif ( is_page( 'stories' ) || is_post_type_archive( 'story' ) || is_singular( 'story' ) ) $shf_current = 'stories';
elseif ( is_page( 'donate' ) )       $shf_current = 'donate';
elseif ( is_page( 'register' ) )     $shf_current = 'register';
?>

<nav class="dock" aria-label="<?php esc_attr_e( 'Primary navigation', 'student-hope' ); ?>">

    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
       class="<?php echo $shf_current === 'home' ? 'on' : ''; ?>"
       <?php echo $shf_current === 'home' ? 'aria-current="page"' : ''; ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-8 9 8v10h-6v-6H9v6H3z"></path></svg>
        <span><?php esc_html_e( 'Home', 'student-hope' ); ?></span>
    </a>

    <a href="<?php echo esc_url( home_url( '/stories/' ) ); ?>"
       class="<?php echo $shf_current === 'stories' ? 'on' : ''; ?>"
       <?php echo $shf_current === 'stories' ? 'aria-current="page"' : ''; ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.5 7L4 20l1.2-4.5A8 8 0 1 1 21 12z"></path></svg>
        <span><?php esc_html_e( 'Stories', 'student-hope' ); ?></span>
    </a>

    <a class="gift" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>"
       <?php echo $shf_current === 'donate' ? 'aria-current="page"' : ''; ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"></path></svg>
        <span><?php esc_html_e( 'Donate', 'student-hope' ); ?></span>
    </a>

    <a href="<?php echo esc_url( home_url( '/register/' ) ); ?>"
       class="<?php echo $shf_current === 'register' ? 'on' : ''; ?>"
       <?php echo $shf_current === 'register' ? 'aria-current="page"' : ''; ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5z"></path><path d="M7 11v5c0 1.5 2.2 3 5 3s5-1.5 5-3v-5"></path></svg>
        <span><?php esc_html_e( 'Sponsor', 'student-hope' ); ?></span>
    </a>

    <input type="checkbox" class="moresw" id="shf-more" aria-label="<?php esc_attr_e( 'More pages', 'student-hope' ); ?>">
    <label for="shf-more" class="moreb">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="5" cy="12" r="1.6"></circle>
            <circle cx="12" cy="12" r="1.6"></circle>
            <circle cx="19" cy="12" r="1.6"></circle>
        </svg>
        <span><?php esc_html_e( 'More', 'student-hope' ); ?></span>
    </label>

    <div class="morep">
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'student-hope' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/career/' ) ); ?>"><?php esc_html_e( 'Career', 'student-hope' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'student-hope' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/reports/' ) ); ?>"><?php esc_html_e( 'Annual reports', 'student-hope' ); ?></a>
        <?php if ( is_user_logged_in() ) : ?>
            <a href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>"><?php esc_html_e( 'My dashboard', 'student-hope' ); ?></a>
        <?php endif; ?>
    </div>

</nav>