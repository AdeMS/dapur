# Menyimpan data

## Tabel dipasang, bukan dibuat dengan tangan

Modul menuliskan **keadaan akhir** tabelnya dalam satu kelas. Perintah `php dapur pasang` membandingkannya dengan isi database dan hanya menambahkan yang kurang. Pengelola cukup mengingat satu perintah untuk semua modul.

Konsepnya mirip *migration* di kerangka kerja lain, dengan satu perbedaan: Anda tidak menulis urutan perubahan dari versi ke versi, melainkan bentuk yang diinginkan.

```php
namespace Toko;

use AdeMS\Dapur\Database\KonteksSkema;
use AdeMS\Dapur\Database\SkemaModul;

final class TokoSkema implements SkemaModul
{
    public function nama(): string  { return 'toko'; }
    public function paket(): string { return 'contoh/toko'; }
    public function butuh(): array  { return ['user']; }

    public function tabel(KonteksSkema $k): array
    {
        $barang = $k->tabel('toko_barang');
        $user   = $k->tabel('user');

        // SQLite menulis kolom nomor dengan cara lain; selebihnya sama.
        $sqlite = $k->platform === KonteksSkema::SQLITE;
        $id     = $sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY';
        $rujuk  = $sqlite ? 'INTEGER' : 'BIGINT UNSIGNED';

        return [
            $barang => $k->tabelSql("CREATE TABLE {$k->kutip($barang)} (
                id {$id},
                kode CHAR(22) NOT NULL,
                nama VARCHAR(190) NOT NULL,
                harga BIGINT NOT NULL DEFAULT 0,
                dibuat_oleh {$rujuk} NULL,
                dibuat_pada DATETIME NOT NULL,
                CONSTRAINT {$k->kutip($barang . '_kode_unik')} UNIQUE (kode),
                CONSTRAINT {$k->kutip($barang . '_oleh_fk')} FOREIGN KEY (dibuat_oleh)
                    REFERENCES {$k->kutip($user)} (id) ON DELETE SET NULL
            )"),
        ];
    }

    public function kolom(KonteksSkema $k): array   { return []; }
    public function indeks(KonteksSkema $k): array  { return []; }
    public function langkah(KonteksSkema $k): array { return []; }
}
```

| Bagian | Isinya | Dijalankan |
|---|---|---|
| `tabel()` | `CREATE TABLE` tiap tabel | Bila tabel belum ada |
| `kolom()` | Kolom yang datang di versi berikutnya | Bila kolom belum ada |
| `indeks()` | Indeks tambahan | Bila indeks belum ada |
| `langkah()` | Perubahan **data** yang cukup sekali, bernama tetap | Bila belum tercatat |

Daftarkan kelasnya di `ConfigProvider`: `'dapur' => ['skema' => [TokoSkema::class]]`.

