import './bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

// Sidebar Management
document.addEventListener('DOMContentLoaded', function() {
    // Toggle sidebar function
    window.toggleSidebar = function() {
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        const header = document.querySelector('.header');

        if (sidebar) {
            sidebar.classList.toggle('show');

            // Add overlay for mobile
            if (sidebar.classList.contains('show')) {
                addOverlay();
            } else {
                removeOverlay();
            }
        }
    };

    // Add overlay function
    function addOverlay() {
        if (!document.querySelector('.sidebar-overlay')) {
            const overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                /* Ensure overlay sits below Bootstrap modal backdrop (1040) to avoid blocking modal clicks */
                z-index: 1035;
                cursor: pointer;
            `;
            overlay.addEventListener('click', function() {
                toggleSidebar();
            });
            document.body.appendChild(overlay);
        }
    }

    // Remove overlay function
    function removeOverlay() {
        const overlay = document.querySelector('.sidebar-overlay');
        if (overlay) {
            overlay.remove();
        }
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.querySelector('.btn[onclick="toggleSidebar()"]');

        if (window.innerWidth <= 768 &&
            sidebar &&
            !sidebar.contains(event.target) &&
            !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('show');
            removeOverlay();
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.querySelector('.sidebar');
        if (window.innerWidth > 768) {
            sidebar.classList.remove('show');
            removeOverlay();
        }
    });

    // Add active class to current navigation item
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.sidebar .nav-link');

    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading states to forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Chargement...';
            }
        });
    });

    // Initialize tooltips
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Add fade-in animation to content (exclude .table to avoid adding transforms to containers
    // that may contain modals — transforms + overflow can clip fixed-position modals)
    const contentElements = document.querySelectorAll('.card, .alert');
    contentElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';

        setTimeout(() => {
            element.style.transition = 'all 0.5s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Enhanced table interactions
    const tables = document.querySelectorAll('.table');
    tables.forEach(table => {
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
                this.style.transition = 'transform 0.2s ease';
            });

            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    });

    // Modal enhancements
    // Move modal elements to document.body to avoid being clipped by parent containers
    // (parents with overflow:hidden or transforms cause fixed elements to be constrained).
    const modals = Array.from(document.querySelectorAll('.modal'));
    modals.forEach(modal => {
        // appendChild will move the node in the DOM if it's already present elsewhere
        document.body.appendChild(modal);
    });

    // If any Bootstrap modal opens, remove the sidebar overlay to avoid it blocking modal interactions
    document.addEventListener('show.bs.modal', function () {
        removeOverlay();
    });

    modals.forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            const content = this.querySelector('.modal-content');
            if (content) {
                content.style.transform = 'scale(0.8)';
                content.style.opacity = '0';
            }
        });

        modal.addEventListener('shown.bs.modal', function() {
            const content = this.querySelector('.modal-content');
            if (content) {
                content.style.transition = 'all 0.3s ease';
                content.style.transform = 'scale(1)';
                content.style.opacity = '1';
            }
        });
    });
});

// Utility functions
window.utils = {
    // Show notification
    showNotification: function(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        `;
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    },

    // Format currency
    formatCurrency: function(amount, currency = 'FCFA') {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: currency
        }).format(amount);
    },

    // Format date
    formatDate: function(date) {
        return new Intl.DateTimeFormat('fr-FR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }).format(new Date(date));
    }
};
