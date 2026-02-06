<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\Kecamatan;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KecamatanController extends Controller
{
    public function index()
    {
        return view('admin.kecamatan.index');
    }

    public function listdata()
    {
        return view('admin.kecamatan.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $data = Kecamatan::get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        editButton(url('kecamatan/edit/'.$row->id_kecamatan), 'Edit Tim Kerja'),
                        deleteButton($row->id_kecamatan, 'kecamatan/destroy', 'dataTable')
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function tambah()
    {
        return view('admin.kecamatan.tambah');
    }

    public function insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kecamatan' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (! isset($value) || $value === '' || $value === null) {
                        $fail('Nama Tim Kerja harus diisi.');
                    }
                },
            ],
        ], [
            'kecamatan.required' => 'Nama Tim Kerja harus diisi.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = Kecamatan::where('kecamatan', $request->kecamatan)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('kecamatan', 'Data sudah ada!');
            }
        });

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }
        $data = [
            'kecamatan' => $request->kecamatan,
        ];
        Kecamatan::create($data);

        // insert data dan tampilkan pesan
        return response()->json(['success' => true, 'message' => 'Data berhasil disimpan'], 200);
    }

    public function edit(Request $request)
    {
        $kecamatan = Kecamatan::where('id_kecamatan', $request->id_kecamatan)->first();
        $data = [
            'data' => $kecamatan,
        ];

        return view('admin.kecamatan.edit', $data);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kecamatan' => 'required',
        ], [
            'kecamatan.required' => 'Nama Tim Kerja harus isi.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = Kecamatan::where('kecamatan', $request->kecamatan)
                ->where('id_kecamatan', '!=', $request->id_kecamatan)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('kecamatan', 'Data sudah ada!');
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
        $kecamatan = Kecamatan::find($request->id_kecamatan); // Temukan data berdasarkan id
        if (! $kecamatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!',
            ], 404); // Menggunakan status kode 404 untuk menunjukkan bahwa data tidak ditemukan
        }

        $data = [
            'kecamatan' => $request->kecamatan,
        ];
        $kecamatan->update($data);

        // insert data dan tampilkan pesan
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ], 200);
    }

    public function destroy(Request $request)
    {
        if ($request->has('id_kecamatan')) {
            // Lakukan tindakan penghapusan di sini
            $id = $request->id_kecamatan;
            // cek apakah sudah di gunakan di relasi lain
            $cekdata = Desa::where('id_kecamatan', $request->id_kecamatan)->exists();
            if ($cekdata) {
                return responseWarning('Data gagal dihapus karena digunakan oleh Posisi Magang');
            } else {
                Kecamatan::find($id)->delete();

                // Beri respons berhasil
                return responseSuccess('Data berhasil dihapus');
            }

        } else {
            // Jika tidak ada id yang diterima, kembalikan pesan kesalahan
            return responseError('Tidak ada ID yang diterima', [], 400);
        }
    }
}
