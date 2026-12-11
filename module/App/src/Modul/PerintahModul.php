<?php

declare(strict_types=1);

namespace App\Modul;

use Throwable;

/**
 * Perintah "php dapur modul" dan "php dapur contoh":
 *
 *   php dapur modul daftar [--website=<domain>]            modul yang terpasang dan mana yang aktif
 *   php dapur modul aktifkan <modul> [--website=<domain>]  menambahkan ConfigProvider modul ke daftar modul
 *   php dapur modul nonaktifkan <modul> [--website=<domain>] [--paksa]
 *   php dapur contoh [--website=<domain> | --semua] [--periksa]
 *                                                          menaruh contoh pengaturan modul (*.dist) di config/autoload
 *
 * Tanpa --website, yang diubah adalah inti: config/modul.local.php (modul inti berlaku untuk semua website). Dengan
 * --website (paket multi-website), yang diubah 'modul' di config/website.php website itu.
 *
 * Sesudah daftar diubah, konfigurasi, pipeline, dan rute dicoba dimuat di proses terpisah (bin/modul-uji.php). Bila
 * gagal, berkas dikembalikan seperti semula. Uji itu menangkap kesalahan saat memuat (kelas tidak ada, konfigurasi
 * bertabrakan), bukan kesalahan yang baru muncul saat sebuah halaman dibuka.
 */
final class PerintahModul
{
    private const KELAS_WEBSITE  = 'AdeMS\\Dapur\\MultiWebsite\\Website';
    private const KELAS_BOOTSTRAP = 'AdeMS\\Dapur\\MultiWebsite\\Bootstrap';
    private const KELAS_PENCARI  = 'AdeMS\\Dapur\\MultiWebsite\\PencariWebsite';
    private const KELAS_PERINTAH = 'AdeMS\\Dapur\\MultiWebsite\\Perintah';

    private readonly DaftarModul $daftar;

    public function __construct(private readonly string $folderInti)
    {
        $this->daftar = new DaftarModul($folderInti);
    }

    /** @param list<string> $argumen argumen sesudah "php dapur", mis. ['modul', 'aktifkan', 'email', '--website=contoh.com'] */
    public function jalankan(array $argumen): int
    {
        $opsi  = array_values(array_filter($argumen, static fn (string $a): bool => str_starts_with($a, '--')));
        $kata  = array_values(array_filter($argumen, static fn (string $a): bool => ! str_starts_with($a, '--')));
        $host  = null;
        foreach ($opsi as $o) {
            if (str_starts_with($o, '--website=')) {
                $host = substr($o, strlen('--website='));
            }
        }

        try {
            if (($kata[0] ?? '') === 'contoh') {
                return $this->contoh($host, in_array('--semua', $opsi, true), in_array('--periksa', $opsi, true), in_array('--lunak', $opsi, true));
            }

            return match ($kata[1] ?? 'daftar') {
                'daftar'      => $this->tampilDaftar($this->sasaran($host)),
                'aktifkan'    => $this->ubah($this->sasaran($host), $kata[2] ?? '', true, false),
                'nonaktifkan' => $this->ubah($this->sasaran($host), $kata[2] ?? '', false, in_array('--paksa', $opsi, true)),
                default       => $this->bantuan(sprintf("Perintah modul '%s' tidak dikenal.", $kata[1])),
            };
        } catch (GagalModul $e) {
            fwrite(STDERR, $e->getMessage() . PHP_EOL);

            return 1;
        }
    }

    private function bantuan(?string $galat = null): int
    {
        if ($galat !== null) {
            fwrite(STDERR, $galat . PHP_EOL . PHP_EOL);
        }
        echo <<<'TEKS'
            Pemakaian:
              php dapur modul daftar [--website=<domain>]
              php dapur modul aktifkan <modul> [--website=<domain>]
              php dapur modul nonaktifkan <modul> [--website=<domain>] [--paksa]
              php dapur contoh [--website=<domain> | --semua] [--periksa]

            <modul> adalah nama di kolom Modul pada "php dapur modul daftar" (mis. email), atau nama paketnya
            (adems/dapur-email). Tanpa --website yang diubah adalah inti (berlaku untuk semua website).

            TEKS;

        return $galat === null ? 0 : 1;
    }

    // ---------------------------------------------------------------- sasaran

