<?php

declare(strict_types=1);

namespace App\View\Helper;

use App\Format\FormatJam;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

/**
 * Menulis tanggal dengan nama hari dan bulan bahasa Indonesia, untuk dipakai di template:
 *
 *     <?= $this->tanggal('2026-11-27') ?>                     27 Nov 2026
 *     <?= $this->tanggal('2026-11-27', 'panjang') ?>          27 November 2026
 *     <?= $this->tanggal('2026-11-27', 'hari') ?>             Jumat, 27 November 2026
 *     <?= $this->tanggal('2026-11-27', 'pendek') ?>           27/11/2026
 *     <?= $this->tanggal('2026-11-27 14:05:00', 'sedang', true) ?>  27 Nov 2026 21.05
 *     <?= $this->tanggal()->bulan(11) ?>                     November
 *     <?= $this->tanggal()->jam('14:05:00') ?>                14.05 (atau 2.05 PM)
 *
 * Teks tanggal saja ('Y-m-d', mis. kolom DATE) ditulis apa adanya. Teks tanggal + jam ('Y-m-d H:i:s', mis. kolom
 * DATETIME) dianggap UTC, seperti cara Dapur menyimpan waktu di database, lalu diubah ke zona waktu tampilan.
 * Objek DateTimeInterface diubah ke zona waktu tampilan bila $jam true.
 *
 * Zona waktu tampilan: 'format' => ['zona_waktu' => 'Asia/Jakarta'] di konfigurasi; tanpa itu 'user' =>
 * ['zona_waktu'] (adems/dapur-user), lalu zona waktu bawaan PHP. Jam ditulis dengan titik (21.05), sesuai
 * penulisan jam di Indonesia, atau 12 jam (9.05 PM) bila dipilih: 'format' => ['jam' => '12'] di konfigurasi, atau
 * pilihan akun di adems/dapur-user (App\Format\FormatJam). Hasilnya teks biasa tanpa HTML, aman dicetak langsung.
 */
final class Tanggal
{
    public const GAYA = ['pendek', 'sedang', 'panjang', 'hari'];

    private const BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    private const BULAN_PENDEK = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    /** Nomor hari ISO-8601 (1 = Senin). */
    private const HARI = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function __construct(
        private readonly DateTimeZone $zona = new DateTimeZone('UTC'),
        private readonly FormatJam $formatJam = new FormatJam(),
    ) {
    }

    /** Tanpa argumen mengembalikan helper itu sendiri, mis. `$this->tanggal()->bulan(11)`. */
    public function __invoke(DateTimeInterface|string|null $nilai = null, string $gaya = 'sedang', bool $jam = false): self|string
    {
        return func_num_args() === 0 ? $this : $this->format($nilai, $gaya, $jam);
    }

    /** Sama dengan pemanggilan helper; null atau teks kosong menghasilkan teks kosong. */
    public function format(DateTimeInterface|string|null $nilai, string $gaya = 'sedang', bool $jam = false): string
    {
        if (! in_array($gaya, self::GAYA, true)) {
            throw new \InvalidArgumentException('Gaya tanggal harus salah satu dari: ' . implode(', ', self::GAYA) . '.');
        }

        $waktu = $this->baca($nilai, $jam);
        if ($waktu === null) {
            return '';
        }

        $hari  = (int) $waktu->format('j');
        $bulan = (int) $waktu->format('n');
        $tahun = $waktu->format('Y');

        $teks = match ($gaya) {
            'pendek'  => $waktu->format('d/m/Y'),
            'sedang'  => "{$hari} " . self::BULAN_PENDEK[$bulan] . " {$tahun}",
            'panjang' => "{$hari} " . self::BULAN[$bulan] . " {$tahun}",
            'hari'    => self::HARI[(int) $waktu->format('N')] . ", {$hari} " . self::BULAN[$bulan] . " {$tahun}",
        };

        return $jam ? $teks . ' ' . $this->formatJam->tulis($waktu) : $teks;
    }

    /**
     * Jam saja, mengikuti pilihan 24/12 jam. Teks 'H:i' atau 'H:i:s' (mis. kolom TIME) ditulis apa adanya tanpa
     * mengubah zona waktu; teks tanggal + jam (UTC) dan objek waktu diubah ke zona waktu tampilan. Detik hanya
     * ditulis bila $detik true dan bukan nol. Null atau teks kosong menghasilkan teks kosong.
     */
    public function jam(DateTimeInterface|string|null $nilai, bool $detik = false): string
    {
        if (is_string($nilai) && preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', trim($nilai), $m) === 1) {
            $waktu = (new DateTimeImmutable('2000-01-01', $this->zona))->setTime((int) $m[1], (int) $m[2], (int) ($m[3] ?? 0));
        } else {
            $waktu = $this->baca($nilai, true);
            if ($waktu === null) {
                return '';
            }
        }

        return $this->formatJam->tulis($waktu, $detik && $waktu->format('s') !== '00');
    }

    /** '24' atau '12', untuk template yang menulis jamnya sendiri. */
    public function formatJam(): string
    {
        return $this->formatJam->format();
    }

    /** Nama bulan (1-12), mis. untuk judul laporan bulanan. */
    public function bulan(int $bulan, bool $pendek = false): string
    {
        return ($pendek ? self::BULAN_PENDEK : self::BULAN)[$bulan]
            ?? throw new \InvalidArgumentException('Bulan harus 1 sampai 12.');
    }

    public function zona(): DateTimeZone
    {
        return $this->zona;
    }

    private function baca(DateTimeInterface|string|null $nilai, bool $jam): ?DateTimeImmutable
    {
        if ($nilai instanceof DateTimeInterface) {
            $waktu = DateTimeImmutable::createFromInterface($nilai);

            return $jam ? $waktu->setTimezone($this->zona) : $waktu;
        }

        $nilai = trim((string) $nilai);
        if ($nilai === '') {
            return null;
        }

        // Tanggal saja: tidak ada jam, jadi tidak ada zona waktu yang perlu diubah.
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai) === 1) {
            $waktu = DateTimeImmutable::createFromFormat('!Y-m-d', $nilai, $this->zona);
        } else {
            $waktu = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $nilai, new DateTimeZone('UTC'))
                ?: DateTimeImmutable::createFromFormat('Y-m-d H:i', $nilai, new DateTimeZone('UTC'));
            $waktu = $waktu === false ? false : $waktu->setTimezone($this->zona);
        }

        if ($waktu === false || DateTimeImmutable::getLastErrors() !== false) {
            throw new \InvalidArgumentException("Tanggal tidak dikenali: {$nilai}");
        }

        return $waktu;
    }
}
