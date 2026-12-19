<?php

namespace Database\Seeders;

use App\Models\AdCampaign;
use App\Models\AiAgent;
use App\Models\AiRun;
use App\Models\AppNotification;
use App\Models\Approval;
use App\Models\Budget;
use App\Models\BusinessMenu;
use App\Models\Content;
use App\Models\ContentCalendar;
use App\Models\Conversation;
use App\Models\CustomerRecord;
use App\Models\Division;
use App\Models\Expense;
use App\Models\MarketingTarget;
use App\Models\Message;
use App\Models\Order;
use App\Models\Partner;
use App\Models\ProjectMember;
use App\Models\Promotion;
use App\Models\Report;
use App\Models\Setting;
use App\Models\Task;
use App\Models\TaskHistory;
use App\Models\User;
use App\Models\WebsiteMetric;
use App\Models\WeeklyKpi;
use App\Services\ProjectProvisionerService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@aiofficemarketing.local'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
                'phone' => '0812-3456-7890',
                'job_title' => 'Pemilik Usaha & Administrator',
                'avatar_color' => '#2563EB',
                'theme_preference' => 'dark',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $staff = User::query()->firstOrCreate(
            ['email' => 'staff@aiofficemarketing.local'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('Staff12345!'),
                'role' => 'member',
                'phone' => '0856-9876-5432',
                'job_title' => 'Staff Admin & Konten Warung',
                'avatar_color' => '#7C3AED',
                'theme_preference' => 'dark',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $provisioner = app(ProjectProvisionerService::class);

        $project = $provisioner->createProject(
            $admin,
            [
                'name' => 'Warung Makan Sejahtera',
                'description' => 'Proyek demo Digital Marketing 3 bulan (12 minggu) untuk meningkatkan pesanan online, kunjungan dine-in jam sepi, dan pelanggan loyal Warung Makan Sejahtera.',
                'business_category' => 'Warung Makan Rumahan & Geprek',
                'status' => 'active',
                'start_date' => now()->subWeeks(5)->startOfWeek()->toDateString(),
                'is_demo' => true,
            ],
            [
                'business_name' => 'Warung Makan Sejahtera',
                'tagline' => 'Masakan Rumahan Hangat, Sambal Ulek Dadakan, Harga Bersahabat',
                'description' => 'Warung makan rumahan populer di area kampus dan perkantoran dengan andalan Nasi Ayam Geprek Sambal Bawang, Nasi Goreng Spesial, dan aneka lauk hangat setiap hari.',
                'address' => 'Jl. Raya Margonda Indah No. 48, Kel. Pondok Cina, Kec. Beji (Data Simulasi)',
                'whatsapp_number' => '6281234567890',
                'business_category' => 'Warung Makan Rumahan',
                'operating_hours' => 'Setiap Hari, 10.00 – 21.30 WIB',
                'peak_hours' => '11.45 – 13.30 WIB & 18.30 – 20.00 WIB',
                'quiet_hours' => '14.00 – 16.30 WIB',
                'target_customers' => 'Mahasiswa kampus sekitar (usia 18–24), karyawan kantor & toko radius 3 km (usia 23–40), serta keluarga muda di akhir pekan.',
                'usp' => 'Sambal bawang diulek dadakan saat dipesan, nasi pulen porsi kenyang, gratis refill es teh tawar di jam tertentu, dan layanan WhatsApp super cepat.',
                'competitor_notes' => 'Kompetitor utama: Geprek Jaya (harga mirip tapi antre lama), Warteg Bahari (menu banyak tapi kurang aktif di IG/TikTok), Ayam Penyet Mas Eko (rating Maps 4.3, jarang promo jam sepi).',
                'instagram_handle' => '@warungmakansejahtera',
                'tiktok_handle' => '@warungsejahtera.id',
                'facebook_page' => 'Warung Makan Sejahtera Official',
                'google_maps_url' => 'https://maps.google.com/?q=Warung+Makan+Sejahtera',
                'website_url' => 'https://warungmakansejahtera.contoh.id',
                'gofood_url' => 'https://gofood.co.id/warung-makan-sejahtera',
                'grabfood_url' => 'https://food.grab.com/warung-makan-sejahtera',
                'shopeefood_url' => 'https://shopeefood.co.id/warung-makan-sejahtera',
                'bio_links' => [
                    ['label' => 'Pesan Langsung via WhatsApp (Cepat)', 'url' => 'https://wa.me/6281234567890', 'clicks' => 248],
                    ['label' => 'Lihat Daftar Menu & Harga Terbaru', 'url' => 'https://warungmakansejahtera.contoh.id/menu', 'clicks' => 195],
                    ['label' => 'Order GoFood — Promo Diskon', 'url' => 'https://gofood.co.id/warung-makan-sejahtera', 'clicks' => 112],
                    ['label' => 'Order GrabFood & ShopeeFood', 'url' => 'https://food.grab.com/warung-makan-sejahtera', 'clicks' => 89],
                    ['label' => 'Petunjuk Arah Google Maps', 'url' => 'https://maps.google.com/?q=Warung+Makan+Sejahtera', 'clicks' => 134],
                ],
                'seo_keywords' => [
                    'ayam geprek enak dekat sini',
                    'warung makan murah mahasiswa',
                    'nasi goreng spesial margonda',
                    'paket makan siang kantor harian',
                    'warung makan rumahan enak dan bersih',
                ],
                'website_pages' => [
                    ['page' => 'Beranda', 'slug' => '/', 'meta_title' => 'Warung Makan Sejahtera — Ayam Geprek & Masakan Rumahan Hangat', 'status' => 'Aktif'],
                    ['page' => 'Menu & Harga', 'slug' => '/menu', 'meta_title' => 'Daftar Menu & Harga Warung Makan Sejahtera Mulai Rp13.000', 'status' => 'Aktif'],
                    ['page' => 'Lokasi & Jam Buka', 'slug' => '/lokasi', 'meta_title' => 'Alamat, Peta Google Maps & Jam Buka Warung Makan Sejahtera', 'status' => 'Aktif'],
                    ['page' => 'Galeri Foto', 'slug' => '/galeri', 'meta_title' => 'Galeri Menu & Suasana Warung Makan Sejahtera', 'status' => 'Aktif'],
                    ['page' => 'Promo Minggu Ini', 'slug' => '/promo', 'meta_title' => 'Promo Happy Hour 15% & Paket Mahasiswa Warung Makan Sejahtera', 'status' => 'Aktif'],
                ],
                'is_simulation_data' => true,
            ]
        );

        // Attach staff member to demo project
        ProjectMember::query()->firstOrCreate(
            ['project_id' => $project->id, 'user_id' => $staff->id],
            ['role' => 'member', 'allowed_divisions' => null]
        );

        $admin->update(['active_project_id' => $project->id]);
        $staff->update(['active_project_id' => $project->id]);

        $divisions = Division::query()->where('project_id', $project->id)->get()->keyBy('code');
        $agents = AiAgent::query()->where('project_id', $project->id)->get()->keyBy('slug');

        // 1. Seed Menus (Simulation data)
        $menus = [
            ['name' => 'Nasi Ayam Geprek Sambal Bawang', 'category' => 'Makanan Utama', 'price' => 15000, 'cost_price' => 8500, 'description' => 'Ayam krispi digeprek dengan sambal bawang ulek dadakan level 1–5, nasi pulen hangat, lalapan segar.', 'is_bestseller' => true],
            ['name' => 'Nasi Goreng Spesial Sejahtera', 'category' => 'Makanan Utama', 'price' => 18000, 'cost_price' => 9500, 'description' => 'Nasi goreng bumbu rempah rumahan dengan suwiran ayam, telur dadar iris, bakso, acar, dan kerupuk.', 'is_bestseller' => true],
            ['name' => 'Mie Goreng Jawa Spesial', 'category' => 'Makanan Utama', 'price' => 16000, 'cost_price' => 8200, 'description' => 'Mie goreng manis gurih aroma bawang putih dan kecap pilihan dengan sawi hijau, kol, dan telur orak-arik.', 'is_bestseller' => false],
            ['name' => 'Nasi Ayam Bakar Madu', 'category' => 'Makanan Utama', 'price' => 20000, 'cost_price' => 11000, 'description' => 'Ayam ungkep rempah dibakar olesan madu murni disajikan dengan sambal terasi tomat dan tahu tempe.', 'is_bestseller' => true],
            ['name' => 'Paket Hemat Mahasiswa (Nasi + Telur Geprek + Es Teh)', 'category' => 'Paket Hemat', 'price' => 13000, 'cost_price' => 7000, 'description' => 'Paket andalan tanggal tua khusus pelajar dan mahasiswa, kenyang hemat sudah termasuk es teh manis.', 'is_bestseller' => true],
            ['name' => 'Paket Keluarga Akhir Pekan (4 Porsi + 4 Minum)', 'category' => 'Paket Keluarga', 'price' => 68000, 'cost_price' => 38000, 'description' => '2 Nasi Ayam Geprek, 1 Nasi Ayam Bakar Madu, 1 Nasi Goreng Spesial, 1 Tempe Mendoan, dan 4 Es Teh Manis.', 'is_bestseller' => false],
            ['name' => 'Tempe Mendoan Hangat (Isi 4)', 'category' => 'Lauk Tambahan', 'price' => 8000, 'cost_price' => 3500, 'description' => 'Tempe mendoan goreng tepung daun bawang gurih disajikan dengan sambal kecap rawit.', 'is_bestseller' => false],
            ['name' => 'Es Teh Manis Jumbo', 'category' => 'Minuman', 'price' => 4000, 'cost_price' => 1200, 'description' => 'Teh seduh wangi melati dengan gula asli dan es batu melimpah ukuran gelas jumbo.', 'is_bestseller' => true],
            ['name' => 'Es Jeruk Peras Segar', 'category' => 'Minuman', 'price' => 6000, 'cost_price' => 2500, 'description' => 'Perasan jeruk manis segar tanpa pemanis buatan, cocok menemani menu sambal pedas.', 'is_bestseller' => false],
        ];

        foreach ($menus as $menu) {
            BusinessMenu::query()->create(array_merge($menu, [
                'project_id' => $project->id,
                'is_available' => true,
                'is_simulation' => true,
            ]));
        }

        // 2. Update realistic progress across the 93 tasks (Weeks 1-3 completed, Week 4-5 in progress, 2 blocked)
        $allTasks = Task::query()->where('project_id', $project->id)->orderBy('task_number')->get();
        foreach ($allTasks as $task) {
            if ($task->target_week <= 3) {
                $task->update([
                    'status' => 'selesai',
                    'completed_at' => now()->subDays(rand(5, 25)),
                    'notes' => 'Diselesaikan pada fase awal proyek demo Warung Makan Sejahtera.',
                ]);
            } elseif ($task->target_week === 4) {
                $status = ($task->task_number % 3 === 0) ? 'proses' : 'selesai';
                $task->update([
                    'status' => $status,
                    'completed_at' => $status === 'selesai' ? now()->subDays(rand(2, 6)) : null,
                ]);
            } elseif ($task->target_week === 5) {
                $status = in_array($task->task_number, [57, 72], true) ? 'terkendala' : 'proses';
                $note = match ($task->task_number) {
                    57 => 'Menunggu akses akun hosting dari pemilik untuk memasang kode Meta Pixel.',
                    72 => '2 food blogger belum membalas DM, perlu tindak lanjut minggu ini.',
                    default => 'Sedang dikerjakan bersama AI Agent divisi terkait.',
                };
                $task->update([
                    'status' => $status,
                    'notes' => $note,
                ]);
            } elseif ($task->target_week === 6 && in_array($task->task_number, [61, 63, 73], true)) {
                $task->update([
                    'status' => 'proses',
                    'notes' => 'Dalam tahap pengujian awal dan persiapan materi.',
                ]);
            }
        }

        // Attach realistic sample AI draft outputs to 3 demo tasks so users immediately see AI results clearly
        Task::query()->where('project_id', $project->id)->where('task_number', 6)->update([
            'ai_draft_output' => "=== HASIL KERJA STRATEGIST (DIV-1) — USP WARUNG MAKAN SEJAHTERA ===\n\nPernyataan USP Utama:\n\"Masakan Rumahan Hangat dengan Sambal Bawang Ulek Dadakan, Porsi Kenyang, dan Harga Mahasiswa — Pesan Cepat via WhatsApp Tanpa Antre!\"\n\n3 Pembeda Kunci dibanding Kompetitor:\n1. Sambal bawang selalu diulek segar saat dipesan (bukan stok kemarin).\n2. Harga ramah kantong mulai Rp13.000–Rp20.000 dengan porsi nasi pulen mengenyangkan.\n3. Layanan pesan WhatsApp cepat dengan promo Happy Hour 15% di jam sepi (14.00–16.00).",
        ]);

        Task::query()->where('project_id', $project->id)->where('task_number', 21)->update([
            'ai_draft_output' => "=== HASIL KERJA CONTENT PLANNER (DIV-2) — CAPTION PROMOSI MENU UNGGULAN ===\n\nHook: Laper jam makan siang tapi pengen yang kriuk, pedas nagih, dan tetap hemat?\n\nCerita/Manfaat: Di Warung Makan Sejahtera, Nasi Ayam Geprek Sambal Bawang kami selalu diulek dadakan begitu kamu pesan. Nasinya hangat, ayamnya krispi, dan level pedas bisa kamu pilih sendiri 1–5!\n\nPenawaran: Cuma Rp15.000/porsi — plus diskon 15% kalau mampir atau pesan jam 14.00–16.00 WIB!\n\nCTA: Klik link WhatsApp di bio untuk langsung pesan hangat sekarang!\n\nHashtag: #WarungMakanSejahtera #AyamGeprek15Ribu #KulinerMahasiswa #MakanSiangHemat",
        ]);

        Task::query()->where('project_id', $project->id)->where('task_number', 59)->update([
            'ai_draft_output' => "=== HASIL KERJA ADS SPECIALIST (DIV-5) — KONSEP IKLAN UJI COBA CLICK-TO-WHATSAPP ===\n\nPlatform: Meta Ads (Instagram Reels & Facebook Feed)\nTarget Audiens: Radius 4 km sekitar Jl. Margonda, Usia 17–45 tahun, Minat Kuliner & Makanan Pedas.\nAnggaran Uji Coba: Rp40.000/hari selama 7 hari.\nHeadline: Ayam Geprek Sambal Ulek Dadakan Cuma Rp15.000!\nCTA: Pesan via WhatsApp.\nTarget Acuan: ROAS minimal 3x (evaluasi jika ROAS < 2x dalam 7 hari).",
        ]);

        // Add sample task histories
        $sampleHistoryTasks = $allTasks->take(5);
        foreach ($sampleHistoryTasks as $t) {
            TaskHistory::query()->create([
                'project_id' => $project->id,
                'task_id' => $t->id,
                'user_id' => $admin->id,
                'ai_agent_id' => $t->ai_agent_id,
                'action' => 'status_changed',
                'old_status' => 'proses',
                'new_status' => $t->status,
                'note' => 'Pembaruan status tugas pada demo proyek Warung Makan Sejahtera.',
            ]);
        }

        // 3. Seed Marketing Targets & Baseline (Simulation data; leave monthly_reach baseline null to showcase "Menunggu Data Baseline")
        $targetSamples = [
            'monthly_revenue' => ['baseline' => 18500000, 'target' => 24050000, 'current' => 21400000],
            'online_orders' => ['baseline' => 28, 'target' => 100, 'current' => 64],
            'instagram_followers' => ['baseline' => 420, 'target' => 2500, 'current' => 1280],
            'tiktok_followers' => ['baseline' => 190, 'target' => 3000, 'current' => 1450],
            'monthly_reach' => ['baseline' => null, 'target' => 50000, 'current' => null],
            'engagement_rate' => ['baseline' => 2.1, 'target' => 5.0, 'current' => 4.3],
            'whatsapp_clicks' => ['baseline' => 95, 'target' => 500, 'current' => 295],
            'website_visitors' => ['baseline' => 120, 'target' => 1000, 'current' => 540],
            'google_maps_rating' => ['baseline' => 4.1, 'target' => 4.5, 'current' => 4.4],
        ];

        foreach ($targetSamples as $key => $vals) {
            MarketingTarget::query()
                ->where('project_id', $project->id)
                ->where('metric_key', $key)
                ->update([
                    'baseline_value' => $vals['baseline'],
                    'target_value' => $vals['target'],
                    'current_value' => $vals['current'],
                    'is_simulation' => true,
                    'notes' => $vals['baseline'] === null
                        ? 'Contoh indikator yang belum memiliki data baseline (status: Menunggu Data Baseline).'
                        : 'Data simulasi demo Warung Makan Sejahtera (dapat diedit sesuai data nyata).',
                ]);
        }

        // 4. Seed Weekly KPIs for Weeks 1-6 (Simulation data)
        $kpiSamples = [
            1 => ['ig' => 420, 'tt' => 190, 'reach' => 3800, 'er' => 2.1, 'wa' => 24, 'web' => 35, 'ord' => 8, 'ad_ord' => 0, 'soc_rev' => 420000, 'tot_rev' => 4400000, 'spend' => 0, 'ad_rev' => 0, 'clicks' => 0, 'imp' => 0, 'msg' => 0, 'rating' => 4.1],
            2 => ['ig' => 530, 'tt' => 310, 'reach' => 6200, 'er' => 2.7, 'wa' => 36, 'web' => 68, 'ord' => 12, 'ad_ord' => 0, 'soc_rev' => 640000, 'tot_rev' => 4650000, 'spend' => 0, 'ad_rev' => 0, 'clicks' => 0, 'imp' => 0, 'msg' => 0, 'rating' => 4.2],
            3 => ['ig' => 690, 'tt' => 520, 'reach' => 9800, 'er' => 3.3, 'wa' => 52, 'web' => 112, 'ord' => 17, 'ad_ord' => 0, 'soc_rev' => 910000, 'tot_rev' => 4850000, 'spend' => 0, 'ad_rev' => 0, 'clicks' => 0, 'imp' => 0, 'msg' => 0, 'rating' => 4.2],
            4 => ['ig' => 880, 'tt' => 790, 'reach' => 14500, 'er' => 3.8, 'wa' => 71, 'web' => 155, 'ord' => 24, 'ad_ord' => 6, 'soc_rev' => 1320000, 'tot_rev' => 5150000, 'spend' => 220000, 'ad_rev' => 540000, 'clicks' => 145, 'imp' => 8400, 'msg' => 28, 'rating' => 4.3],
            5 => ['ig' => 1090, 'tt' => 1120, 'reach' => 21400, 'er' => 4.1, 'wa' => 92, 'web' => 198, 'ord' => 33, 'ad_ord' => 14, 'soc_rev' => 1890000, 'tot_rev' => 5480000, 'spend' => 300000, 'ad_rev' => 1050000, 'clicks' => 218, 'imp' => 12900, 'msg' => 46, 'rating' => 4.4],
            6 => ['ig' => 1280, 'tt' => 1450, 'reach' => 27900, 'er' => 4.3, 'wa' => 114, 'web' => 245, 'ord' => 41, 'ad_ord' => 19, 'soc_rev' => 2350000, 'tot_rev' => 5780000, 'spend' => 320000, 'ad_rev' => 1248000, 'clicks' => 264, 'imp' => 15200, 'msg' => 58, 'rating' => 4.4],
        ];

        foreach ($kpiSamples as $week => $d) {
            WeeklyKpi::query()
                ->where('project_id', $project->id)
                ->where('week_number', $week)
                ->update([
                    'instagram_followers' => $d['ig'],
                    'tiktok_followers' => $d['tt'],
                    'reach' => $d['reach'],
                    'engagement_rate' => $d['er'],
                    'whatsapp_clicks' => $d['wa'],
                    'website_visitors' => $d['web'],
                    'social_orders' => $d['ord'],
                    'ad_attributed_orders' => $d['ad_ord'],
                    'social_revenue' => $d['soc_rev'],
                    'total_revenue' => $d['tot_rev'],
                    'ad_spend' => $d['spend'],
                    'ad_revenue' => $d['ad_rev'],
                    'ad_clicks' => $d['clicks'],
                    'ad_impressions' => $d['imp'],
                    'ad_messages' => $d['msg'],
                    'google_rating' => $d['rating'],
                    'is_simulation' => true,
                    'notes' => 'Data simulasi evaluasi mingguan hari Jumat Minggu ke-'.$week.'.',
                ]);
        }

        // 5. Seed Ad Campaigns (1 high ROAS >= 3x, 1 low ROAS < 2x for 7 days to trigger alert!)
        AdCampaign::query()->create([
            'project_id' => $project->id,
            'name' => 'Meta Ads — Click to WhatsApp Ayam Geprek 15rb',
            'platform' => 'Meta Ads',
            'objective' => 'Pesan WhatsApp',
            'target_location' => 'Radius 4 km sekitar Jl. Margonda',
            'target_age' => '17-45 tahun',
            'target_interests' => 'Kuliner, Ayam Geprek, Makanan Pedas, Promo Makan',
            'ad_format' => 'Video Reels 15 Detik',
            'headline' => 'Ayam Geprek Sambal Ulek Dadakan Cuma Rp15.000!',
            'primary_text' => 'Laper siang tapi takut dompet tipis? Cobain Nasi Ayam Geprek Warung Makan Sejahtera — sambal ulek dadakan, nasi pulen hangat! Klik pesan WhatsApp sekarang.',
            'cta' => 'Pesan via WhatsApp',
            'budget' => 600000,
            'spend' => 480000,
            'impressions' => 26400,
            'clicks' => 448,
            'messages' => 89,
            'orders_count' => 38,
            'revenue' => 1824000,
            'days_running' => 12,
            'status' => 'active',
            'ab_variant' => 'Variasi A (Video Masak)',
            'start_date' => now()->subDays(12)->toDateString(),
            'is_simulation' => true,
            'notes' => 'Performa sangat baik (ROAS 3.80x). Kandidat kuat untuk scale-up Minggu 10.',
        ]);

        AdCampaign::query()->create([
            'project_id' => $project->id,
            'name' => 'TikTok Ads — Foto Menu Nasi Goreng Spesial',
            'platform' => 'TikTok Ads',
            'objective' => 'Traffic & Pesan WA',
            'target_location' => 'Radius 5 km sekitar warung',
            'target_age' => '17-40 tahun',
            'target_interests' => 'Kuliner Lokal, Jajanan Malam',
            'ad_format' => 'Single Image',
            'headline' => 'Nasi Goreng Spesial Rumahan Hangat Malam Ini',
            'primary_text' => 'Bingung makan malam apa? Nasi Goreng Spesial Sejahtera siap antar hangat ke kos atau rumah kamu.',
            'cta' => 'Pesan Sekarang',
            'budget' => 400000,
            'spend' => 360000,
            'impressions' => 14800,
            'clicks' => 132,
            'messages' => 19,
            'orders_count' => 11,
            'revenue' => 594000,
            'days_running' => 8,
            'status' => 'active',
            'ab_variant' => 'Variasi B (Foto Statis)',
            'start_date' => now()->subDays(8)->toDateString(),
            'is_simulation' => true,
            'notes' => 'ROAS 1.65x selama 8 hari — memicu peringatan evaluasi materi iklan atau audiens.',
        ]);

        // 6. Seed Expenses mapped to the 8 seeded Budgets
        $budgets = Budget::query()->where('project_id', $project->id)->get()->keyBy('category');
        $expenses = [
            ['cat' => 'Iklan Meta / TikTok Ads', 'div' => 'DIV-5', 'days' => 14, 'desc' => 'Top-up saldo iklan Meta Ads Uji Coba Minggu 4–5', 'amount' => 480000],
            ['cat' => 'Iklan Meta / TikTok Ads', 'div' => 'DIV-5', 'days' => 6, 'desc' => 'Saldo iklan TikTok Ads A/B Testing', 'amount' => 360000],
            ['cat' => 'Domain & Hosting', 'div' => 'DIV-7', 'days' => 26, 'desc' => 'Pembayaran hosting & domain bulanan warung', 'amount' => 50000],
            ['cat' => 'Langganan Alat Desain', 'div' => 'DIV-3', 'days' => 25, 'desc' => 'Langganan Canva Pro tim desain konten', 'amount' => 60000],
            ['cat' => 'Produksi Konten', 'div' => 'DIV-3', 'days' => 22, 'desc' => 'Properti piring kayu, taplak estetik & ring light mini', 'amount' => 185000],
            ['cat' => 'Cetak QR Ulasan & Materi Meja', 'div' => 'DIV-4', 'days' => 16, 'desc' => 'Cetak 10 stand akrilik QR ulasan Google Maps untuk meja makan', 'amount' => 75000],
            ['cat' => 'Biaya Kolaborasi Mitra', 'div' => 'DIV-6', 'days' => 9, 'desc' => 'Paket makan kolaborasi Food Blogger lokal (Barter + transport)', 'amount' => 150000],
        ];

        foreach ($expenses as $exp) {
            Expense::query()->create([
                'project_id' => $project->id,
                'budget_id' => $budgets[$exp['cat']]->id ?? null,
                'division_id' => $divisions[$exp['div']]->id ?? null,
                'user_id' => $admin->id,
                'expense_date' => now()->subDays($exp['days'])->toDateString(),
                'category' => $exp['cat'],
                'description' => $exp['desc'],
                'amount' => $exp['amount'],
                'payment_method' => 'Transfer Bank / QRIS',
                'approval_status' => 'approved',
                'is_simulation' => true,
            ]);
        }

        // 7. Seed Contents & Content Calendar across all 5 Pillars
        $contentItems = [
            [
                'title' => 'Close-Up Ayam Geprek Sambal Bawang Ulek Dadakan Rp15.000',
                'platform' => 'Instagram',
                'content_type' => 'Feed',
                'pillar' => 'Menu & Produk',
                'tone' => 'akrab',
                'menu_name' => 'Nasi Ayam Geprek Sambal Bawang',
                'promo_info' => 'Harga hemat Rp15.000 gratis pilih level pedas 1–5',
                'target_audience' => 'Mahasiswa & pekerja sekitar kampus',
                'hook' => 'Siapa nih yang jam segini udah mulai kebayang kriuk ayam geprek + sambal bawang panas?',
                'body' => "Di Warung Makan Sejahtera, sambal bawangnya selalu kami ulek dadakan begitu kamu pesan — bukan sambal stok kemarin! Dipadu ayam goreng krispi dan nasi hangat porsi kenyang, makan siang langsung semangat lagi.\n\nHarga bersahabat cuma Rp15.000 aja udah dapat nasi, ayam geprek, dan lalapan segar.",
                'cta' => 'Yuk langsung pesan lewat WhatsApp di link bio atau mampir ke Jl. Raya Margonda Indah No. 48!',
                'hashtags' => '#WarungMakanSejahtera #AyamGeprekEnak #KulinerMahasiswa #MakanSiangHemat #KulinerLokal',
                'status' => 'published',
                'days_offset' => -4,
            ],
            [
                'title' => 'Behind The Scenes: Proses Ulek Sambal Bawang Pagi Hari',
                'platform' => 'TikTok',
                'content_type' => 'TikTok Video',
                'pillar' => 'Behind the Scenes',
                'tone' => 'santai',
                'menu_name' => 'Sambal Bawang Dadakan',
                'promo_info' => 'Bahan cabai rawit segar pasar pagi setiap hari',
                'target_audience' => 'Pecinta pedas radius 5 km',
                'hook' => '[0-3 detik] Bunyi cobek batu + siraman minyak panas ke cabai rawit segar!',
                'body' => "Adegan 1 (0-3 dtk): Close-up siraman minyak panas ke ulekan cabai rawit & bawang putih.\nAdegan 2 (4-12 dtk): Ibu dapur memperlihatkan cabai segar baru datang dari pasar pagi dan ayam marinasi.\nAdegan 3 (13-22 dtk): Proses geprek ayam renyah di atas cobek, disusun di piring dengan nasi ngebul.\nAdegan 4 (23-30 dtk): Teks layar 'Rp15.000 udah kenyang maksimal!'.",
                'cta' => 'Tag teman kamu yang kuat makan level 5! Link pesan WA ada di bio ya.',
                'hashtags' => '#BehindTheScenesDapur #AyamGeprekViral #KulinerTikTok #WarungSejahtera',
                'status' => 'approved',
                'days_offset' => 1,
            ],
            [
                'title' => 'Promo Happy Hour Jam Sepi Diskon 15% (14.00–16.00 WIB)',
                'platform' => 'Instagram',
                'content_type' => 'Story',
                'pillar' => 'Promo & Penawaran',
                'tone' => 'akrab',
                'menu_name' => 'Semua Menu Utama',
                'promo_info' => 'Diskon 15% pukul 14.00–16.00 WIB',
                'target_audience' => 'Mahasiswa kelas sore & karyawan istirahat siang',
                'hook' => 'Telat makan siang? Justru lebih hemat di jam 14.00–16.00!',
                'body' => "Khusus buat kamu yang baru selesai kelas atau rapat siang, nikmati HAPPY HOUR Diskon 15% untuk semua menu utama setiap Senin–Jumat pukul 14.00–16.00 WIB.\n\nCukup tunjukkan Story ini ke kasir atau ketik kode HAPPY15 lewat WhatsApp kami.",
                'cta' => 'Klik stiker WhatsApp di bawah buat langsung pesan sebelum jam 4 sore!',
                'hashtags' => '#HappyHourKuliner #PromoMakanSiang #WarungMakanSejahtera',
                'status' => 'review',
                'days_offset' => 2,
            ],
            [
                'title' => 'Kata Pelanggan Setia: Testimoni Rating 5 Google Maps',
                'platform' => 'Instagram',
                'content_type' => 'Feed',
                'pillar' => 'Testimoni & UGC',
                'tone' => 'profesional',
                'menu_name' => 'Nasi Ayam Bakar Madu',
                'promo_info' => 'Gratis Es Teh Manis untuk Story & tag akun kami',
                'target_audience' => 'Calon pelanggan baru sekitar lokasi',
                'hook' => 'Terima kasih untuk lebih dari 120 ulasan hangat pelanggan Warung Makan Sejahtera!',
                'body' => "Salah satu kebahagiaan terbesar dapur kami adalah membaca ulasan tulus dari pelanggan yang merasa masakan kami serasa pulang ke rumah.\n\nMau dapat Es Teh Manis Jumbo GRATIS? Upload foto makananmu ke Instagram Story, tag @warungmakansejahtera, dan tunjukkan ke kasir ya!",
                'cta' => 'Sudah pernah coba menu favoritmu? Tulis menu andalanmu di kolom komentar!',
                'hashtags' => '#TestimoniPelanggan #ReviewKuliner #WarungMakanSejahtera',
                'status' => 'draft',
                'days_offset' => 4,
            ],
            [
                'title' => 'Tips Simpan Sambal Bawang Biar Tetap Wangi & Tidak Cepat Basi',
                'platform' => 'TikTok',
                'content_type' => 'Reels',
                'pillar' => 'Edukasi & Hiburan',
                'tone' => 'humoris',
                'menu_name' => 'Sambal Bawang Sejahtera',
                'promo_info' => 'Edukasi dapur ringan ala warung',
                'target_audience' => 'Anak kos & ibu rumah tangga',
                'hook' => 'Anak kos wajib tahu! Ini rahasia biar sambal bawang tahan 3 hari tanpa berubah rasa.',
                'body' => "1. Pastikan cabai dan bawang kering sebelum diulek (jangan basah air).\n2. Siram dengan minyak benar-benar panas sampai aromanya harum.\n3. Simpan di wadah tertutup kering dan selalu pakai sendok bersih.\n\nAtau kalau lagi mager ngulek, ya tinggal pesan di Warung Makan Sejahtera aja!",
                'cta' => 'Simpan video ini biar nggak lupa, dan follow buat tips masak anak kos lainnya!',
                'hashtags' => '#TipsDapur #TipsAnakKos #ResepSambal #WarungMakanSejahtera',
                'status' => 'approved',
                'days_offset' => 5,
            ],
        ];

        foreach ($contentItems as $idx => $item) {
            $daysOffset = $item['days_offset'];
            unset($item['days_offset']);

            $content = Content::query()->create(array_merge($item, [
                'project_id' => $project->id,
                'division_id' => $divisions['DIV-2']->id,
                'ai_agent_id' => $agents['content-planner']->id,
                'user_id' => $admin->id,
                'scheduled_at' => now()->addDays($daysOffset)->setTime(11, 30),
                'published_at' => $item['status'] === 'published' ? now()->addDays($daysOffset)->setTime(11, 30) : null,
            ]));

            ContentCalendar::query()->create([
                'project_id' => $project->id,
                'content_id' => $content->id,
                'division_id' => $divisions['DIV-2']->id,
                'planned_date' => now()->addDays($daysOffset)->toDateString(),
                'planned_time' => $idx % 2 === 0 ? '11:30' : '17:30',
                'platform' => $content->platform,
                'content_type' => $content->content_type,
                'pillar' => $content->pillar,
                'title' => $content->title,
                'brief' => $content->hook,
                'status' => $content->status === 'published' ? 'published' : ($content->status === 'approved' ? 'ready' : 'planned'),
            ]);
        }

        // 8. Seed Promotions (All exact promo examples from document)
        $promos = [
            ['title' => 'Happy Hour Jam Sepi Diskon 15%', 'promo_type' => 'Happy Hour', 'menu_target' => 'Semua Menu Makanan Utama', 'normal_price' => 18000, 'promo_price' => 15300, 'discount_percent' => 15, 'margin_percent' => 38, 'target_segment' => 'Mahasiswa kelas sore & pekerja', 'channel' => 'Dine-in & WhatsApp', 'quota' => 40, 'mechanism' => 'Berlaku Senin–Jumat pukul 14.00–16.00 WIB untuk makan di tempat atau pesan via WhatsApp.', 'status' => 'active', 'estimated_revenue' => 2400000, 'actual_redemptions' => 27],
            ['title' => 'Paket Hemat Mahasiswa (Tunjukkan KTM)', 'promo_type' => 'Paket Mahasiswa', 'menu_target' => 'Paket Nasi + Telur/Ayam Geprek + Es Teh', 'normal_price' => 17000, 'promo_price' => 13000, 'discount_percent' => 23.5, 'margin_percent' => 36, 'target_segment' => 'Mahasiswa & Pelajar sekitar kampus', 'channel' => 'Dine-in', 'quota' => 50, 'mechanism' => 'Cukup tunjukkan KTM atau Kartu Pelajar aktif saat memesan di kasir.', 'status' => 'active', 'estimated_revenue' => 3250000, 'actual_redemptions' => 44],
            ['title' => 'Gratis Es Teh Manis untuk Story & Tag Akun', 'promo_type' => 'UGC Story', 'menu_target' => 'Es Teh Manis Jumbo', 'normal_price' => 4000, 'promo_price' => 0, 'discount_percent' => 100, 'margin_percent' => 42, 'target_segment' => 'Pengunjung Dine-in aktif Instagram/TikTok', 'channel' => 'Instagram & TikTok Story', 'quota' => 100, 'mechanism' => 'Unggah foto/video menu ke Story dan tag @warungmakansejahtera, tunjukkan ke kasir untuk gratis 1 Es Teh Manis.', 'status' => 'active', 'estimated_revenue' => 1500000, 'actual_redemptions' => 31],
            ['title' => 'Paket Keluarga Akhir Pekan Hemat', 'promo_type' => 'Paket Keluarga', 'menu_target' => 'Paket 4 Porsi Utama + Mendoan + 4 Es Teh', 'normal_price' => 81000, 'promo_price' => 68000, 'discount_percent' => 16, 'margin_percent' => 44, 'target_segment' => 'Keluarga sekitar perumahan', 'channel' => 'Dine-in, WhatsApp & GoFood', 'quota' => 25, 'mechanism' => 'Berlaku setiap Sabtu & Minggu pukul 11.00–20.00 WIB.', 'status' => 'active', 'estimated_revenue' => 1700000, 'actual_redemptions' => 14],
            ['title' => 'Flash Sale 1 Jam Kuota 20 Porsi Ayam Geprek', 'promo_type' => 'Flash Sale', 'menu_target' => 'Nasi Ayam Geprek Sambal Bawang', 'normal_price' => 15000, 'promo_price' => 11000, 'discount_percent' => 26.7, 'margin_percent' => 23, 'target_segment' => 'Followers IG & TikTok lokal', 'channel' => 'WhatsApp & Dine-in', 'quota' => 20, 'mechanism' => 'Khusus hari Jumat pukul 15.00–16.00 WIB, terbatas hanya 20 porsi pertama per minggu.', 'status' => 'pending_approval', 'estimated_revenue' => 880000, 'actual_redemptions' => 0],
        ];

        foreach ($promos as $promo) {
            Promotion::query()->create(array_merge($promo, [
                'project_id' => $project->id,
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addDays(20)->toDateString(),
                'is_simulation' => true,
            ]));
        }

        // 9. Seed Partners
        $partners = [
            ['name' => 'Raka Kuliner Depok', 'category' => 'Food Blogger', 'contact_info' => '0813-9900-1122', 'social_handle' => '@rakakuliner.id', 'followers_count' => 18500, 'status' => 'selesai', 'offer_details' => 'Barter paket makan berdua + fee produksi Rp150.000 untuk 1 Reels & 3 Story.', 'collaboration_cost' => 150000, 'estimated_revenue' => 780000, 'result_notes' => 'Reels ditonton 14.200 kali, membawa 29 pesan WhatsApp baru dalam 3 hari.'],
            ['name' => 'Dina Jajan Murah', 'category' => 'Micro-Influencer', 'contact_info' => 'DM TikTok @dinajajan', 'social_handle' => '@dinajajan', 'followers_count' => 9200, 'status' => 'negosiasi', 'offer_details' => 'Review Paket Hemat Mahasiswa Rp13.000 + giveaway 3 voucher makan.', 'collaboration_cost' => 100000, 'estimated_revenue' => 520000, 'result_notes' => 'Menunggu konfirmasi jadwal kunjungan hari Kamis siang.'],
            ['name' => 'Komunitas Pecinta Pedas Kampus', 'category' => 'Komunitas Kuliner', 'contact_info' => '0857-2233-4455 (Aldi)', 'social_handle' => '@pedaskampus', 'followers_count' => 6400, 'status' => 'dihubungi', 'offer_details' => 'Tantangan Ayam Geprek Level 5 & voucher diskon 15% untuk anggota komunitas.', 'collaboration_cost' => 120000, 'estimated_revenue' => 600000, 'result_notes' => 'Sudah dikirim pesan penawaran awal.'],
            ['name' => 'Klinik Pratama Sehat & Apotek Raya', 'category' => 'Kantor', 'contact_info' => '0812-7788-9900 (Bu Ratna HRD)', 'social_handle' => null, 'followers_count' => null, 'status' => 'prospek', 'offer_details' => 'Penawaran langganan makan siang 15 kotak/hari (Senin–Jumat) harga korporat Rp16.000/kotak.', 'collaboration_cost' => 50000, 'estimated_revenue' => 4800000, 'result_notes' => 'Target follow-up Minggu ke-11 dengan sampel menu.'],
        ];

        foreach ($partners as $partner) {
            Partner::query()->create(array_merge($partner, [
                'project_id' => $project->id,
                'is_simulation' => true,
            ]));
        }

        // 10. Seed Customers (including loyal 10 stamps & inactive >30 days!) and Orders
        $customersData = [
            ['name' => 'Andi Pratama', 'whatsapp' => '6281211112222', 'instagram_handle' => '@andipratama', 'segment' => 'loyal', 'total_orders' => 11, 'loyalty_stamps' => 10, 'total_spent' => 245000, 'days_ago' => 2, 'rating' => 5, 'review' => 'Ayam gepreknya renyah, sambal bawangnya nagih banget! Harga pas buat mahasiswa.', 'ugc' => 'https://instagram.com/stories/andipratama'],
            ['name' => 'Rina Kartika', 'whatsapp' => '6281322223333', 'instagram_handle' => '@rinakartika_', 'segment' => 'vip', 'total_orders' => 9, 'loyalty_stamps' => 8, 'total_spent' => 412000, 'days_ago' => 4, 'rating' => 5, 'review' => 'Sering pesan paket keluarga akhir pekan, selalu hangat dan pengiriman cepat.', 'ugc' => null],
            ['name' => 'Dimas Nugroho', 'whatsapp' => '6285633334444', 'instagram_handle' => '@dimasnug', 'segment' => 'reguler', 'total_orders' => 3, 'loyalty_stamps' => 3, 'total_spent' => 64000, 'days_ago' => 7, 'rating' => 4, 'review' => 'Nasi gorengnya enak, porsi kenyang. Kalau jam 12 agak ramai jadi sebaiknya pesan WA dulu.', 'ugc' => null],
            ['name' => 'Sari Wulandari', 'whatsapp' => '6281944445555', 'instagram_handle' => '@sariwul', 'segment' => 'inaktif', 'total_orders' => 4, 'loyalty_stamps' => 4, 'total_spent' => 98000, 'days_ago' => 38, 'rating' => 5, 'review' => 'Enak banget ayam bakar madunya!', 'ugc' => null],
            ['name' => 'Hendra Wijaya', 'whatsapp' => '6281855556666', 'instagram_handle' => null, 'segment' => 'inaktif', 'total_orders' => 2, 'loyalty_stamps' => 2, 'total_spent' => 52000, 'days_ago' => 45, 'rating' => 4, 'review' => 'Sambal mantap, porsi pas.', 'ugc' => null],
        ];

        $createdCustomers = [];
        foreach ($customersData as $c) {
            $createdCustomers[] = CustomerRecord::query()->create([
                'project_id' => $project->id,
                'name' => $c['name'],
                'whatsapp' => $c['whatsapp'],
                'instagram_handle' => $c['instagram_handle'],
                'segment' => $c['segment'],
                'total_orders' => $c['total_orders'],
                'loyalty_stamps' => $c['loyalty_stamps'],
                'total_spent' => $c['total_spent'],
                'last_order_date' => now()->subDays($c['days_ago'])->toDateString(),
                'review_rating' => $c['rating'],
                'review_text' => $c['review'],
                'ugc_link' => $c['ugc'],
                'is_simulation' => true,
            ]);
        }

        $ordersData = [
            ['cust' => 0, 'code' => 'ORD-2026-001', 'menu' => '2x Nasi Ayam Geprek Sambal Bawang + 2x Es Teh Manis', 'qty' => 2, 'amt' => 38000, 'days' => 1, 'src' => 'WhatsApp', 'st' => 'selesai'],
            ['cust' => 1, 'code' => 'ORD-2026-002', 'menu' => '1x Paket Keluarga Akhir Pekan', 'qty' => 1, 'amt' => 68000, 'days' => 2, 'src' => 'WhatsApp', 'st' => 'selesai'],
            ['cust' => 2, 'code' => 'ORD-2026-003', 'menu' => '1x Nasi Goreng Spesial + 1x Es Jeruk Peras', 'qty' => 1, 'amt' => 24000, 'days' => 3, 'src' => 'Instagram', 'st' => 'selesai'],
            ['cust' => null, 'code' => 'ORD-2026-004', 'menu' => '3x Nasi Ayam Bakar Madu + 1x Tempe Mendoan', 'qty' => 4, 'amt' => 68000, 'days' => 1, 'src' => 'GoFood', 'st' => 'diproses'],
            ['cust' => null, 'code' => 'ORD-2026-005', 'menu' => '2x Paket Hemat Mahasiswa', 'qty' => 2, 'amt' => 26000, 'days' => 0, 'src' => 'GrabFood', 'st' => 'baru'],
            ['cust' => null, 'code' => 'ORD-2026-006', 'menu' => '2x Mie Goreng Jawa Spesial + 2x Es Teh Manis', 'qty' => 2, 'amt' => 40000, 'days' => 0, 'src' => 'ShopeeFood', 'st' => 'baru'],
        ];

        foreach ($ordersData as $ord) {
            $cust = $ord['cust'] !== null ? $createdCustomers[$ord['cust']] : null;
            Order::query()->create([
                'project_id' => $project->id,
                'customer_record_id' => $cust?->id,
                'order_code' => $ord['code'],
                'customer_name' => $cust ? $cust->name : 'Pelanggan Aplikasi Online',
                'menu_items' => $ord['menu'],
                'quantity' => $ord['qty'],
                'total_amount' => $ord['amt'],
                'order_date' => now()->subDays($ord['days'])->toDateString(),
                'source' => $ord['src'],
                'status' => $ord['st'],
                'is_simulation' => true,
            ]);
        }

        // 11. Seed Website Metrics (Web Admin tracking)
        $webMetrics = [
            ['days' => 21, 'vis' => 98, 'src' => 'Google Search', 'page' => '/menu', 'wa' => 22, 'imp' => 840, 'clk' => 64],
            ['days' => 14, 'vis' => 142, 'src' => 'Instagram Bio', 'page' => '/promo', 'wa' => 39, 'imp' => 1120, 'clk' => 88],
            ['days' => 7, 'vis' => 185, 'src' => 'Google Maps', 'page' => '/menu', 'wa' => 54, 'imp' => 1590, 'clk' => 121],
            ['days' => 1, 'vis' => 214, 'src' => 'TikTok Bio', 'page' => '/promo', 'wa' => 67, 'imp' => 1940, 'clk' => 149],
        ];
        foreach ($webMetrics as $wm) {
            WebsiteMetric::query()->create([
                'project_id' => $project->id,
                'recorded_date' => now()->subDays($wm['days'])->toDateString(),
                'visitors' => $wm['vis'],
                'traffic_source' => $wm['src'],
                'popular_page' => $wm['page'],
                'whatsapp_clicks' => $wm['wa'],
                'search_impressions' => $wm['imp'],
                'search_clicks' => $wm['clk'],
                'is_simulation' => true,
            ]);
        }

        // 12. Seed Pending Approvals so Approval Center is immediately actionable
        Approval::query()->create([
            'project_id' => $project->id,
            'division_id' => $divisions['DIV-2']->id,
            'ai_agent_id' => $agents['content-planner']->id,
            'requested_by' => $admin->id,
            'type' => 'content_calendar',
            'title' => 'Kalender Konten Minggu ke-6 (Instagram & TikTok)',
            'summary' => 'Rencana 7 konten terjadwal mengikuti proporsi 5 Content Pillar dengan fokus promo Happy Hour dan Ayam Geprek.',
            'payload_content' => "Senin 11.30 (IG Feed — Menu & Produk): Close-up Nasi Ayam Geprek Sambal Bawang Rp15.000\nSelasa 17.30 (TikTok — Behind the Scenes): Proses ulek sambal bawang dadakan + minyak panas\nRabu 13.00 (IG Story — Promo): Pengumuman Happy Hour Diskon 15% pukul 14.00–16.00\nKamis 12.00 (Reels — Testimoni UGC): Kompilasi ulasan bintang 5 Google Maps\nJumat 14.30 (IG & TikTok — Promo): Flash Sale 1 Jam 20 Porsi\nSabtu 11.00 (IG Feed — Promo): Paket Keluarga Akhir Pekan Rp68.000\nMinggu 16.00 (TikTok — Edukasi/Hiburan): Tips anak kos menyimpan sambal agar awet wangi.",
            'status' => 'pending',
        ]);

        Approval::query()->create([
            'project_id' => $project->id,
            'division_id' => $divisions['DIV-6']->id,
            'ai_agent_id' => $agents['partnership-officer']->id,
            'requested_by' => $admin->id,
            'type' => 'promotion',
            'title' => 'Persetujuan Kampanye Promo Flash Sale Jumat 20 Porsi',
            'summary' => 'Flash Sale 1 jam (Jumat 15.00–16.00) untuk Nasi Ayam Geprek Rp11.000 khusus 20 porsi pertama guna menaikkan trafik jam sepi.',
            'payload_content' => "Nama Kampanye: Flash Sale Jumat Jam Sepi (20 Porsi)\nMenu: Nasi Ayam Geprek Sambal Bawang\nHarga Normal: Rp15.000 → Harga Promo: Rp11.000 (Margin tetap positif ~23%)\nKuota Terbatas: 20 porsi pertama (maks. 2 porsi/pelanggan)\nKoordinasi Lintas Divisi jika disetujui:\n- Content Planner: Buat caption & pengingat Story H-1\n- Creative Designer: Desain poster hitung mundur Flash Sale\n- Community Manager: Siapkan template konfirmasi kuota WA\n- Partnership Officer: Evaluasi jumlah penukaran & cross-sell minuman.",
            'metadata' => ['spawn_coordination_tasks' => true],
            'status' => 'pending',
        ]);

        Approval::query()->create([
            'project_id' => $project->id,
            'division_id' => $divisions['DIV-5']->id,
            'ai_agent_id' => $agents['ads-specialist']->id,
            'requested_by' => $admin->id,
            'type' => 'budget',
            'title' => 'Rekomendasi Realokasi Budget Iklan TikTok ke Meta Ads',
            'summary' => 'ROAS TikTok Ads Foto Statis berada di 1.65x selama 8 hari (< 2x), sedangkan Meta Ads Video Reels mencapai 3.80x.',
            'payload_content' => "Temuan Data Aktual (Simulasi):\n- Meta Ads Video Reels Ayam Geprek: Spend Rp480.000 → Omzet Rp1.824.000 (ROAS 3.80x)\n- TikTok Ads Foto Statis Nasi Goreng: Spend Rp360.000 → Omzet Rp594.000 (ROAS 1.65x selama 8 hari)\n\nRekomendasi:\n1. Jeda sementara iklan foto statis TikTok dan ganti dengan video pendek memasak.\n2. Alihkan Rp200.000 sisa anggaran bulan ini ke Meta Ads Click-to-WhatsApp pemenang.\n\nCatatan: Perubahan anggaran hanya berlaku setelah disetujui pemilik usaha.",
            'status' => 'pending',
        ]);

        // Set agents with pending approval to waiting_approval status so 3D Office shows varied real statuses!
        $agents['content-planner']->update(['status' => 'waiting_approval', 'current_activity' => 'Menunggu persetujuan Kalender Konten Minggu ke-6']);
        $agents['ads-specialist']->update(['status' => 'working', 'current_activity' => 'Menganalisis performa iklan & peringatan ROAS < 2']);
        $agents['partnership-officer']->update(['status' => 'waiting_approval', 'current_activity' => 'Menunggu persetujuan promo Flash Sale 20 porsi']);

        // 13. Seed Sample Conversations & AI Runs
        $conv1 = Conversation::query()->create([
            'project_id' => $project->id,
            'user_id' => $admin->id,
            'ai_agent_id' => $agents['strategist']->id,
            'title' => 'Evaluasi Progres Minggu ke-5 Warung Makan Sejahtera',
            'last_message_at' => now()->subHours(2),
        ]);

        Message::query()->create([
            'project_id' => $project->id,
            'conversation_id' => $conv1->id,
            'sender_type' => 'user',
            'user_id' => $admin->id,
            'content' => 'Halo Strategist, tolong bantu evaluasi progres proyek Warung Makan Sejahtera sampai minggu ini dan sebutkan 3 prioritas utama.',
        ]);

        Message::query()->create([
            'project_id' => $project->id,
            'conversation_id' => $conv1->id,
            'sender_type' => 'assistant',
            'ai_agent_id' => $agents['strategist']->id,
            'content' => "Halo Pak Budi! Berikut ringkasan evaluasi progres **Warung Makan Sejahtera** berdasarkan data yang tercatat di sistem:\n\n1. **Hal yang Berjalan Baik:**\n- Fondasi Minggu 1–3 sudah beres (foto menu, WhatsApp Business, website dasar, dan toko pesan antar aktif).\n- Pesanan dari media sosial & online naik dari 8 pesanan (Minggu 1) menjadi 41 pesanan pada Minggu 6.\n- Iklan Meta Ads Video Ayam Geprek mencatat ROAS sangat sehat di **3.80x** (di atas acuan minimal 3x).\n\n2. **Hal yang Perlu Perhatian:**\n- Masih ada 2 tugas terkendala: pemasangan Meta Pixel (T-057) dan tindak lanjut 2 food blogger (T-072).\n- Iklan TikTok foto statis mencatat ROAS **1.65x** selama 8 hari (< 2x), perlu dievaluasi materinya.\n- Indikator *Reach Bulanan* belum memiliki data baseline — silakan diisi di menu Target & Baseline.\n\n3. **3 Prioritas Minggu Ini:**\n- Setujui atau tinjau 3 usulan yang menunggu di **Approval Center** (Kalender Konten, Flash Sale 20 Porsi, dan Realokasi Budget Iklan).\n- Selesaikan kendala pemasangan Meta Pixel bersama Web Admin & Ads Specialist.\n- Mulai siapkan sapaan ramah untuk 2 pelanggan inaktif >30 hari melalui Community Manager.",
            'provider' => 'simulation',
            'model' => 'demo-seed',
        ]);

        $conv2 = Conversation::query()->create([
            'project_id' => $project->id,
            'user_id' => $admin->id,
            'ai_agent_id' => $agents['content-planner']->id,
            'title' => 'Ide Caption Ayam Geprek Rp15.000',
            'last_message_at' => now()->subHours(5),
        ]);

        Message::query()->create([
            'project_id' => $project->id,
            'conversation_id' => $conv2->id,
            'sender_type' => 'user',
            'user_id' => $admin->id,
            'content' => 'Buatkan caption santai untuk menu Nasi Ayam Geprek harga 15 ribu.',
        ]);

        Message::query()->create([
            'project_id' => $project->id,
            'conversation_id' => $conv2->id,
            'sender_type' => 'assistant',
            'ai_agent_id' => $agents['content-planner']->id,
            'content' => "Siap! Ini draft caption siap pakai dengan formula **Hook – Cerita/Manfaat – Penawaran – CTA – Hashtag** (gaya santai & akrab):\n\n**Hook:** Jam makan siang gini paling bener ketemu ayam krispi yang baru diulek bareng sambal bawang panas!\n\n**Cerita/Manfaat:** Di Warung Makan Sejahtera, sambalnya selalu ulek dadakan begitu kamu pesan. Nasinya pulen hangat, ayamnya gurih sampai ke dalam, dan level pedas bisa kamu pilih sendiri dari 1 sampai 5.\n\n**Penawaran:** Cukup **Rp15.000** aja udah kenyang maksimal — plus kalau datang jam 14.00–16.00 ada Happy Hour diskon 15%!\n\n**CTA:** Langsung klik link WhatsApp di bio biar pesananmu langsung kami goreng hangat, atau mampir ke Jl. Raya Margonda Indah No. 48!\n\n**Hashtag:** #WarungMakanSejahtera #AyamGeprek15Ribu #KulinerMahasiswa #MakanSiangEnak #SambalBawangDadakan\n\n*Catatan: Silakan periksa kembali sebelum dipublikasikan atau simpan ke Content Studio.*",
            'provider' => 'simulation',
            'model' => 'demo-seed',
        ]);

        AiRun::query()->create([
            'project_id' => $project->id,
            'user_id' => $admin->id,
            'ai_agent_id' => $agents['strategist']->id,
            'conversation_id' => $conv1->id,
            'provider' => 'simulation',
            'model' => 'demo-seed',
            'action_type' => 'project_evaluation',
            'prompt_summary' => 'Evaluasi progres mingguan Warung Makan Sejahtera',
            'response_text' => "Ringkasan Evaluasi Mingguan dari Strategist:\n1. Fondasi Minggu 1–3 sudah selesai (foto menu, WA Business, website & toko pesan antar).\n2. Pesanan online meningkat menjadi 41 pesanan di Minggu ke-6.\n3. Prioritas minggu ini: setujui 3 usulan di Approval Center dan selesaikan kendala Meta Pixel (T-057).",
            'status' => 'completed',
            'duration_ms' => 840,
        ]);

        AiRun::query()->create([
            'project_id' => $project->id,
            'user_id' => $admin->id,
            'ai_agent_id' => $agents['content-planner']->id,
            'conversation_id' => $conv2->id,
            'provider' => 'simulation',
            'model' => 'demo-seed',
            'action_type' => 'caption_generator',
            'prompt_summary' => 'Membuat caption menu Nasi Ayam Geprek Rp15.000',
            'response_text' => "Hook: Jam makan siang gini paling bener ketemu ayam krispi + sambal bawang ulek dadakan!\nPenawaran: Nasi Ayam Geprek Sambal Bawang cuma Rp15.000 (Happy Hour diskon 15% pukul 14.00–16.00).\nCTA: Pesan cepat lewat WhatsApp di link bio!\n#WarungMakanSejahtera #AyamGeprek15Ribu",
            'status' => 'completed',
            'duration_ms' => 720,
        ]);

        AiRun::query()->create([
            'project_id' => $project->id,
            'user_id' => $admin->id,
            'ai_agent_id' => $agents['ads-specialist']->id,
            'provider' => 'simulation',
            'model' => 'demo-seed',
            'action_type' => 'ads_analysis',
            'prompt_summary' => 'Menganalisis performa iklan & ROAS Minggu ke-6',
            'response_text' => "Analisis Performa Iklan Minggu ke-6:\n- Meta Ads Video Reels Ayam Geprek mencatat ROAS 3.80x (sehat, di atas acuan minimal 3x).\n- Peringatan: TikTok Ads Foto Statis mencatat ROAS 1.65x selama 8 hari (< 2x), disarankan mengganti materi dengan video memasak 15 detik.",
            'status' => 'completed',
            'duration_ms' => 910,
        ]);

        // 14. Seed Sample Weekly Report
        Report::query()->create([
            'project_id' => $project->id,
            'created_by' => $admin->id,
            'title' => 'Laporan Perkembangan Mingguan — Minggu ke-6 (Data Simulasi)',
            'period_type' => 'mingguan',
            'period_start' => now()->subDays(7)->toDateString(),
            'period_end' => now()->toDateString(),
            'summary_data' => [
                'tasks_total' => 93,
                'tasks_completed' => $allTasks->where('status', 'selesai')->count(),
                'tasks_in_progress' => $allTasks->where('status', 'proses')->count(),
                'tasks_blocked' => $allTasks->where('status', 'terkendala')->count(),
                'instagram_followers' => 1280,
                'tiktok_followers' => 1450,
                'weekly_social_orders' => 41,
                'weekly_social_revenue' => 2350000,
                'weekly_ad_roas' => 3.9,
            ],
            'ai_narrative' => "Ringkasan Eksekutif Minggu ke-6 (Data Simulasi Warung Makan Sejahtera):\n\nProyek Digital Marketing berjalan positif memasuki pertengahan bulan kedua. Pertumbuhan followers Instagram mencapai 1.280 (+204% dari baseline 420) dan TikTok mencapai 1.450. Pesanan dari media sosial & online menyentuh 41 pesanan dalam satu minggu dengan kontribusi omzet online Rp2.350.000.\n\nFokus perbaikan minggu depan: menyelesaikan pemasangan Meta Pixel yang terkendala, mengganti materi iklan TikTok yang ROAS-nya di bawah 2x, dan mengaktifkan promo Flash Sale Jumat jam sepi setelah disetujui pemilik usaha.",
            'status' => 'final',
        ]);

        // 15. Seed Internal Notifications for Admin & Staff
        $notifications = [
            ['type' => 'approval_waiting', 'title' => '3 Usulan Menunggu Persetujuan Anda', 'message' => 'Kalender Konten Minggu ke-6, Promo Flash Sale 20 Porsi, dan Realokasi Budget Iklan siap ditinjau di Approval Center.', 'url' => '/approvals'],
            ['type' => 'task_blocked', 'title' => '2 Tugas Berstatus Terkendala', 'message' => 'T-057 (Pemasangan Meta Pixel) dan T-072 (Penawaran Food Blogger) membutuhkan perhatian segera.', 'url' => '/tasks?status=terkendala'],
            ['type' => 'ai_completed', 'title' => 'Ads Specialist Selesai Menganalisis Iklan', 'message' => 'Ditemukan peringatan ROAS < 2 pada kampanye TikTok Ads Foto Statis selama 8 hari.', 'url' => '/divisions/ads-analytics'],
            ['type' => 'weekly_evaluation', 'title' => 'Pengingat Input KPI Mingguan Hari Jumat', 'message' => 'Jangan lupa memperbarui angka KPI mingguan setiap hari Jumat agar grafik progres tetap akurat.', 'url' => '/kpis'],
        ];

        foreach ([$admin, $staff] as $recipient) {
            foreach ($notifications as $notif) {
                AppNotification::query()->create([
                    'project_id' => $project->id,
                    'user_id' => $recipient->id,
                    'type' => $notif['type'],
                    'title' => $notif['title'],
                    'message' => $notif['message'],
                    'action_url' => $notif['url'],
                    'is_read' => false,
                ]);
            }
        }

        // 16. Default AI Settings (No plaintext API keys — configurable from AI Provider Settings)
        Setting::setValue('ai', 'active_provider', config('services.ai.default_provider', 'gemini'));
        Setting::setValue('ai', 'gemini_model', config('services.gemini.model', 'gemini-2.5-flash'));
        Setting::setValue('ai', 'claude_model', config('services.claude.model', 'claude-sonnet-4-20250514'));
        Setting::setValue('ai', 'temperature', (string) config('services.ai.temperature', '0.7'));
        Setting::setValue('ai', 'max_tokens', (string) config('services.ai.max_tokens', '2048'));
    }
}
