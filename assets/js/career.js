/**
 * Job application form — multipart submission with optional CV file.
 *
 * Replaces the inline script from page-career.php.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    var form = document.getElementById('shf-career-form');
    if (!form || form.dataset.shfInit === '1') return;
    form.dataset.shfInit = '1';

    var errBox = document.getElementById('shf-career-error');
    var submitBtn = document.getElementById('shf-career-submit');
    var submitLabel = submitBtn ? submitBtn.textContent : 'Submit application';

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

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearError();

        /* Client-side validation */
        var name = (form.querySelector('[name="name"]') || {}).value || '';
        var email = (form.querySelector('[name="email"]') || {}).value || '';
        var role = (form.querySelector('[name="role"]') || {}).value || '';

        if (!name.trim()) {
            showError('Please enter your name.');
            return;
        }
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showError('Please enter a valid email address.');
            return;
        }
        if (!role) {
            showError('Please choose a role.');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent =
                (window.SHF && SHF.strings && SHF.strings.sending) || 'Submitting…';
        }

        var restUrl = (window.SHF && SHF.restUrl) || '/wp-json/shf/v1/';
        var nonce = (window.SHF && SHF.nonce) || '';

        /* FormData handles file uploads automatically. */
        fetch(restUrl + 'job-apply', {
            method: 'POST',
            headers: { 'X-WP-Nonce': nonce },
            body: new FormData(form)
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
                'Could not submit. Please try again.';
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

    /* When the user clicks "Apply" next to a specific role, preselect it. */
    document.querySelectorAll('a[href="#apply"][data-role]').forEach(function (link) {
        link.addEventListener('click', function () {
            var role = link.getAttribute('data-role');
            var select = form.querySelector('[name="role"]');
            if (select && role) {
                for (var i = 0; i < select.options.length; i++) {
                    if (select.options[i].value === role) {
                        select.selectedIndex = i;
                        break;
                    }
                }
            }
        });
    });
})();