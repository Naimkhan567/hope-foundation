/**
 * Donation form → PortPos redirect.
 *
 * Replaces the inline script from page-donate.php.
 * Validates amount, submits to /wp-json/shf/v1/donate, then
 * redirects the browser to the PortPos hosted payment page.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    var form = document.getElementById('shf-donate-form');
    if (!form || form.dataset.shfInit === '1') return;
    form.dataset.shfInit = '1';

    var errBox    = document.getElementById('shf-donate-error');
    var submitBtn = document.getElementById('shf-donate-submit');
    var submitLabel = submitBtn ? submitBtn.textContent : 'Give now';

    function showError(msg) {
        if (!errBox) return;
        errBox.textContent = msg;
        errBox.style.display = 'block';
    }

    function clearError() {
        if (errBox) errBox.style.display = 'none';
    }

    function serialize() {
        var payload = {};
        var data = new FormData(form);
        data.forEach(function (value, key) {
            if (key === 'anonymous') {
                payload[key] = true;
                return;
            }
            payload[key] = value;
        });
        if (!payload.anonymous) payload.anonymous = false;
        return payload;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearError();

        var payload = serialize();

        /* Client-side validation */
        var amount = parseFloat(payload.amount || 0);
        if (isNaN(amount) || amount < 10) {
            showError('Minimum donation is 10 BDT.');
            return;
        }
        if (!payload.donor_name || !payload.donor_name.trim()) {
            showError('Please enter your full name.');
            return;
        }
        if (!payload.donor_email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.donor_email)) {
            showError('Please enter a valid email address.');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent =
                (window.SHF && SHF.strings && SHF.strings.redirecting) || 'Redirecting…';
        }

        var restUrl = (window.SHF && SHF.restUrl) || '/wp-json/shf/v1/';
        var nonce = (window.SHF && SHF.nonce) || '';

        fetch(restUrl + 'donate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': nonce
            },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.gateway_url) {
                if (window.SHF_PortPos && window.SHF_PortPos.redirect) {
                    window.SHF_PortPos.redirect(data.gateway_url);
                } else {
                    window.location.href = data.gateway_url;
                }
                return;
            }
            var msg =
                (data && data.message) ||
                (data && data.data && data.data.message) ||
                'Could not start payment. Please try again.';
            showError(msg);
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = submitLabel;
            }
        })
        .catch(function () {
            showError('Network error. Please try again.');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = submitLabel;
            }
        });
    });

    /* Live formatting: when the "monthly" toggle changes, update the button label. */
    var freqRadios = form.querySelectorAll('input[name="frequency"]');
    freqRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (!submitBtn || submitBtn.disabled) return;
            var monthly = form.querySelector('input[name="frequency"]:checked');
            submitBtn.textContent = (monthly && monthly.value === 'monthly')
                ? 'Give monthly'
                : submitLabel;
        });
    });
})();