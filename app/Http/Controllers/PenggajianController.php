<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\ArsipGaji; 
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Log;
use App\Models\SlipGaji;

class PenggajianController extends Controller
{
    public function index()
    {
        $lastAbsensi = \App\Models\Absensi::orderBy('tanggal', 'desc')->first();

        if ($lastAbsensi) {
            try {
                $date = Carbon::parse($lastAbsensi->tanggal);
                $month = $date->month;
                $year  = $date->year;
            } catch (\Throwable $e) {
                $month = date('n');
                $year  = date('Y');
            }
        } else {
            $month = date('n');
            $year  = date('Y');
        }

        return $this->preview(new Request([
            'month' => $month,
            'year'  => $year,
        ]));
    }

    public function preview(Request $request)
    {
        $month = (int) $request->input('month', date('n'));
        $year  = (int) $request->input('year', date('Y'));

        $all = Absensi::all();

        $absensis = $all->filter(function ($a) use ($month, $year) {
            if (empty($a->tanggal)) return false;

            try {
                $d = Carbon::parse($a->tanggal);
            } catch (\Throwable $e) {
                return false;
            }

            return $d->month === $month && $d->year === $year;
        });

        $rows = [];

        foreach ($absensis->groupBy('id_karyawan') as $id_karyawan => $group) {

            $nama = $group->first()->nama_karyawan ?? ('Karyawan ' . $id_karyawan);

            $start = Carbon::create($year, $month, 1);
            $end = $start->copy()->endOfMonth();

            $allDates = [];
            while ($start <= $end) {
                $allDates[] = $start->toDateString();
                $start->addDay();
            }

            $hadir = $group
                ->filter(fn($a) => !empty($a->jam_masuk))
                ->pluck('tanggal')
                ->map(fn($t) => Carbon::parse($t)->toDateString())
                ->unique()
                ->values()
                ->toArray();

            $tanggal_kosong = array_values(array_diff($allDates, $hadir));

            $hari_kerja = count($hadir);

            $telat_menit = 0;
            $lembur_menit = 0;

            foreach ($group as $absen) {

                if (empty($absen->jam_masuk) || empty($absen->jam_pulang)) {
                    continue;
                }

                try {
                    $start = Carbon::parse($absen->jam_masuk);
                    $end   = Carbon::parse($absen->jam_pulang);

                    $durasi = $start->diffInMinutes($end);

                    if ($durasi < 480) {
                        $telat_menit += (480 - $durasi);
                    } elseif ($durasi > 480) {
                        $lembur_menit += ($durasi - 490);
                    }
                } catch (\Throwable $e) {
                    continue; 
                }
            }
            $rows[] = [
                'id_karyawan'    => $id_karyawan,
                'nama'           => $nama,
                'hari_kerja'     => $hari_kerja,
                'telat_menit'    => $telat_menit,
                'lembur_menit'   => $lembur_menit,
                'tanggal_kosong' => $tanggal_kosong,
            ];
        }
        return view('penggajian.preview', compact('rows', 'month', 'year'));
    }

