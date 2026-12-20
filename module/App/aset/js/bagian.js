/**
 * Memperbarui satu bagian halaman tanpa memuat ulang seluruh halaman (window.dapurBagian).
 *
 * Server tetap menyusun halaman lengkap seperti biasa. Skrip ini mengambil halaman itu di latar belakang, lalu hanya
 * mengganti satu bagian (elemen ber-id yang sama) dengan isi yang baru. Tautan dan form di dalam bagian itu yang menuju
 * alamat halaman yang sama (hanya beda saringan, tab, urutan, halaman) ditangani begitu; yang menuju halaman lain
 * berjalan seperti biasa. Bila ada yang gagal, browser pindah halaman dengan cara biasa, jadi tidak ada yang hilang.
 *
 * Pemakaian di skrip halaman:
 *
 *   var wadah = document.getElementById('daftarSaya');
 *   if (window.dapurBagian) {
 *       dapurBagian.pasang(wadah, {
 *           sebelum: function () { ... },      // boleh mengembalikan Promise; nilai false membatalkan
 *           sesudah: function (wadahBaru) { ... } // pasang lagi pendengar pada isi yang baru
 *       });
 *   }
 *
 * Elemen <script> di dalam bagian tidak dijalankan lagi; pasang ulang lewat `sesudah`. Tandai tautan atau form yang
 * harus tetap memuat halaman penuh dengan atribut data-bagian-lewati. Form GET ber-data-bagian-riwayat="ganti" tidak
 * menambah riwayat browser.
 */
