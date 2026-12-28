# Organisasi

Modul Organisasi membuat satu website bisa dipakai beberapa perusahaan atau tim sekaligus. Tiap organisasi punya anggota sendiri, dan tiap anggota hanya bisa melakukan apa yang diizinkan perannya.

Paket: [adems/dapur-organisasi](https://github.com/AdeMS/dapur-organisasi)

## Bedanya dengan peran di modul User

| | Peran user | Organisasi |
|---|---|---|
| Menjawab pertanyaan | Bolehkah orang ini masuk ke website? | Di perusahaan mana ia bekerja, dan boleh apa di sana? |
| Tingkatnya | Admin Super, Admin Website, Anggota | Admin Organisasi dan Anggota, ditambah peran per modul |
| Diatur oleh | Admin Website | Admin Organisasi itu sendiri |

Jadi Admin Website cukup membuat organisasinya. Sesudah itu tiap organisasi mengurus anggotanya sendiri.

## Memasang

```bash
# sesudah menulis "adems/dapur-organisasi": "^1.6" di composer.local.json
composer update
php dapur modul aktifkan organisasi
php dapur pasang
```

Modul ini butuh [Dashboard](dashboard.md) dan diaktifkan sesudahnya. Untuk satu website, tambahkan `--website=<domain>` pada dua perintah terakhir. Menu **Organisasi** lalu muncul di kelompok Pengaturan.

## Untuk anggota

### Menerima undangan

Anda tidak langsung menjadi anggota. Admin Organisasi mengundang lewat email, dan undangannya muncul di lonceng serta di halaman Organisasi. Pilih **Terima** atau **Tolak**. Hak baru ada sesudah undangan diterima.

Undangan bisa dijawab selama 14 hari. Bila email Anda belum punya akun, Anda menerima tautan untuk membuat kata sandi dulu.

### Berpindah organisasi

Satu orang boleh menjadi anggota beberapa organisasi. Organisasi yang sedang dipakai tampil di bagian atas menu samping; ketuk untuk menggantinya. Halaman modul lain mengikuti organisasi yang sedang dipakai.

### Keluar

Tombol keluar ada di bawah halaman organisasi. Admin Organisasi dikabari. Untuk kembali, Anda perlu diundang lagi.

## Untuk Admin Organisasi

### Mengundang dan mengatur anggota

Saat mengundang, tentukan peran, peran modul, dan bila perlu sampai kapan keanggotaannya berlaku. Undangan yang menunggu bisa dibatalkan atau dikirim ulang.

| Keadaan anggota | Punya hak? | Perannya tersimpan? |
|---|---|---|
| Aktif | ya | ya |
| Ditangguhkan | tidak | ya |
| Berakhir | tidak | ya |
| Dikeluarkan | tidak | tidak |

- **Masa berlaku**: keanggotaan atau satu peran modul bisa diberi tanggal berakhir. Lewat tanggal itu haknya berhenti sendiri. Cocok untuk pegawai kontrak, magang, atau vendor. Seminggu sebelumnya, Anda dan anggota itu diingatkan lewat lonceng.
- **Tangguhkan**: menghentikan hak untuk sementara, misalnya saat cuti, tanpa menghapus perannya. **Aktifkan lagi** mengembalikan semuanya.

Tiap organisasi selalu punya paling sedikit satu admin tetap. Admin tetap terakhir tidak bisa dikeluarkan, diturunkan, atau ditangguhkan; angkat penggantinya dulu.

### Peran buatan

Di **Organisasi > Peran**, susun peran sendiri dari izin yang disediakan modul: beri nama, lalu centang izinnya. Contohnya "Teknisi lapangan" yang boleh melihat dan mengubah data tetapi tidak menghapusnya.

- Peran bawaan modul tidak bisa diubah, tetapi bisa disalin menjadi peran baru.
- Mengubah isi peran langsung berlaku bagi semua pemegangnya.
- Peran yang masih dipegang seseorang tidak bisa dihapus.
- Izin baru dari pembaruan modul tidak masuk sendiri. Halaman Peran menandainya sampai Anda menyimpan peran itu lagi.

Menu samping mengikuti izin: halaman yang tidak boleh dibuka seorang anggota tidak tampil di menunya.

### Menyerahkan urusan anggota

Peran bawaan **Staff Administrasi** boleh mengundang, menangguhkan, dan mengeluarkan anggota, tanpa kuasa penuh atas organisasi. Pengamannya:

- ia hanya bisa memberikan peran yang semua izinnya juga ia miliki; peran lain tampil bergembok;
- ia tidak bisa mengubah Admin Organisasi maupun keanggotaannya sendiri.

### Siapa boleh apa

Halaman ini menampilkan tabel anggota dan izinnya per modul. Ketuk nama untuk melihat semua izin seseorang beserta **asalnya**, atau ketuk judul kolom untuk melihat siapa saja pemilik satu izin. Batasan dari modul, misalnya wilayah kerja, juga tertulis di sini.

Halaman ini hanya menampilkan. Peran diubah di daftar anggota.

### Memberi akses ke organisasi lain

Di **Organisasi > Hubungan**, Anda bisa membuka sebagian data untuk dilihat organisasi lain di website yang sama, misalnya pemilik jaringan kepada vendornya. Menu ini hanya tampil bila ada modul yang mendukungnya.

1. Tulis nama atau inisial organisasi penerima **persis** seperti yang terdaftar. Tidak ada daftar untuk dipilih, supaya pemakai website tidak terbongkar.
2. Pilih jenis hubungan, data yang dibuka, dan tanggal berakhir.
3. Halaman **Tinjau** menunjukkan penerima dan jumlah data yang akan terbuka. Baru sesudah itu disimpan.
4. Penerima menerima atau menolak dalam 14 hari, lalu memilih anggotanya yang boleh memakainya.

Orang dari organisasi penerima tidak menjadi anggota Anda dan tidak bisa mengubah apa pun. Akses bisa diubah, ditangguhkan, atau dicabut kapan saja.

> [!WARNING]
> Mencabut akses menghentikan penglihatan berikutnya. Data yang sudah dilihat atau disalin tidak bisa ditarik kembali.

### Logo dan riwayat

Logo diunggah di halaman organisasi dan tampil di menu samping. Semua perubahan, dari undangan sampai pencabutan akses, tercatat di riwayat organisasi.

## Untuk Admin Website

Admin Website dan Admin Super boleh membuat organisasi, melihat dan mengelola semua organisasi di websitenya, serta menonaktifkannya. Kuasa itu berasal dari website, bukan dari keanggotaan, jadi nama mereka ditulis di bawah daftar anggota supaya organisasi tahu siapa lagi yang bisa melihat datanya.

Tiap organisasi hanya ada di satu website. Organisasi di website lain tidak terlihat.

## Untuk pembuat modul

Modul mendaftarkan izin dan peran bawaannya di `ConfigProvider`, lalu bertanya sebelum menampilkan atau mengubah data:

```php
$izin = $container->get(AdeMS\Dapur\Organisasi\Izin::class);
if (! $izin->boleh($user->id, $organisasi, 'kabel.aset.ubah')) {
    return new Laminas\Diactoros\Response\EmptyResponse(403);
}
```

Satu panggilan itu sudah memperhitungkan organisasi yang nonaktif, keanggotaan yang ditangguhkan atau berakhir, dan peran yang sudah lewat masanya. Pola ini dikenal sebagai RBAC (*role-based access control*): hak diberikan lewat peran, bukan satu per satu kepada orang.

Rinciannya ada di [README adems/dapur-organisasi](https://github.com/AdeMS/dapur-organisasi#izin-dan-peran-modul).

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Menu Organisasi tidak ada | Modul belum diaktifkan di website itu, atau `php dapur pasang` belum dijalankan |
| Undangan ke email baru ditolak | Website belum bisa mengirim email. Atur Email, atau minta Admin Website membuat akunnya dulu di menu User |
| Anggota tidak melihat menu sebuah modul | Ia belum diberi peran modul itu, keanggotaannya ditangguhkan atau berakhir, atau organisasi yang sedang dipakai bukan yang dimaksud |
| Staff Administrasi tidak bisa memberi sebuah peran | Ia sendiri tidak memegang semua izin di peran itu |
