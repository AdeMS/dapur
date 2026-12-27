# Halaman pertama

Di langkah ini Anda membuat modul bernama `Home` yang menampilkan halaman home sendiri, menggantikan halaman bawaan Dapur.

Ini juga perkenalan dengan cara Mezzio bekerja: sebuah alamat dihubungkan ke sebuah **handler**, handler menampilkan sebuah **templat**, dan keduanya dibungkus dalam sebuah **modul**.

## Yang akan dibuat

```
module/
├── App/                        modul bawaan Dapur
└── Home/                       modul baru Anda
    ├── src/
    │   ├── ConfigProvider.php
    │   └── Handler/
    │       ├── HomePageHandler.php
    │       └── HomePageHandlerFactory.php
    └── templates/
        └── home/
            └── home-page.phtml
```

## 1. Handler

Handler menerima permintaan dan mengembalikan jawaban. Di sini jawabannya adalah templat `home::home-page` yang ditampilkan di dalam layout Dapur.

Buat `module/Home/src/Handler/HomePageHandler.php`:

```php
<?php

declare(strict_types=1);

namespace Home\Handler;

use Laminas\Diactoros\Response\HtmlResponse;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class HomePageHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly TemplateRendererInterface $template
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new HtmlResponse($this->template->render('home::home-page', [
            'layout' => 'layout::default',
        ]));
    }
}
```

Handler ini tidak membuat sendiri alat penampil templatnya. Ia memintanya lewat konstruktor. Cara ini disebut *dependency injection*, dan membuat kode mudah diuji serta diganti bagiannya.

## 2. Factory

Karena handler butuh sesuatu di konstruktornya, harus ada yang menyiapkannya. Itulah tugas factory: mengambil yang dibutuhkan dari *container* (tempat semua layanan aplikasi terdaftar) lalu membuat handlernya.

Buat `module/Home/src/Handler/HomePageHandlerFactory.php`:

```php
<?php

declare(strict_types=1);

namespace Home\Handler;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

final class HomePageHandlerFactory
{
    public function __invoke(ContainerInterface $container): HomePageHandler
    {
        return new HomePageHandler($container->get(TemplateRendererInterface::class));
    }
}
```

Penjelasan lengkapnya ada di [dokumentasi container Mezzio](https://docs.mezzio.dev/mezzio/v3/features/container/intro/).

## 3. Templat

Buat `module/Home/templates/home/home-page.phtml`:

```php
<?php
$this->headTitle('Beranda');
?>
<div class="container">
    <div class="jumbotron">
        <h1>Halo, ini halaman home saya!</h1>
        <p class="lead">Mulai buat website Anda di sini.</p>
    </div>
</div>
```

Templat hanya berisi bagian tengah halaman. Navbar, catatan kaki, dan pemilih tema datang dari layout. Kelas seperti `container` dan `lead` berasal dari [Bootstrap](https://getbootstrap.com/docs/5.3/).

## 4. ConfigProvider

ConfigProvider memberi tahu Dapur apa yang dibawa modul ini: factory untuk handlernya, dan letak templatnya.

Buat `module/Home/src/ConfigProvider.php`:

```php
<?php

declare(strict_types=1);

namespace Home;

final class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    Handler\HomePageHandler::class => Handler\HomePageHandlerFactory::class,
                ],
            ],
            'templates' => [
                'paths' => [
                    'home' => [__DIR__ . '/../templates/home'],
                ],
            ],
        ];
    }
}
```

Kunci `'home'` di `paths` adalah awalan nama templat. Karena itu handler tadi menyebut templatnya `home::home-page`.

## 5. Mengenalkan modul ke Composer

PHP perlu tahu di mana kelas berawalan `Home\` berada. Buka `composer.json` dan tambahkan satu baris di bagian `autoload`:

```json
"autoload": {
    "psr-4": {
        "App\\": "module/App/src/",
        "Home\\": "module/Home/src/"
    }
},
```

Lalu jalankan:

```bash
composer dump-autoload
```

## 6. Mengaktifkan modul

Buat berkas `config/modul.local.php` (atau tambahkan barisnya bila berkas itu sudah ada):

```php
<?php

// Modul tambahan yang aktif di Dapur ini, satu ConfigProvider per baris.
return [
    Home\ConfigProvider::class,
];
```

## 7. Rute

Terakhir, hubungkan alamat `/` ke handler. Buka `config/routes.php` dan isi fungsinya:

```php
return function (Application $app, MiddlewareFactory $factory, ContainerInterface $container): void {
    $app->get('/', Home\Handler\HomePageHandler::class, 'home');
};
```

Nama rute `home` penting: begitu ada rute bernama itu, halaman bawaan Dapur tidak tampil lagi.

## 8. Hapus cache, lalu lihat

```bash
php dapur clear-config-cache
composer serve
```

Buka <http://localhost:8080/>. Halaman buatan Anda sudah tampil.

## Menambah halaman lain

Polanya selalu sama. Untuk halaman `/tentang`:

1. Buat handler dan factory baru di modul yang sama.
2. Buat templatnya.
3. Daftarkan factory-nya di ConfigProvider.
4. Tambahkan rutenya: `$app->get('/tentang', Home\Handler\TentangHandler::class, 'tentang');`
5. Hapus cache konfigurasi.

Supaya halaman itu muncul di navbar, tambahkan dari templat mana pun yang selalu dimuat, atau langsung di layout:

```php
<?php $this->placeholder('menu')->captureStart() ?>
    <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
<?php $this->placeholder('menu')->captureEnd() ?>
```

> [!TIP]
> Bila halaman tidak berubah sesudah Anda menyunting ConfigProvider atau berkas di `config/`, hampir pasti cache konfigurasi belum dihapus. Perubahan pada templat dan handler langsung terlihat tanpa menghapus cache.

Lanjut ke [Database](database.md).
