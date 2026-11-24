/**
 * Sponsor dashboard interactivity.
 *
 * Loaded only on the /dashboard/ page. Provides copy-to-clipboard,
 * print-receipt, and logout confirmation.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    /* ===== Copy-to-clipboard for [data-copy] elements ===== */
    document.querySelectorAll('[data-copy]').forEach(function (el) {
        el.style.cursor = 'pointer';
        el.title = el.title || 'Click to copy';

        el.addEventListener('click', function () {
            var text = el.getAttribute('data-copy') || el.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    showCopyFeedback(el);
                }).catch(function () {
                    fallbackCopy(text, el);
                });
            } else {
                fallbackCopy(text, el);
            }
        });
    });

    function fallbackCopy(text, el) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.top = '-1000px';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            showCopyFeedback(el);
        } catch (e) {
            /* Silent fail — copy not supported */
        }
        document.body.removeChild(ta);
    }

    function showCopyFeedback(el) {
        var original = el.textContent;
        el.textContent = '✓ Copied';
        el.style.color = '#1e7a4d';
        setTimeout(function () {
            el.textContent = original;
            el.style.color = '';
        }, 1500);
    }

    /* ===== Print receipt button ===== */
    document.querySelectorAll('[data-shf-print]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            window.print();
        });
    });

    /* ===== Logout confirmation (soft) ===== */
    document.querySelectorAll('a[href*="action=logout"], a[data-shf-logout]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!window.confirm('Are you sure you want to log out?')) {
                e.preventDefault();
            }
        });
    });

    /* ===== Animate stats on first paint ===== */
    var statEls = document.querySelectorAll('.shf-dashboard-stat__value');
    if (statEls.length && window.IntersectionObserver) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                var target = el.textContent.trim();
                var num = parseFloat(target.replace(/[^0-9.]/g, '')) || 0;
                var prefix = target.match(/^[^\d]*/);
                var suffix = target.match(/[^\d]*$/);
                if (num === 0) {
                    observer.unobserve(el);
                    return;
                }
                animateNumber(el, 0, num, 800, (prefix && prefix[0]) || '', (suffix && suffix[0]) || '');
                observer.unobserve(el);
            });
        }, { threshold: 0.4 });

        statEls.forEach(function (el) { observer.observe(el); });
    }

    function animateNumber(el, from, to, duration, prefix, suffix) {
        var start = performance.now();
        function frame(now) {
            var progress = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = from + (to - from) * eased;
            el.textContent = prefix + formatNumber(current) + suffix;
            if (progress < 1) requestAnimationFrame(frame);
        }
        requestAnimationFrame(frame);
    }

    function formatNumber(n) {
        var rounded = Math.round(n);
        return rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
})();