<?php
/**
 * Contact page.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$shf_email   = get_theme_mod( 'shf_email', get_option( 'admin_email' ) );
$shf_phone   = get_theme_mod( 'shf_phone', '[PHONE NUMBER]' );
$shf_address = get_theme_mod( 'shf_address', '[OFFICE ADDRESS], Dhaka' );
$shf_hours   = get_theme_mod( 'shf_hours', 'Sun–Thu, 10:00–18:00' );
?>

<section class="wrap" style="padding:20px 32px 48px;">
    <span class="tag"><?php esc_html_e( 'Contact', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:66px;line-height:1.02;margin:18px 0 14px;font-weight:700;max-width:820px;">
        <?php
        printf(
            wp_kses_post( __( 'Let’s %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'talk.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;line-height:1.6;max-width:580px;margin:0;">
        <?php esc_html_e( 'Questions about sponsorship, volunteering, partnerships or our reports? Send us a message and we’ll get back to you.', 'student-hope' ); ?>
    </p>
</section>

<section class="wrap two" style="display:grid;grid-template-columns:1.4fr 1fr;gap:40px;align-items:start;padding:0 32px 80px;">

    <form id="shf-contact-form" onsubmit="return false;" style="background:#fff;border:1px solid rgba(42,31,61,.2);border-radius:32px;box-shadow:var(--shadow-card);padding:36px;">
        <h2 style="margin-top:0;font-size:32px;"><?php esc_html_e( 'Send a message', 'student-hope' ); ?></h2>
        <div class="shf-alert" id="shf-contact-error" style="display:none;background:#fdecea;border:1px solid #b3261e;color:#b3261e;border-radius:12px;padding:12px 16px;margin-bottom:20px;font-weight:700;"></div>

        <div class="row" style="margin-bottom:16px;">
            <label class="f"><?php esc_html_e( 'Full name', 'student-hope' ); ?><input class="in" type="text" name="name" required></label>
            <label class="f"><?php esc_html_e( 'Email', 'student-hope' ); ?><input class="in" type="email" name="email" required></label>
        </div>
        <div class="row" style="margin-bottom:16px;">
            <label class="f"><?php esc_html_e( 'Phone (optional)', 'student-hope' ); ?><input class="in" type="tel" name="phone"></label>
            <label class="f"><?php esc_html_e( 'Topic', 'student-hope' ); ?>
                <select class="in" name="topic">
                    <option value="Sponsorship"><?php esc_html_e( 'Sponsorship', 'student-hope' ); ?></option>
                    <option value="Donation"><?php esc_html_e( 'Donation', 'student-hope' ); ?></option>
                    <option value="Volunteering"><?php esc_html_e( 'Volunteering', 'student-hope' ); ?></option>
                    <option value="Partnership"><?php esc_html_e( 'Partnership', 'student-hope' ); ?></option>
                    <option value="Annual reports"><?php esc_html_e( 'Annual reports', 'student-hope' ); ?></option>
                    <option value="Other"><?php esc_html_e( 'Other', 'student-hope' ); ?></option>
                </select>
            </label>
        </div>
        <label class="f" style="margin-bottom:22px;"><?php esc_html_e( 'Message', 'student-hope' ); ?>
            <textarea class="in" name="message" rows="6" required placeholder="<?php esc_attr_e( 'How can we help?', 'student-hope' ); ?>"></textarea>
        </label>
        <button class="btn m" type="submit" id="shf-contact-submit"><?php esc_html_e( 'Send message', 'student-hope' ); ?></button>
    </form>

    <aside>
        <?php
        $shf_info = array(
            array( __( 'Email', 'student-hope' ),         $shf_email ),
            array( __( 'Phone', 'student-hope' ),         $shf_phone ),
            array( __( 'Address', 'student-hope' ),       $shf_address ),
            array( __( 'Office hours', 'student-hope' ),  $shf_hours ),
        );
        foreach ( $shf_info as $shf_item ) :
        ?>
            <div class="tile" style="background:#fff;margin-bottom:18px;padding:20px 24px;">
                <small style="font-weight:700;letter-spacing:.1em;text-transform:uppercase;"><?php echo esc_html( $shf_item[0] ); ?></small>
                <div class="sf" style="font-size:22px;font-weight:700;margin-top:4px;"><?php echo esc_html( $shf_item[1] ); ?></div>
            </div>
        <?php endforeach; ?>

        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a class="btn i" href="<?php echo esc_url( get_theme_mod( 'shf_facebook', '#' ) ); ?>" style="min-height:44px;" rel="noopener noreferrer" target="_blank">Facebook</a>
            <a class="btn i" href="<?php echo esc_url( get_theme_mod( 'shf_youtube', '#' ) ); ?>" style="min-height:44px;" rel="noopener noreferrer" target="_blank">YouTube</a>
            <a class="btn i" href="<?php echo esc_url( get_theme_mod( 'shf_linkedin', '#' ) ); ?>" style="min-height:44px;" rel="noopener noreferrer" target="_blank">LinkedIn</a>
        </div>
    </aside>

</section>

<section style="background:#ffe9b8;padding:64px 0;">
    <div class="wrap">
        <div class="ph" style="height:340px;border:1px solid rgba(42,31,61,.2);border-radius:32px;box-shadow:var(--shadow-card);background:#fff;display:flex;align-items:center;justify-content:center;color:#5a5340;font-size:13px;">
            <?php esc_html_e( 'Map — office location in Dhaka', 'student-hope' ); ?>
        </div>
    </div>
</section>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1.5fr;gap:56px;padding:88px 32px;">
    <div>
        <span class="tag">FAQs</span>
        <h2><?php esc_html_e( 'Quick answers.', 'student-hope' ); ?></h2>
        <p style="line-height:1.7;"><?php esc_html_e( 'Can’t find what you need? Use the form above.', 'student-hope' ); ?></p>
    </div>
    <div>
        <?php
        $shf_faqs = array(
            array(
                __( 'How do I register a student for sponsorship?', 'student-hope' ),
                __( 'Open the sponsorship registration page, choose the class (1–10), and complete the form. Our team reviews every application.', 'student-hope' ),
            ),
            array(
                __( 'How is my donation used?', 'student-hope' ),
                __( 'Funds go to school fees, books, supplies and mentorship. We publish annual reports so supporters can see the impact.', 'student-hope' ),
            ),
            array(
                __( 'Can I volunteer or mentor?', 'student-hope' ),
                __( 'Yes. Use the Career page to apply as a volunteer mentor or to see open roles.', 'student-hope' ),
            ),
            array(
                __( 'How can my organization partner with you?', 'student-hope' ),
                __( 'Choose “Partnership” in the contact form and tell us about your organization.', 'student-hope' ),
            ),
        );
        foreach ( $shf_faqs as $shf_f ) :
        ?>
            <details style="background:#fff;border:1px solid rgba(42,31,61,.2);border-radius:16px;padding:0 20px;margin-bottom:14px;">
                <summary style="min-height:56px;display:flex;align-items:center;font-weight:700;cursor:pointer;"><?php echo esc_html( $shf_f[0] ); ?></summary>
                <p style="margin:0 0 18px;line-height:1.6;"><?php echo esc_html( $shf_f[1] ); ?></p>
            </details>
        <?php endforeach; ?>
    </div>
</section>

<script>
(function() {
    var form = document.getElementById('shf-contact-form');
    if (!form) return;
    var errBox = document.getElementById('shf-contact-error');
    var submit = document.getElementById('shf-contact-submit');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errBox.style.display = 'none';
        var payload = {};
        new FormData(form).forEach(function(v, k) { payload[k] = v; });

        submit.disabled = true;
        submit.textContent = 'Sending…';

        fetch((window.SHF && SHF.restUrl ? SHF.restUrl : '/wp-json/shf/v1/') + 'contact', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window.SHF && SHF.nonce) || '' },
            body: JSON.stringify(payload)
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.ok) {
                window.location.href = data.redirect || (SHF.homeUrl + '/thanks/?type=message');
            } else {
                errBox.textContent = (data && data.message) ? data.message : 'Could not send. Please try again.';
                errBox.style.display = 'block';
                submit.disabled = false;
                submit.textContent = 'Send message';
            }
        })
        .catch(function() {
            errBox.textContent = 'Network error. Please try again.';
            errBox.style.display = 'block';
            submit.disabled = false;
            submit.textContent = 'Send message';
        });
    });
})();
</script>

<?php get_footer(); ?>