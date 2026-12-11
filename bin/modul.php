<?php

/**
 * Perintah modul dan contoh pengaturan (lihat App\Modul\PerintahModul):
 *
 *   php dapur modul daftar | aktifkan <modul> | nonaktifkan <modul>   [--website=<domain>]
 *   php dapur contoh [--website=<domain> | --semua] [--periksa]
 *
 * "composer contoh" menjalankan "php bin/modul.php contoh --semua --lunak" sesudah install dan update, supaya contoh
 * pengaturan (*.dist) setiap modul selalu ada di config/autoload dan mengikuti versi paketnya.
 */

declare(strict_types=1);

use App\Modul\PerintahModul;

chdir(dirname(__DIR__));

require_once 'vendor/autoload.php';

$argumen = array_values(array_slice($argv, 1));
// Lewat "php dapur", $argv[1] sudah berisi "modul" atau "contoh"; dipanggil langsung, sama saja.
exit((new PerintahModul(getcwd()))->jalankan($argumen));
