<?php  
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\Mahasiswa;
use DataTables;
use App\Models\Kehadiran;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use App\Exports\LogkehadiranExport;

class LogkehadiranController extends Controller
{    
    public function index()
    {  
        return view('member.kehadiran.index');
    }
    public function listdata()
    {
        return view('member.kehadiran.listdata');
    }
    public function listdataserver(Request $request)
    {
        if ($request->ajax()) {
            $data = Kehadiran::where("email",Auth::user()->email)
                                ->orderBy('tanggal', 'desc')->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', function($row){
                    return date("d-m-Y",strtotime($row->tanggal));
                })
                ->addColumn('status_kehadiran', function($row){
                    if($row->status_kehadiran == 'hadir'){
                        return '<span class="badge bg-success">Hadir</span>';
                    } elseif($row->status_kehadiran == 'sakit'){
                        return '<span class="badge bg-warning">Sakit</span>';
                    } elseif($row->status_kehadiran == 'izin'){
                        return '<span class="badge bg-info">Izin</span>';
                    } elseif($row->status_kehadiran == 'cuti'){
                        return '<span class="badge bg-danger">Tidak Hadir</span>';
                    } elseif($row->status_kehadiran == 'libur nasional'){
                        return '<span class="badge bg-danger">Libur Nasional</span>';
                    } else {
                        return '<span class="badge bg-secondary">-</span>';
                    }
                })
                ->addColumn('action', function($row){
                    $actionBtn = actionButtons(
                        editButton(url('logkehadiran/edit/'.$row->id_kehadiran), 'Edit Log Kehadiran'),
                        deleteButton($row->id_kehadiran, 'logkehadiran/destroy', 'dataTable', 'id_kehadiran')
                    );
                    return $actionBtn;
                })
                ->rawColumns(['action', 'status_kehadiran'])
                ->make(true);
        }
    }
    public function tambah(){
        $data = Kehadiran::where("email",Auth::user()->email)->where("tanggal",date("Y-m-d"))->first();
        return view('member.kehadiran.tambah',compact('data'));
    }
    
    public function insert(Request $request)
    {
        $mode = $request->mode;
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ], [
            'latitude.required' => 'Koordinat lokasi tidak ditemukan',
            'longitude.required' => 'Koordinat lokasi tidak ditemukan',
        ]);
        
        $validator->after(function($validator) use ($request) {
            // Validasi tanggal sudah terisi
            $cekdata = Kehadiran::where("email",Auth::user()->email)
                        ->where("tanggal",date("Y-m-d"))
                        ->where("status_kehadiran","!=","hadir")
                        ->exists();
            if ($cekdata) {
                $validator->errors()->add('error', 'Data pada tanggal tersebut terisi!');
            }

            // Validasi jarak
            $user = Auth::user();
            $isExemptFromLocationCheck = false; // Mahasiswa wajib cek lokasi, selainnya tidak

            if ($user->sistem_magang !== 'BDK') {
                $isExemptFromLocationCheck = true; // User selain mahasiswa BDK dikecualikan dari validasi lokasi
            }

            // Hari Jumat (WFA) dikecualikan dari validasi lokasi
            if (now()->isFriday()) {
                $isExemptFromLocationCheck = true;
            }
            
            // Validasi koordinat dalam radius
            if ($request->latitude && $request->longitude && !$isExemptFromLocationCheck) {
                $userLat = $request->latitude;
                $userLng = $request->longitude;
                
                if (!$this->isWithinOfficeRadius($userLat, $userLng)) {
                    $validator->errors()->add('error', 'Anda berada di luar radius kantor (maksimal 100 meter)');
                }
            }
        });

        if ($validator->fails()) {
            // Ambil pesan error pertama dan kembalikan sebagai session error
            $errorMessage = $validator->errors()->first();
            return redirect()->back()->with('error', $errorMessage);
        }
        $cekdata = Kehadiran::where("email", Auth::user()->email)
                            ->where("tanggal", date("Y-m-d"))
                            ->first();
                            
        if($cekdata) {
            //update
            if($mode === "datang") {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'email' => Auth::user()->email,
                    'waktu_masuk' => date("Y-m-d H:i:s"),
                    'status_kehadiran'=> 'hadir',
                ];
                $message = 'Anda berhasil absen masuk pada pukul ' . date("H:i") . ' WIB.';
            } else {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'email' => Auth::user()->email,
                    'waktu_pulang' => date("Y-m-d H:i:s"),
                    'status_kehadiran'=> 'hadir',
                ];
                $message = 'Anda berhasil absen pulang pada pukul ' . date("H:i") . ' WIB.';
            }
            
            $cekdata->update($data);
        } else {
            //insert
            if($mode === "datang") {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'email' => Auth::user()->email,
                    'waktu_masuk' => date("Y-m-d H:i:s"),
                    'status_kehadiran'=> 'hadir',
                ];
                $message = 'Anda berhasil absen masuk pada pukul ' . date("H:i") . ' WIB.';
            } else {
                $data = [
                    'tanggal' => date("Y-m-d"),
                    'email' => Auth::user()->email,
                    'waktu_pulang' => date("Y-m-d H:i:s"),
                    'status_kehadiran'=> 'hadir',
                ];
                $message = 'Anda berhasil absen pulang pada pukul ' . date("H:i") . ' WIB.';
            }

            Kehadiran::create($data);
        }

        return redirect()->back()->with('success', $message);
    }
    public function tambahizin(){
        $status_kehadiran=array("izin","sakit","cuti", "libur nasional");
        $data = [
            'status_kehadiran'=>$status_kehadiran
        ];
        return view('member.kehadiran.tambahizin',$data);  
    }
    public function insertizin(Request $request)
    {
        $validator = Validator::make($request->all(), [
           //
        ], [
           //
        ]);
        $validator->after(function($validator) use ($request) {
            $cekdata = Kehadiran::where("email",Auth::user()->email)
                        ->where("tanggal",date("Y-m-d"))
                        ->exists();
            if ($cekdata) {
                $validator->errors()->add('tanggal', 'Data pada tanggal tersebut terisi!');
            }
        });
        if ($validator->fails()) {
            return response()->json(['success'=>false,'message'=>'Data gagal disimpan!','errors' => $validator->errors()], 200);
        }
        $data = [
            'tanggal' => date("Y-m-d"),
            'email' => Auth::user()->email,
            'status_kehadiran'=> $request->status_kehadiran,
            'keterangan' => $request->keterangan,
        ];
        Kehadiran::create($data);
        return response()->json(['success'=>true,'message' => 'laporan berhasil disimpan'], 200);
    }
    
    public function export(){
        $email = Auth::user()->email;
        return Excel::download(new LogkehadiranExport($email), 'log_kehadiran.xlsx');
    }

    /**
     * Koordinat kantor (dapat ditambahkan lebih banyak lokasi)
     * Format: ['latitude' => lat, 'longitude' => lng, 'nama' => 'Nama Kantor']
     */
    private function getOfficeLocations()
    {
        return [
            [
                'name' => 'LLDIKTI Wilayah IV',
                'latitude' => -6.8992448,
                'longitude' => 107.6377182,
            ],
            // [
            //     'name' => 'Rumah Saya',
            //     'latitude' => -6.7645701,
            //     'longitude' => 108.2730677,
            // ]
        ];
    }

    /**
     * Cek apakah koordinat user berada dalam radius kantor (100 meter)
     */
    private function isWithinOfficeRadius($userLat, $userLng, $radiusInMeters = 100)
    {
        $offices = $this->getOfficeLocations();
        
        foreach ($offices as $office) {
            $distance = $this->calculateDistance(
                $userLat, 
                $userLng, 
                $office['latitude'], 
                $office['longitude']
            );
            
            // Jika dalam radius salah satu kantor, return true
            if ($distance <= $radiusInMeters) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Hitung jarak antara dua koordinat menggunakan formula Haversine
     * Return dalam meter
     */
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000; // Radius bumi dalam meter
        
        $latFrom = deg2rad($lat1);
        $lngFrom = deg2rad($lng1);
        $latTo = deg2rad($lat2);
        $lngTo = deg2rad($lng2);
        
        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;
        
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lngDelta / 2) * sin($lngDelta / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        $distance = $earthRadius * $c;
        
        return $distance; // Return dalam meter
    }
}