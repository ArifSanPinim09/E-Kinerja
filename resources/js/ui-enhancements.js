/**
 * UI/UX Enhancements JavaScript
 * Handles loading states, accessibility, and interactive features
 */

// Loading state management
window.UIEnhancements = {
    /**
     * Show loading overlay
     */
    showLoading(message = 'Memuat data...') {
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.className = 'loading-overlay';
        overlay.innerHTML = `
            <div class="loading-overlay-content">
                <div class="spinner"></div>
                <p class="text-gray-700 dark:text-gray-300 font-medium">${message}</p>
            </div>
        `;
        document.body.appendChild(overlay);
    },

    /**
     * Hide loading overlay
     */
    hideLoading() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.remove();
        }
    },

    /**
     * Show button loading state
     */
    setButtonLoading(button, loading = true) {
        if (loading) {
            button.disabled = true;
            button.classList.add('btn-loading');
            button.dataset.originalText = button.textContent;
            button.textContent = 'Memproses...';
        } else {
            button.disabled = false;
            button.classList.remove('btn-loading');
            if (button.dataset.originalText) {
                button.textContent = button.dataset.originalText;
            }
        }
    },

    /**
     * Update progress bar
     */
    updateProgress(progressBar, percentage) {
        const fill = progressBar.querySelector('.progress-bar-fill');
        if (fill) {
            fill.style.width = `${percentage}%`;
        }
    },

    /**
     * Initialize tooltips
     */
    initTooltips() {
        // Tooltips are handled by CSS hover states
        // This function can be extended for more complex tooltip behavior
    },

    /**
     * Handle form submission with loading state
     */
    handleFormSubmit(form) {
        form.addEventListener('submit', (e) => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                this.setButtonLoading(submitButton, true);
            }
        });
    },

    /**
     * Initialize all forms with loading states
     */
    initForms() {
        document.querySelectorAll('form').forEach(form => {
            this.handleFormSubmit(form);
        });
    },

    /**
     * Announce message to screen readers
     */
    announceToScreenReader(message, priority = 'polite') {
        const announcement = document.createElement('div');
        announcement.setAttribute('role', 'status');
        announcement.setAttribute('aria-live', priority);
        announcement.className = 'sr-only';
        announcement.textContent = message;
        document.body.appendChild(announcement);

        // Remove after announcement
        setTimeout(() => {
            announcement.remove();
        }, 1000);
    },

    /**
     * Handle print functionality
     */
    initPrint() {
        // Add print date to footer
        window.addEventListener('beforeprint', () => {
            const footer = document.querySelector('.print-footer');
            if (footer) {
                footer.setAttribute('data-print-date', new Date().toLocaleString('id-ID'));
            }
        });
    },

    /**
     * Initialize responsive table handling
     */
    initResponsiveTables() {
        const tables = document.querySelectorAll('.table-responsive table');
        tables.forEach(table => {
            // Add role attributes for accessibility
            table.setAttribute('role', 'table');

            // Handle horizontal scroll on mobile
            const wrapper = table.closest('.table-responsive');
            if (wrapper) {
                wrapper.addEventListener('scroll', () => {
                    // Could add scroll indicators here
                });
            }
        });
    },

    /**
     * Initialize all UI enhancements
     */
    init() {
        this.initTooltips();
        this.initForms();
        this.initPrint();
        this.initResponsiveTables();

        console.log('UI Enhancements initialized');
    }
};

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.UIEnhancements.init();
    });
} else {
    window.UIEnhancements.init();
}

// Export for use in other scripts
export default window.UIEnhancements;
