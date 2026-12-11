<?php

declare(strict_types=1);

namespace App\Modul;

/**
 * Modul yang terpasang lewat Composer, dibaca dari vendor/composer/installed.json.
 *
 * Yang dianggap modul: paket yang punya ConfigProvider.php di folder kodenya (akar PSR-4), kecuali komponen kerangka
 * (Laminas, Mezzio) yang diatur di config/config.php. Paket tidak perlu mendaftarkan apa pun.
 *
 * Nama pendek modul = nama paket tanpa nama vendor dan tanpa awalan "dapur-": adems/dapur-email menjadi "email",
 * adems/kabel menjadi "kabel".
 */
final class DaftarModul
{
    /** Komponen kerangka: ConfigProvider-nya diatur lewat config/config.php, bukan sebagai modul. */
    private const VENDOR_KERANGKA = ['laminas', 'mezzio'];

    /** @var array<string, PaketModul>|null nama paket => modul */
    private ?array $modul = null;

    public function __construct(private readonly string $folderInti)
    {
    }

    /** @return array<string, PaketModul> nama paket => modul, urut nama pendek */
    public function semua(): array
    {
        if ($this->modul !== null) {
            return $this->modul;
        }

        $berkas = $this->folderInti . '/vendor/composer/installed.json';
        $isi    = is_file($berkas) ? json_decode((string) file_get_contents($berkas), true) : null;
        $paket  = is_array($isi) ? ($isi['packages'] ?? $isi) : [];

        $modul = [];
        foreach (is_array($paket) ? $paket : [] as $p) {
            $m = is_array($p) ? $this->dariPaket($p) : null;
            if ($m !== null) {
                $modul[$m->paket] = $m;
            }
        }
        uasort($modul, static fn (PaketModul $a, PaketModul $b): int => [$a->nama, $a->paket] <=> [$b->nama, $b->paket]);

        return $this->modul = $modul;
    }

    /**
     * Mencari modul dari nama yang diketik: nama paket (adems/dapur-email), nama pendek (email), nama paket tanpa
     * vendor (dapur-email), atau nama kelas ConfigProvider. "<modul>:<NamaKelas>" memilih ConfigProvider lain di
     * paket itu, mis. dashboard:DashboardUtamaConfigProvider.
     *
     * @return array{0: PaketModul, 1: string} modul dan nama kelas ConfigProvider yang dimaksud
     */
    public function cari(string $nama): array
    {
        $nama = trim($nama);
        // Nama kelas lengkap.
        $kelas = ltrim($nama, '\\');
        foreach ($this->semua() as $m) {
            if (in_array($kelas, $m->semuaKelas(), true)) {
                return [$m, $kelas];
            }
        }

        [$bagian, $varian] = array_pad(explode(':', $nama, 2), 2, null);
        $bagian = strtolower((string) $bagian);
        $cocok  = [];
        foreach ($this->semua() as $m) {
            $tanpaVendor = substr($m->paket, (int) strpos($m->paket, '/') + 1);
            if ($bagian === $m->paket) {
                $cocok = [$m];
                break;
            }
            if ($bagian === $m->nama || $bagian === $tanpaVendor) {
                $cocok[] = $m;
            }
        }
        if ($cocok === []) {
            throw new GagalModul(sprintf('Modul "%s" tidak dikenal. Lihat yang terpasang dengan: php dapur modul daftar', $nama));
        }
        if (count($cocok) > 1) {
            throw new GagalModul(sprintf(
                'Nama "%s" cocok dengan lebih dari satu paket (%s). Tulis nama paketnya.',
                $nama,
                implode(', ', array_map(static fn (PaketModul $m): string => $m->paket, $cocok)),
            ));
        }

        $m = $cocok[0];
        if ($varian === null || $varian === '' || $varian === 'ConfigProvider') {
            return [$m, $m->kelas];
        }
        if (! isset($m->varian[$varian])) {
            throw new GagalModul(sprintf(
                'Paket %s tidak punya %s. Yang ada: ConfigProvider%s.',
                $m->paket,
                $varian,
                $m->varian === [] ? '' : ', ' . implode(', ', array_keys($m->varian)),
            ));
        }

        return [$m, $m->varian[$varian]];
    }

