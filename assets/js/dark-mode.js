/**
 * Dark Mode Toggle with localStorage
 * Vanilla JavaScript (no jQuery)
 *
 * @package WPTravel
 * @since 1.0.0
 */

(function() {
    'use strict';

    // Initialize dark mode based on user preference or system preference
    function initDarkMode() {
        const darkMode = localStorage.getItem('wptravel_dark_mode');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (darkMode === 'enabled' || (darkMode === null && systemPrefersDark)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }

    // Toggle dark mode
    function toggleDarkMode() {
        const isDark = document.documentElement.classList.contains('dark');

        if (isDark) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('wptravel_dark_mode', 'disabled');
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('wptravel_dark_mode', 'enabled');
        }

        // Update button icon
        updateToggleButton();

        // Dispatch custom event for other scripts
        const event = new CustomEvent('wptravel:darkModeToggle', {
            detail: { isDark: !isDark }
        });
        document.dispatchEvent(event);
    }

    // Update toggle button icon
    function updateToggleButton() {
        const button = document.getElementById('dark-mode-toggle');
        if (!button) return;

        const isDark = document.documentElement.classList.contains('dark');
        const icon = button.querySelector('svg');

        if (icon) {
            if (isDark) {
                // Show sun icon (light mode)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>';
            } else {
                // Show moon icon (dark mode)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>';
            }
        }

        // Update ARIA label
        button.setAttribute(
            'aria-label',
            isDark ? 'Switch to light mode' : 'Switch to dark mode'
        );
    }

    // Create dark mode toggle button
    function createToggleButton() {
        // Check if button already exists
        if (document.getElementById('dark-mode-toggle')) {
            return;
        }

        const button = document.createElement('button');
        button.id = 'dark-mode-toggle';
        button.className = 'dark-mode-toggle';
        button.setAttribute('aria-label', 'Toggle dark mode');
        button.setAttribute('type', 'button');

        const isDark = document.documentElement.classList.contains('dark');

        button.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                ${isDark
                    ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>'
                    : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>'
                }
            </svg>
        `;

        button.addEventListener('click', toggleDarkMode);

        // Add keyboard support
        button.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDarkMode();
            }
        });

        document.body.appendChild(button);
    }

    // Listen for system color scheme changes
    function watchSystemPreference() {
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

        // Only auto-update if user hasn't set a preference
        mediaQuery.addEventListener('change', function(e) {
            if (localStorage.getItem('wptravel_dark_mode') === null) {
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
                updateToggleButton();
            }
        });
    }

    // Initialize immediately to prevent flash
    initDarkMode();

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            createToggleButton();
            watchSystemPreference();
        });
    } else {
        createToggleButton();
        watchSystemPreference();
    }

    // Expose functions globally for debugging
    window.wptravelDarkMode = {
        toggle: toggleDarkMode,
        enable: function() {
            document.documentElement.classList.add('dark');
            localStorage.setItem('wptravel_dark_mode', 'enabled');
            updateToggleButton();
        },
        disable: function() {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('wptravel_dark_mode', 'disabled');
            updateToggleButton();
        },
        reset: function() {
            localStorage.removeItem('wptravel_dark_mode');
            initDarkMode();
            updateToggleButton();
        }
    };
})();
