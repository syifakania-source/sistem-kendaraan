<?php

namespace App\Support;

use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;

class KendaraanExcel
{
    public const FILE    = 'data_kendaraan.xlsx';
    public const HEADERS = ['kode_unit', 'nama_kendaraan', 'plat_nomor', 'kapasitas', 'jenis_bbm', 'status', 'keterangan'];
    public const STATUS  = ['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'terlambat' => 'Terlambat', 'perawatan' => 'Perawatan'];
    public const BBM     = ['Bensin', 'Pertamax', 'Solar', 'Dexlite', 'Hybrid', 'Listrik'];
    public const MAX_BARIS_IMPORT = 2000;

    // Plat nomor di bawah hanya contoh. Ganti lewat halaman atau file Excel.
    private const SEED = [
        ['KND-001', 'Toyota Innova Zenix',      'DA 1101 AA', 7,  'Hybrid',   'tersedia',  'Unit direksi dan tamu penting'],
        ['KND-002', 'Toyota Avanza',            'DA 1102 AB', 7,  'Bensin',   'dipinjam',  'Operasional harian'],
        ['KND-003', 'Daihatsu HiAce Commuter',  'DA 1103 AC', 15, 'Solar',    'tersedia',  'Antar-jemput rombongan'],
        ['KND-004', 'Mitsubishi Xpander',       'DA 1104 AD', 7,  'Bensin',   'terlambat', 'Belum kembali dari luar kota'],
        ['KND-005', 'Isuzu Elf NMR',            'DA 1105 AE', 3,  'Solar',    'perawatan', 'Servis berkala'],
        ['KND-006', 'Honda Brio Satya',         'DA 1106 AF', 5,  'Bensin',   'tersedia',  'Perjalanan dinas dalam kota'],
    ];

    public static function path(): string
    {
        return storage_path('app/' . self::FILE);
    }

    /** Buat file otomatis (header + 6 data awal) jika belum ada. */
    public static function ensureExists(): void
    {
        if (is_file(self::path())) {
            return;
        }

        self::withLock(function () {
            if (! is_file(self::path())) {
                self::save(self::seedRows());
            }
        });
    }

    /** Baca semua baris langsung dari file Excel. */
    public static function all(): array
    {
        self::ensureExists();

        return self::readFile(self::path());
    }

    public static function stats(?array $rows = null): array
    {
        $rows ??= self::all();
        $hitung = fn (string $s) => count(array_filter($rows, fn ($r) => $r['status'] === $s));

        return [
            'total'     => count($rows),
            'tersedia'  => $hitung('tersedia'),
            'dipinjam'  => $hitung('dipinjam'),
            'terlambat' => $hitung('terlambat'),
            'perawatan' => $hitung('perawatan'),
        ];
    }

    /** Kendaraan berstatus Tersedia, untuk dropdown form peminjam. */
    public static function tersedia(): array
    {
        return array_values(array_filter(self::all(), fn ($r) => $r['status'] === 'tersedia'));
    }

    /** Cari satu kendaraan berdasarkan kode unit (mis. KND-002). Null jika tidak ada. */
    public static function cariByKode(string $kode): ?array
    {
        foreach (self::all() as $r) {
            if ($r['kode_unit'] === $kode) {
                return $r;
            }
        }

        return null;
    }

    /** Label yang disimpan di peminjamen.kendaraan dan ditampilkan ke pengguna. */
    public static function label(array $r): string
    {
        return $r['nama_kendaraan'] . ' · ' . $r['plat_nomor'];
    }

    public static function add(array $data): array
    {
        return self::withLock(function () use ($data) {
            $rows = self::current();
            $row  = self::normalize($data);

            if (self::platTerpakai($rows, $row['plat_nomor'])) {
                throw new InvalidArgumentException('Plat nomor ini sudah terdaftar.');
            }

            $row['kode_unit'] = self::nextKode($rows);
            $rows[] = $row;
            self::save($rows);

            return $row;
        });
    }

    public static function update(string $kode, array $data): array
    {
        return self::withLock(function () use ($kode, $data) {
            $rows = self::current();
            $idx  = self::cari($rows, $kode);
            $row  = self::normalize($data);

            if (self::platTerpakai($rows, $row['plat_nomor'], $kode)) {
                throw new InvalidArgumentException('Plat nomor ini sudah terdaftar.');
            }

            $row['kode_unit'] = $kode;
            $rows[$idx] = $row;
            self::save($rows);

            return $row;
        });
    }

    public static function setStatus(string $kode, string $status): void
    {
        self::withLock(function () use ($kode, $status) {
            $rows = self::current();
            $idx  = self::cari($rows, $kode);
            $rows[$idx]['status'] = array_key_exists($status, self::STATUS) ? $status : 'tersedia';
            self::save($rows);
        });
    }

    public static function delete(string $kode): array
    {
        return self::withLock(function () use ($kode) {
            $rows = self::current();
            $idx  = self::cari($rows, $kode);
            $row  = $rows[$idx];

            if (in_array($row['status'], ['dipinjam', 'terlambat'], true)) {
                throw new InvalidArgumentException('Kendaraan sedang dipinjam atau terlambat, tidak bisa dihapus.');
            }

            unset($rows[$idx]);
            self::save(array_values($rows));

            return $row;
        });
    }

    /**
     * Import file .xlsx. $mode: 'tambah' (gabung) atau 'ganti' (timpa semua).
     * Return ['added' => int, 'skipped' => string[]].
     */
    public static function import(string $file, string $mode): array
    {
        return self::withLock(function () use ($file, $mode) {
            $incoming = self::readFile($file);

            if (count($incoming) > self::MAX_BARIS_IMPORT) {
                throw new InvalidArgumentException('Maksimal ' . self::MAX_BARIS_IMPORT . ' baris per import.');
            }

            $rows    = $mode === 'ganti' ? [] : self::current();
            $added   = 0;
            $skipped = [];

            foreach ($incoming as $n => $raw) {
                $row  = self::normalize($raw);
                $nomor = $n + 1;

                if ($row['nama_kendaraan'] === '' || $row['plat_nomor'] === '') {
                    $skipped[] = "Data ke-{$nomor}: nama kendaraan atau plat nomor kosong.";
                    continue;
                }
                if (self::platTerpakai($rows, $row['plat_nomor'])) {
                    $skipped[] = "Data ke-{$nomor}: plat {$row['plat_nomor']} sudah ada.";
                    continue;
                }
                if ($row['kode_unit'] === '' || self::cariAtauNull($rows, $row['kode_unit']) !== null) {
                    $row['kode_unit'] = self::nextKode($rows);
                }

                $rows[] = $row;
                $added++;
            }

            if ($mode === 'ganti' && $added === 0) {
                throw new InvalidArgumentException('Tidak ada baris valid di file. Data lama tidak diubah.');
            }
            if ($added > 0 || $mode === 'ganti') {
                self::save($rows);
            }

            return ['added' => $added, 'skipped' => $skipped];
        });
    }

    public static function normalizePlat(string $plat): string
    {
        return strtoupper(preg_replace('/\s+/', ' ', trim($plat)));
    }

    // ------------------------------------------------------------------

    private static function seedRows(): array
    {
        return array_map(fn ($r) => array_combine(self::HEADERS, $r), self::SEED);
    }

    /** Baris saat ini (untuk dipakai di dalam kunci; tidak memanggil kunci lagi). */
    private static function current(): array
    {
        return is_file(self::path()) ? self::readFile(self::path()) : self::seedRows();
    }

    private static function readFile(string $file): array
    {
        $reader = IOFactory::createReader('Xlsx');
        $reader->setReadDataOnly(true);

        try {
            $sheet = $reader->load($file)->getActiveSheet();
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('File tidak bisa dibaca. Pastikan formatnya .xlsx yang valid.');
        }

        $data = $sheet->toArray(null, false, false, false);
        if (! $data) {
            return [];
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($data));

        foreach (['nama_kendaraan', 'plat_nomor'] as $wajib) {
            if (! in_array($wajib, $header, true)) {
                throw new InvalidArgumentException("Header kolom \"{$wajib}\" tidak ditemukan di baris pertama file.");
            }
        }

        $rows = [];
        foreach ($data as $line) {
            $row = [];
            foreach (self::HEADERS as $kolom) {
                $i = array_search($kolom, $header, true);
                $row[$kolom] = $i === false ? '' : ($line[$i] ?? '');
            }
            $row = self::normalize($row);

            if ($row['nama_kendaraan'] === '' && $row['plat_nomor'] === '') {
                continue;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    private static function normalize(array $r): array
    {
        $status = strtolower(trim((string) ($r['status'] ?? '')));
        $bbmIn  = trim((string) ($r['jenis_bbm'] ?? ''));
        $bbm    = collect(self::BBM)->first(fn ($o) => strcasecmp($o, $bbmIn) === 0) ?? 'Bensin';

        return [
            'kode_unit'      => strtoupper(trim((string) ($r['kode_unit'] ?? ''))),
            'nama_kendaraan' => trim((string) ($r['nama_kendaraan'] ?? '')),
            'plat_nomor'     => self::normalizePlat((string) ($r['plat_nomor'] ?? '')),
            'kapasitas'      => min(60, max(1, (int) ($r['kapasitas'] ?? 1))),
            'jenis_bbm'      => $bbm,
            'status'         => array_key_exists($status, self::STATUS) ? $status : 'tersedia',
            'keterangan'     => trim((string) ($r['keterangan'] ?? '')),
        ];
    }

    private static function platTerpakai(array $rows, string $plat, ?string $kecualiKode = null): bool
    {
        foreach ($rows as $r) {
            if ($r['plat_nomor'] === $plat && $r['kode_unit'] !== $kecualiKode) {
                return true;
            }
        }

        return false;
    }

    private static function cariAtauNull(array $rows, string $kode): ?int
    {
        foreach ($rows as $i => $r) {
            if ($r['kode_unit'] === $kode) {
                return $i;
            }
        }

        return null;
    }

    private static function cari(array $rows, string $kode): int
    {
        $idx = self::cariAtauNull($rows, $kode);
        if ($idx === null) {
            throw new InvalidArgumentException('Kendaraan tidak ditemukan di file Excel.');
        }

        return $idx;
    }

    private static function nextKode(array $rows): string
    {
        $maks = 0;
        foreach ($rows as $r) {
            if (preg_match('/(\d+)$/', $r['kode_unit'], $m)) {
                $maks = max($maks, (int) $m[1]);
            }
        }

        return sprintf('KND-%03d', $maks + 1);
    }

    private static function save(array $rows): void
    {
        $book  = new Spreadsheet();
        $sheet = $book->getActiveSheet();
        $sheet->setTitle('Kendaraan');

        foreach (self::HEADERS as $i => $h) {
            $sheet->setCellValueExplicit(Coordinate::stringFromColumnIndex($i + 1) . '1', $h, DataType::TYPE_STRING);
        }

        foreach (array_values($rows) as $n => $row) {
            $baris = $n + 2;
            foreach (self::HEADERS as $i => $h) {
                $sel = Coordinate::stringFromColumnIndex($i + 1) . $baris;
                if ($h === 'kapasitas') {
                    $sheet->setCellValueExplicit($sel, (int) $row[$h], DataType::TYPE_NUMERIC);
                } else {
                    // Selalu disimpan sebagai teks agar isi sel tidak dibaca Excel sebagai rumus
                    $sheet->setCellValueExplicit($sel, (string) $row[$h], DataType::TYPE_STRING);
                }
            }
        }

        $head = $sheet->getStyle('A1:G1');
        $head->getFont()->setBold(true);
        $head->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F0A862');
        foreach (range('A', 'G') as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }
        $sheet->freezePane('A2');

        $tujuan = self::path();
        $tmp    = $tujuan . '.tmp';

        (new Xlsx($book))->save($tmp);

        if (! @rename($tmp, $tujuan)) {
            if (! @copy($tmp, $tujuan)) {
                @unlink($tmp);
                throw new RuntimeException('Tidak bisa menulis ke file Excel (mungkin sedang dibuka di Excel).');
            }
            @unlink($tmp);
        }
    }

    private static function withLock(callable $fn)
    {
        $dir = dirname(self::path());
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $h = fopen($dir . '/data_kendaraan.lock', 'c');
        flock($h, LOCK_EX);

        try {
            return $fn();
        } finally {
            flock($h, LOCK_UN);
            fclose($h);
        }
    }
}                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               