# Dashboard dan login

Di langkah ini Anda memasang modul pertama: dashboard. Modul ini membawa login, kelola user, profil, dan kerangka halaman dengan menu samping.

Syaratnya, [koneksi database](database.md) sudah diatur dan `php dapur cek-database` berhasil.

## 1. Menambahkan paket

Paket tambahan ditulis di berkas `composer.local.json` di folder Dapur, bukan di `composer.json`. Buat berkas itu:

```json
{
    "require": {
        "adems/dapur-dashboard": "^2.20"
    }
}
```

Lalu:

```bash
composer update
```

Composer memasang dashboard beserta modul yang dibutuhkannya: akun (`dapur-user`), pemasang tabel (`dapur-database`), email, berkas, dan aset.

> [!NOTE]
> Kenapa bukan `composer require`? Perintah itu menulis ke `composer.json`, yang merupakan bagian dari Dapur. Dengan `composer.local.json`, `composer.json` tetap sama dengan rilis Dapur, sehingga memperbarui Dapur nanti tidak bentrok.

## 2. Mengaktifkan modul

Paket yang terpasang belum bekerja sampai diaktifkan:

```bash
php dapur modul aktifkan dashboard
```

Perintah ini menambahkan modul ke `config/modul.local.php`, mencoba memuat konfigurasinya, dan menghapus cache. Bila gagal dimuat, daftar modul dikembalikan seperti semula.

Lihat hasilnya dengan:

```bash
php dapur modul daftar
```

## 3. Memasang tabel

```bash
php dapur pasang
```

Perintah ini menampilkan dulu apa saja yang akan dibuat, lalu bertanya sebelum menjalankannya. Jawab `y`.

Perintah yang sama dipakai lagi setiap kali modul diperbarui. Ia hanya menambah tabel dan kolom yang belum ada, dan tidak pernah menghapus tabel, kolom, atau data.

## 4. Membuat admin pertama

```bash
vendor/bin/dapur-user buat-admin admin@contoh.com --nama="Nama Lengkap"
```

Anda diminta mengetik kata sandi, minimal 12 karakter. Ketikan tidak tampil di layar; itu disengaja.

Akun pertama ini menjadi **admin super**, yang bisa mengelola semua user.

## 5. Login

```bash
composer serve
```

Buka <http://localhost:8080/dashboard>. Anda dialihkan ke halaman masuk. Isi email dan kata sandi tadi.

Sesudah masuk, Anda melihat dashboard dengan menu samping:

| Menu | Isinya |
|---|---|
| Ringkasan | Beranda dashboard, berisi kartu yang bisa disusun |
| Berkas | Tempat menyimpan dan membagikan berkas |
| User | Menambah user, mengatur peran, melihat aktivitas |

Di kanan atas, lingkaran berisi inisial Anda membuka menu akun: Profil, Pengaturan & Privasi, dan Keluar.

> [!NOTE]
> Halaman home buatan Anda di langkah sebelumnya tetap di alamat `/`. Dashboard berada di `/dashboard`, jadi keduanya tidak bertabrakan.

## 6. Memeriksa pemasangan

```bash
php dapur periksa
```

Perintah ini memeriksa versi dan ekstensi PHP, izin berkas dan folder, koneksi database, dan kebutuhan tiap modul. Tiap masalah ditampilkan bersama perintah perbaikannya. Ia hanya membaca, tidak mengubah apa pun.

## Peran

| Peran | Yang bisa dilakukan |
|---|---|
| Admin Super | Semuanya, di semua website |
| Admin Website | Mengelola user dan pengaturan satu website |
| Anggota | Login, mengatur profil sendiri, memakai halaman yang dibuka untuknya |

## Hal yang sering ditanyakan

**Lupa kata sandi admin.** Ganti dari terminal:

```bash
vendor/bin/dapur-user ganti-sandi admin@contoh.com
```

**Menambah user.** Dari menu User di dashboard. Bila email sudah diatur, user baru menerima undangan lewat email dan membuat kata sandinya sendiri. Bila belum, dashboard menampilkan kata sandi sementara satu kali untuk Anda sampaikan.

**Mengatur email.** Salin `config/autoload/email.local.php.dist` menjadi `email.local.php`, isi data server SMTP, hapus cache, lalu uji dengan `vendor/bin/dapur-email uji alamat@contoh.com`.

Lanjut ke [Memasang di server](server.md).
