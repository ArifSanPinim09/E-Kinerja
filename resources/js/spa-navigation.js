/**
 * SPA Navigation System
 * Handles AJAX-based page navigation without full page reload
 */

class SPANavigation {
    constructor() {
        this.mainContent = null;
        this.isNavigating = false;
        this.currentUrl = window.location.href;
        this.cache = new Map();
        this.maxCacheSize = 10;

        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setup());
        } else {
            this.setup();
        }
    }

    setup() {
        this.mainContent = document.getElementById('main-content');

        if (!this.mainContent) {
            console.warn('Main content element not found. SPA navigation disabled.');
            return;
        }

        // Intercept all navigation links
        this.interceptLinks();

        // Intercept form submissions
        this.interceptForms();

        // Handle browser back/forward buttons
        window.addEventListener('popstate', (e) => this.handlePopState(e));

        // Save initial state
        history.replaceState({ url: this.currentUrl }, '', this.currentUrl);
    }

    interceptLinks() {
        // Use event delegation for better performance
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');

            if (!link) return;

            // Check if link should be handled by SPA
            if (this.shouldInterceptLink(link)) {
                e.preventDefault();
                this.navigateTo(link.href);
            }
        });
    }

    shouldInterceptLink(link) {
        // Don't intercept if:
        // - Link has target attribute
        // - Link is external
        // - Link has data-no-spa attribute
        // - Link is logout or special action
        // - Ctrl/Cmd/Shift key is pressed

        if (link.target && link.target !== '_self') return false;
        if (link.hasAttribute('data-no-spa')) return false;
        if (link.href.includes('/logout')) return false;
        if (link.href.includes('#')) return false;
        if (link.download) return false;

        // Check if same origin
        const linkUrl = new URL(link.href);
        if (linkUrl.origin !== window.location.origin) return false;

        return true;
    }

    interceptForms() {
        // Intercept GET form submissions (search, filters)
        document.addEventListener('submit', (e) => {
            const form = e.target;

            if (form.method.toLowerCase() === 'get' && !form.hasAttribute('data-no-spa')) {
                e.preventDefault();

                const formData = new FormData(form);
                const params = new URLSearchParams(formData);

                // Get form action properly
                let formAction = form.getAttribute('action') || window.location.pathname;

                // Build URL with query parameters
                const url = `${formAction}?${params.toString()}`;

                this.navigateTo(url);
            }
        });
    }

    async navigateTo(url, addToHistory = true) {
        if (this.isNavigating) return;
        if (url === this.currentUrl) return;

        this.isNavigating = true;

        try {
            // Show loading state
            this.showLoadingState();

            // Check cache first
            let html;
            if (this.cache.has(url)) {
                html = this.cache.get(url);
            } else {
                html = await this.fetchPage(url);
                this.cacheContent(url, html);
            }

            // Update content
            this.updateContent(html);

            // Update URL
            if (addToHistory) {
                history.pushState({ url }, '', url);
            }

            this.currentUrl = url;

            // Update active menu items (after content is updated)
            this.updateActiveMenuItems();

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Close mobile sidebar if open
            if (window.Alpine && window.Alpine.store('sidebar')) {
                window.Alpine.store('sidebar').setMobileOpen(false);
            }

        } catch (error) {
            console.error('Navigation error:', error);
            this.showError('Gagal memuat halaman. Silakan coba lagi.');

            // Fallback to normal navigation
            window.location.href = url;
        } finally {
            this.isNavigating = false;
            this.hideLoadingState();
        }
    }

    async fetchPage(url) {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-SPA-Request': 'true'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        const html = await response.text();
        return html;
    }

    updateContent(html) {
        // Create temporary container
        const temp = document.createElement('div');
        temp.innerHTML = html;

        // Extract main content
        const newContent = temp.querySelector('#main-content');

        if (newContent) {
            // Replace content
            this.mainContent.innerHTML = newContent.innerHTML;

            // Update page title
            this.updatePageTitle(temp);

            // Re-initialize components
            this.reinitializeComponents();
        } else {
            // If no main-content found, replace entire body (fallback)
            throw new Error('Main content not found in response');
        }
    }

    updatePageTitle(tempContainer) {
        // Extract title from the fetched page
        const newTitle = tempContainer.querySelector('title');
        if (newTitle) {
            document.title = newTitle.textContent;
        }
    }

    reinitializeComponents() {
        // Re-initialize Alpine.js components
        if (window.Alpine) {
            // Find all Alpine components in new content
            this.mainContent.querySelectorAll('[x-data]').forEach(el => {
                if (!el._x_dataStack) {
                    window.Alpine.initTree(el);
                }
            });
        }

        // Re-initialize search debounce
        if (window.initSearchDebounce) {
            window.initSearchDebounce();
        }

        // Re-initialize highlight search terms
        if (window.highlightSearchTerms) {
            window.highlightSearchTerms();
        }

        // Re-initialize flatpickr
        this.reinitializeFlatpickr();

        // Dispatch custom event for other scripts (including charts and sidebar)
        document.dispatchEvent(new CustomEvent('spa:contentLoaded', {
            detail: { content: this.mainContent }
        }));
    }

    reinitializeFlatpickr() {
        if (window.flatpickr) {
            this.mainContent.querySelectorAll('[data-flatpickr]').forEach(el => {
                window.flatpickr(el, {
                    // Add your flatpickr config here
                });
            });
        }
    }

    showLoadingState() {
        // Add progress bar
        const progressBar = document.createElement('div');
        progressBar.id = 'spa-progress-bar';
        progressBar.className = 'spa-progress-bar';
        document.body.appendChild(progressBar);

        // Add loading class to main content
        this.mainContent.classList.add('spa-loading');
    }

    hideLoadingState() {
        // Remove progress bar
        const progressBar = document.getElementById('spa-progress-bar');
        if (progressBar) {
            setTimeout(() => progressBar.remove(), 300);
        }

        // Remove loading class
        this.mainContent.classList.remove('spa-loading');

        // Add enter animation
        this.mainContent.classList.add('spa-content-enter');
        setTimeout(() => {
            this.mainContent.classList.remove('spa-content-enter');
        }, 300);
    }

    showError(message) {
        // Show toast notification if available
        if (window.showToast) {
            window.showToast(message, 'error');
        } else {
            alert(message);
        }
    }

    handlePopState(e) {
        if (e.state && e.state.url) {
            this.navigateTo(e.state.url, false);
        }
    }

    updateActiveMenuItems() {
        // Update sidebar active states
        const currentPath = window.location.pathname;

        // Force Alpine.js to re-evaluate the sidebar state
        if (window.Alpine) {
            // Trigger Alpine.js reactivity by dispatching a custom event
            const sidebar = document.getElementById('sidebar');
            if (sidebar && sidebar.__x) {
                // Get Alpine component data
                const alpineData = Alpine.$data(sidebar);
                if (alpineData && typeof alpineData.isActive === 'function') {
                    // Force re-evaluation by updating a dummy property
                    Alpine.nextTick(() => {
                        // This will trigger Alpine's reactivity system
                        sidebar.dispatchEvent(new CustomEvent('spa-navigation-complete'));
                    });
                }
            }
        }

        // Also manually update classes as fallback
        // Remove all active classes from menu items
        document.querySelectorAll('.menu-item, .menu-dropdown-item').forEach(item => {
            item.classList.remove('menu-item-active', 'menu-dropdown-item-active');
            item.classList.add('menu-item-inactive', 'menu-dropdown-item-inactive');
        });

        // Remove all active classes from icons
        document.querySelectorAll('aside#sidebar span[class*="menu-item-icon"]').forEach(icon => {
            icon.classList.remove('menu-item-icon-active');
            icon.classList.add('menu-item-icon-inactive');
        });

        // Add active class to current item and its icon
        let foundActive = false;
        document.querySelectorAll('aside#sidebar a[href], aside#sidebar button.menu-item').forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPath || href === window.location.pathname) {
                const menuItem = link.classList.contains('menu-item') ? link : link.closest('.menu-item, .menu-dropdown-item');
                if (menuItem) {
                    menuItem.classList.remove('menu-item-inactive', 'menu-dropdown-item-inactive');
                    menuItem.classList.add(
                        menuItem.classList.contains('menu-dropdown-item') ?
                        'menu-dropdown-item-active' : 'menu-item-active'
                    );

                    // Update icon state
                    const icon = menuItem.querySelector('span[class*="menu-item-icon"]');
                    if (icon) {
                        icon.classList.remove('menu-item-icon-inactive');
                        icon.classList.add('menu-item-icon-active');
                    }

                    // If this is a submenu item, also activate its parent
                    if (menuItem.classList.contains('menu-dropdown-item')) {
                        const parentButton = menuItem.closest('ul').previousElementSibling;
                        if (parentButton && parentButton.classList.contains('menu-item')) {
                            parentButton.classList.remove('menu-item-inactive');
                            parentButton.classList.add('menu-item-active');

                            const parentIcon = parentButton.querySelector('span[class*="menu-item-icon"]');
                            if (parentIcon) {
                                parentIcon.classList.remove('menu-item-icon-inactive');
                                parentIcon.classList.add('menu-item-icon-active');
                            }
                        }
                    }

                    foundActive = true;
                }
            }
        });

        // Force a repaint to ensure CSS changes are applied
        if (foundActive) {
            document.getElementById('sidebar')?.offsetHeight;
        }
    }

    cacheContent(url, html) {
        // Implement LRU cache
        if (this.cache.size >= this.maxCacheSize) {
            const firstKey = this.cache.keys().next().value;
            this.cache.delete(firstKey);
        }
        this.cache.set(url, html);
    }

    clearCache() {
        this.cache.clear();
    }
}

// Initialize SPA Navigation
let spaNav;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        spaNav = new SPANavigation();
        window.spaNav = spaNav;
    });
} else {
    spaNav = new SPANavigation();
    window.spaNav = spaNav;
}

export default SPANavigation;

// Export for use in other modules
export { spaNav };
