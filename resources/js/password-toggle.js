/**
 * Password Toggle Visibility
 * Handles show/hide password functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all password toggle buttons
    const toggleButtons = document.querySelectorAll('[data-password-toggle]');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-password-toggle');
            const input = document.getElementById(targetId);
            const iconShow = this.querySelector('[data-icon="show"]');
            const iconHide = this.querySelector('[data-icon="hide"]');

            if (input && iconShow && iconHide) {
                if (input.type === 'password') {
                    input.type = 'text';
                    iconShow.classList.add('hidden');
                    iconHide.classList.remove('hidden');
                } else {
                    input.type = 'password';
                    iconShow.classList.remove('hidden');
                    iconHide.classList.add('hidden');
                }
            }
        });
    });
});
