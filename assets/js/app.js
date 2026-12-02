/**
 * Interaksi global Sistem E-Library Kampus
 * - Konfirmasi aksi destruktif
 * - Flash message yang dapat ditutup / hilang otomatis
 * - Drawer navigasi mobile
 * - Pratinjau tanggal jatuh tempo
 */
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Konfirmasi aksi berbahaya (hapus / tolak / logout).
    var confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            var message = this.getAttribute('data-confirm') ||
                'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // 2. Flash alert: tutup manual + auto-dismiss.
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        var closeButton = alert.querySelector('.alert-close');
        if (closeButton) {
            closeButton.addEventListener('click', function () {
                dismissAlert(alert);
            });
        }

        var timer = window.setTimeout(function () {
            dismissAlert(alert);
        }, 6000);

        alert.addEventListener('mouseenter', function () {
            window.clearTimeout(timer);
        });
    });

    function dismissAlert(alert) {
        if (!alert || !alert.parentElement) {
            return;
        }
        if (reducedMotion) {
            alert.remove();
            return;
        }
        alert.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-4px)';
        window.setTimeout(function () {
            alert.remove();
        }, 380);
    }

    // 3. Pratinjau tanggal jatuh tempo peminjaman.
    var tglPinjamInput = document.getElementById('tanggal_pinjam');
    var tglJatuhTempoDisplay = document.getElementById('preview_jatuh_tempo');
    if (tglPinjamInput && tglJatuhTempoDisplay) {
        var updatePreview = function () {
            if (!tglPinjamInput.value) {
                return;
            }
            var date = new Date(tglPinjamInput.value + 'T00:00:00');
            if (Number.isNaN(date.getTime())) {
                return;
            }
            date.setDate(date.getDate() + 7);
            var yyyy = date.getFullYear();
            var mm = String(date.getMonth() + 1).padStart(2, '0');
            var dd = String(date.getDate()).padStart(2, '0');
            tglJatuhTempoDisplay.textContent = yyyy + '-' + mm + '-' + dd + ' (7 hari)';
        };
        tglPinjamInput.addEventListener('change', updatePreview);
        updatePreview();
    }

    // 4. Drawer sidebar pada layar kecil.
    var sidebarToggle = document.getElementById('sidebar-toggle');
    var sidebarBackdrop = document.getElementById('sidebar-backdrop');
    var sidebar = document.querySelector('.app-sidebar');

    function closeSidebar() {
        document.body.classList.remove('sidebar-open');
        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'false');
        }
    }

    function openSidebar() {
        document.body.classList.add('sidebar-open');
        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'true');
        }
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (document.body.classList.contains('sidebar-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', closeSidebar);
    }

    if (sidebar) {
        sidebar.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                closeSidebar();
            }
        });
    }

    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    // 5. Tandai item navigasi aktif agar mudah terlihat saat halaman dimuat.
    var activeNav = document.querySelector('.sidebar-nav a.active');
    if (activeNav && typeof activeNav.scrollIntoView === 'function') {
        activeNav.scrollIntoView({ block: 'nearest' });
    }
});
