# Instalasi

Di langkah ini Dapur AdeMS dipasang dan dijalankan di komputer Anda.

## Memasang

Jalankan di folder tempat Anda menyimpan proyek:

```bash
composer create-project adems/dapur dapur
cd dapur
```

Perintah ini membuat folder `dapur` dan mengunduh semua yang dibutuhkan. Nama folder di ujung perintah boleh diganti.

Yang dikerjakan Composer untuk Anda:

1. Mengunduh Dapur AdeMS dan paket yang dipakainya ke folder `vendor/`.
2. Menyiapkan Bootstrap, Bootstrap Icons, dan berkas tampilan Dapur.
3. Menghapus cache konfigurasi, supaya pemasangan mulai dari keadaan bersih.

> [!TIP]
> Lebih suka Git? `git clone https://github.com/AdeMS/dapur.git`, masuk ke foldernya, lalu `composer install`. Hasilnya sama.

## Menjalankan

```bash
composer serve
```

Lalu buka <http://localhost:8080/>. Bila berhasil, tampil halaman **Selamat Datang di Dapur AdeMS**.

Halaman itu adalah halaman bawaan. Ia tampil selama Anda belum membuat halaman home sendiri, dan isinya sekaligus menjadi contoh cara membuatnya.

Hentikan server dengan `Ctrl+C` di terminal.

> [!NOTE]
> `composer serve` memakai server bawaan PHP. Server ini hanya untuk mencoba di komputer sendiri, bukan untuk website yang dibuka orang lain. Untuk itu lihat [Memasang di server](server.md).

## Mencoba beberapa hal

Selagi server berjalan:

- Ganti tema lewat tombol di kanan atas: terang, gelap, atau otomatis mengikuti perangkat.
- Buka alamat yang tidak ada, misalnya <http://localhost:8080/tidak-ada>. Anda mendapat halaman 404 milik Dapur.
- Kecilkan jendela browser. Navbar menyesuaikan diri untuk layar HP.

## Perintah yang akan sering dipakai

Dapur punya satu pintu masuk untuk perintah-perintahnya:

```bash
php dapur
```

Tanpa tambahan apa pun, perintah itu menampilkan daftar perintah yang tersedia. Daftarnya bertambah saat modul dipasang.

| Perintah | Kegunaan |
|---|---|
| `composer serve` | Menjalankan server untuk mencoba |
| `php dapur clear-config-cache` | Menghapus cache konfigurasi. Jalankan setiap kali konfigurasi diubah |
| `php dapur log-error` | Menampilkan kesalahan terakhir |
| `php dapur periksa` | Memeriksa kesiapan pemasangan (tersedia sesudah modul database terpasang) |

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| `composer: command not found` | Composer belum terpasang atau tidak ada di PATH. Lihat [Persyaratan](persyaratan.md) |
| Composer menolak versi PHP | PHP Anda di bawah 8.2. Periksa dengan `php -v` |
| Port 8080 sudah dipakai | Jalankan sendiri di port lain: `php -S localhost:8081 -t public/` |
| Halaman tampil tanpa gaya (polos) | Berkas tampilan belum disiapkan. Jalankan `composer setup-bootstrap` |

Lanjut ke [Mengenal folder](struktur-folder.md).
