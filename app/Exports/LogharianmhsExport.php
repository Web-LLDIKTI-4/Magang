<?php

namespace App\Exports;

use App\Models\Logkegiatan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;

class LogharianmhsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Ambil data log bulanan
        $logkegiatan = Logkegiatan::with(['mahasiswa', 'dplmentoring'])
                    ->whereHas('dplmentoring', function ($query) {
                        $query->where('email_dpl', Auth::user()->email);
                    })
                    ->get();
        
        // Lakukan relasi yang diperlukan dan tambahkan judul kolom
        $data = $logkegiatan->map(function ($item, $key) {
            // Strip HTML tags dan decode HTML entities dari deskripsi
            $deskripsi = $item->deskripsi ?? '-';
            if ($deskripsi !== '-') {
                $deskripsi = html_entity_decode(strip_tags($deskripsi));
                $deskripsi = preg_replace('/\s+/', ' ', trim($deskripsi)); // Normalize whitespace
            }

            return [
                'No' => $key + 1, 
                'Nama Mahasiswa' => $item->mahasiswa->nama, 
                'NIM' => $item->mahasiswa->nim,
                'Perguruan Tinggi' => $item->mahasiswa->sp->nm_lemb, 
                'Tanggal' => $item->tanggal,
                'Deskripsi' => $deskripsi,    
                'KPI' => $item->kpi->nama_kpi,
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
            'Nama Mahasiswa',
            'NIM',
            'Perguruan Tinggi',
            'Tanggal',
            'Deskripsi',
            'KPI',
            // Tambahkan judul kolom lain sesuai kebutuhan
        ];
    }
}
