/**
 * Ikon keterangan (i) bersama untuk semua modul Dapur AdeMS.
 *
 * Penjelasan latar belakang sebuah isian tidak ditulis di bawah isian, tetapi di balik ikon kecil:
 *
 *   <button type="button" class="dapur-keterangan" data-bs-content="Teks keterangan." aria-label="Keterangan">
 *       <i class="bi bi-info-circle" aria-hidden="true"></i></button>
 *
 * Ketuk/klik ikon membuka balon keterangan (popover Bootstrap); ketuk lagi, ketuk di luar, Esc, atau jendela (modal)
 * ditutup menyembunyikannya. Hanya satu balon terbuka sekaligus. Ikon yang dibuat sesudah halaman dimuat (mis. bagian
 * yang diganti dapurBagian) ikut bekerja karena pendengarnya di dokumen. Teks dibaca sebagai teks biasa, bukan HTML.
 */
(() => {
    if (window.dapurKeterangan) {
        return;
    }
    let terbuka = null;

    const tutup = () => {
        if (terbuka) {
            window.bootstrap?.Popover.getInstance(terbuka)?.hide();
            terbuka = null;
        }
    };

    document.addEventListener('click', (e) => {
        const ikon = e.target.closest?.('.dapur-keterangan');
        if (!ikon) {
            if (terbuka && !e.target.closest?.('.popover')) {
                tutup();
            }
            return;
        }
        e.preventDefault();
        if (!window.bootstrap?.Popover) {
            return;
        }
        if (terbuka === ikon) {
            tutup();
            return;
        }
        tutup();
        bootstrap.Popover.getOrCreateInstance(ikon, {
            trigger: 'manual',
            placement: ikon.dataset.bsPlacement || 'top',
            container: ikon.closest('.modal') || 'body',
            customClass: 'dapur-keterangan-balon',
            html: false,
        }).show();
        terbuka = ikon;
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutup(); });
    document.addEventListener('hide.bs.modal', tutup);
    document.addEventListener('hide.bs.offcanvas', tutup);

    window.dapurKeterangan = { tutup };
})();
