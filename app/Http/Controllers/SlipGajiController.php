<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SlipGaji;

class SlipGajiController extends Controller
{
    public function index()
    {
        // ambil slip gaji milik user yang login
        $slips = SlipGaji::where('user_id', auth()->id())->get();

        return view('karyawan.slip', compact('slips'));
    }

    public function download($id)
{
    $slip = SlipGaji::findOrFail($id);

    // keamanan: cuma pemilik slip
    if ($slip->karyawan->user_id !== auth()->id()) {
        abort(403);
    }

    $pdf = Pdf::loadView('penggajian.slip-single', [
        'slip' => [
            'nama' => $slip->karyawan->nama,
            'total_gaji' => $slip->total_gaji,
        ]
    ]);

    return $pdf->download('slip-gaji.pdf');
}
}