# Database

Modul Database menyediakan dua perintah yang dipakai semua modul lain: `php dapur pasang` untuk membuat dan memperbarui tabel, dan `php dapur periksa` untuk memeriksa kesiapan server.

Paket: [adems/dapur-database](https://github.com/AdeMS/dapur-database)

Modul ini ikut terpasang bersama modul mana pun yang menyimpan data. Koneksi databasenya sendiri diatur di inti; lihat [Database di tutorial Memulai](../panduan/memulai/database.md).

## Memasang tabel: `php dapur pasang`

Tiap modul membawa daftar tabelnya sendiri. Anda tidak membuat tabel dengan tangan dan tidak menjalankan berkas SQL; satu perintah mengurus semuanya.

```bash
php dapur pasang              # tampilkan rencana, lalu tanya sebelum dijalankan
php dapur pasang --periksa    # hanya tampilkan rencana
php dapur pasang --ya         # jalankan tanpa bertanya, untuk skrip
php dapur pasang user         # hanya satu modul, beserta yang dibutuhkannya
```

Contoh keluarannya:

```
Modul user (adems/dapur-user 2.18.0)
  Tabel user                               akan dibuat
  Tabel user_akses                         akan dibuat
  Langkah user:2.0-peran-admin             akan dijalankan

Jalankan 3 perubahan di atas? [y/N]:
```

Jalankan perintah ini **setiap kali memasang atau memperbarui modul**. Bila tidak ada yang perlu diubah, ia mengatakannya dan selesai. Dashboard juga mengingatkan Admin Super dengan pemberitahuan "Database perlu diperbarui".

### Yang dijamin

- **Tidak pernah** menghapus tabel atau kolom, dan tidak mengubah jenis kolom.
- Kolom baru selalu aman ditambahkan ke tabel yang sudah berisi data.
- Langkah perubahan data dijalankan masing-masing **sekali saja**, dan dibatalkan utuh bila gagal.
- Dua `pasang` tidak bisa berjalan bersamaan pada database yang sama.
- Bila satu perubahan gagal, perintah berhenti. Perbaiki sebabnya, lalu jalankan lagi.

> [!TIP]
> Tetap buat cadangan database sebelum memperbarui website yang sudah dipakai. `--periksa` menunjukkan apa yang akan berubah tanpa menyentuh database.

### Awalan nama tabel

Bila satu database dipakai bersama aplikasi lain:

```php
// config/autoload/database.local.php
return [
    'db'       => [/* koneksi */],
    'database' => ['awalan_tabel' => 'situs_'],
];
```

Tentukan sebelum `pasang` pertama. Mengganti awalan sesudahnya tidak memindahkan tabel lama.

### Dengan banyak website

```bash
php dapur pasang --website=contoh.com
```

Perintah itu memasang tabel modul yang dipilih website tersebut, di database website tersebut.

## Memeriksa server: `php dapur periksa`

Perintah ini memeriksa apa saja yang dibutuhkan supaya Dapur dan modulnya berjalan. Ia **hanya membaca**, dan tiap masalah ditampilkan bersama perintah perbaikannya.

```bash
php dapur periksa                       # inti
php dapur periksa --website=contoh.com  # satu website
php dapur periksa --semua               # inti dan semua website
php dapur periksa --gagal               # hanya peringatan dan yang gagal
```

| Bagian | Yang diperiksa |
|---|---|
| Berkas pengaturan | Bisa dibaca web server, dan yang berisi rahasia tidak bisa dibaca semua orang |
| Folder data | `data/cache/` dan `data/log/` bisa ditulis web server |
| PHP | Versi dan ekstensi yang diminta semua paket terpasang |
| Konfigurasi dan database | Konfigurasi bisa dimuat, database tersambung, tidak ada `pasang` yang tertunda |
| Tiap modul | Kebutuhannya sendiri: folder unggahan, pengaturan email, kurs terbaru, dan seterusnya |

Tanda di tiap baris: centang berarti baik, segitiga berarti peringatan, silang berarti gagal.

> [!IMPORTANT]
> Jalankan `php dapur periksa` sebelum menghapus cache konfigurasi di server. Satu berkas pengaturan yang tidak terbaca web server membuat semua halaman gagal begitu cache dibuat ulang.

Perintah ini perlu tahu grup web server Anda. Biasanya ia menebaknya dari pemilik folder `data/cache/`. Untuk menyebutnya sendiri:

```php
// config/autoload/server.global.php
return ['server' => ['grup_web' => 'www-data']];
```

Yang diperiksa adalah PHP baris perintah. PHP yang dipakai web server bisa saja berbeda pengaturannya.

## Database yang didukung

MySQL/MariaDB, PostgreSQL, dan SQLite. Modul menulis susunan tabelnya sekali; untuk PostgreSQL susunan itu diterjemahkan sendiri oleh modul ini.

## Untuk pembuat modul

Modul menulis **keadaan akhir** tabelnya dalam sebuah kelas, lalu `pasang` membandingkannya dengan isi database dan hanya menambahkan yang kurang. Konsepnya mirip *migration* di kerangka kerja lain, tetapi lebih sederhana.

```php
final class TokoSkema implements AdeMS\Dapur\Database\SkemaModul
{
    public function nama(): string  { return 'toko'; }
    public function butuh(): array  { return ['user']; }     // dipasang sesudah user
    public function tabel(KonteksSkema $k): array   { /* nama tabel => CREATE TABLE */ }
    public function kolom(KonteksSkema $k): array   { /* kolom yang datang di versi berikutnya */ }
    public function indeks(KonteksSkema $k): array  { /* indeks */ }
    public function langkah(KonteksSkema $k): array { /* perubahan data, sekali jalan */ }
    // ...
}
```

Kelas itu didaftarkan di `ConfigProvider` modul lewat `'dapur' => ['skema' => [TokoSkema::class]]`. Pemeriksaan untuk `php dapur periksa` didaftarkan dengan cara serupa lewat `'dapur' => ['periksa' => [...]]`.

Contoh lengkapnya ada di [README adems/dapur-database](https://github.com/AdeMS/dapur-database#membuat-skema-untuk-modul-anda).

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| `pasang` berhenti tanpa mengubah apa pun dari skrip | Dari skrip perlu `--ya` |
| "pasang lain sedang berjalan" | Tunggu yang pertama selesai |
| Halaman menampilkan "belum dipasang" | Jalankan `php dapur pasang`, dengan `--website=` bila untuk satu website |
| `periksa` menyebut database tidak tersambung padahal website jalan | Perintah dijalankan dari tempat yang tidak bisa menjangkau database, misalnya dari dalam container |
