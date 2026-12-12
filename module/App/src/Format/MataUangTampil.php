<?php

declare(strict_types=1);

namespace App\Format;

/**
 * Mata uang yang dipakai helper uang() bila tidak disebut, untuk permintaan yang sedang berjalan. Bawaan rupiah;
 * modul (mis. Uang AdeMS) menggantinya dengan mata uang buku user lewat atur().
 *
 * Simbol mata uang lain diambil dari daftar yang diberikan modul (daftarSimbol()), atau dari symfony/intl bila
 * terpasang, atau kodenya sendiri.
 *
 * Simbol biasanya ditulis di kiri angka. Simbol berupa tanda menempel (US$12, €5, £10); simbol yang berakhiran huruf
 * diberi spasi tak terputus (CHF 10, kr 50, Poin 672), seperti aturan Unicode CLDR, kecuali Rp, RM, dan SR yang ditulis
 * menempel menurut kebiasaan Indonesia (PUEBI: Rp5.000). Mata uang yang didaftarkan dengan $kanan = true ditulis di
 * kanan angka, juga dengan spasi tak terputus (672 Poin), mis. poin belanja buatan user.
 */
final class MataUangTampil
{
    /** Simbol berhuruf yang tetap ditulis menempel di kiri angka (kebiasaan Indonesia). */
    public const MENEMPEL = ['Rp', 'RM', 'SR'];

    private string $kode = 'IDR';
    private string $simbol = 'Rp';

    /** @var array<string, string> kode => simbol */
    private array $simbolLain = ['IDR' => 'Rp', 'USD' => 'US$', 'MYR' => 'RM', 'SGD' => 'S$', 'SAR' => 'SR'];

    /** @var array<string, true> kode mata uang yang simbolnya ditulis di kanan angka */
    private array $kanan = [];

    public function atur(string $kode, ?string $simbol = null, ?bool $kanan = null): void
    {
        $kode = strtoupper($kode);
        if (preg_match('/^[A-Z0-9]{2,8}$/', $kode) !== 1) {
            return;
        }
        $this->kode   = $kode;
        $this->simbol = $simbol ?? $this->simbol($kode);
        $this->simbolLain[$kode] = $this->simbol;
        if ($kanan !== null) {
            $this->aturKanan($kode, $kanan);
        }
    }

    /** Menambahkan simbol mata uang (mis. mata uang buatan user) agar dikenali helper uang(). */
    public function daftarSimbol(string $kode, string $simbol, bool $kanan = false): void
    {
        $this->simbolLain[strtoupper($kode)] = $simbol;
        $this->aturKanan(strtoupper($kode), $kanan);
    }

    /** Simbol mata uang ini ditulis di kanan angka? */
    public function kanan(?string $kode = null): bool
    {
        return isset($this->kanan[$kode === null ? $this->kode : strtoupper($kode)]);
    }

    /** Angka yang sudah diformat (tanpa tanda minus) digabung dengan simbolnya: Rp1.250 atau 672 Poin. */
    public function susun(string $angka, ?string $kode = null): string
    {
        $simbol = $this->simbol($kode);
        if ($this->kanan($kode)) {
            return $angka . "\u{00A0}" . $simbol;
        }

        return $simbol . (self::berspasi($simbol) ? "\u{00A0}" : '') . $angka;
    }

    /** Simbol di kiri diberi spasi bila berakhiran huruf (CHF 10, Poin 672), kecuali Rp, RM, SR. */
    public static function berspasi(string $simbol): bool
    {
        return preg_match('/\p{L}$/u', $simbol) === 1 && ! in_array($simbol, self::MENEMPEL, true);
    }

    private function aturKanan(string $kode, bool $kanan): void
    {
        if ($kanan) {
            $this->kanan[$kode] = true;
        } else {
            unset($this->kanan[$kode]);
        }
    }

    public function kode(): string
    {
        return $this->kode;
    }

    public function simbol(?string $kode = null): string
    {
        $kode = $kode === null ? $this->kode : strtoupper($kode);
        if (isset($this->simbolLain[$kode])) {
            return $this->simbolLain[$kode];
        }
        $intl = 'Symfony\\Component\\Intl\\Currencies';
        if (class_exists($intl) && $intl::exists($kode)) {
            return $this->simbolLain[$kode] = $intl::getSymbol($kode, 'id');
        }

        return $kode;
    }
}
