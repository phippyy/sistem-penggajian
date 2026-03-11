<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\SlipGaji;

class KaryawanDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // relasi user → karyawan
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            abort(403, 'Akun ini belum terhubung dengan data karyawan');
        }

        $slips = SlipGaji::where('karyawan_id', $karyawan->id)
            ->orderBy('tanggal_cetak', 'desc')
            ->get();

        return view('karyawan.dashboard', compact('karyawan', 'slips'));
    }
}