<?php

/**
 * Mode pemeliharaan: php dapur pemeliharaan mulai|selesai|status
 *
 *   mulai [--website=<domain>]... [--pesan="..."] [--menit=30] [--tahan=90]
 *   selesai
 *   status
 *
 * "mulai" menulis penanda data/pemeliharaan.json; selama penanda ada, public/index.php menjawab dengan halaman
 * "sedang diperbarui" (lihat module/App/src/Pemeliharaan/gerbang.php). Tanpa --website berlaku untuk inti dan semua
 * website. Penanda berhenti berlaku sendiri sesudah --menit (bawaan 30), supaya website tidak terkunci bila "selesai"
 * terlupa. Berkas ini tidak memakai autoloader, jadi tetap jalan saat paket sedang diganti.
 *
 * Mengembalikan kode keluar.
 */

declare(strict_types=1);

return (static function (array $argv): int {
    $inti    = dirname(__DIR__);
    $berkas  = $inti . '/data/pemeliharaan.json';
    $argumen = array_slice($argv, 2);
    $aksi    = '';
    $opsi    = ['website' => [], 'pesan' => '', 'menit' => 30, 'tahan' => 90];
    foreach ($argumen as $a) {
        if (preg_match('/^--(website|pesan|menit|tahan)=(.*)$/s', $a, $m) === 1) {
            if ($m[1] === 'website') {
                $opsi['website'][] = strtolower(trim($m[2]));
            } elseif ($m[1] === 'pesan') {
                $opsi['pesan'] = trim($m[2]);
            } else {
                $opsi[$m[1]] = (int) $m[2];
            }
        } elseif ($a === '--semua') {
            $opsi['website'] = [];
        } elseif ($aksi === '' && $a !== '' && $a[0] !== '-') {
            $aksi = $a;
        } else {
            fwrite(STDERR, "Opsi '{$a}' tidak dikenal." . PHP_EOL);

            return 1;
        }
    }

    $baca = static function () use ($berkas): ?array {
        $isi = is_file($berkas) ? @file_get_contents($berkas) : false;
        $p   = is_string($isi) ? json_decode($isi, true) : null;

        return is_array($p) ? $p : null;
    };
    $uraian = static function (array $p): string {
        $website = $p['website'] ?? ['*'];
        $untuk   = in_array('*', $website, true) ? 'inti dan semua website' : implode(', ', $website);
        $sisa    = (int) ($p['mulai'] ?? 0) + (int) ($p['batas'] ?? 1800) - time();

        return $sisa > 0
            ? sprintf('menyala untuk %s sejak %s; berhenti sendiri %d menit lagi', $untuk, date('H:i:s', (int) $p['mulai']), (int) ceil($sisa / 60))
            : sprintf('penanda untuk %s sudah lewat batas waktunya dan tidak berlaku lagi', $untuk);
    };

    switch ($aksi) {
        case 'mulai':
            $website = ['*'];
            if ($opsi['website'] !== []) {
                $website = [];
                // Alias website ikut, supaya website yang dibuka lewat aliasnya juga dicegat.
                $daftar = is_file($inti . '/config/multiwebsite.local.php') ? (static fn (string $f) => @include $f)($inti . '/config/multiwebsite.local.php') : [];
                $daftar = is_array($daftar) && is_array($daftar['website'] ?? null) ? $daftar['website'] : [];
                foreach ($opsi['website'] as $host) {
                    if (preg_match('/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/', $host) !== 1) {
                        fwrite(STDERR, "Nama website '{$host}' tidak sah." . PHP_EOL);

                        return 1;
                    }
                    $website[] = $host;
                    foreach ((array) ($daftar[$host]['alias'] ?? []) as $alias) {
                        $website[] = strtolower((string) $alias);
                    }
                }
                $website = array_values(array_unique($website));
            }
            $p = [
                'mulai'   => time(),
                'batas'   => max(1, min(720, $opsi['menit'])) * 60,
                'tahan'   => max(0, min(300, $opsi['tahan'])),
                'website' => $website,
                'pesan'   => mb_substr($opsi['pesan'], 0, 200),
            ];
            if (! is_dir(dirname($berkas))) {
                fwrite(STDERR, "Folder data/ tidak ada." . PHP_EOL);

                return 1;
            }
            // Ditulis ke berkas sementara lalu diganti nama, supaya web server tidak pernah membaca penanda setengah jadi.
            $sementara = $berkas . '.' . getmypid();
            if (@file_put_contents($sementara, json_encode($p, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL) === false
                || ! @chmod($sementara, 0664) || ! @rename($sementara, $berkas)) {
                @unlink($sementara);
                fwrite(STDERR, "Penanda '{$berkas}' tidak bisa ditulis akun ini." . PHP_EOL);

                return 1;
            }
            echo 'Mode pemeliharaan ' . $uraian($p) . '.' . PHP_EOL;
            echo 'Sesudah pembaruan selesai, jalankan: php dapur pemeliharaan selesai' . PHP_EOL;

            return 0;

        case 'selesai':
            if (! is_file($berkas)) {
                echo 'Mode pemeliharaan memang tidak menyala.' . PHP_EOL;

                return 0;
            }
            if (! @unlink($berkas)) {
                fwrite(STDERR, "Penanda '{$berkas}' tidak bisa dihapus akun ini." . PHP_EOL);

                return 1;
            }
            echo 'Mode pemeliharaan dimatikan. Website dilayani seperti biasa.' . PHP_EOL;

            return 0;

        case 'status':
        case '':
            $p = $baca();
            echo $p === null ? 'Mode pemeliharaan tidak menyala.' : 'Mode pemeliharaan: ' . $uraian($p) . '.';
            echo PHP_EOL;
            if ($aksi === '') {
                echo 'Pemakaian: php dapur pemeliharaan mulai [--website=<domain>] [--pesan="..."] [--menit=30] [--tahan=90] | selesai | status' . PHP_EOL;
            }

            return 0;
    }
    fwrite(STDERR, "Pakai: php dapur pemeliharaan mulai|selesai|status" . PHP_EOL);

    return 1;
})($argv);
