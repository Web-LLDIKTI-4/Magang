<?php

namespace App\Exports;

use App\Models\Logbulanan;
use Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LogbulananmhsExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Ambil data log bulanan
        // $logbulanan = Logbulanan::all();
        if (Auth::check() && Auth::user()->role == 'dpl') {
            $logbulanan = Logbulanan::with(['mahasiswa.sp', 'dplmentoring'])
                ->whereHas('dplmentoring', function ($query) {
                    $query->where('email_dpl', Auth::user()->email);
                })
                ->get();
        } else {
            $logbulanan = Logbulanan::with(['mahasiswa.sp'])->get();
        }
        // Lakukan relasi yang diperlukan dan tambahkan judul kolom
        $data = $logbulanan->map(function ($item, $key) {
            // Strip HTML tags dari deskripsi
            $deskripsi = $item->deskripsi ?? '-';

            if ($deskripsi !== '-') {
                $deskripsi = html_entity_decode(strip_tags($deskripsi));
                $deskripsi = preg_replace('/\s+/', ' ', trim($deskripsi)); // Normalize whitespace
            }

            return [
                'No' => $key + 1,
                'Nama Mahasiswa' => $item->mahasiswa ? $item->mahasiswa->nama : '-',
                'NIM' => $item->mahasiswa ? $item->mahasiswa->nim : '-',
                'Perguruan Tinggi' => ($item->mahasiswa && $item->mahasiswa->sp) ? $item->mahasiswa->sp->nm_lemb : '-',
                'Bulan' => nama_bulan($item->bulan) ?? '-',
                'Deskripsi' => $deskripsi,
                // 'Nilai' => $item->nilai ?? '0',
                // Tambahkan kolom lain sesuai kebutuhan
            ];
        });

        return $data;
    }

    public function headings(): array
    {
        // Tentukan judul kolom
        return [
            'No',
            'Nama Mahasiswa',
            'NIM',
            'Perguruan Tinggi',
            'Bulan',
            'Deskripsi',
            // 'Nilai',
            // Tambahkan judul kolom lain sesuai kebutuhan
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Kolom A center
        $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getStyle('G')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getColumnDimension('F')->setAutosize(false);
        $sheet->getColumnDimension('F')->setWidth(150); // Set lebar kolom F untuk deskripsi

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
