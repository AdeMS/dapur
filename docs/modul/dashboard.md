# Dashboard

Dashboard adalah halaman pengelolaan website: tempat login, mengatur akun, mengelola user, menyimpan berkas, dan tempat modul lain menaruh halamannya.

Paket: [adems/dapur-dashboard](https://github.com/AdeMS/dapur-dashboard)

## Memasang

Langkah lengkapnya ada di tutorial [Dashboard dan login](../panduan/memulai/dashboard.md). Ringkasnya:

```bash
# sesudah menulis "adems/dapur-dashboard": "^2.20" di composer.local.json
composer update
php dapur modul aktifkan dashboard
php dapur pasang
vendor/bin/dapur-user buat-admin admin@contoh.com --nama="Nama Lengkap"
```

Dashboard membawa serta modul [User](user.md), Database, Email, Berkas, dan Aset.

## Dua macam dashboard

| | Dashboard website | Dashboard utama |
|---|---|---|
| Untuk | Satu website | Inti yang melayani banyak website |
| Alamat bawaan | `/dashboard` | `/` |
| Halaman tambahan | tidak ada | Website dan Aset |
| Cara mengaktifkan | `php dapur modul aktifkan dashboard` | `php dapur modul aktifkan dashboard:DashboardUtamaConfigProvider` |

Dashboard website membiarkan alamat `/` untuk halaman website itu sendiri. Dashboard utama dipakai bersama modul [Multi-website](multi-website.md) dan hanya tampil di alamat inti.

Alamatnya bisa dipindah, misalnya bila `/` ingin dipakai untuk halaman lain:

```php
// config/autoload/dashboard.local.php
return ['dashboard' => ['alamat_dasar' => '/dashboard']];
```

## Mengenal layarnya

- **Menu samping** di kiri, dikelompokkan: Dashboard, Alat, Pengaturan, dan kelompok milik modul lain. Di HP menu ini dibuka dengan tombol garis tiga di kiri atas.
- **Kanan atas**: pemilih tema, tombol layar penuh, lonceng notifikasi, dan lingkaran akun Anda.
- **Lingkaran akun** membuka Profil, Pengaturan & Privasi, dan Keluar. Status singkat Anda bisa diubah langsung dari sini.

## Beranda dan kartunya

Beranda dashboard tersusun dari **kartu**. Tiap modul boleh menyumbang kartu, dan tiap akun menentukan sendiri mana yang tampil.

Tekan **Atur beranda** untuk:

- menampilkan atau menyembunyikan kartu;
- menggeser urutannya dengan tombol naik dan turun;
- kembali ke susunan **Bawaan**.

Susunan disimpan per akun dan per website, jadi sama di semua perangkat Anda. Kartu dari modul yang dipasang belakangan muncul di urutan terakhir.

Di atas kartu kadang ada kotak **pemberitahuan**, misalnya "Database perlu diperbarui". Kotak ini tidak bisa disusun karena meminta tindakan; ia hilang sendiri sesudah urusannya selesai.

## Notifikasi

Ikon lonceng mengumpulkan kabar dari semua modul. Angka merahnya adalah jumlah yang belum dibaca.

- Tiap baris berlabel modul asalnya, dan yang paling mendesak ada di atas.
- Mengetuk satu notifikasi menandainya dibaca lalu membuka halaman yang dimaksud.
- **Lihat semua** membuka halaman Notifikasi: saringan per modul, sakelar "Belum dibaca", dan "Tandai semua dibaca".
- Kabar berupa tugas, misalnya undangan yang menunggu jawaban, tetap di tempatnya sampai ditangani.

## Pesan Error

Admin melihat kesalahan yang terjadi di website lewat lonceng, berlabel **Sistem**, dan lewat halaman Pesan Error.

- Tiap kesalahan bisa dibuka untuk melihat sebab dan jejaknya.
- Kode pada halaman error yang dilihat pengunjung, misalnya `A1B2C3D4`, bisa dicari di sini.
- Di dashboard utama tampil kesalahan dari inti dan semua website. Di dashboard website hanya milik website itu.
- Membaca tidak menghapus. Catatan dihapus sendiri sesudah 90 hari.

> [!NOTE]
> Bila kesalahannya membuat dashboard sendiri tidak bisa dibuka, lihat dari terminal: `php dapur log-error`.

## Kelola user

Menu **User** hanya tampil untuk admin. Di sana admin menambah user, mengubah peran, mencabut akses, mengirim ulang undangan, dan melihat aktivitas. Penjelasannya ada di manual [User](user.md#mengelola-user).

## Berkas

Menu **Berkas** tersedia untuk semua user yang login: menyimpan berkas dengan kuota, membagikannya ke akun lain atau lewat tautan publik, dan memulihkan dari tempat sampah. Ini disediakan modul Berkas.

## Halaman Website dan Aset

Hanya ada di dashboard utama.

- **Website**: daftar website yang dilayani inti.
- **Aset** (khusus Admin Super): daftar berkas tampilan semua modul beserta folder asalnya, dan pilihan versi per website, misalnya versi Bootstrap.

## Pengaturan

Contoh lengkap ada di `config/autoload/dashboard.local.php.dist`. Salin menjadi `dashboard.local.php`, lalu ubah yang perlu:

| Kunci | Bawaan | Arti |
|---|---|---|
| `alamat_dasar` | `/dashboard` | Alamat dashboard |
| `batas_diam` | `3600` | Detik tanpa kegiatan sebelum user dikeluarkan |
| `layout` | `layout::default` | Templat tata letak halaman |
| `menu` | | Butir tambahan di menu samping |

Hapus cache konfigurasi sesudah mengubahnya.

## Untuk pembuat modul

Modul lain menaruh halamannya di dashboard lewat `ConfigProvider`, tanpa mengubah kode dashboard:

```php
'dashboard' => [
    'halaman' => [
        [
            'rute'    => 'laporan',
            'jalur'   => '/laporan',
            'handler' => Laporan\Handler\LaporanHandler::class,
            'menu'    => ['label' => 'Laporan', 'ikon' => 'graph-up', 'kelompok' => 'Alat'],
        ],
    ],
],
```

Halaman itu otomatis wajib login, tampil di dalam kerangka dashboard, dan muncul di menu. Dengan cara serupa modul bisa mendaftarkan kartu beranda, pemberitahuan, dan sumber notifikasi. Rinciannya ada di [README adems/dapur-dashboard](https://github.com/AdeMS/dapur-dashboard#menambahkan-halaman-dari-modul-lain).

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Alamat dashboard 404 | Modul belum diaktifkan di tempat itu. Periksa dengan `php dapur modul daftar` |
| "Halaman sudah kedaluwarsa" saat mengirim form | Halaman terbuka terlalu lama atau baru saja ada pembaruan. Muat ulang, lalu kirim lagi |
| Selalu dikeluarkan sendiri | Batas diam terlewati. Naikkan `batas_diam`, atau centang "Ingat saya" saat masuk |
| Pemberitahuan "Database perlu diperbarui" | Jalankan `php dapur pasang` |
