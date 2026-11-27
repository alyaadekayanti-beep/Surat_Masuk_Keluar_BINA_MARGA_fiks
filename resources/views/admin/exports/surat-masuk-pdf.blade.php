<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 10px; color: #111; }
    .header { text-align: center; margin-bottom: 14px; border-bottom: 2px solid #006EC6; padding-bottom: 10px; }
    .header h2 { font-size: 14px; font-weight: bold; color: #006EC6; letter-spacing: 0.5px; }
    .header p  { font-size: 10px; color: #555; margin-top: 3px; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    thead th {
        background-color: #006EC6;
        color: #fff;
        padding: 6px 7px;
        text-align: left;
        font-size: 9px;
        font-weight: bold;
        letter-spacing: 0.3px;
    }
    tbody td { padding: 5px 7px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
    tbody tr:nth-child(even) { background-color: #f0f7ff; }
    .badge-selesai   { color: #15803d; background: #dcfce7; padding: 2px 6px; border-radius: 9px; font-size: 8px; }
    .badge-diproses  { color: #1d4ed8; background: #dbeafe; padding: 2px 6px; border-radius: 9px; font-size: 8px; }
    .badge-pending   { color: #c2410c; background: #ffedd5; padding: 2px 6px; border-radius: 9px; font-size: 8px; }
    .badge-belum     { color: #6b7280; background: #f3f4f6; padding: 2px 6px; border-radius: 9px; font-size: 8px; }
    .footer { margin-top: 16px; font-size: 9px; color: #9ca3af; text-align: right; }
</style>
</head>
<body>
<div class="header">
    <h2>AGENDA SURAT MASUK — BIDANG BINA MARGA</h2>
    <p>{{ $tahun ? 'Tahun ' . $tahun : 'Semua Tahun' }} &nbsp;|&nbsp; Dicetak: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th style="width:25px">No</th>
            <th style="width:90px">No. Surat</th>
            <th style="width:65px">Tgl. Surat</th>
            <th>Alamat Pengirim</th>
            <th>Perihal</th>
            <th style="width:70px">No. Petunjuk</th>
            <th style="width:70px">Ruangan</th>
            <th style="width:70px">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $surat)
        <tr>
            <td style="text-align:center">{{ $i + 1 }}</td>
            <td style="font-family:monospace; font-size:9px">{{ $surat->no_surat_auto ?: '-' }}</td>
            <td>{{ $surat->tanggal_surat?->format('d/m/Y') }}</td>
            <td>{{ $surat->alamat_pengirim }}</td>
            <td>{{ $surat->perihal }}</td>
            <td>{{ $surat->no_petunjuk ?: '-' }}</td>
            <td>{{ $surat->ruangan?->nama_ruangan ?: '-' }}</td>
            <td>
                @php $st = $surat->disposisi?->status ?? null; @endphp
                @if($st === 'Selesai')   <span class="badge-selesai">Selesai</span>
                @elseif($st === 'Diproses') <span class="badge-diproses">Diproses</span>
                @elseif($st === 'Pending')  <span class="badge-pending">Pending</span>
                @else <span class="badge-belum">Belum Diproses</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:20px;color:#9ca3af">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">Total: {{ $data->count() }} surat &nbsp;|&nbsp; Sistem Agenda Surat Bidang Bina Marga</div>
</body>
</html>
