<?php

namespace App\Exports;

use App\Models\Kpicapaian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CapaiankpiExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Ambil data log bulanan
        $kpicapaian = Kpicapaian::all();

        // Lakukan relasi yang diperlukan dan tambahkan judul kolom
        $data = $kpicapaian->map(function ($item, $key) {
            $desa = $item->pjdesa->desa->desa ?? '';
            $pjdesa = $item->email ?? '';
            $kpi = $item->kpi ? $item->kpi->nama_kpi : null;
            $tahapan = $item->target ? $item->target->tahapan : null;
            $target_kpi = $item->target ? $item->target->nama_kpitarget : null;
            
            // Strip HTML tags
            $permasalahan = $item->permasalahan ?? '-';
            if ($permasalahan !== '-') {
                $permasalahan = html_entity_decode(strip_tags($permasalahan));
                $permasalahan = preg_replace('/\s+/', ' ', trim($permasalahan));
            }
            $solusi = $item->solusi ?? '-';
            if ($solusi !== '-') {
                $solusi = html_entity_decode(strip_tags($solusi));
                $solusi = preg_replace('/\s+/', ' ', trim($solusi));
            }
            $kendala = $item->kendala ?? '-';
            if ($kendala !== '-') {
                $kendala = html_entity_decode(strip_tags($kendala));
                $kendala = preg_replace('/\s+/', ' ', trim($kendala));
            }

            return [
                'No' => $key + 1, 
                'Posisi Magang' => $desa, 
                'Ketua Kelompok' => $pjdesa, 
                'KPI' => $kpi, 
                'Tahapan' => $tahapan, 
                'Target KPI' => $target_kpi,
                'Status Capaian' => $item->status_capaian == 'Y' ? 'Tercapai' : 'Tidak Tercapai',
                'Tautan' => $item->tautan,
                'Permasalahan' => $permasalahan,
                'Solusi' => $solusi,
                'Rencana Selanjutnya' => $kendala,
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
        // Tentukan judul kolom
        return [
            'No',
            'Posisi Magang',
            'Ketua Kelompok',
            'KPI',
            'Tahapan',
            'Target KPI',
            'Status Capaian',
            'Tautan',
            'Permasalahan',
            'Solusi',
            'Rencana Selanjutnya',
            // Tambahkan judul kolom lain sesuai kebutuhan
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getColumnDimension('H')->setAutosize(false);
        $sheet->getColumnDimension('H')->setWidth(100); // Set lebar
        $sheet->getColumnDimension('I')->setAutosize(false);
        $sheet->getColumnDimension('I')->setWidth(150); // Set lebar
        $sheet->getColumnDimension('J')->setAutosize(false);
        $sheet->getColumnDimension('J')->setWidth(150); // Set lebar
        $sheet->getColumnDimension('K')->setAutosize(false);
        $sheet->getColumnDimension('K')->setWidth(150); // Set lebar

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
