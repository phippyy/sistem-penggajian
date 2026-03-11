@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Rekap Penggajian Bulan {{ $month }} / {{ $year }}</h2>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th><th>Nama</th><th>Hadir</th>
                <th>Total Kerja (jam)</th><th>Terlambat (menit)</th><th>Lembur (menit)</th>
                <th>Gaji Pokok</th><th>Pot. Terlambat</th><th>Tunj. Lembur</th><th>Netto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $r)
                <tr>
                    <td>{{ $r['karyawan']->id }}</td>
                    <td>{{ $r['karyawan']->nama }}</td>
                    <td>{{ $r['penggajian']->days_present }}</td>
                    <td>{{ number_format($r['penggajian']->total_work_minutes/60,2) }}</td>
                    <td>{{ $r['penggajian']->total_late_minutes }}</td>
                    <td>{{ $r['penggajian']->total_overtime_minutes }}</td>
                    <td>{{ number_format($r['penggajian']->gaji_pokok,0,',','.') }}</td>
                    <td>{{ number_format($r['penggajian']->potongan_late,0,',','.') }}</td>
                    <td>{{ number_format($r['penggajian']->tunjangan_lembur,0,',','.') }}</td>
                    <td>{{ number_format($r['penggajian']->netto,0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
