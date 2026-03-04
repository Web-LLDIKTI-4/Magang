<?php

namespace App\Exports;

use App\Models\Logkegiatan;
use App\Models\Mahasiswa;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use DB;

class LogkegiatanExport implements FromCollection, WithHeadings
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
                return [
                    'No' => $key + 1,
                    'Nama Mahasiswa' => $mahasiswa ? $mahasiswa->nama : '-',
                    'NIM' => $mahasiswa ? strval($mahasiswa->nim) : '-',
                    'Perguruan Tinggi' => $mahasiswa && $mahasiswa->sp ? $mahasiswa->sp->nm_lemb : '-',
                    'Tanggal' => $item->tanggal,
                    'Deskripsi' => strip_tags($item->deskripsi),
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
                'Nama Mahasiswa' => $item->nama, 
                'NIM' => strval($item->nim),
                'Perguruan Tinggi' => $item->sp->nm_lemb, 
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
}
