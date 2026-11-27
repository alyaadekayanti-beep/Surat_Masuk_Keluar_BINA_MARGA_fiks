<?php

namespace App\Services;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService
{
    // ─────────────────────────────────────────────────────────────
    // SURAT MASUK
    // ─────────────────────────────────────────────────────────────

    public function suratMasukExcel(array $filters = []): StreamedResponse
    {
        $data = $this->querySuratMasuk($filters)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Agenda Surat Masuk');

        // Header utama
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'AGENDA SURAT MASUK — BIDANG BINA MARGA');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        if (! empty($filters['tahun'])) {
            $sheet->mergeCells('A2:I2');
            $sheet->setCellValue('A2', 'Tahun ' . $filters['tahun']);
            $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Header kolom
        $headers = ['No', 'No. Surat', 'Tanggal Surat', 'Alamat Pengirim', 'Perihal',
                    'No. Petunjuk', 'No. Paket', 'Ruangan Tujuan', 'Status Disposisi'];
        $row = 4;
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue("{$col}{$row}", $h);
        }
        $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '006EC6']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical'   => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        // Data
        $no = 1;
        foreach ($data as $surat) {
            $row++;
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $surat->no_surat_auto ?: '-');
            $sheet->setCellValue("C{$row}", $surat->tanggal_surat?->format('d/m/Y'));
            $sheet->setCellValue("D{$row}", $surat->alamat_pengirim);
            $sheet->setCellValue("E{$row}", $surat->perihal);
            $sheet->setCellValue("F{$row}", $surat->no_petunjuk ?: '-');
            $sheet->setCellValue("G{$row}", $surat->no_paket ?: '-');
            $sheet->setCellValue("H{$row}", $surat->ruangan?->nama_ruangan ?: '-');
            $sheet->setCellValue("I{$row}", $surat->disposisi?->status ?: 'Belum Diproses');
        }

        // Border data
        if ($row >= 5) {
            $sheet->getStyle("A5:I{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
        }

        // Auto width
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'agenda-surat-masuk-' . now()->format('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function suratMasukPdf(array $filters = []): \Illuminate\Http\Response
    {
        $data = $this->querySuratMasuk($filters)->get();
        $tahun = $filters['tahun'] ?? null;

        $pdf = Pdf::loadView('admin.exports.surat-masuk-pdf', compact('data', 'tahun'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('agenda-surat-masuk-' . now()->format('Ymd') . '.pdf');
    }

    // ─────────────────────────────────────────────────────────────
    // SURAT KELUAR
    // ─────────────────────────────────────────────────────────────

    public function suratKeluarExcel(array $filters = []): StreamedResponse
    {
        $data = $this->querySuratKeluar($filters)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Agenda Surat Keluar');

        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'AGENDA SURAT KELUAR — BIDANG BINA MARGA');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        if (! empty($filters['tahun'])) {
            $sheet->mergeCells('A2:H2');
            $sheet->setCellValue('A2', 'Tahun ' . $filters['tahun']);
            $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $headers = ['No', 'No. Surat Otomatis', 'Tanggal Surat', 'Alamat Penerima',
                    'Perihal', 'No. Petunjuk', 'Bulan', 'No. Berkas'];
        $row = 4;
        foreach ($headers as $i => $h) {
            $sheet->setCellValue(chr(65 + $i) . $row, $h);
        }
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '16A34A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical'   => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $no = 1;
        foreach ($data as $surat) {
            $row++;
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $surat->no_surat_auto ?: ($surat->no_surat ?: '-'));
            $sheet->setCellValue("C{$row}", $surat->tanggal_surat?->format('d/m/Y'));
            $sheet->setCellValue("D{$row}", $surat->alamat_penerima);
            $sheet->setCellValue("E{$row}", $surat->perihal);
            $sheet->setCellValue("F{$row}", $surat->no_petunjuk ?: '-');
            $sheet->setCellValue("G{$row}", $surat->bulan ?: '-');
            $sheet->setCellValue("H{$row}", $surat->no_berkas ?: '-');
        }

        if ($row >= 5) {
            $sheet->getStyle("A5:H{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'agenda-surat-keluar-' . now()->format('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function suratKeluarPdf(array $filters = []): \Illuminate\Http\Response
    {
        $data = $this->querySuratKeluar($filters)->get();
        $tahun = $filters['tahun'] ?? null;

        $pdf = Pdf::loadView('admin.exports.surat-keluar-pdf', compact('data', 'tahun'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('agenda-surat-keluar-' . now()->format('Ymd') . '.pdf');
    }

    // ─────────────────────────────────────────────────────────────
    // Query helpers
    // ─────────────────────────────────────────────────────────────

    private function querySuratMasuk(array $filters): Builder
    {
        $query = SuratMasuk::with(['ruangan', 'disposisi'])->oldest();

        if (! empty($filters['tahun'])) {
            $query->whereYear('tanggal_surat', $filters['tahun']);
        }
        if (! empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('alamat_pengirim', 'like', "%{$s}%")
                  ->orWhere('no_surat_auto', 'like', "%{$s}%");
            });
        }
        return $query;
    }

    private function querySuratKeluar(array $filters): Builder
    {
        $query = SuratKeluar::query()->oldest();

        if (! empty($filters['tahun'])) {
            $query->whereYear('tanggal_surat', $filters['tahun']);
        }
        if (! empty($filters['bulan'])) {
            $query->where('bulan', $filters['bulan']);
        }
        if (! empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('alamat_penerima', 'like', "%{$s}%")
                  ->orWhere('no_surat_auto', 'like', "%{$s}%");
            });
        }
        return $query;
    }
}
