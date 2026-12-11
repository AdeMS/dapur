<?php

/**
 * Menyiapkan aset layout (dijalankan otomatis sesudah composer install/update):
 * Bootstrap, Bootstrap Icons, dan file inti Dapur di module/App/aset (CSS, JS, gambar).
 *
 * - Bila modul aset (adems/dapur-aset, dulu adems/dapur-asset, 1.1 ke atas) aktif lewat config/modul.local.php, baik tertulis langsung maupun
 *   terbawa modul lain (mis. dashboard 2.9 ke atas yang menyertakan konfigurasi modul aset): semuanya dilayani lewat PHP
 *   (/aset/twbs/bootstrap/<versi>/..., /aset/adems/dapur/...), jadi salinan di public/aset tidak diperlukan dan
 *   dihapus.
 * - Selain itu: vendor/twbs/bootstrap/dist dan vendor/twbs/bootstrap-icons/font disalin ke public/aset/bootstrap, dan
 *   module/App/aset ke public/aset/dapur. Penyalinan memakai PHP, jadi berjalan juga di Windows.
 *
 * Bila modul aset aktif, folder public/aset sendiri ikut dihapus begitu kosong. Web server menyajikan folder yang
 * ada di public/ secara langsung, jadi folder bernama "aset" di sana menutupi halaman beralamat /aset (halaman Aset
 * di dashboard, daftar aset milik modul): alamat itu dijawab 301 lalu 403, tidak pernah sampai ke Dapur.
 */

declare(strict_types=1);

chdir(dirname(__DIR__));

const TUJUAN      = 'public/aset/bootstrap';
const INTI_ASAL   = 'module/App/aset';
const INTI_TUJUAN = 'public/aset/dapur';
const FOLDER_ASET = 'public/aset';
const MODUL_ASET  = 'AdeMS\\Dapur\\Asset\\ConfigProvider';
const ASET_INTI   = 'AdeMS\\Dapur\\Asset\\AsetComposer::ASET_INTI';

$hapus = static function (string $folder) use (&$hapus): void {
    if (is_link($folder) || is_file($folder)) {
        unlink($folder);

        return;
    }

    if (! is_dir($folder)) {
        return;
    }

    foreach (scandir($folder) ?: [] as $nama) {
        if ($nama !== '.' && $nama !== '..') {
            $hapus($folder . '/' . $nama);
        }
    }
    rmdir($folder);
};

$salin = static function (string $asal, string $tujuan) use (&$salin): void {
    if (! is_dir($asal)) {
        throw new RuntimeException("Folder tidak ditemukan: {$asal}. Jalankan composer install lebih dulu.");
    }

    if (! is_dir($tujuan) && ! mkdir($tujuan, 0775, true) && ! is_dir($tujuan)) {
        throw new RuntimeException("Folder tidak bisa dibuat: {$tujuan}");
    }

    foreach (scandir($asal) ?: [] as $nama) {
        if ($nama === '.' || $nama === '..') {
            continue;
        }

        is_dir($asal . '/' . $nama)
            ? $salin($asal . '/' . $nama, $tujuan . '/' . $nama)
            : copy($asal . '/' . $nama, $tujuan . '/' . $nama);
    }
};

// Menghapus salinan: hanya file yang isinya sama dengan aslinya, lalu folder yang menjadi kosong. File lain di folder
// itu (mis. ditambahkan sendiri) dibiarkan.
$hapusSalinan = static function (string $asal, string $tujuan) use (&$hapusSalinan): int {
    if (is_link($tujuan) || ! is_dir($tujuan)) {
        return 0;
    }

    $sisa = 0;
    foreach (scandir($tujuan) ?: [] as $nama) {
        if ($nama === '.' || $nama === '..') {
            continue;
        }

        $a = $asal . '/' . $nama;
        $t = $tujuan . '/' . $nama;
        if (is_dir($t) && ! is_link($t)) {
            $sisa += $hapusSalinan($a, $t);
        } elseif (is_file($a) && is_file($t) && ! is_link($t) && hash_file('sha256', $a) === hash_file('sha256', $t)) {
            unlink($t);
        } else {
            $sisa++;
        }
    }

    if ($sisa === 0) {
        rmdir($tujuan);
    }

    return $sisa;
};

