# Perawatan rutin

## Memperbarui tanpa mengganggu pemakai

Selama paket diganti, ada saat berkas di server baru setengah terganti. Permintaan yang masuk tepat saat itu bisa gagal. **Mode pemeliharaan** menutup celah itu: pengunjung melihat halaman "Sedang diperbarui" yang melanjutkan sendiri, dan form yang sedang dikirim ditahan sampai selesai, bukan dibuang.

Urutan lengkap sebuah pembaruan:

```bash
php dapur pasang --periksa         # 1. apa yang akan berubah di database
php dapur pemeliharaan mulai       # 2. tutup sementara
composer update                    # 3. ambil versi baru
php dapur clear-config-cache --semua
php dapur pasang                   # 4. lengkapi tabel
php dapur pemeliharaan selesai     # 5. buka lagi
php dapur periksa                  # 6. pastikan semuanya baik
```

Dengan banyak website, ulangi langkah 4 untuk tiap website yang memakai modul bertabel: `php dapur pasang --website=contoh.com`.

Beberapa hal tentang mode pemeliharaan:

- Ia berhenti sendiri sesudah 30 menit, supaya website tidak terkunci bila `selesai` terlupa. Ubah dengan `--menit=`.
- `--website=contoh.com` menutup satu website saja.
- `--pesan="Kembali sekitar pukul 10.05"` ditampilkan kepada pengunjung.
- Tugas terjadwal dan perintah terminal tetap berjalan.

## Sebelum memperbarui

- **Baca catatan rilis** tiap paket yang akan naik. Bagian "Memperbarui dari versi sebelumnya" menyebut langkah tambahan bila ada.
- **Cadangkan database.** Lihat [Cadangan dan pemulihan](cadangan.md).
- **Coba dulu di tempat lain** bila Anda punya pemasangan uji. Pembaruan yang menambah tabel aman diulang, tetapi lebih tenang bila sudah pernah dilihat jalan.

Cara membaca nomor versi dan urutan memperbarui dijelaskan di [Memperbarui](../memulai/memperbarui.md).

## Pemeriksaan berkala

| Seberapa sering | Yang dikerjakan | Perintah atau tempat |
|---|---|---|
| Tiap minggu | Lihat kesalahan yang dialami pengunjung | Lonceng admin, atau `php dapur log-error` |
| Tiap minggu | Pastikan cadangan terakhir berhasil | Lihat [Cadangan](cadangan.md) |
| Tiap bulan | Periksa server dan pengaturan | `php dapur periksa --semua` |
| Tiap bulan | Periksa celah keamanan paket | `composer audit` |
| Tiap bulan | Lihat daftar admin dan akses | Menu User |
| Tiap tiga bulan | Coba memulihkan cadangan | Lihat [Cadangan](cadangan.md) |

`composer audit` membandingkan paket terpasang dengan daftar celah keamanan yang sudah diumumkan. Bila ada temuan, perbarui paket yang disebut.

## Kode keluar `php dapur periksa`

Perintah ini cocok dijalankan terjadwal, karena kode keluarnya menyatakan hasilnya:

| Kode | Arti |
|---|---|
| `0` | Semua baik |
| `1` | Ada peringatan |
| `2` | Ada yang gagal |

```bash
php dapur periksa --semua --gagal    # hanya tampilkan yang bermasalah
```

## Tugas terjadwal

Beberapa modul butuh perintah yang dijalankan berkala oleh penjadwal server (cron), misalnya mengambil kurs harian. Manual tiap modul menyebut perintahnya. Tiga hal yang berlaku untuk semuanya:

- **Jalankan sebagai pengguna yang sama** dengan yang mengurus Dapur, bukan sebagai `root`. Berkas yang dibuat `root` di `data/` tidak bisa diubah web server.
- **Tulis keluarannya ke berkas log**, supaya kegagalan bisa dilihat belakangan.
- **Berpindah ke folder Dapur dulu**, karena perintah membaca pengaturan dari folder tempat ia dijalankan.

```
30 8 * * *  cd /var/www/dapur && php vendor/bin/dunia kurs >> data/log/kurs.log 2>&1
```

## Log yang tumbuh

Log error dibersihkan sendiri: catatan di atas 90 hari dibuang, dan berkas di atas 5 MB digulung. Log tugas terjadwal yang Anda buat sendiri tidak; periksa ukurannya sesekali.
