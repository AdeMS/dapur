# Dapur AdeMS

Kerangka awal untuk membuat website dengan [Mezzio](https://docs.mezzio.dev/) dan [Bootstrap](https://getbootstrap.com/), berbahasa Indonesia dari kode sampai dokumentasinya.

Dapur AdeMS dibuat Ade M Saragih sebagai tempat belajar dan bermain membuat website. Setelah dipasang, Anda langsung mendapat tampilan yang siap pakai, tema terang dan gelap, halaman error, cache, dan koneksi database. Fitur lain ditambahkan sebagai modul: login dan kelola user, dashboard, banyak website dalam satu pemasangan, berkas, email, dan seterusnya.

```bash
composer create-project adems/dapur dapur
cd dapur
composer serve
```

Buka <http://localhost:8080/>, dan website pertama Anda sudah berjalan.

## Mulai dari sini

- **[Memulai](panduan/memulai/index.md)**: tutorial berurutan dari memasang Dapur sampai login ke dashboard.
- **[Daftar modul](modul/index.md)**: apa saja yang bisa ditambahkan, dan untuk apa.
- **[Kode sumber di GitHub](https://github.com/AdeMS/dapur)**: semua modul di halaman ini terbuka dan berlisensi BSD-3-Clause.
- **[Dukung Dapur AdeMS](dukung/index.md)**: Dapur gratis; dukungan Anda membantu biaya server dan waktu pengembangannya.

## Untuk siapa

- **Yang baru belajar Mezzio.** Kodenya pendek, komentarnya berbahasa Indonesia, dan tiap keputusan desain dijelaskan bersama tautan ke dokumentasi resmi Laminas dan Mezzio.
- **Yang ingin website cepat jadi.** Pasang, pilih modul, lalu tambahkan halaman sendiri.
- **Yang mengelola beberapa website.** Satu pemasangan Dapur bisa melayani banyak domain, masing-masing dengan modul, tampilan, dan datanya sendiri.

## Apa yang ada di dalamnya

| Bagian | Isinya |
|---|---|
| Inti | Mezzio dengan router FastRoute, templat laminas-view, Bootstrap 5, tema terang, gelap, dan otomatis, halaman error dengan kode kesalahan, log error, cache, koneksi database, mode pemeliharaan |
| Akun | Login, peran, undangan lewat email, lupa kata sandi, satu akun banyak email, foto profil, "ingat saya" |
| Dashboard | Menu samping, kartu beranda yang bisa disusun, notifikasi, kelola user, pesan error |
| Organisasi | Perusahaan atau tim dengan anggota, peran, dan izin per modul |
| Pendukung | Banyak website, pemasangan tabel, berkas, aset, email, Google, data kota dan kurs |

Rinciannya ada di [daftar modul](modul/index.md).

## Dipakai untuk apa

Dapur AdeMS adalah dasar dari aplikasi di lingkungan adems.id, di antaranya Uang AdeMS (pencatatan keuangan) dan Kabel AdeMS (pengelolaan aset jaringan kabel). Semua yang dibutuhkan aplikasi itu dari kerangkanya ada di modul-modul terbuka yang dijelaskan di sini.
