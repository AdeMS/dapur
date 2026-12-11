<?php

declare(strict_types=1);

namespace App\Modul;

/**
 * Satu modul Dapur yang terpasang lewat Composer: paket yang punya ConfigProvider.
 */
final class PaketModul
{
    /**
     * @param string $paket nama paket Composer, mis. adems/dapur-email
     * @param string $nama nama pendek untuk perintah, mis. email
     * @param string $kelas ConfigProvider utama, mis. AdeMS\Dapur\Email\ConfigProvider
     * @param array<string, string> $varian ConfigProvider lain di paket itu: nama kelas pendek => nama kelas lengkap
     * @param string $folder folder paket
     * @param list<string> $contoh berkas contoh pengaturan (*.dist) di folder config paket, dengan jalur lengkap
     * @param list<string> $butuh nama paket yang dibutuhkan (require di composer.json paket)
     */
    public function __construct(
        public readonly string $paket,
        public readonly string $nama,
        public readonly string $kelas,
        public readonly array $varian,
        public readonly string $folder,
        public readonly array $contoh,
        public readonly array $butuh,
    ) {
    }

    /** @return list<string> semua ConfigProvider paket ini */
    public function semuaKelas(): array
    {
        return [$this->kelas, ...array_values($this->varian)];
    }
}
