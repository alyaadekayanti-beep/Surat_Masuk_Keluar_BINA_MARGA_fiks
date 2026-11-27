<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Disposisi — {{ $disposisi->suratMasuk->no_surat_auto ?? $disposisi->suratMasuk->no_urut }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #1a1a1a;
            background: #fff;
            padding: 20px 30px;
        }

        /* ---- HEADER INSTANSI ---- */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid #003d7a;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .kop-surat img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .kop-surat-teks h1 {
            font-size: 13pt;
            font-weight: bold;
            color: #003d7a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .kop-surat-teks p {
            font-size: 9pt;
            color: #555;
            margin-top: 2px;
        }

        /* ---- JUDUL ---- */
        .judul-lembar {
            text-align: center;
            margin: 14px 0 18px;
        }

        .judul-lembar h2 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #003d7a;
            border: 2px solid #003d7a;
            display: inline-block;
            padding: 6px 24px;
        }

        /* ---- TABEL DATA SURAT ---- */
        .tabel-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .tabel-data td {
            padding: 5px 8px;
            font-size: 10.5pt;
            vertical-align: top;
        }

        .tabel-data td.label {
            width: 160px;
            font-weight: bold;
            color: #333;
            white-space: nowrap;
        }

        .tabel-data td.titik {
            width: 10px;
            text-align: center;
            font-weight: bold;
        }

        .tabel-data td.nilai {
            color: #111;
        }

        /* ---- BATAS SECTION ---- */
        .section-title {
            background-color: #003d7a;
            color: #fff;
            font-weight: bold;
            font-size: 10pt;
            padding: 5px 10px;
            margin: 16px 0 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ---- GRID TUJUAN / CHECKBOX ---- */
        .grid-tujuan {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .grid-tujuan-row {
            display: table-row;
        }

        .grid-tujuan-cell {
            display: table-cell;
            width: 50%;
            padding: 4px 6px;
            font-size: 10pt;
            vertical-align: middle;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 3px 0;
        }

        .checkbox-box {
            width: 14px;
            height: 14px;
            border: 1.5px solid #333;
            display: inline-block;
            flex-shrink: 0;
            text-align: center;
            line-height: 12px;
            font-size: 10pt;
        }

        .checkbox-box.checked {
            background-color: #003d7a;
            color: #fff;
            font-weight: bold;
        }

        /* ---- CATATAN ---- */
        .catatan-box {
            border: 1.5px solid #ccc;
            border-radius: 4px;
            padding: 10px 12px;
            min-height: 60px;
            font-size: 10.5pt;
            color: #333;
            font-style: italic;
            margin-top: 4px;
        }

        /* ---- STATUS & SIFAT BADGE ---- */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 9.5pt;
            font-weight: bold;
            letter-spacing: 0.3px;
        }

        .badge-pending  { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
        .badge-diproses { background: #cfe2ff; color: #0a58ca; border: 1px solid #0d6efd; }
        .badge-selesai  { background: #d1e7dd; color: #0a3622; border: 1px solid #198754; }

        .badge-biasa    { background: #f8f9fa; color: #333; border: 1px solid #aaa; }
        .badge-penting  { background: #cfe2ff; color: #0a58ca; border: 1px solid #0d6efd; }
        .badge-segera   { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
        .badge-rahasia  { background: #f8d7da; color: #721c24; border: 1px solid #dc3545; }

        /* ---- TTD / TANDA TANGAN ---- */
        .ttd-area {
            margin-top: 30px;
            display: table;
            width: 100%;
        }

        .ttd-cell {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 0 20px;
            vertical-align: top;
        }

        .ttd-cell .ttd-label {
            font-size: 10pt;
            color: #333;
        }

        .ttd-cell .ttd-nama {
            margin-top: 55px;
            border-top: 1.5px solid #333;
            padding-top: 4px;
            font-weight: bold;
            font-size: 10.5pt;
        }

        .ttd-cell .ttd-nip {
            font-size: 9pt;
            color: #555;
            margin-top: 2px;
        }

        /* ---- FOOTER PDF ---- */
        .footer-pdf {
            margin-top: 24px;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            font-size: 8.5pt;
            color: #888;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <img src="{{ public_path('images/logo.binamarga.jpeg') }}" alt="Logo">
        <div class="kop-surat-teks">
            <h1>Bidang Bina Marga</h1>
            <p>PUPR Provinsi Nusa Tenggara Barat</p>
            <p>Sistem Manajemen Agenda Surat — E-Office</p>
        </div>
    </div>

    {{-- JUDUL --}}
    <div class="judul-lembar">
        <h2>Lembar Disposisi</h2>
    </div>

    {{-- DATA SURAT MASUK --}}
    <div class="section-title">Data Surat Masuk</div>

    <table class="tabel-data">
        <tr>
            <td class="label">No. Surat</td>
            <td class="titik">:</td>
            <td class="nilai">
                @if($disposisi->suratMasuk->no_surat_auto)
                    <strong>{{ $disposisi->suratMasuk->no_surat_auto }}</strong>
                @else
                    {{ $disposisi->suratMasuk->no_surat ?: '—' }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">No. Agenda</td>
            <td class="titik">:</td>
            <td class="nilai">#{{ str_pad($disposisi->suratMasuk->no_urut, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Surat</td>
            <td class="titik">:</td>
            <td class="nilai">{{ $disposisi->suratMasuk->tanggal_surat?->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Dari / Pengirim</td>
            <td class="titik">:</td>
            <td class="nilai">{{ $disposisi->suratMasuk->alamat_pengirim }}</td>
        </tr>
        <tr>
            <td class="label">Perihal</td>
            <td class="titik">:</td>
            <td class="nilai"><strong>{{ $disposisi->suratMasuk->perihal }}</strong></td>
        </tr>
        @if($disposisi->suratMasuk->ruangan)
        <tr>
            <td class="label">Tujuan Ruangan</td>
            <td class="titik">:</td>
            <td class="nilai">{{ $disposisi->suratMasuk->ruangan->nama_ruangan }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">Tanggal Disposisi</td>
            <td class="titik">:</td>
            <td class="nilai">{{ $disposisi->tanggal_disposisi?->translatedFormat('d F Y, H:i') ?? '—' }} WIB</td>
        </tr>
    </table>

    {{-- SIFAT & STATUS --}}
    <table class="tabel-data">
        <tr>
            <td class="label">Sifat Surat</td>
            <td class="titik">:</td>
            <td class="nilai">
                @php
                    $sifatClass = match($disposisi->sifat_surat) {
                        'Penting' => 'badge-penting',
                        'Segera'  => 'badge-segera',
                        'Rahasia' => 'badge-rahasia',
                        default   => 'badge-biasa',
                    };
                @endphp
                <span class="badge {{ $sifatClass }}">{{ $disposisi->sifat_surat }}</span>
            </td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="titik">:</td>
            <td class="nilai">
                @php
                    $statusClass = match($disposisi->status) {
                        'Diproses' => 'badge-diproses',
                        'Selesai'  => 'badge-selesai',
                        default    => 'badge-pending',
                    };
                @endphp
                <span class="badge {{ $statusClass }}">{{ $disposisi->status }}</span>
            </td>
        </tr>
    </table>

    {{-- DITERUSKAN KEPADA --}}
    <div class="section-title">Diteruskan Kepada</div>

    @php
        $semuaTujuan = ['Kasi Perencanaan', 'Kasi Pembangunan', 'PPK', 'SKPD - TP', 'Pembuat Dokumen', 'Sekretaris BM'];
        $dipilih     = (array) $disposisi->diteruskan_kepada;
        $chunks      = array_chunk($semuaTujuan, 3);
    @endphp

    <div class="grid-tujuan">
        @foreach($chunks as $baris)
        <div class="grid-tujuan-row">
            @foreach($baris as $tujuan)
            <div class="grid-tujuan-cell">
                <div class="checkbox-item">
                    <span class="checkbox-box {{ in_array($tujuan, $dipilih) ? 'checked' : '' }}">
                        {{ in_array($tujuan, $dipilih) ? '✓' : '' }}
                    </span>
                    {{ $tujuan }}
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>

    {{-- CATATAN / INSTRUKSI --}}
    <div class="section-title">Catatan / Instruksi</div>
    <div class="catatan-box">
        {{ $disposisi->catatan_instruksi ?: 'Tidak ada catatan.' }}
    </div>

    {{-- TANDA TANGAN --}}
    <div class="ttd-area">
        <div class="ttd-cell">
            <p class="ttd-label">Penerima Disposisi,</p>
            <p class="ttd-nama">__________________________</p>
            <p class="ttd-nip">NIP. ______________________</p>
        </div>
        <div class="ttd-cell">
            <p class="ttd-label">Pejabat Yang Mendisposisi,</p>
            <p class="ttd-nama">__________________________</p>
            <p class="ttd-nip">NIP. ______________________</p>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer-pdf">
        <span>Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        <span>Sistem E-Office — Bidang Bina Marga</span>
    </div>

</body>
</html>
