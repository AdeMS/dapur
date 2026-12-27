# Mengenal folder

Sebelum mengubah apa pun, kenali dulu isi folder Dapur. Anda tidak perlu hafal; cukup tahu empat folder utamanya.

## Empat folder utama

| Folder | Isinya | Kapan Anda menyentuhnya |
|---|---|---|
| `config/` | Pengaturan: daftar modul, rute, koneksi database | Saat mengatur website |
| `module/` | Kode dan templat halaman, dikelompokkan per modul | Saat membuat halaman |
| `public/` | Satu-satunya folder yang dibuka web server | Jarang |
| `data/` | Yang ditulis website saat berjalan: cache, log, unggahan | Hampir tidak pernah |

Folder `vendor/` berisi paket yang diunduh Composer. Jangan mengubah isinya, karena akan tertimpa saat pembaruan.

## Kenapa hanya `public/` yang dibuka

Web server diarahkan ke folder `public/`, bukan ke folder Dapur. Akibatnya berkas pengaturan (termasuk kata sandi database) dan kode Anda tidak bisa diambil lewat browser. Semua permintaan masuk lewat satu berkas, `public/index.php`, yang lalu menjalankan Mezzio.

## Isi `config/`

```
config/
├── autoload/
│   ├── cache.global.php           pengaturan cache
│   ├── database.local.php.dist    contoh pengaturan database
│   └── <modul>.local.php.dist     contoh pengaturan tiap modul terpasang
├── config.php                     daftar ConfigProvider yang digabungkan
├── modul.local.php                daftar modul tambahan (dibuat saat modul diaktifkan)
├── pipeline.php                   urutan middleware
└── routes.php                     daftar rute (alamat ke handler)
```

Tiga akhiran nama berkas di `config/autoload/` punya arti:

- **`.global.php`**: pengaturan yang sama di semua tempat pemasangan. Masuk Git.
- **`.local.php`**: pengaturan khusus satu tempat, misalnya kata sandi database. Tidak masuk Git.
- **`.dist`**: contoh. Tidak dibaca Dapur sampai Anda menyalinnya menjadi berkas tanpa `.dist`.

Jadi untuk mengatur sesuatu, pola yang selalu sama adalah: salin berkas `.dist` menjadi `.local.php`, isi, lalu hapus cache konfigurasi.

> [!IMPORTANT]
> Dapur menyimpan hasil gabungan konfigurasi di cache supaya cepat. Setiap kali mengubah berkas di `config/`, jalankan `php dapur clear-config-cache`. Tanpa itu perubahan Anda belum terbaca.

## Isi `module/`

```
module/
└── App/                 modul bawaan Dapur
    ├── aset/            CSS, JS, dan gambar tampilan
    ├── src/             kode PHP
    └── templates/       templat halaman: layout, halaman bawaan, halaman error
```

Tiap modul punya susunan yang sama: `src/` untuk kode dan `templates/` untuk tampilan. Modul buatan Anda nanti berdampingan dengan `App`.

## Isi `data/`

```
data/
├── cache/        cache konfigurasi dan cache data
├── database/     berkas SQLite, bila dipakai
└── log/          log error
```

Web server harus bisa menulis ke folder ini. Di komputer sendiri biasanya sudah bisa. Di server, izinnya perlu diatur; lihat [Memasang di server](server.md).

Lanjut ke [Halaman pertama](halaman-pertama.md).
