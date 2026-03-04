<?php

namespace App\Exports;

use App\Models\Tugasakhir;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaptugasakhirExport implements FromCollection, WithHeadings, WithColumnFormatting, WithStyles, ShouldAutoSize, WithEvents
{
     /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Ambil data log bulanan
        if (auth()->user()->hasRole('dpl')) {
            $tugasakhir = Tugasakhir::with(['mahasiswa', 'dplmentoring'])
                ->whereHas('dplmentoring', function ($query) {
                    $query->where('email_dpl', auth()->user()->email);
                })
                ->get();
        } else {
            $tugasakhir = Tugasakhir::with('mahasiswa')->get();
        }

        // Lakukan relasi yang diperlukan dan tambahkan judul kolom
        $data = $tugasakhir->map(function ($item, $key) {
            $nama_lemb = $item->mahasiswa ? $item->mahasiswa->sp->nm_lemb : null;
            $nama = $item->mahasiswa ? $item->mahasiswa->nama : null;
            $nim = $item->mahasiswa ? $item->mahasiswa->nim : null;
            $program_studi = $item->mahasiswa ? $item->mahasiswa->prodi : null;

            return [
                'No' => $key + 1, 
                'NIM' => $nim, // Tambahkan tanda kutip agar Excel membaca sebagai teks
                'Nama' => $nama,
                'Perguruan Tinggi' => $nama_lemb,
                'Program Studi' => $program_studi,
                'Tautan' => $item->tautan,
                // 'Nilai' => $item->nilai_dpl,
                    // Tambahkan kolom lain sesuai kebutuhan
            ];
        });

        return $data;
    }

    /**
     * @return array
     */
    
    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama',
            'Perguruan Tinggi',
            'Program Studi',
            'Tautan',
            // 'Nilai',
            // Tambahkan judul kolom lain sesuai kebutuhan
        ];
    }

    /**
     * Format kolom NIM sebagai teks
     * @return array
     */
    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT, // Kolom B (Nim) sebagai teks
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getColumnDimension('F')->setAutosize(false);
        $sheet->getColumnDimension('F')->setWidth(100); // Set lebar
    
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getRowDimension(1)->setRowHeight(20);
                
                // Add borders to all cells
                $highestRow = $event->sheet->getDelegate()->getHighestRow();
                $highestColumn = $event->sheet->getDelegate()->getHighestColumn();
                $range = 'A1:' . $highestColumn . $highestRow;
                
                $event->sheet->getDelegate()->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }
}
