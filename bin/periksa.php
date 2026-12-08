<?php

/**
 * Memeriksa apa yang dibutuhkan agar Dapur dan modulnya berjalan (membutuhkan paket adems/dapur-database 1.2):
 * izin berkas pengaturan dan folder data untuk web server, versi dan ekstensi PHP, koneksi database, tabel yang belum
 * dipasang, dan pemeriksaan milik modul. Hanya membaca; tidak mengubah apa pun.
 *
 *   php dapur periksa                      inti
 *   php dapur periksa --website=<domain>   satu website (dengan paket multi-website)
 *   php dapur periksa --semua              inti dan semua website terdaftar
 *   php dapur periksa --gagal              hanya tampilkan peringatan dan yang gagal
 *
 * Kode keluar: 0 = semua baik, 1 = ada peringatan, 2 = ada yang gagal. Cocok dijalankan sebelum menghapus cache
 * konfigurasi di server: satu berkas pengaturan yang tidak terbaca web server membuat semua halaman gagal.
 */

declare(strict_types=1);

use AdeMS\Dapur\Database\Periksa\PabrikPeriksa;
use AdeMS\Dapur\Database\Periksa\PerintahPeriksa;

chdir(dirname(__DIR__));

require_once 'vendor/autoload.php';

if (! class_exists(PerintahPeriksa::class)) {
    fwrite(STDERR, 'Perintah periksa membutuhkan paket adems/dapur-database 1.2 atau lebih baru. Perbarui lewat composer update.' . PHP_EOL);
    exit(1);
}

$opsi = array_values(array_slice($argv, 2));

// --semua: inti lalu setiap website, masing-masing proses sendiri (konfigurasi tiap website berbeda).
if (in_array('--semua', $opsi, true)) {
    $lain  = array_values(array_filter($opsi, static fn (string $o): bool => $o !== '--semua' && ! str_starts_with($o, '--website=')));
    $hosts = [];
    if (class_exists('AdeMS\Dapur\MultiWebsite\Bootstrap')) {
        $daftar = \AdeMS\Dapur\MultiWebsite\Bootstrap::bacaDaftar(getcwd());
        $hosts  = array_keys(is_array($daftar['website'] ?? null) ? $daftar['website'] : []);
    }
    $kode = 0;
    foreach (array_merge([null], $hosts) as $i => $host) {
        if ($i > 0) {
            echo "\n" . str_repeat('-', 60) . "\n\n";
        }
        $perintah = array_merge([PHP_BINARY, 'dapur', 'periksa'], $host === null ? [] : ['--website=' . $host], $lain);
        // Ke terminal: keluaran anak langsung tampil (dan tetap berwarna). Ke berkas: diteruskan lewat pipa, karena
        // anak yang menulis langsung ke berkas memakai posisinya sendiri dan menimpa keluaran sebelumnya.
        $keTerminal = function_exists('stream_isatty') && @stream_isatty(STDOUT);
        $proses     = proc_open($perintah, [STDIN, $keTerminal ? STDOUT : ['pipe', 'w'], STDERR], $pipa);
        if (! is_resource($proses)) {
            $kode = PerintahPeriksa::KELUAR_GAGAL;
            continue;
        }
        if (! $keTerminal) {
            echo stream_get_contents($pipa[1]); // lewat echo, sama dengan pemisah di atas
            fclose($pipa[1]);
        }
        $kode = max($kode, proc_close($proses));
    }
    exit($kode);
}

// Website aktif (dari --website=<domain>) ditentukan paket multi-website saat autoload.
$website = class_exists('AdeMS\Dapur\MultiWebsite\Website') ? \AdeMS\Dapur\MultiWebsite\Website::aktif() : null;

$konteks = PabrikPeriksa::konteks(
    getcwd(),
    $website?->host,
    $website?->folderConfig,
    $website?->folderData,
    static fn () => require 'config/container.php',
);

exit((new PerintahPeriksa())->jalankan($konteks, $opsi));
