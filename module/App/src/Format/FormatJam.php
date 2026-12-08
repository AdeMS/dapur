<?php

declare(strict_types=1);

namespace App\Format;

use DateTimeInterface;

/**
 * Pilihan cara menulis jam untuk permintaan yang sedang berjalan: 24 jam ("21.05") atau 12 jam ("9.05 PM").
 *
 * Satu objek bersama di container. Bawaannya dari konfigurasi 'format' => ['jam' => '24' | '12']; modul user
 * (adems/dapur-user) menggantinya dengan pilihan akun yang sedang masuk lewat atur(). Helper tanggal() memakainya,
 * jadi semua jam di template mengikuti pilihan itu.
 */
final class FormatJam
{
    public const JAM_24 = '24';
    public const JAM_12 = '12';

    public const PILIHAN = [self::JAM_24 => '24 jam (21.05)', self::JAM_12 => '12 jam (9.05 PM)'];

    private string $format;

    public function __construct(string $bawaan = self::JAM_24)
    {
        $this->format = self::sah($bawaan) ? $bawaan : self::JAM_24;
    }

    public static function sah(mixed $format): bool
    {
        return is_string($format) && isset(self::PILIHAN[$format]);
    }

    /** Mengganti format untuk sisa permintaan ini; nilai yang tidak dikenal diabaikan. */
    public function atur(?string $format): void
    {
        if (self::sah($format)) {
            $this->format = $format;
        }
    }

    public function format(): string
    {
        return $this->format;
    }

    /** Jam dari objek waktu (zona waktu objek itu yang dipakai). */
    public function tulis(DateTimeInterface $waktu, bool $detik = false): string
    {
        return $this->format === self::JAM_12
            ? $waktu->format($detik ? 'g.i.s' : 'g.i') . ' ' . $waktu->format('A')
            : $waktu->format($detik ? 'H.i.s' : 'H.i');
    }
}
