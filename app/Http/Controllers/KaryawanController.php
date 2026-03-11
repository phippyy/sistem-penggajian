<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('user', 'cabang')->get();
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        $cabangs = Cabang::all();
        return view('karyawan.create', compact('cabangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|unique:karyawans,id_karyawan',
            'nama'        => 'required',
            'jabatan'     => 'required',
            'id_cabang'   => 'required|exists:cabangs,id',
            'gaji_pokok'  => 'required|numeric',
        ]);

        // 1️⃣ BUAT AKUN LOGIN KARYAWAN
        $user = User::create([
            'name'     => $request->nama,
            'username' => $request->id_karyawan,   // dipakai login
            'email'    => $request->id_karyawan . '@rafa.local',
            'password' => Hash::make('123456'),     // password default
            'role'     => 'karyawan',
        ]);

        // 2️⃣ BUAT DATA KARYAWAN
        Karyawan::create([
            'user_id'     => $user->id,
            'id_karyawan' => $request->id_karyawan,
            'nama'        => $request->nama,
            'jabatan'     => $request->jabatan,
            'id_cabang'   => $request->id_cabang,
            'gaji_pokok'  => $request->gaji_pokok,
            'no_rekening' => $request->no_rekening,
        ]);

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan & akun login berhasil ditambahkan');
    }

    public function edit(Karyawan $karyawan)
    {
        $cabangs = Cabang::all();
        return view('karyawan.edit', compact('karyawan', 'cabangs'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'nama'        => 'required',
            'jabatan'     => 'required',
            'id_cabang'   => 'required|exists:cabangs,id',
            'gaji_pokok'  => 'required|numeric',
        ]);

        $karyawan->update([
            'nama'        => $request->nama,
            'jabatan'     => $request->jabatan,
            'id_cabang'   => $request->id_cabang,
            'gaji_pokok'  => $request->gaji_pokok,
            'no_rekening' => $request->no_rekening,
        ]);

        // ikut update nama di tabel users
        if ($karyawan->user) {
            $karyawan->user->update([
                'name' => $request->nama
            ]);
        }

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->user) {
            $karyawan->user->delete();
        }

        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan & akun login berhasil dihapus');
    }
}