<h2>Arsip Penggajian</h2>

@if($arsip->isEmpty())
    <p>Belum ada data arsip.</p>
@else
<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Bulan</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

    @foreach($arsip as $i => $a)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $a->month }}</td>
        <td>{{ $a->year }}</td>
        <td>
            <a href="{{ route('arsip.detail', $a->id) }}">Detail</a>
        </td>
    </tr>
    @endforeach
</table>
@endif
