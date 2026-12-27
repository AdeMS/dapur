# Database

Dapur AdeMS berjalan tanpa database. Anda baru membutuhkannya saat website menyimpan data, misalnya akun untuk login. Langkah ini mengatur koneksinya.

Dapur memakai [laminas-db](https://docs.laminas.dev/laminas-db/) dan mendukung MySQL/MariaDB, PostgreSQL, dan SQLite.

## Memilih database

| Database | Cocok untuk | Yang dibutuhkan |
|---|---|---|
| SQLite | Mencoba di komputer sendiri | Ekstensi `pdo_sqlite`. Tanpa server database |
| MySQL/MariaDB | Website di hosting umum | Ekstensi `pdo_mysql`, server database |
| PostgreSQL | Website dengan data besar atau data peta | Ekstensi `pdo_pgsql`, server database |

Untuk mengikuti tutorial ini, SQLite sudah cukup.

## Mengatur koneksi

1. Salin berkas contoh:

   ```bash
   cp config/autoload/database.local.php.dist config/autoload/database.local.php
   ```

2. Buka `config/autoload/database.local.php` dan biarkan aktif satu contoh, sesuai database Anda.

   Untuk SQLite:

   ```php
   return [
       'db' => [
           'driver'   => 'Pdo_Sqlite',
           'database' => 'data/database/dapur.sqlite',
       ],
   ];
   ```

   Untuk MySQL/MariaDB:

   ```php
   return [
       'db' => [
           'driver'   => 'Pdo_Mysql',
           'hostname' => '127.0.0.1',
           'port'     => 3306,
           'database' => 'nama_database',
           'username' => 'nama_pengguna',
           'password' => 'kata_sandi',
           'charset'  => 'utf8mb4',
       ],
   ];
   ```

   Untuk PostgreSQL, pakai `'driver' => 'Pdo_Pgsql'` dengan port `5432`.

3. Hapus cache konfigurasi, lalu uji:

   ```bash
   php dapur clear-config-cache
   php dapur cek-database
   ```

   Bila berhasil, tampil pesan seperti `Berhasil terhubung ke database SQLite 3.46.1.`

## Awalan nama tabel

Bila satu database dipakai bersama aplikasi lain, beri awalan pada nama tabel Dapur supaya tidak bertabrakan. Tambahkan di berkas yang sama:

```php
return [
    'db'       => [/* ... */],
    'database' => ['awalan_tabel' => 'situs_'],
];
```

> [!IMPORTANT]
> Tentukan awalan sebelum tabel pertama dibuat. Mengganti awalan sesudahnya tidak memindahkan tabel lama.

## Menjaga kata sandi database

- Berkas `*.local.php` tidak masuk Git, jadi kata sandi tidak ikut tersimpan di riwayat kode.
- Folder `config/` berada di luar `public/`, jadi tidak bisa dibuka dari browser.
- Di server, batasi siapa yang boleh membaca berkasnya. Caranya ada di [Memasang di server](server.md).

## Bila koneksi gagal

| Pesan | Sebab dan jalan keluar |
|---|---|
| `Koneksi database belum diatur.` | Berkas `database.local.php` belum ada, atau cache lama masih dipakai. Hapus cache konfigurasi |
| `could not find driver` | Ekstensi PDO untuk database itu belum aktif. Periksa dengan `php -m` |
| `Access denied for user ...` | Nama pengguna atau kata sandi salah, atau pengguna itu tidak diizinkan dari alamat tersebut. Di MySQL/MariaDB, `localhost` dan `127.0.0.1` dianggap berbeda |
| `Connection refused` | Server database tidak berjalan, atau `hostname` dan `port` salah |

## Tabel dibuat oleh modul

Anda tidak membuat tabel dengan tangan. Tiap modul membawa daftar tabelnya sendiri, dan satu perintah memasang semuanya. Itu dikerjakan di langkah berikutnya.

Lanjut ke [Dashboard dan login](dashboard.md).
