# Kebiasaan yang dijaga

Tidak ada alat yang memaksa aturan di halaman ini. Semuanya lahir dari masalah yang pernah terjadi, dan dijaga supaya modul tetap mudah dipasang, diperbarui, dan dipercaya.

## Modul lama dan baru harus bisa hidup berdampingan

Pengelola memperbarui kode lebih dulu, lalu menjalankan `php dapur pasang`. Di antara dua langkah itu, kode baru berjalan di atas tabel lama.

- **Kode baru tidak boleh gagal sebelum pasang.** Periksa dulu apakah kolom atau tabel baru sudah ada. Bila belum, fitur barunya disembunyikan dan fitur lama tetap jalan.
- **Fitur dari modul lain bersifat pilihan.** Bila modul Anda bisa memakai email atau AI, periksa dulu apakah layanannya ada dan aktif.
- **Pembantu dari inti juga pilihan.** Skrip seperti `window.dapurBagian` belum tentu ada di inti versi lama.

Ujilah jalur ini dengan sengaja: pasang versi lama beserta datanya, naikkan kodenya, buka halaman **sebelum** `pasang`, baru kemudian jalankan `pasang`.

## Nomor versi adalah janji

| Naik | Artinya bagi pengelola |
|---|---|
| `1.4.2` ke `1.4.3` | Perbaikan. Aman dipasang tanpa membaca apa pun |
| `1.4` ke `1.5` | Fitur baru. Mungkin perlu `php dapur pasang` |
| `1` ke `2` | Ada yang berubah cara pakainya. Catatan rilis wajib dibaca |

Yang termasuk "berubah cara pakai": mengganti nama kunci pengaturan, alamat halaman, nama tabel, atau perintah. Bila terpaksa, terima nama lama dan baru sekaligus selama satu versi besar.

Tiap rilis disertai catatan: apa yang baru, apa yang perlu diperhatikan, dan langkah memperbarui dari versi sebelumnya.

## Jangan mempercayai apa pun dari luar

- **Isian form**: periksa di server, walau sudah diperiksa di browser.
- **Parameter alamat**: kode di alamat hanya menunjuk data. Hak tetap diperiksa.
- **Nama berkas unggahan**: bersihkan, dan tentukan jenis berkas dari isinya, bukan akhirannya.
- **Alamat tujuan pengalihan**: hanya terima jalur di website sendiri. Kalau tidak, tautan Anda bisa dipakai mengirim orang ke website penipu.
- **Teks yang ditampilkan**: selalu lewat `escapeHtml()`.

Satu pola yang sering dipakai: bila seseorang tidak berhak atas sebuah data, jawab **404**, bukan 403. Dengan begitu ia tidak bisa mengetahui bahwa data itu ada.

## Rahasia dan data pribadi

- Jangan menulis kata sandi, kunci, atau token ke log, ke pesan kesalahan, atau ke riwayat.
- Rahasia yang harus bisa dibaca kembali disimpan terenkripsi, dengan kunci di berkas pengaturan. Rahasia yang cukup dicocokkan, seperti kata sandi dan token tautan, disimpan sebagai hash.
- Kumpulkan seperlunya. Data yang tidak disimpan tidak bisa bocor.
- Contoh di dokumentasi dan uji memakai nama rekaan seperti `contoh.com`. Jangan menyalin dari data sungguhan, termasuk kode kesalahan, alamat, dan nama orang.

## Tindakan penting meninggalkan jejak

Catat siapa melakukan apa dan kapan untuk tindakan yang mengubah hak atau menghapus data. Catatan itu yang menjawab pertanyaan "siapa yang mengubah ini?" enam bulan kemudian.

Riwayat mencatat **apa yang berubah**, bukan isi rahasianya. "Kata sandi diganti" cukup.

## Jangan menghapus diam-diam

- Tindakan yang tidak bisa dibatalkan didahului konfirmasi yang menyebut apa yang akan hilang.
- Bila bisa, sediakan jalan kembali: tempat sampah, tombol Batalkan, atau status nonaktif.
- `php dapur pasang` tidak pernah menghapus tabel atau kolom. Skema modul Anda juga jangan.
- Berkas yang sudah ada tidak ditimpa. Beri nama baru.

## Satu kegagalan tidak menjatuhkan semuanya

Kartu beranda yang rusak tidak boleh membuat beranda gagal. Sumber notifikasi yang lambat tidak boleh membuat lonceng hilang. Bila modul Anda memanggil modul lain atau layanan luar, tangkap kegagalannya, catat, dan tampilkan sisanya.

Sebaliknya, kegagalan yang menyangkut **data** jangan ditelan. Simpan beberapa hal sekaligus di dalam satu transaksi database, supaya semuanya tersimpan atau tidak sama sekali.

## Ramah di server kecil

Dapur sering dipasang di server sederhana.

- Ambil data seperlunya: batasi jumlah baris, dan bagi daftar panjang ke beberapa halaman.
- Hindari kueri di dalam perulangan. Satu kueri untuk seratus baris lebih baik daripada seratus kueri.
- Pekerjaan berat, seperti mengolah berkas besar, jangan dikerjakan pada tiap pembukaan halaman.
- Jangan menambah pustaka besar untuk keperluan kecil.

## Menulis untuk pembaca berikutnya

- **Nama dalam bahasa Indonesia**, untuk kelas, fungsi, tabel, dan kolom. Pembaca yang dituju adalah orang Indonesia yang sedang belajar.
- **Komentar menjelaskan mengapa**, bukan apa. Kodenya sudah mengatakan apa.
- **README untuk pemula**: jelaskan konsep di balik keputusan, dan beri tautan ke dokumentasi resmi Laminas dan Mezzio.
- **Contoh pengaturan** berisi semua pilihan sebagai komentar.

## Uji sebelum merilis

| Uji | Menangkap |
|---|---|
| Uji otomatis (PHPUnit) dengan SQLite di memori | Aturan yang salah |
| Uji yang sama di database pemasangan sungguhan | Perbedaan antar database |
| Jalur naik versi: lama, lalu baru sebelum dan sesudah `pasang` | Kode baru yang gagal di tabel lama |
| Pemasangan dari nol | Langkah yang terlupa di README |
| Browser di lebar HP dan komputer, terang dan gelap | Tampilan yang melebar atau tak terbaca |
| `php dapur periksa` | Kebutuhan server yang belum dinyatakan |

Uji yang paling berharga adalah yang meniru cara pengelola memasang: dari paket yang sudah diterbitkan, di folder kosong, mengikuti README kata demi kata.

## Selesai

Dengan enam halaman ini Anda punya gambaran lengkap: kerangka, halaman, data, tampilan, kait, dan kebiasaan. Langkah berikutnya yang paling berguna adalah membaca satu modul sungguhan dari awal sampai akhir. [Pasar](https://github.com/AdeMS/pasar) ukurannya pas untuk itu.
