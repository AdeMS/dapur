<?php

declare(strict_types=1);

namespace App\View\Helper;

/**
 * Menulis jumlah uang dengan format Indonesia, untuk dipakai di template:
 *
 *     <?= $this->rupiah(125000000) ?>          Rp1.250.000      (jumlah dalam sen)
 *     <?= $this->rupiah(125000050) ?>          Rp1.250.000,50   (sen tampil bila ada)
 *     <?= $this->rupiah(-5000000) ?>           -Rp50.000
 *     <?= $this->rupiah(125000000, true) ?>    Rp1.250.000,00   (selalu dua angka sen)
 *     <?= $this->rupiah(125000000, false) ?>   Rp1.250.000      (sen tidak pernah tampil)
 *     <?= $this->rupiah(125000000, null, false) ?>  1.250.000   (tanpa "Rp")
 *
 * Jumlah diterima dalam SEN (bilangan bulat; Rp1 = 100 sen), bukan rupiah dan bukan float, agar tidak ada salah
 * pembulatan saat menjumlah. Pemisah ribuan titik, pemisah desimal koma, seperti penulisan uang di Indonesia.
 * Hasilnya teks biasa tanpa HTML, aman dicetak langsung.
 */
final class Rupiah
{
    /**
     * @param int|string $sen     jumlah dalam sen; teks angka bulat juga diterima (mis. dari kolom BIGINT database)
     * @param bool|null  $desimal null = sen tampil hanya bila tidak nol; true = selalu; false = tidak pernah
     * @param bool       $simbol  tulis "Rp" di depan
     */
    public function __invoke(int|string $sen, ?bool $desimal = null, bool $simbol = true): string
    {
        return self::format($sen, $desimal, $simbol);
    }

    /** Sama dengan pemanggilan helper, untuk dipakai di luar template. */
    public static function format(int|string $sen, ?bool $desimal = null, bool $simbol = true): string
    {
        if (is_string($sen)) {
            $sen = trim($sen);
            if (preg_match('/^-?\d+$/', $sen) !== 1) {
                throw new \InvalidArgumentException('Jumlah harus bilangan bulat dalam sen.');
            }
            $sen = (int) $sen;
        }

        $negatif = $sen < 0;
        // Bilangan bulat paling kecil tidak punya lawan positif; bagi dulu agar tidak meluap.
        $rupiah = intdiv($sen, 100);
        $sisa   = $sen % 100;
        if ($negatif) {
            $rupiah = -$rupiah;
            $sisa   = -$sisa;
        }

        $teks = number_format($rupiah, 0, ',', '.');
        if ($desimal === true || ($desimal === null && $sisa !== 0)) {
            $teks .= ',' . str_pad((string) $sisa, 2, '0', STR_PAD_LEFT);
        }

        return ($negatif ? '-' : '') . ($simbol ? 'Rp' : '') . $teks;
    }
}
