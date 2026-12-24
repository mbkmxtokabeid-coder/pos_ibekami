<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Pembelian;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PembelianCsvImportService
{
    public const HEADERS = [
        'nomor_inv',
        'tanggal',
        'tanggal_jto',
        'nama_budget',
        'status',
        'terbayar',
        'deskripsi',
        'qty',
        'satuan',
        'harga_barang',
    ];

    public const VALID_STATUSES = [
        'lunas' => 'Lunas',
        'belum lunas' => 'Belum Lunas',
        'pending' => 'Pending',
    ];

    /**
     * Ambil daftar budget aktif. Budget yang pernah dipakai vendor ini diprioritaskan di atas.
     */
    public function getRelevantBudgets(Vendor $vendor): Collection
    {
        $usedBudgetIds = Pembelian::where('id_vendor', $vendor->id)
            ->whereNotNull('anggaran')
            ->distinct()
            ->pluck('anggaran')
            ->map(fn ($id) => (int) $id)
            ->all();

        $budgets = Budget::select('id', 'nama_budget', 'anggaran', 'tanggal')
            ->orderBy('nama_budget')
            ->get();

        return $budgets->map(function (Budget $b) use ($usedBudgetIds) {
            $b->used_by_vendor = in_array((int) $b->id, $usedBudgetIds, true);
            return $b;
        })->sortBy([
            fn ($a, $b) => ($b->used_by_vendor <=> $a->used_by_vendor),
            fn ($a, $b) => strcasecmp((string) $a->nama_budget, (string) $b->nama_budget),
        ])->values();
    }

    /**
     * Buat konten template CSV dinamis (UTF-8 BOM, delimiter koma, contoh data realistis).
     */
    public function generateTemplateCsv(Vendor $vendor): string
    {
        $budgets = $this->getRelevantBudgets($vendor);
        $sampleBudget = $budgets->first()?->nama_budget ?? 'NAMA_BUDGET_VALID';
        $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $jto = Carbon::now('Asia/Jakarta')->addDays(14)->format('Y-m-d');

        $handle = fopen('php://temp', 'r+');
        // UTF-8 BOM agar Excel langsung membaca karakter UTF-8 dengan benar
        fwrite($handle, "\xEF\xBB\xBF");

        // Baris 1: Header kolom wajib
        fputcsv($handle, self::HEADERS, ',');

        // Baris 2: Panduan singkat (diawali # agar otomatis dilewati saat upload)
        $guide = '# PANDUAN: tanggal/tanggal_jto format YYYY-MM-DD (pakai ="YYYY-MM-DD" agar tidak diubah otomatis oleh Excel) | status: Lunas / Belum Lunas / Pending | nama_budget harus sesuai daftar referensi di bawah (copy-paste) | angka terbayar & harga_barang tanpa simbol Rp | baris diawali # dan baris kosong diabaikan | Hapus/ubah prefix CONTOH- sebelum import | Jika Excel lokal memakai titik koma (;) sistem tetap mendukung saat upload.';
        fwrite($handle, $guide . "\r\n");

        // Contoh 1: single-item per nomor_inv (Lunas)
        fputcsv($handle, [
            'CONTOH-INV-001',
            '="' . $today . '"',
            '="' . $today . '"',
            $sampleBudget,
            'Lunas',
            0,
            'Pembelian Contoh 1 Item (Hapus atau ubah sebelum import)',
            2,
            'pcs',
            50000,
        ], ',');

        // Contoh 2: multi-item dalam 1 nomor_inv (Belum Lunas)
        fputcsv($handle, [
            'CONTOH-INV-002',
            '="' . $today . '"',
            '="' . $jto . '"',
            $sampleBudget,
            'Belum Lunas',
            100000,
            'Item Pertama Nota Multi-Item (Header sama)',
            3,
            'lembar',
            40000,
        ], ',');
        fputcsv($handle, [
            'CONTOH-INV-002',
            '="' . $today . '"',
            '="' . $jto . '"',
            $sampleBudget,
            'Belum Lunas',
            100000,
            'Item Kedua Nota Multi-Item (Header sama)',
            1,
            'paket',
            80000,
        ], ',');

        // Baris kosong pemisah
        fwrite($handle, "\r\n");

        // Referensi nama_budget valid di bagian bawah (diawali # agar tidak ikut ter-parse)
        fwrite($handle, "# === DAFTAR NAMA BUDGET VALID (REFERENSI UNTUK COPY-PASTE) ===\r\n");
        if ($budgets->isEmpty()) {
            fwrite($handle, "# (Belum ada data budget aktif di sistem. Tambahkan budget terlebih dahulu di menu Daftar Budget.)\r\n");
        } else {
            foreach ($budgets as $budget) {
                $sisaFormatted = number_format((float) $budget->anggaran, 0, ',', '.');
                $tag = !empty($budget->used_by_vendor) ? ' [Pernah dipakai vendor ini]' : '';
                fwrite($handle, "# {$budget->nama_budget} | Sisa: Rp {$sisaFormatted}{$tag}\r\n");
            }
        }

        rewind($handle);
        $content = (string) stream_get_contents($handle);
        fclose($handle);

        return $content;
    }

    /**
     * Buat file template Excel (.xlsx) terformat rapi khusus vendor {uid}
     * lengkap dengan dropdown status & nama_budget, formula subtotal otomatis,
     * sheet referensi Daftar Budget, dan sheet Panduan.
     */
    public function generateTemplateXlsx(Vendor $vendor): string
    {
        $budgets = $this->getRelevantBudgets($vendor);
        $sampleBudget = $budgets->first()?->nama_budget ?? '';
        $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $jto = Carbon::now('Asia/Jakarta')->addDays(14)->format('Y-m-d');

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Ibekami Invoice System')
            ->setTitle('Template Import Pembelian - ' . $vendor->nama_vendor)
            ->setSubject('Import Pembelian Vendor');

        // ============================================================
        // SHEET 1: INPUT PEMBELIAN
        // ============================================================
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Input Pembelian');

        $headers = array_merge(self::HEADERS, ['subtotal_otomatis']);
        $headerLabels = [
            'nomor_inv',
            'tanggal',
            'tanggal_jto',
            'nama_budget',
            'status',
            'terbayar',
            'deskripsi',
            'qty',
            'satuan',
            'harga_barang',
            'subtotal_otomatis',
        ];

        // Baris 1: Judul
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'TEMPLATE IMPORT PEMBELIAN VENDOR — ' . mb_strtoupper($vendor->nama_vendor));
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF'], 'name' => 'Calibri'],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1C1917']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(32);

        // Baris 2: Petunjuk singkat
        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue(
            'A2',
            'Petunjuk: Isi mulai baris 4 (hapus/ubah baris contoh CONTOH-INV-*). Pilih nama_budget & status dari dropdown. Multi-item dalam 1 nota gunakan nomor_inv & data header yang sama.'
        );
        $sheet->getStyle('A2:K2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '7C2D12'], 'name' => 'Calibri'],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF7ED']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1, 'wrapText' => true],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FDBA74']]],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(24);

        // Baris 3: Header Tabel
        $headerDisplay = [
            'A' => 'nomor_inv *',
            'B' => 'tanggal * (YYYY-MM-DD)',
            'C' => 'tanggal_jto (YYYY-MM-DD)',
            'D' => 'nama_budget *',
            'E' => 'status *',
            'F' => 'terbayar (Rp)',
            'G' => 'deskripsi *',
            'H' => 'qty *',
            'I' => 'satuan',
            'J' => 'harga_barang * (Rp)',
            'K' => 'Subtotal (Otomatis)',
        ];
        foreach ($headerDisplay as $col => $label) {
            $sheet->setCellValue($col . '3', $label);
        }
        $sheet->getStyle('A3:J3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EA580C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'C2410C']]],
        ]);
        $sheet->getStyle('K3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '44403C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '292524']]],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(30);

        // Baris 4-6: 3 baris contoh realistis (tanda jelas CONTOH-)
        $examples = [
            ['CONTOH-INV-001', $today, $today, $sampleBudget, 'Lunas', 0, 'Contoh Nota 1 Item (Hapus baris ini sebelum upload)', 2, 'pcs', 50000],
            ['CONTOH-INV-002', $today, $jto, $sampleBudget, 'Belum Lunas', 100000, 'Contoh Nota Multi-Item #1 (Header sama)', 3, 'lembar', 40000],
            ['CONTOH-INV-002', $today, $jto, $sampleBudget, 'Belum Lunas', 100000, 'Contoh Nota Multi-Item #2 (Header sama)', 1, 'paket', 80000],
        ];
        foreach ($examples as $offset => $rowData) {
            $r = 4 + $offset;
            $sheet->fromArray($rowData, null, 'A' . $r);
            $sheet->setCellValueExplicit('B' . $r, $rowData[1], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C' . $r, $rowData[2], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->getStyle('A' . $r . ':J' . $r)->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
                'font' => ['size' => 10, 'color' => ['rgb' => '451A03']],
            ]);
        }

        // Baris input siap pakai (4 s/d 203 = 200 baris)
        $lastInputRow = 203;
        for ($r = 4; $r <= $lastInputRow; $r++) {
            $sheet->setCellValue('K' . $r, '=IF(OR(H' . $r . '="",J' . $r . '=""),"",H' . $r . '*J' . $r . ')');
            $sheet->getRowDimension($r)->setRowHeight(21);
        }

        // Border & alignment seluruh area tabel input
        $sheet->getStyle('A4:K' . $lastInputRow)->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E7E5E4']],
                'outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => 'D6D3D1']],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('K4:K' . $lastInputRow)->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F5F5F4']],
            'font' => ['bold' => true, 'color' => ['rgb' => '44403C']],
        ]);

        // Format angka & teks tanggal
        $sheet->getStyle('B4:C' . $lastInputRow)->getNumberFormat()->setFormatCode('@');
        $sheet->getStyle('F4:F' . $lastInputRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('H4:H' . $lastInputRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('J4:K' . $lastInputRow)->getNumberFormat()->setFormatCode('#,##0');

        $sheet->getStyle('B4:C' . $lastInputRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E4:E' . $lastInputRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H4:I' . $lastInputRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F4:F' . $lastInputRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('J4:K' . $lastInputRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Lebar kolom lega & nyaman
        $widths = [
            'A' => 20,
            'B' => 17,
            'C' => 17,
            'D' => 26,
            'E' => 15,
            'F' => 16,
            'G' => 38,
            'H' => 10,
            'I' => 12,
            'J' => 22,
            'K' => 24,
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // Freeze header & autofilter
        $sheet->freezePane('A4');
        $sheet->setAutoFilter('A3:K3');

        // ============================================================
        // SHEET 2: DAFTAR BUDGET (REFERENSI + SUMBER DROPDOWN)
        // ============================================================
        $budgetSheet = $spreadsheet->createSheet();
        $budgetSheet->setTitle('Daftar Budget');

        $budgetSheet->mergeCells('A1:D1');
        $budgetSheet->setCellValue('A1', 'DAFTAR NAMA BUDGET AKTIF — REFERENSI COPY-PASTE & DROPDOWN');
        $budgetSheet->getStyle('A1:D1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1C1917']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $budgetSheet->getRowDimension(1)->setRowHeight(28);

        $budgetSheet->mergeCells('A2:D2');
        $budgetSheet->setCellValue('A2', 'Vendor: ' . $vendor->nama_vendor . ' — Budget yang pernah dipakai vendor ini diurutkan di paling atas.');
        $budgetSheet->getStyle('A2:D2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '57534E']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F5F5F4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $budgetSheet->getRowDimension(2)->setRowHeight(22);

        $budgetSheet->fromArray(['No', 'Nama Budget', 'Sisa Anggaran (Rp)', 'Keterangan'], null, 'A3');
        $budgetSheet->getStyle('A3:D3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0891B2']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '0E7490']]],
        ]);
        $budgetSheet->getRowDimension(3)->setRowHeight(25);

        $bRow = 4;
        if ($budgets->isEmpty()) {
            $budgetSheet->setCellValue('B4', '(Belum ada budget aktif)');
            $bLastRow = 4;
        } else {
            foreach ($budgets as $idx => $b) {
                $budgetSheet->setCellValue('A' . $bRow, $idx + 1);
                $budgetSheet->setCellValue('B' . $bRow, $b->nama_budget);
                $budgetSheet->setCellValue('C' . $bRow, (int) $b->anggaran);
                $budgetSheet->setCellValue('D' . $bRow, !empty($b->used_by_vendor) ? 'Pernah dipakai vendor ini' : 'Tersedia');
                if (!empty($b->used_by_vendor)) {
                    $budgetSheet->getStyle('A' . $bRow . ':D' . $bRow)->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ECFEFF']],
                    ]);
                }
                $budgetSheet->getRowDimension($bRow)->setRowHeight(21);
                $bRow++;
            }
            $bLastRow = $bRow - 1;
        }

        $budgetSheet->getStyle('A4:D' . $bLastRow)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E7E5E4']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $budgetSheet->getStyle('A4:A' . $bLastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $budgetSheet->getStyle('C4:C' . $bLastRow)->getNumberFormat()->setFormatCode('#,##0');
        $budgetSheet->getStyle('C4:C' . $bLastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        $budgetSheet->getColumnDimension('A')->setWidth(7);
        $budgetSheet->getColumnDimension('B')->setWidth(36);
        $budgetSheet->getColumnDimension('C')->setWidth(22);
        $budgetSheet->getColumnDimension('D')->setWidth(28);
        $budgetSheet->freezePane('A4');

        // Pasang Data Validation Dropdown pada Sheet 1 (nama_budget & status)
        $statusValidation = new DataValidation();
        $statusValidation->setType(DataValidation::TYPE_LIST);
        $statusValidation->setErrorStyle(DataValidation::STYLE_STOP);
        $statusValidation->setAllowBlank(false);
        $statusValidation->setShowInputMessage(true);
        $statusValidation->setShowErrorMessage(true);
        $statusValidation->setShowDropDown(true);
        $statusValidation->setPromptTitle('Pilih Status');
        $statusValidation->setPrompt('Pilih salah satu: Lunas, Belum Lunas, atau Pending.');
        $statusValidation->setErrorTitle('Status Tidak Valid');
        $statusValidation->setError('Gunakan hanya Lunas, Belum Lunas, atau Pending.');
        $statusValidation->setFormula1('"Lunas,Belum Lunas,Pending"');

        $budgetValidation = new DataValidation();
        $budgetValidation->setType(DataValidation::TYPE_LIST);
        $budgetValidation->setErrorStyle(DataValidation::STYLE_WARNING);
        $budgetValidation->setAllowBlank(false);
        $budgetValidation->setShowInputMessage(true);
        $budgetValidation->setShowErrorMessage(true);
        $budgetValidation->setShowDropDown(true);
        $budgetValidation->setPromptTitle('Pilih Nama Budget');
        $budgetValidation->setPrompt('Pilih dari dropdown agar sesuai dengan sheet Daftar Budget.');
        $budgetValidation->setErrorTitle('Nama Budget Tidak Dikenal');
        $budgetValidation->setError('Pilih nama budget dari daftar agar tidak terjadi error saat import.');
        $budgetValidation->setFormula1("'Daftar Budget'!\$B\$4:\$B\${$bLastRow}");

        for ($r = 4; $r <= $lastInputRow; $r++) {
            $sheet->getCell('E' . $r)->setDataValidation(clone $statusValidation);
            if ($budgets->isNotEmpty()) {
                $sheet->getCell('D' . $r)->setDataValidation(clone $budgetValidation);
            }
        }

        // ============================================================
        // SHEET 3: PANDUAN
        // ============================================================
        $guideSheet = $spreadsheet->createSheet();
        $guideSheet->setTitle('Panduan');

        $guideSheet->mergeCells('A1:D1');
        $guideSheet->setCellValue('A1', 'PANDUAN PENGISIAN TEMPLATE IMPORT PEMBELIAN VENDOR');
        $guideSheet->getStyle('A1:D1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1C1917']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $guideSheet->getRowDimension(1)->setRowHeight(28);

        $guideSheet->fromArray(['Kolom', 'Wajib?', 'Format / Contoh', 'Keterangan'], null, 'A3');
        $guideSheet->getStyle('A3:D3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EA580C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $guideSheet->getRowDimension(3)->setRowHeight(24);

        $guideRows = [
            ['nomor_inv', 'Ya', 'INV-VND-001', 'Nomor nota vendor. Jika 1 nota memiliki beberapa barang, tulis nomor_inv yang sama di beberapa baris. Sistem otomatis menolak nomor duplikat.'],
            ['tanggal', 'Ya', '2026-12-24', 'Tanggal nota dalam format YYYY-MM-DD (Tahun-Bulan-Tanggal).'],
            ['tanggal_jto', 'Tidak', '2026-12-31', 'Tanggal jatuh tempo (YYYY-MM-DD). Jika kosong, otomatis mengikuti tanggal nota.'],
            ['nama_budget', 'Ya', 'Pilih dari dropdown', 'Harus sama dengan daftar di sheet "Daftar Budget" (huruf besar/kecil tidak masalah).'],
            ['status', 'Ya', 'Lunas / Belum Lunas / Pending', 'Pilih dari dropdown. Jika Lunas, nominal terbayar otomatis disamakan dengan total nota.'],
            ['terbayar', 'Tidak', '100000', 'Nominal yang sudah dibayar (tanpa simbol Rp). Boleh 0 jika belum dibayar. Untuk nota multi-item, isi nilai yang sama di setiap baris.'],
            ['deskripsi', 'Ya', 'Akrilik Bening 5mm', 'Nama/deskripsi barang atau jasa yang dibeli.'],
            ['qty', 'Ya', '2', 'Jumlah barang (bilangan bulat minimal 1).'],
            ['satuan', 'Tidak', 'pcs / lembar / paket', 'Satuan barang (opsional).'],
            ['harga_barang', 'Ya', '50000', 'Harga satuan barang (tanpa simbol Rp).'],
            ['Subtotal (Otomatis)', 'Otomatis', 'Formula Excel', 'Jangan diubah — dihitung otomatis untuk memudahkan pengecekan saat input.'],
        ];
        $gRow = 4;
        foreach ($guideRows as $gr) {
            $guideSheet->fromArray($gr, null, 'A' . $gRow);
            $guideSheet->getRowDimension($gRow)->setRowHeight(28);
            $gRow++;
        }
        $guideSheet->getStyle('A4:D' . ($gRow - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E7E5E4']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $guideSheet->getStyle('B4:B' . ($gRow - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $guideSheet->getColumnDimension('A')->setWidth(22);
        $guideSheet->getColumnDimension('B')->setWidth(11);
        $guideSheet->getColumnDimension('C')->setWidth(28);
        $guideSheet->getColumnDimension('D')->setWidth(62);

        $spreadsheet->setActiveSheetIndex(0);

        $tmpFile = tempnam(sys_get_temp_dir(), 'ibk_tpl_xlsx_');
        $writer = new Xlsx($spreadsheet);
        // Jangan cache "" bertipe string (t="str") agar Excel selalu menghitung ulang formula K secara otomatis
        $writer->setPreCalculateFormulas(false);
        $writer->save($tmpFile);

        // Paksa Excel / WPS / LibreOffice selalu menghitung ulang seluruh formula otomatis saat file dibuka & diedit
        $zip = new \ZipArchive();
        if ($zip->open($tmpFile) === true) {
            $workbookXml = $zip->getFromName('xl/workbook.xml');
            if ($workbookXml !== false) {
                $newCalcPr = '<calcPr calcId="191029" calcMode="auto" fullCalcOnLoad="1" forceFullCalc="1"/>';
                if (preg_match('/<calcPr[^>]*\/>/', $workbookXml)) {
                    $workbookXml = preg_replace('/<calcPr[^>]*\/>/', $newCalcPr, $workbookXml, 1);
                } else {
                    $workbookXml = str_replace('</workbook>', $newCalcPr . '</workbook>', $workbookXml);
                }
                $zip->addFromString('xl/workbook.xml', $workbookXml);
            }

            // Hapus atribut t="str" dan cached <v>0</v> pada kolom K (K4..K203) agar Excel
            // memperlakukan kolom Subtotal sebagai formula numerik murni dan menghitung ulang otomatis
            $sheet1Xml = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheet1Xml !== false) {
                $sheet1Xml = preg_replace(
                    '/(<c r="K\d+" s="\d+") t="str">(<f>[^<]*<\/f>)<v>[^<]*<\/v>(<\/c>)/',
                    '$1>$2$3',
                    $sheet1Xml
                );
                $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
            }

            $zip->close();
        }

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary;
    }

    /**
     * Parse dan validasi penuh file Excel (.xlsx/.xls) atau CSV pembelian vendor tanpa menyimpan ke DB.
     */
    public function parseAndValidate(string $filePath, Vendor $vendor, string $originalName = 'import.xlsx'): array
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $magic = (string) @file_get_contents($filePath, false, null, 0, 4);
        $isExcel = in_array($ext, ['xlsx', 'xls'], true)
            || str_starts_with($magic, "PK\x03\x04")
            || str_starts_with($magic, "\xD0\xCF\x11\xE0");

        if ($isExcel) {
            return $this->parseSpreadsheet($filePath, $vendor, $originalName);
        }

        return $this->parseCsv($filePath, $vendor, $originalName);
    }

    /**
     * Baca file Excel (.xlsx/.xls) lalu validasi menggunakan engine yang sama.
     */
    private function parseSpreadsheet(string $filePath, Vendor $vendor, string $originalName): array
    {
        try {
            $reader = IOFactory::createReaderForFile($filePath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($filePath);
            $sheet = $spreadsheet->getSheet(0);
            $sheetRows = $sheet->toArray(null, false, false, false);
        } catch (\Throwable $e) {
            return $this->emptyErrorResult($originalName, ['Gagal membaca file Excel: ' . $e->getMessage()]);
        }

        $headerLineIndex = null;
        $headerCols = [];
        foreach ($sheetRows as $idx => $rowArr) {
            $normalized = array_map(function ($cell) {
                $str = strtolower(trim($this->unwrapExcelText((string) ($cell ?? ''))));
                // Bersihkan penanda wajib "*" dan hint "(YYYY-MM-DD)" / "(Rp)" dari header Excel
                $str = preg_replace('/\s*\(.*?\)\s*/', '', $str);
                $str = str_replace('*', '', $str);
                return trim($str);
            }, $rowArr);

            if (in_array('nomor_inv', $normalized, true) && in_array('deskripsi', $normalized, true)) {
                $headerLineIndex = $idx;
                $headerCols = $normalized;
                break;
            }
        }

        if ($headerLineIndex === null) {
            return $this->emptyErrorResult($originalName, [
                'Header tabel tidak ditemukan pada sheet pertama. Pastikan menggunakan template Excel resmi terbaru.',
            ]);
        }

        $missingHeaders = array_values(array_diff(self::HEADERS, $headerCols));
        if (!empty($missingHeaders)) {
            return $this->emptyErrorResult($originalName, [
                'Header kolom tidak lengkap. Kolom yang hilang: ' . implode(', ', $missingHeaders) . '.',
            ]);
        }

        $headerIndexMap = array_flip($headerCols);
        $rawRecords = [];
        for ($i = $headerLineIndex + 1, $total = count($sheetRows); $i < $total; $i++) {
            $cols = $sheetRows[$i];
            $hasValue = false;
            foreach (self::HEADERS as $h) {
                $pos = $headerIndexMap[$h];
                $val = $cols[$pos] ?? null;
                if ($val !== null && trim((string) $val) !== '') {
                    $hasValue = true;
                    break;
                }
            }
            if (!$hasValue) {
                continue;
            }

            $record = ['_row_number' => $i + 1];
            foreach (self::HEADERS as $h) {
                $pos = $headerIndexMap[$h];
                $val = $cols[$pos] ?? '';
                if (in_array($h, ['tanggal', 'tanggal_jto'], true)) {
                    $record[$h] = $this->normalizeExcelDateCell($val);
                } else {
                    $record[$h] = trim($this->unwrapExcelText((string) $val));
                }
            }
            $rawRecords[] = $record;
        }

        return $this->validateRecords($rawRecords, $vendor, $originalName, 'xlsx');
    }

    /**
     * Baca file CSV (dukung , / ;, strip UTF-8 BOM, skip baris kosong & #) lalu validasi.
     */
    private function parseCsv(string $filePath, Vendor $vendor, string $originalName): array
    {
        $rawContent = (string) @file_get_contents($filePath);
        if (str_starts_with($rawContent, "\xEF\xBB\xBF")) {
            $rawContent = substr($rawContent, 3);
        }

        $parsedLines = preg_split('/\r\n|\r|\n/', $rawContent) ?: [];

        $headerLineIndex = null;
        $delimiter = ',';
        foreach ($parsedLines as $idx => $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $this->isCommentLine($trimmed)) {
                continue;
            }
            $headerLineIndex = $idx;
            $commaCount = substr_count($trimmed, ',');
            $semiCount = substr_count($trimmed, ';');
            $delimiter = $semiCount > $commaCount ? ';' : ',';
            break;
        }

        if ($headerLineIndex === null) {
            return $this->emptyErrorResult($originalName, ['File CSV kosong atau hanya berisi komentar.']);
        }

        $headerCols = array_map(
            fn ($h) => strtolower(trim($this->unwrapExcelText((string) $h))),
            str_getcsv($parsedLines[$headerLineIndex], $delimiter)
        );
        while (!empty($headerCols) && end($headerCols) === '') {
            array_pop($headerCols);
        }

        $missingHeaders = array_values(array_diff(self::HEADERS, $headerCols));
        if (!empty($missingHeaders)) {
            return $this->emptyErrorResult($originalName, [
                'Header kolom tidak lengkap. Kolom yang hilang: ' . implode(', ', $missingHeaders) . '. Gunakan template terbaru.',
            ]);
        }

        $headerIndexMap = array_flip($headerCols);
        $rawRecords = [];
        for ($i = $headerLineIndex + 1, $total = count($parsedLines); $i < $total; $i++) {
            $line = $parsedLines[$i];
            $trimmed = trim($line);
            if ($trimmed === '' || $this->isCommentLine($trimmed)) {
                continue;
            }

            $cols = str_getcsv($line, $delimiter);
            $hasAnyValue = false;
            foreach ($cols as $c) {
                if (trim($this->unwrapExcelText((string) $c)) !== '') {
                    $hasAnyValue = true;
                    break;
                }
            }
            if (!$hasAnyValue) {
                continue;
            }

            $record = ['_row_number' => $i + 1];
            foreach (self::HEADERS as $h) {
                $pos = $headerIndexMap[$h] ?? null;
                $record[$h] = ($pos !== null && array_key_exists($pos, $cols))
                    ? trim($this->unwrapExcelText((string) $cols[$pos]))
                    : '';
            }
            $rawRecords[] = $record;
        }

        return $this->validateRecords($rawRecords, $vendor, $originalName, $delimiter);
    }

    /**
     * Validasi baris data (bersama untuk Excel, CSV, dan hasil edit inline preview).
     *
     * @param array<int, array<string, mixed>> $rawRecords
     */
    public function validateRecords(array $rawRecords, Vendor $vendor, string $originalName, string $delimiterOrType): array
    {
        $budgets = $this->getRelevantBudgets($vendor);
        $budgetByLower = [];
        $budgetNames = [];
        foreach ($budgets as $b) {
            $lower = mb_strtolower(trim((string) $b->nama_budget));
            $budgetByLower[$lower] = $b;
            $budgetNames[] = (string) $b->nama_budget;
        }

        $existingInvoices = Pembelian::where('id_vendor', $vendor->id)
            ->pluck('nomor_inv')
            ->map(fn ($inv) => mb_strtolower(trim((string) $inv)))
            ->filter()
            ->unique()
            ->values()
            ->all();
        $existingMap = array_flip($existingInvoices);

        $rows = [];
        foreach ($rawRecords as $rec) {
            $rowNumber = (int) ($rec['_row_number'] ?? 0);
            $nomorInv = trim((string) ($rec['nomor_inv'] ?? ''));
            $tanggalRaw = trim((string) ($rec['tanggal'] ?? ''));
            $tanggalJtoRaw = trim((string) ($rec['tanggal_jto'] ?? ''));
            $namaBudgetRaw = trim((string) ($rec['nama_budget'] ?? ''));
            $statusRaw = trim((string) ($rec['status'] ?? ''));
            $terbayarRaw = trim((string) ($rec['terbayar'] ?? ''));
            $deskripsi = trim((string) ($rec['deskripsi'] ?? ''));
            $qtyRaw = trim((string) ($rec['qty'] ?? ''));
            $satuan = trim((string) ($rec['satuan'] ?? ''));
            $hargaRaw = trim((string) ($rec['harga_barang'] ?? ''));

            $errors = [];
            $suggestion = null;
            $isDuplicate = false;

            if ($nomorInv === '') {
                $errors[] = 'nomor_inv wajib diisi.';
            } elseif (mb_strlen($nomorInv) > 100) {
                $errors[] = 'nomor_inv maksimal 100 karakter.';
            } elseif (isset($existingMap[mb_strtolower($nomorInv)])) {
                $isDuplicate = true;
                $errors[] = "Duplikat: nomor_inv \"{$nomorInv}\" sudah tercatat untuk vendor ini.";
            }

            $tanggal = $this->parseDateStrict($tanggalRaw);
            if ($tanggalRaw === '') {
                $errors[] = 'tanggal wajib diisi (format YYYY-MM-DD).';
            } elseif (!$tanggal) {
                $errors[] = "Format tanggal \"{$tanggalRaw}\" tidak valid (gunakan YYYY-MM-DD).";
            }

            $tanggalJto = null;
            if ($tanggalJtoRaw === '') {
                $tanggalJto = $tanggal;
            } else {
                $tanggalJto = $this->parseDateStrict($tanggalJtoRaw);
                if (!$tanggalJto) {
                    $errors[] = "Format tanggal_jto \"{$tanggalJtoRaw}\" tidak valid (gunakan YYYY-MM-DD).";
                }
            }

            $matchedBudget = null;
            if ($namaBudgetRaw === '') {
                $errors[] = 'nama_budget wajib diisi.';
            } else {
                $key = mb_strtolower($namaBudgetRaw);
                if (isset($budgetByLower[$key])) {
                    $matchedBudget = $budgetByLower[$key];
                } else {
                    $suggestion = $this->suggestClosestBudget($namaBudgetRaw, $budgetNames);
                    $msg = "nama_budget \"{$namaBudgetRaw}\" tidak ditemukan.";
                    if ($suggestion) {
                        $msg .= " Mungkin maksud Anda: \"{$suggestion}\"?";
                    }
                    $errors[] = $msg;
                }
            }

            $statusKey = mb_strtolower(preg_replace('/\s+/', ' ', $statusRaw));
            $statusNormalized = self::VALID_STATUSES[$statusKey] ?? null;
            if ($statusRaw === '') {
                $errors[] = 'status wajib diisi (Lunas / Belum Lunas / Pending).';
            } elseif (!$statusNormalized) {
                $errors[] = "status \"{$statusRaw}\" tidak valid (gunakan Lunas, Belum Lunas, atau Pending).";
            }

            $terbayar = $this->parseMoney($terbayarRaw);
            if ($terbayar === null || $terbayar < 0) {
                $errors[] = "Nominal terbayar \"{$terbayarRaw}\" tidak valid (harus angka >= 0).";
                $terbayar = 0;
            }

            if ($deskripsi === '') {
                $errors[] = 'deskripsi item wajib diisi.';
            }

            $qtyClean = str_replace([' ', ','], ['', '.'], $qtyRaw);
            $qty = null;
            if ($qtyRaw === '' || !is_numeric($qtyClean) || (float) $qtyClean < 1 || floor((float) $qtyClean) != (float) $qtyClean) {
                $errors[] = "qty \"{$qtyRaw}\" tidak valid (harus bilangan bulat >= 1).";
                $qty = 0;
            } else {
                $qty = (int) $qtyClean;
            }

            $hargaBarang = $this->parseMoney($hargaRaw);
            if ($hargaBarang === null || $hargaBarang < 0) {
                $errors[] = "harga_barang \"{$hargaRaw}\" tidak valid (harus angka >= 0).";
                $hargaBarang = 0;
            }

            $subtotal = (int) round((float) $hargaBarang * (int) $qty);

            $rows[] = [
                'row_number' => $rowNumber,
                'nomor_inv' => $nomorInv,
                'nomor_inv_key' => mb_strtolower($nomorInv),
                'tanggal' => $tanggal ?: $tanggalRaw,
                'tanggal_jto' => $tanggalJto ?: ($tanggalJtoRaw !== '' ? $tanggalJtoRaw : '-'),
                'budget_id' => $matchedBudget?->id,
                'nama_budget' => $matchedBudget?->nama_budget ?? $namaBudgetRaw,
                'status' => $statusNormalized ?? $statusRaw,
                'terbayar' => $terbayar,
                'deskripsi' => $deskripsi,
                'qty' => $qty,
                'satuan' => $satuan !== '' ? $satuan : null,
                'harga_barang' => $hargaBarang,
                'subtotal' => $subtotal,
                'is_duplicate' => $isDuplicate,
                'suggestion' => $suggestion,
                'errors' => $errors,
                'is_valid' => empty($errors),
            ];
        }

        if (empty($rows)) {
            return $this->emptyErrorResult($originalName, ['Tidak ditemukan baris data di dalam file.']);
        }

        $groups = [];
        foreach ($rows as $idx => $r) {
            if ($r['nomor_inv_key'] === '') {
                continue;
            }
            $groups[$r['nomor_inv_key']][] = $idx;
        }

        $transactions = [];
        $budgetDeductions = [];
        $totalTagihan = 0;
        $totalTerbayar = 0;
        $totalSisa = 0;

        foreach ($groups as $invKey => $rowIndexes) {
            $first = $rows[$rowIndexes[0]];
            $inconsistentFields = [];
            $groupSubtotal = 0;

            foreach ($rowIndexes as $rIdx) {
                $curr = $rows[$rIdx];
                $groupSubtotal += (int) $curr['subtotal'];

                if ($curr['tanggal'] !== $first['tanggal']) {
                    $inconsistentFields['tanggal'] = true;
                }
                if ($curr['tanggal_jto'] !== $first['tanggal_jto']) {
                    $inconsistentFields['tanggal_jto'] = true;
                }
                if (mb_strtolower((string) $curr['nama_budget']) !== mb_strtolower((string) $first['nama_budget'])) {
                    $inconsistentFields['nama_budget'] = true;
                }
                if (mb_strtolower((string) $curr['status']) !== mb_strtolower((string) $first['status'])) {
                    $inconsistentFields['status'] = true;
                }
                if ((int) $curr['terbayar'] !== (int) $first['terbayar']) {
                    $inconsistentFields['terbayar'] = true;
                }
            }

            if (!empty($inconsistentFields)) {
                $fieldList = implode(', ', array_keys($inconsistentFields));
                $errMsg = "Data header tidak konsisten pada nomor_inv \"{$first['nomor_inv']}\" (kolom: {$fieldList}). Pastikan seluruh baris dengan nomor_inv sama memiliki nilai header yang sama.";
                foreach ($rowIndexes as $rIdx) {
                    $rows[$rIdx]['errors'][] = $errMsg;
                    $rows[$rIdx]['is_valid'] = false;
                }
            }

            $effectiveTerbayar = $first['status'] === 'Lunas'
                ? $groupSubtotal
                : (int) $first['terbayar'];

            if ($first['status'] !== 'Lunas' && $effectiveTerbayar > $groupSubtotal) {
                $errMsg = 'Nominal terbayar (Rp ' . number_format($effectiveTerbayar, 0, ',', '.') . ') melebihi total tagihan nota (Rp ' . number_format($groupSubtotal, 0, ',', '.') . ').';
                foreach ($rowIndexes as $rIdx) {
                    $rows[$rIdx]['errors'][] = $errMsg;
                    $rows[$rIdx]['is_valid'] = false;
                }
                $effectiveTerbayar = $groupSubtotal;
            }

            $effectiveSisa = max(0, $groupSubtotal - $effectiveTerbayar);

            $groupValid = true;
            $items = [];
            foreach ($rowIndexes as $rIdx) {
                if (!$rows[$rIdx]['is_valid']) {
                    $groupValid = false;
                }
                $items[] = [
                    'deskripsi' => $rows[$rIdx]['deskripsi'],
                    'qty' => $rows[$rIdx]['qty'],
                    'satuan' => $rows[$rIdx]['satuan'],
                    'harga_barang' => $rows[$rIdx]['harga_barang'],
                    'total' => $rows[$rIdx]['subtotal'],
                ];
            }

            $totalTagihan += $groupSubtotal;
            $totalTerbayar += $effectiveTerbayar;
            $totalSisa += $effectiveSisa;

            if ($first['budget_id']) {
                $bId = (int) $first['budget_id'];
                if (!isset($budgetDeductions[$bId])) {
                    $budgetObj = $budgetByLower[mb_strtolower($first['nama_budget'])] ?? null;
                    $budgetDeductions[$bId] = [
                        'budget_id' => $bId,
                        'nama_budget' => $first['nama_budget'],
                        'current_anggaran' => (int) ($budgetObj?->anggaran ?? 0),
                        'deduction' => 0,
                        'remaining_anggaran' => (int) ($budgetObj?->anggaran ?? 0),
                    ];
                }
                $budgetDeductions[$bId]['deduction'] += $effectiveTerbayar;
                $budgetDeductions[$bId]['remaining_anggaran'] = $budgetDeductions[$bId]['current_anggaran'] - $budgetDeductions[$bId]['deduction'];
            }

            $transactions[] = [
                'nomor_inv' => $first['nomor_inv'],
                'tanggal' => $first['tanggal'],
                'tanggal_jto' => $first['tanggal_jto'],
                'budget_id' => $first['budget_id'],
                'nama_budget' => $first['nama_budget'],
                'status' => $first['status'],
                'jumlah_harga' => $groupSubtotal,
                'terbayar' => $effectiveTerbayar,
                'sisa' => $effectiveSisa,
                'is_valid' => $groupValid,
                'items' => $items,
            ];
        }

        $validRows = count(array_filter($rows, fn ($r) => $r['is_valid']));
        $errorRows = count($rows) - $validRows;
        $duplicateRows = count(array_filter($rows, fn ($r) => $r['is_duplicate']));

        return [
            'can_import' => $errorRows === 0 && !empty($transactions),
            'file_name' => $originalName,
            'delimiter' => $delimiterOrType,
            'header_errors' => [],
            'summary' => [
                'transactions_count' => count($transactions),
                'items_count' => count($rows),
                'valid_rows_count' => $validRows,
                'error_rows_count' => $errorRows,
                'duplicate_rows_count' => $duplicateRows,
                'total_tagihan' => $totalTagihan,
                'total_terbayar' => $totalTerbayar,
                'total_sisa' => $totalSisa,
                'budget_impacts' => array_values($budgetDeductions),
            ],
            'rows' => array_map(function ($r) {
                unset($r['nomor_inv_key']);
                return $r;
            }, $rows),
            'transactions' => $transactions,
            'budgets' => $budgets->map(fn ($b) => [
                'id' => $b->id,
                'nama_budget' => $b->nama_budget,
                'anggaran' => (int) $b->anggaran,
            ])->values()->all(),
        ];
    }

    /**
     * Konversi nilai cell tanggal Excel (serial number atau string) menjadi YYYY-MM-DD.
     */
    private function normalizeExcelDateCell($val): string
    {
        if ($val === null || $val === '') {
            return '';
        }
        if (is_numeric($val) && (float) $val > 25000 && (float) $val < 90000) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $val)->format('Y-m-d');
            } catch (\Throwable $e) {
            }
        }
        return trim($this->unwrapExcelText((string) $val));
    }

    private function emptyErrorResult(string $originalName, array $headerErrors): array
    {
        return [
            'can_import' => false,
            'file_name' => $originalName,
            'delimiter' => ',',
            'header_errors' => $headerErrors,
            'summary' => [
                'transactions_count' => 0,
                'items_count' => 0,
                'valid_rows_count' => 0,
                'error_rows_count' => count($headerErrors),
                'duplicate_rows_count' => 0,
                'total_tagihan' => 0,
                'total_terbayar' => 0,
                'total_sisa' => 0,
                'budget_impacts' => [],
            ],
            'rows' => [],
            'transactions' => [],
        ];
    }

    private function isCommentLine(string $trimmedLine): bool
    {
        if (str_starts_with($trimmedLine, '#')) {
            return true;
        }
        // Tangani bila Excel menambahkan tanda kutip di awal baris komentar: "# ..."
        return str_starts_with($trimmedLine, '"#');
    }

    private function unwrapExcelText(string $value): string
    {
        $v = trim($value);
        if (preg_match('/^="([^"]*)"$/', $v, $m)) {
            return trim($m[1]);
        }
        if (preg_match('/^=\'(.*)\'$/', $v, $m)) {
            return trim($m[1]);
        }
        return $v;
    }

    private function parseDateStrict(string $value): ?string
    {
        $v = trim($value);
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m)) {
            return null;
        }
        if (!checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return null;
        }
        return $v;
    }

    private function parseMoney(string $value): ?int
    {
        $v = trim($value);
        if ($v === '') {
            return 0;
        }
        // Bersihkan "Rp", spasi, tanda kutip
        $clean = preg_replace('/[^\d.,\-]/', '', $v);
        if ($clean === '' || str_contains($clean, '-')) {
            return null;
        }

        // Hapus pemisah ribuan umum ("100.000", "100,000", "100.000,00", "100,000.00")
        if (preg_match('/^\d{1,3}(\.\d{3})+(,\d+)?$/', $clean)) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (preg_match('/^\d{1,3}(,\d{3})+(\.\d+)?$/', $clean)) {
            $clean = str_replace(',', '', $clean);
        } elseif (preg_match('/^\d+,\d{1,2}$/', $clean)) {
            $clean = str_replace(',', '.', $clean);
        } elseif (preg_match('/^\d+\.\d{3}$/', $clean)) {
            $clean = str_replace('.', '', $clean);
        } else {
            $clean = str_replace([',', '.'], '', $clean);
        }

        if (!is_numeric($clean)) {
            return null;
        }
        return (int) round((float) $clean);
    }

    /**
     * Cari nama budget terdekat untuk membantu koreksi typo.
     *
     * @param array<int, string> $candidates
     */
    private function suggestClosestBudget(string $input, array $candidates): ?string
    {
        if (empty($candidates)) {
            return null;
        }

        $needle = mb_strtolower(trim($input));
        $bestName = null;
        $bestScore = 0.0;

        foreach ($candidates as $candidate) {
            $hay = mb_strtolower(trim($candidate));
            similar_text($needle, $hay, $percent);

            $score = $percent;
            if (strlen($needle) <= 255 && strlen($hay) <= 255) {
                $dist = levenshtein($needle, $hay);
                $maxLen = max(strlen($needle), strlen($hay), 1);
                $levPct = (1 - ($dist / $maxLen)) * 100;
                $score = max($percent, $levPct);
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestName = $candidate;
            }
        }

        return $bestScore >= 40 ? $bestName : null;
    }
}
