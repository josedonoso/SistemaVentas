document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    // Toggle sidebar
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            console.log('Sidebar toggle clicked');
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });
    }

    // Restore sidebar state from localStorage
    const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (sidebarCollapsed && sidebar) {
        sidebar.classList.add('collapsed');
    }

    // Handle submenu toggles
    document.querySelectorAll('.has-submenu').forEach(item => {
        const link = item.querySelector('.nav-link');
        if (link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Submenu link clicked:', item);
                
                // Close other submenus
                document.querySelectorAll('.has-submenu.open').forEach(openItem => {
                    if (openItem !== item) {
                        console.log('Closing submenu:', openItem);
                        openItem.classList.remove('open');
                    }
                });
                
                // Toggle current submenu
                console.log('Toggling submenu:', item);
                item.classList.toggle('open');
            });
        }
    });
});
