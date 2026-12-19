# AI OFFICE MARKETING

**Your AI-Powered Digital Marketing Office**

AI OFFICE MARKETING adalah platform Agentic AI berbasis kantor virtual 3D interaktif yang dibangun dengan **Laravel 13**, **PHP 8.4**, **MySQL**, **Tailwind CSS CDN**, **Three.js CDN**, **Chart.js CDN**, **Lucide Icons CDN**, dan **SweetAlert2 CDN**. Platform ini dirancang agar pemilik warung makan maupun tim kecil non-teknis dapat menjalankan seluruh aktivitas Digital Marketing selama 12 minggu (3 bulan) bersama **7 Divisi** dan **7 AI Agent** secara terstruktur.

## Fitur Utama

- **Office 3D Interaktif (Three.js)** + **Office 2D & Fallback WebGL/Mobile**: Jelajahi 7 ruangan divisi dan ruang rapat pusat menggunakan keyboard (`WASD`/Panah), mouse (orbit/zoom/pan), klik langsung pada ruangan, atau pintasan ruangan.
- **7 Divisi & 7 AI Agent**:
  1. `Strategy & Management` — **Strategist** (Project Lead & Koordinator Lintas Divisi)
  2. `Content & Copywriting` — **Content Planner** (5 Content Pillar & Formula Caption)
  3. `Visual Production` — **Creative Designer** (Visual Brief Generator & Media Assets)
  4. `Community & Customer Service` — **Community Manager** (Reply Assistant, Complaint Handler, Broadcast Draft, Pelanggan & Pesanan)
  5. `Ads & Analytics` — **Ads Specialist** (Ad Copy Generator, Analisis ROAS/CTR/CPC/CPM, Peringatan ROAS < 2, Impor CSV)
  6. `Promotion & Partnership` — **Partnership Officer** (Promotion Generator, Program Loyalitas 10x Gratis 1, Kemitraan & ROI)
  7. `Website & Digital Presence` — **Web Admin** (SEO Lokal, Google Business Profile, Link Bio & Trafik Website)
- **Integrasi Multi-Provider AI**: Mendukung **Google Gemini API** (utama) dan **Anthropic Claude API** (alternatif) melalui Backend Laravel dengan penyimpanan API Key terenkripsi dan tombol uji koneksi.
- **93 Tugas Framework 12 Minggu**: Tampilan Tabel (My Tasks), Kanban (Task Board), Project Timeline 12 Minggu, dan tombol **"Bantu Saya dengan AI"** pada setiap tugas.
- **Target & Baseline, KPI Tracker 12 Minggu, Budget & Expense Management**: Perhitungan otomatis ROAS, Biaya per Pesanan, Konversi Klik ke Pesanan, % Omzet Sosmed, dan status *Menunggu Data Baseline*.
- **Approval Center & Reports**: Persetujuan pemilik usaha (Approve, Reject, Request Revision kembali ke AI Agent, koordinasi tugas lintas divisi), serta laporan mingguan/bulanan/3 bulan dengan ekspor **PDF** dan **Excel (.xls)**.

## Instalasi Lokal

1. Pastikan PHP 8.3+, Composer, dan MySQL aktif.
2. Buat database MySQL bernama `ai_office_marketing`.
3. Salin `.env.example` ke `.env`, lalu sesuaikan kredensial MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. Jalankan perintah berikut:

```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

5. Buka `http://127.0.0.1:8000` di browser.

## Konfigurasi AI Provider (Gemini / Claude)

Administrator dapat mengatur penyedia AI langsung dari menu **Settings → AI Provider (Gemini & Claude)** tanpa mengubah source code, atau melalui `.env`:

```env
AI_DEFAULT_PROVIDER=gemini
GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash
ANTHROPIC_API_KEY=
ANTHROPIC_MODEL=claude-sonnet-4-20250514
```

API Key disimpan dalam keadaan terenkripsi dan tidak pernah ditampilkan penuh maupun dikirim ke browser. Jika API Key belum diisi, sistem otomatis berjalan dalam **Mode Simulasi Lokal** berbasis data aktual database agar seluruh alur dapat diuji.

## Akun Demo (Khusus Pengujian Lokal / Development)

> **Peringatan Keamanan:** Akun demo di bawah ini hanya digunakan untuk pengujian pada lingkungan pengembangan lokal (`APP_ENV=local`). Ganti kata sandi atau nonaktifkan akun demo sebelum memublikasikan aplikasi ke server produksi.

| Peran | Email | Kata Sandi | Proyek Demo |
| --- | --- | --- | --- |
| **Administrator / Pemilik** | `admin@aiofficemarketing.local` | `Admin12345!` | Warung Makan Sejahtera (Data Simulasi) |
| **Member / Staff** | `staff@aiofficemarketing.local` | `Staff12345!` | Warung Makan Sejahtera (Data Simulasi) |

## Pengujian Otomatis (Pest)

```bash
php artisan test --compact
```
