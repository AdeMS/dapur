# Kait ke modul lain

*Kait* adalah tempat yang disediakan sebuah modul supaya modul lain bisa menambahkan sesuatu tanpa mengubah kodenya. Hampir semuanya didaftarkan lewat `ConfigProvider`.

| Ingin | Kait | Disediakan |
|---|---|---|
| Menaruh ringkasan di beranda | Kartu beranda | Dashboard |
| Memberi tahu sesuatu yang perlu ditindak | Pemberitahuan, notifikasi | Dashboard |
| Membagi hak di dalam organisasi | Izin dan peran | Organisasi |
| Ikut diperiksa `php dapur periksa` | Pemeriksaan | Database |
| Mengirim email | Pengirim email | Email |
| Ikut pindah saat dua akun digabung | Pemindah akun | User |
| Menjawab pertanyaan lewat AI | Alat | AI |

Tiap bagian di bawah menunjukkan bentuk paling sederhana. Rinciannya ada di README modul yang menyediakan kait itu.

## Kartu beranda

Kartu adalah ringkasan kecil di beranda dashboard. Tiap pemakai memilih sendiri kartu mana yang tampil.

```php
'dashboard' => [
    'kartu' => [
        [
            'nama'   => 'toko.stok',
            'judul'  => 'Stok menipis',
            'kelas'  => Kartu\KartuStok::class,
            'lebar'  => 'setengah',
            'ikon'   => 'box-seam',
        ],
    ],
],
```

```php
final class KartuStok implements AdeMS\Dapur\Dashboard\Beranda\KartuBeranda
{
    public function isi(ServerRequestInterface $request): ?array
    {
        $barang = $this->toko->stokMenipis();

        return $barang === [] ? null : ['template' => 'toko::kartu/stok', 'data' => ['barang' => $barang]];
    }
}
```

Mengembalikan `null` berarti kartu tidak tampil. Kartu yang gagal hanya menampilkan pesan kecil; beranda tetap tampil.

## Pemberitahuan dan notifikasi

Keduanya memberi tahu pemakai, dengan sifat berbeda:

| | Pemberitahuan | Notifikasi |
|---|---|---|
| Tampil di | Atas beranda | Lonceng, di semua halaman |
| Untuk | Keadaan yang perlu segera dibereskan | Kejadian dan tugas |
| Hilang | Saat keadaannya beres | Saat dibaca atau ditangani |
| Didaftarkan di | `'dashboard' => ['pemberitahuan' => ...]` | `'dashboard' => ['notifikasi' => ...]` |

Nama sumber notifikasi **wajib** berpola `modul.nama`, memakai titik. Nama tanpa titik dilewati tanpa pesan kesalahan di layar.

Pilih dengan hemat. Lonceng yang terlalu ramai berhenti dibaca.

## Izin dan peran organisasi

Bila website memakai modul Organisasi, modul Anda bisa membagi hak lebih halus daripada admin dan anggota.

```php
'organisasi' => [
    'izin' => [
        'toko.barang.lihat' => ['label' => 'Lihat barang', 'keterangan' => 'Melihat daftar barang'],
        'toko.barang.ubah'  => ['label' => 'Ubah barang', 'keterangan' => 'Menambah dan mengubah barang',
                                'butuh' => ['toko.barang.lihat']],
    ],
    'peran' => [
        'toko.pengelola' => [
            'label' => 'Pengelola toko',
            'modul' => 'Toko',
            'izin'  => ['toko.barang.lihat', 'toko.barang.ubah'],
        ],
    ],
],
```

Lalu bertanya sebelum menampilkan atau mengubah data:

```php
$izin = $container->get(AdeMS\Dapur\Organisasi\Izin::class);

if (! $izin->boleh($user->id, $organisasi, 'toko.barang.ubah')) {
    return new Laminas\Diactoros\Response\EmptyResponse(403);
}
```

Satu panggilan itu sudah memperhitungkan keanggotaan yang ditangguhkan atau berakhir. Halaman bisa dijaga dengan kunci `'izin'` pada pendaftarannya, sehingga menunya ikut tersembunyi.

Beri nama izin menurut **tindakan**, bukan jabatan. "Ubah barang" bisa dirangkai menjadi peran apa pun; "Kepala gudang" tidak.

## Pemeriksaan server

Bila modul Anda butuh sesuatu dari server, misalnya folder yang bisa ditulis atau pengaturan wajib, ikutlah di `php dapur periksa`. Pengelola menemukan masalahnya sebelum pemakai.

```php
'dapur' => ['periksa' => [PemeriksaanToko::class]],
```

