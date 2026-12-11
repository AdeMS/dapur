<?php

declare(strict_types=1);

namespace App\Modul;

use RuntimeException;

/** Kesalahan perintah modul yang pesannya ditampilkan ke pengguna (nama tidak dikenal, berkas tidak bisa diubah). */
final class GagalModul extends RuntimeException
{
}
