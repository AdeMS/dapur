# Persyaratan

Sebelum memasang Dapur AdeMS, siapkan dua hal: PHP dan Composer.

## Yang dibutuhkan

| Kebutuhan | Keterangan |
|---|---|
| PHP 8.2, 8.3, 8.4, atau 8.5 | Bahasa pemrograman yang menjalankan Dapur |
| [Composer](https://getcomposer.org/download/) | Pengunduh dan pengatur paket PHP |
| Web server | Untuk mencoba cukup server bawaan PHP. Untuk dipakai sungguhan: Apache dengan `mod_rewrite` |
| Database (boleh nanti) | MySQL/MariaDB, PostgreSQL, atau SQLite. Dapur tetap berjalan tanpa database |

## Memeriksa PHP

Jalankan di terminal:

```bash
php -v
```

Baris pertama jawabannya menyebut versi, misalnya `PHP 8.3.14`. Bila perintahnya tidak dikenal atau versinya di bawah 8.2, pasang PHP dulu dari [php.net](https://www.php.net/downloads) atau dari pengelola paket sistem operasi Anda.

Ekstensi PHP yang dipakai inti hampir selalu sudah ada. Yang perlu diperhatikan hanya ekstensi database, sesuai database yang akan dipakai:

```bash
php -m
```

Cari `pdo_mysql`, `pdo_pgsql`, atau `pdo_sqlite` di daftar itu. Untuk mencoba, SQLite paling mudah karena tidak butuh server database.

## Memeriksa Composer

```bash
composer --version
```

Bila belum ada, ikuti [petunjuk pemasangan Composer](https://getcomposer.org/download/).

> [!NOTE]
> Di Windows, Composer sering tidak ada di PATH. Jalankan dengan jalur lengkapnya, misalnya `C:\composer\composer.bat`, atau tambahkan foldernya ke PATH.

## Modul bisa menambah kebutuhan

Modul tertentu butuh ekstensi tambahan, misalnya `gd` untuk foto profil atau `zip` untuk mengunggah aset. Anda tidak perlu menghafalnya: sesudah modul dipasang, perintah `php dapur periksa` menyebutkan apa yang kurang.

Lanjut ke [Instalasi](instalasi.md).
