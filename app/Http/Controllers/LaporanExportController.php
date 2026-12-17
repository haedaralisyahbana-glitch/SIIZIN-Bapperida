<?php

namespace App\Http\Controllers;

use App\Services\CapaianService;
use App\Services\MonitoringRencanaAksiService;
use App\Services\RencanaAksiExcelExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpWord\TemplateProcessor;

class LaporanExportController extends Controller
{
    public function eksporDocx(Request $request, CapaianService $svc)
    {
        $request->validate([
            'tahun' => 'nullable|integer',
            'triwulan' => 'nullable|integer|in:1,2,3,4',
            'bidang' => 'nullable|integer|exists:bidang,id',
        ]);

        $tahun = (int) $request->integer('tahun', config('moci.tahun_aktif', 2026));
        $triwulan = (int) $request->integer('triwulan', 2);
        $bidangId = $request->filled('bidang') ? $request->integer('bidang') : null;

        $rows = $this->buildRows(null, $svc, $tahun, $triwulan, $bidangId);

        $templatePath = config('moci.template.lakip');
        if (! file_exists($templatePath)) {
            abort(500, 'Template LAKIP belum dibuat. Jalankan: php artisan moci:generate-lakip-template');
        }

        // Gunakan TemplateProcessor untuk mengisi variabel template (PRD §6).
        // Anchor baris: ${tabel_capaian_2026} — di-clone per baris data.
        $processor = new TemplateProcessor($templatePath);

        $triwulanLabel = ['I', 'II', 'III', 'IV'][$triwulan - 1];

        $processor->setValue('pemda', config('moci.pemda', 'Pemerintah Kabupaten Tegal'));
        $processor->setValue('instansi', config('moci.instansi.nama', 'BAPPERIDA Kabupaten Tegal'));
        $processor->setValue('periode', "Laporan Kinerja Triwulan {$triwulanLabel} Tahun {$tahun}");
        $processor->setValue('catatan_footer', 'Dokumen ini diterbitkan otomatis oleh Sistem MOCI pada '.now()->translatedFormat('d F Y H:i'));

        $clones = [];
        $no = 1;
        foreach ($rows as $row) {
            $clones[] = [
                'tabel_capaian_2026' => (string) $no,
                'iku_bidang' => $row['iku'].' / '.$row['bidang'],
                'target' => $row['target'],
                'realisasi' => $row['realisasi'],
                'capaian' => $row['capaian'],
                'capaian_tahun_lalu' => $row['capaian_tahun_lalu'],
                'tren' => $row['tren'],
                'pagu' => $row['pagu'] ?? '-',
                'serapan_rp' => $row['serapan_rp'] ?? '-',
                'serapan_persen' => $row['serapan_persen'] ?? '-',
                'status' => $row['status'],
            ];
            $no++;
        }

        if (empty($clones)) {
            $clones[] = [
                'tabel_capaian_2026' => '-',
                'iku_bidang' => 'Belum ada data untuk laporan ini.',
                'target' => '-',
                'realisasi' => '-',
                'capaian' => '-',
                'capaian_tahun_lalu' => '-',
                'tren' => '-',
                'pagu' => '-',
                'serapan_rp' => '-',
                'serapan_persen' => '-',
                'status' => '-',
            ];
        }

        $processor->cloneRowAndSetValues('tabel_capaian_2026', $clones);

        $filename = "Laporan_Kinerja_TW{$triwulan}_{$tahun}.docx";
        $tempPath = storage_path('app/public/'.$filename);
        $processor->saveAs($tempPath);

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function eksporPdf(Request $request, CapaianService $svc)
    {
        $request->validate([
            'tahun' => 'nullable|integer',
            'triwulan' => 'nullable|integer|in:1,2,3,4',
            'bidang' => 'nullable|integer|exists:bidang,id',
        ]);

        $tahun = (int) $request->integer('tahun', config('moci.tahun_aktif', 2026));
        $triwulan = (int) $request->integer('triwulan', 2);
        $bidangId = $request->filled('bidang') ? $request->integer('bidang') : null;

        $rows = $this->buildRows(null, $svc, $tahun, $triwulan, $bidangId);
        $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];

        $pdf = Pdf::loadView('laporan.pdf', [
            'rows' => $rows,
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'triwulanLabel' => $triwulanLabel[$triwulan],
            'instansi' => config('moci.instansi.nama'),
            'pemda' => config('moci.pemda'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download("Laporan_Kinerja_TW{$triwulan}_{$tahun}.pdf");
    }

    /**
     * Ekspor Rencana Aksi ke Microsoft Excel (.xlsx) berbasis template resmi
     * (PRD §3 & §6). Layout, kop, header, grid jadwal, dan blok tanda tangan
     * mengikuti template; data diisi dari pohon Rencana Aksi + pengesahan.
     */
    public function eksporXlsx(Request $request, RencanaAksiExcelExport $exporter)
    {
        $request->validate([
            'tahun' => 'nullable|integer',
            'triwulan' => 'nullable|integer|in:1,2,3,4',
            'bidang' => 'nullable|integer|exists:bidang,id',
        ]);

        $tahun = (int) $request->integer('tahun', config('moci.tahun_aktif', 2026));
        $bidangId = $request->filled('bidang') ? $request->integer('bidang') : null;

        $spreadsheet = $exporter->export($tahun, $bidangId);

        $filename = 'Laporan Rencana Aksi '.$tahun.' '.now()->format('d-m-Y H.i').'.xlsx';
        $tempPath = storage_path('app/public/'.$filename);
        (new XlsxWriter($spreadsheet))->save($tempPath);

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Ekspor laporan ke CSV (kompatibel Excel) tanpa dependensi tambahan.
     */
    public function eksporCsv(Request $request, CapaianService $svc)
    {
        $request->validate([
            'tahun' => 'nullable|integer',
            'triwulan' => 'nullable|integer|in:1,2,3,4',
            'bidang' => 'nullable|integer|exists:bidang,id',
        ]);

        $tahun = (int) $request->integer('tahun', config('moci.tahun_aktif', 2026));
        $triwulan = (int) $request->integer('triwulan', 2);
        $bidangId = $request->filled('bidang') ? $request->integer('bidang') : null;

        $rows = $this->buildRows(null, $svc, $tahun, $triwulan, $bidangId);

        $spreadsheet = $this->buildSpreadsheet($rows, $tahun, $triwulan);

        $filename = "Laporan_Kinerja_TW{$triwulan}_{$tahun}.csv";

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Csv($spreadsheet))
                ->setUseBOM(true)
                ->setDelimiter(',')
                ->setEnclosure('"')
                ->save('php://output');
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Bangun objek Spreadsheet PhpSpreadsheet dengan styling DESIGN.md §3.2.
     */
    protected function buildSpreadsheet(array $rows, int $tahun, int $triwulan): Spreadsheet
    {
        $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
        $primary = '002B66';
        $surface = 'F4F7FB';

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle("TW {$triwulanLabel[$triwulan]} {$tahun}");

        // Kop dokumen.
        $sheet->setCellValue('A1', config('moci.pemda', 'Pemerintah Kabupaten Tegal'));
        $sheet->setCellValue('A2', config('moci.instansi.nama', 'BAPPERIDA Kabupaten Tegal'));
        $sheet->setCellValue('A3', "Laporan Kinerja Triwulan {$triwulanLabel[$triwulan]} Tahun {$tahun}");
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A1:A3')->getFont()->setBold(true)->setColor(new Color($primary));
        $sheet->getStyle('A1')->getFont()->setSize(14);
        $sheet->getStyle('A2')->getFont()->setSize(12);
        $sheet->getStyle('A3')->getFont()->setSize(12);
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header tabel (baris 5).
        $headers = ['No', 'IKU / Bidang', 'Target', 'Realisasi', '% Capaian', 'Capaian '.($tahun - 1), 'Tren', 'Status'];
        $headerRow = 5;
        foreach ($headers as $col => $header) {
            $sheet->setCellValue([$col + 1, $headerRow], $header);
        }
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")
            ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF'.$primary);
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")
            ->getFont()->setBold(true)->setColor(new Color(Color::COLOR_WHITE));
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris data.
        $rowIdx = $headerRow + 1;
        foreach ($rows as $i => $row) {
            $values = [
                $i + 1,
                $row['iku'].' / '.$row['bidang'],
                $row['target'],
                $row['realisasi'],
                $row['capaian'],
                $row['capaian_tahun_lalu'],
                $row['tren'],
                $row['status'],
            ];
            foreach ($values as $col => $value) {
                $sheet->setCellValue([$col + 1, $rowIdx], $value);
            }
            // Zebra striping (DESIGN.md §3.2).
            if ($i % 2 === 0) {
                $sheet->getStyle("A{$rowIdx}:H{$rowIdx}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF'.$surface);
            }
            $rowIdx++;
        }

        // Border seluruh tabel.
        $lastRow = max($rowIdx - 1, $headerRow);
        $sheet->getStyle("A{$headerRow}:H{$lastRow}")
            ->getBorders()->applyFromArray([
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFD9E2EC']],
            ]);

        // Right-align kolom numerik.
        $sheet->getStyle("C{$headerRow}:F{$lastRow}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Auto-width sederhana.
        $widths = ['A' => 6, 'B' => 42, 'C' => 14, 'D' => 14, 'E' => 14, 'F' => 16, 'G' => 24, 'H' => 18];
        foreach ($widths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Catatan footer.
        $sheet->setCellValue('A'.($lastRow + 2), 'Dokumen ini diterbitkan otomatis oleh Sistem MOCI pada '.now()->translatedFormat('d F Y H:i'));
        $sheet->getStyle('A'.($lastRow + 2))->getFont()->setItalic(true)->setSize(9);

        return $spreadsheet;
    }

    protected function buildRows($targets, CapaianService $svc, int $tahun, int $triwulan, ?int $bidangId = null): array
    {
        /** @var MonitoringRencanaAksiService $raSvc */
        $raSvc = app(MonitoringRencanaAksiService::class);
        $tersimpanRows = $raSvc->getTersimpanLaporanRows($tahun, $triwulan, $bidangId);

        $rows = [];
        foreach ($tersimpanRows as $item) {
            $capaianPct = number_format((float) $item['capaian_kinerja'], 2, ',', '.').'%';
            $trenText = '-';
            if (! empty($item['catatan_evaluasi'])) {
                $trenText = Str::limit($item['catatan_evaluasi'], 40);
            } elseif (! empty($item['rekomendasi'])) {
                $trenText = Str::limit($item['rekomendasi'], 40);
            }

            $anggaran = (float) $item['anggaran'];
            $capaianRp = (float) $item['capaian_rp'];

            $rows[] = [
                'iku' => $item['nama'],
                'bidang' => $item['penanggung_jawab'],
                'target' => (string) $item['target_jadwal'],
                'realisasi' => (string) $item['realisasi_fisik'],
                'capaian' => $capaianPct,
                'capaian_tahun_lalu' => '-',
                'tren' => $trenText,
                'pagu' => $anggaran > 0 ? 'Rp '.number_format($anggaran, 0, ',', '.') : '-',
                'serapan_rp' => $capaianRp > 0 ? 'Rp '.number_format($capaianRp, 0, ',', '.') : '-',
                'serapan_persen' => $anggaran > 0 ? number_format(($capaianRp / $anggaran) * 100, 1, ',', '.').'%' : '-',
                'status' => 'Tersimpan',
            ];
        }

        return $rows;
    }
}
