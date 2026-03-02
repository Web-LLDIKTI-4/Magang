<?php

namespace App\Http\Controllers;

use App\Models\Kpi;
use App\Models\Kpicapaian;
use App\Models\Kpitarget;
use App\Models\Pjdesa;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KpicapaianController extends Controller
{
    public function index()
    {
        return view('member.kpicapaian.index');
    }

    public function listdata()
    {
        return view('member.kpicapaian.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $data = Kpicapaian::where('email', Auth::user()->email)->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_kpi', function ($row) {
                    return $row->kpi->nama_kpi;
                })
                ->addColumn('tahapan', function ($row) {
                    return $row->target->tahapan;
                })
                ->addColumn('nama_kpitarget', function ($row) {
                    return $row->target->nama_kpitarget;
                })
                ->editColumn('status_capaian', function ($row) {
                    if ($row->status_capaian == 'Y') {
                        return '<span class="badge bg-success">Tercapai</span>';
                    } elseif ($row->status_capaian == 'N') {
                        return '<span class="badge bg-danger">Tidak Tercapai</span>';
                    } else {
                        return '<span class="badge bg-secondary">Belum Diisi</span>';
                    }
                })
                ->addColumn('tautan', function ($row) {
                    return '<a href="'.$row->tautan.'" target="_blank">'.$row->tautan.'</a>';
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = actionButtons(
                        editButton(url('kpicapaian/edit/'.$row->id_capaian), 'Edit Capaian KPI'),
                        deleteButton($row->id_capaian, 'kpicapaian/destroy', 'dataTable', 'id_capaian')
                    );

                    return $actionBtn;
                })
                ->rawColumns(['action', 'tautan', 'status_capaian'])
                ->make(true);
        }
    }

    public function kpitarget(Request $request)
    {
        $kpitarget = Kpitarget::where('id_kpi', $request->id_kpi)->get();

        return view('member.kpicapaian.kpitarget', compact('kpitarget'));
    }

    public function tambah()
    {
        $kpi = Kpi::orderBy('nama_kpi')->get();
        $kpitarget = Kpitarget::orderBy('nama_kpitarget')->get();
        $data = [
            'kpi' => $kpi,
            'kpitarget' => $kpitarget,
        ];

        return view('member.kpicapaian.tambah', $data);
    }

    public function insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tautan' => 'required',
            'permasalahan' => 'required',
            'solusi' => 'required',
            'kendala' => 'required',
            'id_kpi' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if (! isset($request[$attribute]) || $value === 'null') {
                        $fail('KPI harus dipilih.');
                    }
                },
            ],
            'id_target' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if (! isset($request[$attribute]) || $value === 'null') {
                        $fail('Tahapan harus dipilih.');
                    }
                },
            ],
        ], [
            'tautan.required' => 'Tautan harus isi.',
            'permasalahan.required' => 'Permasalahan harus isi.',
            'solusi.required' => 'Solusi harus isi.',
            'kendala.required' => 'Rencana Selanjutnya harus isi.',
            'id_target.required' => 'Tahapan harus dipilih.',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }

        $cekdatatahapan = Kpitarget::where('id_target', $request->id_target)->first();
        $tahapan = intval(preg_replace('/[^0-9]+/', '', $cekdatatahapan->tahapan));

        $validator->after(function ($validator) use ($request, $tahapan) {
            $cekdata = Kpicapaian::where('id_kpi', $request->id_kpi)
                ->where('id_target', $request->id_target)
                ->where('email', Auth::user()->email)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('id_target', 'Data sudah ada!');
            }

            if (! $request->id_target || $request->id_target == 'null') {
                $validator->errors()->add('id_target', 'Target KPI harus dipilih!');
            }

            $tahapansebelumnya = Kpicapaian::where('id_kpi', $request->id_kpi)
                ->where('email', Auth::user()->email)
                ->max('tahapan');

            // if ($tahapan != 1 && $tahapansebelumnya + 1 != $tahapan) {
            //     $validator->errors()->add('id_target', ''.$tahapan.'Tahapan sebelumnya harus di isi!'.$tahapansebelumnya + 1);
            // }

            $pjdesa = Pjdesa::where('email', Auth::user()->email)->exists();
            if (! $pjdesa) {
                $validator->errors()->add('kendala', 'Akun anda belum di set sebagai Ketua Kelompok Magang!');
            }

        });

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }
        $pjdesa = Pjdesa::where('email', Auth::user()->email)->first();
        $data = [
            'id_kpi' => $request->id_kpi,
            'id_target' => $request->id_target,
            'email' => Auth::user()->email,
            'status_capaian' => $request->status_capaian,
            'tautan' => $request->tautan,
            'permasalahan' => $request->permasalahan,
            'solusi' => $request->solusi,
            'kendala' => $request->kendala,
            'tahapan' => $tahapan,
            'id_pjdesa' => $pjdesa->id_pjdesa,
        ];
        Kpicapaian::create($data);

        // insert data dan tampilkan pesan
        return response()->json(['success' => true, 'message' => 'Capaian KPI berhasil disimpan'], 200);
    }

    public function edit(Request $request)
    {
        $kpicapaian = Kpicapaian::where('id_capaian', $request->id_capaian)->first();
        $kpi = Kpi::orderBy('nama_kpi')->get();
        $kpitarget = Kpitarget::orderBy('nama_kpitarget')->get();
        $data = [
            'kpi' => $kpi,
            'data' => $kpicapaian,
            'kpitarget' => $kpitarget,
        ];

        return view('member.kpicapaian.edit', $data);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tautan' => 'required',
            'permasalahan' => 'required',
            'solusi' => 'required',
            'kendala' => 'required',
            'id_target' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if (! isset($request[$attribute]) || $value === 'null') {
                        $fail('Tahapan harus dipilih.');
                    }
                },
            ],
        ], [
            'tautan.required' => 'Tautan harus isi.',
            'permasalahan.required' => 'Permasalahan harus isi.',
            'solusi.required' => 'Solusi harus isi.',
            'kendala.required' => 'Rencana Selanjutnya harus isi.',
            'id_target.required' => 'Tahapan harus dipilih.',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data gagal disimpan!', 'errors' => $validator->errors()], 200);
        }

        $validator->after(function ($validator) use ($request) {
            $cekdata = Kpicapaian::where('id_kpi', $request->id_kpi)
                ->where('id_target', $request->id_target)
                ->where('email', Auth::user()->email)
                ->where('id_capaian', '!=', $request->id_capaian)
                ->exists();
            if ($cekdata) {
                $validator->errors()->add('tautan', 'Data sudah ada!');
            }
            if (! $request->id_target || $request->id_target == 'null') {
                $validator->errors()->add('id_target', 'Target KPI harus dipilih!');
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
        $kpicapaian = Kpicapaian::find($request->id_capaian); // Temukan data berdasarkan id
        if (! $kpicapaian) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan!',
            ], 404); // Menggunakan status kode 404 untuk menunjukkan bahwa data tidak ditemukan
        }
        $cekdatatahapan = Kpitarget::where('id_target', $request->id_target)->first();
        $tahapan = intval(preg_replace('/[^0-9]+/', '', $cekdatatahapan->tahapan));

        $pjdesa = Pjdesa::where('email', Auth::user()->email)->first();
        $data = [
            'id_kpi' => $request->id_kpi,
            'id_target' => $request->id_target,
            'email' => Auth::user()->email,
            'status_capaian' => $request->status_capaian,
            'tautan' => $request->tautan,
            'permasalahan' => $request->permasalahan,
            'solusi' => $request->solusi,
            'kendala' => $request->kendala,
            'tahapan' => $tahapan,
            'id_pjdesa' => $pjdesa->id_pjdesa,
        ];
        $kpicapaian->update($data);

        // insert data dan tampilkan pesan
        return response()->json([
            'success' => true,
            'message' => 'Capaian KPI berhasil disimpan',
        ], 200);
    }

    public function destroy(Request $request)
    {
        if ($request->has('id_capaian')) {
            // Lakukan tindakan penghapusan di sini
            $id = $request->id_capaian;
            // cek apakah sudah di gunakan di relasi lain

            Kpicapaian::where('id_capaian', $id)->where('email', Auth::user()->email)->delete();

            // Beri respons berhasil
            return responseSuccess('Data berhasil dihapus');
        } else {
            // Jika tidak ada id yang diterima, kembalikan pesan kesalahan
            return responseError('Tidak ada ID yang diterima', [], 400);
        }
    }
}
