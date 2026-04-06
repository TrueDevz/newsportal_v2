document.addEventListener('DOMContentLoaded', () => {
    const searchForm = document.querySelector('[data-live-search]');
    if (!searchForm) return;

    const input = searchForm.querySelector('input[name="q"]');
    const resultsBox = searchForm.querySelector('[data-search-results]');
    if (!input || !resultsBox) return;

    let timer = null;

    const hideBox = () => {
        resultsBox.classList.add('d-none');
        resultsBox.innerHTML = '';
    };

    const showItems = (items) => {
        if (!Array.isArray(items) || items.length === 0) {
            hideBox();
            return;
        }

        resultsBox.innerHTML = '';
        items.forEach((item) => {
            const link = document.createElement('a');
            link.className = 'search-suggestion-item d-block px-3 py-2 text-decoration-none border-bottom';
            link.href = item.url;

            const title = document.createElement('div');
            title.className = 'fw-semibold text-dark';
            title.textContent = item.title;

            const meta = document.createElement('div');
            meta.className = 'small text-secondary';
            meta.textContent = 'Open article';

            link.appendChild(title);
            link.appendChild(meta);
            resultsBox.appendChild(link);
        });
        resultsBox.classList.remove('d-none');
    };

    input.addEventListener('input', () => {
        const query = input.value.trim();
        if (timer) clearTimeout(timer);

        if (query.length < 2) {
            hideBox();
            return;
        }

        timer = setTimeout(async () => {
            try {
                const response = await fetch(`${searchForm.dataset.suggestUrl}?q=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) {
                    hideBox();
                    return;
                }
                const payload = await response.json();
                showItems(payload.results || []);
            } catch (_error) {
                hideBox();
            }
        }, 180);
    });

    document.addEventListener('click', (event) => {
        if (!searchForm.contains(event.target)) {
            hideBox();
        }
    });

    input.addEventListener('focus', () => {
        if (resultsBox.innerHTML.trim() !== '') {
            resultsBox.classList.remove('d-none');
        }
    });
});
