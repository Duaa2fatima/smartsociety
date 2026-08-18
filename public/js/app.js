/**
 * SmartSociety Core UI Application Script
 * Controls Sidebar Toggle, Header Navbar, Light/Dark Mode, and Responsive Backdrops.
 */
document.addEventListener('DOMContentLoaded', function () {
    const htmlElement = document.documentElement;
    const toggleButtons = document.querySelectorAll('.button-toggle-menu');
    const lightDarkModeBtn = document.getElementById('light-dark-mode');

    // 1. Sidebar Toggle (Desktop & Mobile)
    function toggleSidebar() {
        const currentWidth = window.innerWidth;
        const currentSize = htmlElement.getAttribute('data-sidenav-size') || 'default';

        if (currentWidth >= 1140) {
            // Desktop: Toggle between default and condensed
            if (currentSize === 'condensed') {
                htmlElement.setAttribute('data-sidenav-size', 'default');
                sessionStorage.setItem('sidenav_size', 'default');
            } else {
                htmlElement.setAttribute('data-sidenav-size', 'condensed');
                sessionStorage.setItem('sidenav_size', 'condensed');
            }
        } else {
            // Mobile & Tablet: Toggle sidebar-enable offcanvas class
            const isEnabled = htmlElement.classList.toggle('sidebar-enable');
            document.body.classList.toggle('sidebar-enable', isEnabled);
            manageBackdrop(isEnabled);
        }
    }

    // Attach click listeners to all toggle buttons
    toggleButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            toggleSidebar();
        });
    });

    // 2. Mobile Backdrop Management
    function manageBackdrop(show) {
        let backdrop = document.getElementById('custom-sidebar-backdrop');
        if (show) {
            if (!backdrop) {
                backdrop = document.createElement('div');
                backdrop.id = 'custom-sidebar-backdrop';
                backdrop.className = 'offcanvas-backdrop fade show';
                backdrop.style.zIndex = '1050';
                document.body.appendChild(backdrop);
                backdrop.addEventListener('click', function () {
                    htmlElement.classList.remove('sidebar-enable');
                    document.body.classList.remove('sidebar-enable');
                    manageBackdrop(false);
                });
            }
        } else {
            if (backdrop) {
                backdrop.remove();
            }
        }
    }

    // 3. Theme Toggle (Light / Dark Mode)
    function updateThemeIcon(theme) {
        if (!lightDarkModeBtn) return;
        const icon = lightDarkModeBtn.querySelector('i');
        if (icon) {
            if (theme === 'dark') {
                icon.className = 'ri-sun-line fs-20';
            } else {
                icon.className = 'ri-moon-line fs-20';
            }
        }
    }

    if (lightDarkModeBtn) {
        // Initialize icon according to active theme
        const activeTheme = htmlElement.getAttribute('data-bs-theme') || 'light';
        updateThemeIcon(activeTheme);

        lightDarkModeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const currentTheme = htmlElement.getAttribute('data-bs-theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            htmlElement.setAttribute('data-bs-theme', newTheme);
            updateThemeIcon(newTheme);

            // Update session storage configuration
            try {
                let savedConfig = JSON.parse(sessionStorage.getItem('__CONFIG__') || '{}');
                savedConfig.theme = newTheme;
                sessionStorage.setItem('__CONFIG__', JSON.stringify(savedConfig));
            } catch (err) {
                // ignore storage errors
            }
        });
    }

    // 4. Responsive Window Resize Adjustment
    function handleResize() {
        const width = window.innerWidth;
        if (width <= 767) {
            htmlElement.setAttribute('data-sidenav-size', 'full');
        } else if (width > 767 && width <= 1140) {
            htmlElement.setAttribute('data-sidenav-size', 'condensed');
            htmlElement.classList.remove('sidebar-enable');
            document.body.classList.remove('sidebar-enable');
            manageBackdrop(false);
        } else {
            const savedSize = sessionStorage.getItem('sidenav_size') || 'default';
            htmlElement.setAttribute('data-sidenav-size', savedSize);
            htmlElement.classList.remove('sidebar-enable');
            document.body.classList.remove('sidebar-enable');
            manageBackdrop(false);
        }
    }

    window.addEventListener('resize', handleResize);
});
