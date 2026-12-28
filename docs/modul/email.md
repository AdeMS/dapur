# Email

Modul Email mengirim surat lewat server SMTP. Ia tidak punya halaman sendiri; modul lain memakainya, misalnya untuk undangan, lupa kata sandi, dan pengingat.

Paket: [adems/dapur-email](https://github.com/AdeMS/dapur-email)

Modul ini ikut terpasang bersama [Dashboard](dashboard.md). Sebelum diatur, tidak ada email yang dikirim, dan website tetap berjalan.

## Apa bedanya sebelum dan sesudah diatur

| | Email belum diatur | Email sudah diatur |
|---|---|---|
| User baru | Admin menerima kata sandi sementara untuk disampaikan sendiri | User menerima undangan dan membuat kata sandinya sendiri |
| Lupa kata sandi | Tidak ada; admin mengganti dari terminal | Tautan "Lupa kata sandi?" tampil di halaman masuk |
| Menambah atau mengganti email akun | Tidak tersedia | Lewat tautan konfirmasi |
| Undangan organisasi ke email baru | Ditolak | Berjalan |

## Yang perlu disiapkan

Satu akun email untuk mengirim, misalnya `noreply@contoh.com`, beserta alamat server SMTP-nya. Keduanya biasanya dibuat di panel hosting tempat email domain Anda berada.

> [!IMPORTANT]
> Kirim lewat server email yang memang berhak mengirim untuk domain Anda. Banyak domain memasang aturan SPF, DKIM, dan DMARC, sehingga email yang dikirim dari server lain, misalnya langsung dari server web di rumah, ditolak atau masuk spam.

## Mengatur

1. Salin contohnya:

   ```bash
   cp config/autoload/email.local.php.dist config/autoload/email.local.php
   ```

2. Isi `config/autoload/email.local.php`:

   ```php
   <?php

   return [
       'email' => [
           'cara'     => 'smtp',
           'smtp'     => [
               'host'     => 'mail.contoh.com',
               'port'     => 587,
               'user'     => 'noreply@contoh.com',
               'sandi'    => 'kata-sandi-akun-email',
               'enkripsi' => 'tls',
           ],
           'pengirim' => [
               'alamat' => 'noreply@contoh.com',
               'nama'   => 'Nama Website',
           ],
       ],
   ];
   ```

3. Batasi siapa yang boleh membaca berkas itu, karena memuat kata sandi:

   ```bash
   chgrp www-data config/autoload/email.local.php
   chmod 640 config/autoload/email.local.php
   ```

4. Hapus cache konfigurasi, lalu uji:

   ```bash
   php dapur clear-config-cache
   vendor/bin/dapur-email uji alamat-anda@contoh.com
   ```

Periksa kotak masuk, termasuk folder spam.

## Pilihan `cara`

| Nilai | Yang terjadi |
|---|---|
| `mati` | Tidak ada email yang dikirim. Ini bawaannya |
| `smtp` | Email dikirim sungguhan |
| `file` | Email ditulis sebagai berkas `.eml` di `data/email/`, untuk mencoba di komputer sendiri |

Pasangan port dan enkripsi yang umum: port `587` dengan `tls`, atau port `465` dengan `ssl`.

## Perintah

```bash
vendor/bin/dapur-email info            # pengaturan yang berlaku, tanpa kata sandi
vendor/bin/dapur-email uji <alamat>    # mengirim email uji
```

Dengan [Multi-website](multi-website.md), tambahkan `--website=<domain>`. Tiap website boleh punya pengirim sendiri lewat `email.local.php` miliknya.

## Untuk pembuat modul

Email disusun dari templat, seperti halaman biasa, lalu dikirim:

```php
$pesan = $container->get(AdeMS\Dapur\Email\SuratTemplat::class)->buat(
    'toko::pesanan-baru',        // templat isi
    ['nomor' => 'P-0012'],       // data untuk templat
    'budi@contoh.com',           // penerima
    'Pesanan baru P-0012',       // subjek
);

$pengirim = $container->get(AdeMS\Dapur\Email\PengirimEmail::class);
if ($pengirim->aktif()) {
    $pengirim->kirim($pesan);
}
```

Tiap email butuh dua templat: `toko::pesanan-baru` untuk versi HTML dan `toko::pesanan-baru-teks` untuk versi teks. Selalu periksa `aktif()` dulu, dan sediakan jalan lain bila email mati.

Pengirimannya memakai [symfony/mailer](https://symfony.com/doc/current/mailer.html). Modul lain hanya mengenal kelas milik paket ini, sehingga pustaka di bawahnya bisa diganti tanpa mengubah modul.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| `uji` melaporkan gagal tersambung | `host` atau `port` salah, atau server menolak sambungan dari tempat Anda |
| Ditolak saat masuk ke server SMTP | `user` atau `sandi` salah. Beberapa layanan meminta "kata sandi aplikasi" khusus |
| Terkirim tetapi masuk spam | Alamat pengirim tidak sesuai dengan server yang mengirim. Periksa SPF dan DKIM domain Anda |
| Pengaturan sudah diubah tetapi tidak berpengaruh | Cache konfigurasi belum dihapus |
| Tautan di email menunjuk alamat yang salah | Atur `'user' => ['alamat_website' => 'https://contoh.com']` |

Rujukan lengkap: [README adems/dapur-email](https://github.com/AdeMS/dapur-email#readme).
