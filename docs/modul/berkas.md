# Berkas

Modul Berkas memberi tiap user tempat menyimpan berkas dan folder, seperti penyimpanan awan sederhana: unggah, bagikan, dan pulihkan dari tempat sampah.

Paket: [adems/dapur-berkas](https://github.com/AdeMS/dapur-berkas)

Modul ini ikut terpasang bersama [Dashboard](dashboard.md), yang menaruhnya di menu **Berkas**.

## Untuk pemakai

### Mengenal layarnya

Panel kiri berisi tempat-tempat Anda:

| Tempat | Isinya |
|---|---|
| **Berkas Saya** | Berkas dan folder milik Anda, dengan kuota |
| Lokasi tambahan | Folder lain di server yang disediakan pengelola untuk akun Anda |
| **Dibagikan dengan saya** | Berkas orang lain yang dibagikan kepada Anda |
| **Tempat sampah** | Berkas yang dibuang, sebelum dihapus permanen |

Panel kanan menampilkan isi folder, sebagai daftar atau ikon. Kotak cari menemukan berkas menurut namanya.

### Mengunggah

Tekan Unggah, atau tarik berkas maupun satu folder ke halaman. Berkas besar dikirim sepotong demi sepotong, dan jendela kemajuan menunjukkan sudah sampai mana.

> [!IMPORTANT]
> Unggahan berjalan selama halamannya terbuka. Tunggu sampai selesai sebelum pindah halaman, atau tekan Batalkan.

Bila nama berkas sudah dipakai di folder itu, berkas baru diberi nama seperti `Pantai (2).jpg`. Berkas lama tidak pernah ditimpa.

Yang diterima: gambar, audio, video, PDF, teks, dokumen kantor, arsip, dan beberapa jenis berkas peta. Skrip dan halaman web tidak diterima.

### Membuka dan mengatur

Ketuk berkas untuk melihat pratinjaunya. Gambar, PDF, audio, video, dan teks dibuka langsung; jenis lain diunduh. Menu titik tiga, atau klik kanan, berisi ganti nama, pindah, bagikan, dan buang.

### Membagikan

| Cara | Siapa yang bisa melihat |
|---|---|
| Ke akun tertentu | Orang itu, sesudah login |
| Ke semua anggota website | Semua yang punya akses ke website itu |
| Tautan publik | Siapa pun yang memegang tautannya, tanpa login |

Untuk dua cara pertama, pilih haknya: **hanya baca** atau **boleh menulis**. Membagikan folder berlaku untuk seluruh isinya.

Tautan publik bisa diberi masa berlaku. Foto yang dibuka lewat tautan publik dikirim tanpa keterangan lokasi dan kamera yang tersimpan di dalamnya.

> [!WARNING]
> Tautan publik tidak meminta login. Siapa pun yang mendapatkannya bisa membukanya, jadi cabut tautan yang sudah tidak dipakai.

### Tempat sampah

Berkas yang dibuang bisa dipulihkan selama 30 hari. Sesudah itu dihapus permanen. Berkas di tempat sampah masih dihitung dalam kuota.

### Foto profil

Foto profil akun Anda disimpan di folder **Foto Profil** di Berkas Saya, bersama foto-foto sebelumnya. Foto lama bisa dipilih lagi dari Pengaturan & Privasi. Foto asli hanya terlihat oleh Anda; orang lain melihat versi kecilnya.

## Untuk pengelola server

### Folder penyimpanan

Berkas disimpan di `data/berkas/` di folder Dapur, dengan **nama asli** dan susunan folder yang sama seperti di website:

```
data/berkas/<kode akun>/Liburan 2026/Pantai.jpg
```

Jadi berkas tetap mudah dibaca dan dicadangkan langsung dari server. Folder itu harus bisa ditulis web server.

> [!NOTE]
> Yang menjadi acuan adalah database, bukan isi folder. Berkas yang ditaruh langsung ke folder server tidak tampil di website.

### Pengaturan

Contoh lengkap ada di `config/autoload/berkas.local.php.dist`.

| Kunci | Bawaan | Arti |
|---|---|---|
| `folder` | `data/berkas` | Tempat berkas disimpan |
| `kuota_mb` | `1024` | Kuota tiap user. `0` berarti tanpa batas |
| `sampah_hari` | `30` | Umur berkas di tempat sampah |
| `unggah_maks_mb` | `2048` | Ukuran terbesar satu berkas |
| `lokasi` | | Lokasi tambahan milik satu akun |

Lokasi tambahan menyimpan berkas satu akun di folder lain, misalnya folder foto:

```php
'lokasi' => [
    'foto' => ['path' => '/path/ke/foto', 'pemilik' => 'nama@contoh.com', 'judul' => 'Foto'],
],
```

Lokasi itu hanya tampil untuk pemiliknya, tidak memakai kuota, dan sebaiknya kosong saat mulai dipakai.

### Perintah

```bash
vendor/bin/dapur-berkas info                         # pengaturan dan keadaan tabel
vendor/bin/dapur-berkas kuota <email> [<MB>|bawaan]  # melihat atau mengatur kuota satu user
vendor/bin/dapur-berkas bersihkan                    # menghapus permanen isi sampah yang kedaluwarsa
```

Tempat sampah juga dibersihkan sendiri saat halaman Berkas dibuka, jadi `bersihkan` tidak wajib dijadwalkan.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Unggahan gagal terus | Folder `data/berkas/` tidak bisa ditulis web server. Periksa dengan `php dapur periksa` |
| "Kuota tidak cukup" | Kosongkan tempat sampah, atau minta pengelola menaikkan kuota |
| Jenis berkas ditolak | Skrip dan halaman web memang tidak diterima. Kemas dalam arsip ZIP bila perlu disimpan |
| Berkas yang disalin ke server tidak muncul | Berkas harus diunggah lewat website supaya tercatat |
| Orang yang dibagikan tidak melihat berkasnya | Ia harus login dengan akun yang dibagikan, dan melihatnya di "Dibagikan dengan saya" |

Rujukan lengkap: [README adems/dapur-berkas](https://github.com/AdeMS/dapur-berkas#readme).
