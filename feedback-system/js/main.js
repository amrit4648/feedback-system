// Anonymous Feedback System — Main JS

document.addEventListener('DOMContentLoaded', function () {

    // --- STAR RATING LABELS ---
    const ratingLabels = {
        1: '😟 Poor',
        2: '😐 Below Average',
        3: '🙂 Average',
        4: '😊 Good',
        5: '🤩 Excellent'
    };

    const stars = document.querySelectorAll('.star-rating input[type="radio"]');
    const ratingText = document.getElementById('ratingText');

    stars.forEach(function (star) {
        star.addEventListener('change', function () {
            if (ratingText) {
                ratingText.textContent = ratingLabels[this.value] || '';
            }
        });
    });

    // Show label for pre-selected rating (on error re-render)
    const checkedStar = document.querySelector('.star-rating input[type="radio"]:checked');
    if (checkedStar && ratingText) {
        ratingText.textContent = ratingLabels[checkedStar.value] || '';
    }

    // --- COMMENT CHARACTER COUNTER ---
    const commentsBox = document.getElementById('comments');
    const charCount   = document.getElementById('charCount');

    if (commentsBox && charCount) {
        commentsBox.addEventListener('input', function () {
            const len = this.value.length;
            charCount.textContent = len + ' / 1000';
            charCount.style.color = len > 900 ? '#dc2626' : '#64748b';
        });
        // Init
        charCount.textContent = (commentsBox.value.length) + ' / 1000';
    }

    // --- FORM VALIDATION ---
    const form = document.getElementById('feedbackForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            const category = document.getElementById('category').value;
            const subject  = document.getElementById('subject').value.trim();
            const rating   = document.querySelector('.star-rating input[type="radio"]:checked');

            let errors = [];
            if (!category) errors.push('Please select a category.');
            if (!subject)  errors.push('Please enter a subject or name.');
            if (!rating)   errors.push('Please select a star rating.');

            if (errors.length > 0) {
                e.preventDefault();
                // Remove existing error if any
                const old = document.getElementById('js-error');
                if (old) old.remove();

                const div = document.createElement('div');
                div.id = 'js-error';
                div.className = 'alert alert-danger';
                div.innerHTML = '⚠️ ' + errors.join('<br>⚠️ ');
                form.insertBefore(div, form.firstChild);
                div.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    // --- AUTO-DISMISS ALERTS ---
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(function (a) {
        setTimeout(function () {
            a.style.transition = 'opacity 0.5s';
            a.style.opacity = '0';
            setTimeout(function () { a.remove(); }, 500);
        }, 5000);
    });

});
