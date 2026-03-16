<?php

namespace App\Http\Controllers;

use App\Exports\LogkehadiranExport;
use App\Models\Kehadiran;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AdmlogkehadiranController extends Controller
{
    public function index()
    {
        return view('admin.logkehadiran.index');
    }

    public function listdata()
    {
        return view('admin.logkehadiran.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            if (Auth::check() && Auth::user()->role == 'dpl') {
                $data = Kehadiran::with(['mahasiswa', 'dplmentoring'])
                    ->whereHas('dplmentoring', function ($query) {
                        $query->where('email_dpl', Auth::user()->email);
                    })
                    ->orderBy('tanggal', 'desc')
                    ->get();
            } else {
                $data = Kehadiran::with(['mahasiswa'])->orderBy('tanggal', 'desc')->get();
            }

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_mahasiswa', function ($row) {
                    return $row->mahasiswa->nama ?? '-';
                })
                ->addColumn('nm_lemb', function ($row) {
                    return $row->mahasiswa->sp->nm_lemb ?? '-';
                })
                ->addColumn('status_kehadiran', function ($row) {
                    if ($row->status_kehadiran == 'hadir') {
                        return '<span class="badge bg-success">Hadir</span>';
                    } elseif ($row->status_kehadiran == 'sakit') {
                        return '<span class="badge bg-warning">Sakit</span>';
                    } elseif ($row->status_kehadiran == 'izin') {
                        return '<span class="badge bg-info">Izin</span>';
                    } elseif ($row->status_kehadiran == 'cuti') {
                        return '<span class="badge bg-danger">Tidak Hadir</span>';
                    } elseif($row->status_kehadiran == 'libur nasional'){
                        return '<span class="badge bg-danger">Libur Nasional</span>';
                    } else {
                        return '<span class="badge bg-secondary">-</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        editButton(
                            url('admlogkehadiran/edit/'.$row->id_kehadiran),
                            'Edit Kehadiran Mahasiswa'
                        ),
                        deleteButton(
                            $row->id_kehadiran,
                            'admlogkehadiran/destroy',
                            'dataTable',
                            'id_kehadiran'
                        )
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action', 'status_kehadiran'])
                ->make(true);
        }
    }

    public function export()
    {
        return Excel::download(new LogkehadiranExport, 'logkehadiran_mahasiswa.xlsx');
    }
}
