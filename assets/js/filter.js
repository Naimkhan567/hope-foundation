/**
 * Filter chips for job archive and story class filter.
 *
 * Handles both:
 *   - Job type filter (from archive-job.php)
 *   - Story class filter (from page-stories.php)
 *
 * Falls back gracefully when either set of chips is absent.
 *
 * @package StudentHope
 */
(function () {
    'use strict';

    /* ===== Job type filter ===== */
    var jobInputs = document.querySelectorAll('input[name="job-filter"]');
    var jobGrid = document.getElementById('shf-job-grid');

    if (jobInputs.length && jobGrid) {
        var jobCards = jobGrid.querySelectorAll('[data-type]');

        function applyJobFilter(val) {
            jobCards.forEach(function (card) {
                var show = (val === 'all') || (card.getAttribute('data-type') === val);
                card.style.display = show ? '' : 'none';
            });
        }

        jobInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                if (input.checked) applyJobFilter(input.value);
            });
        });

        /* Apply initial state */
        var initial = document.querySelector('input[name="job-filter"]:checked');
        if (initial) applyJobFilter(initial.value);
    }

    /* ===== Story class filter ===== */
    var storyInputs = document.querySelectorAll('input[name="story-filter"], .chips input[name="f"]');
    var storyGrid = document.querySelector('#stories .g4, [data-shf-stories-grid]');

    if (storyInputs.length && storyGrid) {
        var storyCards = storyGrid.querySelectorAll('article, .pol');

        function getCardClass(card) {
            /* Prefer explicit data-class attribute if present. */
            if (card.dataset && card.dataset.class) {
                return parseInt(card.dataset.class, 10) || null;
            }
            /* Otherwise extract from text — "Class 9" or "· Class 9". */
            var text = card.textContent || '';
            var match = text.match(/Class\s+(\d+)/i);
            return match ? parseInt(match[1], 10) : null;
        }

        function applyStoryFilter(val) {
            storyCards.forEach(function (card) {
                var cls = getCardClass(card);
                var show = false;

                if (val === 'all' || val === 'a') {
                    show = true;
                } else if ((val === '1-5' || val === 'b') && cls !== null && cls >= 1 && cls <= 5) {
                    show = true;
                } else if ((val === '6-10' || val === 'c') && cls !== null && cls >= 6 && cls <= 10) {
                    show = true;
                }

                card.style.display = show ? '' : 'none';
            });
        }

        storyInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                if (input.checked) applyStoryFilter(input.value || input.id);
            });
        });

        var initialStory = document.querySelector('.chips input[name="f"]:checked, input[name="story-filter"]:checked');
        if (initialStory) applyStoryFilter(initialStory.value || initialStory.id);
    }
})();