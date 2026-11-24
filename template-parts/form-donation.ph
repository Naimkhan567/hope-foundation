<?php
/**
 * Donation form — reusable inside page-donate.php and any CTA modal.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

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
            $shf_methods = array(
                'bkash'  => 'bKash',
                'nagad'  => 'Nagad',
                'rocket' => 'Rocket',
                'card'   => __( 'Card', 'student-hope' ),
                'bank'   => __( 'Bank transfer', 'student-hope' ),
            );
            $shf_first = true;
            foreach ( $shf_methods as $shf_key => $shf_label ) :
            ?>
                <input type="radio" name="payment_method" id="shf-fpm-<?php echo esc_attr( $shf_key ); ?>" value="<?php echo esc_attr( $shf_key ); ?>" <?php checked( $shf_first ); ?>>
                <label for="shf-fpm-<?php echo esc_attr( $shf_key ); ?>"><?php echo esc_html( $shf_label ); ?></label>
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