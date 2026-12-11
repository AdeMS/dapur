<?php

declare(strict_types=1);

namespace App\Modul;

/**
 * Menyunting daftar ConfigProvider di berkas pengaturan PHP tanpa menulis ulang berkasnya: komentar, urutan, dan
 * susunan baris yang ditulis orang tetap seperti semula. Dua bentuk berkas dikenali:
 *
 * - daftar langsung (config/modul.local.php inti):      return [A\ConfigProvider::class, ...];
 * - daftar di bawah satu kunci (config/website.php):    return [..., 'modul' => [A\ConfigProvider::class, ...], ...];
 *
 * Berkas dibaca per token PHP (token_get_all), bukan dengan pencocokan teks, supaya tanda kurung di dalam komentar atau
 * teks tidak mengecoh. Bentuk lain (daftar disusun lewat variabel, array_merge, dan sebagainya) ditolak dengan
 * GagalModul agar orang mengubahnya sendiri.
 */
final class BerkasDaftar
{
    /** Isi berkas baru yang hanya berisi daftar (dipakai saat config/modul.local.php belum ada). */
    public static function baru(string $komentar): string
    {
        return "<?php\n\n// " . $komentar . "\nreturn [\n];\n";
    }

    /**
     * Menambahkan satu kelas di akhir daftar.
     *
     * @param string|null $kunci null = daftar langsung; teks = daftar di bawah kunci itu
     */
    public static function tambah(string $isi, ?string $kunci, string $kelas): string
    {
        $t = self::token($isi);
        [$buka, $tutup] = self::daftar($t, $kunci);
        $kelas = ltrim($kelas, '\\');

        // Tanda koma sesudah butir terakhir, bila belum ada.
        $akhir = null;
        for ($i = $tutup - 1; $i > $buka; $i--) {
            if (! in_array($t[$i][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                $akhir = $i;
                break;
            }
        }
        $sisip = [];
        if ($akhir !== null && $t[$akhir][1] !== ',') {
            $sisip[$t[$akhir][2] + strlen($t[$akhir][1])] = ',';
        }

        // Butir baru di baris sendiri, menjorok satu tingkat dari baris yang memuat kurung buka.
        $jorok = self::jorok($isi, $t[$buka][2]);
        $butir = $jorok . '    ' . (self::bernamespace($t) ? '\\' : '') . $kelas . "::class,\n" . $jorok;
        $sebelum = $t[$tutup - 1];
        if ($tutup - 1 > $buka && $sebelum[0] === T_WHITESPACE) {
            // Spasi sebelum kurung tutup diganti: baris baru, butir, lalu jorokan kurung tutup.
            $awal    = $sebelum[2];
            $panjang = strlen($sebelum[1]);
            $isi     = substr($isi, 0, $awal) . "\n" . $butir . substr($isi, $awal + $panjang);
        } else {
            $isi = substr($isi, 0, $t[$tutup][2]) . "\n" . $butir . substr($isi, $t[$tutup][2]);
        }
        foreach ($sisip as $letak => $teks) {
            // Letak koma selalu sebelum bagian yang baru disisipkan, jadi tidak bergeser.
            $isi = substr($isi, 0, $letak) . $teks . substr($isi, $letak);
        }

        return $isi;
    }

    /**
     * Membuang satu kelas dari daftar. Mengembalikan isi yang sama bila kelas itu tidak ada di daftar.
     *
     * @param string|null $kunci null = daftar langsung; teks = daftar di bawah kunci itu
     */
    public static function buang(string $isi, ?string $kunci, string $kelas): string
    {
        $t = self::token($isi);
        [$buka, $tutup] = self::daftar($t, $kunci);
        $kelas = ltrim($kelas, '\\');

        // Butir daftar: rentang token di antara koma pada kedalaman daftar itu.
        $dalam = 0;
        $mulai = null;
        $teks  = '';
        for ($i = $buka + 1; $i <= $tutup; $i++) {
            $jenis = $t[$i][0];
            $nilai = $t[$i][1];
            $batas = $i === $tutup || ($dalam === 0 && $nilai === ',' && $jenis === null);
            if (! $batas) {
                if ($jenis === null && in_array($nilai, ['[', '(', '{'], true)) {
                    $dalam++;
                } elseif ($jenis === null && in_array($nilai, [']', ')', '}'], true)) {
                    $dalam--;
                }
                if (! in_array($jenis, [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                    $mulai ??= $i;
                    $teks  .= $nilai;
                }
                continue;
            }
            if ($mulai !== null && self::samaKelas($teks, $kelas)) {
                $dari   = $t[$mulai][2];
                $sampai = $i === $tutup ? $t[$i][2] : $t[$i][2] + 1; // termasuk koma sesudahnya
                if ($i === $tutup) {
                    // Butir terakhir tanpa koma: spasi sebelum kurung tutup dibiarkan.
                    $sampai = $t[$i - 1][0] === T_WHITESPACE ? $t[$i - 1][2] : $sampai;
                }

                return self::potong($isi, $dari, $sampai);
            }
            $mulai = null;
            $teks  = '';
        }

        return $isi;
    }

    /** Memotong satu butir; bila butir itu sendirian di barisnya, seluruh baris ikut dibuang. */
    private static function potong(string $isi, int $dari, int $sampai): string
    {
        $awalBaris = $dari;
        while ($awalBaris > 0 && ($isi[$awalBaris - 1] === ' ' || $isi[$awalBaris - 1] === "\t")) {
            $awalBaris--;
        }
        $akhirBaris = $sampai;
        while ($akhirBaris < strlen($isi) && ($isi[$akhirBaris] === ' ' || $isi[$akhirBaris] === "\t")) {
            $akhirBaris++;
        }
        $sendirian = ($awalBaris === 0 || $isi[$awalBaris - 1] === "\n")
            && ($akhirBaris >= strlen($isi) || $isi[$akhirBaris] === "\n" || substr($isi, $akhirBaris, 2) === "\r\n");
        if ($sendirian) {
            $akhirBaris += substr($isi, $akhirBaris, 2) === "\r\n" ? 2 : 1;

            return substr($isi, 0, $awalBaris) . substr($isi, min($akhirBaris, strlen($isi)));
        }

        return substr($isi, 0, $dari) . substr($isi, $akhirBaris);
    }

    private static function samaKelas(string $butir, string $kelas): bool
    {
        if (str_ends_with($butir, '::class')) {
            return ltrim(substr($butir, 0, -7), '\\') === $kelas;
        }
        // Nama kelas sebagai teks: 'A\B' atau "A\\B".
        if (strlen($butir) >= 2 && ($butir[0] === "'" || $butir[0] === '"')) {
            return ltrim(str_replace('\\\\', '\\', substr($butir, 1, -1)), '\\') === $kelas;
        }

        return false;
    }

    /**
     * Token berkas, masing-masing [jenis|null, teks, letak byte].
     *
     * @return list<array{0: int|null, 1: string, 2: int}>
     */
    private static function token(string $isi): array
    {
        $hasil = [];
        $letak = 0;
        foreach (token_get_all($isi) as $tk) {
            $teks    = is_array($tk) ? $tk[1] : $tk;
            $hasil[] = [is_array($tk) ? $tk[0] : null, $teks, $letak];
            $letak  += strlen($teks);
        }

        return $hasil;
    }

    /**
     * Letak kurung buka dan kurung tutup daftar yang dimaksud (indeks token).
     *
     * @param list<array{0: int|null, 1: string, 2: int}> $t
     * @return array{0: int, 1: int}
     */
    private static function daftar(array $t, ?string $kunci): array
    {
        $n = count($t);
        // "return" terakhir di tingkat teratas berkas, diikuti kurung buka array.
        $kembali = null;
        $dalam   = 0;
        for ($i = 0; $i < $n; $i++) {
            if ($t[$i][0] === null && in_array($t[$i][1], ['[', '(', '{'], true)) {
                $dalam++;
            } elseif ($t[$i][0] === null && in_array($t[$i][1], [']', ')', '}'], true)) {
                $dalam--;
            } elseif ($t[$i][0] === T_CURLY_OPEN || $t[$i][0] === T_DOLLAR_OPEN_CURLY_BRACES) {
                $dalam++;
            } elseif ($t[$i][0] === T_RETURN && $dalam === 0) {
                $kembali = $i;
            }
        }
        $buka = $kembali === null ? null : self::berikut($t, $kembali + 1);
        if ($buka === null || $t[$buka][0] !== null || $t[$buka][1] !== '[') {
            throw new GagalModul('Berkas tidak berbentuk "return [ ... ];", jadi tidak bisa diubah otomatis.');
        }
        $tutup = self::pasangan($t, $buka);

        if ($kunci === null) {
            return [$buka, $tutup];
        }

        // Kunci di tingkat pertama array itu: 'kunci' => [ ... ]
        $dalam = 0;
        for ($i = $buka + 1; $i < $tutup; $i++) {
            if ($t[$i][0] === null && in_array($t[$i][1], ['[', '(', '{'], true)) {
                $dalam++;
            } elseif ($t[$i][0] === null && in_array($t[$i][1], [']', ')', '}'], true)) {
                $dalam--;
            } elseif ($dalam === 0 && $t[$i][0] === T_CONSTANT_ENCAPSED_STRING && substr($t[$i][1], 1, -1) === $kunci) {
                $panah = self::berikut($t, $i + 1);
                $isiKunci = $panah !== null && $t[$panah][0] === T_DOUBLE_ARROW ? self::berikut($t, $panah + 1) : null;
                if ($isiKunci === null || $t[$isiKunci][0] !== null || $t[$isiKunci][1] !== '[') {
                    throw new GagalModul(sprintf('Isi \'%s\' di berkas itu bukan daftar "[ ... ]" biasa, jadi tidak bisa diubah otomatis.', $kunci));
                }

                return [$isiKunci, self::pasangan($t, $isiKunci)];
            }
        }

        throw new GagalModul(sprintf('Berkas itu belum punya kunci \'%s\'. Tambahkan dulu: \'%s\' => [],', $kunci, $kunci));
    }

    /** @param list<array{0: int|null, 1: string, 2: int}> $t */
    private static function berikut(array $t, int $dari): ?int
    {
        for ($i = $dari, $n = count($t); $i < $n; $i++) {
            if (! in_array($t[$i][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                return $i;
            }
        }

        return null;
    }

    /** @param list<array{0: int|null, 1: string, 2: int}> $t */
    private static function pasangan(array $t, int $buka): int
    {
        $dalam = 0;
        for ($i = $buka, $n = count($t); $i < $n; $i++) {
            if ($t[$i][0] === null && $t[$i][1] === '[') {
                $dalam++;
            } elseif ($t[$i][0] === null && $t[$i][1] === ']' && --$dalam === 0) {
                return $i;
            }
        }

        throw new GagalModul('Kurung siku di berkas itu tidak berpasangan.');
    }

    /** Jorokan (spasi atau tab di awal) baris yang memuat letak itu. */
    private static function jorok(string $isi, int $letak): string
    {
        $awal = strrpos(substr($isi, 0, $letak), "\n");
        $awal = $awal === false ? 0 : $awal + 1;
        preg_match('/^[ \t]*/', substr($isi, $awal, $letak - $awal), $m);

        return $m[0] ?? '';
    }

    /** @param list<array{0: int|null, 1: string, 2: int}> $t */
    private static function bernamespace(array $t): bool
    {
        foreach ($t as $tk) {
            if ($tk[0] === T_NAMESPACE) {
                return true;
            }
        }

        return false;
    }
}
