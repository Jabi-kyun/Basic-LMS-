(function() {
    // Apply theme immediately to prevent flash of wrong theme
    const savedTheme = localStorage.getItem('lms-theme');
    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    if (savedTheme === 'dark' || (!savedTheme && systemDark)) {
        document.documentElement.setAttribute('data-theme', 'dark');
    } else {
        document.documentElement.setAttribute('data-theme', 'light');
    }

    // Initialize button after DOM loads
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('theme-toggle-btn');
        if (!btn) return;

        const updateButton = () => {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            btn.textContent = isDark ? '☀️ Light Mode' : ' Dark Mode';
            btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        };

        btn.addEventListener('click', function() {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('lms-theme', next);
            updateButton();
        });

        updateButton();
    });
})();