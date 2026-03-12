function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('open');
}

document.addEventListener('click', function(e) {
    const sidebar  = document.getElementById('sidebar');
    const toggle   = document.querySelector('.sidebar-toggle');

    if (sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) &&
        !toggle.contains(e.target)) {
        sidebar.classList.remove('open');
    }
});

const currentPage = window.location.pathname.split('/').pop();
document.querySelectorAll('.nav-item').forEach(function(link) {
    const href = link.getAttribute('href');
    if (href === currentPage) {
        document.querySelectorAll('.nav-item').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
    }
});