
import './bootstrap';
import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const desktopToggle = document.getElementById('desktopSidebarToggle');
    const mobileToggle = document.getElementById('mobileSidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar) return;

    // Restore desktop sidebar preference
    function restoreSidebarPreference() {
        if (window.innerWidth > 768) {
            const collapsed =
                localStorage.getItem('fixflow-sidebar-collapsed') === 'true';

            sidebar.classList.toggle('collapsed', collapsed);
        } else {
            sidebar.classList.remove('collapsed');
        }
    }

    restoreSidebarPreference();

    // Desktop collapse / expand
    if (desktopToggle) {
        desktopToggle.addEventListener('click', function () {

            sidebar.classList.toggle('collapsed');

            const collapsed = sidebar.classList.contains('collapsed');

            localStorage.setItem('fixflow-sidebar-collapsed', collapsed);

            desktopToggle.innerHTML = collapsed
                ? '<i class="bi bi-chevron-right"></i>'
                : '<i class="bi bi-chevron-left"></i>';

            desktopToggle.title = collapsed
                ? 'Expand sidebar'
                : 'Collapse sidebar';
        });
    }

    // Mobile sidebar open
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function () {
            sidebar.classList.add('mobile-open');
            overlay.classList.add('active');
        });
    }

    // Close mobile sidebar
    function closeMobileSidebar() {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
    }

    if (overlay) {
        overlay.addEventListener('click', closeMobileSidebar);
    }

    // Close after selecting a navigation link
    sidebar.querySelectorAll('a.nav-link-custom').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                closeMobileSidebar();
            }
        });
    });

    // Handle screen resizing
    window.addEventListener('resize', function () {
        closeMobileSidebar();
        restoreSidebarPreference();
    });

});
