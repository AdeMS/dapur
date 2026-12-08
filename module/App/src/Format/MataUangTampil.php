<?php

declare(strict_types=1);

namespace App\Format;

/**
 * Mata uang yang dipakai helper uang() bila tidak disebut, untuk permintaan yang sedang berjalan. Bawaan rupiah;
 * modul (mis. Uang AdeMS) menggantinya dengan mata uang buku user lewat atur().
 *
 * Simbol mata uang lain diambil dari daftar yang diberikan modul (daftarSimbol()), atau dari symfony/intl bila
 * terpasang, atau kodenya sendiri.
 */
final class MataUangTampil
{
    private string $kode = 'IDR';
    private string $simbol = 'Rp';

    /** @var array<string, string> kode => simbol */
    private array $simbolLain = ['IDR' => 'Rp', 'USD' => 'US$', 'MYR' => 'RM', 'SGD' => 'S$', 'SAR' => 'SR'];

    public function atur(string $kode, ?string $simbol = null): void
    {
        $kode = strtoupper($kode);
        if (preg_match('/^[A-Z0-9]{2,8}$/', $kode) !== 1) {
            return;
        }
        $this->kode   = $kode;
        $this->simbol = $simbol ?? $this->simbol($kode);
        $this->simbolLain[$kode] = $this->simbol;
    }

    /** Menambahkan simbol mata uang (mis. mata uang buatan user) agar dikenali helper uang(). */
    public function daftarSimbol(string $kode, string $simbol): void
    {
        $this->simbolLain[strtoupper($kode)] = $simbol;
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
