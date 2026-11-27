<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f7fa; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 540px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #0057a1, #0c8ee8); padding: 36px 32px; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 20px; font-weight: 600; }
        .header p { color: rgba(255,255,255,0.8); font-size: 13px; margin: 6px 0 0; }
        .icon { width: 60px; height: 60px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .body { padding: 32px; }
        .success-badge { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 16px; display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
        .success-badge .check { width: 32px; height: 32px; background: #22c55e; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .success-badge p { margin: 0; font-size: 14px; color: #166534; font-weight: 500; }
        .detail-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .detail-card h3 { font-size: 13px; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; margin: 0 0 14px; }
        .detail-row { display: flex; gap: 8px; margin-bottom: 10px; font-size: 14px; }
        .detail-row:last-child { margin-bottom: 0; }
        .detail-label { color: #94a3b8; min-width: 130px; flex-shrink: 0; }
        .detail-value { color: #1e293b; font-weight: 500; }
        .note { font-size: 13px; color: #64748b; line-height: 1.6; padding: 0 0 24px; }
        .footer { border-top: 1px solid #f1f5f9; padding: 20px 32px; text-align: center; }
        .footer p { font-size: 12px; color: #94a3b8; margin: 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div style="width:60px;height:60px;background:rgba(255,255,255,0.15);border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;">
            <span style="font-size:28px;">✉️</span>
        </div>
        <h1>Konfirmasi Pengiriman Surat</h1>
        <p>Bidang Bina Marga — Sistem Agenda Surat</p>
    </div>

    <div class="body">
        <div class="success-badge">
            <div class="check">
                <span style="color:white;font-weight:bold;font-size:16px;">✓</span>
            </div>
            <p>Surat Anda telah berhasil diterima dan akan segera diproses oleh Admin.</p>
        </div>

        <div class="detail-card">
            <h3>Detail Surat</h3>
            <div class="detail-row">
                <span class="detail-label">No. Agenda</span>
                <span class="detail-value">#{{ str_pad($surat->no_urut, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Perihal</span>
                <span class="detail-value">{{ $surat->perihal }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Dari</span>
                <span class="detail-value">{{ $surat->alamat_pengirim }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal Surat</span>
                <span class="detail-value">{{ $surat->tanggal_surat?->format('d F Y') }}</span>
            </div>
            @if($surat->no_surat_auto)
            <div class="detail-row">
                <span class="detail-label">Nomor Surat</span>
                <span class="detail-value" style="font-family: monospace; font-weight: bold; color: #006ec6;">{{ $surat->no_surat_auto }}</span>
            </div>
            @endif
            <div class="detail-row">
                <span class="detail-label">Dikirim pada</span>
                <span class="detail-value">{{ now()->format('d F Y, H:i') }} WIB</span>
            </div>
        </div>

        <p class="note">
            Simpan email ini sebagai bukti pengiriman surat Anda. Tim kami akan memproses surat ini sesuai prosedur yang berlaku.
            Jika ada pertanyaan, silakan hubungi kami secara langsung.
        </p>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Bidang Bina Marga &nbsp;·&nbsp; Sistem Agenda Surat Digital</p>
        <p style="margin-top: 4px;">Email ini dikirim otomatis oleh sistem, mohon jangan membalas email ini.</p>
    </div>
</div>
</body>
</html>
