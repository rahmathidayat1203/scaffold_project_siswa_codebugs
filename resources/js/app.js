// Bootstrap 5 JS Bundle (termasuk Popper)
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Vanilla JavaScript — Toggle sidebar untuk layar kecil (mobile/tablet)
document.addEventListener('DOMContentLoaded', function () {
    const toggleButton = document.getElementById('cb-sidebar-toggle');
    const sidebar = document.getElementById('cb-sidebar');

    if (toggleButton && sidebar) {
        toggleButton.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('is-open');
            toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
});
