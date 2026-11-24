<?php
/**
 * Donation form.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<section class="wrap" style="padding:20px 32px 48px;">
    <span class="tag"><?php esc_html_e( 'Donate', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:62px;line-height:1.04;margin:18px 0 14px;font-weight:700;max-width:860px;">
        <?php
        printf(
            wp_kses_post( __( 'Give a child a %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'seat in class.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;line-height:1.6;max-width:600px;margin:0;">
        <?php esc_html_e( 'Every gift helps a student stay in school. Choose an amount, pick how you’d like to pay, and we’ll send you a receipt.', 'student-hope' ); ?>
    </p>
</section>

<section class="wrap lay" style="display:grid;grid-template-columns:1.4fr 1fr;gap:36px;align-items:start;padding:0 32px 72px;">

    <form id="shf-donate-form" class="panel" onsubmit="return false;">
        <fieldset>
            <legend><?php esc_html_e( '1. Your gift', 'student-hope' ); ?></legend>
            <div class="row" style="align-items:end;">
                <label class="f"><?php esc_html_e( 'Amount (BDT)', 'student-hope' ); ?>
                    <input class="in" type="number" name="amount" min="10" step="10" value="500" required>
                </label>
                <div class="pay" style="grid-template-columns:1fr 1fr;">
                    <input type="radio" name="frequency" id="shf-freq-one" value="one-time" checked>
                    <label for="shf-freq-one"><?php esc_html_e( 'One-time', 'student-hope' ); ?></label>
                    <input type="radio" name="frequency" id="shf-freq-monthly" value="monthly">
                    <label for="shf-freq-monthly"><?php esc_html_e( 'Monthly', 'student-hope' ); ?></label>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend><?php esc_html_e( '2. Payment method', 'student-hope' ); ?></legend>
            <div class="pay" role="radiogroup" aria-label="<?php esc_attr_e( 'Payment method', 'student-hope' ); ?>">
                <?php
                $shf_methods = array( 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'card' => __( 'Card', 'student-hope' ), 'bank' => __( 'Bank transfer', 'student-hope' ) );
                $shf_first = true;
                foreach ( $shf_methods as $shf_key => $shf_label ) :
                ?>
                    <input type="radio" name="payment_method" id="shf-dpm-<?php echo esc_attr( $shf_key ); ?>" value="<?php echo esc_attr( $shf_key ); ?>" <?php checked( $shf_first ); ?>>
                    <label for="shf-dpm-<?php echo esc_attr( $shf_key ); ?>"><?php echo esc_html( $shf_label ); ?></label>
                <?php
                $shf_first = false;
                endforeach;
                ?>
            </div>
        </fieldset>

        <fieldset>
            <legend><?php esc_html_e( '3. Your details', 'student-hope' ); ?></legend>
            <label class="f" style="margin-bottom:14px;"><?php esc_html_e( 'Full name', 'student-hope' ); ?>
                <input class="in" type="text" name="donor_name" required>
            </label>
            <div class="row" style="margin-bottom:14px;">
                <label class="f"><?php esc_html_e( 'Email', 'student-hope' ); ?>
                    <input class="in" type="email" name="donor_email" required>
                </label>
                <label class="f"><?php esc_html_e( 'Phone', 'student-hope' ); ?>
                    <input class="in" type="tel" name="donor_phone">
                </label>
            </div>
            <label style="display:flex;gap:10px;align-items:center;min-height:44px;">
                <input type="checkbox" name="anonymous" style="width:22px;height:22px;accent-color:#2a1f3d;">
                <span><?php esc_html_e( 'Make my gift anonymous', 'student-hope' ); ?></span>
            </label>
        </fieldset>

        <div class="shf-alert" id="shf-donate-error" style="display:none;background:#fdecea;border:1px solid #b3261e;color:#b3261e;border-radius:12px;padding:12px 16px;margin-bottom:20px;font-weight:700;"></div>

        <button class="btn m" type="submit" id="shf-donate-submit"><?php esc_html_e( 'Give now', 'student-hope' ); ?></button>

        <p style="font-size:14px;line-height:1.6;margin:18px 0 0;">
            <?php esc_html_e( 'You’ll get a receipt by SMS or email. Card and bank payments open on our payment partner’s secure page.', 'student-hope' ); ?>
        </p>
    </form>

    <aside>
        <div class="tile" style="background:#c9efe3;">
            <h2 class="sf" style="font-size:26px;margin:0 0 10px;"><?php esc_html_e( 'Where your money goes', 'student-hope' ); ?></h2>
            <?php
            $shf_funds = array(
                array( __( 'Tuition & fees', 'student-hope' ),         get_theme_mod( 'shf_fund_tuition', '70%' ) ),
                array( __( 'Books & supplies', 'student-hope' ),       get_theme_mod( 'shf_fund_books', '15%' ) ),
                array( __( 'Mentorship & support', 'student-hope' ),   get_theme_mod( 'shf_fund_mentor', '10%' ) ),
                array( __( 'Operations', 'student-hope' ),             get_theme_mod( 'shf_fund_ops', '5%' ) ),
            );
            foreach ( $shf_funds as $shf_f ) :
            ?>
                <div class="mt" style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1.5px dashed #b4440f;">
                    <span><?php echo esc_html( $shf_f[0] ); ?></span>
                    <b><?php echo esc_html( $shf_f[1] ); ?></b>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>

</section>

<section style="background:#ffe9b8;padding:64px 0;">
    <div class="wrap">
        <h2><?php esc_html_e( 'Give with confidence', 'student-hope' ); ?></h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px;margin-top:28px;">
            <?php
            $shf_badges = array(
                array( __( 'Registered non-profit', 'student-hope' ), __( '[Registration no.]', 'student-hope' ) ),
                array( __( 'Annual reports published', 'student-hope' ), __( 'Read how funds are used', 'student-hope' ) ),
                array( __( 'Secure payments', 'student-hope' ), __( 'Card details never touch this form', 'student-hope' ) ),
                array( __( 'Receipt for every gift', 'student-hope' ), __( 'By SMS or email', 'student-hope' ) ),
            );
            foreach ( $shf_badges as $shf_b ) :
            ?>
                <div style="display:flex;gap:14px;align-items:flex-start;">
                    <span aria-hidden="true" style="flex:none;width:44px;height:44px;border-radius:50%;background:#ffb703;border:1px solid rgba(42,31,61,.2);display:flex;align-items:center;justify-content:center;">
                        <svg viewBox="0 0 24 24" style="width:22px;height:22px;fill:none;stroke:#2a1f3d;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;">
                            <path d="M5 12l5 5 9-10"></path>
                        </svg>
                    </span>
                    <div>
                        <b><?php echo esc_html( $shf_b[0] ); ?></b><br>
                        <small><?php echo esc_html( $shf_b[1] ); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="wrap two" style="display:grid;grid-template-columns:1fr 1.5fr;gap:56px;padding:80px 32px;">
    <div>
        <span class="tag">FAQs</span>
        <h2><?php esc_html_e( 'Donation questions', 'student-hope' ); ?></h2>
    </div>
    <div>
        <?php
        $shf_faqs = array(
            array( __( 'Will I get a receipt?', 'student-hope' ), __( 'Yes. After your gift you’ll receive a receipt by SMS or email.', 'student-hope' ) ),
            array( __( 'Is my donation tax-deductible?', 'student-hope' ), __( 'Please contact us for tax-exemption details applicable in your jurisdiction.', 'student-hope' ) ),
            array( __( 'Can I cancel monthly giving?', 'student-hope' ), __( 'Yes. Reply to any receipt email and we will cancel future charges.', 'student-hope' ) ),
            array( __( 'Can I sponsor a specific class?', 'student-hope' ), __( 'Yes. Use the sponsorship registration page and choose a class from 1 to 10.', 'student-hope' ) ),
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
    var form = document.getElementById('shf-donate-form');
    if (!form) return;
    var errBox = document.getElementById('shf-donate-error');
    var submit = document.getElementById('shf-donate-submit');

    function showError(msg) { errBox.textContent = msg; errBox.style.display = 'block'; }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errBox.style.display = 'none';
        var fd = new FormData(form);
        var payload = {};
        fd.forEach(function(v, k) {
            if (k === 'anonymous') { payload[k] = true; return; }
            payload[k] = v;
        });
        if (!payload.anonymous) payload.anonymous = false;

        submit.disabled = true;
        submit.textContent = 'Redirecting…';

        fetch((window.SHF && SHF.restUrl ? SHF.restUrl : '/wp-json/shf/v1/') + 'donate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window.SHF && SHF.nonce) || '' },
            body: JSON.stringify(payload)
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.gateway_url) {
                window.location.href = data.gateway_url;
            } else {
                showError((data && data.message) ? data.message : 'Could not start payment. Please try again.');
                submit.disabled = false;
                submit.textContent = 'Give now';
            }
        })
        .catch(function() {
            showError('Network error. Please try again.');
            submit.disabled = false;
            submit.textContent = 'Give now';
        });
    });
})();
</script>

<?php get_footer(); ?>