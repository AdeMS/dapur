/*
 * Pemotong gambar bersama (Dapur AdeMS 2.19): dipakai modul mana pun sesudah gambar dipilih atau foto diambil, sebelum
 * dikirim ke server.
 *
 *     const hasil = await window.dapurPotongGambar(file, { bingkai: 'persegi' });
 *     // hasil: File yang sudah dipotong, file asli (tombol "Pakai utuh"), atau null (Batal).
 *
 * Pilihan:
 *   bingkai  'persegi' (bawaan) atau 'bebas'; pemakai tetap bisa berganti di jendela.
 *   judul    judul jendela (bawaan "Potong Gambar").
 *   maks     sisi terpanjang hasil dalam piksel (bawaan 2048); modul biasanya masih memperkecilnya lagi.
 *
 * Cropper.js (MIT, module/App/aset/vendor/cropperjs) baru dimuat saat jendela pertama kali dibuka; alamatnya dari
 * atribut data-cropper-js dan data-cropper-css pada tag skrip ini. Gambar yang tidak bisa dibaca browser (mis. HEIC di
 * Chrome) dikembalikan utuh tanpa jendela, server yang memeriksanya.
 */
(() => {
    const tag = document.currentScript;
    const ALAMAT_JS = tag?.dataset.cropperJs || '';
    const ALAMAT_CSS = tag?.dataset.cropperCss || '';
    let muat = null;

    const muatCropper = () => {
        if (window.Cropper) {
            return Promise.resolve();
        }
        if (!muat) {
            muat = new Promise((ok, gagal) => {
                if (ALAMAT_CSS) {
                    const l = document.createElement('link');
                    l.rel = 'stylesheet';
                    l.href = ALAMAT_CSS;
                    document.head.append(l);
                }
                const s = document.createElement('script');
                s.src = ALAMAT_JS;
                s.onload = () => (window.Cropper ? ok() : gagal(new Error('Cropper tidak ada')));
                s.onerror = () => { muat = null; gagal(new Error('Cropper gagal dimuat')); };
                document.head.append(s);
            });
        }
        return muat;
    };

    const gaya = `
.dapur-potong { z-index: 1075; }
.dapur-potong-latar { z-index: 1070; }
.dapur-potong-wadah { height: min(60vh, 32rem); background: #222; border-radius: .5rem; overflow: hidden; }
.dapur-potong-wadah img { display: block; max-width: 100%; }
.dapur-potong .modal-footer { gap: .5rem; }
`;

    const buatJendela = () => {
        const st = document.createElement('style');
        st.textContent = gaya;
        document.head.append(st);
        const el = document.createElement('div');
        el.className = 'modal fade dapur-potong';
        el.tabIndex = -1;
        el.setAttribute('aria-labelledby', 'dapurPotongJudul');
        el.setAttribute('aria-hidden', 'true');
        el.innerHTML = `
<div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
  <div class="modal-content">
    <div class="modal-header">
      <h2 class="modal-title h5" id="dapurPotongJudul">Potong Gambar</h2>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Batal"></button>
    </div>
    <div class="modal-body">
      <div class="dapur-potong-wadah"><img alt="Gambar yang dipotong"></div>
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
        <div class="btn-group btn-group-sm" role="group" aria-label="Bentuk bingkai">
          <input type="radio" class="btn-check" name="dapurPotongBingkai" id="dapurPotongPersegi" value="persegi">
          <label class="btn btn-outline-secondary" for="dapurPotongPersegi"><i class="bi bi-square me-1"></i>Persegi</label>
          <input type="radio" class="btn-check" name="dapurPotongBingkai" id="dapurPotongBebas" value="bebas">
          <label class="btn btn-outline-secondary" for="dapurPotongBebas"><i class="bi bi-bounding-box me-1"></i>Bebas</label>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Atur gambar">
          <button type="button" class="btn btn-outline-secondary" data-potong="putar-kiri" title="Putar ke kiri" aria-label="Putar ke kiri"><i class="bi bi-arrow-counterclockwise"></i></button>
          <button type="button" class="btn btn-outline-secondary" data-potong="putar-kanan" title="Putar ke kanan" aria-label="Putar ke kanan"><i class="bi bi-arrow-clockwise"></i></button>
          <button type="button" class="btn btn-outline-secondary" data-potong="kecil" title="Perkecil" aria-label="Perkecil"><i class="bi bi-zoom-out"></i></button>
          <button type="button" class="btn btn-outline-secondary" data-potong="besar" title="Perbesar" aria-label="Perbesar"><i class="bi bi-zoom-in"></i></button>
          <button type="button" class="btn btn-outline-secondary" data-potong="ulang" title="Kembalikan" aria-label="Kembalikan"><i class="bi bi-arrow-repeat"></i></button>
        </div>
      </div>
      <p class="small text-body-secondary mb-0 mt-2">Geser gambar dan tarik sudut bingkai. Di layar sentuh, cubit dengan dua jari untuk memperbesar.</p>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-link me-auto px-0" data-potong="utuh">Pakai utuh</button>
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      <button type="button" class="btn btn-primary fw-semibold" data-potong="pakai">Pakai</button>
    </div>
  </div>
</div>`;
        document.body.append(el);
        return el;
    };

    let jendela = null;

    // Jenis berkas hasil: PNG dan WebP tetap (transparansi), selain itu JPEG.
    const jenisHasil = (file) => (['image/png', 'image/webp'].includes(file.type) ? file.type : 'image/jpeg');
    const keBerkas = (kanvas, file) => new Promise((ok) => {
        const jenis = jenisHasil(file);
        kanvas.toBlob((blob) => {
            if (!blob) {
                ok(file);
                return;
            }
            const akhiran = { 'image/png': 'png', 'image/webp': 'webp', 'image/jpeg': 'jpg' }[blob.type] || 'jpg';
            const dasar = (file.name || 'gambar').replace(/\.[^.]*$/, '') || 'gambar';
            ok(new File([blob], dasar + '.' + akhiran, { type: blob.type }));
        }, jenis, 0.92);
    });

    const bisaDibaca = (url) => new Promise((ok) => {
        const g = new Image();
        g.onload = () => ok(g.naturalWidth > 0);
        g.onerror = () => ok(false);
        g.src = url;
    });

    window.dapurPotongGambar = async (file, pilihan = {}) => {
        if (!file || !/^image\//.test(file.type || 'image/') || !window.bootstrap) {
            return file;
        }
        const url = URL.createObjectURL(file);
        try {
            if (!(await bisaDibaca(url))) {
                return file;
            }
            await muatCropper();
        } catch {
            URL.revokeObjectURL(url);
            return file;
        }
        jendela ??= buatJendela();
        const el = jendela;
        const img = el.querySelector('img');
        const judul = el.querySelector('#dapurPotongJudul');
        const maks = pilihan.maks || 2048;
        judul.textContent = pilihan.judul || 'Potong Gambar';
        el.querySelector(pilihan.bingkai === 'bebas' ? '#dapurPotongBebas' : '#dapurPotongPersegi').checked = true;

        return new Promise((selesai) => {
            let cropper = null;
            let hasil = null;
            const modal = bootstrap.Modal.getOrCreateInstance(el);
            const rasio = () => (el.querySelector('#dapurPotongBebas').checked ? NaN : 1);

            const tombol = async (e) => {
                const t = e.target.closest('[data-potong]');
                if (!t || !cropper) {
                    return;
                }
                switch (t.dataset.potong) {
                    case 'putar-kiri': cropper.rotate(-90); break;
                    case 'putar-kanan': cropper.rotate(90); break;
                    case 'kecil': cropper.zoom(-0.1); break;
                    case 'besar': cropper.zoom(0.1); break;
                    case 'ulang': cropper.reset(); break;
                    case 'utuh':
                        hasil = file;
                        modal.hide();
                        break;
                    case 'pakai': {
                        t.disabled = true;
                        const kanvas = cropper.getCroppedCanvas({
                            maxWidth: maks,
                            maxHeight: maks,
                            imageSmoothingEnabled: true,
                            imageSmoothingQuality: 'high',
                            // JPEG tidak punya transparansi: latar putih, bukan hitam.
                            fillColor: jenisHasil(file) === 'image/jpeg' ? '#fff' : 'transparent',
                        });
                        hasil = kanvas ? await keBerkas(kanvas, file) : file;
                        t.disabled = false;
                        modal.hide();
                        break;
                    }
                }
            };
            const ganti = () => cropper?.setAspectRatio(rasio());
            const tampil = () => {
                cropper = new Cropper(img, {
                    viewMode: 1,
                    dragMode: 'move',
                    aspectRatio: rasio(),
                    autoCropArea: 1,
                    background: false,
                    toggleDragModeOnDblclick: false,
                });
            };
            const tutup = () => {
                el.removeEventListener('click', tombol);
                el.removeEventListener('change', ganti);
                el.removeEventListener('shown.bs.modal', tampil);
                cropper?.destroy();
                cropper = null;
                img.removeAttribute('src');
                URL.revokeObjectURL(url);
                // Jendela lain (mis. form) yang masih terbuka di bawahnya tetap bisa digulir.
                if (document.querySelector('.modal.show')) {
                    document.body.classList.add('modal-open');
                }
                selesai(hasil);
            };
            el.addEventListener('click', tombol);
            el.addEventListener('change', ganti);
            el.addEventListener('shown.bs.modal', tampil, { once: true });
            el.addEventListener('hidden.bs.modal', tutup, { once: true });
            img.src = url;
            modal.show();
            // Latar jendela ini di atas jendela lain yang sudah terbuka.
            const latar = [...document.querySelectorAll('.modal-backdrop')].pop();
            latar?.classList.add('dapur-potong-latar');
        });
    };
})();
