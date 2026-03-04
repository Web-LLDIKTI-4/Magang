<?php

namespace App\Exports;

use App\Models\Tugasakhir;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaptugasakhirExport implements FromCollection, WithHeadings, WithColumnFormatting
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
            $program_studi = $item->mahasiswa ? $item->mahasiswa->sp->prodi : null;

            return [
                'No' => $key + 1, 
                'Nim' => $nim, // Tambahkan tanda kutip agar Excel membaca sebagai teks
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
            'Nim',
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
}
