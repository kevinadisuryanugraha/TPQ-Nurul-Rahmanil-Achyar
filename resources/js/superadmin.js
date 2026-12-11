/**
 * Superadmin core — SweetAlert2 + konfirmasi destruktif + utilitas UI.
 * Modul tabel (DataTables) di-load lazy via dynamic import.
 */
import Swal from 'sweetalert2';

window.Swal = Swal;

// ---- Toast mixin (dipakai lintas halaman superadmin) ----
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    },
});
window.saToast = (message, icon = 'success') => {
    const iconMap = {
        success: { icon: 'success', color: '#059669' },
        error: { icon: 'error', color: '#e11d48' },
        warning: { icon: 'warning', color: '#d97706' },
        info: { icon: 'info', color: '#064e3b' },
    };
    Toast.fire({ title: message, icon, iconColor: iconMap[icon]?.color });
};

// ---- Flash message dari session → SweetAlert toast ----
const initFlashToast = () => {
    const flashEl = document.getElementById('sa-flash-data');
    if (flashEl) {
        try {
            const { success, error, warning } = JSON.parse(flashEl.textContent);
            if (success) window.saToast(success, 'success');
            else if (error) window.saToast(error, 'error');
            else if (warning) window.saToast(warning, 'warning');
        } catch (e) { /* abaikan */ }
    }
};
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFlashToast);
} else {
    initFlashToast();
}

// ---- Konfirmasi destruktif: form[data-confirm] ----
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;

    e.preventDefault();

    const cfg = form.getAttribute('data-confirm'); // JSON di attribute
    let title = 'Apakah Anda yakin?';
    let text = 'Tindakan ini tidak dapat dibatalkan.';
    let confirmText = 'Ya, Lanjutkan';
    let icon = 'warning';
    try {
        const parsed = JSON.parse(cfg);
        if (parsed) { title = parsed.title ?? title; text = parsed.text ?? text; confirmText = parsed.confirmText ?? confirmText; icon = parsed.icon ?? icon; }
    } catch (_) { /* fallback default */ }

    Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        reverseButtons: true,
        focusCancel: true,
        showClass: { popup: '' },
        hideClass: { popup: '' },
    }).then((result) => {
        if (result.isConfirmed) form.submit(); // form.submit() melewati listener submit
    });
});

// ---- Lazy load DataTables saat ada tabel [data-datatable] ----
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('table[data-datatable]')) {
        import('./superadmin-table.js')
            .then(() => document.dispatchEvent(new CustomEvent('sa:table-ready')))
            .catch((err) => console.error('DataTables load gagal:', err));
    }
});
