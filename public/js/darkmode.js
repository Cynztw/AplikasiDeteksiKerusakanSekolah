/**
 * Dark Mode Toggle Script
 */

(function() {
    const THEME_KEY = 'smartfix-theme';
    const DARK_THEME = 'dark';
    const LIGHT_THEME = 'light';
    
    // Initialize theme
    function initTheme() {
        let theme = localStorage.getItem(THEME_KEY);
        
        if (!theme) {
            // Check system preference
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                theme = DARK_THEME;
            } else {
                theme = LIGHT_THEME;
            }
        }
        
        applyTheme(theme);
    }
    
    // Apply theme to DOM
    function applyTheme(theme) {
        if (theme === DARK_THEME) {
            document.documentElement.setAttribute('data-theme', DARK_THEME);
            document.body.setAttribute('data-theme', DARK_THEME);
        } else {
            document.documentElement.removeAttribute('data-theme');
            document.body.removeAttribute('data-theme');
        }
        localStorage.setItem(THEME_KEY, theme);
        updateAllToggleButtons(theme);
    }
    
    // Update all theme toggle buttons
    function updateAllToggleButtons(theme) {
        const isDark = theme === DARK_THEME;
        const buttons = document.querySelectorAll('[id="theme-toggle"]');
        
        buttons.forEach(button => {
            if (isDark) {
                button.innerHTML = '<i class="fas fa-sun"></i>';
                button.setAttribute('title', 'Switch to Light Mode');
            } else {
                button.innerHTML = '<i class="fas fa-moon"></i>';
                button.setAttribute('title', 'Switch to Dark Mode');
            }
        });
    }
    
    // Toggle theme
    function toggleTheme() {
        const currentTheme = localStorage.getItem(THEME_KEY) || LIGHT_THEME;
        const newTheme = currentTheme === DARK_THEME ? LIGHT_THEME : DARK_THEME;
        applyTheme(newTheme);
    }
    
    // Setup event listeners
    function setupEventListeners() {
        const buttons = document.querySelectorAll('[id="theme-toggle"]');
        buttons.forEach(button => {
            button.addEventListener('click', toggleTheme);
        });
    }
    
    // Expose to window
    window.DarkMode = {
        init: initTheme,
        toggle: toggleTheme,
        set: applyTheme
    };
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initTheme();
            setupEventListeners();
        });
    } else {
        // DOM is already loaded
        setTimeout(() => {
            initTheme();
            setupEventListeners();
        }, 0);
    }
})();
