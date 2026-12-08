import './bootstrap';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';

window.Chart = Chart;
window.renderLucideIcons = () => createIcons({ icons });

document.addEventListener('DOMContentLoaded', () => {
    window.renderLucideIcons();

    // Sidebar mobile
    const sidebar = document.getElementById('app-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const openSidebar = () => {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };
    const closeSidebar = () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };
    document.querySelectorAll('[data-sidebar-toggle]').forEach((el) => {
        el.addEventListener('click', openSidebar);
    });
    document.querySelectorAll('[data-sidebar-close]').forEach((el) => {
        el.addEventListener('click', closeSidebar);
    });
    overlay?.addEventListener('click', closeSidebar);
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            overlay?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }
    });

    // Dropdowns
    const closeAllDropdowns = (except = null) => {
        document.querySelectorAll('[data-dropdown-panel]').forEach((panel) => {
            if (panel !== except) panel.classList.add('hidden');
        });
    };
    document.querySelectorAll('[data-dropdown-toggle]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const panel = document.getElementById(button.dataset.dropdownToggle);
            if (!panel) return;
            const willOpen = panel.classList.contains('hidden');
            closeAllDropdowns(panel);
            panel.classList.toggle('hidden', !willOpen);
        });
    });
    document.querySelectorAll('[data-dropdown-panel]').forEach((panel) => {
        panel.addEventListener('click', (event) => event.stopPropagation());
    });
    document.addEventListener('click', () => closeAllDropdowns());

    // Flash messages
    document.querySelectorAll('[data-flash]').forEach((flash) => {
        const close = flash.querySelector('[data-flash-close]');
        close?.addEventListener('click', () => flash.remove());
        window.setTimeout(() => {
            flash.style.transition = 'opacity .35s ease, transform .35s ease';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-6px)';
            window.setTimeout(() => flash.remove(), 400);
        }, 6000);
    });

    // Confirmation modal
    const confirmModal = document.getElementById('confirm-modal');
    const confirmTitle = document.getElementById('confirm-title');
    const confirmMessage = document.getElementById('confirm-message');
    const confirmOk = document.getElementById('confirm-ok');
    let confirmFormId = null;

    const closeConfirm = () => {
        confirmModal?.classList.add('hidden');
        confirmOk?.classList.remove('bg-red-600', 'hover:bg-red-700');
        confirmOk?.classList.add('bg-brand-600', 'hover:bg-brand-700');
        document.body.classList.remove('overflow-hidden');
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-confirm]');
        if (trigger) {
            event.preventDefault();
            confirmFormId = trigger.dataset.form;
            if (confirmTitle) confirmTitle.textContent = trigger.dataset.title || 'Konfirmasi Tindakan';
            if (confirmMessage) confirmMessage.textContent = trigger.dataset.message || 'Apakah Anda yakin ingin melanjutkan?';
            if (trigger.dataset.danger !== 'false' && confirmOk) {
                confirmOk.classList.remove('bg-brand-600', 'hover:bg-brand-700');
                confirmOk.classList.add('bg-red-600', 'hover:bg-red-700');
                confirmOk.textContent = trigger.dataset.ok || 'Ya, Lanjutkan';
            } else if (confirmOk) {
                confirmOk.textContent = trigger.dataset.ok || 'Ya, Lanjutkan';
            }
            confirmModal?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            return;
        }

        if (event.target.closest('[data-confirm-cancel]')) {
            closeConfirm();
        }
    });

    confirmOk?.addEventListener('click', () => {
        if (!confirmFormId) return closeConfirm();
        const form = document.getElementById(confirmFormId);
        if (form) form.submit();
        closeConfirm();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeConfirm();
            closeSidebar();
        }
    });

    // Copy to clipboard
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
                const original = button.innerHTML;
                button.innerHTML = '<i data-lucide="check" class="h-4 w-4"></i><span>Tersalin!</span>';
                window.renderLucideIcons();
                window.setTimeout(() => {
                    button.innerHTML = original;
                    window.renderLucideIcons();
                }, 1800);
            } catch (error) {
                window.alert('Nomor pengaduan: ' + button.dataset.copy);
            }
        });
    });

    // File input filename preview
    document.querySelectorAll('[data-file-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = document.querySelector(input.dataset.fileInput);
            if (!target) return;
            const files = Array.from(input.files || []);
            target.textContent = files.length
                ? files.map((file) => `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`).join(', ')
                : 'Belum ada berkas dipilih';
        });
    });
});
