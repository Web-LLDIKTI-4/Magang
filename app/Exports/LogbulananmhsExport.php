<?php

namespace App\Exports;

use App\Models\Logbulanan;
use Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LogbulananmhsExport implements FromCollection, WithHeadings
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
                'Bulan' => $item->bulan ?? '-',
                'Deskripsi' => $deskripsi,
                'Nilai' => $item->nilai ?? '0',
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
            'Nilai',
            // Tambahkan judul kolom lain sesuai kebutuhan
        ];
    }
}
