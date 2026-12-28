# Dunia

Dunia menyediakan data rujukan yang dipakai bersama oleh modul lain: daftar mata uang, kurs harian, dan pencarian tempat di peta. Ia tidak punya halaman sendiri.

Paket: [adems/dunia](https://github.com/AdeMS/dunia)

## Isinya

| Bagian | Asal data | Butuh database? |
|---|---|---|
| Daftar mata uang | Standar ISO 4217, 156 mata uang, dengan nama Indonesia dan simbolnya | Tidak |
| Kurs harian | Bank Indonesia, dengan Frankfurter (Bank Sentral Eropa) sebagai cadangan | Ya, database tersendiri |
| Pencarian tempat | Nominatim, dari data OpenStreetMap | Tidak |

Modul ini ikut terpasang bersama modul yang membutuhkannya. Daftar mata uang dan pencarian tempat langsung bisa dipakai. Hanya kurs yang perlu disiapkan.

## Menyiapkan kurs

Kurs disimpan di **database tersendiri**, terpisah dari database website. Alasannya: kurs sama untuk semua website, dan hanya ditulis oleh satu jadwal harian. Website cukup diberi hak baca.

1. Buat databasenya, dengan satu akun penulis dan satu akun pembaca.
2. Salin `config/autoload/dunia.local.php.dist` menjadi `dunia.local.php`, lalu isi kedua koneksinya.
3. Pasang tabelnya dan ambil kurs sebulan terakhir:

   ```bash
   vendor/bin/dunia pasang
   vendor/bin/dunia kurs --hari=31
   vendor/bin/dunia info
   ```

4. Jadwalkan pengambilan harian lewat cron:

   ```
   30 22 * * * cd /path/ke/dapur && php vendor/bin/dunia kurs --hari=7 >> data/log/kurs.log 2>&1
   ```

   `--hari=7` membuat hari yang terlewat ikut terisi bila server sempat mati.

> [!NOTE]
> Tabel Dunia tidak ikut `php dapur pasang`, karena tidak berada di database website. Pakai `vendor/bin/dunia pasang`.

## Cara kurs bekerja

- Semua kurs disimpan terhadap rupiah. Kurs antara dua mata uang lain dihitung lewat rupiah.
- Dari Bank Indonesia yang disimpan adalah kurs tengah, yaitu rata-rata kurs jual dan beli.
- Kurs terbit tiap hari kerja. Sabtu, Minggu, dan hari libur memakai kurs hari kerja sebelumnya.
- Tiap tanggal hanya diminta sekali. Bila Bank Indonesia tidak menjawab, Frankfurter dipakai.
- Kurs yang diisi sendiri di modul pemakai selalu menang atas kurs otomatis.

## Perintah

| Perintah | Kegunaan |
|---|---|
| `vendor/bin/dunia info` | Pengaturan, tanggal kurs terbaru, dan contoh kurs |
| `vendor/bin/dunia pasang` | Membuat tabel di database Dunia |
| `vendor/bin/dunia kurs --hari=7` | Mengambil dan menyimpan kurs |
| `vendor/bin/dunia hitung 100 USD IDR` | Menghitung dengan kurs terbaru |

## Pencarian tempat

Modul lain memakainya untuk mengubah nama tempat atau alamat menjadi titik di peta, dan sebaliknya. Hasilnya disimpan sementara supaya pertanyaan yang sama tidak dikirim berulang.

Layanan bawaannya adalah Nominatim milik OpenStreetMap, yang gratis tetapi punya aturan pemakaian wajar. Untuk website yang ramai, sebaiknya pasang server pencarian sendiri dan arahkan lewat pengaturan:

```php
'dunia' => ['tempat' => ['alamat' => 'https://nominatim.contoh.com/search', 'kontak' => 'admin@contoh.com']],
```

Tempat kecil sering belum tercatat di OpenStreetMap. Jalan dan tempat terkenal biasanya ketemu.

## Untuk pembuat modul

```php
$kurs = $container->get(AdeMS\Dunia\Kurs::class);
$kurs->tersedia();                          // false bila database kurs belum diatur
$kurs->nilai('USD', 'IDR', '2026-12-04');   // kurs pada atau sebelum tanggal itu
$kurs->ubah(10_000, 'USD', 'IDR');          // jumlah dalam sen, hasilnya juga sen
```

Selalu periksa `tersedia()` dulu, dan sediakan jalan lain bila kurs belum diatur.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| `periksa` memperingatkan kurs sudah lama | Jadwal harian tidak berjalan. Jalankan `vendor/bin/dunia kurs --hari=7` dan periksa cron |
| Satu sumber tidak pernah terisi | Sumber itu menolak permintaan. Sumber lain tetap dipakai |
| Konversi tidak muncul di modul pemakai | Database kurs belum diatur, atau mata uangnya tidak ada di kedua sumber. Isi kurs sendiri di modul itu |
| Pencarian tempat tidak menemukan apa-apa | Tempatnya belum ada di OpenStreetMap. Coba nama jalan atau tempat terkenal di dekatnya |

Rujukan lengkap: [README adems/dunia](https://github.com/AdeMS/dunia#readme).