    public function hitung(Request $request)
    {
        $month = (int) $request->input('month', date('n'));
        $year  = (int) $request->input('year', date('Y'));

        $gajiPokokInput  = $request->input('gaji_pokok', []);
        $sakitsuratInput = $request->input('sakitsurat', []);
        $sakitInput      = $request->input('sakit', []);
        $izinInput       = $request->input('izin', []);
        $alphaInput      = $request->input('alpha', []);
        $telat50Input    = $request->input('telat50', []);
        $catatan         = $request->input('catatan', '');

        $all = Absensi::all();

        $absensis = $all->filter(function ($a) use ($month, $year) {
            if (empty($a->tanggal)) return false;
            try {
                $d = Carbon::parse($a->tanggal);
            } catch (\Throwable $e) {
                return false;
            }
            return $d->month === $month && $d->year === $year;
        });

        $hasil = [];

        foreach ($absensis->groupBy('id_karyawan') as $id_karyawan => $group) {
            $nama = $group->first()->nama_karyawan ?? ('Karyawan ' . $id_karyawan);
         
            $hari_kerja = $group->filter(fn($a) => !empty($a->jam_masuk))
                ->pluck('tanggal')
                ->map(fn($t) => Carbon::parse($t)->toDateString())
                ->unique()
                ->count();

            $telat_menit  = 0;
            $lembur_menit = 0;
            foreach ($group->groupBy('tanggal') as $tanggal => $rowsPerDay) {
                $jamMasuk = collect($rowsPerDay)->pluck('jam_masuk')->filter()->sort()->first();
                $jamPulang = collect($rowsPerDay)->pluck('jam_pulang')->filter()->sort()->last();
                if (!$jamMasuk || !$jamPulang) continue;
                $start = Carbon::parse("$tanggal $jamMasuk");
                $end   = Carbon::parse("$tanggal $jamPulang");
                if ($end->lessThanOrEqualTo($start)) {
                    $end->addDay();
                }

                $durasi = $start->diffInMinutes($end);

                if ($durasi < 480) {
                    $telat_menit += (480 - $durasi);
                } elseif ($durasi > 480) {
                    $lembur_menit += ($durasi - 480);
                }
            }

            // --- PERHITUNGAN GAJI ---
            $gajiPokok   = $gajiPokokInput[$id_karyawan] ?? 2350000;
            $gajiPerHari = $gajiPokok / 30;
            $gajiPerJam  = $gajiPerHari / 8;
            $gajiPerMenit = $gajiPerJam / 60;
            // POTONGAN TELAT MENIT
            $potonganTelat = $telat_menit * $gajiPerMenit;
            // LEMBUR
            $uang_lembur = $lembur_menit * $gajiPerMenit;
            // INPUT ABSENSI MANUAL
            $sakitsurat = $sakitsuratInput[$id_karyawan] ?? 0;
            $sakit      = $sakitInput[$id_karyawan] ?? 0;
            $izin       = $izinInput[$id_karyawan] ?? 0;
            $alpha      = $alphaInput[$id_karyawan] ?? 0;
            // POTONGAN 100% PER HARI
            $potonganSakit = $sakit * $gajiPerHari;
            $potonganIzin  = $izin * $gajiPerHari;
            $potonganAlpha = $alpha * $gajiPerHari;
            $totalPotonganAbsensi = $potonganSakit + $potonganIzin + $potonganAlpha;
            // POTONGAN TELAT > 10 MENIT (MANUAL)
            $jumlahTelat50 = $telat50Input[$id_karyawan] ?? 0;
            $potonganTelat50 = $jumlahTelat50 * 50000;
            // GABUNGAN
            $potonganTelatTotal = round($potonganTelat + $potonganTelat50);
            $total_gaji = $gajiPokok
                - $potonganTelatTotal   
                - $totalPotonganAbsensi
                + $uang_lembur;
            $hasil[] = [
                'id_karyawan' => $id_karyawan,
                'nama'        => $nama,
                'hari_kerja'  => $hari_kerja,
                'telat_menit' => $telat_menit,
                'lembur_menit'=> $lembur_menit,
                'gaji_pokok'  => round($gajiPokok),

                'potongan_telat' => $potonganTelatTotal,
                'jumlah_telat50' => $jumlahTelat50,
                'potongan_telat50' => $potonganTelat50,

                'sakitsurat'  => $sakitsurat,
                'sakit'       => $sakit,
                'izin'        => $izin,
                'alpha'       => $alpha,

                'potongan_sakit'=> round($potonganSakit),
                'potongan_izin'=> round($potonganIzin),
                'potongan_alpha'=> round($potonganAlpha),

                'total_potongan_absensi'=> round($totalPotonganAbsensi),
                'uang_lembur' => round($uang_lembur),
                'total_gaji'  => round($total_gaji),
            ];
        }

        session([
            'hasil_gaji' => $hasil,
            'hasil_gaji_periode' => ['month' => $month, 'year' => $year],
            'catatan_gaji' => $catatan,
        ]);

        return view('penggajian.hasil', compact('hasil', 'month', 'year', 'catatan'));
    }

    public function simpanArsip(Request $request)
    {
        try {

            if ($request->wantsJson() || $request->isJson()) {
                $data = $request->all();

                $validator = Validator::make($data, [
                    'bulan' => 'required|string',
                    'tahun' => 'required|numeric',
                    'data' => 'required|array'
                ]);
                
                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data tidak valid',
                        'errors' => $validator->errors()
                    ], 422);
                }
                
                $existingArchive = ArsipGaji::where('bulan', $data['bulan'])
                    ->where('tahun', $data['tahun'])
                    ->first();
                    