    /**
     * Tempat daftar modul yang diubah: inti atau satu website.
     *
     * @return array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string}
     */
    private function sasaran(?string $host): array
    {
        if ($host === null || $host === '') {
            return $this->sasaranInti();
        }
        if (! class_exists(self::KELAS_WEBSITE)) {
            throw new GagalModul('Opsi --website membutuhkan paket adems/dapur-multiwebsite.');
        }
        $website = (self::KELAS_WEBSITE)::aktif();
        if ($website === null) {
            throw new GagalModul(sprintf(
                '"%s" bukan website terdaftar (host dashboard memakai inti: jalankan tanpa --website). Lihat: php dapur daftar-website',
                $host,
            ));
        }

        return $this->sasaranWebsite($website);
    }

    /** @return array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} */
    private function sasaranInti(): array
    {
        return [
            'label'    => 'inti',
            'host'     => null,
            'berkas'   => $this->folderInti . '/config/modul.local.php',
            'kunci'    => null,
            'autoload' => $this->folderInti . '/config/autoload',
            'cache'    => $this->folderInti . '/data/cache/config-cache.php',
        ];
    }

    /** @return array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} */
    private function sasaranWebsite(object $website): array
    {
        return [
            'label'    => $website->host,
            'host'     => $website->host,
            'berkas'   => $website->folderConfig . '/website.php',
            'kunci'    => 'modul',
            'autoload' => $website->folderConfig . '/autoload',
            'cache'    => $website->fileCacheKonfigurasi(),
        ];
    }

    /**
     * ConfigProvider yang sekarang tercantum di sasaran (nama kelas tanpa garis miring awal).
     *
     * @param array{berkas: string, kunci: ?string} $s
     * @return list<string>
     */
    private function tercantum(array $s): array
    {
        if (! is_file($s['berkas'])) {
            return [];
        }
        try {
            $isi = require $s['berkas'];
        } catch (Throwable $e) {
            throw new GagalModul(sprintf('%s tidak bisa dibaca: %s', $s['berkas'], $e->getMessage()));
        }
        $daftar = $s['kunci'] === null ? $isi : (is_array($isi) ? ($isi[$s['kunci']] ?? []) : []);

        return array_values(array_map(
            static fn (string $k): string => ltrim($k, '\\'),
            array_filter(is_array($daftar) ? $daftar : [], 'is_string'),
        ));
    }

    // ---------------------------------------------------------------- daftar

    /** @param array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} $s */
    private function tampilDaftar(array $s): int
    {
        $modul = $this->daftar->semua();
        if ($modul === []) {
            echo 'Belum ada modul yang terpasang. Modul dipasang lewat composer.local.json, lalu composer update.' . PHP_EOL;

            return 0;
        }
        $aktif = $this->tercantum($s);
        $inti  = $s['host'] === null ? [] : $this->tercantum($this->sasaranInti());

        $baris = [['Modul', 'Paket', $s['host'] === null ? 'Di inti' : 'Di website', 'Contoh pengaturan']];
        foreach ($modul as $m) {
            $status = [];
            foreach ($m->semuaKelas() as $kelas) {
                $pendek = substr($kelas, (int) strrpos($kelas, '\\') + 1);
                $akhir  = $pendek === 'ConfigProvider' ? '' : ' (' . $pendek . ')';
                if (in_array($kelas, $aktif, true)) {
                    $status[] = 'aktif' . $akhir;
                } elseif (in_array($kelas, $inti, true)) {
                    $status[] = 'aktif lewat inti' . $akhir;
                }
            }
            $baris[] = [
                $m->nama . ($m->varian === [] ? '' : ' *'),
                $m->paket,
                $status === [] ? '-' : implode(', ', $status),
                $m->contoh === [] ? '-' : implode(', ', array_map('basename', $m->contoh)),
            ];
        }

        printf('Modul terpasang, dan yang aktif di %s:%s%s', $s['host'] === null ? 'inti (berlaku untuk semua website)' : 'website ' . $s['label'], PHP_EOL, PHP_EOL);
        $lebar = [];
        foreach ($baris as $b) {
            foreach ($b as $i => $sel) {
                $lebar[$i] = max($lebar[$i] ?? 0, mb_strlen($sel));
            }
        }
        foreach ($baris as $n => $b) {
            echo '  ' . rtrim(implode('  ', array_map(static fn (string $sel, int $i): string => $sel . str_repeat(' ', $lebar[$i] - mb_strlen($sel)), $b, array_keys($b)))) . PHP_EOL;
            if ($n === 0) {
                echo '  ' . implode('  ', array_map(static fn (int $l): string => str_repeat('-', $l), $lebar)) . PHP_EOL;
            }
        }

        $lain = array_values(array_filter($aktif, fn (string $k): bool => $this->daftar->pemilik($k) === null));
        if ($lain !== []) {
            echo PHP_EOL . 'Tercantum juga (bukan dari paket terpasang, mis. modul di folder module/): ' . implode(', ', $lain) . PHP_EOL;
        }
        foreach ($modul as $m) {
            if ($m->varian !== []) {
                printf('%s* %s punya ConfigProvider lain: %s. Pilih dengan %s:<NamaKelas>.%s', PHP_EOL, $m->nama, implode(', ', array_keys($m->varian)), $m->nama, PHP_EOL);
            }
        }
        echo PHP_EOL . 'Modul bisa juga ikut dimuat modul lain tanpa tercantum (mis. user dan aset oleh dashboard).' . PHP_EOL;
        printf('Daftar ini dibaca dari %s%s.%s', $s['berkas'], is_file($s['berkas']) ? '' : ' (belum ada; dibuat saat modul pertama diaktifkan)', PHP_EOL);

        return 0;
    }

