/**
 * Table module — panel admin & superadmin (satu sumber kebenaran) — LOADED LAZILY (dynamic import)
 * Hanya di-load saat halaman punya tabel [data-datatable].
 * Chunk terpisah: jQuery + DataTables 3 + Buttons (Excel/PDF/Print/Copy).
 */
import $ from 'jquery';
import DataTable from 'datatables.net';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';
import 'datatables.net-buttons';
import 'datatables.net-buttons-dt/css/buttons.dataTables.min.css';
import jszip from 'jszip';
import pdfMake from 'pdfmake/build/pdfmake';
import pdfFonts from 'pdfmake/build/vfs_fonts';

// Ekspos ke DataTables Buttons
window.jQuery = window.$ = $;
window.JSZip = jszip;
if (typeof pdfFonts === 'object' && pdfFonts !== null) {
    // pdfmake >= 0.2.18: vfs_fonts default export = { vfs } | { default: {...} }
    pdfMake.vfs = pdfFonts.vfs || pdfFonts.default?.vfs || pdfFonts.default || pdfFonts;
} else {
    pdfMake.vfs = pdfFonts;
}
window.pdfMake = pdfMake;

const EXPORT_BUTTONS = [
    {
        extend: 'copyHtml5',
        text: '<i class="fa-regular fa-copy"></i> Salin',
        titleAttr: 'Salin ke clipboard',
        exportOptions: { columns: ':visible:not(.no-export)', rows: ':visible' },
    },
    {
        extend: 'excelHtml5',
        text: '<i class="fa-regular fa-file-excel"></i> Excel',
        titleAttr: 'Ekspor ke Excel',
        exportOptions: { columns: ':visible:not(.no-export)', rows: ':visible' },
    },
    {
        extend: 'pdfHtml5',
        text: '<i class="fa-regular fa-file-pdf"></i> PDF',
        titleAttr: 'Ekspor ke PDF',
        pageSize: 'A4',
        exportOptions: { columns: ':visible:not(.no-export)', rows: ':visible' },
    },
    {
        extend: 'print',
        text: '<i class="fa-solid fa-print"></i> Cetak',
        titleAttr: 'Cetak tabel',
        exportOptions: { columns: ':visible:not(.no-export)', rows: ':visible' },
    },
];

// Inisialisasi semua tabel dengan atribut data-datatable
document.querySelectorAll('table[data-datatable]').forEach((tableEl) => {
    const options = {
        autoWidth: false,
        scrollX: true,
        order: [],
        language: {
            search: '',
            searchPlaceholder: 'Cari data…',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoFiltered: ' (difilter dari _MAX_ total)',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Tidak ada data yang cocok dengan pencarian',
            emptyTable: 'Belum ada data tersedia',
            paginate: {
                first: '«',
                last: '»',
                previous: '‹',
                next: '›',
            },
        },
        layout: {
            topStart: [
                {
                    pageLength: {
                        menu: [5, 10, 25, 50, { label: 'Semua', value: -1 }],
                    },
                },
                {
                    search: {
                        placeholder: 'Cari data…',
                        text: '_INPUT_',
                    },
                },
            ],
            topEnd: {
                buttons: [
                    {
                        extend: 'collection',
                        text: '<i class="fa-solid fa-file-export"></i> Ekspor',
                        className: 'sa-btn sa-btn-sm sa-export',
                        buttons: EXPORT_BUTTONS,
                        fade: 150,
                    },
                ],
            },
            bottomStart: 'info',
            bottomEnd: {
                paging: { numbers: true },
            },
        },
        drawCallback: () => {
            // Pastikan ikon FA di tombol paging/paging reset tidak double
        },
    };

    // Opsi tambahan via atribut data-datatable-options (JSON)
    const extra = tableEl.getAttribute('data-datatable-options');
    if (extra) {
        try { Object.assign(options, JSON.parse(extra)); } catch (e) { /* abaikan */ }
    }

    new DataTable(tableEl, options);
});
