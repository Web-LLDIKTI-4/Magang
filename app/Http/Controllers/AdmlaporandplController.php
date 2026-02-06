<?php  
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\Mahasiswa;
use DataTables;
use App\Models\Dpllaporan;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Exports\LogbulanandplExport;


class AdmlaporandplController extends Controller
{    
    public function index()
    {  
        return view('admin.laporandpl.index');
    }
    public function listdata()
    {
        return view('admin.laporandpl.listdata');
    }
    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            
            $data = Dpllaporan::get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('deskripsi', function($row){
                    return $row->deskripsi.'<br><a href="'.$row->tautan.'" target="_blank">'.$row->tautan.'</a>';
                })
                ->addColumn('nama_bulan', function($row){
                    return Carbon::create()->month($row->bulan)->format('F');
                })
                ->addColumn('nama_dpl', function($row){
                    return $row->user->name;
                })
                ->addColumn('action', function($row){
                    $actionBtn = actionButtons(
                        editButton(url('admlaporandpl/edit/'.$row->id_laporan), 'Edit Laporan DPL'),
                        deleteButton($row->id_laporan, 'admlaporandpl/destroy', 'dataTable')
                    );
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }
    public function export(){
        return Excel::download(new LogbulanandplExport, 'logbulanan_dpl.xlsx');
    }
}