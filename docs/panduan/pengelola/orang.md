# Orang dan hak akses

Hak di Dapur diatur dalam tiga lapis. Memahami bedanya menghemat banyak kebingungan.

| Lapis | Menjawab pertanyaan | Diatur di | Modul |
|---|---|---|---|
| **Peran website** | Bolehkah orang ini masuk ke website ini, dan bolehkah ia mengelola user? | Menu User | [User](../../modul/user.md) |
| **Peran organisasi** | Di organisasi ini, apa saja yang boleh ia lakukan? | Halaman Organisasi | [Organisasi](../../modul/organisasi.md) |
| **Batasan lain** | Adakah pembatas tambahan, misalnya domain email? | Berkas pengaturan | |

Website yang tidak memakai modul Organisasi hanya mengenal lapis pertama.

## Peran website

| Peran | Yang bisa dilakukan |
|---|---|
| **Admin Super** | Semuanya di dashboard utama, dan otomatis admin di semua website |
| **Admin Website** | Mengelola user dan pengaturan di website yang aksesnya diberikan |
| **Anggota** | Masuk dan memakai halaman |

Peran berlaku per website. Orang yang sama bisa menjadi Admin Website di satu website dan Anggota di website lain, dengan satu akun.

### Admin pertama

Admin Super pertama dibuat dari terminal, karena belum ada yang bisa masuk:

```bash
php vendor/bin/dapur-user buat-admin admin@contoh.com
```

Perintah yang sama dipakai untuk menambah admin sebuah website: `--website=contoh.com`.

### Menambah orang

Lewat browser, menu **User > Tambah user**. Tulis emailnya dan pilih perannya.

- Bila email itu sudah punya akun, akun itu cukup diberi akses. Orangnya tetap memakai kata sandi yang sama.
- Bila belum, akun dibuat dan orangnya menerima undangan berisi tautan untuk membuat kata sandi sendiri.
- Bila website belum bisa mengirim email, dashboard menampilkan kata sandi sementara **satu kali**. Sampaikan lewat jalur yang aman, dan minta orangnya segera menggantinya.

Karena itu, atur [email](../../modul/email.md) lebih dulu sebelum mengundang banyak orang.

### Mencabut dan menonaktifkan

| Tindakan | Akibatnya | Di mana |
|---|---|---|
| **Cabut akses** | Orang itu tidak bisa masuk ke website ini. Akunnya tetap ada | Dashboard website mana pun |
| **Nonaktifkan** | Akun tidak bisa masuk ke website mana pun | Dashboard utama saja |

Untuk karyawan yang keluar, nonaktifkan akunnya. Bila ia memakai email kantor sebagai email tambahan, Admin Super bisa melepas email itu dari akunnya.

### Pengaman kedua untuk admin

Akun admin sebaiknya memakai [verifikasi dua langkah](dua-langkah.md), dan website bisa mewajibkannya.

### Pengaman yang tidak bisa dilewati

- Admin tidak bisa mengubah peran atau mencabut aksesnya sendiri.
- Admin Super terakhir tidak bisa diturunkan atau dinonaktifkan.
- Admin Website tidak bisa mengubah Admin Super.

Bila semua admin terkunci, pulihkan dari terminal: `php vendor/bin/dapur-user ganti-sandi <email>` atau `buat-admin <email>`.

## Peran organisasi

Dengan modul Organisasi, hak dibagi lebih halus. Tiap modul membawa **izin** (misalnya "mengubah data") dan **peran** bawaan (kumpulan izin). Admin Organisasi memberikan peran kepada anggota.

Yang perlu diketahui pengelola:

- Orang diundang dan harus **menerima** undangannya. Sampai diterima, ia belum punya hak.
- Keanggotaan dan peran bisa diberi **masa berlaku**, misalnya untuk tenaga kontrak. Sesudah tanggal itu haknya berhenti sendiri.
- Keanggotaan bisa **ditangguhkan** tanpa dihapus.
- Organisasi bisa menyusun **peran buatan** sendiri dari izin yang tersedia.
- Halaman **Siapa boleh apa** menampilkan tabel anggota dan izinnya. Buka halaman ini sebelum audit, atau saat ada yang bertanya "kenapa saya tidak bisa".

Admin Website dan Admin Super selalu bisa mengelola organisasi di websitenya. Halaman organisasi menuliskan nama mereka, supaya anggota tahu siapa saja yang punya kuasa itu.

## Membatasi domain email

Website kantor sering ingin hanya menerima email kantor. Tulis di pengaturan website itu:

```php
return ['user' => ['domain_email' => ['kantor.co.id']]];
```

Sesudah itu undangan dan login di website tersebut hanya menerima email berdomain itu. Orang yang punya akun dengan email pribadi cukup menambahkan email kantornya ke akun yang sama. Admin Super tidak terkena batasan ini.

## Memeriksa siapa melakukan apa

| Catatan | Isinya | Disimpan |
|---|---|---|
| **Aktivitas Terakhir** di menu User | Siapa menambah, mengubah peran, atau mencabut akses | Selamanya |
| **Riwayat masuk** tiap akun | Masuk, gagal, dan keluar, beserta perangkatnya | 180 hari |
| **Riwayat** di halaman organisasi | Perubahan anggota dan peran | Selama organisasinya ada |

Dari terminal:

```bash
php vendor/bin/dapur-user riwayat budi@contoh.com        # riwayat masuk
php vendor/bin/dapur-user riwayat-akun budi@contoh.com   # perubahan akun
php vendor/bin/dapur-user daftar-akses budi@contoh.com   # akses ke website mana saja
```
