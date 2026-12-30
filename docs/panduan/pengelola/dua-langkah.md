# Verifikasi dua langkah

Verifikasi dua langkah meminta kode dari HP sesudah kata sandi. Halaman ini untuk pengelola: menyiapkan, mewajibkan, dan menolong orang yang terkunci. Cara pemakaiannya ada di [panduan pemakai](../pemakai/dua-langkah.md).

## Kenapa perlu

Akun admin berkuasa besar, dan Admin Super berkuasa atas semua website. Satu kata sandi yang bocor cukup untuk mengambil alih semuanya. Dengan langkah kedua, kata sandi saja tidak lagi cukup.

Caranya mengikuti standar terbuka TOTP: tanpa SMS, tanpa layanan luar, dan tanpa biaya.

## Menyiapkan

Dikerjakan sekali, lewat terminal di folder Dapur.

1. Pasang tabelnya:

   ```bash
   php dapur pasang
   ```

2. Salin contoh pengaturan, lalu buat kuncinya:

   ```bash
   cp config/autoload/keamanan.local.php.dist config/autoload/keamanan.local.php
   php -r 'echo base64_encode(random_bytes(32)), PHP_EOL;'
   ```

3. Tempel hasil perintah terakhir ke `'kunci_dua_langkah'` di berkas itu.

4. Batasi izinnya, karena berkas ini berisi rahasia:

   ```bash
   chgrp www-data config/autoload/keamanan.local.php
   chmod 640 config/autoload/keamanan.local.php
   ```

   Ganti `www-data` dengan grup web server Anda.

5. Periksa, lalu hapus cache:

   ```bash
   php dapur periksa
   php dapur clear-config-cache --semua
   ```

Sesudah itu tab **Keamanan** tampil di Pengaturan & Privasi tiap orang. Sampai langkah ini dikerjakan, login tidak berubah sama sekali.

Dengan banyak website, taruh kunci di pengaturan **inti**. Akun dipakai bersama, jadi kuncinya harus sama di semua website.

## Menjaga kunci

Kunci itu dipakai untuk mengenkripsi rahasia tiap akun di database. Tujuannya: orang yang mendapatkan salinan database saja tidak bisa membuat kode.

> [!WARNING]
> Bila kunci hilang atau diganti, rahasia yang tersimpan tidak bisa dibuka lagi. Semua orang yang sudah mengaktifkan akan ditolak di halaman kode, dan harus diatur ulang satu per satu.

Karena itu:

- **Simpan salinan kunci di luar server**, misalnya di pengelola kata sandi.
- **Jangan menyimpannya bersama cadangan database.** Orang yang mendapatkan keduanya mendapatkan semuanya.
- **Jangan mengirimnya** lewat obrolan atau email.
- Pemasangan uji dan pemasangan sungguhan memakai kunci berbeda.

## Mewajibkan

Bawaannya tiap orang memutuskan sendiri. Untuk mewajibkan, tambahkan di berkas pengaturan:

```php
return ['user' => ['dua_langkah' => 'admin']];
```

| Nilai | Yang wajib |
|---|---|
| `pilihan` | Tidak ada. Ini bawaannya |
| `admin` | Admin Super dan Admin Website |
| `semua` | Semua akun di website itu |

Pengaturan ini boleh berbeda tiap website: tulis di `config/autoload/` milik website itu. Kuncinya tetap satu, di inti.

Orang yang wajib tetapi belum mengaktifkan **tetap bisa masuk**, lalu langsung diarahkan ke tab Keamanan. Halaman lain baru terbuka sesudah ia selesai. Dengan cara ini, mewajibkan tidak mengunci siapa pun di luar.

Urutan yang disarankan:

1. Siapkan kuncinya, dan aktifkan di akun Anda sendiri lebih dulu.
2. Beri tahu admin lain, dan beri waktu beberapa hari.
3. Baru ubah menjadi `admin`.

> [!NOTE]
> Bila kebijakan mewajibkan tetapi kunci belum diisi, tidak ada yang ditahan, karena tidak ada yang bisa diaktifkan. `php dapur periksa` melaporkan keadaan itu sebagai kegagalan.

## Melihat siapa yang sudah mengaktifkan

Di menu **User**, akun yang sudah mengaktifkan diberi tanda perisai hijau di samping namanya.

## Menolong yang terkunci

Orang yang kehilangan HP **dan** kode cadangannya tidak bisa masuk dan tidak bisa memulihkan sendiri.

| Siapa | Caranya |
|---|---|
| Admin Super | Menu **User** di dashboard utama, menu titik tiga pada akun itu, **Atur ulang verifikasi dua langkah** |
| Pengelola server | `php vendor/bin/dapur-user atur-ulang-dua-langkah <email>` |

Admin Website tidak bisa, karena akun berlaku di semua website. Perintah terminal berguna untuk Admin Super terakhir yang terkunci.

Sesudah diatur ulang:

- akun itu masuk dengan kata sandi saja, sampai mengaktifkannya lagi;
- semua perangkat yang diingat dilupakan;
- tindakannya tercatat di riwayat akun beserta pelakunya;
- pemilik akun dikabari lewat email.

> [!IMPORTANT]
> Permintaan atur ulang adalah cara paling mudah menipu admin. **Pastikan dulu bahwa yang meminta memang pemilik akunnya**, lewat jalur yang sudah Anda kenal: tatap muka, atau nomor telepon yang memang miliknya. Jangan mengandalkan email atau pesan dari nomor baru.

## Yang dicatat

| Catatan | Isinya |
|---|---|
| Riwayat masuk | **Kode salah**, dan **Masuk (kode cadangan)** |
| Riwayat akun | Diaktifkan, dimatikan, diatur ulang, dan kode cadangan dibuat ulang |
| Email ke pemilik akun | Perubahan di atas, dan tiap pemakaian kode cadangan |

Beberapa "Kode salah" berturut-turut pada satu akun berarti ada yang tahu kata sandinya. Minta pemiliknya mengganti kata sandi.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Tab Keamanan tidak ada | `php dapur pasang` belum dijalankan |
| Tab ada, tetapi berkata "belum disiapkan di server ini" | Kunci belum diisi, atau cache belum dihapus |
| Semua orang ditolak di halaman kode | Kunci berganti atau hilang. Kembalikan kunci lama; bila tidak ada, atur ulang tiap akun |
| Satu orang selalu ditolak | Jam HP-nya meleset. Minta ia menyalakan jam otomatis |
| Banyak orang ditolak sesekali | Jam **server** meleset. Samakan jam server dengan layanan waktu |
| Halaman gagal sesudah mengisi kunci | Berkas pengaturan tidak terbaca web server, atau kuncinya bukan base64 dari 32 byte. Jalankan `php dapur periksa` |

Rincian teknisnya ada di [README adems/dapur-user](https://github.com/AdeMS/dapur-user#verifikasi-dua-langkah).
