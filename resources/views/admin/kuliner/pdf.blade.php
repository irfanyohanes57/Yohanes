<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Data Tempat Kuliner</title>
<style>
    body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#1B2B29}
    .kop{border-bottom:3px solid #10302E;padding-bottom:8px;margin-bottom:14px}
    .kop h1{font-size:16px;margin:0;color:#10302E}
    .kop p{margin:2px 0 0;color:#5B6B68}
    table{width:100%;border-collapse:collapse}
    th{background:#10302E;color:#fff;text-align:left;padding:6px;font-size:10.5px}
    td{padding:6px;border-bottom:1px solid #DCE4E1;vertical-align:top}
    tr:nth-child(even) td{background:#F5F8F6}
    .c{text-align:center}
    .ttd{margin-top:28px;float:right;width:200px;text-align:center}
</style>
</head>
<body>
<div class="kop">
    <h1>Laporan Data Tempat Kuliner</h1>
    <p>Kuliner Tangsel · Dicetak {{ $tanggal }} · Total {{ $items->count() }} data</p>
</div>
<table>
    <thead>
        <tr><th class="c" style="width:4%">No</th><th style="width:8%">ID Tempat</th><th style="width:20%">Nama Tempat</th><th>Alamat</th><th style="width:12%">Jenis Makanan</th><th style="width:20%">Jam Operasional</th></tr>
    </thead>
    <tbody>
    @forelse($items as $i => $t)
        <tr>
            <td class="c">{{ $i + 1 }}</td>
            <td>{{ $t->id_tempat }}</td>
            <td>{{ $t->nama_tempat }}</td>
            <td>{{ $t->alamat }}</td>
            <td>{{ $t->jenis_makanan }}</td>
            <td>{{ $t->jam_operasional }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="c">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="ttd">Tangerang Selatan, {{ $tanggal }}<br><br><br><br>( ____________________ )</div>
</body>
</html>
