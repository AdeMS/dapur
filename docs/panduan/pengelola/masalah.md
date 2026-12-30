# Bila ada masalah

Halaman ini disusun dari **gejala**. Cari yang paling mirip dengan yang Anda lihat.

## Dua alat pertama

```bash
php dapur periksa        # apakah server dan pengaturan benar
php dapur log-error      # kesalahan terakhir yang dialami pengunjung
```

Sebagian besar masalah terjawab oleh salah satunya. Jalankan dulu sebelum menebak.

## Halaman menampilkan kesalahan dengan kode

Kode delapan karakter itu menunjuk satu catatan di log:

```bash
php dapur log-error A1B2C3D4
php dapur log-error --semua A1B2C3D4    # bila tidak tahu dari website mana
```

Keluarannya memuat pesan kesalahan, berkas dan barisnya, serta jejak pemanggilan. Admin juga bisa membukanya dari lonceng di dashboard.

Yang dicatat tidak memuat isi form, cookie, atau kata sandi, jadi aman disalin saat meminta bantuan. Yang perlu disamarkan hanya nama domain dan jalur folder bila Anda tidak ingin membukanya.

## Semua halaman gagal, tanpa kode

Bila halaman kosong atau hanya bertulis kesalahan server, Dapur gagal sebelum sempat mencatat. Sebab yang paling sering:

| Sebab | Cara memastikan |
|---|---|
| Berkas pengaturan tidak terbaca web server | `php dapur periksa` |
| Folder `data/cache/` tidak bisa ditulis | `php dapur periksa` |
| Salah tulis di berkas pengaturan | `php -l config/autoload/nama-berkas.php` |
| Paket belum lengkap terpasang | `composer install` |
| Versi PHP web server lebih rendah dari yang dibutuhkan | Log web server |

Bila `periksa` bersih, lihat log kesalahan milik web server atau PHP. Letaknya bergantung pada server Anda.

> [!TIP]
> Masalah ini hampir selalu muncul tepat sesudah sebuah perubahan. Tanyakan dulu: apa yang terakhir diubah?

## Sesudah memperbarui, halaman tertentu gagal

| Gejala | Sebab | Perbaikan |
|---|---|---|
| Pesan "tabel belum dipasang" atau kolom tidak ditemukan | `pasang` belum dijalankan | `php dapur pasang`, juga `--website=` untuk tiap website |
| Halaman baru 404, atau templat tidak ditemukan | Cache konfigurasi lama | `php dapur clear-config-cache --semua` |
| Tampilan berantakan | Browser menyimpan berkas lama | Muat ulang paksa di browser |
| Dashboard menampilkan "Database perlu diperbarui" | Sama dengan baris pertama | `php dapur pasang` |

## Tidak bisa masuk

| Gejala | Yang diperiksa |
|---|---|
| "Email atau kata sandi salah" | Ejaan email; ganti kata sandi dengan `php vendor/bin/dapur-user ganti-sandi <email>` |
| Ditolak walau kata sandi benar | Akun dinonaktifkan, tidak punya akses ke website itu, atau terkena batasan domain email |
| Masuk berhasil lalu kembali ke halaman masuk | Folder session tidak bisa ditulis web server: `php dapur periksa` |
| Terus-menerus diminta masuk | Website dibuka lewat `http`, padahal cookie hanya dikirim lewat `https` |
| Kode verifikasi selalu ditolak | Jam HP atau jam server meleset. Lihat [Verifikasi dua langkah](dua-langkah.md) |
| Kehilangan HP dan kode cadangan | Admin Super mengatur ulang dari menu User, atau `php vendor/bin/dapur-user atur-ulang-dua-langkah <email>` |
| Semua admin terkunci | `php vendor/bin/dapur-user buat-admin <email>` dari terminal |

Akses seseorang bisa dilihat dengan `php vendor/bin/dapur-user daftar-akses <email>`.

## Email tidak sampai

```bash
php vendor/bin/dapur-email info                  # pengaturan yang terbaca, tanpa kata sandi
php vendor/bin/dapur-email uji anda@contoh.com   # kirim satu email uji
```

Bila email uji gagal, pesannya menyebut sebabnya. Bila berhasil dikirim tetapi tidak sampai, periksa folder spam dan catatan domain pengirim (SPF dan DKIM) di penyedia email Anda. Rinciannya ada di [manual Email](../../modul/email.md).

## Unggahan gagal

| Gejala | Sebab |
|---|---|
| Semua unggahan gagal | Folder `data/` tujuan tidak bisa ditulis web server |
| Hanya berkas besar yang gagal | Batas unggah PHP (`upload_max_filesize`, `post_max_size`) |
| Hanya jenis tertentu | Jenis berkas itu memang tidak diterima |
| Hanya satu orang | Kuota orang itu penuh |

## Website lambat

- **Sesudah cache dihapus**, permintaan pertama memang lebih lama karena pengaturan digabung ulang. Permintaan berikutnya normal.
- **Mode development menyala.** Mode ini mematikan cache konfigurasi. Periksa dengan `composer development-status`, matikan dengan `composer development-disable`.
- **Server kehabisan memori.** Lihat pemakaian memori dan swap di server.

## Website dibuka tetapi tampil "Website tidak ditemukan"

Domain itu belum terdaftar, atau terdaftar tetapi foldernya tidak ada:

```bash
php dapur daftar-website
```

## Meminta bantuan

Sertakan empat hal, dan orang yang membantu jarang perlu bertanya balik:

1. Apa yang Anda lakukan, dan apa yang Anda harapkan terjadi.
2. Apa yang terjadi, termasuk kode kesalahannya.
3. Keluaran `php dapur periksa` dan `php dapur log-error <kode>`.
4. Versi yang terpasang: `composer show "adems/*"`.

Jangan menyertakan isi berkas `*.local.php`.
