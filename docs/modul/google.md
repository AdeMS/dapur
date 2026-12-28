# Google

Modul Google menghubungkan akun Google milik user dengan modul lain, misalnya untuk mengirim jadwal ke Google Calendar. Ia tidak punya menu sendiri; modul pemakainya yang menampilkan tombol **Hubungkan Google**.

Paket: [adems/dapur-google](https://github.com/AdeMS/dapur-google)

## Yang dikerjakan modul ini

- Menjalankan proses izin Google (OAuth 2.0) saat user menekan Hubungkan.
- Menyimpan kunci akses Google dalam keadaan **terenkripsi**. Salinan database saja tidak cukup untuk memakai akun Google user.
- Memperbarui kunci akses sendiri, dan menandai sambungan yang diputus user dari sisi Google.
- Menyediakan cara sederhana untuk menulis ke Google Calendar dengan izin paling sempit: aplikasi hanya bisa mengelola kalender yang dibuatnya sendiri, dan tidak bisa melihat kalender lain milik user.

## Untuk pemakai

Di halaman modul yang memakainya, tekan **Hubungkan Google**, pilih akun, dan setujui izin yang diminta. Sesudah itu halaman menampilkan akun yang terhubung.

Anda bisa memutusnya kapan saja dari halaman yang sama, atau dari [pengaturan akun Google](https://myaccount.google.com/permissions).

## Untuk pengelola server

### 1. Menyiapkan Google Cloud

Di [Google Cloud Console](https://console.cloud.google.com/):

1. Pilih atau buat proyek, lalu aktifkan API yang dipakai, misalnya **Google Calendar API**.
2. Di **Branding**, isi nama aplikasi, email dukungan, alamat beranda, alamat kebijakan privasi, dan domain website Anda.
3. Di **Data Access**, tambahkan izin yang diminta modul pemakai.
4. Di **Clients**, buat *client* berjenis **Web application**. Isi *Authorized redirect URIs* dengan alamat dashboard website ditambah `/google/kembali`, misalnya `https://contoh.com/dashboard/google/kembali`.

> [!NOTE]
> Selama aplikasi berstatus *Testing* di Google, hanya akun yang didaftarkan sebagai penguji yang bisa menghubungkan, dan sambungannya kedaluwarsa sekitar seminggu. Untuk dipakai umum, terbitkan aplikasinya (*Publish app*).

### 2. Mengisi pengaturan

Salin `config/autoload/google.local.php.dist` menjadi `google.local.php`, lalu isi:

```php
return [
    'google' => [
        'client_id'     => '....apps.googleusercontent.com',
        'client_secret' => '...',
        'kunci'         => '...',
    ],
];
```

`kunci` adalah 32 byte acak untuk mengenkripsi data di database. Buat dengan:

```bash
php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
```

Batasi izin berkasnya seperti berkas pengaturan database, lalu:

```bash
php dapur pasang
php dapur clear-config-cache
```

> [!WARNING]
> Simpan cadangan `kunci` di tempat aman. Bila hilang atau diganti, semua user harus menghubungkan Google lagi.

### 3. Memeriksa

`php dapur periksa` memeriksa apakah ketiga isian sudah ada dan sah. Rahasianya tidak pernah ditampilkan.

## Untuk pembuat modul

Modul pemakai mendaftarkan **keperluan**: izin apa yang diminta, dan ke mana pesan disampaikan sesudah user kembali dari Google. Sesudah itu modul cukup meminta sambungan milik user dan memakainya. Bentuk lengkapnya ada di [README adems/dapur-google](https://github.com/AdeMS/dapur-google#memakai-di-modul-lain).

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| Google menolak dengan `redirect_uri_mismatch` | Alamat di *Authorized redirect URIs* tidak sama persis dengan alamat website |
| "Google belum diatur di server" | `google.local.php` belum diisi, atau cache konfigurasi belum dihapus |
| Sambungan putus sendiri tiap minggu | Aplikasi di Google masih berstatus *Testing* |
| Hanya akun tertentu yang bisa menghubungkan | Sama: selama *Testing*, hanya akun penguji yang diizinkan |
