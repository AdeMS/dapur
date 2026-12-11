<?php

/**
 * Mencoba memuat konfigurasi, pipeline, dan rute Dapur tanpa melayani permintaan. Dipakai "php dapur modul" sesudah
 * daftar modul diubah: bila berkas ini gagal (kode keluar bukan 0), perubahan itu dibatalkan.
 *
 *   php bin/modul-uji.php [--website=<domain>]
 *
 * Cache konfigurasi yang dipakai proses ini berkas sementara, jadi cache website yang sedang berjalan tidak tersentuh
 * dan tidak ada berkas cache yang dibuat atas nama akun yang menjalankan perintah.
 */

declare(strict_types=1);

chdir(dirname(__DIR__));

$cache = sys_get_temp_dir() . '/dapur-modul-uji-' . bin2hex(random_bytes(6)) . '.php';
define('DAPUR_CONFIG_CACHE_PATH', $cache);
register_shutdown_function(static function () use ($cache): void {
    if (is_file($cache)) {
        @unlink($cache);
    }
});

require 'vendor/autoload.php';

try {
    $container = require 'config/container.php';
    $app       = $container->get(\Mezzio\Application::class);
    $factory   = $container->get(\Mezzio\MiddlewareFactory::class);
    (require 'config/pipeline.php')($app, $factory, $container);
    (require 'config/routes.php')($app, $factory, $container);
} catch (Throwable $e) {
    // Pesan paling dalam biasanya penyebab sebenarnya (mis. layanan yang tidak ditemukan).
    $pesan = [];
    for ($g = $e; $g !== null; $g = $g->getPrevious()) {
        $pesan[] = $g->getMessage();
    }
    fwrite(STDERR, implode(' <- ', array_unique(array_reverse($pesan))) . PHP_EOL);
    exit(1);
}

echo 'Konfigurasi, pipeline, dan rute bisa dimuat.' . PHP_EOL;
