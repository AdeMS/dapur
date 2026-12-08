<?php

declare(strict_types=1);

namespace App\View\Helper;

use App\Format\FormatJam;
use DateTimeZone;
use Psr\Container\ContainerInterface;
use Throwable;

final class TanggalFactory
{
    public function __invoke(ContainerInterface $container): Tanggal
    {
        $config = $container->has('config') ? $container->get('config') : [];
        $zona   = $config['format']['zona_waktu'] ?? $config['user']['zona_waktu'] ?? null;

        try {
            $zona = new DateTimeZone(is_string($zona) && $zona !== '' ? $zona : date_default_timezone_get());
        } catch (Throwable) {
            // Nama zona waktu yang salah tidak boleh membuat halaman gagal; tampilkan dengan zona bawaan PHP.
            error_log("Dapur: zona waktu '{$zona}' tidak dikenal, dipakai " . date_default_timezone_get() . '.');
            $zona = new DateTimeZone(date_default_timezone_get());
        }

        return new Tanggal($zona, $container->has(FormatJam::class) ? $container->get(FormatJam::class) : new FormatJam());
    }
}
