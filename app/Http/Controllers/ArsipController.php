<?php

namespace App\Http\Controllers;

use App\Models\ArsipGaji;

class ArsipController extends Controller
{
    public function index()
    {
        $arsip = ArsipGaji::orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('penggajian.arsip.index', compact('arsip'));
    }

    public function detail($id)
{
    $arsip = ArsipGaji::findOrFail($id);

    $data = json_decode($arsip->data_gaji, true);

    return view('penggajian.arsip.detail', compact('arsip', 'data'));
}

}
