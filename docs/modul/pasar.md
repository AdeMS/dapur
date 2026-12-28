# Pasar

Pasar mencatat **di mana membeli** (merchant dan cabangnya), **apa yang dibeli** (produk, pembuat, merek, ukuran), dan **berapa harganya**. Datanya dipakai bersama oleh semua user di satu website, jadi daftar toko dan produk saling melengkapi.

Paket: [adems/pasar](https://github.com/AdeMS/pasar)

Pasar dibuat untuk dipakai modul lain, misalnya aplikasi pencatat keuangan yang mengambil merchant dan produk dari sini.

## Memasang

```bash
# sesudah menulis "adems/pasar": "^1.3" di composer.local.json
composer update
php dapur modul aktifkan pasar
php dapur pasang
```

Aktifkan sesudah [Dashboard](dashboard.md); untuk satu website tambahkan `--website=<domain>`. Menu **Merchant**, **Produk**, dan **Riwayat Pasar** muncul di kelompok Pasar.

## Untuk pemakai

### Merchant dan pembuat

Keduanya ada dalam satu daftar usaha. Satu usaha bisa menjadi merchant (tempat membeli), pembuat (pemilik merek), atau keduanya, misalnya pabrik roti yang juga punya toko. Toko daring ditandai tersendiri.

Saat menambah usaha, cabang pertamanya bisa langsung diisi di bagian Lokasi.

### Cabang dan peta

Tiap merchant bisa punya banyak cabang, masing-masing dengan alamat, kota, dan titik peta. Semuanya boleh kosong.

Cara memasang titik:

- ketuk peta di tempatnya;
- tekan **Lokasi saya**;
- atau ketik nama tempat maupun alamat di kotak cari, lalu pilih hasilnya.

Tombol **Isi alamat dari titik** mengisi alamat dan kota dari titik yang ditandai. Isian yang Anda ketik sendiri tidak pernah ditimpa.

### Produk

Tiap produk punya pembuat, merek, **satuan**, dan **ukuran kemasan**. Dengan keduanya, harga dihitung juga per satuan dasar:

| Produk | Harga | Per liter |
|---|---|---|
| Minyak 2 liter | Rp38.000 | Rp19.000 |
| Minyak 1 liter | Rp20.000 | Rp20.000 |

Jadi kemasan yang berbeda bisa dibandingkan. Satuan yang tersedia: buah, pak, lusin, kg, gram, liter, ml, meter, cm, dan kWh.

Tiap merchant punya daftar produk yang dijualnya. Saat mengisi form, produk dari merchant yang dipilih ditawarkan lebih dulu.

### Catatan harga

Harga yang Anda lihat di toko, brosur, atau iklan bisa dicatat tanpa membeli, lengkap dengan merchant, cabang, tanggal, dan catatan. Halaman produk lalu menampilkan harga terakhir, harga termurah, dan rata-rata 90 hari.

### Gambar

Logo toko dan foto kemasan diunggah dari halaman merchant atau produk, atau langsung dari form tambah dan ubah. Gambar bisa dipotong dulu, lalu diperkecil sebelum disimpan.

### Siapa boleh mengubah

Semua user website boleh **menambah**. **Mengubah dan menghapus** hanya oleh yang menambahkannya, dan oleh Admin Website. Semua perubahan tercatat di Riwayat Pasar.

> [!NOTE]
> Data Pasar terlihat oleh semua user di website itu. Karena itu jangan mencatat nama orang atau hal pribadi sebagai merchant. Pembelian pribadi tidak pernah disimpan di Pasar; itu tetap di modul yang mencatatnya dan hanya terlihat oleh pemiliknya.

## Untuk pengelola server

Gambar disimpan di `data/upload/pasar/` di folder Dapur, yang harus bisa ditulis web server. Peta dan pencarian tempatnya memakai modul [Dunia](dunia.md), yang ikut terpasang.

## Untuk pembuat modul

Modul lain bisa memakai saran merchant dan produk di formnya sendiri, dan menambahkan merchant atau produk baru tanpa meninggalkan halaman. Modul itu juga bisa menyumbang "harga dari pembelian sendiri" ke halaman produk, yang hanya terlihat oleh pemakai bersangkutan. Rinciannya ada di [README adems/pasar](https://github.com/AdeMS/pasar#readme).

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Menu Pasar tidak ada | Modul belum diaktifkan di website itu, atau `php dapur pasang` belum dijalankan |
| Tidak bisa mengubah sebuah merchant | Bukan Anda yang menambahkannya. Minta Admin Website |
| Peta kosong | Berkas peta gagal dimuat. Periksa modul Aset dengan `php dapur periksa` |
| "Lokasi saya" tidak bekerja | Browser hanya mengizinkannya di alamat HTTPS, dan Anda perlu mengizinkan akses lokasi |
| Gambar gagal diunggah | Folder `data/upload/` tidak bisa ditulis web server |
