# Panduan pengelola

Panduan ini untuk orang yang **mengurus** sebuah pemasangan Dapur AdeMS: menambah orang, mengatur website, memperbarui, mencadangkan, dan mencari sebab bila ada yang salah.

Panduan ini menganggap Dapur sudah terpasang. Bila belum, mulai dari [Memulai](../memulai/index.md).

## Dua macam pengelola

| | Admin di dashboard | Pengelola server |
|---|---|---|
| Bekerja lewat | Browser | Terminal di server |
| Mengurus | Orang, peran, organisasi | Paket, pengaturan, database, cadangan |
| Butuh | Peran admin | Akses ke folder Dapur |

Di pemasangan kecil keduanya orang yang sama. Tiap halaman panduan ini menyebut bagian mana yang dikerjakan lewat browser dan mana lewat terminal.

## Isi panduan

1. **[Orang dan hak akses](orang.md)**: peran, undangan, dan siapa boleh apa.
2. **[Verifikasi dua langkah](dua-langkah.md)**: menyiapkan, mewajibkan, dan menolong yang terkunci.
3. **[Banyak website](website.md)**: melayani beberapa website dari satu pemasangan.
4. **[Berkas pengaturan](pengaturan.md)**: di mana pengaturan ditulis dan cara menjaganya.
5. **[Perawatan rutin](perawatan.md)**: memperbarui tanpa mengganggu pemakai, dan pemeriksaan berkala.
6. **[Cadangan dan pemulihan](cadangan.md)**: apa yang perlu disalin dan cara mengembalikannya.
7. **[Bila ada masalah](masalah.md)**: dari gejala ke sebab.
8. **[Daftar periksa keamanan](keamanan.md)**: yang perlu dipastikan sebelum website dibuka untuk umum.

## Tiga perintah yang paling sering dipakai

```bash
php dapur periksa        # apakah server dan pengaturan sudah benar
php dapur pasang         # membuat atau melengkapi tabel sesudah pembaruan
php dapur log-error      # kesalahan terakhir yang dialami pengunjung
```

Ketiganya aman dijalankan kapan saja. `periksa` dan `log-error` hanya membaca; `pasang` menampilkan rencananya dan bertanya dulu.
