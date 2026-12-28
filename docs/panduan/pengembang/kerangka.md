# Kerangka modul

## Dua tempat menaruh modul

| | Di folder `module/` | Sebagai paket Composer |
|---|---|---|
| Cocok untuk | Kode khusus satu website | Kode yang dipakai di beberapa pemasangan |
| Dipasang dengan | Menyalin folder | `composer.local.json` |
| Diaktifkan dengan | Menulis di daftar modul | `php dapur modul aktifkan` |
| Contoh | [Halaman pertama](../memulai/halaman-pertama.md) | Semua modul di [daftar modul](../../modul/index.md) |

Mulailah di `module/`. Pindahkan menjadi paket saat ada pemasangan kedua yang membutuhkannya. Isi kodenya sama; yang berbeda hanya letak dan `composer.json`.

Halaman ini memakai bentuk paket.

## Susunan folder

```
toko/
├── aset/                 CSS, JS, dan gambar
├── config/
│   └── toko.local.php.dist   contoh pengaturan
├── src/
│   ├── ConfigProvider.php
│   ├── TokoSkema.php     tabel
│   ├── KelolaToko.php    aturan dan kueri
│   └── Handler/
│       └── BarangHandler.php
├── templates/
│   └── barang.phtml
├── test/
├── composer.json
└── README.md
```

Tidak ada yang wajib selain `src/ConfigProvider.php`. Susunan di atas hanya kebiasaan yang dipakai semua modul Dapur, supaya orang yang pernah membuka satu modul langsung paham modul lain.

## composer.json

```json
{
    "name": "contoh/toko",
    "description": "Modul toko untuk Dapur AdeMS.",
    "type": "library",
    "license": "BSD-3-Clause",
    "require": {
        "php": "~8.2.0 || ~8.3.0 || ~8.4.0",
        "adems/dapur-dashboard": "^2.20",
        "adems/dapur-database": "^1.3"
    },
    "autoload": {
        "psr-4": { "Toko\\": "src/" }
    },
    "extra": {
        "dapur": {
            "aset": { "contoh/toko": "aset" }
        }
    }
}
```

- **`require`** menyebut modul Dapur yang dipakai. Composer memasangnya otomatis, dan `php dapur modul nonaktifkan` menolak mematikan modul yang masih dibutuhkan.
- **`autoload`** memberi tahu PHP di mana kelas `Toko\...` berada. Ini aturan [PSR-4](https://www.php-fig.org/psr/psr-4/).
- **`extra.dapur.aset`** mendaftarkan folder berkas tampilan. Lihat [Tampilan](tampilan.md).

## ConfigProvider

```php
<?php

declare(strict_types=1);

namespace Toko;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    KelolaToko::class             => KelolaTokoFactory::class,
                    Handler\BarangHandler::class  => Handler\BarangHandlerFactory::class,
                ],
            ],
            'templates' => [
                'paths' => ['toko' => [dirname(__DIR__) . '/templates']],
            ],
            'dashboard' => [
                'halaman' => [/* lihat Halaman di dashboard */],
            ],
            'dapur' => [
                'skema' => [TokoSkema::class],
            ],
        ];
    }
}
```

Dua bagian pertama adalah milik Mezzio:

- **`dependencies`** adalah daftar cara membuat objek. Tiap kelas dipasangkan dengan sebuah *factory*, yaitu kelas kecil yang tahu bahan apa saja yang dibutuhkan. Tempat penyimpanan semua layanan itu disebut *container*. Penjelasannya ada di [dokumentasi laminas-servicemanager](https://docs.laminas.dev/laminas-servicemanager/).
- **`templates`** mendaftarkan folder templat dengan sebuah nama. Dengan `'toko'` di atas, berkas `templates/barang.phtml` dipanggil sebagai `toko::barang`.

> [!WARNING]
> Jangan memberi nilai bawaan untuk pengaturan di `ConfigProvider`, misalnya `'toko' => ['mata_uang' => 'IDR']`. Modul yang diaktifkan di sebuah website dimuat **sesudah** berkas pengaturan inti, sehingga nilai bawaan itu justru menimpa pengaturan yang sudah ditulis pengelola. Taruh nilai bawaan di kelas yang membaca pengaturannya.

## Mengaktifkan

Bila modulnya paket Composer:

```bash
php dapur modul aktifkan toko
php dapur modul aktifkan toko --website=contoh.com
```

Perintah itu mencoba memuat konfigurasi lebih dulu. Bila `ConfigProvider` Anda salah, daftar modul dikembalikan seperti semula dan pesannya ditampilkan, sehingga website tidak ikut berhenti.

Modul di folder `module/` ditulis dengan tangan di `config/modul.local.php`, atau di `'modul'` pada `config/website.php` milik website:

```php
return [
    AdeMS\Dapur\Dashboard\ConfigProvider::class,
    Toko\ConfigProvider::class,
];
```

Urutan penting: modul yang menumpang pada dashboard ditulis **sesudah** dashboard.

## Contoh pengaturan

Bila modul Anda punya pengaturan, sertakan contohnya di `config/toko.local.php.dist`. Dapur menyalin berkas itu ke `config/autoload/` pemasangan, sehingga pengelola menemukannya tanpa membuka `vendor/`.

```php
<?php

// Salin menjadi toko.local.php di folder yang sama, lalu isi.
return [
    'toko' => [
        // 'nama' => 'Toko Contoh',
    ],
];
```

Tulis semua pilihan sebagai komentar beserta penjelasannya. Contoh yang baik sering lebih berguna daripada README.

## Mengembangkan tanpa menerbitkan

Selama modul masih dikerjakan, arahkan Composer ke folder di komputer Anda. Di `composer.local.json` pemasangan:

```json
{
    "repositories": [
        { "type": "path", "url": "../toko" }
    ],
    "require": {
        "contoh/toko": "*"
    }
}
```

Composer membuat tautan ke folder itu, sehingga perubahan langsung terbaca tanpa `composer update`. Sesudah mengubah `ConfigProvider`, hapus cache konfigurasi; atau nyalakan [mode development](https://github.com/AdeMS/dapur#mode-development) di komputer Anda supaya cache tidak dipakai.

Selanjutnya: [Halaman di dashboard](halaman.md).
