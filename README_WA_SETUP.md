# Panduan Setup Lengkap — Fitur Notifikasi WhatsApp & Penomoran Otomatis

## 1. Jalankan Migration & Seeder

Buka terminal, masuk ke folder project, lalu jalankan satu per satu:

```bash
# Buat semua tabel baru
php artisan migrate

# Isi data awal (admin, user demo, 5 ruangan contoh)
php artisan db:seed

# Buat symlink storage untuk akses file upload di browser
php artisan storage:link
```

Migration yang akan dijalankan (urutan otomatis):
| File Migration | Yang Dibuat |
|---|---|
| `2026_11_07_000001_create_ruangan_table` | Tabel `ruangan` dengan kolom `no_wa` |
| `2026_11_07_000002_add_ruangan_id_to_surat_masuk` | Kolom `ruangan_id` di `surat_masuk` |
| `2026_11_07_000003_create_wa_notification_logs` | Tabel log pengiriman WA |
| `2026_11_07_000004_add_no_surat_auto_to_surat_masuk` | Kolom `no_surat_auto` UNIQUE di `surat_masuk` |

---

## 2. Konfigurasi File `.env`

Buka file `.env` dan isi variabel berikut:

```env
# URL endpoint WA gateway
WA_GATEWAY_URL=https://api.fonnte.com

# Token/API Key dari dashboard gateway
WA_GATEWAY_API_KEY=TOKEN_ANDA_DISINI

# Nomor WA Sekretariat (format internasional tanpa + )
# Nomor individu  : 6281234567890
# Grup WA Fonnte  : 6281234567890-1234567890@g.us
NO_WA_SEKRETARIAT=6281234567890
```

> **Provider yang direkomendasikan:** [Fonnte](https://fonnte.com)
> Daftar gratis → scan QR di HP sekretariat → langsung bisa kirim WA.

---

## 3. Format Nomor Surat Otomatis

Nomor surat dibangkitkan otomatis oleh `NomorSuratService` dengan format:

```
{urutan}/{kode}/{bulan_romawi}/{tahun}
Contoh: 001/SM/XI/2026
```

- Urutan direset tiap tahun (01 Januari mulai dari 001 lagi)
- Anti-duplikat menggunakan `DB::transaction` + `SELECT FOR UPDATE`
- Tersimpan di kolom `no_surat_auto` dengan constraint `UNIQUE`

---

## 4. Jalankan Queue Worker

Notifikasi WA dikirim via **queue** agar tidak memperlambat penyimpanan surat.

Buka terminal **baru** (jangan tutup server), lalu jalankan:

```bash
php artisan queue:work --tries=3
```

Untuk **production**, gunakan Supervisor agar worker otomatis restart:

```ini
[program:binamarga-worker]
command=php /path/to/project/artisan queue:work --sleep=3 --tries=3 --timeout=60
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/binamarga-worker.log
```

Jika ingin kirim **langsung tanpa queue** (tidak direkomendasikan untuk production):
```env
QUEUE_CONNECTION=sync
```

---

## 5. Kelola Data Ruangan

Login sebagai **Admin** → klik menu **Ruangan & WA** di sidebar.

Di sini Anda bisa:
- Tambah ruangan/unit baru beserta nomor WA perwakilan
- Edit/hapus ruangan yang sudah ada
- Aktif/nonaktifkan ruangan (nonaktif tidak muncul di dropdown form)

**Format nomor WA yang diterima:**
- `08123456789` → otomatis dikonversi ke `628123456789`
- `628123456789` → langsung dipakai

---

## 6. Alur Notifikasi WA (Ringkasan)

```
User / Publik submit surat
        |
        v
[Surat tersimpan ke DB] ← SELALU BERHASIL meski WA gagal
        |
        v
[Job KirimNotifikasiWA masuk queue]
        |
        v
Queue Worker memproses:
  ├── Kirim ke NO_WA_SEKRETARIAT   (selalu)
  └── Jika ada ruangan tujuan:
        Kirim ke no_wa ruangan tsb  (tambahan)
        |
        v
[Status dicatat di tabel wa_notification_logs]
```

Lihat log di: **Admin → Surat Masuk → Detail** (bagian bawah halaman).

---

## 7. Akun Default Setelah Seeder

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@binamarga.go.id` | `admin12345` |
| User | `pengguna@binamarga.go.id` | `pengguna12345` |

---

## 8. Cara Menjalankan Web (Setiap Kali)

**Terminal 1 — Server:**
```bash
php artisan serve
```
Buka browser: **http://localhost:8000**

**Terminal 2 — Queue Worker:**
```bash
php artisan queue:work --tries=3
```

Pastikan **Apache + MySQL XAMPP** sudah Start sebelum menjalankan kedua perintah di atas.