```php
use AdeMS\Dapur\Database\Periksa\{FolderData, Hasil, KonteksPeriksa, Pemeriksaan};

final class PemeriksaanToko implements Pemeriksaan
{
    public function periksa(KonteksPeriksa $k): iterable
    {
        yield FolderData::periksa($k, 'Toko', $k->folderData . '/upload', wajib: false, guna: 'foto barang');

        if (($k->config['toko']['nama'] ?? '') === '') {
            yield Hasil::peringatan('Toko', 'Nama toko belum diatur.', "'toko' => ['nama' => ...] di toko.local.php");
        }
    }
}
```

Dua aturan: pemeriksaan **tidak boleh mengubah apa pun**, dan tiap temuan menyertakan cara memperbaikinya.

## Email

```php
$pengirim = $container->get(AdeMS\Dapur\Email\PengirimEmail::class);

if ($pengirim->aktif()) {
    $pesan = $container->get(AdeMS\Dapur\Email\SuratTemplat::class)->buat(
        'toko::pesanan-baru',
        ['nomor' => 'P-0012'],
        'budi@contoh.com',
        'Pesanan baru P-0012',
    );
    $pengirim->kirim($pesan);
}
```

Tiap email butuh dua templat: versi HTML dan versi teks (`...-teks`). Selalu periksa `aktif()` dan sediakan jalan lain, karena tidak semua pemasangan mengatur email.

## Penggabungan akun

Pemakai bisa menyatukan dua akunnya. Akun kedua lalu dihapus, dan **semua baris yang menunjuknya ikut terhapus**. Karena itu modul yang menyimpan data milik akun menyediakan *pemindah*.

Didaftarkan di `composer.json`, bukan di `ConfigProvider`, karena akun berlaku di semua website sedangkan modul bisa saja hanya aktif di salah satunya:

```json
"extra": { "dapur": { "gabung": ["Toko\\PemindahToko"] } }
```

```php
final class PemindahToko implements AdeMS\Dapur\User\Gabung\PemindahAkun
{
    public function nama(): string { return 'Toko'; }
    public function tabel(): array { return ['toko_keranjang']; }
    public function alasanDitolak(KonteksGabung $k): ?string { return null; }
    public function ringkasan(KonteksGabung $k): array { return []; }
    public function pindah(KonteksGabung $k): void { $k->ganti('toko_keranjang', 'user_id'); }
}
```

Yang perlu diingat:

- kolom "dibuat oleh" berjenis `ON DELETE SET NULL` dipindah otomatis, tanpa pemindah;
- bila masih ada data akun kedua di tabel yang tidak punya pemindah, penggabungan **ditolak**. Lebih baik ditolak daripada data hilang diam-diam;
- daftar tabelnya dibaca dari foreign key di database. Inilah alasan kolom yang menunjuk akun wajib diberi foreign key.

## Kait lain

| Kait | Kegunaan | Rujukan |
|---|---|---|
| Kepala menu samping | Menampilkan konteks kerja, seperti organisasi yang sedang dipakai | [Dashboard](https://github.com/AdeMS/dapur-dashboard#kepala-menu-samping) |
| Sambungan Google | Memakai akun Google milik pemakai | [Google](https://github.com/AdeMS/dapur-google#memakai-di-modul-lain) |
| Alat AI | Fungsi hanya-baca yang boleh dipanggil mesin, dengan izin pemakai | [AI](https://github.com/AdeMS/dapur-ai#readme) |
| Kurs dan tempat | Mengubah mata uang, mencari alamat | [Dunia](../../modul/dunia.md) |
| Saran merchant dan produk | Memakai data Pasar di form sendiri | [Pasar](https://github.com/AdeMS/pasar#readme) |
| Login di luar dashboard | Halaman berlogin dengan kerangka sendiri | [User](https://github.com/AdeMS/dapur-user#memakai-login-di-modul-lain) |

## Membuat kait sendiri

Bila modul Anda ingin diperluas modul lain, pola yang sama bisa ditiru:

1. Tentukan satu kunci di konfigurasi, misalnya `'toko' => ['pembayaran' => [...]]`.
2. Tulis sebuah *interface* untuk kelas yang didaftarkan.
3. Baca daftarnya dari konfigurasi gabungan, ambil tiap kelas dari container, dan panggil.
4. Bila satu sumber gagal, lewati dan catat. Jangan biarkan satu modul yang rusak menjatuhkan seluruh halaman.

Selanjutnya: [Kebiasaan yang dijaga](kebiasaan.md).