    // ---------------------------------------------------------------- aktifkan / nonaktifkan

    /** @param array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} $s */
    private function ubah(array $s, string $nama, bool $aktifkan, bool $paksa): int
    {
        if ($nama === '') {
            return $this->bantuan('Sebutkan modulnya.');
        }
        [$m, $kelas] = $this->daftar->cari($nama);
        $pendek = substr($kelas, (int) strrpos($kelas, '\\') + 1);
        $sebut  = sprintf('%s (%s%s)', $m->nama, $m->paket, $pendek === 'ConfigProvider' ? '' : ', ' . $pendek);
        $tempat = $s['host'] === null ? 'inti' : 'website ' . $s['label'];

        $tercantum = in_array($kelas, $this->tercantum($s), true);
        if ($aktifkan === $tercantum) {
            printf('Modul %s %s di %s; tidak ada yang diubah.%s', $sebut, $aktifkan ? 'sudah aktif' : 'memang tidak tercantum', $tempat, PHP_EOL);
            if ($aktifkan) {
                $this->laporContoh($s, false);
            }

            return 0;
        }

        // Modul lain yang tercantum di sini dan membutuhkan paket ini (menurut composer.json-nya) akan rusak tanpa modul
        // ini. Uji muat di bawah tidak selalu menangkapnya, karena halaman baru dibuat saat dibuka.
        if (! $aktifkan && ! $paksa) {
            $pemakai = [];
            foreach ($this->tercantum($s) as $k) {
                $lain = $this->daftar->pemilik($k);
                if ($lain !== null && $lain->paket !== $m->paket && isset($this->daftar->beserta([$lain])[$m->paket])) {
                    $pemakai[$lain->paket] = $lain->nama;
                }
            }
            if ($pemakai !== []) {
                throw new GagalModul(sprintf(
                    'Modul %s masih dibutuhkan modul yang aktif di %s: %s. Nonaktifkan modul itu dulu, atau tambahkan --paksa.',
                    $m->nama,
                    $tempat,
                    implode(', ', $pemakai),
                ));
            }
        }

        $ada = is_file($s['berkas']);
        if (! $ada && ($s['kunci'] !== null || ! $aktifkan)) {
            throw new GagalModul(sprintf('%s tidak ada.%s', $s['berkas'], $s['kunci'] !== null ? ' Buat websitenya dulu: php dapur buat-website <domain>' : ''));
        }
        $lama = $ada ? (string) file_get_contents($s['berkas']) : BerkasDaftar::baru('Modul tambahan yang aktif di inti (berlaku untuk semua website). Diatur lewat: php dapur modul');
        $baru = $aktifkan ? BerkasDaftar::tambah($lama, $s['kunci'], $kelas) : BerkasDaftar::buang($lama, $s['kunci'], $kelas);
        if ($baru === $lama) {
            throw new GagalModul(sprintf('%s tidak ditemukan di daftar pada %s (mungkin disusun dengan cara lain). Ubah berkas itu sendiri.', $kelas, $s['berkas']));
        }

        if (@file_put_contents($s['berkas'], $baru) === false) {
            throw new GagalModul(sprintf('%s tidak bisa ditulis oleh akun ini.', $s['berkas']));
        }
        $galat = $this->uji($s['host']);
        if ($galat !== null) {
            // Kembalikan seperti semula, lalu lihat apakah konfigurasi lama memang sudah bermasalah.
            $ada ? file_put_contents($s['berkas'], $lama) : @unlink($s['berkas']);
            $galatLama = $this->uji($s['host']);
            throw new GagalModul(sprintf(
                "Dengan modul %s %s, konfigurasi %s tidak bisa dimuat:\n  %s\n%s tidak diubah.%s",
                $sebut,
                $aktifkan ? 'diaktifkan' : 'dinonaktifkan',
                $tempat,
                $galat,
                $s['berkas'],
                $galatLama === null ? '' : "\nCatatan: konfigurasi sebelum perubahan pun sudah gagal dimuat:\n  " . $galatLama,
            ));
        }

        printf('Modul %s %s di %s.%s', $sebut, $aktifkan ? 'aktif' : 'tidak aktif lagi', $tempat, PHP_EOL);
        printf('  Daftar modul : %s%s%s', $s['berkas'], $ada ? '' : ' (baru dibuat)', PHP_EOL);
        $this->laporContoh($s, true);
        $this->siapkanAset($s);
        $this->hapusCache($s);

        $w = $s['host'] === null ? '' : ' --website=' . $s['host'];
        if ($aktifkan) {
            printf('%sBerikutnya: "php dapur pasang%s" bila modul ini punya tabel, lalu "php dapur periksa%s".%s', PHP_EOL, $w, $w, PHP_EOL);
        } else {
            echo PHP_EOL . 'Berkas pengaturan modul itu (*.local.php) dan tabelnya tidak dihapus.' . PHP_EOL;
        }

        return 0;
    }

