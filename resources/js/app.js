import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// ── GENERIC AJAX SEARCH & FILTER SYSTEM ────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const initAjaxSearch = () => {
        const forms = document.querySelectorAll('.ajax-search-form');
        forms.forEach(form => {
            const targetSelector = form.getAttribute('data-target') || '#search-results';
            const targetEl = document.querySelector(targetSelector);
            if (!targetEl) return;

            let debounceTimer = null;

            // Handle text input debouncing (300ms)
            const inputs = form.querySelectorAll('input[type="text"], input[type="search"]');
            inputs.forEach(input => {
                input.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        form.dispatchEvent(new Event('submit', { cancelable: true }));
                    }, 300);
                });
            });

            // Handle dropdown selects immediately
            const selects = form.querySelectorAll('select');
            selects.forEach(select => {
                select.addEventListener('change', () => {
                    form.dispatchEvent(new Event('submit', { cancelable: true }));
                });
            });

            // Intercept form submit and fetch via AJAX
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(form);
                const params = new URLSearchParams();
                for (const [key, value] of formData.entries()) {
                    if (value !== '') params.append(key, value);
                }
                const queryString = params.toString();
                const actionUrl = form.getAttribute('action') || window.location.pathname;
                const fetchUrl = actionUrl + (queryString ? '?' + queryString : '');

                // Apply opacity transition to signify loading
                targetEl.style.opacity = '0.4';
                targetEl.style.transition = 'opacity 0.2s';

                fetch(fetchUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.querySelector(targetSelector);
                    if (newContent) {
                        targetEl.innerHTML = newContent.innerHTML;
                        window.history.pushState(null, '', fetchUrl);
                    }
                    targetEl.style.opacity = '1';
                    // Rebind pagination links in the new content
                    bindPaginationLinks(targetSelector);
                })
                .catch(err => {
                    console.error('AJAX Search error:', err);
                    targetEl.style.opacity = '1';
                });
            });
        });
    };

    const bindPaginationLinks = (targetSelector) => {
        const targetEl = document.querySelector(targetSelector);
        if (!targetEl) return;

        // Intercept clicks on links inside the target container (e.g. pagination)
        const links = targetEl.querySelectorAll('a');
        links.forEach(link => {
            const href = link.getAttribute('href');
            if (href && (href.includes('page=') || href.includes('search=') || href.includes('role=') || href.includes('category=') || href.includes('tier='))) {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    targetEl.style.opacity = '0.4';
                    fetch(href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newContent = doc.querySelector(targetSelector);
                        if (newContent) {
                            targetEl.innerHTML = newContent.innerHTML;
                            window.history.pushState(null, '', href);
                        }
                        targetEl.style.opacity = '1';
                        // Rebind recursively on the updated content
                        bindPaginationLinks(targetSelector);
                    })
                    .catch(err => {
                        console.error('AJAX Pagination error:', err);
                        targetEl.style.opacity = '1';
                    });
                });
            }
        });
    };

    // Initialize searches and page bindings
    initAjaxSearch();
    const forms = document.querySelectorAll('.ajax-search-form');
    forms.forEach(form => {
        const targetSelector = form.getAttribute('data-target') || '#search-results';
        bindPaginationLinks(targetSelector);
    });
});
