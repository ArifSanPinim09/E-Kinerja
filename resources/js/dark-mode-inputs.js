// Dark Mode Input Handler
document.addEventListener('DOMContentLoaded', function() {
    function updateInputStyles() {
        const isDark = document.documentElement.classList.contains('dark');
        const inputs = document.querySelectorAll('input[type="date"]:not(.activity-log-date-input), input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea');

        inputs.forEach(input => {
            if (isDark) {
                input.style.backgroundColor = '#1a222c';
                input.style.color = '#ffffff';
                if (input.type === 'date') {
                    input.style.colorScheme = 'dark';
                }
            } else {
                input.style.backgroundColor = '#ffffff';
                input.style.color = '#000000';
                if (input.type === 'date') {
                    input.style.colorScheme = 'light';
                }
            }
        });

        // Handle activity log date inputs separately
        const activityLogDateInputs = document.querySelectorAll('.activity-log-date-input');
        activityLogDateInputs.forEach(input => {
            if (isDark) {
                input.style.backgroundColor = '#374151'; // gray-700
                input.style.color = '#ffffff';
                input.style.colorScheme = 'dark';
            } else {
                input.style.backgroundColor = '#ffffff';
                input.style.color = '#000000';
                input.style.colorScheme = 'light';
            }
        });
    }

    // Initial update
    updateInputStyles();

    // Watch for dark mode changes
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'class') {
                updateInputStyles();
            }
        });
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });

    // Also listen for theme toggle button clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('[data-theme-toggle]') || e.target.closest('.theme-toggle')) {
            setTimeout(updateInputStyles, 100);
        }
    });
});
