<?php

namespace App\Http\Controllers;

use App\Models\Kpi;
use App\Models\Kpitarget;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KpitargetController extends Controller
{
    public function index()
    {
        return view('admin.kpitarget.index');
    }

    public function listdata()
    {
        return view('admin.kpitarget.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $data = Kpitarget::join('kpi', 'kpi_target.id_kpi', '=', 'kpi.id_kpi')
                ->orderBy('kpi.nama_kpi', 'asc')
                ->select('kpi_target.*')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_kpi', function ($row) {
                    return $row->kpi->nama_kpi;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        editButton(url('kpitarget/edit/'.$row->id_target), 'Edit Target KPI'),
                        deleteButton($row->id_target, 'kpitarget/destroy', 'dataTable', 'id_target')
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action', 'nama_kpi'])
                ->make(true);
        }
    }

    public function tambah()
    {
        $data = [
            'kpi' => Kpi::get(),
        ];

        return view('admin.kpitarget.tambah', $data);
    }

    public function insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kpitarget' => 'required',
            'tahapan' => 'required',
            'persen' => 'required|numeric',
        ], [
            'nama_kpitarget.required' => 'Target KPI harus diisi.',
            'tahapan.required' => 'Tahapan KPI harus diisi.',
            'persen.required' => 'Persen harus diisi.',
            'persen.numeric' => 'Persen harus angka.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = Kpitarget::where('id_kpi', $request->id_kpi)
                ->where('nama_kpitarget', $request->nama_kpitarget)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('nama_kpitarget', 'Target KPI sudah ada!');
            }
        });

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }
        $data = [
            'id_kpi' => $request->id_kpi,
            'tahapan' => $request->tahapan,
            'nama_kpitarget' => $request->nama_kpitarget,
            'persen' => $request->persen,
        ];
        Kpitarget::create($data);

        // insert data dan tampilkan pesan
        return response()->json(['success' => true, 'message' => 'KPI berhasil disimpan'], 200);
    }

    public function edit(Request $request)
    {
        $kpi = Kpi::get();
        $kpitarget = Kpitarget::where('id_target', $request->id_target)->first();
        $data = [
            'kpi' => $kpi,
            'data' => $kpitarget,
        ];

        return view('admin.kpitarget.edit', $data);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kpitarget' => 'required',
            'tahapan' => 'required',
            'persen' => 'required|numeric',
        ], [
            'nama_kpitarget.required' => 'Target KPI harus diisi.',
            'tahapan.required' => 'Tahapan KPI harus diisi.',
            'persen.required' => 'Persen harus diisi.',
            'persen.numeric' => 'Persen harus angka.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = Kpitarget::where('id_kpi', $request->id_kpi)
                ->where('nama_kpitarget', $request->nama_kpitarget)
                ->where('id_target', '!=', $request->id_target)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('nama_kpitarget', 'Target KPI sudah ada!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }

        // Jika validasi berhasil, lanjutkan dengan menyimpan data ke dalam database
        $kpitarget = kpitarget::find($request->id_target); // Temukan data berdasarkan id
        if (! $kpitarget) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!',
            ], 404); // Menggunakan status kode 404 untuk menunjukkan bahwa data tidak ditemukan
        }

        $data = [
            'id_kpi' => $request->id_kpi,
            'tahapan' => $request->tahapan,
            'nama_kpitarget' => $request->nama_kpitarget,
            'persen' => $request->persen,
        ];
        $kpitarget->update($data);

        // insert data dan tampilkan pesan
        return response()->json([
            'success' => true,
            'message' => 'KPI berhasil disimpan',
        ], 200);
    }

    public function destroy(Request $request)
    {
        if ($request->has('id_target')) {
            // Lakukan tindakan penghapusan di sini
            $id = $request->id_target;
            // cek apakah sudah di gunakan di relasi lain

            Kpitarget::find($id)->delete();

            // Beri respons berhasil
            return responseSuccess('Data berhasil dihapus');
        } else {
            // Jika tidak ada id yang diterima, kembalikan pesan kesalahan
            return responseError('Tidak ada ID yang diterima', [], 400);
        }
    }
}
