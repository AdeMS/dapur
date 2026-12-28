# Banyak website

Satu pemasangan Dapur bisa melayani beberapa website dengan domain berbeda. Kodenya satu, sehingga pembaruan cukup dikerjakan sekali; pengaturan, modul, dan datanya terpisah per website. Yang mengerjakannya modul [Multi-website](../../modul/multi-website.md).

Halaman ini merangkum keputusan yang perlu diambil. Langkah per langkahnya ada di manual modul itu.

## Istilah

| Istilah | Arti |
|---|---|
| **Inti** | Folder pemasangan Dapur. Kode semua modul ada di sini |
| **Website** | Satu domain dengan pengaturan dan datanya sendiri |
| **Dashboard utama** | Dashboard milik inti, untuk Admin Super: daftar website dan semua akun |
| **Dashboard website** | Dashboard milik satu website, untuk pemakai website itu |

## Yang dipakai bersama dan yang terpisah

| | Bersama | Terpisah per website |
|---|---|---|
| Kode modul (`vendor/`) | ya | |
| Akun dan kata sandi | ya, bila databasenya sama | |
| Modul yang aktif | modul inti | modul pilihan website |
| Pengaturan | bawaan inti | `config/autoload/` website |
| Cache, log, unggahan | | ya |
| Peran orang | | ya |

Akun yang dipakai bersama berarti satu orang cukup punya satu kata sandi untuk semua website, sedangkan perannya diatur per website.

## Keputusan 1: di mana website disimpan

- **Folder domain**: website punya folder sendiri. Pilih ini bila tiap website dikelola orang berbeda, atau perlu dicadangkan dan dipindahkan sendiri-sendiri.
- **Terpusat**: website disimpan di dalam folder inti. Pilih ini bila semuanya Anda kelola sendiri.

Keduanya bisa dicampur dalam satu pemasangan.

## Keputusan 2: modul di inti atau di website

Modul yang diaktifkan di inti berlaku untuk **semua** website. Modul yang diaktifkan di sebuah website hanya berlaku di sana.

```bash
php dapur modul aktifkan email                        # inti: semua website bisa mengirim email
php dapur modul aktifkan pasar --website=contoh.com   # hanya contoh.com
```

Patokannya: aktifkan di inti hanya yang memang dibutuhkan semuanya. Halaman dan menu sebuah aplikasi hampir selalu tempatnya di website.

## Keputusan 3: satu database atau banyak

Bawaannya semua website memakai database inti. Sebuah website bisa memakai database sendiri dengan menaruh `database.local.php` di folder `config/autoload/` miliknya.

| | Satu database | Database sendiri |
|---|---|---|
| Akun | Satu akun untuk semua website | Akun terpisah |
| Cadangan | Satu kali untuk semuanya | Per website |
| Cocok untuk | Website milik satu pihak | Website milik pihak berbeda |

## Urutan menambah website

```bash
php dapur buat-website contoh.com --judul="Contoh"
php dapur modul aktifkan dashboard --website=contoh.com
php dapur pasang --website=contoh.com
php dapur periksa --website=contoh.com
```

Lalu arahkan domainnya ke folder `public/` yang benar di web server, dan buat admin website itu:

```bash
php vendor/bin/dapur-user buat-admin admin@contoh.com --website=contoh.com
```

## Yang sering terlupa

- **`--website=`**. Tanpa pilihan itu, perintah berjalan untuk inti. Sesudah memperbarui paket, jalankan `php dapur pasang` untuk inti **dan** tiap website yang memakai modul bertabel.
- **Cache per website.** Sesudah memperbarui, hapus semuanya: `php dapur clear-config-cache --semua`.
- **Website wajib terdaftar.** Domain yang tidak ada di daftar mendapat halaman "Website tidak ditemukan", walaupun foldernya ada.
- **Dashboard utama hanya di alamat inti.** Ia tidak tampil di domain website.
