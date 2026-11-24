/**
 * Multi-step student registration form.
 *
 * Replaces the inline script from page-register.php.
 * Provides the 5-step wizard, per-step validation, and REST submission.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    var form = document.getElementById('shf-register-form');
    if (!form || form.dataset.shfInit === '1') return;
    form.dataset.shfInit = '1';

    var steps = form.querySelectorAll('.shf-step');
    var total = steps.length;
    if (total === 0) return;

    var current = 1;

    var btnNext   = document.getElementById('shf-next');
    var btnBack   = document.getElementById('shf-back');
    var btnFinish = document.getElementById('shf-finish');
    var stepNum   = document.getElementById('shf-step-num');
    var stepPct   = document.getElementById('shf-step-pct');
    var progress  = document.getElementById('shf-progress');
    var errBox    = document.getElementById('shf-form-error');

    var submitLabel = btnFinish ? btnFinish.textContent : 'Pay & complete registration';

    function showStep(n) {
        steps.forEach(function (step, i) {
            step.style.display = (i + 1 === n) ? 'block' : 'none';
        });
        if (stepNum) stepNum.textContent = n;
        var pct = Math.round((n / total) * 100);
        if (stepPct) stepPct.textContent = pct + '%';
        if (progress) progress.style.width = pct + '%';
        if (btnBack) btnBack.style.display = n === 1 ? 'none' : 'inline-flex';
        if (btnNext) btnNext.style.display = n < total ? 'inline-flex' : 'none';
        if (btnFinish) btnFinish.style.display = n === total ? 'inline-flex' : 'none';
    }

    function showError(msg) {
        if (!errBox) return;
        errBox.textContent = msg;
        errBox.style.display = 'block';
        var y = form.getBoundingClientRect().top + window.pageYOffset - 80;
        window.scrollTo({ top: y, behavior: 'smooth' });
    }

    function clearError() {
        if (errBox) errBox.style.display = 'none';
    }

    function validateStep(n) {
        var step = steps[n - 1];
        if (!step) return true;
        var required = step.querySelectorAll('[required]');
        for (var i = 0; i < required.length; i++) {
            if (!required[i].checkValidity()) {
                required[i].reportValidity();
                return false;
            }
        }
        return true;
    }

    function serialize() {
        var payload = {};
        var data = new FormData(form);
        data.forEach(function (value, key) {
            if (value instanceof File) return;
            if (key === 'confirm') {
                payload[key] = true;
                return;
            }
            payload[key] = value;
        });
        if (!payload.confirm) payload.confirm = false;
        return payload;
    }

    function submitForm() {
        clearError();
        if (!validateStep(current)) return;

        if (btnFinish) {
            btnFinish.disabled = true;
            btnFinish.textContent =
                (window.SHF && SHF.strings && SHF.strings.sending) || 'Submitting…';
        }

        var restUrl = (window.SHF && SHF.restUrl) || '/wp-json/shf/v1/';
        var nonce = (window.SHF && SHF.nonce) || '';

        fetch(restUrl + 'register-student', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': nonce
            },
            body: JSON.stringify(serialize())
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.ok && data.redirect) {
                window.location.href = data.redirect;
                return;
            }
            var msg =
                (data && data.message) ||
                (data && data.data && data.data.message) ||
                'Something went wrong. Please try again.';
            showError(msg);
            if (btnFinish) {
                btnFinish.disabled = false;
                btnFinish.textContent = submitLabel;
            }
        })
        .catch(function () {
            showError('Network error. Please check your connection and try again.');
            if (btnFinish) {
                btnFinish.disabled = false;
                btnFinish.textContent = submitLabel;
            }
        });
    }

    /* Pre-select class from ?class=N in the URL. */
    try {
        var params = new URLSearchParams(window.location.search);
        var preClass = params.get('class');
        if (preClass) {
            var radio = form.querySelector('input[name="class"][value="' + preClass + '"]');
            if (radio) radio.checked = true;
        }
    } catch (e) {
        // URLSearchParams unsupported — safe to skip.
    }

    if (btnNext) {
        btnNext.addEventListener('click', function () {
            clearError();
            if (!validateStep(current)) return;
            if (current < total) {
                current++;
                showStep(current);
            }
        });
    }

    if (btnBack) {
        btnBack.addEventListener('click', function () {
            clearError();
            if (current > 1) {
                current--;
                showStep(current);
            }
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        submitForm();
    });

    /* Pressing Enter inside the form should advance, not submit prematurely. */
    form.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        if (e.target.tagName === 'TEXTAREA') return;
        if (current < total) {
            e.preventDefault();
            if (btnNext) btnNext.click();
        }
    });

    showStep(current);
})();