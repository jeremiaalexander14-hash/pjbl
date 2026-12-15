<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use Throwable;

class StockAnalysisController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->hasAny(['page', 'q', 'status'])) {
            session()->forget([
                'analysis_results',
                'analysis_stats',
                'analysis_summary',
                'analysis_status'
            ]);
        }

        $allResults = session('analysis_results');
        $stats = session('analysis_stats');
        $summary = session('analysis_summary');
        $statusMsg = session('analysis_status');

        $paginator = null;
        $checkedItem = null;
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        if (is_array($allResults)) {
            foreach ($allResults as $item) {
                if ($search !== '' && strcasecmp((string) $item['kode'], $search) === 0) {
                    $checkedItem = $item;
                    break;
                }
            }

            $filtered = array_values(array_filter(
                $allResults,
                function ($item) use ($statusFilter, $search) {
                    if ($statusFilter !== 'all' && $item['status'] !== $statusFilter) {
                        return false;
                    }

                    if ($search !== '') {
                        $needle = mb_strtolower($search);
                        $haystack = mb_strtolower($item['kode'] . ' ' . $item['nama']);

                        if (!str_contains($haystack, $needle)) {
                            return false;
                        }
                    }

                    return true;
                }
            ));

            if ($search !== '' && $checkedItem === null && count($filtered) === 1) {
                $checkedItem = $filtered[0];
            }

            $perPage = 50;
            $currentPage = max(1, (int) $request->query('page', 1));

            $paginator = new LengthAwarePaginator(
                array_slice($filtered, ($currentPage - 1) * $perPage, $perPage),
                count($filtered),
                $perPage,
                $currentPage,
                [
                    'path' => route('stok.index'),
                    'query' => $request->query(),
                ]
            );
        }

        return view('index', [
            'results' => $paginator,
            'checkedItem' => $checkedItem,
            'stats' => $stats,
            'summary' => $summary,
            'statusMsg' => $statusMsg,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240',
                function ($attr, $file, $fail) {
                    if (!$this->hasAllowedExtension($file)) {
                        $fail('Format file harus .xls, .xlsx, atau .csv.');
                    }
                }
            ],
        ]);

        $file = $request->file('file');

        try {
            [$rows, $method] = $this->readFileWithDetection($file, 15);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Gagal membaca file: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'filename' => $file->getClientOriginalName(),
            'method' => $method,
            'total_rows' => count($rows),
            'preview_rows' => array_slice($rows, 0, 15),
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function analyze(Request $request)
    {
        $requiredFiles = [
            'ks_lalu' => 'Laporan Koreksi Stok Bulan Lalu',
            'pembelian' => 'Laporan Pembelian Bulan Ini',
            'penjualan' => 'Laporan Penjualan Bulan Ini',
            'ks_ini' => 'Laporan Koreksi Stok Bulan Ini',
        ];

        $missingFiles = [];

        foreach ($requiredFiles as $key => $label) {
            if (!$request->hasFile($key)) {
                $missingFiles[] = $label;
            }
        }

        if (!empty($missingFiles)) {
            return back()->withErrors([
                'file' => 'Harap unggah keempat laporan terlebih dahulu. File yang belum diunggah: ' .
                    implode(', ', $missingFiles) . '.'
            ]);
        }

        $request->validate([
            'ks_lalu' => ['required', 'file', 'max:10240'],
            'pembelian' => ['required', 'file', 'max:10240'],
            'penjualan' => ['required', 'file', 'max:10240'],
            'ks_ini' => ['required', 'file', 'max:10240'],
        ], [
            '*.required' => 'Semua 4 file laporan wajib diunggah.',
            '*.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $uploads = [];

        foreach ($requiredFiles as $key => $label) {
            $file = $request->file($key);

            if (!$this->hasAllowedExtension($file)) {
                return back()->withErrors([
                    'file' => 'Format file "' . $file->getClientOriginalName() .
                        '" tidak didukung. Gunakan .xls, .xlsx, atau .csv.'
                ]);
            }

            $uploads[$key] = $file;
        }

        $startTime = hrtime(true);

        $parsed = [];
        $methods = [];

        foreach ($uploads as $key => $file) {
            try {
                [$rows, $method] = $this->readFileWithDetection($file);
                $parsed[$key] = $rows;
                $methods[$key] = $method;
            } catch (Throwable $e) {
                return back()->withErrors([
                    'file' => 'Gagal membaca file "' .
                        $file->getClientOriginalName() .
                        '": ' . $e->getMessage(),
                ]);
            }
        }

        $ringkasan = [
            'ks_lalu' => count($parsed['ks_lalu']),
            'pembelian' => count($parsed['pembelian']),
            'penjualan' => count($parsed['penjualan']),
            'ks_ini' => count($parsed['ks_ini']),
        ];

        $ekstrak = [
            'ks_lalu' => $this->extractReportData($parsed['ks_lalu'], 'koreksi'),
            'pembelian' => $this->extractReportData($parsed['pembelian'], 'transaksi'),
            'penjualan' => $this->extractReportData($parsed['penjualan'], 'transaksi'),
            'ks_ini' => $this->extractReportData($parsed['ks_ini'], 'koreksi'),
        ];

        foreach ($ekstrak as $key => $items) {
            if (count($items) === 0) {
                return back()->withErrors([
                    'file' => 'Data barang pada ' . $requiredFiles[$key] .
                        ' tidak berhasil dibaca. Periksa kolom KODE BARANG, NAMA BARANG, dan kolom jumlah.'
                ]);
            }
        }

        $ramStart = hrtime(true);

        $matchedItems = $this->matchStockItemsHashMap(
            $ekstrak['ks_lalu'],
            $ekstrak['pembelian'],
            $ekstrak['penjualan'],
            $ekstrak['ks_ini']
        );

        $normalCount = 0;
        $stokKurangCount = 0;
        $stokLebihCount = 0;

        foreach ($matchedItems as $item) {
            if ($item['status'] === 'Normal') {
                $normalCount++;
            } elseif ($item['status'] === 'Stok Kurang') {
                $stokKurangCount++;
            } elseif ($item['status'] === 'Stok Lebih') {
                $stokLebihCount++;
            }
        }

        $anomaliCount = $stokKurangCount + $stokLebihCount;

        $ramDurationSec = round(
            (hrtime(true) - $ramStart) / 1_000_000_000,
            4
        );

        $durationSec = round(
            (hrtime(true) - $startTime) / 1_000_000_000,
            4
        );

        $summary = [
            [
                'label' => 'KS Bulan Ini',
                'rows' => $ringkasan['ks_ini'],
                'items' => count($ekstrak['ks_ini']),
                'method' => $methods['ks_ini']
            ],
            [
                'label' => 'Pembelian',
                'rows' => $ringkasan['pembelian'],
                'items' => count($ekstrak['pembelian']),
                'method' => $methods['pembelian']
            ],
            [
                'label' => 'Penjualan',
                'rows' => $ringkasan['penjualan'],
                'items' => count($ekstrak['penjualan']),
                'method' => $methods['penjualan']
            ],
            [
                'label' => 'KS Bulan Lalu',
                'rows' => $ringkasan['ks_lalu'],
                'items' => count($ekstrak['ks_lalu']),
                'method' => $methods['ks_lalu']
            ],
        ];

        session([
            'analysis_results' => array_values($matchedItems),

            'analysis_status' => 'Analisis stok di RAM selesai: ' .
                count($matchedItems) .
                ' kode barang unik (matching RAM: ' .
                number_format($ramDurationSec, 4, ',', '.') .
                ' detik | total proses: ' .
                number_format($durationSec, 4, ',', '.') .
                ' detik).',

            'analysis_summary' => $summary,

            'analysis_stats' => [
                'total' => count($matchedItems),
                'normal' => $normalCount,
                'stok_kurang' => $stokKurangCount,
                'stok_lebih' => $stokLebihCount,
                'anomali' => $anomaliCount,
                'duration_ms' => round($durationSec * 1000, 2),
                'duration_sec' => $durationSec,
                'ram_sec' => $ramDurationSec,
            ],
        ]);

        return redirect()->route('stok.index', ['page' => 1]);
    }

    public function export(Request $request)
    {
        $allResults = session('analysis_results');

        if (!is_array($allResults) || empty($allResults)) {
            return redirect()->route('stok.index')->withErrors([
                'file' => 'Belum ada hasil analisis untuk diekspor.'
            ]);
        }

        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $filtered = array_filter(
            $allResults,
            function ($item) use ($statusFilter, $search) {
                if ($statusFilter !== 'all' && $item['status'] !== $statusFilter) {
                    return false;
                }

                if ($search !== '') {
                    $needle = mb_strtolower($search);
                    $haystack = mb_strtolower($item['kode'] . ' ' . $item['nama']);

                    if (!str_contains($haystack, $needle)) {
                        return false;
                    }
                }

                return true;
            }
        );

        $filename = 'hasil-analisis-stok-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($filtered) {
            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Kode Barang',
                'Nama Barang',
                'KS Bulan Lalu',
                'Pembelian',
                'Penjualan',
                'Stok Seharusnya',
                'Stok Bulan Ini',
                'Selisih',
                'Status',
            ], ';');

            foreach ($filtered as $item) {
                fputcsv($output, [
                    $item['kode'],
                    $item['nama'],
                    $item['ks_lalu'],
                    $item['pembelian'],
                    $item['penjualan'],
                    $item['stok_seharusnya'],
                    $item['ks_ini'],
                    $item['selisih'],
                    $item['status'],
                ], ';');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function hasAllowedExtension($file): bool
    {
        if (!$file instanceof UploadedFile) {
            return false;
        }

        $ext = strtolower((string) $file->getClientOriginalExtension());

        return in_array($ext, ['xls', 'xlsx', 'csv'], true);
    }

    private function readFileWithDetection(
        UploadedFile $uploadedFile,
        ?int $maxRows = null
    ): array {
        $path = $uploadedFile->getRealPath();

        if (!$path || !is_readable($path)) {
            throw new RuntimeException('File sementara tidak dapat diakses.');
        }

        $raw = (string) @file_get_contents($path);

        if ($raw === '') {
            throw new RuntimeException('File kosong.');
        }

        if ($this->isBiff2Binary($raw)) {
            return [$this->parseBiff2($raw, $maxRows), 'BIFF2-unpack'];
        }

        try {
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($path);

            return [
                $spreadsheet->getActiveSheet()->toArray(null, true, true, false),
                'PhpSpreadsheet-RO'
            ];
        } catch (Throwable $e) {
            // Coba parser cadangan.
        }

        $sample = strtolower(substr($raw, 0, 4096));

        if (
            str_contains($sample, '<html') ||
            str_contains($sample, '<table') ||
            str_contains($sample, '<!doctype html')
        ) {
            $reader = IOFactory::createReader('Html');
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($path);

            return [
                $spreadsheet->getActiveSheet()->toArray(null, true, true, false),
                'HTML-RO'
            ];
        }

        $rows = $this->parseDelimitedText($raw);

        if (!empty($rows)) {
            return [$rows, 'Delimited-RO'];
        }

        throw new RuntimeException(
            'Format isi file tidak dikenali sebagai spreadsheet/tabel yang valid.'
        );
    }

    private function isBiff2Binary(string $raw): bool
    {
        if (strlen($raw) < 4) {
            return false;
        }

        if (substr($raw, 0, 8) === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1") {
            return false;
        }

        $header = unpack('vopcode/vlength', substr($raw, 0, 4));
        $opcode = (int) ($header['opcode'] ?? 0);

        return in_array($opcode, [0x0009, 0x0209, 0x0409, 0x0809], true);
    }

    private function parseBiff2(
        string $raw,
        ?int $maxRowsLimit = null
    ): array {
        $offset = 0;
        $totalLen = strlen($raw);
        $grid = [];
        $maxRow = -1;
        $maxCol = -1;

        while ($offset + 4 <= $totalLen) {
            $header = unpack('vopcode/vlength', $raw, $offset);

            $opcode = (int) ($header['opcode'] ?? 0);
            $length = (int) ($header['length'] ?? 0);

            $dataOffset = $offset + 4;
            $offset = $dataOffset + $length;

            if ($offset > $totalLen) {
                break;
            }

            if ($opcode === 0x000A) {
                break;
            }

            if ($maxRowsLimit !== null && $maxRow >= $maxRowsLimit) {
                break;
            }

            /*
             * BIFF2 LABEL
             * Row       = 2 byte
             * Column    = 2 byte
             * Attribute = 3 byte
             * Text len  = 1 byte (indeks 7)
             * Text      = mulai offset 8
             */
            if ($opcode === 0x0004 && $length >= 8) {
                $meta = unpack('vrow/vcol/C3attr/Clen', $raw, $dataOffset);

                $r = (int) $meta['row'];
                $c = (int) $meta['col'];

                $textLength = (int) $meta['len'];
                $text = substr($raw, $dataOffset + 8, $textLength);

                $grid[$r][$c] = $this->normalizeBiffString($text);

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);

                continue;
            }

            if ($opcode === 0x0204 && $length >= 8) {
                $meta = unpack('vrow/vcol/vxf/vlen', $raw, $dataOffset);

                $r = (int) $meta['row'];
                $c = (int) $meta['col'];

                $text = substr($raw, $dataOffset + 8, (int) $meta['len']);

                $grid[$r][$c] = $this->normalizeBiffString($text);

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);

                continue;
            }

            if ($opcode === 0x0003 && $length >= 15) {
                $meta = unpack('vrow/vcol/C3attr/dval', $raw, $dataOffset);

                $r = (int) $meta['row'];
                $c = (int) $meta['col'];
                $value = (float) $meta['val'];

                $grid[$r][$c] = (
                    floor($value) === $value &&
                    abs($value) < PHP_INT_MAX
                ) ? (int) $value : $value;

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);

                continue;
            }

            if ($opcode === 0x0203 && $length >= 14) {
                $meta = unpack('vrow/vcol/vxf/dval', $raw, $dataOffset);

                $r = (int) $meta['row'];
                $c = (int) $meta['col'];
                $value = (float) $meta['val'];

                $grid[$r][$c] = (
                    floor($value) === $value &&
                    abs($value) < PHP_INT_MAX
                ) ? (int) $value : $value;

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);

                continue;
            }

            if ($opcode === 0x027E && $length >= 10) {
                $cell = unpack('vrow/vcol/vxf/Vrk', $raw, $dataOffset);

                $r = (int) $cell['row'];
                $c = (int) $cell['col'];
                $rk = (int) $cell['rk'];

                if (($rk & 0x02) !== 0) {
                    $value = $rk >> 2;

                    if ($value & 0x20000000) {
                        $value -= 0x40000000;
                    }
                } else {
                    $d = unpack('dval', pack('V2', 0, $rk & 0xFFFFFFFC));
                    $value = (float) ($d['val'] ?? 0);
                }

                if (($rk & 0x01) !== 0) {
                    $value /= 100;
                }

                $grid[$r][$c] = (
                    is_float($value) &&
                    floor($value) === $value &&
                    abs($value) < PHP_INT_MAX
                ) ? (int) $value : $value;

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);

                continue;
            }

            if (($opcode === 0x0002 || $opcode === 0x0202) && $length >= 9) {
                $cell = unpack('vrow/vcol/C3attr/vval', $raw, $dataOffset);

                $r = (int) $cell['row'];
                $c = (int) $cell['col'];

                $grid[$r][$c] = (int) $cell['val'];

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);

                continue;
            }

            if (($opcode === 0x0005 || $opcode === 0x0205) && $length >= 9) {
                $cell = unpack('vrow/vcol/C3attr/Cval/CisErr', $raw, $dataOffset);

                $r = (int) $cell['row'];
                $c = (int) $cell['col'];

                $grid[$r][$c] = ((int) $cell['isErr'] === 1)
                    ? '#ERR(' . (int) $cell['val'] . ')'
                    : ((int) $cell['val'] === 1);

                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);
            }
        }

        if ($maxRow < 0 || $maxCol < 0 || empty($grid)) {
            return [];
        }

        $lastRow = $maxRowsLimit !== null
            ? min($maxRow, $maxRowsLimit - 1)
            : $maxRow;

        $rows = [];

        for ($r = 0; $r <= $lastRow; $r++) {
            $rowOut = [];

            for ($c = 0; $c <= $maxCol; $c++) {
                $rowOut[] = $grid[$r][$c] ?? null;
            }

            $rows[] = $rowOut;
        }

        return $rows;
    }

    private function normalizeBiffString(string $text): string
    {
        if ($text === '') {
            return '';
        }

        if (mb_check_encoding($text, 'UTF-8')) {
            return $text;
        }

        $converted = @iconv('Windows-1252', 'UTF-8//IGNORE', $text);

        return is_string($converted) ? $converted : $text;
    }

    private function parseDelimitedText(string $raw): array
    {
        $trimmed = trim($raw);

        if ($trimmed === '') {
            return [];
        }

        $clean = preg_replace('/^\xEF\xBB\xBF/', '', $trimmed) ?? $trimmed;
        $lines = preg_split('/\r\n|\r|\n/', $clean) ?: [];

        if (empty($lines)) {
            return [];
        }

        $sample = implode("\n", array_slice($lines, 0, 10));

        $delimiters = ["\t", ';', ',', '|'];
        $bestDelimiter = ',';
        $bestScore = -1;

        foreach ($delimiters as $delimiter) {
            $score = substr_count($sample, $delimiter);

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestDelimiter = $delimiter;
            }
        }

        $rows = [];

        foreach ($lines as $line) {
            if (trim($line) !== '') {
                $rows[] = str_getcsv($line, $bestDelimiter);
            }
        }

        return $rows;
    }

    private function extractReportData(
        array $rows,
        string $type
    ): array {
        $headerIdx = null;
        $colMap = [];

        foreach ($rows as $idx => $row) {
            if (!is_array($row)) {
                continue;
            }

            $normalized = array_map(
                fn ($value) => $this->normalizeHeader((string) $value),
                $row
            );

            $kodeCol = array_search('KODE BARANG', $normalized, true);

            if ($kodeCol === false) {
                continue;
            }

            $headerIdx = $idx;
            $colMap['kode'] = $kodeCol;

            $colMap['nama'] = array_search(
                'NAMA BARANG',
                $normalized,
                true
            );

            if ($type === 'koreksi') {
                $colMap['qty'] = array_search('FISIK', $normalized, true);

                if ($colMap['qty'] === false) {
                    $colMap['qty'] = array_search('AWAL', $normalized, true);
                }
            } else {
                foreach (['QTY', 'KUANTITAS', 'JUMLAH'] as $header) {
                    $found = array_search($header, $normalized, true);

                    if ($found !== false) {
                        $colMap['qty'] = $found;
                        break;
                    }
                }
            }

            break;
        }

        if ($headerIdx === null || !isset($colMap['kode'])) {
            return [];
        }

        $items = [];

        foreach ($rows as $i => $row) {
            if ($i <= $headerIdx || !is_array($row)) {
                continue;
            }

            $kode = trim((string) ($row[$colMap['kode']] ?? ''));

            if ($kode === '' || strtoupper($kode) === 'TOTAL') {
                continue;
            }

            $nama = '';

            if ($colMap['nama'] !== false && $colMap['nama'] !== null) {
                $nama = trim((string) ($row[$colMap['nama']] ?? ''));
            }

            $qtyIndex = $colMap['qty'] ?? false;
            $qty = $qtyIndex !== false
                ? $this->parseQuantity($row[$qtyIndex] ?? 0)
                : 0.0;

            if ($type === 'koreksi') {
                $items[$kode] = [
                    'kode' => $kode,
                    'nama' => $nama,
                    'qty' => $qty,
                ];
            } else {
                if (!isset($items[$kode])) {
                    $items[$kode] = [
                        'kode' => $kode,
                        'nama' => $nama,
                        'qty' => 0.0,
                    ];
                }

                $items[$kode]['qty'] += $qty;

                if ($items[$kode]['nama'] === '' && $nama !== '') {
                    $items[$kode]['nama'] = $nama;
                }
            }
        }

        return $items;
    }

    private function normalizeHeader(string $value): string
    {
        $value = mb_strtoupper(trim($value));
        $value = preg_replace('/\s+/', ' ', $value) ?? $value;

        return trim($value, " \t\n\r\0\x0B:");
    }

    private function parseQuantity($value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $value = trim((string) $value);

        if ($value === '') {
            return 0.0;
        }

        $clean = preg_replace('/[^0-9,.\-]/', '', $value) ?? '';

        if (str_contains($clean, ',') && str_contains($clean, '.')) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (str_contains($clean, ',')) {
            $clean = str_replace(',', '.', $clean);
        }

        return is_numeric($clean) ? (float) $clean : 0.0;
    }

    private function matchStockItemsHashMap(
        array $ksLalu,
        array $pembelian,
        array $penjualan,
        array $ksIni
    ): array {
        $allCodes = array_keys(
            $ksLalu + $pembelian + $penjualan + $ksIni
        );

        $matched = [];

        foreach ($allCodes as $kode) {
            $nama = $ksIni[$kode]['nama']
                ?? $ksLalu[$kode]['nama']
                ?? $penjualan[$kode]['nama']
                ?? $pembelian[$kode]['nama']
                ?? '';

            $ksLaluQty = (float) ($ksLalu[$kode]['qty'] ?? 0);
            $pembelianQty = (float) ($pembelian[$kode]['qty'] ?? 0);
            $penjualanQty = (float) ($penjualan[$kode]['qty'] ?? 0);
            $ksIniQty = (float) ($ksIni[$kode]['qty'] ?? 0);

            $stokSeharusnya = $ksLaluQty + $pembelianQty - $penjualanQty;
            $selisih = $stokSeharusnya - $ksIniQty;

            if (abs($selisih) < 0.0001) {
                $selisih = 0.0;
            }

            if ($selisih == 0.0) {
                $status = 'Normal';
            } elseif ($selisih > 0) {
                $status = 'Stok Kurang';
            } else {
                $status = 'Stok Lebih';
            }

            $matched[$kode] = [
                'kode' => $kode,
                'nama' => $nama,
                'ks_lalu' => $ksLaluQty,
                'pembelian' => $pembelianQty,
                'penjualan' => $penjualanQty,
                'stok_seharusnya' => $stokSeharusnya,
                'ks_ini' => $ksIniQty,
                'selisih' => $selisih,
                'status' => $status,
            ];
        }

        return $matched;
    }
}
