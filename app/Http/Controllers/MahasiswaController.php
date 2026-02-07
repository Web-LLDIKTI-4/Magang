<?php

namespace App\Http\Controllers;

use App\Imports\ImportMahasiswa;
use App\Models\Dplmentoring;
use App\Models\Kehadiran;
use App\Models\Logbulanan;
use App\Models\Logkegiatan;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Satuanpendidikan;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('admin.mahasiswa.index');
    }

    public function listdata()
    {
        return view('admin.mahasiswa.listdata');
    }

    public function listdataserver(Request $request)
    {

        if ($request->ajax()) {
            $data = Mahasiswa::get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nm_lemb', function ($row) {
                    return $row->sp->nm_lemb ?? 'Belum terdata';
                })
                ->addColumn('action', function ($row) {
                    return actionButtons(
                        editButton(url('mahasiswa/edit/'.$row->id_mahasiswa), 'Edit Mahasiswa'),
                        deleteButton($row->id_mahasiswa, 'mahasiswa/destroy', 'user_datatable')
                    );
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function import()
    {
        return view('admin.mahasiswa.import');
    }

    public function prosesimport(Request $request)
    {
        try {
            Excel::import(new ImportMahasiswa, $request->file);
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diimpor.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengimpor data: '.$e->getMessage()
            ]);
        }
    }

    public function edit(Request $request)
    {
        $mahasiswa = Mahasiswa::where('id_mahasiswa', $request->id_mahasiswa)->first();
        $satuanpendidikan = Satuanpendidikan::orderBy('nm_lemb')->get();
        
        return view('admin.mahasiswa.edit', [
            'data' => $mahasiswa,
            'satuanpendidikan' => $satuanpendidikan,
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ], [
            'nim.required' => 'NIM harus diisi.',
            'nama.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'No. HP harus diisi.',
        ]);

        if ($validator->fails()) {
            return responseError('Data gagal disimpan!', $validator->errors());
        }

        $mahasiswa = Mahasiswa::find($request->id_mahasiswa);
        if (!$mahasiswa) {
            return responseError('Data tidak ditemukan!');
        }

        // Cek apakah email berubah dan sudah digunakan mahasiswa lain
        if ($mahasiswa->email !== $request->email) {
            $existsEmail = Mahasiswa::where('email', $request->email)
                ->where('id_mahasiswa', '!=', $request->id_mahasiswa)
                ->exists();
            if ($existsEmail) {
                return responseError('Email sudah digunakan mahasiswa lain!');
            }
        }

        $mahasiswa->update([
            'nim' => $request->nim,
            'tahun_masuk' => $request->tahun_masuk,
            'nama' => $request->nama,
            'email' => $request->email,
            'prodi' => $request->prodi,
            'kodept' => $request->kodept,
            'phone' => $request->phone,
        ]);

        return responseSuccess('Data mahasiswa berhasil disimpan');
    }

    public function destroy(Request $request)
    {
        try {
            if (!$request->has('id_mahasiswa')) {
                return responseError('ID mahasiswa tidak diterima');
            }
            
            $id = $request->id_mahasiswa;
            DB::beginTransaction();

            $mahasiswa = Mahasiswa::find($id);
            if (! $mahasiswa) {
                return responseError('Mahasiswa tidak ditemukan');
            }

            // Hapus semua data yang terkait dengan mahasiswa
            Mahasiswa::where('email', $mahasiswa->email)->delete();
            Kehadiran::where('email', $mahasiswa->email)->delete();
            Dplmentoring::where('email_mahasiswa', $mahasiswa->email)->delete();
            Logkegiatan::where('email', $mahasiswa->email)->delete();
            Logbulanan::where('email', $mahasiswa->email)->delete();
            User::where('email', $mahasiswa->email)->delete();

            // Hapus mahasiswa
            $mahasiswa->delete();

            DB::commit();

            return responseSuccess('Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();

            return responseError('Data gagal dihapus: '.$e->getMessage());
        }

    }
}
