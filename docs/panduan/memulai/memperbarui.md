# Memperbarui

Dapur AdeMS dan modulnya terus diperbarui. Langkah terakhir ini menunjukkan cara menaikkan versi tanpa membuat website terganggu.

## Cara membaca nomor versi

Nomor versi berbentuk `besar.kecil.perbaikan`, misalnya `2.20.1`.

| Yang naik | Artinya | Yang perlu Anda lakukan |
|---|---|---|
| Perbaikan (2.20.**1**) | Perbaikan kesalahan | Biasanya cukup memperbarui |
| Kecil (2.**21**.0) | Fitur baru, yang lama tetap jalan | Baca catatan rilis; kadang perlu `php dapur pasang` |
| Besar (**3**.0.0) | Ada yang berubah cara pakainya | Baca catatan rilis dengan teliti sebelum memperbarui |

Tanda `^` di `composer.local.json`, misalnya `"^2.20"`, berarti "versi 2.20 ke atas, tetapi di bawah 3.0". Jadi `composer update` tidak pernah melompat ke versi besar berikutnya tanpa Anda mengubah angkanya.

## Urutan memperbarui

```bash
php dapur pemeliharaan mulai
composer update
php dapur pasang
php dapur clear-config-cache
php dapur pemeliharaan selesai
```

Penjelasannya:

1. **`pemeliharaan mulai`**: selama paket diganti, ada saat berkasnya baru setengah terpasang. Mode pemeliharaan menampilkan halaman "Sedang diperbarui" kepada pengunjung, dan menahan form yang sedang dikirim supaya isiannya tidak hilang.
2. **`composer update`**: mengunduh versi baru.
3. **`php dapur pasang`**: menambahkan tabel atau kolom yang dibawa versi baru. Bila tidak ada yang perlu ditambah, perintah ini mengatakannya dan selesai.
4. **`clear-config-cache`**: supaya konfigurasi versi baru terbaca.
5. **`pemeliharaan selesai`**: membuka website lagi.

Mode pemeliharaan berhenti sendiri sesudah 30 menit, jadi website tidak terkunci bila langkah terakhir terlupa.

## Sebelum memperbarui

- **Baca catatan rilis.** Tiap rilis di GitHub punya bagian "Memperbarui dari versi sebelumnya". Di situ tertulis bila ada langkah tambahan.
- **Cadangkan database.** `php dapur pasang` tidak menghapus data, tetapi cadangan adalah kebiasaan yang baik sebelum perubahan apa pun.
- **Periksa dulu apa yang akan berubah di database:**

  ```bash
  php dapur pasang --periksa
  ```

## Sesudah memperbarui

```bash
php dapur periksa
```

Lalu buka websitenya dan coba login. Bila ada halaman yang menampilkan kesalahan, catat kodenya dan lihat dengan `php dapur log-error <kode>`.

## Memperbarui Dapur itu sendiri

Bila Dapur dipasang dengan `git clone`, ambil versi barunya dengan Git lalu jalankan `composer update`. Berkas Anda (`composer.local.json`, `config/modul.local.php`, `*.local.php`) tidak ikut Git, jadi tidak tertimpa.

Bila dipasang dengan `composer create-project`, bandingkan berkas Dapur Anda dengan rilis baru di [GitHub](https://github.com/AdeMS/dapur/releases) dan salin yang berubah. Modul di `vendor/` cukup dengan `composer update`.

## Selesai

Anda sudah memasang Dapur AdeMS, membuat halaman sendiri, menyambungkan database, login ke dashboard, memasangnya di server, dan tahu cara merawatnya.

Dari sini, lihat [daftar modul](../../modul/index.md) untuk menambah kemampuan website Anda.
