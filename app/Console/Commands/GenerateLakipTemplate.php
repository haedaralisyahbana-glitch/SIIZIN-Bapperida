<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

class GenerateLakipTemplate extends Command
{
    protected $signature = 'moci:generate-lakip-template';

    protected $description = 'Buat file template .docx LAKIP/LKJIP berisi variabel ${tabel_capaian_2026} sesuai PRD MOCI.';

    public function handle(): int
    {
        $templateDir = storage_path('app/templates');
        if (! is_dir($templateDir)) {
            mkdir($templateDir, 0775, true);
        }

        $word = new PhpWord;
        $word->setDefaultFontName('Calibri');
        $word->setDefaultFontSize(11);

        $section = $word->addSection();

        // Kop dokumen — variabel diisi oleh TemplateProcessor saat ekspor.
        $section->addText('${pemda}', ['bold' => true, 'size' => 14, 'color' => '002B66'], ['alignment' => Jc::CENTER]);
        $section->addText('${instansi}', ['bold' => true, 'size' => 12, 'color' => '002B66'], ['alignment' => Jc::CENTER]);
        $section->addText('${periode}', ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER]);
        $section->addTextBreak(1);

        // Tabel capaian sesuai PRD §6 — styling standar Pemkab Tegal (DESIGN.md §3.2).
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '002B66',
            'cellMargin' => 80,
        ]);

        // Baris header.
        $table->addRow();
        $headers = ['No', 'IKU / Bidang', 'Target', 'Realisasi', '% Capaian', 'Capaian 2025', 'Tren', 'Pagu (Rp)', 'Serapan (Rp)', '% Serapan', 'Status'];
        $widths = [700, 2000, 800, 800, 850, 850, 700, 1200, 1200, 850, 1100];
        foreach ($headers as $i => $header) {
            $table->addCell($widths[$i], ['bgColor' => '002B66'])
                ->addText($header, ['bold' => true, 'color' => 'FFFFFF', 'size' => 10], ['alignment' => Jc::CENTER]);
        }

        // Baris data tunggal sebagai anchor clone untuk TemplateProcessor.
        // ${tabel_capaian_2026} = anchor utama (PRD §6), variabel lain diisi per baris.
        $table->addRow();
        $table->addCell(700)->addText('${tabel_capaian_2026}', ['size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('${iku_bidang}', ['size' => 10]);
        $table->addCell(800)->addText('${target}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(800)->addText('${realisasi}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(850)->addText('${capaian}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(850)->addText('${capaian_tahun_lalu}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(700)->addText('${tren}', ['size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(1200)->addText('${pagu}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(1200)->addText('${serapan_rp}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(850)->addText('${serapan_persen}', ['size' => 10], ['alignment' => Jc::END]);
        $table->addCell(1100)->addText('${status}', ['size' => 10], ['alignment' => Jc::CENTER]);

        $section->addTextBreak(1);

        // Catatan footer.
        $section->addText('${catatan_footer}', ['italic' => true, 'size' => 9, 'color' => '486581']);

        $path = $templateDir.'/lakip_template.docx';
        IOFactory::createWriter($word, 'Word2007')->save($path);

        $this->components->info("Template LAKIP berhasil dibuat: {$path}");
        $this->components->info('Variabel: ${pemda}, ${instansi}, ${periode}, ${tabel_capaian_2026} (anchor baris), ${iku_bidang}, ${target}, ${realisasi}, ${capaian}, ${capaian_tahun_lalu}, ${tren}, ${pagu}, ${serapan_rp}, ${serapan_persen}, ${status}, ${catatan_footer}');

        return self::SUCCESS;
    }
}
