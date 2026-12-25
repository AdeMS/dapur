<?php

/**
 * Gerbang mode pemeliharaan. Dimuat public/index.php PALING AWAL, sebelum autoloader Composer, supaya selama paket
 * sedang diganti (composer update) tidak ada permintaan yang menyentuh berkas setengah terpasang.
 *
 * Mode pemeliharaan menyala selama berkas data/pemeliharaan.json ada (dibuat "php dapur pemeliharaan mulai", dihapus
 * "php dapur pemeliharaan selesai"). Selama menyala:
 *
 * - GET/HEAD dijawab 503 dengan halaman menunggu yang memeriksa sendiri tiap beberapa detik, lalu membuka alamat yang
 *   tadi dituju begitu pemeliharaan selesai. Permintaan dari skrip (fetch) dijawab JSON.
 * - Permintaan lain (POST: form yang sedang dikirim) DITAHAN sampai pemeliharaan selesai, lalu dilanjutkan seperti
 *   biasa, supaya isian tidak hilang. Bila lewat batas tahan, dijawab 503 dengan pesan bahwa isian belum tersimpan.
 *
 * Berkas ini sengaja tidak memakai kelas atau pustaka apa pun, dan setiap kesalahan membaca penanda berarti "tidak
 * sedang pemeliharaan": gerbang tidak boleh menjadi sebab website mati.
 *
 * Mengembalikan fungsi: fn (string $berkas): void. Fungsi itu kembali bila permintaan boleh lanjut, atau mengirim
 * jawaban 503 lalu menghentikan skrip.
 */

declare(strict_types=1);

return static function (string $berkas): void {
    if (PHP_SAPI === 'cli') {
        return;
    }

    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $host = (string) preg_replace('/:\d+$/', '', $host);

    /** @return array{pesan: string, tahan: int}|null Penanda yang berlaku untuk host ini, atau null. */
    $baca = static function () use ($berkas, $host): ?array {
        clearstatcache(true, $berkas);
        if (! @is_file($berkas)) {
            return null;
        }
        $isi = @file_get_contents($berkas);
        $p   = is_string($isi) ? json_decode($isi, true) : null;
        if (! is_array($p)) {
            return null;
        }
        $mulai = (int) ($p['mulai'] ?? 0);
        $batas = (int) ($p['batas'] ?? 1800);
        if ($mulai <= 0 || time() > $mulai + max(60, $batas)) {
            return null; // Penanda lama yang lupa dihapus tidak mengunci website selamanya.
        }
        $website = $p['website'] ?? ['*'];
        if (! is_array($website) || (! in_array('*', $website, true) && ! in_array($host, $website, true))) {
            return null;
        }

        return [
            'pesan' => is_string($p['pesan'] ?? null) ? $p['pesan'] : '',
            'tahan' => max(0, min(300, (int) ($p['tahan'] ?? 90))),
        ];
    };

    $p = $baca();
    if ($p === null) {
        return;
    }

    $metode = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    $bacaSaja = in_array($metode, ['GET', 'HEAD', 'OPTIONS'], true);

    // Form yang sedang dikirim ditahan sampai pemeliharaan selesai, lalu dilanjutkan.
    if (! $bacaSaja && $p['tahan'] > 0) {
        @set_time_limit($p['tahan'] + 60);
        $sampai = microtime(true) + $p['tahan'];
        while (microtime(true) < $sampai) {
            usleep(500000);
            if (connection_aborted()) {
                exit;
            }
            if ($baca() === null) {
                usleep(300000); // beri waktu berkas terakhir selesai ditulis

                return;
            }
        }
    }

    $dariSkrip = stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false
        || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
        || strtolower((string) ($_SERVER['HTTP_SEC_FETCH_DEST'] ?? '')) === 'empty';

    $kalimat = $bacaSaja
        ? 'Website sedang diperbarui. Halaman ini akan lanjut sendiri begitu selesai, biasanya dalam satu atau dua menit.'
        : 'Website sedang diperbarui dan isian Anda BELUM tersimpan. Kembali ke halaman sebelumnya dan kirim lagi sebentar lagi.';

    http_response_code(503);
    header('Retry-After: 15');
    header('Cache-Control: no-store');
    header('X-Dapur-Pemeliharaan: 1');
    header('X-Robots-Tag: noindex');

    if ($metode === 'HEAD') {
        exit;
    }
    if ($dariSkrip) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['pemeliharaan' => true, 'galat' => $kalimat], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $e      = static fn (string $t): string => htmlspecialchars($t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $pesan  = $p['pesan'] !== '' ? '<p class="p">' . $e($p['pesan']) . '</p>' : '';
    $tombol = $bacaSaja ? '' : '<p><button type="button" onclick="history.back()">Kembali ke isian</button></p>';
    $skrip  = $bacaSaja ? <<<'JS'
        <script>
        (function () {
            var s = document.getElementById('s'), n = 0;
            function cek() {
                fetch(location.href, { method: 'HEAD', cache: 'no-store', credentials: 'same-origin' }).then(function (r) {
                    if (r.status !== 503 || r.headers.get('X-Dapur-Pemeliharaan') !== '1') { location.reload(); return; }
                    n++; s.textContent = 'Masih diperbarui… (diperiksa ' + n + ' kali)'; setTimeout(cek, 4000);
                }).catch(function () { setTimeout(cek, 6000); });
            }
            setTimeout(cek, 4000);
        })();
        </script>
        <noscript><meta http-equiv="refresh" content="20"></noscript>
        JS : '';

    header('Content-Type: text/html; charset=utf-8');
    echo <<<HTML
        <!doctype html>
        <html lang="id">
        <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="color-scheme" content="light dark">
        <title>Sedang diperbarui</title>
        <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font: 1rem/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: #f4f6f8; color: #1f2933; }
        main { max-width: 26rem; margin: 1rem; padding: 2rem 1.5rem; text-align: center; background: #fff; border: 1px solid #d9e0e6; border-radius: .75rem; }
        h1 { font-size: 1.25rem; margin: 1rem 0 .5rem; }
        p { margin: .5rem 0; } .p { font-weight: 600; } #s { color: #6b7780; font-size: .875rem; min-height: 1.3em; }
        .r { width: 2.5rem; height: 2.5rem; margin: 0 auto; border: .3rem solid #d9e0e6; border-top-color: #198754; border-radius: 50%; animation: r 1s linear infinite; }
        button { font: inherit; padding: .5rem 1rem; border-radius: .5rem; border: 1px solid #198754; background: #198754; color: #fff; }
        @keyframes r { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .r { animation: none; } }
        @media (prefers-color-scheme: dark) { body { background: #111827; color: #e5e7eb; } main { background: #1f2937; border-color: #374151; } .r { border-color: #374151; border-top-color: #6fcf97; } #s { color: #9ca3af; } }
        </style>
        </head>
        <body>
        <main>
        <div class="r" role="img" aria-label="Sedang bekerja"></div>
        <h1>Sedang diperbarui</h1>
        <p>{$e($kalimat)}</p>
        {$pesan}
        {$tombol}
        <p id="s" aria-live="polite"></p>
        </main>
        {$skrip}
        </body>
        </html>
        HTML;
    exit;
};
