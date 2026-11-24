/**
 * Global UI enhancements.
 *
 * Loaded on every page. Handles dock "More" toggle,
 * smooth in-page anchor scrolling, external link guard,
 * and auto-dismissing alerts.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    /* ===== Dock "More" — close on outside click or Escape ===== */
    var moreSwitch = document.getElementById('shf-more');
    if (moreSwitch) {
        var moreLabel = moreSwitch.parentElement.querySelector('.moreb');
        var morePopover = moreSwitch.parentElement.querySelector('.morep');

        document.addEventListener('click', function (e) {
            if (!moreSwitch.checked || !morePopover) return;
            if (morePopover.contains(e.target)) return;
            if (moreLabel && moreLabel.contains(e.target)) return;
            moreSwitch.checked = false;
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && moreSwitch.checked) {
                moreSwitch.checked = false;
                if (moreLabel) moreLabel.focus();
            }
        });

        // Close popover when a link inside it is clicked (so it doesn't stay open during nav).
        if (morePopover) {
            morePopover.addEventListener('click', function (e) {
                if (e.target.tagName === 'A') moreSwitch.checked = false;
            });
        }
    }

    /* ===== Smooth in-page anchor scrolling ===== */
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        var href = link.getAttribute('href');
        if (!href || href === '#' || href.length < 2) return;

        var target = document.querySelector(href);
        if (!target) return;

        link.addEventListener('click', function (e) {
            e.preventDefault();
            var top = target.getBoundingClientRect().top + window.pageYOffset - 90;
            window.scrollTo({ top: top, behavior: 'smooth' });

            // Improve accessibility: move focus to the target.
            if (!target.hasAttribute('tabindex')) {
                target.setAttribute('tabindex', '-1');
            }
            target.focus({ preventScroll: true });

            // Keep the URL in sync without a full page jump.
            if (history.pushState) {
                history.pushState(null, '', href);
            }
        });
    });

    /* ===== Auto-dismiss alerts after 8 seconds ===== */
    document.querySelectorAll('.shf-alert.is-visible').forEach(function (el) {
        setTimeout(function () {
            el.classList.remove('is-visible');
            el.style.display = 'none';
        }, 8000);
    });

    /* ===== Harden external links ===== */
    document.querySelectorAll('a[href^="http"]').forEach(function (a) {
        if (a.host && a.host !== window.location.host && !a.target) {
            a.target = '_blank';
            a.setAttribute('rel', 'noopener noreferrer');
        }
    });

    /* ===== Confirm before submitting destructive actions ===== */
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            var msg = el.getAttribute('data-confirm');
            if (msg && !window.confirm(msg)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });
})();