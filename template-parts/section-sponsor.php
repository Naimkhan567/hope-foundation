<?php
/**
 * Homepage "Pick a class. Change a life." class picker.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<section id="sponsor" class="wrap" style="padding:88px 32px 40px;text-align:center;">
    <span class="tag"><?php esc_html_e( 'Sponsorship registration', 'student-hope' ); ?></span>
    <h2><?php esc_html_e( 'Pick a class. Change a life.', 'student-hope' ); ?></h2>
    <p style="max-width:520px;margin:0 auto 36px;line-height:1.6;">
        <?php esc_html_e( 'Choose a class (1–10) and help a deserving student continue their education journey.', 'student-hope' ); ?>
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:18px;justify-content:center;">
        <?php
        for ( $i = 1; $i <= 10; $i++ ) :
            $is_highlight = ( $i === 10 );
            $bg = $is_highlight ? '#ffb703' : '#fff6e8';
            $url = add_query_arg( 'class', $i, home_url( '/register/' ) );
        ?>
            <a href="<?php echo esc_url( $url ); ?>"
               class="num sf"
               style="width:84px;height:84px;border-radius:50%;border:1.5px solid #7a6a8f;background:<?php echo esc_attr( $bg ); ?>;display:flex;flex-direction:column;align-items:center;justify-content:center;font-weight:700;font-size:30px;line-height:1;box-shadow:var(--shadow-card);text-decoration:none;color:#2a1f3d;transition:transform .2s ease;"
               onmouseover="this.style.transform='translateY(-4px)'"
               onmouseout="this.style.transform=''">
                <small style="font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">
                    <?php esc_html_e( 'Class', 'student-hope' ); ?>
                </small>
                <?php echo esc_html( $i ); ?>
            </a>
        <?php endfor; ?>
    </div>

    <div style="margin-top:34px;">
        <a class="btn i" href="<?php echo esc_url( home_url( '/register/' ) ); ?>">
            <?php esc_html_e( 'Start registration', 'student-hope' ); ?>
        </a>
    </div>
</section>