// Modul aset dianggap aktif bila salah satu modul di config/modul.local.php tertulis sebagai modul aset, atau
// konfigurasinya mendaftarkan helper aset() (modul aset terbawa modul lain, mis. dashboard). Modul yang gagal dijalankan
// dilewati.
$modulAsetAktif = static function (array $modul): bool {
    foreach ($modul as $kelas) {
        if ($kelas === MODUL_ASET) {
            return true;
        }

        if (! is_string($kelas) || ! class_exists($kelas)) {
            continue;
        }

        try {
            $config = (new $kelas())();
        } catch (Throwable) {
            continue;
        }

        if (is_array($config) && isset($config['view_helpers']['aliases']['aset'])) {
            return true;
        }
    }

    return false;
};

try {
    if (is_file('vendor/autoload.php')) {
        require 'vendor/autoload.php';
    }

    $modul = is_file('config/modul.local.php') ? include 'config/modul.local.php' : [];
    $aktif = is_array($modul) && $modulAsetAktif($modul);

    // Modul aset 1.0 belum mengenal aset inti adems/dapur: file inti tetap disalin agar layout tidak kehilangan CSS-nya.
    $kenalInti = $aktif && defined(ASET_INTI);

    // Salinan di public/asset (nama folder sebelum 2.17) tidak dipakai lagi: layout kini memakai /aset/....
    if (is_dir('public/asset/bootstrap')) {
        $hapus('public/asset/bootstrap');
    }
    if (is_dir('public/asset/dapur')) {
        $hapusSalinan(INTI_ASAL, 'public/asset/dapur');
    }

    if ($aktif) {
        $hapus(TUJUAN);
        echo 'Bootstrap dilayani modul aset (/aset/twbs/bootstrap/...); salinan di ' . TUJUAN . ' tidak diperlukan.' . PHP_EOL;
    } else {
        $hapus(TUJUAN);
        $salin('vendor/twbs/bootstrap/dist', TUJUAN);
        $salin('vendor/twbs/bootstrap-icons/font', TUJUAN . '/font');
        echo 'Bootstrap dan Bootstrap Icons disalin ke ' . TUJUAN . '.' . PHP_EOL;
    }

    if ($kenalInti) {
        $sisa = $hapusSalinan(INTI_ASAL, INTI_TUJUAN);
        echo 'File inti dilayani modul aset (/aset/adems/dapur/...); salinan di ' . INTI_TUJUAN . ' tidak diperlukan.' . PHP_EOL;
        if ($sisa > 0) {
            echo "  {$sisa} file di " . INTI_TUJUAN . ' bukan salinan file inti (atau sudah diubah), jadi dibiarkan.' . PHP_EOL;
        }
    } else {
        $salin(INTI_ASAL, INTI_TUJUAN);
        echo 'File inti ' . INTI_ASAL . ' disalin ke ' . INTI_TUJUAN . '.' . PHP_EOL;
    }

    // Dengan modul aset, folder public/aset tidak boleh tersisa: ia menutupi halaman beralamat /aset (lihat di atas).
    if ($aktif && $kenalInti && is_dir(FOLDER_ASET) && ! is_link(FOLDER_ASET)) {
        $isi = array_values(array_diff(scandir(FOLDER_ASET) ?: [], ['.', '..']));
        if ($isi === ['.gitkeep']) {
            unlink(FOLDER_ASET . '/.gitkeep');
            $isi = [];
        }
        if ($isi === []) {
            rmdir(FOLDER_ASET);
            echo 'Folder ' . FOLDER_ASET . ' kosong dan dihapus, supaya tidak menutupi halaman beralamat /aset.' . PHP_EOL;
        } else {
            echo 'PERHATIAN: folder ' . FOLDER_ASET . ' masih berisi ' . implode(', ', $isi) . '. Selama folder itu ada, web server' . PHP_EOL
                . '  menyajikannya untuk alamat /aset, sehingga halaman beralamat /aset (mis. halaman Aset di dashboard)' . PHP_EOL
                . '  tidak bisa dibuka. Pindahkan isinya (mis. menjadi aset lewat modul aset), lalu jalankan lagi perintah ini.' . PHP_EOL;
        }
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Gagal menyiapkan Bootstrap: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
