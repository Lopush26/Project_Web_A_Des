/**
 * Script Interaktif Sistem E-Library Kampus
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Konfirmasi Aksi Berbahaya (Hapus / Tolak)
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const message = this.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // 2. Auto Dismiss Flash Alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // 3. Auto hitung estimasi jatuh tempo peminjaman jika input tanggal pinjam berubah
    const tglPinjamInput = document.getElementById('tanggal_pinjam');
    const tglJatuhTempoDisplay = document.getElementById('preview_jatuh_tempo');
    if (tglPinjamInput && tglJatuhTempoDisplay) {
        tglPinjamInput.addEventListener('change', function () {
            if (this.value) {
                const date = new Date(this.value);
                date.setDate(date.getDate() + 7);
                const yyyy = date.getFullYear();
                const mm = String(date.getMonth() + 1).padStart(2, '0');
                const dd = String(date.getDate()).padStart(2, '0');
                tglJatuhTempoDisplay.textContent = `${yyyy}-${mm}-${dd} (7 hari)`;
            }
        });
    }
});
