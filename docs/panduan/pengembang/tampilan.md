# Tampilan

Layout Dapur sudah memuat [Bootstrap 5](https://getbootstrap.com/docs/5.3/) dan [Bootstrap Icons](https://icons.getbootstrap.com/), lengkap dengan tema terang dan gelap. Sebagian besar halaman modul tidak butuh CSS sendiri.

Halaman ini menjelaskan cara menambah berkas tampilan milik modul, dan pembantu yang sudah disediakan inti supaya tidak dibuat ulang.

## CSS, JS, dan gambar modul

Taruh berkasnya di folder `aset/` modul, lalu nyatakan di `composer.json`:

```json
"extra": {
    "dapur": {
        "aset": { "contoh/toko": "aset" }
    }
}
```

Panggil dari templat lewat pembantu `aset()`:

```php
<link rel="stylesheet" href="<?= $this->aset('contoh/toko', 'css/toko.css') ?>">
<script defer src="<?= $this->aset('contoh/toko', 'js/toko.js') ?>"></script>
```

Alamat yang dihasilkan memuat versi modul. Browser boleh menyimpan berkasnya lama, dan otomatis mengambil yang baru begitu modul diperbarui. Anda tidak perlu menyalin apa pun ke `public/`. Penjelasannya ada di [manual Aset](../../modul/aset.md).

> [!NOTE]
> Tulis tag `<link>` dan `<script>` langsung di templat halaman. Halaman dashboard dirender terpisah dari layout, sehingga `headLink()` dan `inlineScript()` yang dipanggil dari templat halaman tidak sampai ke layout. Beri `defer` pada skrip supaya ia berjalan sesudah Bootstrap dimuat.

## Menulis uang dan tanggal

Pakai pembantu inti supaya semua modul menulis dengan cara yang sama:

```php
<?= $this->rupiah(1250000) ?>                      <!-- Rp12.500 -->
<?= $this->tanggal('2026-11-27') ?>                <!-- 27 Nov 2026 -->
<?= $this->tanggal('2026-11-27', 'panjang') ?>     <!-- 27 November 2026 -->
<?= $this->tanggal($b['dibuat_pada'], 'sedang', true) ?>  <!-- dengan jam, zona waktu pemakai -->
```

`rupiah()` menerima jumlah dalam sen. `tanggal()` menganggap teks tanggal dan jam sebagai UTC lalu mengubahnya ke zona waktu tampilan, dan mengikuti pilihan format jam tiap pemakai.

## Mengikuti tema

Jangan menulis warna tetap seperti `#ffffff`. Pakai kelas dan variabel Bootstrap, yang berganti sendiri di mode gelap:

```css
.toko-kotak {
    background: var(--bs-tertiary-bg);
    border: 1px solid var(--bs-border-color);
    color: var(--bs-body-color);
}
```

Coba tiap halaman baru di mode terang **dan** gelap, serta di lebar HP (sekitar 390 piksel). Tabel lebar dibungkus `<div class="table-responsive">` supaya bisa digeser tanpa melebarkan halaman.

## Pembantu JavaScript dari inti

Layout memuat beberapa skrip kecil yang bisa dipakai semua modul. Semuanya pilihan; modul tetap harus berjalan bila skripnya belum ada di inti versi lama.

### Ikon keterangan (i)

Penjelasan latar belakang sebuah isian ditaruh di balik ikon kecil, supaya form tetap ringkas:

```html
<label class="form-label" for="harga">Harga
    <button type="button" class="dapur-keterangan"
            data-bs-content="Harga ditulis tanpa titik dan tanpa Rp." aria-label="Keterangan">
        <i class="bi bi-info-circle" aria-hidden="true"></i></button></label>
```

Aturannya: penjelasan "mengapa" masuk ke ikon; petunjuk yang menentukan isian benar ("minimal 12 karakter") tetap terlihat di bawah isian.

### Memperbarui sebagian halaman

Daftar dengan tab, saringan, dan nomor halaman bisa berganti tanpa memuat ulang seluruh halaman:

```js
const wadah = document.getElementById('daftarBarang');
if (window.dapurBagian) {
    window.dapurBagian.pasang(wadah, {
        sesudah: (wadahBaru) => { /* pasang lagi pendengar pada isi yang baru */ },
    });
}
```

Server tetap menyusun halaman lengkap; skrip mengambilnya di latar dan hanya menukar elemen ber-`id` sama. Handler dan templat Anda tidak perlu diubah, dan tanpa skrip ini halaman tetap bekerja dengan memuat ulang.

### Memotong gambar

Sebelum mengunggah foto, tawarkan jendela potong:

```js
if (window.dapurPotongGambar) {
    file = await window.dapurPotongGambar(file, { bingkai: 'persegi' });
    if (!file) { return; }   // dibatalkan
}
```

Rincian ketiganya ada di [README inti](https://github.com/AdeMS/dapur#tampilan).

## Pola yang dipakai semua modul

Supaya pemakai tidak perlu belajar ulang di tiap modul:

| Keperluan | Pola |
|---|---|
| Judul halaman | Kartu kecil berisi `<h1 class="h4">` dan satu kalimat penjelas |
| Tindakan per baris | Menu titik tiga di ujung baris, bukan deretan tombol |
| Tindakan yang tidak bisa dibatalkan | Jendela konfirmasi dengan tombol merah, menyebut nama yang akan dihapus |
| Pesan berhasil | Kotak hijau yang bisa ditutup dan hilang sendiri |
| Pesan gagal | Kotak merah yang **tidak** hilang sendiri |
| Pilihan pengaturan | Kartu pilihan dengan gambar kecil, judul, dan keterangan |
| Daftar di HP | Tiap baris menjadi blok bertumpuk, bukan tabel yang digeser |
| Form panjang | Dibagi dalam tab, atau jendela per bagian |

## Bahasa di layar

- Bahasa Indonesia yang wajar, bukan terjemahan kata per kata. "Simpan", bukan "Submit".
- Tombol berupa kata kerja yang menyebut akibatnya: "Hapus barang", bukan "OK".
- Pesan kesalahan menyebut apa yang salah **dan** apa yang perlu dilakukan.
- Judul tab browser diisi dengan `headTitle()`.

Selanjutnya: [Kait ke modul lain](kait.md).
