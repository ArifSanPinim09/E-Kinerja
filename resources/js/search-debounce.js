/**
 * Search Debounce Utility
 * Reduces server requests by delaying search execution until user stops typing
 */

export function initSearchDebounce() {
    const searchInputs = document.querySelectorAll('[data-search-debounce]');

    searchInputs.forEach(input => {
        let debounceTimer;
        const delay = parseInt(input.dataset.searchDebounce) || 500; // Default 500ms
        const form = input.closest('form');

        if (!form) return;

        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(() => {
                form.submit();
            }, delay);
        });
    });
}

/**
 * Highlight search terms in results
 */
export function highlightSearchTerms() {
    const searchParam = new URLSearchParams(window.location.search).get('search');

    if (!searchParam || searchParam.trim() === '') return;

    const searchTerms = searchParam.trim().split(/\s+/);
    const highlightElements = document.querySelectorAll('[data-highlight-search]');

    highlightElements.forEach(element => {
        let html = element.innerHTML;

        searchTerms.forEach(term => {
            if (term.length < 2) return; // Skip very short terms

            const regex = new RegExp(`(${escapeRegex(term)})`, 'gi');
            html = html.replace(regex, '<mark class="bg-yellow-200 dark:bg-yellow-900/50 px-1 rounded">$1</mark>');
        });

        element.innerHTML = html;
    });
}

function escapeRegex(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initSearchDebounce();
        highlightSearchTerms();
    });
} else {
    initSearchDebounce();
    highlightSearchTerms();
}
