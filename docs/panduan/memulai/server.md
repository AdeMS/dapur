# Memasang di server

Sampai di sini Dapur berjalan di komputer Anda. Langkah ini memindahkannya ke server supaya bisa dibuka orang lain.

Contoh di halaman ini memakai Apache di Linux, susunan yang paling umum.

## 1. Menaruh Dapur di server

Pasang di server dengan cara yang sama seperti di komputer sendiri:

```bash
composer create-project adems/dapur dapur
```

Lalu salin yang khusus milik Anda: folder modul buatan sendiri, `composer.local.json`, `config/modul.local.php`, `config/routes.php`, dan berkas `config/autoload/*.local.php`. Jalankan `composer update` sesudahnya.

> [!TIP]
> Simpan modul buatan Anda di Git. Pindah ke server lalu tinggal mengambilnya, dan perubahan berikutnya mudah dikirim.

## 2. Mengarahkan web server ke `public/`

*Document root* domain Anda harus menunjuk ke folder `public/`, bukan ke folder Dapur. Dengan begitu berkas pengaturan dan kode tidak bisa diambil dari browser.

Contoh untuk Apache:

```apache
<VirtualHost *:443>
    ServerName contoh.com
    DocumentRoot /var/www/dapur/public

    <Directory /var/www/dapur/public>
        AllowOverride All
        Require all granted
    </Directory>

    # ... pengaturan sertifikat SSL
</VirtualHost>
```

`AllowOverride All` diperlukan supaya berkas `public/.htaccess` dibaca. Modul `mod_rewrite` harus aktif.

Di hosting bersama, biasanya ada pengaturan "document root" per domain di panel. Arahkan ke folder `public/`.

## 3. HTTPS

Berkas `public/.htaccess` mengalihkan semua permintaan `http://` ke `https://`. Jadi server perlu sertifikat SSL. Sertifikat gratis bisa didapat dari [Let's Encrypt](https://letsencrypt.org/), dan banyak panel hosting sudah menyediakannya.

Bila memakai Apache tanpa SSL, misalnya di komputer sendiri dengan XAMPP atau Laragon, website akan dialihkan lalu gagal dibuka. Nonaktifkan pengalihannya dengan memberi tanda `#` di depan dua baris ini di `public/.htaccess`:

```apache
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## 4. Izin folder

Web server berjalan sebagai pengguna tersendiri, misalnya `www-data` di Debian dan Ubuntu atau `apache` di RHEL. Pengguna itu harus bisa **menulis** ke folder `data/` dan **membaca** berkas pengaturan.

Untuk folder cache, jadikan web server pemiliknya dan beri grup Anda hak tulis:

```bash
chown -R www-data:nama-grup-anda data/cache
chmod -R 2770 data/cache
```

Arti `2770`: pemilik dan grup boleh membaca dan menulis, pengguna lain di server tidak boleh masuk sama sekali, dan berkas baru di dalamnya ikut grup itu. Angka nol di ujung penting, karena cache konfigurasi ikut menyimpan kata sandi database.

Untuk berkas pengaturan yang berisi rahasia:

```bash
chgrp www-data config/autoload/database.local.php
chmod 640 config/autoload/database.local.php
```

Folder data lain (`data/log`, `data/berkas`, `data/upload`) diperlakukan sama dengan `data/cache`.

> [!WARNING]
> Jangan memakai `chmod 777` di server yang dipakai bersama orang lain. Semua pengguna server bisa membaca kata sandi database dari cache, bahkan menaruh berkas palsu yang lalu dijalankan website Anda.

## 5. Memeriksa

Anda tidak perlu menebak izin mana yang kurang:

```bash
php dapur periksa
```

Tiap baris bertanda centang, peringatan, atau silang. Yang bermasalah disertai perintah perbaikannya.

> [!IMPORTANT]
> Jalankan `php dapur periksa` **sebelum** menghapus cache konfigurasi di server. Satu berkas pengaturan yang tidak terbaca web server membuat semua halaman gagal begitu cache dibuat ulang.

## 6. Bila halaman menampilkan kesalahan

Halaman error Dapur menampilkan sebuah kode, misalnya `57EBA21A`, bukan rincian kesalahannya. Rinciannya ada di log:

```bash
php dapur log-error 57EBA21A
```

Tanpa kode, perintah itu menampilkan beberapa kesalahan terakhir. Dari dashboard, admin bisa melihat hal yang sama lewat ikon lonceng.

Jangan menyalakan mode development di server yang terbuka ke internet. Mode itu menampilkan rincian kesalahan lengkap, termasuk isi pengaturan, kepada siapa pun yang membuka halamannya.

Lanjut ke [Memperbarui](memperbarui.md).
