<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths, WithEvents
{
    protected $ekskulId;
    protected $siswaId;
    protected $title;

    public function __construct($ekskulId = null, $siswaId = null)
    {
        $this->ekskulId = $ekskulId;
        $this->siswaId = $siswaId;

        if ($this->siswaId) {
            $this->title = 'Nilai Saya';
        } elseif ($this->ekskulId) {
            $ekskul = \App\Models\Ekskul::find($this->ekskulId);
            $this->title = $ekskul ? $ekskul->nama_ekskul : 'Absensi Ekskul';
        } else {
            $this->title = 'Semua Absensi Ekskul';
        }
    }

    public function collection()
    {
        $query = Absensi::with(['siswa', 'ekskul']);

        if ($this->siswaId) {
            // Export for specific student
            $query->where('siswa_id', $this->siswaId)
                  ->whereHas('siswa.daftar', function ($q) {
                      $q->where('status', 'disetujui');
                  });
        } elseif ($this->ekskulId) {
            // Export for specific ekskul
            $query->where('ekskul_id', $this->ekskulId)
                  ->whereHas('siswa.daftar', function ($q) {
                      $q->where('ekskul_id', $this->ekskulId)
                        ->where('status', 'disetujui');
                  });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'NIS',
            'Ekskul',
            'Tanggal',
            'Status Hadir',
            'Nilai Angka',
            'Nilai Huruf',
        ];
    }

    public function map($absensi): array
    {
        static $rowNumber = 0;
        $rowNumber++;

        return [
            $rowNumber,
            $absensi->siswa->nama,
            $absensi->siswa->nis,
            $absensi->ekskul->nama_ekskul,
            $absensi->tanggal ? $absensi->tanggal->format('d/m/Y') : '-',
            $this->formatStatusHadir($absensi->status_hadir),
            $absensi->nilai_angka ?? '-',
            $absensi->nilai_huruf ?? '-',
        ];
    }

    private function formatStatusHadir($status)
    {
        if (!$status) return '-';

        $statusMap = [
            'hadir' => 'Hadir',
            'tidak_hadir' => 'Tidak Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
        ];

        return $statusMap[$status] ?? $status;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,   // No
            'B' => 25,  // Nama Siswa
            'C' => 15,  // NIS
            'D' => 20,  // Ekskul
            'E' => 12,  // Tanggal
            'F' => 15,  // Status Hadir
            'G' => 12,  // Nilai Angka
            'H' => 12,  // Nilai Huruf
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the header row
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F81BD'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;
                $highestRow = $sheet->getHighestRow();

                // Apply borders to all cells
                $sheet->getStyle('A1:H' . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Center align the 'No' column
                $sheet->getStyle('A2:A' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Center align numeric columns
                $sheet->getStyle('G2:G' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H2:H' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Auto-size columns (override the fixed widths for better fit)
                foreach (range('A', 'H') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Set minimum widths
                $sheet->getColumnDimension('A')->setWidth(8);
                $sheet->getColumnDimension('C')->setWidth(15);
                $sheet->getColumnDimension('E')->setWidth(12);
                $sheet->getColumnDimension('G')->setWidth(12);
                $sheet->getColumnDimension('H')->setWidth(12);
            },
        ];
    }
}