(function () {
    'use strict';

    if (window.dapurBagian || !window.fetch || !window.DOMParser || !window.history || !history.pushState) {
        return;
    }

    var terpasang = {}; // id wadah => opsi
    var jalan = {};     // id wadah => { batal: AbortController|null, kirim: bool }

    function wadahDari(el) {
        var w = el && el.closest ? el.closest('[data-bagian]') : null;

        return w && w.id && terpasang[w.id] ? w : null;
    }

    /** Alamat yang sama halamannya dengan halaman ini (asal dan jalur sama); selain itu null. */
    function alamatSehalaman(href) {
        var u;
        try { u = new URL(href, location.href); } catch (e) { return null; }
        if (u.origin !== location.origin || u.pathname !== location.pathname) { return null; }

        return u;
    }

    function tandaMuat(w, ya) {
        if (!w) { return; }
        if (ya) {
            w.setAttribute('aria-busy', 'true');
            w._bagianJeda = setTimeout(function () { w.classList.add('dapur-bagian-memuat'); }, 180);
        } else {
            clearTimeout(w._bagianJeda);
            w.removeAttribute('aria-busy');
            w.classList.remove('dapur-bagian-memuat');
        }
    }

    /** Isian yang sedang dipakai mengetik: dicari lagi di isi yang baru supaya kursor tidak hilang. */
    function catatFokus(w) {
        var a = document.activeElement;
        if (!a || !w.contains(a) || !/^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName)) { return null; }
        var c = { id: a.id, nama: a.name, tag: a.tagName, nilai: a.value, teks: a.tagName !== 'SELECT' };
        try { c.awal = a.selectionStart; c.akhir = a.selectionEnd; } catch (e) { /* jenis isian tanpa pilihan teks */ }

        return c;
    }

    function pulihkanFokus(w, c, nilaiDikirim) {
        if (!c) { return; }
        var b = c.id ? document.getElementById(c.id) : null;
        if ((!b || !w.contains(b)) && c.nama) {
            b = null;
            w.querySelectorAll(c.tag.toLowerCase() + '[name]').forEach(function (x) { if (!b && x.name === c.nama) { b = x; } });
        }
        if (!b) { return; }
        b.focus({ preventScroll: true });
        if (!c.teks) { return; }
        // Pemakai masih mengetik selagi halaman diambil: ketikannya dipertahankan, lalu isian diberi tahu supaya
        // pencarian otomatis (bila ada) berjalan lagi dengan teks yang terbaru.
        var lanjut = nilaiDikirim !== undefined && c.nilai !== nilaiDikirim;
        if (lanjut) { b.value = c.nilai; }
        try {
            var n = b.value.length;
            b.setSelectionRange(Math.min(c.awal === null || c.awal === undefined ? n : c.awal, n), Math.min(c.akhir === null || c.akhir === undefined ? n : c.akhir, n));
        } catch (e) { /* abaikan */ }
        if (lanjut) { b.dispatchEvent(new Event('input', { bubbles: true })); }
    }

    /** Pesan hasil (alert) yang tidak terlihat karena halaman tidak digulir ke atas: ditampilkan melayang sebentar. */
    function pesanMelayang(w) {
        var lama = document.getElementById('dapurBagianPesan');
        if (lama) { lama.remove(); }
        var a = w.querySelector('.alert[role="status"], .alert[role="alert"]');
        if (!a) { return; }
        var r = a.getBoundingClientRect();
        var navbar = document.querySelector('header .navbar, nav.navbar');
        var atas = navbar ? Math.max(0, navbar.getBoundingClientRect().bottom) : 0;
        if (r.bottom > atas + 8 && r.top < window.innerHeight) { return; }
        var k = document.createElement('div');
        k.id = 'dapurBagianPesan';
        k.className = 'dapur-bagian-pesan alert shadow ' + (a.classList.contains('alert-danger') ? 'alert-danger' : (a.classList.contains('alert-warning') ? 'alert-warning' : 'alert-success'));
        k.setAttribute('role', a.getAttribute('role'));
        k.style.top = (atas + 8) + 'px';
        var teks = a.cloneNode(true);
        teks.querySelectorAll('.btn-close').forEach(function (x) { x.remove(); });
        k.textContent = teks.textContent.trim();
        document.body.appendChild(k);
        var buang = function () { k.remove(); };
        k.addEventListener('click', buang);
        setTimeout(buang, a.classList.contains('alert-danger') ? 12000 : 7000);
    }

    /**
     * Mengambil alamat (GET) atau mengirim form (POST), lalu mengganti bagian dengan isi dari jawaban.
     *
     * @param {Element} w wadah
     * @param {URL} url
     * @param {{metode?: string, isi?: FormData, riwayat?: string, gulir?: boolean, nilaiFokus?: string}} cara
     */
    function ambil(w, url, cara) {
        var id = w.id;
        var opsi = terpasang[id];
        var st = jalan[id] || (jalan[id] = { batal: null, kirim: false });
        var kirim = (cara.metode || 'GET') === 'POST';
        // Selama sebuah form masih dikirim, permintaan lain ditunda: hasilnya belum diketahui.
        if (st.kirim) { return Promise.resolve(false); }
        if (st.batal) { st.batal.abort(); }
        var batal = kirim || !window.AbortController ? null : new AbortController();
        st.batal = batal;
        st.kirim = kirim;
        var fokus = catatFokus(w);
        tandaMuat(w, true);
        var tuju = new URL(url.href);
        tuju.hash = '';

        return fetch(tuju.href, {
            method: kirim ? 'POST' : 'GET',
            body: kirim ? cara.isi : undefined,
            credentials: 'same-origin',
            redirect: 'follow',
            signal: batal ? batal.signal : undefined,
            headers: { Accept: 'text/html', 'X-Requested-With': 'dapur-bagian' }
        }).then(function (r) {
            return r.text().then(function (html) { return { r: r, html: html }; });
        }).then(function (h) {
            if (batal && st.batal !== batal) { return false; }
            var akhir = new URL(h.r.url || tuju.href);
            var dok = new DOMParser().parseFromString(h.html, 'text/html');
            var baru = dok.getElementById(id);
            // Dialihkan ke halaman lain (mis. halaman masuk) atau bagiannya tidak ada: pindah halaman dengan cara biasa.
            if (!baru || akhir.origin !== location.origin || akhir.pathname !== location.pathname) {
                st.kirim = false;
                location.href = kirim && !h.r.redirected ? location.href : akhir.href;

                return false;
            }
            var kini = document.getElementById(id);
            if (!kini) { st.kirim = false; location.href = akhir.href; return false; }
            fokus = catatFokus(kini) || fokus;
            var gulirY = window.scrollY;
            tandaMuat(kini, false);
            baru = document.importNode(baru, true);
            baru.setAttribute('data-bagian', '');
            kini.replaceWith(baru);
            if (dok.title) { document.title = dok.title; }
            akhir.hash = url.hash;
            var alamat = akhir.pathname + akhir.search + akhir.hash;
            var sama = alamat === location.pathname + location.search + location.hash;
            if (cara.riwayat === 'ganti' || sama) {
                history.replaceState({ dapurBagian: id }, '', alamat);
            } else if (cara.riwayat !== 'tetap') {
                history.pushState({ dapurBagian: id }, '', alamat);
            }
            st.kirim = false;
            st.batal = null;
            pulihkanFokus(baru, fokus, cara.nilaiFokus);
            if (cara.gulir) {
                var sasaran = (opsi.gulir && baru.querySelector(opsi.gulir)) || baru;
                var navbar = document.querySelector('header .navbar, nav.navbar');
                var atas = navbar ? Math.max(0, navbar.getBoundingClientRect().bottom) : 0;
                if (sasaran.getBoundingClientRect().top < atas) {
                    window.scrollTo({ top: window.scrollY + sasaran.getBoundingClientRect().top - atas - 8, behavior: 'instant' });
                }
            } else {
                // Langsung, tanpa animasi: Bootstrap memasang scroll-behavior: smooth pada halaman.
                window.scrollTo({ top: gulirY, behavior: 'instant' });
            }
            if (kirim) { pesanMelayang(baru); }
            if (opsi.sesudah) { opsi.sesudah(baru, { kirim: kirim, alamat: alamat }); }
            baru.dispatchEvent(new CustomEvent('dapur:bagian', { bubbles: true, detail: { kirim: kirim, alamat: alamat } }));

            return true;
        }).catch(function (e) {
            if (e && e.name === 'AbortError') { return false; }
            st.kirim = false;
            st.batal = null;
            tandaMuat(document.getElementById(id), false);
            // Form yang sudah terkirim tidak dikirim ulang: halaman dimuat lagi supaya keadaan sebenarnya terlihat.
            if (kirim) { location.reload(); } else { location.href = url.href; }

            return false;
        });
    }

    /** Menunggu `sebelum` milik halaman (mis. penyimpanan yang masih berjalan); false membatalkan. */
    function siap(w) {
        var opsi = terpasang[w.id];
        var h;
        try { h = opsi.sebelum ? opsi.sebelum() : true; } catch (e) { h = true; }

        return Promise.resolve(h).then(function (x) { return x !== false; });
    }

    function muat(w, url, cara) {
        return siap(w).then(function (ya) {
            var kini = document.getElementById(w.id);

            return ya && kini ? ambil(kini, url, cara || {}) : false;
        });
    }

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) { return; }
        var a = e.target.closest ? e.target.closest('a[href]') : null;
        var w = wadahDari(a);
        if (!w || a.target && a.target !== '_self' || a.hasAttribute('download') || a.closest('[data-bagian-lewati]')) { return; }
        var mentah = a.getAttribute('href');
        if (!mentah || mentah.charAt(0) === '#') { return; }
        var u = alamatSehalaman(a.href);
        if (!u) { return; }
        e.preventDefault();
        if (a.classList.contains('disabled') || a.getAttribute('aria-disabled') === 'true') { return; }
        muat(w, u, { gulir: true });
    });

    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) { return; }
        var f = e.target;
        var w = wadahDari(f);
        if (!w || f.closest('[data-bagian-lewati]') || (f.target && f.target !== '_self') || f.querySelector('input[type="file"]')) { return; }
        var t = e.submitter || null;
        var u = alamatSehalaman((t && t.hasAttribute('formaction') ? t.formAction : f.action) || location.href);
        if (!u) { return; }
        var metode = ((t && t.getAttribute('formmethod')) || f.getAttribute('method') || 'get').toLowerCase();
        if (metode !== 'get' && metode !== 'post') { return; }
        var isi;
        try { isi = t ? new FormData(f, t) : new FormData(f); } catch (x) {
            isi = new FormData(f);
            if (t && t.name) { isi.append(t.name, t.value); }
        }
        e.preventDefault();
        if (metode === 'get') {
            u.search = '';
            isi.forEach(function (v, k) { if (typeof v === 'string') { u.searchParams.append(k, v); } });
            var a = document.activeElement;
            // data-bagian-riwayat="ganti" pada form: tidak menambah riwayat (mis. kotak cari yang mencari sambil diketik).
            muat(w, u, { gulir: false, riwayat: f.getAttribute('data-bagian-riwayat') || undefined, nilaiFokus: a && f.contains(a) && 'value' in a ? a.value : undefined });
        } else {
            muat(w, u, { metode: 'POST', isi: isi, gulir: false });
        }
    });

    window.addEventListener('popstate', function () {
        var u = alamatSehalaman(location.href);
        var id = Object.keys(terpasang)[0];
        var w = id ? document.getElementById(id) : null;
        if (!u || !w) { return; }
        ambil(w, u, { riwayat: 'tetap', gulir: false });
    });

    window.dapurBagian = {
        /**
         * Menjadikan elemen ber-id ini bagian yang diperbarui di tempat.
         *
         * @param {Element} wadah
         * @param {{sebelum?: function(): (boolean|Promise<boolean|void>|void), sesudah?: function(Element, Object): void, gulir?: string}} [opsi]
         *        gulir: pemilih CSS di dalam bagian yang dibawa ke atas layar sesudah pindah tab atau halaman
         */
        pasang: function (wadah, opsi) {
            if (!wadah || !wadah.id) { return false; }
            wadah.setAttribute('data-bagian', '');
            terpasang[wadah.id] = opsi || {};
            if (!history.state || !history.state.dapurBagian) {
                history.replaceState({ dapurBagian: wadah.id }, '', location.href);
            }

            return true;
        },
        /**
         * Memuat lagi bagian ini dari alamat itu (bawaan: alamat sekarang, tanpa menambah riwayat).
         *
         * @param {string|Element} wadah elemen atau id-nya
         * @param {string} [alamat]
         * @param {{riwayat?: string, gulir?: boolean}} [cara] riwayat: 'ganti' (bawaan bila alamat tidak diberikan), 'tambah', 'tetap'
         * @return {Promise<boolean>} false bila dibatalkan atau browser pindah halaman dengan cara biasa
         */
        muat: function (wadah, alamat, cara) {
            var w = typeof wadah === 'string' ? document.getElementById(wadah) : wadah;
            var u = alamatSehalaman(alamat || location.href);
            if (!w || !w.id || !terpasang[w.id] || !u) {
                if (alamat) { location.href = alamat; } else { location.reload(); }

                return Promise.resolve(false);
            }
            cara = cara || {};

            return muat(w, u, { riwayat: cara.riwayat || (alamat ? 'tambah' : 'ganti'), gulir: !!cara.gulir });
        }
    };
})();
