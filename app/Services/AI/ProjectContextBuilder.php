<?php

namespace App\Services\AI;

use App\Models\AdCampaign;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\Project;
use App\Models\Task;

class ProjectContextBuilder
{
    public function build(Project $project, ?Task $task = null): string
    {
        $project->loadMissing(['businessProfile', 'businessMenus', 'marketingTargets', 'weeklyKpis']);

        $profile = $project->businessProfile;
        $lines = [];
        $lines[] = '=== KONTEKS PROYEK AKTIF (DATA AKTUAL DATABASE) ===';
        $lines[] = 'Nama Proyek: '.$project->name.($project->is_demo ? ' [PROYEK DEMO / DATA SIMULASI]' : '');
        $lines[] = 'Kategori Bisnis: '.$project->business_category;
        $lines[] = 'Periode Proyek: '.($project->start_date?->format('d M Y') ?? '-').' s/d '.($project->target_end_date?->format('d M Y') ?? '-');

        if ($profile) {
            $lines[] = 'Nama Usaha: '.$profile->business_name;
            $lines[] = 'Deskripsi: '.($profile->description ?: 'Belum diisi');
            $lines[] = 'Alamat: '.($profile->address ?: 'Belum diisi');
            $lines[] = 'WhatsApp: '.($profile->whatsapp_number ?: 'Belum diisi');
            $lines[] = 'Jam Operasional: '.($profile->operating_hours ?: 'Belum diisi');
            $lines[] = 'Jam Ramai: '.($profile->peak_hours ?: 'Belum diisi').' | Jam Sepi: '.($profile->quiet_hours ?: 'Belum diisi');
            $lines[] = 'Target Pelanggan: '.($profile->target_customers ?: 'Belum diisi');
            $lines[] = 'USP: '.($profile->usp ?: 'Belum diisi');
            $lines[] = 'Instagram: '.($profile->instagram_handle ?: '-').' | TikTok: '.($profile->tiktok_handle ?: '-').' | Website: '.($profile->website_url ?: '-');
        }

        // Menus
        $menus = $project->businessMenus;
        $lines[] = "\n--- DAFTAR MENU & HARGA ---";
        if ($menus->isEmpty()) {
            $lines[] = 'Belum ada daftar menu yang dimasukkan ke database.';
        } else {
            foreach ($menus as $menu) {
                $badge = $menu->is_bestseller ? ' [Bestseller]' : '';
                $lines[] = sprintf(
                    '- %s (%s): Rp%s%s',
                    $menu->name,
                    $menu->category,
                    number_format((float) $menu->price, 0, ',', '.'),
                    $badge
                );
            }
        }

        // Tasks progress
        $tasks = Task::query()->where('project_id', $project->id)->get();
        $totalTasks = $tasks->count();
        $completed = $tasks->where('status', 'selesai')->count();
        $inProgress = $tasks->where('status', 'proses')->count();
        $blocked = $tasks->where('status', 'terkendala')->count();
        $pct = $totalTasks > 0 ? round(($completed / $totalTasks) * 100, 1) : 0;

        $lines[] = "\n--- PROGRES TUGAS (93 TUGAS FRAMEWORK) ---";
        $lines[] = sprintf(
            'Total: %d | Selesai: %d (%s%%) | Proses: %d | Terkendala: %d | Belum Mulai: %d',
            $totalTasks,
            $completed,
            $pct,
            $inProgress,
            $blocked,
            $tasks->where('status', 'belum_mulai')->count()
        );

        if ($blocked > 0) {
            $blockedTitles = $tasks->where('status', 'terkendala')->take(5)->map(fn (Task $t) => $t->code.' '.$t->title)->implode('; ');
            $lines[] = 'Tugas Terkendala: '.$blockedTitles;
        }

        // Baseline & Targets
        $lines[] = "\n--- TARGET & BASELINE (3 BULAN) ---";
        if ($project->marketingTargets->isEmpty()) {
            $lines[] = 'Belum ada data target & baseline.';
        } else {
            foreach ($project->marketingTargets as $target) {
                if (! $target->hasBaseline()) {
                    $lines[] = sprintf('- %s: MENUNGGU DATA BASELINE (Target: %s %s) — JANGAN mengarang baseline!', $target->metric_label, $target->effectiveTarget() ?? '-', $target->unit);
                } else {
                    $lines[] = sprintf(
                        '- %s: Baseline %s | Capaian Saat Ini %s | Target %s %s (%s%%)',
                        $target->metric_label,
                        number_format((float) $target->baseline_value, 1, ',', '.'),
                        $target->current_value !== null ? number_format((float) $target->current_value, 1, ',', '.') : 'Belum diinput',
                        $target->effectiveTarget() !== null ? number_format((float) $target->effectiveTarget(), 1, ',', '.') : '-',
                        $target->unit,
                        $target->progressPercent() ?? 0
                    );
                }
            }
        }

        // Latest KPI
        $filledKpis = $project->weeklyKpis->filter(fn ($k) => $k->instagram_followers > 0 || $k->social_orders > 0 || (float) $k->total_revenue > 0 || (float) $k->ad_spend > 0);
        $lines[] = "\n--- KPI MINGGUAN TERBARU ---";
        if ($filledKpis->isEmpty()) {
            $lines[] = 'Belum ada data KPI mingguan yang diisi pengguna. JANGAN mengarang angka KPI, omzet, followers, atau ROAS.';
        } else {
            $latest = $filledKpis->last();
            $lines[] = sprintf(
                'Minggu ke-%d: IG=%d, TikTok=%d, Reach=%d, ER=%s%%, Klik WA=%d, Pengunjung Web=%d, Pesanan Online=%d, Omzet Online=Rp%s, Omzet Total=Rp%s, Biaya Iklan=Rp%s, Omzet Iklan=Rp%s, ROAS=%sx',
                $latest->week_number,
                $latest->instagram_followers,
                $latest->tiktok_followers,
                $latest->reach,
                $latest->engagement_rate,
                $latest->whatsapp_clicks,
                $latest->website_visitors,
                $latest->social_orders,
                number_format((float) $latest->social_revenue, 0, ',', '.'),
                number_format((float) $latest->total_revenue, 0, ',', '.'),
                number_format((float) $latest->ad_spend, 0, ',', '.'),
                number_format((float) $latest->ad_revenue, 0, ',', '.'),
                $latest->roas
            );
        }

        // Ads campaigns
        $campaigns = AdCampaign::query()->where('project_id', $project->id)->get();
        if ($campaigns->isNotEmpty()) {
            $lines[] = "\n--- KAMPANYE IKLAN TERCATAT ---";
            foreach ($campaigns as $camp) {
                $warn = $camp->needsEvaluationAlert() ? ' [PERINGATAN: ROAS < 2 SELAMA >= 7 HARI!]' : '';
                $lines[] = sprintf(
                    '- %s (%s): Spend Rp%s, Omzet Rp%s, ROAS %sx, CTR %s%%, Pesanan %d%s',
                    $camp->name,
                    $camp->platform,
                    number_format((float) $camp->spend, 0, ',', '.'),
                    number_format((float) $camp->revenue, 0, ',', '.'),
                    $camp->roas,
                    $camp->ctr,
                    $camp->orders_count,
                    $warn
                );
            }
        }

        // Budget Summary
        $plannedMonthly = (float) Budget::query()->where('project_id', $project->id)->sum('monthly_amount');
        $plannedThreeMonth = (float) Budget::query()->where('project_id', $project->id)->sum('three_month_amount');
        $realized = (float) Expense::query()->where('project_id', $project->id)->sum('amount');
        $lines[] = "\n--- RINGKASAN ANGGARAN ---";
        $lines[] = sprintf(
            'Rencana Bulanan: Rp%s | Rencana 3 Bulan: Rp%s | Realisasi Tercatat: Rp%s | Sisa 3 Bulan: Rp%s',
            number_format($plannedMonthly, 0, ',', '.'),
            number_format($plannedThreeMonth, 0, ',', '.'),
            number_format($realized, 0, ',', '.'),
            number_format(max(0, $plannedThreeMonth - $realized), 0, ',', '.')
        );

        // Specific Task Context if triggered via "Bantu Saya dengan AI"
        if ($task) {
            $lines[] = "\n=== TUGAS YANG SEDANG DIBANTU ===";
            $lines[] = 'Kode & Nama Tugas: '.$task->code.' — '.$task->title;
            $lines[] = 'Minggu Target: Minggu ke-'.$task->target_week.' | Frekuensi: '.$task->frequency.' | Status Saat Ini: '.$task->statusLabel();
            $lines[] = 'Deskripsi Tugas: '.($task->description ?: '-');
            $lines[] = 'Output yang Diharapkan: '.($task->expected_output ?: '-');
            $lines[] = 'Catatan: '.($task->notes ?: '-');
            $lines[] = 'PENTING: Bantu susun draf hasil kerja untuk tugas ini, lalu ingatkan pengguna untuk memeriksa dan mengubah status tugas ke Selesai secara manual setelah puas dengan hasilnya.';
        }

        return implode("\n", $lines);
    }
}
