# User

Modul User mengurus akun: siapa yang boleh masuk, dengan peran apa, dan bagaimana tiap orang mengatur akunnya sendiri.

Paket: [adems/dapur-user](https://github.com/AdeMS/dapur-user)

Modul ini ikut terpasang bersama [Dashboard](dashboard.md), yang menyediakan halaman-halamannya. Manual ini terbagi tiga: untuk semua pemakai, untuk admin, dan untuk pengelola server.

## Peran

| Peran | Yang bisa dilakukan | Kata sandi minimal |
|---|---|---|
| **Admin Super** | Semuanya di dashboard utama, dan otomatis menjadi admin di semua website | 12 karakter |
| **Admin Website** | Memakai dan mengelola user di website yang aksesnya diberikan | 12 karakter |
| **Anggota** | Masuk dan memakai halaman, tanpa mengelola user | 8 karakter |

Peran berlaku per website. Satu orang bisa menjadi Admin Website di satu website dan Anggota di website lain, dengan akun yang sama.

## Untuk semua pemakai

### Masuk dan keluar

Buka alamat dashboard, isi email dan kata sandi. Centang **Ingat saya di perangkat ini** bila tidak ingin masuk ulang tiap kali browser ditutup.

- Tanpa centang, Anda dikeluarkan saat browser ditutup atau sesudah satu jam tanpa kegiatan.
- Dengan centang, perangkat diingat selama dipakai paling tidak sekali dalam 7 hari, dan paling lama 30 hari.
- **Keluar** dari menu akun melupakan perangkat itu.

Jangan mencentangnya di komputer yang dipakai bersama.

### Lupa kata sandi

Tekan **Lupa kata sandi?** di halaman masuk, tulis email Anda, dan buka tautan yang dikirim. Tautan berlaku satu jam. Tautan itu hanya tampil bila website sudah diatur untuk mengirim email; bila tidak, minta admin mengganti kata sandi Anda.

### Profil

**Profil** di menu akun menampilkan kartu Anda: foto, nama, email, peran, status, dan bagian Tentang. Rekan di website yang sama bisa melihat profil Anda.

### Pengaturan & Privasi

Semua yang bisa Anda ubah ada di sini, terbagi dalam tab:

| Tab | Isinya |
|---|---|
| **Akun Saya** | Nama, email, dan kata sandi |
| **Profil** | Foto, status, dan Tentang saya |
| **Keamanan** | Verifikasi dua langkah, bila sudah disiapkan pengelola |
| **Aktivitas** | Perubahan pada akun Anda, dan yang Anda lakukan pada akun lain |
| **Riwayat masuk** | Kapan dan dari perangkat apa akun Anda dipakai masuk |
| **Perangkat diingat** | Perangkat yang tidak perlu masuk ulang, dengan tombol Lupakan |
| **Pengaturan** | Format jam (24 jam atau AM/PM) dan privasi nama |

> [!TIP]
> Buka tab Riwayat masuk sesekali. Bila ada perangkat atau waktu yang tidak Anda kenali, segera ganti kata sandi. Mengganti kata sandi mengeluarkan semua perangkat lain.

### Verifikasi dua langkah

Di tab **Keamanan**, Anda bisa menambah syarat kedua saat masuk: kode enam angka dari aplikasi autentikator di HP. Saat mengaktifkan Anda mendapat 10 kode cadangan sekali pakai, untuk keadaan HP tidak ada.

Langkah demi langkahnya ada di [panduan pemakai](../panduan/pemakai/dua-langkah.md).

### Foto profil

Ketuk foto di tab Profil untuk mengunggah, mengambil foto dengan kamera, memilih dari foto sebelumnya, atau melepasnya. Foto bisa dipotong dulu sebelum disimpan.

Berkas yang diterima: JPG, PNG, atau WebP, paling besar 2 MB. Keterangan lokasi yang tersimpan di dalam foto ikut dibuang.

### Satu akun, banyak email

Anda bisa memakai email berbeda untuk website berbeda, misalnya email kantor untuk website kantor, dan tetap satu akun dengan satu kata sandi.

Di tab Akun Saya, bagian **Email saya**:

- **Tambah email**: masukkan kata sandi, lalu buka tautan konfirmasi yang dikirim ke email baru itu.
- **Jadikan utama**: email utama dipakai untuk surat dari dashboard utama.
- **Pakai di website ini**: email yang dilihat rekan di website yang sedang dibuka. Dengan ini rekan kantor tidak melihat email pribadi Anda.
- **Hapus**: email utama tidak bisa dihapus.

Semua email di akun Anda bisa dipakai untuk masuk.

### Menggabungkan dua akun

Bila Anda terlanjur punya dua akun, satukan dari tab Akun Saya lewat **Tambah email > Gabungkan dengan akun lain**. Anda membuktikan kepemilikan akun kedua dengan kata sandinya, atau lewat tautan ke emailnya.

Sesudah digabung:

- semua email akun kedua pindah ke akun Anda dan tetap bisa dipakai masuk, dengan kata sandi akun Anda;
- akses, berkas, dan riwayat akun kedua ikut pindah;
- bila kedua akun punya akses ke website yang sama, peran yang **lebih rendah** yang dipakai.

> [!WARNING]
> Penggabungan tidak bisa dibatalkan. Akun kedua ditutup.

## Untuk admin

### Mengelola user

Menu **User** di dashboard. Tindakan untuk tiap user ada di menu titik tiga di ujung barisnya.

| Tindakan | Keterangan |
|---|---|
| **Tambah user** | Bila emailnya sudah punya akun, akun itu cukup diberi akses. Bila belum, akun dibuat |
| **Kirim ulang undangan** | Untuk user yang belum pernah masuk |
| **Ubah peran** | Antara admin dan Anggota |
| **Cabut akses** | Hanya dari website ini. Akunnya tidak dihapus |
| **Aktifkan / nonaktifkan** | Hanya di dashboard utama, karena berlaku di semua website |

User baru menerima **undangan lewat email** berisi tautan untuk membuat kata sandinya sendiri. Bila website belum bisa mengirim email, dashboard menampilkan kata sandi sementara **satu kali** untuk Anda sampaikan sendiri.

Beberapa hal dicegah supaya website tidak terkunci: admin tidak bisa mengubah peran atau mencabut aksesnya sendiri, dan Admin Super terakhir tidak bisa diturunkan atau dinonaktifkan.

Tab **Aktivitas Terakhir** mencatat siapa mengubah apa. Catatan ini disimpan selamanya.

### Yang hanya ada di dashboard utama

Admin Super melihat **semua akun**, termasuk yang hanya punya akses ke satu website. Dari sana ia bisa:

- memberi atau mencabut akses ke website mana pun lewat **Atur akses website…**;
- mengundang orang langsung sebagai admin sebuah website;
- melepas email tambahan dari sebuah akun, misalnya email kantor karyawan yang sudah keluar.

### Mengatur ulang verifikasi dua langkah

Orang yang kehilangan HP dan kode cadangannya tidak bisa masuk. Admin Super, di dashboard utama, bisa mengatur ulang lewat menu titik tiga pada akun itu. Pastikan dulu bahwa yang meminta memang pemilik akunnya.

Akun yang sudah mengaktifkan diberi tanda perisai di daftar user.

### Membatasi domain email

Website bisa mewajibkan email dengan domain tertentu, misalnya website kantor yang hanya menerima email kantor. Tulis di `config/autoload/` milik website itu:

```php
return ['user' => ['domain_email' => ['kantor.co.id']]];
```

Di website itu, undangan dan login hanya menerima email berdomain tersebut. Admin Super tidak terkena batasan ini.

## Untuk pengelola server

### Perintah

```bash
vendor/bin/dapur-user buat-admin <email>            # admin super (inti) atau admin website (--website=)
vendor/bin/dapur-user ganti-sandi <email>
vendor/bin/dapur-user riwayat <email>               # riwayat login
vendor/bin/dapur-user riwayat-akun [<email>]        # perubahan akun
vendor/bin/dapur-user daftar-akses [<email>]
vendor/bin/dapur-user cabut-akses <email>
vendor/bin/dapur-user daftar-email <email>
vendor/bin/dapur-user tambah-email <email> <baru>   # tanpa tautan konfirmasi
vendor/bin/dapur-user gabung-akun <tetap> <tutup>
vendor/bin/dapur-user atur-ulang-dua-langkah <email>   # untuk yang kehilangan HP dan kode cadangan
```

Tambahkan `--website=<domain>` untuk website tertentu.

Akun Admin Super hanya bisa digabungkan lewat perintah `gabung-akun`, tidak dari halaman web.

### Pengaturan

Contoh lengkap ada di `config/autoload/user.local.php.dist`.

| Kunci | Bawaan | Arti |
|---|---|---|
| `riwayat_hari` | `180` | Lama riwayat login disimpan. `0` berarti selamanya |
| `zona_waktu` | zona waktu PHP | Zona waktu tampilan, misalnya `Asia/Jakarta` |
| `alamat_website` | dari permintaan | Alamat untuk tautan di email |
| `domain_email` | semua | Domain email yang diterima di website itu |
| `dua_langkah` | `pilihan` | Siapa yang wajib memakai verifikasi dua langkah: `pilihan`, `admin`, atau `semua` |
| `kunci_dua_langkah` | tidak ada | Kunci enkripsi verifikasi dua langkah. Ditulis di `keamanan.local.php`, bukan di `user.local.php` |

Cara menyiapkan dan mewajibkan verifikasi dua langkah ada di [panduan pengelola](../panduan/pengelola/dua-langkah.md).

### Yang dicatat

- **Riwayat login**: masuk, gagal, keluar, dan ganti kata sandi, bersama perangkat dan waktunya. Email yang tidak terdaftar tidak pernah disimpan, karena orang kadang salah mengetik kata sandi di kolom email.
- **Riwayat akun**: setiap perubahan akun, peran, dan akses, bersama pelakunya. Perubahan dari terminal dicatat dengan nama akun server yang menjalankannya.

### Pengaman yang sudah terpasang

- Kata sandi disimpan sebagai sidik bcrypt, tidak pernah apa adanya.
- Login gagal berulang ditahan sementara.
- Verifikasi dua langkah dengan kode dari aplikasi autentikator. Rahasianya disimpan terenkripsi.
- Cookie login hanya dikirim lewat HTTPS dan tidak bisa dibaca skrip halaman.
- Tautan di email (undangan, lupa kata sandi, konfirmasi) sekali pakai dan berbatas waktu.
- Mengganti kata sandi atau menonaktifkan akun mengakhiri semua sesi dan perangkat diingat.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| "Email atau kata sandi salah" padahal benar | Akun belum diberi akses ke website itu, atau akunnya nonaktif. Admin memeriksanya di menu User |
| "Website ini hanya menerima email @..." | Website membatasi domain email. Masuk dengan email berdomain itu, atau tambahkan ke akun Anda |
| Undangan tidak sampai | Periksa folder spam. Admin bisa mengirim ulang. Pengelola menguji pengiriman dengan `vendor/bin/dapur-email uji <alamat>` |
| Tautan "tidak berlaku" | Sudah dipakai atau sudah lewat waktunya. Minta tautan baru |
| Kode verifikasi selalu ditolak | Jam HP meleset; nyalakan jam otomatis. Bila banyak orang mengalaminya, periksa jam server |
| Kehilangan HP dan kode cadangan | Admin Super mengatur ulang dari menu User, atau dari terminal |
| Admin lupa kata sandi dan email belum diatur | Dari terminal: `vendor/bin/dapur-user ganti-sandi <email>` |

Rujukan lengkap: [README adems/dapur-user](https://github.com/AdeMS/dapur-user#readme).
