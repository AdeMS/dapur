# AI

Modul AI menambahkan halaman **Tanya AI**: pemakai bertanya dengan kalimat biasa, lalu mesin AI menjawab berdasarkan data yang boleh dilihat pemakai itu.

Paket: [adems/dapur-ai](https://github.com/AdeMS/dapur-ai)

## Empat hal yang perlu diketahui dulu

- **Mati secara bawaan.** Sampai Anda menyalakannya, tidak ada data yang dikirim ke mesin AI mana pun.
- **AI hanya membaca.** Ia tidak bisa mengubah data. Yang menjalankan pencarian data adalah Dapur sendiri, dengan izin pemakai yang sedang bertanya.
- **Isi pertanyaan dan jawaban tidak disimpan.** Yang dicatat hanya siapa bertanya, kapan, alat apa yang dipakai, dan berapa besar pemakaiannya.
- **Mesinnya bisa diganti** tanpa mengubah modul lain.

## Memasang

```bash
# sesudah menulis "adems/dapur-ai": "^1.1" di composer.local.json
composer update
php dapur modul aktifkan ai
php dapur pasang
```

Aktifkan sesudah [Dashboard](dashboard.md). Menu **Tanya AI** muncul di kelompok Alat, tetapi halamannya masih memberi tahu bahwa AI belum tersedia.

## Menyalakan

Salin `config/autoload/ai.local.php.dist` menjadi `ai.local.php`, batasi izin berkasnya, lalu pilih caranya.

| Cara | Yang terjadi | Untuk |
|---|---|---|
| `mati` | Tidak ada yang dikirim | Bawaan |
| `tiruan` | Tidak menghubungi siapa pun. Menjalankan alat lalu menampilkan hasilnya apa adanya | Mencoba tanpa biaya |
| `layanan` | Pertanyaan dikirim ke layanan AI lewat internet | Dipakai sungguhan |

### Mencoba dulu dengan `tiruan`

```php
return ['ai' => ['cara' => 'tiruan']];
```

Halaman memberi peringatan bahwa jawabannya bukan dari AI. Cara ini berguna untuk memastikan izin, alat, dan batas pemakaian berjalan sebelum ada biaya.

### Memakai layanan AI

Tambahkan pustaka penyedianya ke `composer.local.json`, lalu `composer update`:

```json
"anthropic-ai/sdk": "^1.19",
"guzzlehttp/guzzle": "^7.9"
```

```php
return [
    'ai' => [
        'cara'    => 'layanan',
        'layanan' => [
            'penyedia' => 'claude',
            'kunci'    => '...',
        ],
    ],
];
```

Lalu uji sambungannya:

```bash
php dapur clear-config-cache
vendor/bin/dapur-ai uji
```

> [!WARNING]
> Dengan cara `layanan`, pertanyaan pemakai dan data yang dibutuhkan untuk menjawabnya dikirim ke penyedia di luar server Anda. Pastikan pemilik data mengizinkannya. Pemakaian dibayar menurut banyaknya, jadi pasang batas belanja di akun penyedia.

Pilihan model dan kedalaman berpikirnya dijelaskan di berkas contoh pengaturan.

## Membatasi pemakaian

```php
'batas' => [
    'per_hari'    => 50,    // pertanyaan per user dalam 24 jam; 0 = tidak dibatasi
    'langkah'     => 8,     // berapa kali mesin boleh mencari data untuk satu pertanyaan
    'batas_waktu' => 120,   // detik
    'pertanyaan'  => 2000,  // panjang pertanyaan, dalam huruf
],
```

Untuk mematikan AI di satu website saja, tulis `'ai' => ['aktif' => false]` di `config/autoload/` website itu.

## Perintah

```bash
vendor/bin/dapur-ai info   # pengaturan (tanpa kunci), alat yang tersedia, pemakaian 30 hari
vendor/bin/dapur-ai uji    # mencoba menghubungi mesin
```

## Untuk pemakai

Buka **Tanya AI**, tulis pertanyaan tentang data di website itu, lalu kirim. Jawaban disusun dari data yang memang boleh Anda lihat; AI tidak bisa menjangkau data di luar hak Anda.

AI bisa keliru. Untuk angka dan keputusan penting, cocokkan jawabannya dengan halaman aslinya.

## Untuk pembuat modul

Modul menyediakan **alat**: fungsi hanya-baca yang boleh dipanggil mesin, misalnya "cari barang" atau "hitung per jenis". Alat didaftarkan lewat `'ai' => ['alat' => [...]]`, dan Dapur menjalankannya dengan izin pemakai. Modul lain cukup bertanya apakah AI aktif; bila tidak, fiturnya tidak ditampilkan.

Rinciannya ada di [README adems/dapur-ai](https://github.com/AdeMS/dapur-ai#readme).

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| "AI belum tersedia" | `cara` masih `mati`, atau cache konfigurasi belum dihapus |
| `uji` gagal | Kunci salah, pustaka penyedia belum dipasang, atau server tidak bisa menjangkau internet |
| "Batas pemakaian hari ini tercapai" | Naikkan `per_hari`, atau tunggu sampai besok |
| Jawaban "tidak menemukan data" | Belum ada modul yang menyediakan alat untuk pertanyaan itu, atau pemakai tidak punya izinnya |
