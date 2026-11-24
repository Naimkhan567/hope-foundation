<?php
/**
 * Multi-step student registration.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<section class="wrap" style="padding:16px 32px 36px;">
    <span class="tag"><?php esc_html_e( 'Sponsorship program', 'student-hope' ); ?></span>
    <h1 class="sf" style="font-size:60px;line-height:1.02;margin:18px 0 12px;font-weight:700;">
        <?php
        printf(
            wp_kses_post( __( 'Register a student for %s', 'student-hope' ) ),
            '<em style="font-style:normal;font-weight:700;background:linear-gradient(transparent 60%,#ffcf5c 60%)">' . esc_html__( 'sponsorship.', 'student-hope' ) . '</em>'
        );
        ?>
    </h1>
    <p style="font-size:18px;max-width:620px;line-height:1.6;margin:0;">
        <?php esc_html_e( 'Choose the student’s class (1–10) and tell us a little about them. Our team reviews every application and matches students with sponsors.', 'student-hope' ); ?>
    </p>
</section>

<section class="wrap lay" style="display:grid;grid-template-columns:1.6fr 1fr;gap:40px;align-items:start;padding:0 32px 72px;">

    <form id="shf-register-form" class="panel" onsubmit="return false;">
        <div style="margin-bottom:26px;">
            <div style="display:flex;justify-content:space-between;font-weight:700;font-size:14px;margin-bottom:8px;">
                <span><?php printf( esc_html__( 'Step %1$s of %2$s', 'student-hope' ), '<span id="shf-step-num">1</span>', '5' ); ?></span>
                <span id="shf-step-pct">20%</span>
            </div>
            <div style="height:12px;border:1px solid rgba(42,31,61,.2);border-radius:999px;background:#fffaf2;overflow:hidden;">
                <div id="shf-progress" style="height:100%;background:#ffb703;width:20%;transition:width .3s;"></div>
            </div>
        </div>

        <div class="shf-alert" id="shf-form-error" style="display:none;background:#fdecea;border:1px solid #b3261e;color:#b3261e;border-radius:12px;padding:12px 16px;margin-bottom:20px;font-weight:700;"></div>

        <!-- Step 1 -->
        <fieldset class="shf-step" data-step="1">
            <legend><?php esc_html_e( '1. Choose a class', 'student-hope' ); ?></legend>
            <div class="cls" role="radiogroup" aria-label="<?php esc_attr_e( 'Class', 'student-hope' ); ?>">
                <?php for ( $i = 1; $i <= 10; $i++ ) : ?>
                    <input type="radio" name="class" id="shf-c<?php echo $i; ?>" value="<?php echo $i; ?>" <?php checked( $i, 5 ); ?>>
                    <label for="shf-c<?php echo $i; ?>"><?php echo $i; ?></label>
                <?php endfor; ?>
            </div>
        </fieldset>

        <!-- Step 2 -->
        <fieldset class="shf-step" data-step="2" style="display:none;">
            <legend><?php esc_html_e( '2. About the student', 'student-hope' ); ?></legend>
            <div class="row" style="margin-bottom:16px;">
                <label class="f"><?php esc_html_e( 'Full name', 'student-hope' ); ?>
                    <input class="in" type="text" name="student_name" required>
                </label>
                <label class="f"><?php esc_html_e( 'Date of birth', 'student-hope' ); ?>
                    <input class="in" type="date" name="student_dob">
                </label>
            </div>
            <div class="row" style="margin-bottom:16px;">
                <label class="f"><?php esc_html_e( 'Gender', 'student-hope' ); ?>
                    <select class="in" name="student_gender">
                        <option value=""><?php esc_html_e( 'Select', 'student-hope' ); ?></option>
                        <option value="female"><?php esc_html_e( 'Female', 'student-hope' ); ?></option>
                        <option value="male"><?php esc_html_e( 'Male', 'student-hope' ); ?></option>
                        <option value="na"><?php esc_html_e( 'Prefer not to say', 'student-hope' ); ?></option>
                    </select>
                </label>
                <label class="f"><?php esc_html_e( 'School name', 'student-hope' ); ?>
                    <input class="in" type="text" name="student_school">
                </label>
            </div>
            <label class="f"><?php esc_html_e( 'Why does this student need support?', 'student-hope' ); ?>
                <textarea class="in" name="student_why" rows="4"></textarea>
            </label>
        </fieldset>

        <!-- Step 3 -->
        <fieldset class="shf-step" data-step="3" style="display:none;">
            <legend><?php esc_html_e( '3. Guardian & contact', 'student-hope' ); ?></legend>
            <div class="row" style="margin-bottom:16px;">
                <label class="f"><?php esc_html_e( 'Guardian’s name', 'student-hope' ); ?>
                    <input class="in" type="text" name="guardian_name" required>
                </label>
                <label class="f"><?php esc_html_e( 'Relationship', 'student-hope' ); ?>
                    <input class="in" type="text" name="guardian_relation" placeholder="<?php esc_attr_e( 'Parent, uncle, teacher…', 'student-hope' ); ?>">
                </label>
            </div>
            <div class="row" style="margin-bottom:16px;">
                <label class="f"><?php esc_html_e( 'Phone number', 'student-hope' ); ?>
                    <input class="in" type="tel" name="guardian_phone" required>
                </label>
                <label class="f"><?php esc_html_e( 'Email (optional)', 'student-hope' ); ?>
                    <input class="in" type="email" name="guardian_email">
                </label>
            </div>
            <label class="f"><?php esc_html_e( 'Address / district', 'student-hope' ); ?>
                <input class="in" type="text" name="guardian_address">
            </label>
        </fieldset>

        <!-- Step 4 -->
        <fieldset class="shf-step" data-step="4" style="display:none;">
            <legend><?php esc_html_e( '4. Photo & documents', 'student-hope' ); ?></legend>
            <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap;margin-bottom:20px;">
                <div aria-hidden="true" style="flex:none;width:104px;height:104px;border-radius:50%;border:1.5px dashed #b4440f;background:#fffaf2;display:flex;align-items:center;justify-content:center;">
                    <svg viewBox="0 0 24 24" style="width:36px;height:36px;fill:none;stroke:#2a1f3d;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </div>
                <div style="flex:1;min-width:220px;">
                    <label class="f"><?php esc_html_e( 'Student photo', 'student-hope' ); ?>
                        <input class="in" type="file" name="photo" accept="image/png,image/jpeg" style="padding-top:12px;">
                    </label>
                    <small style="display:block;margin-top:8px;line-height:1.5;">
                        <?php esc_html_e( 'JPG or PNG, a clear photo of the face. Photos are used only with the guardian’s consent.', 'student-hope' ); ?>
                    </small>
                </div>
            </div>
            <label class="f"><?php esc_html_e( 'Latest report card or school ID', 'student-hope' ); ?>
                <input class="in" type="file" name="documents" style="padding-top:12px;">
            </label>
        </fieldset>

        <!-- Step 5 -->
        <fieldset class="shf-step" data-step="5" style="display:none;">
            <legend><?php esc_html_e( '5. Registration fee', 'student-hope' ); ?></legend>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;background:#ffb703;border:1px solid rgba(42,31,61,.2);border-radius:16px;padding:18px 22px;margin-bottom:20px;">
                <div>
                    <b><?php esc_html_e( 'Registration fee', 'student-hope' ); ?></b><br>
                    <small><?php esc_html_e( 'One-time payment, required to complete registration', 'student-hope' ); ?></small>
                </div>
                <div style="font-family:'Bricolage Grotesque','Noto Sans Bengali',sans-serif;font-weight:700;font-size:32px;">
                    <?php
                    $shf_fee = (int) get_theme_mod( 'shf_reg_fee', 500 );
                    echo esc_html( number_format_i18n( $shf_fee ) );
                    ?> <span style="font-size:18px;"><?php esc_html_e( 'BDT', 'student-hope' ); ?></span>
                </div>
            </div>
            <span class="f" style="font-weight:700;font-size:13px;"><?php esc_html_e( 'Payment method', 'student-hope' ); ?></span>
            <div class="pay" role="radiogroup" aria-label="<?php esc_attr_e( 'Payment method', 'student-hope' ); ?>" style="margin:6px 0 16px;">
                <?php
                $shf_methods = array( 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'card' => __( 'Card', 'student-hope' ), 'bank' => __( 'Bank transfer', 'student-hope' ) );
                foreach ( $shf_methods as $shf_key => $shf_label ) :
                ?>
                    <input type="radio" name="payment_method" id="shf-pm-<?php echo esc_attr( $shf_key ); ?>" value="<?php echo esc_attr( $shf_key ); ?>" <?php checked( $shf_key, 'bkash' ); ?>>
                    <label for="shf-pm-<?php echo esc_attr( $shf_key ); ?>"><?php echo esc_html( $shf_label ); ?></label>
                <?php endforeach; ?>
            </div>
            <div class="row" style="margin-bottom:16px;">
                <label class="f"><?php esc_html_e( 'Your mobile wallet number', 'student-hope' ); ?>
                    <input class="in" type="tel" name="wallet_number">
                </label>
                <label class="f"><?php esc_html_e( 'Transaction ID', 'student-hope' ); ?>
                    <input class="in" type="text" name="txn_id">
                </label>
            </div>
            <div class="note" style="background:#c9efe3;border:1px solid rgba(42,31,61,.2);border-radius:14px;padding:14px 16px;font-size:14px;line-height:1.5;">
                <b><?php esc_html_e( 'Secure payment.', 'student-hope' ); ?></b>
                <?php esc_html_e( 'Card and bank payments open on our payment partner’s secure page, so card details are never typed into this form. You’ll get a receipt by SMS or email.', 'student-hope' ); ?>
            </div>
            <label style="display:flex;gap:12px;align-items:flex-start;font-size:14px;line-height:1.5;margin-top:20px;">
                <input type="checkbox" name="confirm" style="width:22px;height:22px;flex:none;accent-color:#2a1f3d;" required>
                <span><?php esc_html_e( 'I confirm the information is true and I am the student’s guardian or authorized representative.', 'student-hope' ); ?></span>
            </label>
        </fieldset>

        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:16px;">
            <button class="btn" type="button" id="shf-back" style="background:#fff;display:none;"><?php esc_html_e( 'Back', 'student-hope' ); ?></button>
            <button class="btn m" type="button" id="shf-next"><?php esc_html_e( 'Next', 'student-hope' ); ?></button>
            <button class="btn m" type="submit" id="shf-finish" style="display:none;"><?php esc_html_e( 'Pay & complete registration', 'student-hope' ); ?></button>
        </div>
    </form>

    <aside style="display:grid;gap:26px;">
        <div class="panel" style="background:#2a1f3d;color:#fff6e8;">
            <h2 class="sf" style="font-size:26px;margin:0 0 20px;"><?php esc_html_e( 'What happens next', 'student-hope' ); ?></h2>
            <?php
            $shf_steps = array(
                array( __( 'Fee paid, application review', 'student-hope' ), __( 'Our team checks the details and documents.', 'student-hope' ) ),
                array( __( 'Sponsor match', 'student-hope' ),               __( 'The student is matched with a sponsor for their class.', 'student-hope' ) ),
                array( __( 'Confirmation', 'student-hope' ),                __( 'We call the guardian to confirm and begin support.', 'student-hope' ) ),
            );
            foreach ( $shf_steps as $shf_i => $shf_s ) :
            ?>
                <div style="display:flex;gap:14px;margin-bottom:<?php echo $shf_i === 2 ? '0' : '18px'; ?>;">
                    <b style="flex:none;width:38px;height:38px;border-radius:50%;background:#ffb703;color:#2a1f3d;display:flex;align-items:center;justify-content:center;font-family:'Bricolage Grotesque',sans-serif;"><?php echo esc_html( $shf_i + 1 ); ?></b>
                    <div>
                        <b><?php echo esc_html( $shf_s[0] ); ?></b><br>
                        <?php echo esc_html( $shf_s[1] ); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="panel" style="background:#c9efe3;">
            <h2 class="sf" style="font-size:24px;margin:0 0 12px;"><?php esc_html_e( 'Who can register', 'student-hope' ); ?></h2>
            <p style="margin:0;line-height:1.7;"><?php esc_html_e( 'Students currently in Class 1–10 whose families need help to continue schooling, registered by a guardian or teacher.', 'student-hope' ); ?></p>
        </div>
    </aside>

</section>

<script>
(function() {
    var form = document.getElementById('shf-register-form');
    if (!form) return;
    var steps = Array.prototype.slice.call(form.querySelectorAll('.shf-step'));
    var total = steps.length;
    var current = 1;
    var btnNext = document.getElementById('shf-next');
    var btnBack = document.getElementById('shf-back');
    var btnFinish = document.getElementById('shf-finish');
    var stepNum = document.getElementById('shf-step-num');
    var stepPct = document.getElementById('shf-step-pct');
    var progress = document.getElementById('shf-progress');
    var errBox = document.getElementById('shf-form-error');

    function showError(msg) {
        errBox.textContent = msg;
        errBox.style.display = 'block';
        window.scrollTo({ top: form.getBoundingClientRect().top + window.pageYOffset - 80, behavior: 'smooth' });
    }
    function clearError() { errBox.style.display = 'none'; }

    function update() {
        steps.forEach(function(s, i) {
            s.style.display = (i + 1 === current) ? 'block' : 'none';
        });
        stepNum.textContent = current;
        var pct = Math.round((current / total) * 100);
        stepPct.textContent = pct + '%';
        progress.style.width = pct + '%';
        btnBack.style.display = current === 1 ? 'none' : 'inline-flex';
        btnNext.style.display = current < total ? 'inline-flex' : 'none';
        btnFinish.style.display = current === total ? 'inline-flex' : 'none';
    }

    function validateStep(n) {
        var fieldset = steps[n - 1];
        var required = fieldset.querySelectorAll('[required]');
        for (var i = 0; i < required.length; i++) {
            if (!required[i].checkValidity()) {
                required[i].reportValidity();
                return false;
            }
        }
        return true;
    }

    btnNext.addEventListener('click', function() {
        clearError();
        if (!validateStep(current)) return;
        if (current < total) { current++; update(); }
    });

    btnBack.addEventListener('click', function() {
        clearError();
        if (current > 1) { current--; update(); }
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        clearError();
        if (!validateStep(current)) return;

        var fd = new FormData(form);
        var payload = {};
        fd.forEach(function(v, k) {
            if (v instanceof File) return;
            payload[k] = v;
        });

        btnFinish.disabled = true;
        btnFinish.textContent = 'Submitting…';

        fetch((window.SHF && SHF.restUrl ? SHF.restUrl : '/wp-json/shf/v1/') + 'register-student', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window.SHF && SHF.nonce) || '' },
            body: JSON.stringify(payload)
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.ok && data.redirect) {
                window.location.href = data.redirect;
            } else {
                showError((data && data.message) ? data.message : 'Something went wrong. Please try again.');
                btnFinish.disabled = false;
                btnFinish.textContent = 'Pay & complete registration';
            }
        })
        .catch(function() {
            showError('Network error. Please check your connection and try again.');
            btnFinish.disabled = false;
            btnFinish.textContent = 'Pay & complete registration';
        });
    });

    update();
})();
</script>

<?php get_footer(); ?>