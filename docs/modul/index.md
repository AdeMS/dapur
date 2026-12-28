# Modul

Dapur AdeMS dimulai kecil, lalu tumbuh lewat modul. Tiap modul adalah paket Composer tersendiri: dipasang bila perlu, dan diperbarui tanpa menyentuh modul lain.

Semua modul di halaman ini terbuka dan berlisensi BSD-3-Clause. Ketuk nama modul untuk membuka manualnya. Rujukan teknis lengkap ada di berkas README tiap paket di GitHub, lewat tautan di kolom Paket.

## Cara memasang modul

Polanya sama untuk semua modul:

1. Tulis paketnya di `composer.local.json`, lalu `composer update`.
2. Aktifkan: `php dapur modul aktifkan <nama>`.
3. Bila modul menyimpan data: `php dapur pasang`.

Contoh lengkapnya ada di [Dashboard dan login](../panduan/memulai/dashboard.md).

## Dasar

| Modul | Paket | Kegunaan |
|---|---|---|
| **Inti** | [adems/dapur](https://github.com/AdeMS/dapur) | Kerangka websitenya: Mezzio, tampilan Bootstrap dengan tema terang dan gelap, halaman error, log error, cache, koneksi database, mode pemeliharaan |
| **[Database](database.md)** | [adems/dapur-database](https://github.com/AdeMS/dapur-database) | Memasang dan memperbarui tabel semua modul dengan satu perintah, `php dapur pasang`. Juga `php dapur periksa` untuk memeriksa kesiapan server |
| **[Multi-website](multi-website.md)** | [adems/dapur-multiwebsite](https://github.com/AdeMS/dapur-multiwebsite) | Satu pemasangan Dapur melayani banyak domain. Tiap website punya modul, tampilan, pengaturan, dan datanya sendiri |

## Akun dan pengelolaan

| Modul | Paket | Kegunaan |
|---|---|---|
| **[User](user.md)** | [adems/dapur-user](https://github.com/AdeMS/dapur-user) | Akun dan login: peran, undangan dan lupa kata sandi lewat email, satu akun banyak email, foto profil, riwayat login, "ingat saya", menggabungkan akun |
| **[Dashboard](dashboard.md)** | [adems/dapur-dashboard](https://github.com/AdeMS/dapur-dashboard) | Halaman pengelolaan dengan menu samping: beranda berisi kartu yang bisa disusun, notifikasi, kelola user, pesan error. Modul lain menaruh halamannya di sini |
| **[Organisasi](organisasi.md)** | [adems/dapur-organisasi](https://github.com/AdeMS/dapur-organisasi) | Perusahaan atau tim: anggota lewat undangan, masa berlaku, peran dan izin per modul, peran buatan sendiri, akses antar organisasi |

## Berkas dan tampilan

| Modul | Paket | Kegunaan |
|---|---|---|
| **[Berkas](berkas.md)** | [adems/dapur-berkas](https://github.com/AdeMS/dapur-berkas) | Berkas dan folder milik tiap user: unggah, berbagi ke akun lain, tautan publik, tempat sampah, kuota |
| **[Aset](aset.md)** | [adems/dapur-aset](https://github.com/AdeMS/dapur-aset) | Melayani CSS, JavaScript, gambar, dan font milik modul, per versi. Versi Bootstrap bisa dipilih per website |
| **[Panduan](panduan.md)** | [adems/dapur-panduan](https://github.com/AdeMS/dapur-panduan) | Menampilkan folder berisi berkas Markdown sebagai halaman website. Website yang sedang Anda baca memakai modul ini |

## Sambungan ke luar

| Modul | Paket | Kegunaan |
|---|---|---|
| **[Email](email.md)** | [adems/dapur-email](https://github.com/AdeMS/dapur-email) | Mengirim email lewat SMTP dengan templat. Dipakai modul lain untuk undangan dan pemberitahuan |
| **[Google](google.md)** | [adems/dapur-google](https://github.com/AdeMS/dapur-google) | Sambungan akun Google lewat OAuth dan Google Calendar, untuk dipakai modul lain |
| **[AI](ai.md)** | [adems/dapur-ai](https://github.com/AdeMS/dapur-ai) | Halaman tanya jawab dengan mesin AI yang bisa diganti atau dimatikan. Modul lain menyediakan alat hanya-baca untuknya |

## Data bersama

| Modul | Paket | Kegunaan |
|---|---|---|
| **[Dunia](dunia.md)** | [adems/dunia](https://github.com/AdeMS/dunia) | Data rujukan untuk modul lain: daftar mata uang, kurs harian, dan pencarian tempat di peta |
| **[Pasar](pasar.md)** | [adems/pasar](https://github.com/AdeMS/pasar) | Merchant, cabang, pembuat, produk, dan catatan harga yang dipakai bersama di satu website |

## Modul mana yang saya butuhkan?

| Keinginan | Pasang |
|---|---|
| Website dengan halaman sendiri, tanpa login | Inti saja |
| Ada login dan halaman pengelolaan | Dashboard (membawa User, Database, Email, Berkas, dan Aset) |
| Beberapa domain dari satu pemasangan | Tambah Multi-website |
| Pemakai dikelompokkan per perusahaan atau tim, dengan hak berbeda | Tambah Organisasi |
| Halaman dokumentasi atau panduan | Tambah Panduan |

## Membuat modul sendiri

Modul Dapur adalah modul Mezzio biasa: satu `ConfigProvider` ditambah kode dan templatnya. Contoh paling sederhana ada di [Halaman pertama](../panduan/memulai/halaman-pertama.md). Cara mendaftarkan tabel, halaman dashboard, izin, dan menu dijelaskan di README modul yang menyediakannya, dan akan dirangkum di panduan pengembang.
