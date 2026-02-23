import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('[data-collapse-toggle]');

    toggles.forEach(toggle => {
        toggle.addEventListener('click', function () {
            const targetId = this.getAttribute('data-collapse-toggle');
            const target = document.getElementById(targetId);
            const icon = this.querySelector('[data-accordion-icon]');

            if (target) {
                target.classList.toggle('hidden');

                // Rotate icon if it exists
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
            }
        });
    });

    // Responsive utilities
    initResponsiveFeatures();
});

function initResponsiveFeatures() {
    // Handle mobile menu initialization
    const mobileMenus = document.querySelectorAll('[data-mobile-menu]');
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const mobileMenu = document.querySelector('[x-data*="mobileMenuOpen"]');
        if (mobileMenu && window.innerWidth < 769) {
            const sidebar = document.querySelector('aside');
            const menuButton = document.querySelector('[data-mobile-menu-trigger]');
            
            if (sidebar && !sidebar.contains(event.target) && 
                menuButton && !menuButton.contains(event.target)) {
                // Close menu through Alpine.js
                if (window.Alpine) {
                    const component = window.Alpine.$data(event.target.closest('[x-data]'));
                    if (component && component.mobileMenuOpen) {
                        component.mobileMenuOpen = false;
                    }
                }
            }
        }
    });

    // Handle responsive table improvements
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        // Add touch-action for better mobile scrolling
        if (table.parentElement.classList.contains('overflow-x-auto')) {
            table.parentElement.style.touchAction = 'pan-x';
        }
    });

    // Optimize modal for mobile
    const modals = document.querySelectorAll('[role="dialog"], .modal');
    modals.forEach(modal => {
        if (window.innerWidth < 768) {
            modal.classList.add('modal-responsive');
        }
    });

    // Handle responsive form inputs
    const formInputs = document.querySelectorAll('input, textarea, select');
    formInputs.forEach(input => {
        // Prevent zoom on focus for iOS
        if (parseFloat(window.getComputedStyle(input).fontSize) < 16) {
            input.style.fontSize = '16px';
        }
    });

    // Smart resize handler
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            handleResponsiveResize();
        }, 250);
    });
}

function handleResponsiveResize() {
    const isMobile = window.innerWidth < 769;
    
    // Update sidebar state based on screen size
    const sidebarComponents = document.querySelectorAll('[x-data*="sidebarOpen"]');
    sidebarComponents.forEach(component => {
        if (window.Alpine) {
            const alpineData = window.Alpine.$data(component);
            if (alpineData) {
                alpineData.sidebarOpen = !isMobile;
                if (isMobile) {
                    alpineData.mobileMenuOpen = false;
                }
            }
        }
    });

    // Adjust modals
    const modals = document.querySelectorAll('[role="dialog"], .modal');
    modals.forEach(modal => {
        if (isMobile) {
            modal.classList.add('modal-responsive');
        } else {
            modal.classList.remove('modal-responsive');
        }
    });
}

// Export for global use
window.initResponsiveFeatures = initResponsiveFeatures;