    /**
     * Mencoba memuat konfigurasi, rute, dan pipeline di proses terpisah. Null = berhasil; teks = pesan galatnya.
     */
    private function uji(?string $host): ?string
    {
        $perintah = [PHP_BINARY, $this->folderInti . '/bin/modul-uji.php'];
        if ($host !== null) {
            $perintah[] = '--website=' . $host;
        }
        $proses = proc_open($perintah, [['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipa, $this->folderInti);
        if (! is_resource($proses)) {
            return 'proses uji tidak bisa dijalankan.';
        }
        $keluar = stream_get_contents($pipa[1]);
        $galat  = stream_get_contents($pipa[2]);
        fclose($pipa[1]);
        fclose($pipa[2]);
        $kode = proc_close($proses);

        return $kode === 0 ? null : (trim((string) $galat) !== '' ? trim((string) $galat) : (trim((string) $keluar) !== '' ? trim((string) $keluar) : 'kode keluar ' . $kode));
    }

    /**
     * Daftar modul inti menentukan apakah berkas tampilan dilayani modul aset atau dari salinan di public/aset, jadi
     * sesudah daftar itu berubah salinannya disesuaikan (bin/setup-bootstrap.php). Kegagalannya tidak membatalkan
     * perubahan modul; cukup dilaporkan.
     *
     * @param array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} $s
     */
    private function siapkanAset(array $s): void
    {
        $skrip = $this->folderInti . '/bin/setup-bootstrap.php';
        if ($s['host'] !== null || ! is_file($skrip)) {
            return;
        }
        $keluaran = [];
        $kode     = 0;
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($skrip) . ' 2>&1', $keluaran, $kode);
        echo '  Berkas tampilan (public/aset):' . PHP_EOL;
        foreach ($keluaran as $baris) {
            echo '    ' . $baris . PHP_EOL;
        }
        if ($kode !== 0) {
            echo '    Jalankan "composer setup-bootstrap" untuk mengulanginya.' . PHP_EOL;
        }
    }

    /** @param array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} $s */
    private function hapusCache(array $s): void
    {
        // Modul inti berlaku untuk semua website, jadi cache semua website ikut dihapus.
        if ($s['host'] === null && class_exists(self::KELAS_PERINTAH) && is_file($this->folderInti . '/config/multiwebsite.local.php')) {
            echo '  Cache konfigurasi inti dan semua website:' . PHP_EOL;
            (new (self::KELAS_PERINTAH)($this->folderInti))->jalankan(['clear-config-cache', '--semua']);

            return;
        }
        if (! file_exists($s['cache'])) {
            echo '  Cache konfigurasi : tidak ada (tidak perlu dihapus)' . PHP_EOL;
        } elseif (@unlink($s['cache'])) {
            echo '  Cache konfigurasi : dihapus' . PHP_EOL;
        } else {
            printf('  Cache konfigurasi : TIDAK bisa dihapus akun ini (%s). Hapus dengan akun yang berhak, kalau tidak perubahan belum berlaku.%s', $s['cache'], PHP_EOL);
        }
    }

    // ---------------------------------------------------------------- contoh pengaturan

    /**
     * Modul yang contohnya ditaruh di sasaran: di inti semua modul terpasang; di website modul yang aktif di website
     * itu beserta modul yang dibutuhkannya.
     *
     * @param array{host: ?string, berkas: string, kunci: ?string} $s
     * @return array<string, PaketModul>
     */
    private function modulContoh(array $s): array
    {
        if ($s['host'] === null) {
            return $this->daftar->semua();
        }
        $aktif = [];
        foreach ($this->tercantum($s) as $kelas) {
            $m = $this->daftar->pemilik($kelas);
            if ($m !== null) {
                $aktif[] = $m;
            }
        }

        return $this->daftar->beserta($aktif);
    }

    /**
     * @param array{label: string, host: ?string, berkas: string, kunci: ?string, autoload: string, cache: string} $s
     * @return bool false bila ada yang gagal ditulis
     */
    private function laporContoh(array $s, bool $rinci, bool $periksa = false): bool
    {
        $h = ContohModul::segarkan($s['autoload'], $this->modulContoh($s), $periksa);
        $bagian = [];
        foreach (['dibuat' => $periksa ? 'belum ada' : 'dibuat', 'diperbarui' => $periksa ? 'perlu diperbarui' : 'diperbarui', 'dihapus' => $periksa ? 'tidak dipakai lagi' : 'dihapus'] as $kunci => $kata) {
            if ($h[$kunci] !== []) {
                $bagian[] = $kata . ': ' . implode(', ', $h[$kunci]);
            }
        }
        if ($h['dilewati'] !== []) {
            $bagian[] = 'dilewati (berkas bernama sama bukan salinan contoh): ' . implode(', ', $h['dilewati']);
        }
        if ($bagian === [] && ($rinci || $h['galat'] === [])) {
            $bagian[] = $h['tetap'] === 0 ? 'tidak ada contoh untuk modul di sini' : sprintf('%d berkas, tidak ada perubahan', $h['tetap']);
        }
        printf('  Contoh pengaturan (%s): %s%s', $s['autoload'], implode('; ', $bagian), PHP_EOL);
        foreach ($h['galat'] as $g) {
            echo '    GAGAL: ' . $g . PHP_EOL;
        }

        return $h['galat'] === [];
    }

    private function contoh(?string $host, bool $semua, bool $periksa, bool $lunak): int
    {
        $sasaran = [];
        if ($semua) {
            $sasaran[] = $this->sasaranInti();
            if (class_exists(self::KELAS_BOOTSTRAP) && class_exists(self::KELAS_PENCARI)) {
                $daftar = (self::KELAS_BOOTSTRAP)::bacaDaftar($this->folderInti);
                foreach ($daftar === null ? [] : (new (self::KELAS_PENCARI)($daftar, $this->folderInti))->semua() as $website) {
                    if ($website !== null) {
                        $sasaran[] = $this->sasaranWebsite($website);
                    }
                }
            }
        } else {
            $sasaran[] = $this->sasaran($host);
        }

        $baik = true;
        foreach ($sasaran as $s) {
            printf('%s:%s', $s['host'] === null ? 'Inti' : 'Website ' . $s['label'], PHP_EOL);
            try {
                $baik = $this->laporContoh($s, true, $periksa) && $baik;
            } catch (GagalModul $e) {
                echo '    GAGAL: ' . $e->getMessage() . PHP_EOL;
                $baik = false;
            }
        }
        if (! $periksa) {
            echo 'Contoh pengaturan berakhiran .dist dan tidak dimuat. Untuk memakainya, salin menjadi nama tanpa ".dist" di folder yang sama.' . PHP_EOL;
        }

        return $baik || $lunak ? 0 : 1;
    }
}
