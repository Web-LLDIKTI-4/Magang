<?php

namespace App\Exports;

use App\Models\Kehadiran;
use App\Models\Dplmentoring;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Auth;

class LogkehadiranExport implements FromCollection, WithHeadings, WithMapping
{
    private $index = 0;
    private $email;

    public function __construct($email = null)
    {
        $this->email = $email;
    }

    /**
     * Mengambil koleksi data dari model Kehadiran
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Jika email diberikan, filter berdasarkan email tersebut (untuk mahasiswa)
        if ($this->email) {
            return Kehadiran::with(['mahasiswa'])
                ->where('email', $this->email)
                ->get();
        }
        
        // Ambil data sesuai dengan role user
        if (Auth::check() && Auth::user()->role == 'dpl') {
            return Kehadiran::with(['mahasiswa', 'dplmentoring'])
                ->whereHas('dplmentoring', function ($query) {
                    $query->where('email_dpl', Auth::user()->email);
                })
                ->get();
        } else {
            return Kehadiran::with(['mahasiswa'])->get();
        }
    }

    /**
     * Menentukan judul kolom pada Excel
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Mahasiswa',
            'Perguruan Tinggi',
            'Jam Masuk',
            'Jam Pulang',
        ];
    }

    /**
     * Memetakan data untuk setiap baris
     *
     * @param $item
     * @return array
     */
    public function map($item): array
    {
        $this->index++; // Increment index setiap kali map dipanggil
        return [
            $this->index,
            $item->tanggal,
            $item->mahasiswa->nama ?? '-',
            $item->mahasiswa->sp->nm_lemb ?? '-',
            $item->waktu_masuk,
            $item->waktu_pulang,
        ];
    }
}
