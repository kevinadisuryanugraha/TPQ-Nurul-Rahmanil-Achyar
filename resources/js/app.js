

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.plugin(collapse);
    Alpine.start();
} else {
    window.Alpine.plugin(collapse);
}

// ---- Lazy load DataTables saat ada tabel [data-datatable] ----
// Berlaku di panel admin DAN superadmin (modul tabel = satu sumber kebenaran).
if (document.querySelector('table[data-datatable]')) {
    import('./admin-table.js')
        .then(() => document.dispatchEvent(new CustomEvent('sa:table-ready')))
        .catch((err) => console.error('DataTables load gagal:', err));
}

