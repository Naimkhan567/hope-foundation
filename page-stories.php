<?php
/**
 * Stories listing template.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

// Fetch the latest stories.
$shf_stories = new WP_Query( array(
    'post_type'      => 'story',
    'posts_per_page' => 12,
    'post_status'    => 'publish',
) );

// Fetch the most recent story as the featured item.
$shf_featured = null;
if ( $shf_stories->have_posts() ) {
    $shf_featured = $shf_stories->posts[0];
}
?>

<section class="wrap" style="padding:20px 32px 56px;">
    <span class="tag"><?php esc_html_e( 'Student stories', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:68px;line-height:1.02;margin:18px 0 14px;font-weight:700;max-width:860px;">
        <?php
        printf(
            wp_kses_post( __( 'Real dreams. %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'Real impact.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;line-height:1.6;max-width:600px;margin:0;">
        <?php esc_html_e( 'Behind every number is a child with a goal. Read how sponsorship keeps students in school and helps them dream bigger.', 'student-hope' ); ?>
    </p>
</section>

<?php if ( $shf_featured ) : ?>
<section class="wrap two" style="display:grid;grid-template-columns:1fr 1.1fr;gap:48px;align-items:center;padding:0 32px 88px;">
    <div class="pol" style="transform:none;">
        <div class="ph" style="padding:0;overflow:hidden;height:420px;background:#c9efe3;">
            <?php if ( has_post_thumbnail( $shf_featured ) ) : ?>
                <?php echo get_the_post_thumbnail( $shf_featured, 'story-hero', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
            <?php endif; ?>
        </div>
    </div>
    <div style="background:#2a1f3d;color:#fff6e8;border-radius:32px;padding:40px;box-shadow:var(--shadow-card);">
        <span class="tag" style="background:#ffb703;color:#2a1f3d;"><?php esc_html_e( 'Featured story', 'student-hope' ); ?></span>
        <?php
        $shf_quote = function_exists( 'get_field' ) ? get_field( 'quote', $shf_featured->ID ) : '';
        if ( $shf_quote ) :
        ?>
            <p class="q" style="font-family:'Bricolage Grotesque','Noto Sans Bengali',sans-serif;font-weight:600;font-size:32px;line-height:1.3;margin:20px 0;">
                “<?php echo esc_html( $shf_quote ); ?>”
            </p>
        <?php endif; ?>
        <p style="line-height:1.7;margin:0 0 18px;color:#e6e0d0;">
            <?php echo esc_html( wp_trim_words( wp_strip_all_tags( $shf_featured->post_content ), 45 ) ); ?>
        </p>
        <b>
            <?php
            $shf_name  = function_exists( 'get_field' ) ? get_field( 'display_name', $shf_featured->ID ) : $shf_featured->post_title;
            $shf_class = function_exists( 'get_field' ) ? get_field( 'display_class', $shf_featured->ID ) : '';
            echo esc_html( $shf_name );
            if ( $shf_class ) {
                echo ' · ' . esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_class ) );
            }
            ?>
        </b>
    </div>
</section>
<?php endif; ?>

<section style="background:#ffe9b8;padding:72px 0;">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;">
            <h2 style="margin:0;"><?php esc_html_e( 'More voices.', 'student-hope' ); ?></h2>
        </div>

        <?php if ( $shf_stories->have_posts() ) : ?>
            <div class="g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:26px;margin-top:40px;">
                <?php
                $shf_i = 0;
                while ( $shf_stories->have_posts() ) :
                    $shf_stories->the_post();
                    $shf_i++;
                    $shf_offset = ( $shf_i % 2 === 0 ) ? '16px' : '0px';
                    ?>
                    <article class="pol" style="transform:none;margin-top:<?php echo esc_attr( $shf_offset ); ?>;">
                        <div class="ph" style="padding:0;overflow:hidden;height:170px;margin-bottom:14px;background:#c9efe3;">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'story-card', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                            <?php endif; ?>
                        </div>
                        <?php
                        $shf_quote_i = function_exists( 'get_field' ) ? get_field( 'quote' ) : '';
                        if ( $shf_quote_i ) :
                        ?>
                            <p class="q" style="font-family:'Bricolage Grotesque','Noto Sans Bengali',sans-serif;font-weight:600;line-height:1.3;margin:0 0 12px;font-size:18px;">
                                “<?php echo esc_html( $shf_quote_i ); ?>”
                            </p>
                        <?php endif; ?>
                        <small>
                            <b>
                                <?php
                                $shf_n = function_exists( 'get_field' ) ? get_field( 'display_name' ) : get_the_title();
                                $shf_c = function_exists( 'get_field' ) ? get_field( 'display_class' ) : '';
                                echo esc_html( $shf_n );
                                if ( $shf_c ) {
                                    echo ' · ' . esc_html( sprintf( __( 'Class %s', 'student-hope' ), $shf_c ) );
                                }
                                ?>
                            </b>
                        </small>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p style="margin-top:40px;font-size:18px;"><?php esc_html_e( 'No stories yet. Check back soon.', 'student-hope' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="wrap g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;padding:80px 32px;">
    <?php
    $shf_stats = array(
        array( 'num' => '25,000+', 'label' => __( 'Students supported', 'student-hope' ) ),
        array( 'num' => '200+',    'label' => __( 'Schools reached', 'student-hope' ) ),
        array( 'num' => '95%',     'label' => __( 'Continue their education', 'student-hope' ) ),
        array( 'num' => '$2.5M+',  'label' => __( 'Funds utilized', 'student-hope' ) ),
    );
    foreach ( $shf_stats as $shf_s ) :
        ?>
        <div>
            <div class="sf" style="font-size:44px;font-weight:700;"><?php echo esc_html( $shf_s['num'] ); ?></div>
            <span><?php echo esc_html( $shf_s['label'] ); ?></span>
        </div>
    <?php endforeach; ?>
</section>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:64px 0;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;">
        <div>
            <div class="sf" style="font-size:38px;font-weight:700;line-height:1.1;">
                <?php
                printf(
                    wp_kses_post( __( 'Help write the %s', 'student-hope' ) ),
                    '<em style="color:#ffb703;font-style:normal;">' . esc_html__( 'next story.', 'student-hope' ) . '</em>'
                );
                ?>
            </div>
            <p style="margin:10px 0 0;"><?php esc_html_e( 'Sponsor a student and keep a child in school.', 'student-hope' ); ?></p>
        </div>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
            <a class="btn m" href="<?php echo esc_url( home_url( '/register/' ) ); ?>" style="border-color:#fff6e8;"><?php esc_html_e( 'Sponsor a student', 'student-hope' ); ?></a>
            <a class="btn" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" style="color:#fff6e8;border-color:#fff6e8;"><?php esc_html_e( 'Donate', 'student-hope' ); ?></a>
        </div>
    </div>
</section>

<?php get_footer(); ?>