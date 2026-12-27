# Memulai

Tutorial ini membawa Anda dari komputer yang belum berisi apa-apa sampai website Dapur AdeMS yang berjalan, punya halaman sendiri, tersambung ke database, dan bisa dimasuki lewat dashboard.

Ikuti berurutan. Tiap langkah pendek dan bisa dicoba langsung.

| Langkah | Yang dikerjakan | Hasilnya |
|---|---|---|
| 1. [Persyaratan](persyaratan.md) | Menyiapkan PHP dan Composer | Komputer siap |
| 2. [Instalasi](instalasi.md) | Memasang Dapur dan menjalankannya | Halaman "Selamat Datang" tampil |
| 3. [Mengenal folder](struktur-folder.md) | Melihat isi pemasangan | Tahu berkas mana untuk apa |
| 4. [Halaman pertama](halaman-pertama.md) | Membuat modul dan halaman home | Halaman buatan sendiri tampil |
| 5. [Database](database.md) | Mengatur koneksi database | Website tersambung ke database |
| 6. [Dashboard dan login](dashboard.md) | Memasang modul dashboard dan membuat admin | Bisa login |
| 7. [Memasang di server](server.md) | Apache, HTTPS, dan izin folder | Website bisa dibuka dari internet |
| 8. [Memperbarui](memperbarui.md) | Menaikkan versi dengan aman | Tahu cara merawatnya |

Langkah 1 sampai 4 cukup untuk mencoba di komputer sendiri. Langkah 5 dan 6 diperlukan begitu website Anda menyimpan data atau perlu login. Langkah 7 dan 8 untuk website yang dipakai sungguhan.

## Sedikit tentang Mezzio

Dapur AdeMS dibangun di atas Mezzio, kerangka kerja PHP dari proyek Laminas. Tiga istilahnya akan sering muncul:

- **Middleware**: potongan kode yang dilewati setiap permintaan, satu per satu, sebelum sampai ke halaman yang dituju. Contohnya pemeriksa login. Lihat [penjelasan middleware di dokumentasi Mezzio](https://docs.mezzio.dev/mezzio/v3/getting-started/features/).
- **Handler**: kode yang menjawab satu alamat, misalnya menampilkan halaman home.
- **ConfigProvider**: kelas kecil milik tiap modul yang menyebutkan apa saja yang dibawa modul itu. Dapur menggabungkan semuanya menjadi satu konfigurasi. Lihat [aplikasi modular di Mezzio](https://docs.mezzio.dev/mezzio/v3/features/modular-applications/).

Anda tidak perlu menguasainya dulu. Tutorial ini menjelaskannya saat dipakai.
