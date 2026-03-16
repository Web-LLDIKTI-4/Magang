<?php

namespace App\Http\Controllers;

use App\Models\Dpllaporan;
use App\Models\Dplmentoring;
use App\Models\Kehadiran;
use App\Models\Kpicapaian;
use App\Models\Logbulanan;
use App\Models\Logkegiatan;
use App\Models\Mahasiswa;
use App\Models\Nilaikonversi;
use App\Models\Pjdesa;
use App\Models\Satuanpendidikan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.user.index');
    }

    public function listdata()
    {
        return view('admin.user.list');
    }

    public function listdataserver(Request $request)
    {
        try {
            $data = User::with(['mahasiswa.sp', 'dpl.kecamatan'])
                ->whereIn('role', ['mahasiswa', 'dpl', 'pt']);

            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('nim_nidn', function ($row) {
                    if ($row->role === 'mahasiswa' && $row->mahasiswa) {
                        return $row->mahasiswa->nim ?? '-';
                    } elseif ($row->role === 'dpl' && $row->dpl) {
                        return $row->dpl->nidn ?? '-';
                    }

                    return '-';
                })
                ->addColumn('perguruan_tinggi', function ($row) {
                    if ($row->role === 'mahasiswa' && $row->mahasiswa) {
                        return ($row->mahasiswa->sp && $row->mahasiswa->sp->nm_lemb)
                            ? $row->mahasiswa->sp->nm_lemb
                            : ($row->mahasiswa->kodept ?? '-');
                    } elseif ($row->role === 'dpl' && $row->dpl) {
                        return ($row->dpl->kecamatan && $row->dpl->kecamatan->kecamatan)
                            ? $row->dpl->kecamatan->kecamatan
                            : ($row->dpl->kodept ?? '-');
                    }

                    return '-';
                })
                ->addColumn('role', function ($row) {
                    if ($row->role == 'mahasiswa') {
                        return 'Mahasiswa';
                    } elseif ($row->role == 'dpl') {
                        return 'Mentor';
                    } elseif ($row->role == 'pt') {
                        return 'Perguruan Tinggi';
                    } else {
                        return ucfirst($row->role);
                    }
                })
                ->addColumn('action', function ($row) {
                    if ($row->role != 'pt') {
                        return editButton(url('user/edit/'.$row->id), 'Edit User PT');
                    } else {
                        return editButton(url('user/edituserpt/'.$row->id), 'Edit User Mentor');
                    }
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getdatamember()
    {
        return view('admin.user.listmember');
    }

    public function getdatamemberserver(Request $request)
    {
        $data = Mahasiswa::with('sp')
            ->whereDoesntHave('user')
            ->select('mahasiswa.*');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('perguruan_tinggi', function ($row) {
                return ($row->sp && $row->sp->nm_lemb)
                    ? $row->sp->nm_lemb
                    : ($row->kodept ?? '-');
            })
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="createuser[]" value="'.$row->email.'">';
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function insert(Request $request)
    {
        if ($request->createuser) {
            $data = [];

            foreach ($request->createuser as $createuser) {

                $mahasiswa = Mahasiswa::where('email', $createuser)->first();
                if ($mahasiswa) {
                    $data[] = [
                        'name' => $mahasiswa->nama,
                        'email' => $createuser,
                        'password' => Hash::make($mahasiswa->nim),
                        'role' => 'mahasiswa',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            // insert data baru
            User::insert($data);

            return response()->json(['success' => true, 'message' => 'User berhasil dibuat']);
        } else {
            return response()->json(['success' => false, 'message' => 'User harus dipilih']);
        }
    }

    public function adduser()
    {
        $role = ['admin', 'dpl'];

        return view('admin.user.tambah', compact('role'));
    }

    public function insertuser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required', // Validasi numerik
            'sistem_magang' => 'required|in:BDH,BDK,BDS',
        ], [
            'name.required' => 'Nama harus di isi.',
            'email.required' => 'Email harus di isi.',
            'email.email' => 'Email harus tidak valid.',
            'password.required' => 'Password harus di isi.',
            'sistem_magang.required' => 'Sistem Magang harus di isi.',
            'sistem_magang.in' => 'Sistem Magang harus salah satu dari BDH, BDK, atau BDS.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = User::where('email', $request->email)
                ->exists(); // Menggunakan exists() untuk mengecek keberadaan data

            if ($cekdata) {
                $validator->errors()->add('email', 'Email sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'sistem_magang' => $request->sistem_magang,
        ];
        User::insert($data);

        return response()->json(['success' => true, 'message' => 'user berhasil dibuat']);
    }

    public function edit(Request $request)
    {
        $data = User::find($request->id);
        $role = ['mahasiswa', 'dpl'];
        $akses = ['pjdesa' => 'Jadikan Ketua Kelompok Magang', 'hapuspjdesa' => 'Hapus Akses Ketua Kelompok Magang'];

        return view('admin.user.edit', compact('data', 'role', 'akses'));
    }

    public function updateuser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'sistem_magang' => 'required|in:BDH,BDK,BDS',
        ], [
            'name.required' => 'Nama harus di isi.',
            'email.required' => 'Email harus di isi.',
            'email.email' => 'Email harus tidak valid.',
            'sistem_magang.required' => 'Sistem Magang harus di isi.',
            'sistem_magang.in' => 'Sistem Magang harus salah satu dari BDH, BDK, atau BDS.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = User::where('id', '!=', $request->id)->where('email', $request->email)->exists(); // Menggunakan exists() untuk mengecek keberadaan data
            if ($cekdata) {
                $validator->errors()->add('email', 'Email sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }

        $data = [
            'name' => $request->name,
            'role' => $request->role,
            'sistem_magang' => $request->sistem_magang,
        ];
        if ($request->akses != 'null' && $request->role == 'mahasiswa') {
            if ($request->akses == 'hapuspjdesa') {
                $data['akses'] = null;
            } else {
                $data['akses'] = $request->akses;
            }
        }
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        // cek data dulu
        $cekdata = User::where('id', $request->id)->first();
        if ($cekdata) {
            if ($cekdata->email != $request->email) {// jika email berubah
                $data['email'] = $request->email;
                $data_up = [
                    'email' => $request->email,
                ];
                if ($request->role == 'mahasiswa') {
                    // update table mahasiswa
                    Mahasiswa::where('email', $cekdata->email)->update($data_up);
                    // update table kehadiran
                    Kehadiran::where('email', $cekdata->email)->update($data_up);
                    // update dpl_mentoring
                    Dplmentoring::where('email_mahasiswa', $cekdata->email)->update(['email_mahasiswa' => $request->email]);
                    // update log harian
                    Logkegiatan::where('email', $cekdata->email)->update($data_up);
                    // update log bulanan
                    Logbulanan::where('email', $cekdata->email)->update($data_up);
                    // update pj desa
                    Pjdesa::where('email', $cekdata->email)->update($data_up);
                    // capaian kpi
                    Kpicapaian::where('email', $cekdata->email)->update($data_up);

                } else {
                    Dpllaporan::where('email', $cekdata->email)->update($data_up);
                    // update dpl_mentoring
                    Dplmentoring::where('email_dpl', $cekdata->email)->update(['email_dpl' => $request->email]);
                    // update konversi nilai
                    Nilaikonversi::where('email_dpl', $cekdata->email)->update(['email_dpl' => $request->email]);
                }
            }
        }

        User::where('id', $request->id)->update($data);

        return response()->json(['success' => true, 'message' => 'User berhasil diupdate']);
    }

    public function adduserpt()
    {
        $role = ['pt'];
        $sp = Satuanpendidikan::get();

        return view('admin.user.tambah_pt', compact('role', 'sp'));
    }

    public function insertuserpt(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'kodept' => 'required',
            'password' => 'required', // Validasi numerik
        ], [
            'name.required' => 'Nama harus di isi.',
            'kodept.required' => 'Email harus di isi.',
            'password.required' => 'Password harus di isi.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $cekdata = User::where('email', $request->kodept)
                ->exists(); // Menggunakan exists() untuk mengecek keberadaan data

            if ($cekdata) {
                $validator->errors()->add('kodept', 'kodept sudah digunakan!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }
        $data = [
            'name' => $request->name,
            'email' => $request->kodept,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ];
        User::insert($data);

        return response()->json(['success' => true, 'message' => 'user berhasil dibuat']);
    }

    public function edituserpt($id)
    {
        $role = ['pt'];
        $user = User::find($id);
        $sp = Satuanpendidikan::where('npsn', $user->email)->get();
        $data = [
            'role' => $role,
            'user' => $user,
            'sp' => $sp,
        ];

        return view('admin.user.edit_pt', $data);
    }

    public function updateuserpt(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ], [
            'name.required' => 'Nama harus di isi.',
        ]);

        $validator->after(function ($validator) use ($request) {
            if (! $request->kodept) {
                $validator->errors()->add('kodept', 'PT harus dipilih!');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data gagal disimpan!',
                'errors' => $validator->errors(),
            ], 200);
        }
        $data = [
            'name' => $request->name,
        ];
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        User::where('id', $request->id)->where('email', $request->kodept)->update($data);

        return response()->json(['success' => true, 'message' => 'user berhasil dibuat']);
    }
}
