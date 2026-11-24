<?php
/**
 * Career page — jobs + volunteer mentor + application form.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$shf_jobs = new WP_Query( array(
    'post_type'      => 'job',
    'posts_per_page' => 20,
    'post_status'    => 'publish',
    'meta_query'     => array(
        'relation' => 'OR',
        array( 'key' => 'is_open', 'value' => '1', 'compare' => '=' ),
        array( 'key' => 'is_open', 'compare' => 'NOT EXISTS' ),
    ),
) );
?>

<section class="wrap two" style="display:grid;grid-template-columns:1.2fr 1fr;gap:48px;align-items:center;padding:20px 32px 72px;">
    <div>
        <span class="tag"><?php esc_html_e( 'Career', 'student-hope' ); ?></span>
        <h1 class="sf" style="font-size:62px;line-height:1.02;margin:18px 0;font-weight:700;">
            <?php
            printf(
                wp_kses_post( __( 'Build a career that %s', 'student-hope' ) ),
                '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'builds futures.', 'student-hope' ) . '</em>'
            );
            ?>
        </h1>
        <p style="font-size:18px;line-height:1.6;max-width:540px;margin:0 0 26px;">
            <?php esc_html_e( 'Explore career opportunities and mentorship with a team working to keep every child in school.', 'student-hope' ); ?>
        </p>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
            <a class="btn m" href="#roles"><?php esc_html_e( 'See open roles', 'student-hope' ); ?></a>
            <a class="btn" href="#apply" style="background:#fff;"><?php esc_html_e( 'Apply now', 'student-hope' ); ?></a>
        </div>
    </div>
    <div class="ph" style="padding:0;overflow:hidden;height:380px;border:1px solid rgba(42,31,61,.2);border-radius:200px 200px 28px 28px;box-shadow:var(--shadow-card);background:url('<?php echo esc_url( SHF_URI . '/assets/img/students-group.svg' ); ?>') center/cover no-repeat #c9efe3;"></div>
</section>

<section style="background:#ffe9b8;padding:80px 0;">
    <div class="wrap">
        <span class="tag"><?php esc_html_e( 'Why join us', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Work that matters.', 'student-hope' ); ?></h2>
        <div class="g3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:30px;">
            <div class="tile" style="background:#fff;">
                <div class="sf" style="font-size:44px;font-weight:700;">01</div>
                <b style="font-size:21px;"><?php esc_html_e( 'Real impact', 'student-hope' ); ?></b>
                <p style="line-height:1.6;margin:8px 0 0;"><?php esc_html_e( 'Your work helps students stay in school and dream bigger.', 'student-hope' ); ?></p>
            </div>
            <div class="tile" style="background:#c9efe3;">
                <div class="sf" style="font-size:44px;font-weight:700;">02</div>
                <b style="font-size:21px;"><?php esc_html_e( 'Mentorship', 'student-hope' ); ?></b>
                <p style="line-height:1.6;margin:8px 0 0;"><?php esc_html_e( 'Learn alongside experienced people who share their skills.', 'student-hope' ); ?></p>
            </div>
            <div class="tile" style="background:#d2431f;color:#fff;">
                <div class="sf" style="font-size:44px;font-weight:700;">03</div>
                <b style="font-size:21px;"><?php esc_html_e( 'Transparent culture', 'student-hope' ); ?></b>
                <p style="line-height:1.6;margin:8px 0 0;"><?php esc_html_e( 'We value compassion, openness and long-term impact.', 'student-hope' ); ?></p>
            </div>
        </div>
    </div>
</section>

<section id="roles" class="wrap two" style="display:grid;grid-template-columns:1fr 1.4fr;gap:56px;padding:88px 32px 56px;">
    <div>
        <span class="tag"><?php esc_html_e( 'Open roles', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Find your place.', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;"><?php esc_html_e( 'We are always looking for people who believe in our mission. If you do not see a role that fits, apply as a volunteer mentor below.', 'student-hope' ); ?></p>
    </div>
    <div>
        <?php if ( $shf_jobs->have_posts() ) : ?>
            <?php while ( $shf_jobs->have_posts() ) : $shf_jobs->the_post();
                $shf_type = function_exists( 'get_field' ) ? get_field( 'type' ) : '';
                $shf_loc  = function_exists( 'get_field' ) ? get_field( 'location' ) : '';
            ?>
                <div class="tile" style="background:#fff;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
                    <div>
                        <b class="sf" style="font-size:22px;"><?php the_title(); ?></b><br>
                        <small>
                            <?php echo esc_html( $shf_type ?: 'Full-time' ); ?>
                            <?php if ( $shf_loc ) echo ' · ' . esc_html( $shf_loc ); ?>
                        </small>
                    </div>
                    <a class="btn m" href="#apply"><?php esc_html_e( 'Apply', 'student-hope' ); ?></a>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="tile" style="background:#fff;margin-bottom:18px;">
                <b class="sf" style="font-size:22px;"><?php esc_html_e( 'No open roles right now', 'student-hope' ); ?></b>
                <p style="margin:8px 0 0;line-height:1.6;"><?php esc_html_e( 'Follow us on social media or apply as a volunteer mentor below — we will reach out when something opens.', 'student-hope' ); ?></p>
            </div>
        <?php endif; ?>

        <div class="tile" style="background:#2a1f3d;color:#fff6e8;">
            <b class="sf" style="font-size:22px;color:#ffb703;"><?php esc_html_e( 'Volunteer mentor', 'student-hope' ); ?></b>
            <p style="line-height:1.6;margin:6px 0 14px;"><?php esc_html_e( 'Share your time and skills with students, even without a full-time role.', 'student-hope' ); ?></p>
            <a class="btn m" href="#apply" style="border-color:#fff6e8;"><?php esc_html_e( 'Offer to mentor', 'student-hope' ); ?></a>
        </div>
    </div>
</section>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1fr;gap:56px;padding:32px 32px 88px;">
    <div>
        <span class="tag"><?php esc_html_e( 'How hiring works', 'student-hope' ); ?></span>
        <h2><?php esc_html_e( 'Simple, fair steps.', 'student-hope' ); ?></h2>
    </div>
    <div class="tl">
        <div><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Apply', 'student-hope' ); ?></b><br><?php esc_html_e( 'Send your details and CV using the form below.', 'student-hope' ); ?></div>
        <div><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Conversation', 'student-hope' ); ?></b><br><?php esc_html_e( 'We talk about your experience and motivation.', 'student-hope' ); ?></div>
        <div><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Meet the team', 'student-hope' ); ?></b><br><?php esc_html_e( 'You meet the people you’d work with.', 'student-hope' ); ?></div>
        <div style="margin:0;"><b class="sf" style="font-size:22px;"><?php esc_html_e( 'Offer', 'student-hope' ); ?></b><br><?php esc_html_e( 'We confirm the role and welcome you aboard.', 'student-hope' ); ?></div>
    </div>
</section>

<section id="apply" class="wrap" style="padding:0 32px 88px;">
    <form id="shf-career-form" onsubmit="return false;" enctype="multipart/form-data" style="background:#fff;border:1px solid rgba(42,31,61,.2);border-radius:32px;box-shadow:var(--shadow-card);padding:40px;max-width:820px;margin:0 auto;">
        <h2 style="margin-top:0;"><?php esc_html_e( 'Apply now', 'student-hope' ); ?></h2>
        <div class="shf-alert" id="shf-career-error" style="display:none;background:#fdecea;border:1px solid #b3261e;color:#b3261e;border-radius:12px;padding:12px 16px;margin-bottom:20px;font-weight:700;"></div>

        <div class="row" style="margin-bottom:16px;">
            <label class="f"><?php esc_html_e( 'Full name', 'student-hope' ); ?><input class="in" type="text" name="name" required></label>
            <label class="f"><?php esc_html_e( 'Email', 'student-hope' ); ?><input class="in" type="email" name="email" required></label>
        </div>
        <div class="row" style="margin-bottom:16px;">
            <label class="f"><?php esc_html_e( 'Phone', 'student-hope' ); ?><input class="in" type="tel" name="phone"></label>
            <label class="f"><?php esc_html_e( 'Role', 'student-hope' ); ?>
                <select class="in" name="role" required>
                    <option value=""><?php esc_html_e( 'Select a role', 'student-hope' ); ?></option>
                    <?php while ( $shf_jobs->have_posts() ) : $shf_jobs->the_post(); ?>
                        <option value="<?php echo esc_attr( get_the_title() ); ?>"><?php the_title(); ?></option>
                    <?php endwhile; wp_reset_postdata(); ?>
                    <option value="Volunteer mentor"><?php esc_html_e( 'Volunteer mentor', 'student-hope' ); ?></option>
                </select>
            </label>
        </div>
        <label class="f" style="margin-bottom:16px;"><?php esc_html_e( 'CV / resume', 'student-hope' ); ?>
            <input class="in" type="file" name="cv" style="padding-top:12px;">
        </label>
        <label class="f" style="margin-bottom:24px;"><?php esc_html_e( 'Why do you want to join us?', 'student-hope' ); ?>
            <textarea class="in" name="motivation" rows="5"></textarea>
        </label>
        <button class="btn m" type="submit" id="shf-career-submit"><?php esc_html_e( 'Submit application', 'student-hope' ); ?></button>
    </form>
</section>

<script>
(function() {
    var form = document.getElementById('shf-career-form');
    if (!form) return;
    var errBox = document.getElementById('shf-career-error');
    var submit = document.getElementById('shf-career-submit');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errBox.style.display = 'none';
        submit.disabled = true;
        submit.textContent = 'Submitting…';

        fetch((window.SHF && SHF.restUrl ? SHF.restUrl : '/wp-json/shf/v1/') + 'job-apply', {
            method: 'POST',
            headers: { 'X-WP-Nonce': (window.SHF && SHF.nonce) || '' },
            body: new FormData(form)
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.ok && data.redirect) {
                window.location.href = data.redirect;
            } else {
                errBox.textContent = (data && data.message) ? data.message : 'Could not submit. Please try again.';
                errBox.style.display = 'block';
                submit.disabled = false;
                submit.textContent = 'Submit application';
            }
        })
        .catch(function() {
            errBox.textContent = 'Network error. Please try again.';
            errBox.style.display = 'block';
            submit.disabled = false;
            submit.textContent = 'Submit application';
        });
    });
})();
</script>

<?php get_footer(); ?>