Contoh lengkap dengan tiap database ada di [README adems/dapur-database](https://github.com/AdeMS/dapur-database#membuat-skema-untuk-modul-anda).

## Aturan yang membuat pasang aman

- **Tidak ada yang dihapus.** `pasang` tidak pernah membuang tabel atau kolom, dan tidak mengubah tipe kolom.
- **Kolom baru harus boleh kosong atau punya nilai bawaan**, karena baris lama sudah ada.
- **Kolom baru ditulis di dua tempat**: di `CREATE TABLE` untuk pemasangan baru, dan di `kolom()` untuk pemasangan lama.
- **Nama langkah tidak boleh diganti** sesudah dirilis. Nama itulah yang dicatat sebagai "sudah dijalankan".
- **Langkah harus aman diulang.** Tulis sebagai "isi yang masih kosong", bukan "isi semuanya".

## Nama tabel

Pemasangan bisa memberi awalan pada semua tabel, misalnya `xyz_`. Di dalam skema, `$k->tabel('toko_barang')` sudah menambahkannya. Di kode yang berjalan, baca awalan yang sama dari konfigurasi:

```php
$awalan = $config['database']['awalan_tabel'] ?? '';
$tabel  = $awalan . 'toko_barang';
```

Kebiasaannya, satu kelas kecil bernama `NamaTabel` menyimpan semua nama tabel modul, sehingga awalan hanya dibaca di satu tempat.

## Membaca dan menulis

Ambil koneksi dari container, lalu jalankan kueri dengan nilai sebagai parameter:

```php
use Laminas\Db\Adapter\AdapterInterface;

final class KelolaToko
{
    public function __construct(private readonly AdapterInterface $db, private readonly string $tabel)
    {
    }

    public function daftar(): array
    {
        $q = $this->db->getPlatform()->quoteIdentifier($this->tabel);

        return iterator_to_array($this->db->query("SELECT kode, nama, harga FROM $q ORDER BY nama", []));
    }

    public function tambah(string $nama, int $userId): void
    {
        $q = $this->db->getPlatform()->quoteIdentifier($this->tabel);

        $this->db->query(
            "INSERT INTO $q (kode, nama, dibuat_oleh, dibuat_pada) VALUES (?, ?, ?, ?)",
            [self::kodeBaru(), $nama, $userId, gmdate('Y-m-d H:i:s')],
        );
    }
}
```

> [!WARNING]
> Nilai dari pemakai **selalu** dikirim lewat tanda `?`, tidak pernah disambung ke teks kueri. Menyambung teks membuka celah *SQL injection*: isian seperti `'; DROP TABLE ...` ikut dijalankan sebagai perintah.

Dapur memakai [laminas-db](https://docs.laminas.dev/laminas-db/). Anda boleh memakai pembangun kuerinya, tetapi kueri SQL biasa lebih mudah dibaca pemula dan sudah cukup untuk hampir semua kebutuhan.

## Taruh aturan di satu kelas

Perhatikan handler di halaman sebelumnya tidak menulis SQL. Ia memanggil `KelolaToko`. Pembagian ini bukan sekadar kerapian:

- aturan ("nama tidak boleh kosong", "harga tidak boleh minus") berlaku dari mana pun data ditulis: halaman, perintah terminal, atau modul lain;
- kelas itu bisa diuji tanpa browser;
- handler tetap pendek, isinya hanya membaca permintaan dan memilih jawaban.

## Tiga kesepakatan tentang isi kolom

Semua modul Dapur mengikuti ini, sehingga data antar modul bisa dipakai bersama.

**Uang disimpan sebagai bilangan bulat dalam sen.** Rp12.500 ditulis `1250000` di kolom `BIGINT`. Bilangan pecahan (`float`) tidak bisa menyimpan desimal dengan tepat: di PHP, `0.1 + 0.2` tidak sama persis dengan `0.3`, dan selisih kecil itu menumpuk saat dijumlahkan.

**Waktu disimpan dalam UTC.** Kolom `DATETIME` diisi `gmdate('Y-m-d H:i:s')`, lalu diubah ke zona waktu pemakai saat ditampilkan. Dengan begitu data tetap benar walau server pindah zona. Kolom `DATE`, seperti tanggal lahir atau tanggal transaksi, ditulis apa adanya.

**Kolom yang menunjuk akun diberi foreign key.** Untuk "milik siapa" pakai `ON DELETE CASCADE`; untuk "dibuat oleh siapa" pakai `ON DELETE SET NULL`. Foreign key ini juga yang dibaca Dapur saat dua akun digabungkan. Lihat [Kait ke modul lain](kait.md).

## Tiga database

Dapur berjalan di MySQL atau MariaDB, PostgreSQL, dan SQLite. Supaya modul Anda juga begitu:

- tulis struktur tabel dengan gaya MySQL lewat `$k->tabelSql()`, yang menerjemahkannya untuk PostgreSQL. Untuk SQLite cukup bedakan kolom nomornya, seperti contoh di atas;
- tulis kueri dengan SQL baku, tanpa fungsi khas satu database;
- untuk nomor baris yang baru ditambahkan, pakai `AdeMS\Dapur\Database\IdBaru::dari($db)`.

Uji dengan SQLite di memori cepat dan tidak butuh server. Sebelum merilis, jalankan uji yang sama di database yang dipakai pemasangan sungguhan.

Selanjutnya: [Tampilan](tampilan.md).
