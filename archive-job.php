<?php
/**
 * Job archive — listing of all open roles.
 *
 * Auto-used when visiting /careers/. Filter chips toggle the grid
 * client-side via assets/js/filter.js (Batch 8), driven by data-type
 * attributes on each card.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Filter out closed jobs from the main loop on the front end.
add_filter( 'pre_get_posts', function ( $q ) {
    if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( 'job' ) ) {
        return;
    }
    $q->set( 'meta_query', array(
        'relation' => 'OR',
        array( 'key' => 'is_open', 'value' => '1', 'compare' => '=' ),
        array( 'key' => 'is_open', 'compare' => 'NOT EXISTS' ),
    ) );
} );

get_header();

// Fetch distinct job types (for filter chips) once.
$shf_types = array( 'full-time', 'part-time', 'volunteer' );
$shf_type_labels = array(
    'full-time' => __( 'Full-time', 'student-hope' ),
    'part-time' => __( 'Part-time', 'student-hope' ),
    'volunteer' => __( 'Volunteer', 'student-hope' ),
);
?>

<section class="wrap" style="padding:32px 32px 24px;">
    <span class="tag"><?php esc_html_e( 'Career', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:64px;line-height:1.02;margin:18px 0 14px;font-weight:700;max-width:860px;">
        <?php
        printf(
            wp_kses_post( __( 'Build a career that %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'builds futures.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;line-height:1.6;max-width:600px;margin:0;">
        <?php esc_html_e( 'Open roles and volunteer mentorship with a team working to keep every child in school.', 'student-hope' ); ?>
    </p>
</section>

<section class="wrap" style="padding:0 32px 80px;">

    <?php if ( have_posts() ) : ?>

        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:24px;">
            <h2 class="sf" style="font-size:32px;margin:0;">
                <?php esc_html_e( 'Open roles', 'student-hope' ); ?>
            </h2>

            <div class="chips" role="radiogroup" aria-label="<?php esc_attr_e( 'Filter by job type', 'student-hope' ); ?>">
                <input type="radio" name="job-filter" id="shf-job-all" value="all" checked>
                <label for="shf-job-all"><?php esc_html_e( 'All roles', 'student-hope' ); ?></label>

                <?php foreach ( $shf_types as $shf_t ) : ?>
                    <input type="radio" name="job-filter" id="shf-job-<?php echo esc_attr( $shf_t ); ?>" value="<?php echo esc_attr( $shf_t ); ?>">
                    <label for="shf-job-<?php echo esc_attr( $shf_t ); ?>"><?php echo esc_html( $shf_type_labels[ $shf_t ] ); ?></label>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="shf-job-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">

            <?php while ( have_posts() ) : the_post();
                $shf_j_type = function_exists( 'get_field' ) ? get_field( 'type' ) : 'full-time';
                $shf_j_loc  = function_exists( 'get_field' ) ? get_field( 'location' ) : '';
                $shf_j_type = $shf_j_type ? sanitize_title( $shf_j_type ) : 'full-time';
            ?>
                <article class="tile" data-type="<?php echo esc_attr( $shf_j_type ); ?>" style="background:#fff;">
                    <h3 class="sf" style="font-size:22px;margin:0 0 8px;">
                        <a href="<?php the_permalink(); ?>" style="color:#2a1f3d;text-decoration:none;">
                            <?php the_title(); ?>
                        </a>
                    </h3>
                    <p style="margin:0 0 16px;font-size:14px;color:#5a4f6a;">
                        <?php
                        echo esc_html( $shf_type_labels[ $shf_j_type ] ?? $shf_j_type );
                        if ( $shf_j_loc ) echo ' · ' . esc_html( $shf_j_loc );
                        ?>
                    </p>
                    <a class="btn m" href="<?php the_permalink(); ?>" style="min-height:44px;">
                        <?php esc_html_e( 'View role', 'student-hope' ); ?>
                    </a>
                </article>
            <?php endwhile; ?>

        </div>

        <div style="margin-top:40px;text-align:center;">
            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '← Previous', 'student-hope' ),
                'next_text' => __( 'Next →', 'student-hope' ),
            ) );
            ?>
        </div>

    <?php else : ?>

        <div class="tile" style="background:#fff;padding:32px;">
            <h2 class="sf" style="font-size:24px;margin:0 0 12px;">
                <?php esc_html_e( 'No open roles right now', 'student-hope' ); ?>
            </h2>
            <p style="margin:0 0 18px;line-height:1.7;">
                <?php esc_html_e( 'We are not hiring at the moment, but we are always looking for volunteer mentors.', 'student-hope' ); ?>
            </p>
            <a class="btn m" href="<?php echo esc_url( home_url( '/career/#apply' ) ); ?>">
                <?php esc_html_e( 'Offer to mentor', 'student-hope' ); ?>
            </a>
        </div>

    <?php endif; ?>

</section>

<section style="background:radial-gradient(1100px 420px at 88% -25%,#5b3f8a 0%,#2a1f3d 62%);color:#fff6e8;padding:64px 0;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;">
        <div>
            <div class="sf" style="font-size:38px;font-weight:700;line-height:1.1;">
                <?php
                printf(
                    wp_kses_post( __( 'Work that %s', 'student-hope' ) ),
                    '<em style="color:#ffb703;font-style:normal;">' . esc_html__( 'matters.', 'student-hope' ) . '</em>'
                );
                ?>
            </div>
            <p style="margin:10px 0 0;"><?php esc_html_e( 'Join a team that helps students stay in school.', 'student-hope' ); ?></p>
        </div>
        <a class="btn m" href="<?php echo esc_url( home_url( '/career/#apply' ) ); ?>" style="border-color:#fff6e8;">
            <?php esc_html_e( 'Apply now', 'student-hope' ); ?>
        </a>
    </div>
</section>

<script>
// Inline filter: show/hide job cards by data-type.
// Works without filter.js so the archive is functional immediately.
(function() {
    var inputs = document.querySelectorAll('input[name="job-filter"]');
    var grid = document.getElementById('shf-job-grid');
    if (!inputs.length || !grid) return;
    var cards = grid.querySelectorAll('[data-type]');

    function apply(val) {
        cards.forEach(function(card) {
            var show = (val === 'all') || (card.getAttribute('data-type') === val);
            card.style.display = show ? '' : 'none';
        });
    }

    inputs.forEach(function(input) {
        input.addEventListener('change', function() {
            if (input.checked) apply(input.value);
        });
    });
})();
</script>

<?php get_footer(); ?>