<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Cabang;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with(['karyawan', 'cabang'])
            ->latest()
            ->get();

        $cabangs = Cabang::orderBy('nama_cabang')->get();

        return view('absensi.index', compact('absensis', 'cabangs'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file'      => 'required|file|mimes:csv,txt',
            'id_cabang' => 'required|exists:cabangs,id'
        ]);

        $file     = $request->file('file');
        $idCabang = $request->id_cabang;

        $path = $file->getRealPath();

        $firstLine = fgets(fopen($path, 'r'));
        $delimiter = str_contains($firstLine, ';') ? ';' : ',';

        $handle = fopen($path, 'r');
        $header = true;

        while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {

            if ($header) {
                $header = false;
                continue;
            }

            if (empty($row[0]) || empty($row[2])) continue;

            $idKaryawan = trim($row[0]);
            $rawTanggal = trim($row[2]);

            // 🔎 cocokin ke tabel karyawans
            $karyawan = Karyawan::where('id_karyawan', $idKaryawan)->first();
            if (!$karyawan) {
                continue;
            }

            try {
                $tanggal = str_contains($rawTanggal, '/')
                    ? Carbon::createFromFormat('d/m/Y', $rawTanggal)->format('Y-m-d')
                    : Carbon::parse($rawTanggal)->format('Y-m-d');
            } catch (\Exception $e) {
                continue;
            }

            Absensi::create([
                'id_karyawan'   => $idKaryawan,
                'id_cabang'     => $idCabang,
                'tanggal'       => $tanggal,
                'jam_masuk'     => $row[3] ?? null,
                'jam_istirahat' => $row[4] ?? null,
                'jam_kembali'   => $row[5] ?? null,
                'jam_pulang'    => $row[6] ?? null,
            ]);
        }

        fclose($handle);

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil diupload');
    }

    public function clear()
    {
        Absensi::truncate();

        return redirect()->route('absensi.index')
            ->with('success', 'Semua data absensi berhasil dihapus');
    }
}