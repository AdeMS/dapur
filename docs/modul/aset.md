# Aset

Modul Aset melayani berkas tampilan (CSS, JavaScript, gambar, dan font) milik Dapur dan modul-modulnya, dikelompokkan per pemilik dan per versi.

Paket: [adems/dapur-aset](https://github.com/AdeMS/dapur-aset)

Modul ini ikut terpasang bersama [Dashboard](dashboard.md). Kebanyakan pemakai tidak perlu mengaturnya; ia bekerja di belakang layar.

## Untuk apa

Tanpa modul ini, berkas tampilan harus disalin ke folder `public/`. Dengan modul ini, berkas dilayani langsung dari folder modulnya:

```
/aset/<pemilik>/<nama>/[<versi>/]<berkas>

/aset/twbs/bootstrap/5.3.8/css/bootstrap.min.css
/aset/adems/dapur/css/style.css
```

Keuntungannya:

- **Tidak ada salinan** yang bisa tertinggal sesudah pembaruan.
- **Browser boleh menyimpan lama**, karena alamat berubah begitu versi atau isi berkasnya berubah. Pengunjung selalu mendapat berkas terbaru tanpa perlu membersihkan cache.
- **Versi bisa dipilih per website**, misalnya satu website memakai versi Bootstrap yang lain.

## Dari mana aset berasal

| Sumber | Contoh | Bisa diubah dari dashboard? |
|---|---|---|
| Inti Dapur | `adems/dapur` | Tidak |
| Paket Composer | `twbs/bootstrap`, dan modul yang membawa berkas tampilan | Tidak, tetapi bisa diberi versi tambahan |
| Berkas pengaturan | yang ditulis di `'aset'` | Tidak |
| Dashboard | yang dibuat di halaman Aset | Ya |

## Halaman Aset

Ada di dashboard utama, kelompok Pengaturan, khusus Admin Super.

- **Daftar aset**, dengan folder tempat berkasnya berada di server tertulis di bawah tiap nama. Berguna saat mencari berkas mana yang perlu diubah.
- **Tambah aset** buatan sendiri: berversi atau tidak, terbuka atau wajib login.
- **Versi**: buat versi baru, unggah berkasnya, lalu **Terbitkan**.
- **Versi per website**: memilih versi mana yang dipakai tiap website.
- **Riwayat** perubahan.

> [!IMPORTANT]
> Isi versi yang sudah terbit dikunci. Itu disengaja: browser pengunjung boleh menyimpannya sampai setahun, jadi mengubah isinya diam-diam membuat sebagian pengunjung melihat berkas lama. Untuk mengubah, buat versi baru; versi lama bisa disalin sebagai titik awal.

Berkas diunggah satu per satu, satu folder sekaligus, atau sebagai ZIP yang langsung dibongkar.

## Mencari berkas dari terminal

```bash
php dapur aset daftar            # semua aset dan folder asalnya
php dapur aset info adems/dapur  # rincian satu aset dan versinya
```

## Mengubah tampilan bawaan

Berkas tampilan Dapur ada di `module/App/aset/`. Ubah di sana, bukan di salinan mana pun. Untuk website yang ingin tampilan berbeda tanpa mengubah Dapur, cara yang disarankan adalah menambahkan CSS sendiri dari modul website itu, yang dimuat sesudah CSS Dapur.

## Keamanan

- Hanya jenis berkas tertentu yang disimpan dan dilayani. Skrip dan halaman web selalu ditolak.
- Jalur berkas diperiksa, sehingga tidak bisa keluar dari folder aset.
- Gambar SVG dilayani sedemikian rupa sehingga skrip di dalamnya tidak berjalan.
- Arsip ZIP diperiksa seluruhnya sebelum dibongkar. Bila ada satu berkas yang tidak diizinkan, tidak ada yang dibongkar.

## Untuk pembuat modul

Nyatakan folder berkas tampilan di `composer.json` modul:

```json
"extra": {
    "dapur": {
        "aset": { "contoh/toko": "aset" }
    }
}
```

Lalu panggil dari templat tanpa menulis nomor versi:

```php
<link href="<?= $this->aset('contoh/toko', 'css/toko.css') ?>" rel="stylesheet">
```

Alamat yang dihasilkan selalu memuat versinya, jadi browser mengambil berkas baru begitu modul diperbarui.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Halaman tampil tanpa gaya | Jalankan `composer setup-bootstrap`, lalu `php dapur periksa` |
| Halaman beralamat `/aset` tidak bisa dibuka | Ada folder `public/aset` yang menutupinya. `php dapur periksa` menyebutkan cara membersihkannya |
| Unggahan gagal | Folder `data/aset/` tidak bisa ditulis web server |
| ZIP tidak bisa dibongkar | Ekstensi PHP `zip` belum ada. Berkas tetap bisa diunggah satu per satu |
| Perubahan CSS tidak terlihat | Versi yang sudah terbit tidak berubah. Buat versi baru, atau ubah berkas di folder modulnya |

Rujukan lengkap: [README adems/dapur-aset](https://github.com/AdeMS/dapur-aset#readme).
