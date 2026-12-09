<?php

declare(strict_types=1);

namespace App\View\Helper;

/**
 * Judul, tema, dan identitas website yang sedang dilayani, untuk dipakai di layout dan template:
 *
 *     $this->infoWebsite()->judul()
 *     $this->infoWebsite()->host()
 *     $this->infoWebsite()->tema()
 *     $this->infoWebsite()->aplikasi()   // ['nama' => 'Dapur AdeMS', 'tautan' => 'https://github.com/AdeMS/dapur']
 *     $this->infoWebsite()->tanda()      // alamat gambar tanda (logo), null = bawaan inti, false = tanpa tanda
 *     $this->infoWebsite()->donasi()     // daftar tautan donasi [['url', 'teks', 'ikon'], ...], kosong = tanpa donasi
 *
 * Pengaturan di $config['website'] (website.php, atau ConfigProvider modul seperti Uang AdeMS):
 *
 *     'aplikasi' => ['nama' => 'Uang AdeMS', 'tautan' => '/'],  // nama di catatan kaki "... adalah bagian dari ..."
 *     'tanda'    => '/asset/contoh/logo/1.0.0/tanda.png',        // atau false untuk menyembunyikan tanda
 *     'donasi'   => [                                            // tautan donasi di kanan catatan kaki
 *         ['url' => 'https://paypal.me/contoh', 'teks' => 'Dukung lewat PayPal'],
 *         ['url' => 'https://ko-fi.com/contoh', 'teks' => 'Dukung lewat Ko-fi'],
 *     ],
 *
 * Tanda adalah gambar PNG/SVG transparan (hanya bentuknya yang dipakai): template mewarnainya mengikuti warna garis
 * gambar, mis. tanda AdeMS di gambar halaman masuk.
 *
 * Nilainya dari $config['website'] (diisi paket multi-website dari website.php).
 * Tanpa pengaturan tersebut, nilai bawaan Dapur AdeMS yang dipakai.
 */
final class InfoWebsite
{
    private const JUDUL_BAWAAN = 'Dapur AdeMS';
    private const TEMA_BAWAAN  = 'dapur';

    /** Aplikasi bawaan di catatan kaki. */
    public const APLIKASI_BAWAAN = ['nama' => 'Dapur AdeMS', 'tautan' => 'https://github.com/AdeMS/dapur'];

    /** Teks bawaan tautan donasi. */
    public const TEKS_DONASI_BAWAAN = 'Dukung';

    /** @param array<string, mixed> $website isi $config['website'] */
    public function __construct(
        private readonly array $website = []
    ) {
    }

    public function __invoke(): self
    {
        return $this;
    }

    public function judul(): string
    {
        $judul = $this->website['judul'] ?? null;

        return is_string($judul) && trim($judul) !== '' ? trim($judul) : self::JUDUL_BAWAAN;
    }

    /** Nama domain website dari konfigurasi, atau null bila tidak ada (Dapur satu website atau dashboard). */
    public function host(): ?string
    {
        $host = $this->website['host'] ?? null;

        return is_string($host) && $host !== '' ? $host : null;
    }

    /** Nama tema warna untuk atribut data-tema; nama yang tidak sah memakai tema bawaan. */
    public function tema(): string
    {
        $tema = $this->website['tema'] ?? null;

        return is_string($tema) && preg_match('/^[a-z0-9-]+$/', $tema) === 1 ? $tema : self::TEMA_BAWAAN;
    }

    /**
     * Nama dan tautan aplikasi untuk catatan kaki. Tautan boleh null (nama tanpa tautan); hanya alamat http(s) atau
     * alamat di website ini (diawali /) yang diterima.
     *
     * @return array{nama: string, tautan: ?string}
     */
    public function aplikasi(): array
    {
        $a = is_array($this->website['aplikasi'] ?? null) ? $this->website['aplikasi'] : [];
        if (! is_string($a['nama'] ?? null) || trim($a['nama']) === '') {
            return self::APLIKASI_BAWAAN;
        }

        $tautan = $a['tautan'] ?? null;

        return [
            'nama'   => trim($a['nama']),
            'tautan' => is_string($tautan) && preg_match('#^(https?://|/)#', $tautan) === 1 ? $tautan : null,
        ];
    }

    /**
     * Gambar tanda (logo) yang diwarnai template: alamat dari pengaturan, null bila memakai tanda bawaan inti
     * (adems/dapur img/adems-tanda.png), atau false bila website tidak memakai tanda.
     */
    public function tanda(): string|false|null
    {
        $tanda = $this->website['tanda'] ?? null;
        if ($tanda === false) {
            return false;
        }

        return is_string($tanda) && preg_match('#^(https?://|/)#', $tanda) === 1 ? $tanda : null;
    }

    /**
     * Tautan donasi untuk catatan kaki, sesuai urutan pengaturan. Bawaannya kosong: Dapur dipasang orang lain untuk
     * website mereka sendiri, jadi tautan donasi hanya tampil di website yang mengisinya.
     *
     * Setiap tautan: 'url' (hanya https), 'teks' (bawaan "Dukung"), 'ikon' (nama Bootstrap Icons tanpa awalan bi-;
     * bawaan menurut alamat: paypal untuk PayPal, cup-hot-fill untuk Ko-fi, selain itu heart-fill). Satu tautan boleh
     * ditulis langsung tanpa daftar: ['url' => ..., 'teks' => ...]. Tautan yang tidak sah dilewati.
     *
     * @return list<array{url: string, teks: string, ikon: string}>
     */
    public function donasi(): array
    {
        $daftar = is_array($this->website['donasi'] ?? null) ? $this->website['donasi'] : [];
        if (array_key_exists('url', $daftar)) {
            $daftar = [$daftar];
        }

        $hasil = [];
        foreach ($daftar as $d) {
            $url = is_array($d) ? ($d['url'] ?? null) : null;
            if (! is_string($url) || preg_match('#^https://[^\s"<>]+$#', $url) !== 1) {
                continue;
            }

            $teks = $d['teks'] ?? null;
            $ikon = $d['ikon'] ?? null;

            $hasil[] = [
                'url'  => $url,
                'teks' => is_string($teks) && trim($teks) !== '' ? trim($teks) : self::TEKS_DONASI_BAWAAN,
                'ikon' => is_string($ikon) && preg_match('/^[a-z0-9-]+$/', $ikon) === 1 ? $ikon : self::ikonDonasi($url),
            ];
        }

        return $hasil;
    }

    /** Ikon bawaan tautan donasi menurut alamatnya. */
    private static function ikonDonasi(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return match (true) {
            preg_match('/(^|\.)paypal\.(me|com)$/', $host) === 1 => 'paypal',
            preg_match('/(^|\.)ko-fi\.com$/', $host) === 1      => 'cup-hot-fill',
            default                                              => 'heart-fill',
        };
    }
}
