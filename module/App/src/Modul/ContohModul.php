<?php

declare(strict_types=1);

namespace App\Modul;

/**
 * Menaruh contoh pengaturan modul (berkas *.dist di folder config paket) ke satu folder config/autoload, supaya orang
 * cukup mencari di satu tempat. Berkas .dist tidak dimuat Dapur; untuk dipakai, salin menjadi nama tanpa ".dist".
 *
 * Setiap salinan diberi baris penanda sesudah "<?php" yang menyebut paket asalnya. Dari penanda itu salinan dikenali
 * lagi: ditulis ulang bila contoh di paket berubah, dan dihapus bila modulnya tidak lagi dipakai. Berkas .dist tanpa
 * penanda (contoh milik inti, atau buatan orang) tidak pernah disentuh, begitu pula berkas pengaturan yang sebenarnya.
 */
final class ContohModul
{
    private const PENANDA = '// [contoh-modul ';

    /**
     * Menyamakan contoh di satu folder autoload dengan daftar modul.
     *
     * @param iterable<PaketModul> $modul modul yang contohnya ditaruh di folder itu
     * @param bool $periksa true = hanya melaporkan, tidak menulis
     * @return array{dibuat: list<string>, diperbarui: list<string>, dihapus: list<string>, dilewati: list<string>, tetap: int, galat: list<string>}
     */
    public static function segarkan(string $folderAutoload, iterable $modul, bool $periksa = false): array
    {
        $hasil = ['dibuat' => [], 'diperbarui' => [], 'dihapus' => [], 'dilewati' => [], 'tetap' => 0, 'galat' => []];

        $ingin = [];
        foreach ($modul as $m) {
            foreach ($m->contoh as $asal) {
                $ingin[basename($asal)] ??= [$m, $asal];
            }
        }
        if ($ingin !== [] && ! is_dir($folderAutoload)) {
            if ($periksa || ! @mkdir($folderAutoload, 0775, true)) {
                $hasil['galat'][] = sprintf('Folder %s belum ada%s.', $folderAutoload, $periksa ? '' : ' dan tidak bisa dibuat');

                return $hasil;
            }
        }

        foreach ($ingin as $nama => [$m, $asal]) {
            $tujuan = $folderAutoload . '/' . $nama;
            $isi    = self::isiSalinan($m, $asal, $nama);
            if ($isi === null) {
                $hasil['galat'][] = sprintf('%s tidak bisa dibaca.', $asal);
                continue;
            }
            if (is_file($tujuan)) {
                $lama = (string) @file_get_contents($tujuan);
                if ($lama === $isi) {
                    $hasil['tetap']++;
                    continue;
                }
                if (self::paketDari($lama) === null) {
                    // Berkas bernama sama yang bukan salinan kita: milik orang, jangan ditimpa.
                    $hasil['dilewati'][] = $nama;
                    continue;
                }
            }
            $baru = ! is_file($tujuan);
            if (! $periksa && @file_put_contents($tujuan, $isi) === false) {
                $hasil['galat'][] = sprintf('%s tidak bisa ditulis.', $tujuan);
                continue;
            }
            $hasil[$baru ? 'dibuat' : 'diperbarui'][] = $nama;
        }

        // Salinan lama milik modul yang tidak lagi ada di daftar.
        foreach (glob($folderAutoload . '/*.dist') ?: [] as $berkas) {
            $nama = basename($berkas);
            if (isset($ingin[$nama]) || self::paketDari((string) @file_get_contents($berkas, false, null, 0, 600)) === null) {
                continue;
            }
            if (! $periksa && ! @unlink($berkas)) {
                $hasil['galat'][] = sprintf('%s tidak bisa dihapus.', $berkas);
                continue;
            }
            $hasil['dihapus'][] = $nama;
        }

        return $hasil;
    }

    /** Nama paket asal dari penanda di awal berkas; null bila berkas itu bukan salinan contoh modul. */
    public static function paketDari(string $isi): ?string
    {
        return preg_match('~^<\?php\s+' . preg_quote(self::PENANDA, '~') . '([a-z0-9_.-]+/[a-z0-9_.-]+)\]~', $isi, $m) === 1 ? $m[1] : null;
    }

    private static function isiSalinan(PaketModul $m, string $asal, string $nama): ?string
    {
        $isi = @file_get_contents($asal);
        if (! is_string($isi)) {
            return null;
        }
        // Penanda hanya bisa disisipkan sesudah pembuka "<?php" di baris pertama.
        if (preg_match('~^<\?php[ \t]*\r?\n~', $isi, $buka) !== 1) {
            return $isi;
        }
        $tanpaDist = substr($nama, 0, -strlen('.dist'));
        $penanda   = self::PENANDA . $m->paket . "] Contoh pengaturan dari paket itu. Jangan diubah di sini: berkas ini ditulis ulang\n"
            . '// oleh "php dapur contoh" setiap paket diperbarui. Untuk memakainya, salin menjadi ' . $tanpaDist . " di folder\n"
            . "// ini, lalu ubah salinannya.\n";

        return $buka[0] . "\n" . $penanda . "\n" . ltrim(substr($isi, strlen($buka[0])), "\r\n");
    }
}
