<?php

namespace App\Http\Controllers;

use App\Models\AdCampaign;
use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\BusinessMenu;
use App\Models\Content;
use App\Models\CustomerRecord;
use App\Models\Division;
use App\Models\MediaAsset;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Promotion;
use App\Models\Task;
use App\Models\WebsiteMetric;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function agentsIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $divisions = Division::query()
            ->where('project_id', $project->id)
            ->with(['aiAgents' => fn ($q) => $q->withCount(['conversations', 'aiRuns'])])
            ->orderBy('sort_order')
            ->get();

        $agents = AiAgent::query()
            ->where('project_id', $project->id)
            ->with(['division'])
            ->withCount(['conversations', 'aiRuns'])
            ->get()
            ->sortBy(fn (AiAgent $a) => [($a->division?->sort_order ?? 99), $a->id])
            ->values();

        return view('divisions.agents', compact('agents', 'divisions', 'project'));
    }

    public function storeAgent(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'division_id' => ['required', 'integer', 'exists:divisions,id'],
            'name' => ['required', 'string', 'max:100'],
            'role_title' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'avatar_color' => ['nullable', 'string', 'max:20'],
            'system_instruction' => ['nullable', 'string', 'max:6000'],
            'capabilities_text' => ['nullable', 'string', 'max:1500'],
        ], [
            'division_id.required' => 'Pilih divisi tujuan terlebih dahulu.',
            'name.required' => 'Nama AI Agent wajib diisi.',
            'role_title.required' => 'Peran atau keahlian khusus wajib diisi.',
        ]);

        $division = Division::query()
            ->where('project_id', $project->id)
            ->findOrFail($validated['division_id']);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug !== '' ? $baseSlug : 'agent';
        $counter = 2;
        while (AiAgent::query()->where('project_id', $project->id)->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        $capabilities = collect(preg_split('/[\r\n,]+/', (string) ($validated['capabilities_text'] ?? '')) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();

        if (empty($capabilities)) {
            $capabilities = [
                'Membantu pekerjaan divisi '.$division->name.' dengan spesialisasi '.$validated['role_title'],
                'Menyiapkan draf siap pakai menggunakan bahasa Indonesia santai & jelas',
                'Mengikuti profil usaha, menu, dan data proyek aktif secara otomatis',
            ];
        }

        $tagline = trim((string) ($validated['tagline'] ?? ''))
            ?: 'Asisten AI khusus '.$validated['role_title'].' di divisi '.$division->name.'.';

        $systemInstruction = trim((string) ($validated['system_instruction'] ?? ''));
        if ($systemInstruction === '') {
            $systemInstruction = sprintf(
                "Anda adalah **%s**, AI Agent dengan peran **%s** di Divisi **%s** pada AI OFFICE MARKETING.\n\n"
                ."TUGAS & FOKUS UTAMA:\n- %s\n\n"
                ."ATURAN WAJIB:\n"
                ."1. Gunakan bahasa Indonesia yang natural, santai, sopan, dan mudah dipahami oleh pemilik warung makan.\n"
                ."2. Jika instruksi kurang jelas, tanyakan HANYA SATU informasi tambahan yang paling penting.\n"
                ."3. DILARANG mengarang angka omzet, followers, pesanan, atau analitik di luar konteks proyek.\n"
                .'4. Setiap hasil yang berdampak pada publikasi, harga, anggaran, atau broadcast wajib diarahkan untuk persetujuan pengguna di Approval Center.',
                $validated['name'],
                $validated['role_title'],
                $division->name,
                implode("\n- ", $capabilities)
            );
        }

        $quickActions = [
            [
                'label' => 'Bantu Tugas '.$validated['role_title'],
                'prompt' => 'Halo '.$validated['name'].', tolong bantu saya menyusun rencana dan draf kerja terbaik sesuai spesialisasi Anda ('.$validated['role_title'].') untuk proyek ini.',
            ],
            [
                'label' => 'Berikan 5 Ide Praktis',
                'prompt' => 'Berikan 5 ide praktis dan hemat biaya yang bisa langsung saya praktikkan minggu ini di bidang '.$validated['role_title'].'.',
            ],
        ];

        $agent = AiAgent::query()->create([
            'project_id' => $project->id,
            'division_id' => $division->id,
            'name' => $validated['name'],
            'slug' => $slug,
            'role_title' => $validated['role_title'],
            'tagline' => $tagline,
            'avatar_color' => ($validated['avatar_color'] ?? null) ?: $division->color_hex,
            'status' => 'available',
            'is_coordinator' => false,
            'system_instruction' => $systemInstruction,
            'capabilities' => $capabilities,
            'quick_actions' => $quickActions,
            'current_activity' => 'Baru bergabung di '.$division->room_label.' — siap membantu!',
            'last_active_at' => now(),
        ]);

        return back()->with('success', 'AI Agent "'.$agent->name.'" berhasil ditambahkan ke divisi '.$division->name.'!');
    }

    public function updateAgent(Request $request, AiAgent $agent): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($agent->project_id === $project->id, 403);

        $validated = $request->validate([
            'division_id' => ['required', 'integer', 'exists:divisions,id'],
            'name' => ['required', 'string', 'max:100'],
            'role_title' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'avatar_color' => ['nullable', 'string', 'max:20'],
            'system_instruction' => ['nullable', 'string', 'max:6000'],
        ]);

        $division = Division::query()->where('project_id', $project->id)->findOrFail($validated['division_id']);

        $agent->update([
            'division_id' => $division->id,
            'name' => $validated['name'],
            'role_title' => $validated['role_title'],
            'tagline' => ($validated['tagline'] ?? null) ?: $agent->tagline,
            'avatar_color' => ($validated['avatar_color'] ?? null) ?: $agent->avatar_color,
            'system_instruction' => ($validated['system_instruction'] ?? null) ?: $agent->system_instruction,
        ]);

        return back()->with('success', 'Profil AI Agent "'.$agent->name.'" berhasil diperbarui.');
    }

    public function destroyAgent(Request $request, AiAgent $agent): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($agent->project_id === $project->id, 403);

        $siblingsCount = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('division_id', $agent->division_id)
            ->count();

        if ($siblingsCount <= 1) {
            return back()->with('error', 'Setiap divisi minimal harus memiliki 1 AI Agent. Tambahkan agent lain terlebih dahulu jika ingin menggantinya.');
        }

        $fallbackAgent = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('division_id', $agent->division_id)
            ->where('id', '!=', $agent->id)
            ->orderBy('id')
            ->first();

        if ($fallbackAgent) {
            Task::query()
                ->where('project_id', $project->id)
                ->where('ai_agent_id', $agent->id)
                ->update(['ai_agent_id' => $fallbackAgent->id]);
        }

        $name = $agent->name;
        $agent->delete();

        return back()->with('success', 'AI Agent "'.$name.'" berhasil dihapus dari divisi.');
    }

    public function updateAgentStatus(Request $request, AiAgent $agent): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($agent->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:available,working,waiting_approval,offline'],
        ]);

        $agent->update(['status' => $validated['status']]);

        return back()->with('success', 'Status '.$agent->name.' diubah menjadi '.$agent->statusLabel().'.');
    }

    public function show(Request $request, string $slug): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $division = Division::query()
            ->where('project_id', $project->id)
            ->where('slug', $slug)
            ->with(['aiAgent', 'aiAgents'])
            ->firstOrFail();

        if (! $request->user()->canAccessDivision($project, $division)) {
            abort(403, 'Anda tidak memiliki hak akses untuk divisi ini.');
        }

        $agents = $division->aiAgents;
        $agent = $agents->first();
        $tasks = Task::query()
            ->where('project_id', $project->id)
            ->where('division_id', $division->id)
            ->orderBy('task_number')
            ->get();

        $menus = BusinessMenu::query()->where('project_id', $project->id)->get();
        $profile = $project->businessProfile;

        // Extra domain data tailored per division
        $extra = [];

        if ($division->code === 'DIV-1') {
            $extra['all_divisions'] = Division::query()
                ->where('project_id', $project->id)
                ->with('aiAgent:id,division_id,name,status')
                ->withCount([
                    'tasks as total_tasks',
                    'tasks as completed_tasks' => fn ($q) => $q->where('status', 'selesai'),
                    'tasks as blocked_tasks' => fn ($q) => $q->where('status', 'terkendala'),
                ])
                ->orderBy('sort_order')
                ->get();
            $extra['blocked_tasks'] = Task::query()->where('project_id', $project->id)->where('status', 'terkendala')->with('division:id,short_name')->get();
            $extra['pending_approvals'] = Approval::query()->where('project_id', $project->id)->where('status', 'pending')->with('aiAgent:id,name')->get();
            $extra['targets'] = $project->marketingTargets()->get();
        } elseif ($division->code === 'DIV-2') {
            $extra['pillar_counts'] = Content::query()->where('project_id', $project->id)
                ->selectRaw('pillar, COUNT(*) as total')
                ->groupBy('pillar')
                ->pluck('total', 'pillar');
            $extra['recent_contents'] = Content::query()->where('project_id', $project->id)->latest()->limit(6)->get();
        } elseif ($division->code === 'DIV-3') {
            $extra['media_assets'] = MediaAsset::query()->where('project_id', $project->id)->latest()->limit(8)->get();
            $extra['visual_briefs'] = Content::query()->where('project_id', $project->id)->where('content_type', 'Visual Brief')->latest()->limit(5)->get();
        } elseif ($division->code === 'DIV-4') {
            $extra['recent_orders'] = Order::query()->where('project_id', $project->id)->orderByDesc('order_date')->limit(6)->get();
            $extra['inactive_customers'] = CustomerRecord::query()->where('project_id', $project->id)->get()->filter(fn (CustomerRecord $c) => $c->isInactiveOver30Days());
            $extra['loyal_customers'] = CustomerRecord::query()->where('project_id', $project->id)->whereIn('segment', ['loyal', 'vip'])->get();
        } elseif ($division->code === 'DIV-5') {
            $extra['campaigns'] = AdCampaign::query()->where('project_id', $project->id)->latest()->get();
            $extra['low_roas_alerts'] = $extra['campaigns']->filter(fn (AdCampaign $c) => $c->needsEvaluationAlert());
        } elseif ($division->code === 'DIV-6') {
            $extra['promotions'] = Promotion::query()->where('project_id', $project->id)->latest()->limit(6)->get();
            $extra['partners'] = Partner::query()->where('project_id', $project->id)->latest()->limit(6)->get();
        } elseif ($division->code === 'DIV-7') {
            $extra['website_metrics'] = WebsiteMetric::query()->where('project_id', $project->id)->orderByDesc('recorded_date')->limit(10)->get();
        }

        return view('divisions.show', compact('division', 'agent', 'agents', 'tasks', 'menus', 'profile', 'extra', 'project'));
    }

    public function runDivisionTool(Request $request, string $slug, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $division = Division::query()
            ->where('project_id', $project->id)
            ->where('slug', $slug)
            ->with(['aiAgent', 'aiAgents'])
            ->firstOrFail();

        $selectedAgentId = $request->integer('ai_agent_id');
        $agent = $selectedAgentId
            ? ($division->aiAgents->firstWhere('id', $selectedAgentId) ?? $division->aiAgent)
            : $division->aiAgent;
        abort_unless($agent !== null, 404);

        $validated = $request->validate([
            'tool_type' => ['required', 'string', 'max:60'],
            'input_1' => ['nullable', 'string', 'max:2000'],
            'input_2' => ['nullable', 'string', 'max:1000'],
            'input_3' => ['nullable', 'string', 'max:1000'],
            'input_4' => ['nullable', 'string', 'max:1000'],
            'input_5' => ['nullable', 'string', 'max:1000'],
            'submit_approval' => ['nullable', 'boolean'],
        ]);

        $toolType = $validated['tool_type'];
        $i1 = trim((string) ($validated['input_1'] ?? ''));
        $i2 = trim((string) ($validated['input_2'] ?? ''));
        $i3 = trim((string) ($validated['input_3'] ?? ''));
        $i4 = trim((string) ($validated['input_4'] ?? ''));
        $i5 = trim((string) ($validated['input_5'] ?? ''));

        $prompt = match ($toolType) {
            'coordinator_campaign' => "Sebagai Coordinator / Project Lead, rancang rencana kampanye promosi lengkap untuk tujuan: \"{$i1}\". Target audiens: {$i2}. Periode/budget: {$i3}. Bagikan peran konkret untuk Content Planner, Creative Designer, Community Manager, dan Partnership Officer!",
            'visual_brief' => "Buatkan Visual Brief desain lengkap untuk menu \"{$i1}\". Jenis konten: {$i2}. Platform: {$i3}. Tema/gaya visual: {$i4}. Sertakan rekomendasi angle foto makanan, pencahayaan, komposisi, background/properti, teks headline, dan storyboard singkat jika video.",
            'reply_assistant' => "Buat rekomendasi balasan yang ramah, sopan, hangat, dan jelas untuk pesan pelanggan berikut:\n\"{$i1}\"\nKanal: {$i2}. Gunakan info harga, jam buka, dan alamat resmi dari konteks proyek.",
            'complaint_handler' => "Susun respons penanganan komplain pelanggan berikut menggunakan prinsip WAJIB (1. Meminta Maaf dengan tulus, 2. Memberikan Solusi konkret, 3. Melakukan Tindak Lanjut):\nKomplain pelanggan: \"{$i1}\"\nSolusi yang bisa kami tawarkan: {$i2}.",
            'broadcast_draft' => "Buatkan rancangan pesan Broadcast WhatsApp yang hangat dan tidak memaksa untuk segmen: {$i1}. Promo/informasi: {$i2}. Ingatkan bahwa ini HANYA RANCANGAN dan wajib disetujui pemilik sebelum dikirim manual.",
            'ad_copy' => "Buatkan materi Ad Copy lengkap (3 variasi Headline, 2 variasi Primary Text, Deskripsi, CTA, dan saran A/B Testing) untuk iklan {$i1}. Menu/promo: {$i2}. Target audiens: {$i3} (default acuan: radius 3-5 km, usia 17-45 tahun, minat kuliner). Budget: {$i4}.",
            'seo_assistant' => "Berikan rekomendasi SEO Lokal untuk usaha kami dengan fokus area/kata kunci: \"{$i1}\". Jenis halaman/kebutuhan: {$i2}. Sertakan 8 kata kunci lokal, Judul Halaman (Title Tag), Meta Description (maks 155 karakter), dan tips optimasi Google Business Profile serta konversi tombol WhatsApp.",
            default => "Bantu saya untuk tugas berikut: {$i1} {$i2} {$i3}",
        };

        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], $toolType);

        if ($result['success'] && $toolType === 'visual_brief') {
            Content::query()->create([
                'project_id' => $project->id,
                'division_id' => $division->id,
                'ai_agent_id' => $agent->id,
                'user_id' => $request->user()->id,
                'title' => 'Visual Brief: '.($i1 ?: 'Menu Unggulan').' ('.($i2 ?: 'Poster').')',
                'platform' => in_array($i3, Content::PLATFORMS, true) ? $i3 : 'Instagram',
                'content_type' => 'Visual Brief',
                'pillar' => 'Menu & Produk',
                'tone' => 'profesional',
                'menu_name' => $i1,
                'body' => $result['content'],
                'status' => 'draft',
            ]);
        }

        if ($result['success'] && ($request->boolean('submit_approval') || in_array($toolType, ['broadcast_draft', 'coordinator_campaign'], true))) {
            $approvalType = match ($toolType) {
                'broadcast_draft' => 'broadcast_draft',
                'coordinator_campaign' => 'strategy',
                'ad_copy' => 'ad_campaign',
                default => 'other',
            };
            Approval::query()->create([
                'project_id' => $project->id,
                'division_id' => $division->id,
                'ai_agent_id' => $agent->id,
                'requested_by' => $request->user()->id,
                'type' => $approvalType,
                'title' => 'Persetujuan: '.ucwords(str_replace('_', ' ', $toolType)).($i1 ? ' — '.mb_strimwidth($i1, 0, 70, '...') : ''),
                'summary' => 'Dihasilkan oleh '.$agent->name.' dan membutuhkan persetujuan pemilik.',
                'payload_content' => $result['content'],
                'metadata' => $toolType === 'coordinator_campaign' ? ['spawn_coordination_tasks' => true] : null,
                'status' => 'pending',
            ]);
            $agent->update(['status' => 'waiting_approval']);
        }

        return back()
            ->with('division_tool_output', $result['content'])
            ->with('division_tool_type', $toolType)
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? $agent->name.' selesai memproses permintaan Anda!'
                : ($result['error'] ?? 'Gagal memproses permintaan AI.'));
    }

    public function storeAdCampaign(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'platform' => ['required', 'in:Meta Ads,TikTok Ads,Google Ads'],
            'target_location' => ['nullable', 'string', 'max:120'],
            'target_age' => ['nullable', 'string', 'max:40'],
            'target_interests' => ['nullable', 'string', 'max:200'],
            'ad_format' => ['nullable', 'string', 'max:60'],
            'headline' => ['nullable', 'string', 'max:200'],
            'budget' => ['required', 'numeric', 'min:0'],
            'spend' => ['required', 'numeric', 'min:0'],
            'impressions' => ['required', 'integer', 'min:0'],
            'clicks' => ['required', 'integer', 'min:0'],
            'messages' => ['required', 'integer', 'min:0'],
            'orders_count' => ['required', 'integer', 'min:0'],
            'revenue' => ['required', 'numeric', 'min:0'],
            'days_running' => ['required', 'integer', 'min:0', 'max:365'],
            'ab_variant' => ['nullable', 'string', 'max:40'],
        ]);

        AdCampaign::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'status' => 'active',
            'is_simulation' => false,
        ]));

        return back()->with('success', 'Data performa iklan berhasil disimpan dan metrik CTR/CPC/CPM/ROAS dihitung otomatis.');
    }

    public function importAdsCsv(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->with('error', 'File CSV iklan tidak dapat dibaca.');
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header);
        $count = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }
            $d = array_combine($header, $row);
            if (empty($d['name'])) {
                continue;
            }
            AdCampaign::query()->create([
                'project_id' => $project->id,
                'name' => $d['name'],
                'platform' => in_array($d['platform'] ?? '', ['Meta Ads', 'TikTok Ads', 'Google Ads'], true) ? $d['platform'] : 'Meta Ads',
                'budget' => max(0, (float) ($d['budget'] ?? 0)),
                'spend' => max(0, (float) ($d['spend'] ?? 0)),
                'impressions' => max(0, (int) ($d['impressions'] ?? 0)),
                'clicks' => max(0, (int) ($d['clicks'] ?? 0)),
                'messages' => max(0, (int) ($d['messages'] ?? 0)),
                'orders_count' => max(0, (int) ($d['orders_count'] ?? 0)),
                'revenue' => max(0, (float) ($d['revenue'] ?? 0)),
                'days_running' => max(0, (int) ($d['days_running'] ?? 7)),
                'status' => 'active',
                'is_simulation' => false,
            ]);
            $count++;
        }
        fclose($handle);

        return back()->with('success', "Berhasil mengimpor {$count} kampanye iklan dari CSV.");
    }

    public function storeWebsiteMetric(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'recorded_date' => ['required', 'date'],
            'visitors' => ['required', 'integer', 'min:0'],
            'traffic_source' => ['required', 'string', 'max:80'],
            'popular_page' => ['required', 'string', 'max:150'],
            'whatsapp_clicks' => ['required', 'integer', 'min:0'],
            'search_impressions' => ['nullable', 'integer', 'min:0'],
            'search_clicks' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        WebsiteMetric::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'search_impressions' => (int) ($validated['search_impressions'] ?? 0),
            'search_clicks' => (int) ($validated['search_clicks'] ?? 0),
            'is_simulation' => false,
        ]));

        return back()->with('success', 'Data trafik website & klik WhatsApp berhasil dicatat.');
    }

    public function updateWebsiteInfo(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'website_url' => ['nullable', 'string', 'max:255'],
            'google_maps_url' => ['nullable', 'string', 'max:255'],
            'seo_keywords_text' => ['nullable', 'string', 'max:1000'],
            'bio_links_label' => ['nullable', 'array'],
            'bio_links_url' => ['nullable', 'array'],
        ]);

        $keywords = collect(explode(',', (string) ($validated['seo_keywords_text'] ?? '')))
            ->map(fn ($k) => trim($k))
            ->filter()
            ->values()
            ->all();

        $bioLinks = [];
        $labels = $validated['bio_links_label'] ?? [];
        $urls = $validated['bio_links_url'] ?? [];
        foreach ($labels as $idx => $label) {
            if (trim((string) $label) !== '' && ! empty($urls[$idx])) {
                $bioLinks[] = [
                    'label' => trim((string) $label),
                    'url' => trim((string) $urls[$idx]),
                    'clicks' => 0,
                ];
            }
        }

        $profile = $project->businessProfile;
        if ($profile) {
            $profile->update([
                'website_url' => $validated['website_url'] ?? $profile->website_url,
                'google_maps_url' => $validated['google_maps_url'] ?? $profile->google_maps_url,
                'seo_keywords' => ! empty($keywords) ? $keywords : $profile->seo_keywords,
                'bio_links' => ! empty($bioLinks) ? $bioLinks : $profile->bio_links,
            ]);
        }

        return back()->with('success', 'Pengaturan website, kata kunci SEO lokal, dan Link Bio berhasil diperbarui.');
    }
}
