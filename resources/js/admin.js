import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('dropdown', () => ({
        open: false,
        toggle() { this.open = !this.open; },
        close() { this.open = false; },
    }));

    Alpine.data('modal', () => ({
        open: false,
        openModal() { this.open = true; document.body.classList.add('overflow-hidden'); },
        closeModal() { this.open = false; document.body.classList.remove('overflow-hidden'); },
    }));
});

Alpine.start();

// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (!sidebar) return;
    const isOpen = !sidebar.classList.contains('-translate-x-full');
    sidebar.classList.toggle('-translate-x-full', isOpen);
    sidebar.classList.toggle('translate-x-0', !isOpen);
    if (overlay) {
        overlay.classList.toggle('opacity-0', isOpen);
        overlay.classList.toggle('pointer-events-none', isOpen);
    }
    document.body.classList.toggle('overflow-hidden', !isOpen);
}

// Close sidebar on Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('sidebar');
        if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
            toggleSidebar();
        }
    }
});

// Auto-close alerts
document.querySelectorAll('[role="alert"]').forEach((el) => {
    setTimeout(() => {
        el.style.transition = 'opacity 0.3s ease';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    }, 5000);
});
