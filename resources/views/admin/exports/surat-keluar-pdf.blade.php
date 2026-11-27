<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 10px; color: #111; }
    .header { text-align: center; margin-bottom: 14px; border-bottom: 2px solid #16A34A; padding-bottom: 10px; }
    .header h2 { font-size: 14px; font-weight: bold; color: #16A34A; letter-spacing: 0.5px; }
    .header p  { font-size: 10px; color: #555; margin-top: 3px; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    thead th {
        background-color: #16A34A;
        color: #fff;
        padding: 6px 7px;
        text-align: left;
        font-size: 9px;
        font-weight: bold;
        letter-spacing: 0.3px;
    }
    tbody td { padding: 5px 7px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
    tbody tr:nth-child(even) { background-color: #f0fdf4; }
    .badge-bulan { color: #15803d; background: #dcfce7; padding: 2px 6px; border-radius: 9px; font-size: 8px; font-weight: bold; }
    .footer { margin-top: 16px; font-size: 9px; color: #9ca3af; text-align: right; }
</style>
</head>
<body>
<div class="header">
    <h2>AGENDA SURAT KELUAR — BIDANG BINA MARGA</h2>
    <p>{{ $tahun ? 'Tahun ' . $tahun : 'Semua Tahun' }} &nbsp;|&nbsp; Dicetak: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th style="width:25px">No</th>
            <th style="width:95px">No. Surat</th>
            <th style="width:65px">Tgl. Surat</th>
            <th>Alamat Penerima</th>
            <th>Perihal</th>
            <th style="width:70px">No. Petunjuk</th>
            <th style="width:70px">Bulan</th>
            <th style="width:65px">No. Berkas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $surat)
        <tr>
            <td style="text-align:center">{{ $i + 1 }}</td>
            <td style="font-family:monospace; font-size:9px">{{ $surat->no_surat_auto ?: ($surat->no_surat ?: '-') }}</td>
            <td>{{ $surat->tanggal_surat?->format('d/m/Y') }}</td>
            <td>{{ $surat->alamat_penerima }}</td>
            <td>{{ $surat->perihal }}</td>
            <td>{{ $surat->no_petunjuk ?: '-' }}</td>
            <td>@if($surat->bulan)<span class="badge-bulan">{{ $surat->bulan }}</span>@else -@endif</td>
            <td>{{ $surat->no_berkas ?: '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:20px;color:#9ca3af">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">Total: {{ $data->count() }} surat &nbsp;|&nbsp; Sistem Agenda Surat Bidang Bina Marga</div>
</body>
</html>
