# Halaman di dashboard

Modul tidak membuat rute, menu, atau pemeriksaan login sendiri. Ia cukup **menyatakan** halamannya, dan modul Dashboard yang memasangnya.

## Mendaftarkan halaman

Di `ConfigProvider`:

```php
'dashboard' => [
    'halaman' => [
        [
            'rute'    => 'toko.barang',
            'jalur'   => '/barang',
            'handler' => Handler\BarangHandler::class,
            'metode'  => ['GET', 'POST'],
            'menu'    => ['label' => 'Barang', 'ikon' => 'box-seam', 'kelompok' => 'Toko'],
        ],
        [
            'rute'    => 'toko.barang_detail',
            'jalur'   => '/barang/{kode:[0-9A-Za-z]{22}}',
            'handler' => Handler\BarangDetailHandler::class,
        ],
    ],
],
```

Dengan itu halaman Anda:

- **wajib login**. Pengunjung yang belum masuk dialihkan ke halaman masuk, lalu dikembalikan ke halaman yang dituju;
- tampil **di dalam kerangka dashboard**: menu samping, lonceng, dan lingkaran akun;
- muncul **di menu**, bila diberi kunci `menu`.

| Kunci | Arti |
|---|---|
| `rute` | Nama unik, berawalan nama modul |
| `jalur` | Alamat, relatif terhadap alamat dashboard. Boleh berparameter, seperti `{kode:...}` |
| `handler` | Nama layanan di container |
| `metode` | Bawaannya `['GET']`. Tambahkan `'POST'` bila halaman menerima form |
| `menu` | `label`, `ikon` ([Bootstrap Icons](https://icons.getbootstrap.com/)), `kelompok`, `urutan`, dan `induk` untuk sub-menu |
| `peran` | Membatasi ke `'admin'`, atau peran tertentu |
| `izin` | Membatasi ke pemilik izin organisasi tertentu |
| `publik` | `true` = bisa dibuka tanpa login. Handler memeriksa haknya sendiri |

Jalur kosong (`''`) menjadikan halaman itu **beranda** dashboard. Hanya satu halaman yang boleh begitu. Rincian tiap kunci ada di [README dashboard](https://github.com/AdeMS/dapur-dashboard#menambahkan-halaman-dari-modul-lain).

## Handler

*Handler* adalah kelas yang menerima permintaan dan mengembalikan jawaban. Ini bentuk standar [PSR-15](https://www.php-fig.org/psr/psr-15/), sama seperti di Mezzio mana pun.

```php
namespace Toko\Handler;

use AdeMS\Dapur\User\PenyajiHalaman;
use AdeMS\Dapur\User\User;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Toko\KelolaToko;

final class BarangHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly KelolaToko $toko,
        private readonly PenyajiHalaman $penyaji,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $user = $request->getAttribute(User::class);   // orang yang sedang masuk

        return $this->penyaji->halaman('toko::barang', $request, [
            'barang' => $this->toko->daftar(),
        ]);
    }
}
```

Dua hal yang membedakannya dari handler Mezzio biasa:

- **`PenyajiHalaman`** menggantikan `TemplateRendererInterface`. Ia merender templat Anda lalu membungkusnya dengan kerangka dashboard. Modul Anda hanya mengenal *interface* itu, bukan kelas dashboard.
- **Orang yang sedang masuk** sudah tersedia di permintaan, sebagai atribut `User::class`.

Factory-nya:

```php
final class BarangHandlerFactory
{
    public function __invoke(ContainerInterface $c): BarangHandler
    {
        return new BarangHandler($c->get(KelolaToko::class), $c->get(PenyajiHalaman::class));
    }
}
```

## Templat

```php
<?php $this->headTitle('Barang') ?>

<div class="card">
    <div class="card-header">Barang</div>
    <ul class="list-group list-group-flush">
        <?php foreach ($this->barang as $b) : ?>
            <li class="list-group-item"><?= $this->escapeHtml($b['nama']) ?></li>
        <?php endforeach ?>
    </ul>
</div>
```

- `headTitle()` mengisi judul tab browser, menjadi "Judul Website - Barang".
- Tampilan memakai [Bootstrap 5](https://getbootstrap.com/docs/5.3/), yang sudah dimuat layout.
- **Selalu** lewatkan teks dari database atau pemakai lewat `escapeHtml()`. Tanpa itu, nama barang berisi `<script>` akan dijalankan browser orang lain (serangan XSS).

## Form

Tiap form `POST` harus membawa token. Token ini membuktikan form dikirim dari halaman Anda sendiri, bukan dari website lain yang menumpang login pemakai (serangan CSRF).

Di templat, `fieldCsrf` dan `tokenCsrf` sudah tersedia:

```php
<form method="post">
    <input type="hidden" name="<?= $this->escapeHtmlAttr($this->fieldCsrf) ?>"
           value="<?= $this->escapeHtmlAttr($this->tokenCsrf) ?>">
    <input class="form-control" name="nama" required>
    <button class="btn btn-success">Simpan</button>
</form>
```

Di handler, periksa sebelum mengerjakan apa pun:

```php
use AdeMS\Dapur\User\Sesi;
use AdeMS\Dapur\User\TokenCsrf;
use Laminas\Diactoros\Response\RedirectResponse;

if ($request->getMethod() === 'POST') {
    $isi  = (array) $request->getParsedBody();
    $sesi = $request->getAttribute(Sesi::class);

    if (! (new TokenCsrf($sesi))->sah($isi[TokenCsrf::FIELD] ?? null)) {
        return new RedirectResponse((string) $request->getUri()->getPath());
    }

    $this->toko->tambah((string) ($isi['nama'] ?? ''), $user->id);

    return new RedirectResponse((string) $request->getUri()->getPath());
}
```

Sesudah menyimpan, **alihkan** ke halaman `GET`, jangan langsung menampilkan halaman. Dengan pola ini, yang disebut *Post/Redirect/Get*, menekan tombol muat ulang tidak mengirim form dua kali.

## Hak

Ada tiga tingkat pemeriksaan, dari yang paling kasar:

1. **Login**: otomatis untuk semua halaman dashboard.
2. **`peran` atau `izin` pada halaman**: menyembunyikan menu dan menjawab 403 bagi yang tidak berhak.
3. **Di dalam handler**: untuk aturan yang bergantung pada datanya, misalnya "hanya pembuat barang yang boleh mengubahnya".

Tingkat kedua hanya menjaga pintu halaman. Handler yang mengubah data tetap wajib memeriksa haknya sendiri, karena satu halaman sering melayani beberapa tindakan dengan hak berbeda.

Peran orang yang sedang masuk:

```php
use AdeMS\Dapur\User\DaftarUser;
use AdeMS\Dapur\User\Middleware\WajibMasukMiddleware;

$peran = $request->getAttribute(WajibMasukMiddleware::ATRIBUT_PERAN);
$admin = DaftarUser::peranAdmin($peran);   // true untuk Admin Super dan Admin Website
```

Untuk hak yang lebih halus, pakai izin organisasi. Lihat [Kait ke modul lain](kait.md).

## Kode, bukan nomor

Perhatikan jalur detail di atas memakai `{kode}` 22 karakter, bukan nomor urut. Nomor urut di alamat membocorkan jumlah data dan mengundang orang mencoba nomor sebelah. Simpan kode acak di tiap baris yang punya halaman sendiri, dan tetap periksa hak walau kodenya sulit ditebak.

Selanjutnya: [Menyimpan data](data.md).