    /** Modul pemilik satu kelas ConfigProvider; null bila kelas itu bukan milik modul terpasang. */
    public function pemilik(string $kelas): ?PaketModul
    {
        $kelas = ltrim($kelas, '\\');
        foreach ($this->semua() as $m) {
            if (in_array($kelas, $m->semuaKelas(), true)) {
                return $m;
            }
        }

        return null;
    }

    /**
     * Modul yang diberikan beserta modul yang dibutuhkannya (require di composer.json, berantai). Dipakai untuk
     * menentukan contoh pengaturan mana yang berguna: website yang memakai dashboard juga perlu contoh modul user.
     *
     * @param list<PaketModul> $modul
     * @return array<string, PaketModul> nama paket => modul
     */
    public function beserta(array $modul): array
    {
        $semua  = $this->semua();
        $butuh  = $this->kebutuhan();
        $hasil  = [];
        $antre  = array_map(static fn (PaketModul $m): string => $m->paket, $modul);
        $dilihat = [];
        while ($antre !== []) {
            $paket = array_shift($antre);
            if (isset($dilihat[$paket])) {
                continue;
            }
            $dilihat[$paket] = true;
            if (isset($semua[$paket])) {
                $hasil[$paket] = $semua[$paket];
            }
            foreach ($butuh[$paket] ?? [] as $b) {
                $antre[] = $b;
            }
        }

        return $hasil;
    }

    /** @return array<string, list<string>> nama paket => paket yang dibutuhkannya (semua paket terpasang, bukan hanya modul) */
    private function kebutuhan(): array
    {
        $berkas = $this->folderInti . '/vendor/composer/installed.json';
        $isi    = is_file($berkas) ? json_decode((string) file_get_contents($berkas), true) : null;
        $paket  = is_array($isi) ? ($isi['packages'] ?? $isi) : [];
        $hasil  = [];
        foreach (is_array($paket) ? $paket : [] as $p) {
            if (is_array($p) && is_string($p['name'] ?? null)) {
                $hasil[strtolower($p['name'])] = array_map('strtolower', array_keys(is_array($p['require'] ?? null) ? $p['require'] : []));
            }
        }

        return $hasil;
    }

    /** @param array<string, mixed> $p satu paket dari installed.json */
    private function dariPaket(array $p): ?PaketModul
    {
        $paket = is_string($p['name'] ?? null) ? strtolower($p['name']) : '';
        if (! str_contains($paket, '/') || in_array(strstr($paket, '/', true), self::VENDOR_KERANGKA, true)) {
            return null;
        }
        $jalur = is_string($p['install-path'] ?? null) ? $p['install-path'] : '../' . $paket;
        $folder = realpath($this->folderInti . '/vendor/composer/' . $jalur);
        if ($folder === false || ! is_dir($folder)) {
            return null;
        }

        $psr4 = $p['autoload']['psr-4'] ?? null;
        foreach (is_array($psr4) ? $psr4 : [] as $awalan => $sumber) {
            foreach ((array) $sumber as $s) {
                $kode = rtrim($folder . '/' . trim((string) $s, '/'), '/');
                if (! is_file($kode . '/ConfigProvider.php')) {
                    continue;
                }
                $varian = [];
                foreach (glob($kode . '/*ConfigProvider.php') ?: [] as $berkas) {
                    $kelas = basename($berkas, '.php');
                    if ($kelas !== 'ConfigProvider') {
                        $varian[$kelas] = $awalan . $kelas;
                    }
                }
                $tanpaVendor = substr($paket, strpos($paket, '/') + 1);

                return new PaketModul(
                    $paket,
                    str_starts_with($tanpaVendor, 'dapur-') ? substr($tanpaVendor, 6) : $tanpaVendor,
                    $awalan . 'ConfigProvider',
                    $varian,
                    $folder,
                    array_values(glob($folder . '/config/*.php.dist') ?: []),
                    array_map('strtolower', array_keys(is_array($p['require'] ?? null) ? $p['require'] : [])),
                );
            }
        }

        return null;
    }
}
