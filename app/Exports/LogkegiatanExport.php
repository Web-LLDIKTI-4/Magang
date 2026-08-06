<?php

namespace App\Exports;

use App\Models\Logkegiatan;
use App\Models\Mahasiswa;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Auth;
use DB;

class LogkegiatanExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    protected $email;

    public function __construct($email = null)
    {
        $this->email = $email;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Jika email diberikan, export log harian detail untuk mahasiswa tersebut
        if ($this->email) {
            $logkegiatan = Logkegiatan::where('email', $this->email)
                ->orderBy('tanggal', 'asc')
                ->get();
            
            $mahasiswa = Mahasiswa::where('email', $this->email)->first();
            
            $data = $logkegiatan->map(function ($item, $key) use ($mahasiswa) {
                // Strip HTML tags dan decode HTML entities dari deskripsi
                $deskripsi = $item->deskripsi ?? '-';
                if ($deskripsi !== '-') {
                    $deskripsi = html_entity_decode(strip_tags($deskripsi));
                    $deskripsi = preg_replace('/\s+/', ' ', trim($deskripsi));
                }

                return [
                    'No' => $key + 1,
                    'Nama Mahasiswa' => $mahasiswa ? $mahasiswa->nama : '-',
                    'NIM' => $mahasiswa ? $mahasiswa->nim : '-',
                    'Perguruan Tinggi' => $mahasiswa && $mahasiswa->sp ? $mahasiswa->sp->nm_lemb : '-',
                    'Tanggal' => $item->tanggal,
                    'Deskripsi' => $deskripsi,
                    'KPI' => $item->kpi ? $item->kpi->nama_kpi : '-',
                ];
            });

            return $data;
        }

        // Jika tidak ada email, export semua mahasiswa dengan jumlah hari
        $logkegiatan = Mahasiswa::get();
        
        $data = $logkegiatan->map(function ($item, $key) {
            return [
                'No' => $key + 1, 
                'Nama Mahasiswa' => $item->nama ?? '-', 
                'NIM' => $item->nim ?? '-',
                'Perguruan Tinggi' => $item->sp->nm_lemb ?? '-', 
                'Jumlah Hari' => Logkegiatan::where('email', $item->email)
                ->select(DB::raw('count(distinct tanggal) as count'))
                ->value('count'),
            ];
        });

        return $data;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Jika export per mahasiswa, gunakan heading detail
        if ($this->email) {
            return [
                'No',
                'Nama Mahasiswa',
                'NIM',
                'Perguruan Tinggi',
                'Tanggal',
                'Deskripsi',
                'KPI',
            ];
        }

        // Heading untuk export semua mahasiswa
        return [
            'No',
            'Nama Mahasiswa',
            'NIM',
            'Perguruan Tinggi',
            'Jumlah Hari',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        if ($this->email) {
            $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getColumnDimension('F')->setAutosize(false);
            $sheet->getColumnDimension('F')->setWidth(150); // Set lebar kolom F untuk deskripsi
            $sheet->getColumnDimension('G')->setAutosize(false);
            $sheet->getColumnDimension('G')->setWidth(100); // Set lebar kolom G untuk KPI
        } else {
            $sheet->getStyle('A')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('D')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('E')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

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
                
                // Format kolom NIM (C) sebagai teks agar tidak menjadi scientific notation
                $event->sheet->getDelegate()->getStyle('C' . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
                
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
