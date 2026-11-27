<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f7fa; margin: 0; padding: 20px; color: #333; }
    .wrap { max-width: 540px; margin: 0 auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
    .head { background: linear-gradient(135deg,#15803d,#22c55e); padding: 36px 32px; text-align: center; }
    .head h1 { color: #fff; margin: 0; font-size: 20px; font-weight: 600; }
    .head p  { color: rgba(255,255,255,0.85); font-size: 13px; margin: 6px 0 0; }
    .body { padding: 32px; }
    .badge { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:16px; display:flex; align-items:center; gap:12px; margin-bottom:24px; }
    .badge .ic { width:32px; height:32px; background:#22c55e; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; color:#fff; font-weight:bold; font-size:16px; }
    .badge p { margin:0; font-size:14px; color:#166534; font-weight:500; }
    .card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:24px; }
    .card h3 { font-size:12px; color:#64748b; text-transform:uppercase; letter-spacing:.05em; font-weight:600; margin:0 0 14px; }
    .row { display:flex; gap:8px; margin-bottom:10px; font-size:14px; }
    .row:last-child { margin-bottom:0; }
    .lbl { color:#94a3b8; min-width:150px; flex-shrink:0; }
    .val { color:#1e293b; font-weight:500; }
    .note { font-size:13px; color:#64748b; line-height:1.6; margin-bottom:24px; }
    .foot { border-top:1px solid #f1f5f9; padding:20px 32px; text-align:center; }
    .foot p { font-size:12px; color:#94a3b8; margin:0; }
</style>
</head>
<body>
<div class="wrap">
    <div class="head">
        <div style="font-size:36px;margin-bottom:12px;">✅</div>
        <h1>Surat Telah Selesai Diproses</h1>
        <p>Bidang Bina Marga — Sistem Agenda Surat</p>
    </div>
    <div class="body">
        <div class="badge">
            <div class="ic">✓</div>
            <p>Surat Anda telah selesai diproses oleh Admin Bidang Bina Marga.</p>
        </div>
        <div class="card">
            <h3>Detail Surat</h3>
            <div class="row"><span class="lbl">Nomor Surat</span><span class="val" style="font-family:monospace;color:#006ec6;font-weight:700;">{{ $disposisi->suratMasuk->no_surat_auto }}</span></div>
            <div class="row"><span class="lbl">Perihal</span><span class="val">{{ $disposisi->suratMasuk->perihal }}</span></div>
            <div class="row"><span class="lbl">Tanggal Surat</span><span class="val">{{ $disposisi->suratMasuk->tanggal_surat?->translatedFormat('d F Y') }}</span></div>
        </div>
        <div class="card">
            <h3>Ringkasan Proses</h3>
            <div class="row"><span class="lbl">Status Akhir</span><span class="val"><span style="background:#f0fdf4;color:#15803d;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Selesai</span></span></div>
            <div class="row"><span class="lbl">Ditangani oleh</span><span class="val">{{ implode(', ', (array) $disposisi->diteruskan_kepada) }}</span></div>
            @if($disposisi->catatan_instruksi)
            <div class="row"><span class="lbl">Catatan</span><span class="val" style="font-style:italic;">{{ $disposisi->catatan_instruksi }}</span></div>
            @endif
        </div>
        <p class="note">Terima kasih telah menggunakan layanan agenda surat digital Bidang Bina Marga. Jika ada pertanyaan lebih lanjut, silakan hubungi kami secara langsung.</p>
    </div>
    <div class="foot">
        <p>© {{ date('Y') }} Bidang Bina Marga &nbsp;·&nbsp; Sistem Agenda Surat Digital</p>
        <p style="margin-top:4px;">Email ini dikirim otomatis, mohon tidak membalas.</p>
    </div>
</div>
</body>
</html>
