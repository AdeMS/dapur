# Berkas pengaturan

Dapur tidak punya halaman "pengaturan server" di browser. Pengaturan ditulis di berkas PHP, sehingga bisa dibaca, dibandingkan, dan dicadangkan seperti berkas lain. Halaman ini menjelaskan di mana letaknya dan cara menjaganya.

## Di mana pengaturan ditulis

| Berkas | Isinya | Masuk Git? |
|---|---|---|
| `config/autoload/*.global.php` | Pengaturan yang sama di semua tempat, tanpa rahasia | ya |
| `config/autoload/*.local.php` | Pengaturan pemasangan ini: kata sandi, kunci, alamat | tidak |
| `config/autoload/*.dist` | Contoh. **Tidak dimuat** | sebagian |
| `config/modul.local.php` | Daftar modul yang aktif di inti | tidak |
| `composer.local.json` | Daftar paket tambahan pemasangan ini | tidak |
| `config/multiwebsite.local.php` | Daftar website | tidak |

Berkas di `config/autoload/` dimuat menurut abjad, `global` lebih dulu lalu `local`, dan yang belakangan menimpa yang sebelumnya. Nama berkasnya bebas; yang dibaca adalah isinya. Kebiasaannya satu berkas per modul, misalnya `email.local.php`.

## Memakai contoh pengaturan

Tiap modul membawa contoh pengaturan. Dapur menaruh salinannya di `config/autoload/` supaya tidak perlu dicari di dalam `vendor/`.

```bash
cp config/autoload/email.local.php.dist config/autoload/email.local.php
```

Lalu isi salinannya. Berkas `.dist` sendiri ditulis ulang tiap paketnya diperbarui, jadi jangan menyunting yang itu.

```bash
php dapur contoh --semua --periksa    # contoh mana yang ada atau perlu disegarkan
```

## Menjaga berkas yang berisi rahasia

Berkas yang memuat kata sandi atau kunci harus bisa dibaca web server, tetapi tidak oleh pengguna lain di server:

```bash
chgrp www-data config/autoload/email.local.php
chmod 640 config/autoload/email.local.php
```

Ganti `www-data` dengan grup web server Anda. Bila ragu, biarkan Dapur yang memeriksa:

```bash
php dapur periksa
```

Perintah itu melaporkan dua macam kesalahan yang berlawanan: berkas yang **tidak bisa dibaca** web server, dan berkas rahasia yang **terlalu terbuka**.

> [!IMPORTANT]
> Satu berkas pengaturan yang tidak terbaca web server membuat **semua** halaman gagal, tanpa catatan di log error. Selalu jalankan `php dapur periksa` sesudah menambah atau memindah berkas pengaturan, sebelum menghapus cache.

## Sesudah mengubah pengaturan

Pengaturan digabung sekali lalu disimpan sebagai cache supaya website cepat. Perubahan baru terbaca sesudah cache dihapus:

```bash
php dapur clear-config-cache           # inti
php dapur clear-config-cache --semua   # inti dan semua website
```

Cache itu menyimpan hasil gabungan semua pengaturan, termasuk kata sandi database. Karena itu folder `data/cache/` harus tertutup bagi pengguna lain di server.

## Pengaturan yang biasa diisi

| Urusan | Berkas contoh | Penjelasan |
|---|---|---|
| Database | `database.local.php.dist` | [Database](../memulai/database.md) |
| Email keluar | `email.local.php.dist` | [Email](../../modul/email.md) |
| Zona waktu, alamat website, domain email | `user.local.php.dist` | [User](../../modul/user.md) |
| Verifikasi dua langkah | `keamanan.local.php.dist` | [Verifikasi dua langkah](dua-langkah.md) |
| Alamat dashboard | `dashboard.local.php.dist` | [Dashboard](../../modul/dashboard.md) |
| Kuota dan lokasi berkas | `berkas.local.php.dist` | [Berkas](../../modul/berkas.md) |
| Sambungan Google | `google.local.php.dist` | [Google](../../modul/google.md) |
| Mesin AI | `ai.local.php.dist` | [AI](../../modul/ai.md) |
| Kurs dan pencarian tempat | `dunia.local.php.dist` | [Dunia](../../modul/dunia.md) |

## Kebiasaan yang baik

- **Jangan menaruh rahasia di berkas `.global.php`**, karena berkas itu masuk Git.
- **Jangan mengirim isi berkas `.local.php`** lewat obrolan atau email. Bila perlu menunjukkannya, samarkan kata sandinya.
- **Simpan salinan kunci di luar server.** Sebagian modul mengenkripsi data dengan kunci di berkas pengaturannya. Bila kunci itu hilang, data yang dienkripsi tidak bisa dibaca lagi.
- **Catat perubahan.** Berkas pengaturan tidak punya riwayat. Catatan singkat "kapan, apa, kenapa" sangat menolong beberapa bulan kemudian.
