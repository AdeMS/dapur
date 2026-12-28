# Panduan

Modul Panduan menampilkan satu folder berisi berkas Markdown sebagai halaman website, lengkap dengan menu dan daftar isi. Website yang sedang Anda baca dibuat dengan modul ini.

Paket: [adems/dapur-panduan](https://github.com/AdeMS/dapur-panduan)

## Kapan dipakai

- Menulis dokumentasi atau panduan pemakaian untuk website Anda.
- Membuat website sederhana yang isinya ingin ditulis sebagai teks biasa, tanpa menyunting templat.
- Menyimpan isi di Git, sehingga tiap perubahan punya riwayat dan tetap terbaca di GitHub.

## Memasang

```bash
# sesudah menulis "adems/dapur-panduan": "^1.0" di composer.local.json
composer update
php dapur modul aktifkan panduan
```

Modul ini tidak punya tabel, jadi `php dapur pasang` tidak diperlukan. Halamannya terbuka tanpa login.

Untuk inti yang juga melayani banyak website, aktifkan lapis intinya supaya panduan hanya tampil di alamat inti:

```bash
php dapur modul aktifkan panduan:IntiConfigProvider
```

> [!IMPORTANT]
> Alamat `/` hanya boleh dimiliki satu modul. Bila dashboard utama berada di `/`, pindahkan dulu dengan `'dashboard' => ['alamat_dasar' => '/dashboard']`. Bila bertabrakan, perintah `aktifkan` menolak dan tidak mengubah apa pun.

## Menyusun isi

Bawaannya, isi dibaca dari folder `docs/` di folder Dapur.

```
docs/
├── index.md              beranda website
├── daftar-isi.md         susunan menu
├── panduan/
│   ├── index.md          /panduan
│   └── memulai/
│       ├── index.md      /panduan/memulai
│       └── instalasi.md  /panduan/memulai/instalasi
└── modul/
    └── index.md          /modul
```

Aturannya sedikit:

- Alamat halaman adalah jalur berkasnya tanpa `.md`. Berkas `index.md` mewakili foldernya.
- Judul halaman diambil dari judul pertama di berkas (`# Judul`).
- Hanya folder tingkat pertama yang menjadi bagian website. Namanya huruf kecil, angka, dan tanda hubung.
- Gambar boleh ditaruh di dalam folder-folder itu dan dirujuk dengan jalur relatif.

## Menyusun menu

Menu dibaca dari `daftar-isi.md`, sebuah daftar bersarang berisi tautan:

```markdown
- [Panduan](panduan/index.md)
  - [Memulai](panduan/memulai/index.md)
    - [Instalasi](panduan/memulai/instalasi.md)
- [Modul](modul/index.md)
```

- Butir tingkat pertama menjadi menu di bagian atas.
- Isi bagian yang sedang dibuka menjadi menu samping.
- Urutannya menentukan tombol halaman sebelum dan sesudah.

Halaman yang tidak dicantumkan tetap bisa dibuka lewat alamatnya, hanya tidak muncul di menu.

## Menulis halaman

Halaman ditulis dengan Markdown gaya GitHub: judul, daftar, tabel, dan kotak kode.

Tautkan halaman lain dengan jalur berkasnya. Modul mengubahnya sendiri menjadi alamat website, dan tautan yang sama tetap bekerja saat dibaca di GitHub:

```markdown
Lanjut ke [Instalasi](instalasi.md) atau lihat [daftar modul](../../modul/index.md).
```

Kotak keterangan dibuat dari kutipan bertanda:

```markdown
> [!WARNING]
> Cadangkan database sebelum memperbarui.
```

| Tanda | Tampil sebagai |
|---|---|
| `[!NOTE]` | Catatan |
| `[!TIP]` | Saran |
| `[!IMPORTANT]` | Penting |
| `[!WARNING]` | Perhatian |
| `[!CAUTION]` | Awas |

Yang ditambahkan modul di tiap halaman: daftar "Di halaman ini" bila bagiannya tiga atau lebih, tautan pada tiap judul bagian, dan tombol Salin di kotak kode.

Kode HTML yang ditulis di dalam Markdown ditampilkan sebagai teks, tidak dijalankan.

## Pengaturan

```php
// config/autoload/panduan.local.php
return [
    'panduan' => [
        'folder'   => '/path/ke/folder-markdown',
        'beranda'  => true,
        'sumber'   => 'https://github.com/nama/repo/blob/main/docs',
    ],
];
```

| Kunci | Bawaan | Arti |
|---|---|---|
| `folder` | `docs/` di folder Dapur | Tempat berkas Markdown |
| `tembolok` | `data/cache/panduan` | Tempat menyimpan hasil HTML. `false` berarti tidak disimpan |
| `beranda` | `true` | Apakah `index.md` menjadi halaman `/` |
| `layout` | `layout::default` | Tata letak yang membungkus halaman |
| `sumber` | tidak ada | Alamat untuk tautan "sunting halaman ini" |

Halaman disimpan sementara dan dibuat ulang sendiri begitu berkasnya berubah, jadi sesudah menyunting cukup muat ulang halamannya.

## Bila ada masalah

| Gejala | Sebab dan jalan keluar |
|---|---|
| `aktifkan` ditolak: rute `/` bertabrakan | Modul lain sudah memakai `/`. Pindahkan dashboard, atau matikan beranda panduan dengan `'beranda' => false` |
| Halaman baru 404 | Foldernya belum ada saat konfigurasi dimuat, atau namanya tidak sesuai aturan. Hapus cache konfigurasi |
| Halaman tidak muncul di menu | Belum dicantumkan di `daftar-isi.md`, atau jalurnya salah ketik |
| Tautan antar halaman rusak | Jalurnya harus relatif terhadap berkas yang memuat tautan itu, dan berakhiran `.md` |
| Halaman tampil polos tanpa gaya | Modul Aset belum aktif. Halaman tetap terbaca, hanya tanpa tata letak khususnya |

Rujukan lengkap: [README adems/dapur-panduan](https://github.com/AdeMS/dapur-panduan#readme).
