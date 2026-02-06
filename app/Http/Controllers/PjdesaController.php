<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Kpicapaian;
use App\Models\Pjdesa;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PjdesaController extends Controller
{
    public function index()
    {
        return view('admin.pjdesa.index');
    }

    public function listdata()
    {
        return view('admin.pjdesa.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $data = Pjdesa::with(['desa.kecamatan', 'mahasiswa.sp'])->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('kecamatan', function ($row) {
                    return $row->desa->kecamatan->kecamatan ?? '';
                })
                ->addColumn('desa', function ($row) {
                    return optional($row->desa)->desa ?? '';
                })
                ->addColumn('pjdesa', function ($row) {
                    $nama = optional($row->mahasiswa)->nama ?? 'N/A';
                    $lemb = optional(optional($row->mahasiswa)->sp)->nm_lemb ?? 'N/A';

                    return $nama.' | '.$lemb;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        editButton(url('pjdesa/edit/'.$row->id_pjdesa), 'Edit PJ Desa'),
                        deleteButton($row->id_pjdesa, 'pjdesa/destroy', 'dataTable')
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action', 'kecamatan'])
                ->make(true);
        }
    }

    public function tambah()
    {
        $kecamatan = Kecamatan::get();
        $user = User::where('akses', 'pjdesa')->get();
        $data = [
            'kecamatan' => $kecamatan,
            'user' => $user,
        ];

        return view('admin.pjdesa.tambah', $data);
    }

    public function insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_desa' => 'required',
            'email' => 'required',
        ], [
            'id_desa.required' => 'Posisi Magang harus dipilih.',
            'email.required' => 'Ketua Kelompok Magang harus dipilih.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = Pjdesa::where('email', $request->email)
                ->where('id_desa', $request->id_desa)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('email', 'Data sudah ada!');
            }
        });

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }
        $data = [
            'id_desa' => $request->id_desa,
            'email' => $request->email,
        ];
        Pjdesa::create($data);

        // insert data dan tampilkan pesan
        return response()->json(['success' => true, 'message' => 'Data berhasil disimpan'], 200);
    }

    public function edit(Request $request)
    {
        $pjdesa = Pjdesa::where('id_pjdesa', $request->id_pjdesa)->first();
        $kecamatan = Kecamatan::get();
        $user = User::where('akses', 'pjdesa')->get();
        $data = [
            'data' => $pjdesa,
            'kecamatan' => $kecamatan,
            'user' => $user,
        ];

        return view('admin.pjdesa.edit', $data);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_desa' => 'required',
            'email' => 'required',
        ], [
            'id_desa.required' => 'Desa harus dipilih.',
            'email.required' => 'PJ Desa harus dipilih.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = Pjdesa::where('email', $request->email)
                ->where('id_desa', $request->id_desa)
                ->where('id_pjdesa', '!=', $request->id_pjdesa)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('email', 'Data sudah ada!');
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
        $pjdesa = Pjdesa::find($request->id_pjdesa); // Temukan data berdasarkan id
        if (! $pjdesa) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!',
            ], 404); // Menggunakan status kode 404 untuk menunjukkan bahwa data tidak ditemukan
        }

        $data = [
            'id_desa' => $request->id_desa,
            'email' => $request->email,
        ];
        $pjdesa->update($data);

        // insert data dan tampilkan pesan
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ], 200);
    }

    public function destroy(Request $request)
    {
        if ($request->has('id_pjdesa')) {
            $id = $request->id_pjdesa;
            $pjdesa = Pjdesa::where('id_pjdesa', $id)->first();
            // cek dulu apakah sudah ada capaian
            $exists = Kpicapaian::where('email', $pjdesa->email)->exists();
            if ($exists) {
                return responseWarning('Data tidak dapat dihapus karena terkait dengan data capaian');
            } else {
                // Lakukan tindakan penghapusan di sini
                Pjdesa::find($id)->delete();

                // Beri respons berhasil
                return responseSuccess('Data berhasil dihapus');
            }
        } else {
            // Jika tidak ada id yang diterima, kembalikan pesan kesalahan
            return responseError('Tidak ada ID yang diterima', [], 400);
        }
    }
}
