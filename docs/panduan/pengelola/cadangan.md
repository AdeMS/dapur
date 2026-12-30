# Cadangan dan pemulihan

Dapur tidak mencadangkan dirinya sendiri. Halaman ini menjelaskan apa saja yang perlu disalin, supaya pemasangan bisa dihidupkan lagi di server lain.

## Apa yang perlu dicadangkan

Sebuah pemasangan terdiri dari empat bagian. Hanya tiga yang perlu dicadangkan.

| Bagian | Letak | Dicadangkan? |
|---|---|---|
| **Database** | Server database, atau `data/database/` untuk SQLite | Ya. Ini yang paling penting |
| **Berkas unggahan** | `data/berkas/`, `data/upload/`, `data/aset/`, dan lokasi tambahan yang Anda atur | Ya |
| **Pengaturan** | `config/autoload/*.local.php`, `config/modul.local.php`, `config/multiwebsite.local.php`, `composer.local.json`, `composer.lock` | Ya |
| **Kode** | Folder Dapur dan `vendor/` | Tidak. Bisa diambil lagi dari Git dan Composer |

Yang **tidak perlu** dicadangkan: `data/cache/` (dibuat ulang sendiri) dan `vendor/`.

Dengan banyak website, tiap website punya folder `config/` dan `data/` sendiri: di folder domainnya, atau di `config/website/` dan `data/website/` inti untuk website terpusat. Semuanya ikut dicadangkan.

> [!IMPORTANT]
> `composer.lock` mencatat versi persis tiap paket yang terpasang. Dengan berkas itu, `composer install` di server baru memasang versi yang sama, cocok dengan isi database.

## Database dan berkas harus sepasang

Database mencatat berkas mana yang ada; foldernya menyimpan isinya. Cadangan database dari hari Senin dengan berkas dari hari Rabu menghasilkan catatan tanpa berkas, atau berkas tanpa catatan.

Ambil keduanya pada waktu yang berdekatan, saat website sepi. Untuk hasil yang pasti cocok, nyalakan mode pemeliharaan selama pencadangan.

## Mencadangkan database

Pakai alat bawaan databasenya.

```bash
# MySQL atau MariaDB
mysqldump --single-transaction nama_database > dapur-$(date +%F).sql

# PostgreSQL
pg_dump nama_database > dapur-$(date +%F).sql

# SQLite: cukup salin berkasnya saat website sepi
cp data/database/dapur.sqlite cadangan/dapur-$(date +%F).sqlite
```

Simpan kata sandi database untuk perintah itu di berkas pengaturan klien database (`~/.my.cnf` atau `~/.pgpass`, izin `600`), bukan di baris perintah.

## Mencadangkan berkas dan pengaturan

```bash
tar -czf dapur-berkas-$(date +%F).tar.gz \
    data/berkas data/upload data/aset \
    config/autoload/*.local.php config/modul.local.php \
    composer.local.json composer.lock
```

Sesuaikan daftar foldernya dengan yang ada di pemasangan Anda.

> [!WARNING]
> Arsip ini berisi kata sandi database dan kunci lain. Perlakukan seperti rahasia: simpan terenkripsi, dan jangan menaruhnya di folder yang bisa dibuka dari web.

## Aturan menyimpan cadangan

- **Di tempat lain.** Cadangan di disk yang sama ikut hilang saat disk itu rusak.
- **Lebih dari satu.** Simpan beberapa hari terakhir, bukan hanya yang terbaru. Kerusakan data sering baru ketahuan beberapa hari kemudian.
- **Terjadwal.** Cadangan yang bergantung pada ingatan akan terlupa.
- **Diuji.** Cadangan yang belum pernah dipulihkan belum terbukti bisa dipakai.

## Memulihkan

Urutan di server baru:

1. Pasang Dapur seperti di [Memasang di server](../memulai/server.md), dengan versi yang sama.
2. Kembalikan berkas pengaturan, `composer.local.json`, dan `composer.lock`, lalu:

   ```bash
   composer install --no-dev
   ```

3. Kembalikan database dari cadangannya.
4. Kembalikan folder `data/` yang dicadangkan.
5. Betulkan izin folder dan berkas, lalu periksa:

   ```bash
   php dapur periksa --semua
   php dapur pasang --periksa
   ```

   `pasang --periksa` seharusnya melaporkan tidak ada perubahan. Bila ada, versi paket tidak sama dengan saat cadangan diambil.

6. Buka websitenya dan coba masuk.

## Kunci yang tidak boleh hilang

Sebagian data disimpan terenkripsi, misalnya sambungan ke layanan luar dan rahasia verifikasi dua langkah. Kuncinya ada di berkas pengaturan modul itu. Database tanpa kuncinya berarti data itu tidak bisa dibaca lagi, dan tiap orang harus menyambungkan ulang.

Simpan salinan berkas pengaturan di tempat yang terpisah dari cadangan database. Dengan begitu, orang yang mendapatkan salah satunya belum mendapatkan semuanya.
