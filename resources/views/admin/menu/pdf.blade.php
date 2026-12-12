<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Menu Restoran</title>
    <style>
        body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#222}
        h1{font-size:16px;margin:0}
        .sub{color:#666;margin:2px 0 12px}
        table{width:100%;border-collapse:collapse}
        th{background:#c8201f;color:#fff;text-align:left;padding:6px;font-size:9.5px}
        td{border-bottom:1px solid #ddd;padding:5px 6px;vertical-align:middle}
        tr:nth-child(even) td{background:#faf7f2}
        img{width:56px;height:42px}
        .r{text-align:right}
        .foot{margin-top:14px;color:#666}
    </style>
</head>
<body>
    <h1>Laporan Data Menu Restoran</h1>
    <div class="sub">Warung Rasa Nusantara &mdash; dicetak {{ $tanggal }} &mdash; total {{ $menus->count() }} menu</div>

    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:8%">ID Menu</th>
                <th style="width:9%">Gambar</th>
                <th style="width:20%">Nama Menu</th>
                <th style="width:12%">Kategori</th>
                <th style="width:10%" class="r">Harga</th>
                <th style="width:10%">Level Pedas</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m->kode_menu }}</td>
                <td>@if ($m->gambar_base64)<img src="{{ $m->gambar_base64 }}" alt="">@else - @endif</td>
                <td>{{ $m->nama_menu }}</td>
                <td>{{ $m->kategori }}</td>
                <td class="r">{{ $m->harga_rupiah }}</td>
                <td>{{ $m->level_pedas }}</td>
                <td>{{ $m->deskripsi }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">Dokumen dibuat otomatis oleh sistem.</div>
</body>
</html>
