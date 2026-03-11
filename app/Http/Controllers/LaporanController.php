<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penggajian;
use App\Models\Dokumen;
use App\Models\Karyawan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Penggajian::with('karyawan')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();
            
        $dokumen = Dokumen::orderBy('created_at', 'desc')->get();
        
        return view('laporan.index', compact('laporan', 'dokumen'));
    }

    public function filter(Request $request)
    {
        $query = Penggajian::with('karyawan');
        
        if ($request->bulan) {
            $query->where('bulan', $request->bulan);
        }
        
        if ($request->tahun) {
            $query->where('tahun', $request->tahun);
        }
        
        if ($request->cabang) {
            $query->whereHas('karyawan', function($q) use ($request) {
                $q->where('cabang', $request->cabang);
            });
        }
        
        $laporan = $query->get();
        
        return view('laporan.index', compact('laporan'));
    }

    public function exportPDF(Request $request)
    {
        $query = Penggajian::with('karyawan');
        
        if ($request->bulan) {
            $query->where('bulan', $request->bulan);
        }
        
        if ($request->tahun) {
            $query->where('tahun', $request->tahun);
        }
        
        $laporan = $query->get();
        $total = $laporan->sum('total_gaji');
        
        $pdf = Pdf::loadView('laporan.export-pdf', compact('laporan', 'total'));
        return $pdf->download('laporan-penggajian-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        // Implementasi export Excel
        // Anda bisa menggunakan package seperti Maatwebsite/Laravel-Excel
    }

    public function uploadLaporan(Request $request)
    {
        $request->validate([
            'nama_laporan' => 'required|string|max:255',
            'file_laporan' => 'required|mimes:pdf,doc,docx,xlsx|max:10240'
        ]);

        $file = $request->file('file_laporan');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('laporan', $filename, 'public');

        Dokumen::create([
            'nama' => $request->nama_laporan,
            'jenis' => 'laporan',
            'path' => $path,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id()
        ]);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil diupload!');
    }

    public function uploadSlip(Request $request)
    {
        $request->validate([
            'nama_slip' => 'required|string|max:255',
            'file_slip' => 'required|mimes:pdf|max:5120'
        ]);

        $file = $request->file('file_slip');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('slip-gaji', $filename, 'public');

        Dokumen::create([
            'nama' => $request->nama_slip,
            'jenis' => 'slip_gaji',
            'path' => $path,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id()
        ]);

        return redirect()->route('laporan.index')
            ->with('success', 'Slip gaji berhasil diupload!');
    }

    public function hapusDokumen($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        
        // Hapus file dari storage
        Storage::disk('public')->delete($dokumen->path);
        
        // Hapus record dari database
        $dokumen->delete();
        
        return redirect()->route('laporan.index')
            ->with('success', 'Dokumen berhasil dihapus!');
    }
}