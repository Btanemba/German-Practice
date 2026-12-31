document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('reviews_container');
    const form = document.getElementById('review_form');
    const compose = document.getElementById('review_compose');
    const status = document.getElementById('review_status');
    const moreButton = document.getElementById('reviews_more');
    const previewCount = 3;
    let allReviews = [];

    function showMessage(message) {
        const paragraph = document.createElement('p');
        paragraph.className = 'reviews-message';
        paragraph.textContent = message;
        container.replaceChildren(paragraph);
    }

    function makeReview(review) {
        const card = document.createElement('article');
        card.className = 'review-card';

        const quote = document.createElement('span');
        quote.className = 'review-card-quote';
        quote.setAttribute('aria-hidden', 'true');
        quote.textContent = '\u201c';

        const text = document.createElement('p');
        text.className = 'review-card-text';
        text.textContent = review.review_text;

        const author = document.createElement('div');
        author.className = 'review-card-author';
        const avatar = document.createElement('span');
        avatar.className = 'review-card-avatar';
        avatar.setAttribute('aria-hidden', 'true');
        avatar.textContent = (review.first_name || '').trim().charAt(0).toUpperCase();
        const details = document.createElement('div');
        const name = document.createElement('strong');
        name.textContent = `${review.first_name} ${review.last_name}`;
        const date = document.createElement('time');
        date.dateTime = review.created_at;
        date.textContent = new Date(review.created_at).toLocaleDateString();
        details.append(name, date);
        author.append(avatar, details);
        card.append(quote, text, author);
        return card;
    }

    function renderReviews(showAll) {
        const reviews = showAll ? allReviews : allReviews.slice(0, previewCount);
        container.replaceChildren(...reviews.map(makeReview));
        moreButton.hidden = allReviews.length <= previewCount;
        moreButton.setAttribute('aria-expanded', String(showAll));
        moreButton.textContent = showAll ? moreButton.dataset.less : moreButton.dataset.more;
    }

    moreButton.addEventListener('click', function () {
        renderReviews(moreButton.getAttribute('aria-expanded') !== 'true');
    });

    fetch(container.dataset.url, { headers: { Accept: 'application/json' } })
        .then(response => {
            if (!response.ok) throw new Error(`Failed to load reviews: ${response.status}`);
            return response.json();
        })
        .then(reviews => {
            if (reviews.length === 0) {
                showMessage(container.dataset.empty);
                return;
            }
            allReviews = reviews;
            renderReviews(false);
        })
        .catch(error => {
            console.error(error);
            showMessage(container.dataset.error);
        });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        button.disabled = true;
        button.textContent = form.dataset.sending;
        status.textContent = '';
        status.classList.remove('is-error');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (!response.ok || !data.success) {
                status.classList.add('is-error');
                status.textContent = data.message || form.dataset.error;
                return;
            }
            form.reset();
            compose.open = false;
            status.textContent = data.message;
            compose.querySelector('summary').focus();
        } catch (error) {
            console.error(error);
            status.classList.add('is-error');
            status.textContent = form.dataset.error;
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });
});