                if ($existingArchive) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Arsip untuk bulan ' . $data['bulan'] . ' ' . $data['tahun'] . ' sudah ada.'
                    ], 409);
                }
                
                $arsip = ArsipGaji::create([
                    'bulan' => $data['bulan'],
                    'tahun' => $data['tahun'],
                    'catatan' => $data['catatan'] ?? null,
                    'data_gaji' => json_encode($data['data']),
                    'total_karyawan' => count($data['data']),
                    'total_gaji' => array_sum(array_column($data['data'], 'total_gaji')),
                    'total_potongan' => array_sum(array_column($data['data'], 'total_potongan_absensi')) + 
                                       array_sum(array_column($data['data'], 'potongan_telat')),
                    'created_by' => auth()->id(),
                    'created_at' => now()
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Arsip penggajian berhasil disimpan!',
                    'data' => [
                        'id' => $arsip->id,
                        'bulan' => $arsip->bulan,
                        'tahun' => $arsip->tahun
                    ]
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Error simpan arsip: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function slipGajiAll(Request $request)
    {
        $slips = session('hasil_gaji', null);
        $periode = session('hasil_gaji_periode', ['month' => date('n'), 'year' => date('Y')]);
        $catatan = session('catatan_gaji', '');

        if (empty($slips) || !is_array($slips)) {
            return redirect()->route('penggajian.index')
                ->with('error', 'Belum ada data gaji yang dihitung. Silakan klik "Hitung Gaji" terlebih dahulu.');
        }

        $month = (int) $request->query('month', $periode['month']);
        $year  = (int) $request->query('year',  $periode['year']);

        $pdf = Pdf::loadView('penggajian.slip-all', compact('slips', 'month', 'year', 'catatan'))
                 ->setPaper('b4', 'portrait');

        $filename = "slip-gaji-{$month}-{$year}.pdf";
        return $pdf->download($filename);
    }

    public function exportSlipGajiPerKaryawan()
    {
        $slips = session('hasil_gaji', []);
        $periode = session('hasil_gaji_periode', ['month' => date('n'), 'year' => date('Y')]);
        $catatan = session('catatan_gaji', '');

        if (empty($slips)) {
            return redirect()->route('penggajian.index')
                ->with('error', 'Belum ada data gaji yang dihitung.');
        }

        $month = $periode['month'];
        $year = $periode['year'];

        $folderName = "slip-gaji-{$month}-{$year}";
        $folderPath = storage_path("app/public/{$folderName}");

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        foreach ($slips as $index => $slip) {
            $pdf = Pdf::loadView('penggajian.slip-single', [
                'slip' => $slip,
                'month' => $month,
                'year' => $year,
                'catatan' => $catatan
            ])->setPaper('a6', 'portrait');

            $namaBersih = $this->cleanFileName($slip['nama']);
            $filename = "Slip_Gaji_{$namaBersih}_{$month}_{$year}.pdf";
            
            $pdf->save("{$folderPath}/{$filename}");
        }

        return redirect()->route('penggajian.slip.list')
            ->with('success', count($slips) . ' slip gaji berhasil dibuat! File tersimpan di: storage/app/public/' . $folderName);
    }

    public function downloadSingleSlip($index)
    {
        $slips = session('hasil_gaji', []);
        $periode = session('hasil_gaji_periode', ['month' => date('n'), 'year' => date('Y')]);
        $catatan = session('catatan_gaji', '');

        if (!isset($slips[$index])) {
            abort(404, 'Data slip tidak ditemukan');
        }

        $month = $periode['month'];
        $year = $periode['year'];
        $slip = $slips[$index];

        $pdf = Pdf::loadView('penggajian.slip-single', [
            'slip' => $slip,
            'month' => $month,
            'year' => $year,
            'catatan' => $catatan
        ])->setPaper('a6', 'portrait');

        $namaBersih = $this->cleanFileName($slip['nama']);
        $filename = "Slip_Gaji_{$namaBersih}_{$month}_{$year}.pdf";

        return $pdf->download($filename);
    }

    public function listGeneratedSlips()
    {
        $periode = session('hasil_gaji_periode', ['month' => date('n'), 'year' => date('Y')]);
        $month = $periode['month'];
        $year  = $periode['year'];

        $folderName = "slip-gaji-{$month}-{$year}";
        $folderPath = storage_path("app/public/{$folderName}");

        $files = [];
        if (file_exists($folderPath)) {
            $files = array_diff(scandir($folderPath), ['.', '..']);
        }

        $catatan = session('catatan_gaji', '');

        return view('penggajian.list-slips', compact('files', 'folderName', 'month', 'year', 'catatan'));
    }

    public function downloadSlipFile($filename)
    {
        $periode = session('hasil_gaji_periode', ['month' => date('n'), 'year' => date('Y')]);
        $month = $periode['month'];
        $year  = $periode['year'];

        $folderName = "slip-gaji-{$month}-{$year}";
        $filePath = storage_path("app/public/{$folderName}/{$filename}");

        if (!file_exists($filePath)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->download($filePath);
    }

    private function cleanFileName($filename)
    {
        return preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename);
    }

    public function simpanSlipKeDatabase(Request $request)
{
    $slips = session('hasil_gaji', []);
    $periode = session('hasil_gaji_periode');

    if (empty($slips)) {
        return back()->with('error', 'Belum ada hasil gaji');
    }

    foreach ($slips as $slip) {

        // cari karyawan berdasarkan id_karyawan dari absensi
        $karyawan = Karyawan::where('id_karyawan', $slip['id_karyawan'])->first();

        if (!$karyawan) continue;

        SlipGaji::create([
            'penggajian_id' => null, // boleh null dulu
            'karyawan_id'   => $karyawan->id,
            'tanggal_cetak' => now(),
            'total_gaji'    => $slip['total_gaji'],
            'keterangan'    => 'Gaji bulan ' . $periode['month'] . ' / ' . $periode['year'],
        ]);
    }

    return redirect()->route('penggajian.index')
        ->with('success', 'Slip gaji berhasil disimpan & siap diakses karyawan');
}
}