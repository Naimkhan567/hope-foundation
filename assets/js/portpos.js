/**
 * Client-side PortPos (PortWallet) helper.
 *
 * Exposes a small utility namespace on `window.SHF_PortPos` for other
 * scripts that need to redirect the browser to PortPos's hosted
 * payment page, or format amounts consistently with the server.
 *
 * Loaded only when needed (donate page and register page load it
 * automatically via inc/enqueue.php if the corresponding form exists).
 *
 * @package StudentHope
 */
(function (window) {
    'use strict';

    if (window.SHF_PortPos) return;

    var SHF_PortPos = {

        /**
         * Redirect to a PortPos hosted payment URL.
         *
         * @param {string} url Payment URL returned from /wp-json/shf/v1/donate.
         */
        redirect: function (url) {
            if (!url || typeof url !== 'string') {
                console.error('SHF_PortPos.redirect: a URL is required.');
                return;
            }
            // Validate it's a PortPos domain before redirecting.
            var okHosts = ['portpos.com', 'portwallet.com', 'ppv2.portpos.com'];
            try {
                var parsed = new URL(url);
                var matched = okHosts.some(function (h) {
                    return parsed.hostname === h || parsed.hostname.endsWith('.' + h);
                });
                if (!matched) {
                    console.warn('SHF_PortPos.redirect: unexpected host', parsed.hostname);
                }
            } catch (e) {
                console.error('SHF_PortPos.redirect: invalid URL', url);
                return;
            }
            window.location.href = url;
        },

        /**
         * Navigate back, falling back to a URL if history is empty.
         *
         * @param {string} [fallback]
         */
        back: function (fallback) {
            if (window.history.length > 1) {
                window.history.back();
            } else if (fallback) {
                window.location.href = fallback;
            }
        },

        /**
         * Format an amount as a fixed-2-decimal string.
         *
         * @param {number|string} n
         * @returns {string}
         */
        formatAmount: function (n) {
            var num = parseFloat(n) || 0;
            return num.toFixed(2);
        },

        /**
         * Validate the minimum donation amount (10 BDT).
         *
         * @param {number|string} n
         * @returns {boolean}
         */
        isAmountValid: function (n) {
            var num = parseFloat(n) || 0;
            return num >= 10;
        }
    };

    window.SHF_PortPos = SHF_PortPos;
})(window);