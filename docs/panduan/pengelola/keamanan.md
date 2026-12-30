# Daftar periksa keamanan

Pastikan butir-butir ini sebelum website dibuka untuk umum, dan ulangi sesudah perubahan besar. Sebagian besar bisa dipastikan dengan satu perintah:

```bash
php dapur periksa --semua
```

## Server

- **Hanya `public/` yang dibuka web server.** Folder `config/`, `data/`, dan `vendor/` tidak boleh bisa dibuka dari browser. Coba buka `https://domain-anda/config/config.php`: jawabannya harus 404.
- **HTTPS menyala**, dan alamat `http` dialihkan ke `https`. Cookie login hanya dikirim lewat `https`.
- **Mode development mati**: `composer development-status`. Mode ini menampilkan rincian kesalahan kepada siapa pun yang membuka halaman.
- **PHP dan web server mendapat pembaruan keamanan** dari sistem operasinya.

## Berkas dan folder

- **Berkas berisi rahasia berizin `640`** dengan grup web server. `php dapur periksa` melaporkan yang terlalu terbuka.
- **Folder `data/` tertutup bagi pengguna lain** di server (`2770`). Cache konfigurasi di dalamnya memuat kata sandi database.
- **Tidak ada `777`** di mana pun.
- **Tidak ada berkas cadangan di `public/`**, misalnya `.sql`, `.zip`, atau salinan berkas pengaturan.

## Database

- **Akun database khusus** untuk Dapur, dengan hak hanya ke database miliknya. Bukan akun `root`.
- **Database tidak terbuka ke internet.** Cukup bisa dihubungi dari server web.
- **Kata sandi database tidak dipakai di tempat lain.**

## Akun

- **Admin Super sesedikit mungkin.** Untuk pekerjaan sehari-hari, pakai akun dengan peran yang secukupnya.
- **Admin memakai verifikasi dua langkah**, dan salinan kuncinya tersimpan di luar server. Lihat [Verifikasi dua langkah](dua-langkah.md).
- **Tidak ada akun bersama.** Satu orang satu akun, supaya riwayat menunjukkan siapa yang melakukan apa.
- **Akun orang yang sudah pergi dinonaktifkan.**
- **Email keluar berfungsi**, supaya undangan dan lupa kata sandi tidak perlu lewat kata sandi sementara.

## Kebiasaan

- **Cadangan terjadwal, disimpan di tempat lain, dan pernah dicoba dipulihkan.** Lihat [Cadangan dan pemulihan](cadangan.md).
- **`composer audit` dijalankan berkala**, dan paket yang bercelah diperbarui.
- **Catatan rilis dibaca** sebelum memperbarui.
- **Rahasia tidak dikirim lewat obrolan atau email**, termasuk isi berkas `*.local.php` dan arsip cadangan.

## Yang sudah dikerjakan Dapur

Supaya jelas mana yang tinggal Anda jaga dan mana yang sudah terpasang:

| Perlindungan | Keterangan |
|---|---|
| Kata sandi | Disimpan sebagai hash, tidak bisa dibaca kembali |
| Percobaan masuk | Dibatasi sesudah beberapa kali gagal |
| Langkah kedua | Kode dari aplikasi autentikator, bila disiapkan. Rahasianya disimpan terenkripsi |
| Form | Tiap form membawa token, sehingga website lain tidak bisa mengirimnya atas nama pemakai (CSRF) |
| Cookie login | Hanya lewat `https`, tidak terbaca skrip halaman |
| Tautan email | Sekali pakai dan berbatas waktu |
| Unggahan | Jenis berkas dibatasi, dan disimpan di luar `public/` |
| Log error | Tidak mencatat isi form, cookie, atau kata sandi |
| Riwayat | Masuk, gagal masuk, dan perubahan akun tercatat |

Rincian tiap perlindungan ada di manual modulnya, terutama [User](../../modul/user.md).
