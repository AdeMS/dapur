<?php

declare(strict_types=1);

namespace App\View\Helper;

use App\Format\MataUangTampil;

/**
 * Seperti rupiah(), tetapi dengan simbol mata uang: mata uang aktif (App\Format\MataUangTampil, bawaan rupiah; Uang
 * AdeMS menggantinya dengan mata uang buku) atau yang disebut.
 *
 *     <?= $this->uang(125000000) ?>              Rp1.250.000 (atau US$1.250.000 bila mata uang aktif USD)
 *     <?= $this->uang(12550, 'USD') ?>           US$125,50
 *     <?= $this->uang(12550, 'USD', true) ?>     US$125,50  (selalu dua angka sen)
 *     <?= $this->uang()->simbol() ?>             simbol mata uang aktif
 *
 * Jumlah dalam perseratus satuan (sen), sama seperti rupiah(); pemisah ribuan titik dan desimal koma.
 */
final class Uang
{
    public function __construct(private readonly MataUangTampil $aktif = new MataUangTampil())
    {
    }

    public function __invoke(int|string|null $sen = null, ?string $kode = null, ?bool $desimal = null, bool $simbol = true): self|string
    {
        if ($sen === null) {
            return $this;
        }
        $teks = Rupiah::format($sen, $desimal, false);
        if (! $simbol) {
            return $teks;
        }
        $minus = str_starts_with($teks, '-');

        return ($minus ? '-' : '') . $this->aktif->susun($minus ? substr($teks, 1) : $teks, $kode);
    }

    /** Simbol mata uang ini ditulis di kanan angka (mis. 672 Poin)? */
    public function kanan(?string $kode = null): bool
    {
        return $this->aktif->kanan($kode);
    }

    public function simbol(?string $kode = null): string
    {
        return $this->aktif->simbol($kode);
    }

    public function kode(): string
    {
        return $this->aktif->kode();
    }
}
