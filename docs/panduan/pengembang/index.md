# Panduan pengembang

Panduan ini untuk yang ingin **membuat modul sendiri** di atas Dapur AdeMS: menambah halaman, menyimpan data, dan menyambung ke modul yang sudah ada.

Anda perlu bisa menulis PHP dan sudah menyelesaikan [Halaman pertama](../memulai/halaman-pertama.md) di tutorial Memulai. Pengalaman dengan Laminas atau Mezzio tidak wajib; istilahnya dijelaskan saat muncul.

## Cara berpikirnya

Modul Dapur adalah modul [Mezzio](https://docs.mezzio.dev/mezzio/) biasa. Tidak ada kelas induk yang harus diturunkan dan tidak ada tempat mendaftar selain satu kelas bernama `ConfigProvider`.

Kelas itu mengembalikan sebuah array. Dapur menggabungkan array dari semua modul menjadi satu konfigurasi, dan tiap modul membaca bagian yang ia kenali:

| Kunci di array | Dibaca oleh | Untuk |
|---|---|---|
| `dependencies` | Mezzio | Cara membuat objek (layanan) |
| `templates` | Mezzio | Letak templat |
| `dashboard` | Modul Dashboard | Halaman, menu, kartu, notifikasi |
| `dapur` | Modul Database | Tabel dan pemeriksaan server |
| `organisasi` | Modul Organisasi | Izin dan peran |

Jadi "menyambung ke modul lain" hampir selalu berarti menulis beberapa baris di `ConfigProvider`, bukan memanggil kode modul itu. Modul Anda tidak perlu tahu cara kerja dashboard; cukup menyatakan "saya punya halaman ini".

## Isi panduan

1. **[Kerangka modul](kerangka.md)**: folder, `composer.json`, dan `ConfigProvider`.
2. **[Halaman di dashboard](halaman.md)**: handler, templat, menu, form, dan hak.
3. **[Menyimpan data](data.md)**: tabel yang dipasang `php dapur pasang`, dan cara membacanya.
4. **[Tampilan](tampilan.md)**: CSS dan JS modul, serta pembantu yang disediakan inti.
5. **[Kait ke modul lain](kait.md)**: kartu beranda, notifikasi, izin, email, pemeriksaan server, dan lainnya.
6. **[Kebiasaan yang dijaga](kebiasaan.md)**: aturan tak tertulis yang membuat modul enak dirawat.

## Contoh yang dipakai

Sepanjang panduan ini contohnya satu modul rekaan bernama **Toko**: paket `contoh/toko`, namespace `Toko`, dengan satu tabel barang dan satu halaman daftar. Ganti nama-nama itu dengan milik Anda.

## Bila ingin membaca kode sungguhan

Modul [Pasar](https://github.com/AdeMS/pasar) adalah contoh yang baik: ukurannya sedang dan memakai hampir semua kait di panduan ini. Mulailah dari `src/ConfigProvider.php`.
