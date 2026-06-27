</div>
<!-- End Page Content -->
</main>
</div>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS for Sidebar and Interactivity -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle Sidebar on small screens
        const sidebarToggle = document.querySelector('.btn-light.d-md-none');
        const sidebar = document.querySelector('.sidebar');

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function () {
                if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                    sidebar.style.display = 'flex';
                    sidebar.style.position = 'absolute';
                    sidebar.style.height = '100%';
                    sidebar.style.zIndex = '1000';
                } else {
                    sidebar.style.display = 'none';
                }
            });
        }

        // Highlight Active Link
        const currentLocation = location.pathname;
        const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentLocation) {
                link.classList.add('active');
            }
        });
    });
</script>
</body>

</html>