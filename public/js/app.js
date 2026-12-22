document.addEventListener('DOMContentLoaded', () => {
    // Handle bottom navigation active states
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            // Remove active class from all
            navItems.forEach(nav => nav.classList.remove('active'));
            // Add active class to clicked
            item.classList.add('active');
        });
    });

    // Handle back button
    const backBtn = document.querySelector('.header-btn');
    if (backBtn) {
        backBtn.addEventListener('click', () => {
            window.history.back();
        });
    }

    // Sidebar toggle
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle && sidebar && overlay) {
        sidebarToggle.addEventListener('click', (e) => {
            const isMobile = window.innerWidth <= 992;
            if (isMobile) {
                document.body.classList.toggle('sidebar-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        });

        overlay.addEventListener('click', () => {
            document.body.classList.remove('sidebar-open');
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 992) {
                document.body.classList.remove('sidebar-open');
            }
        });
    }
});
