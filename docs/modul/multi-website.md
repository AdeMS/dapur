# Multi-website

Modul ini membuat satu pemasangan Dapur AdeMS, yang disebut **inti**, melayani banyak website. Tiap website punya pengaturan, halaman, modul, cache, dan log sendiri, sedangkan kode Dapur dan folder `vendor/` cukup satu.

Paket: [adems/dapur-multiwebsite](https://github.com/AdeMS/dapur-multiwebsite)

## Kapan dipakai

- Anda mengelola beberapa domain dan tidak ingin memperbarui Dapur satu per satu.
- Beberapa website memakai akun login yang sama.
- Anda ingin satu dashboard utama untuk mengawasi semuanya.

Tanpa daftar website, modul ini diam dan Dapur berjalan sebagai satu website seperti biasa.

## Memasang

Tulis di `composer.local.json` di folder inti, lalu `composer update`:

```json
{
    "require": {
        "adems/dapur-multiwebsite": "^1.3"
    }
}
```

Modul ini bekerja sendiri dan tidak perlu diaktifkan. Ia mulai berlaku begitu daftar website dibuat:

```bash
cp vendor/adems/dapur-multiwebsite/config/multiwebsite.local.php.dist config/multiwebsite.local.php
```

## Daftar website

Semua website tercatat di satu berkas, `config/multiwebsite.local.php`:

```php
<?php

return [
    // Alamat yang menampilkan inti (dashboard utama)
    'dashboard' => ['dashboard.contoh.com'],

    // Folder tempat website baru dibuat
    'folder_utama' => '/var/www',

    'website' => [
        'contoh.com' => [
            'lokasi' => '/var/www/contoh.com',
            'alias'  => ['www.contoh.com'],
        ],
        'blog.contoh.com' => [],
    ],
];
```

| Kunci | Arti |
|---|---|
| `dashboard` | Alamat yang menampilkan inti. Dashboard utama hanya bisa dibuka dari alamat ini |
| `website` | Daftar website. Kuncinya nama website, yaitu domain utamanya |
| `lokasi` | Folder website itu. Tanpa `lokasi`, website disimpan di dalam folder inti |
| `alias` | Domain lain yang membuka website yang sama. Boleh lebih dari satu |

> [!IMPORTANT]
> Website wajib terdaftar. Domain yang tidak ada di daftar, termasuk yang dibuka lewat alamat IP, mendapat halaman "Website tidak ditemukan". Dengan begitu semua website terlihat di satu tempat dan tidak ada yang tampil tanpa sengaja.

## Membuat website

```bash
php dapur buat-website contoh.com --judul="Contoh"
```

Perintah ini membuat folder website lengkap, mendaftarkannya, lalu menampilkan ringkasannya. Berkas yang sudah ada tidak ditimpa.

| Pilihan | Kegunaan |
|---|---|
| `--judul="Contoh"` | Judul website |
| `--alias=www.contoh.com` | Domain tambahan |
| `--lokasi=/srv/contoh.com` | Folder selain bawaan |
| `--terpusat` | Simpan di dalam folder inti (lihat di bawah) |

Daftar website yang ada:

```bash
php dapur daftar-website
```

## Dua cara menyimpan website

**Folder domain.** Website punya folder sendiri, dan *document root* domainnya diarahkan ke `public/` di folder itu.

```
/var/www/contoh.com/
├── config/
│   ├── autoload/     pengaturan khusus website ini
│   ├── routes.php    rute website
│   └── website.php   judul, tema, dan daftar modul
├── data/             cache, log, dan unggahan website
├── module/           modul khusus website
└── public/
    ├── .htaccess
    └── index.php     beberapa baris yang memanggil inti
```

**Terpusat.** Website tidak punya folder sendiri. *Document root* domainnya diarahkan ke `public/` inti, dan Dapur mengenali website dari nama domain yang dibuka.

```
<inti>/config/website/blog.contoh.com/   pengaturan, rute, modul
<inti>/data/website/blog.contoh.com/     cache, log, unggahan
```

Pilih folder domain bila tiap website dikelola orang berbeda atau perlu dicadangkan sendiri-sendiri. Pilih terpusat bila semuanya Anda kelola sendiri dan ingin semua berada di satu tempat.

## Mengatur satu website

Isi `config/website.php` milik website:

```php
<?php

return [
    'judul' => 'Contoh',
    'tema'  => 'dapur',
    'modul' => [
        AdeMS\Dapur\Dashboard\ConfigProvider::class,
    ],
];
```

Modul di daftar ini hanya berlaku untuk website itu. Cara mudah mengisinya:

```bash
php dapur modul aktifkan dashboard --website=contoh.com
php dapur modul daftar --website=contoh.com
```

Pengaturan disusun berlapis, dan lapisan yang belakangan menimpa yang sebelumnya:

1. Bawaan inti: modul inti dan `config/autoload/` inti.
2. Modul pilihan website.
3. `config/autoload/` milik website.

Jadi website bisa memakai database sendiri cukup dengan menaruh `database.local.php` di folder `config/autoload/` miliknya.

> [!NOTE]
> Modul yang diaktifkan di inti (`config/modul.local.php`) berlaku untuk **semua** website. Aktifkan di inti hanya yang memang dibutuhkan semuanya, dan sisanya per website.

## Perintah untuk satu website

Hampir semua perintah Dapur menerima `--website=`:

```bash
php dapur clear-config-cache --website=contoh.com
php dapur pasang --website=contoh.com
php dapur log-error --website=contoh.com
php dapur periksa --website=contoh.com
```

Untuk semuanya sekaligus:

```bash
php dapur clear-config-cache --semua
php dapur periksa --semua
php dapur log-error --semua
```

Tanpa pilihan itu, perintah berjalan untuk inti.

## Alias dan mesin pencari

Mesin pencari menganggap alias sebagai salinan halaman yang sama. Bila itu tidak diinginkan, alihkan alias ke domain utama lewat `.htaccess` website:

```apache
RewriteCond %{HTTP_HOST} !^contoh\.com$ [NC]
RewriteRule ^ https://contoh.com%{REQUEST_URI} [L,R=301]
```

## Izin folder

Folder `data/` tiap website diisi web server. Cache konfigurasi di dalamnya ikut memuat kata sandi database, jadi `data/cache/` dan `data/log/` sebaiknya hanya bisa dibuka pemilik dan grup web server (`2770`). Penjelasannya sama dengan [Memasang di server](../panduan/memulai/server.md), dan `php dapur periksa --semua` menunjukkan yang kurang.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| "Website tidak ditemukan" | Domain belum ada di daftar, atau foldernya belum dibuat. Periksa dengan `php dapur daftar-website` |
| Perubahan pengaturan tidak terbaca | Cache website belum dihapus: `php dapur clear-config-cache --website=<domain>` |
| Halaman website 500 tanpa catatan di log | Web server tidak bisa menulis ke folder `data/` website. Jalankan `php dapur periksa --website=<domain>` |
| Gambar dan CSS tidak tampil di website | Website lama punya tautan `public/aset` yang rusak. Hapus tautan itu; dengan modul aset aktif, berkas tampilan dilayani Dapur sendiri |

Rujukan lengkap: [README adems/dapur-multiwebsite](https://github.com/AdeMS/dapur-multiwebsite#readme).
