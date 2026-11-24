/**
 * Contact form AJAX submission.
 *
 * Replaces the inline script from page-contact.php.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    var form = document.getElementById('shf-contact-form');
    if (!form || form.dataset.shfInit === '1') return;
    form.dataset.shfInit = '1';

    var errBox = document.getElementById('shf-contact-error');
    var submitBtn = document.getElementById('shf-contact-submit');
    var submitLabel = submitBtn ? submitBtn.textContent : 'Send message';

    function showError(msg) {
        if (!errBox) return;
        errBox.textContent = msg;
        errBox.style.display = 'block';
    }

    function clearError() {
        if (errBox) errBox.style.display = 'none';
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearError();

        var payload = {};
        new FormData(form).forEach(function (value, key) {
            payload[key] = value;
        });

        /* Client-side validation */
        if (!payload.name || !payload.name.trim()) {
            showError('Please enter your name.');
            return;
        }
        if (!payload.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email)) {
            showError('Please enter a valid email address.');
            return;
        }
        if (!payload.message || payload.message.trim().length < 5) {
            showError('Please write a message (at least 5 characters).');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent =
                (window.SHF && SHF.strings && SHF.strings.sending) || 'Sending…';
        }

        var restUrl = (window.SHF && SHF.restUrl) || '/wp-json/shf/v1/';
        var nonce = (window.SHF && SHF.nonce) || '';

        fetch(restUrl + 'contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': nonce
            },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.ok) {
                var redirect =
                    data.redirect ||
                    ((window.SHF && SHF.homeUrl ? SHF.homeUrl : '') + '/thanks/?type=message');
                window.location.href = redirect;
                return;
            }
            var msg =
                (data && data.message) ||
                (data && data.data && data.data.message) ||
                'Could not send. Please try again.';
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
})();