<?php

namespace App\Services\AI;

use App\Models\AiAgent;
use App\Models\AiRun;
use App\Models\Conversation;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Task;
use App\Models\User;
use App\Services\NotificationService;

class AIManagerService
{
    public function __construct(
        private GeminiService $geminiService,
        private ClaudeService $claudeService,
        private ProjectContextBuilder $contextBuilder,
        private NotificationService $notificationService
    ) {}

    /**
     * @return array{
     *     active_provider: string,
     *     gemini_model: string,
     *     claude_model: string,
     *     temperature: float,
     *     max_tokens: int,
     *     has_gemini_key: bool,
     *     has_claude_key: bool,
     *     masked_gemini_key: ?string,
     *     masked_claude_key: ?string
     * }
     */
    public function getConfiguration(): array
    {
        $geminiKey = $this->resolveApiKey('gemini');
        $claudeKey = $this->resolveApiKey('claude');

        return [
            'active_provider' => (string) Setting::getValue('ai', 'active_provider', config('services.ai.default_provider', 'gemini')),
            'gemini_model' => (string) Setting::getValue('ai', 'gemini_model', config('services.gemini.model', 'gemini-2.5-flash')),
            'claude_model' => (string) Setting::getValue('ai', 'claude_model', config('services.claude.model', 'claude-sonnet-4-20250514')),
            'temperature' => (float) Setting::getValue('ai', 'temperature', (string) config('services.ai.temperature', '0.7')),
            'max_tokens' => (int) Setting::getValue('ai', 'max_tokens', (string) config('services.ai.max_tokens', '2048')),
            'has_gemini_key' => $geminiKey !== '',
            'has_claude_key' => $claudeKey !== '',
            'masked_gemini_key' => Setting::maskSecret($geminiKey),
            'masked_claude_key' => Setting::maskSecret($claudeKey),
        ];
    }

    public function resolveApiKey(string $provider): string
    {
        if ($provider === 'claude') {
            $dbKey = Setting::getValue('ai', 'claude_api_key');

            return trim((string) ($dbKey ?: config('services.claude.api_key', '')));
        }

        $dbKey = Setting::getValue('ai', 'gemini_api_key');

        return trim((string) ($dbKey ?: config('services.gemini.api_key', '')));
    }

    /**
     * Execute an AI agent request with project context, logging, status lifecycle, and graceful simulation fallback.
     *
     * @param  list<array{role: string, content: string}>  $history
     * @return array{
     *     success: bool,
     *     content: string,
     *     provider: string,
     *     model: string,
     *     is_simulation: bool,
     *     ai_run: AiRun,
     *     error: ?string
     * }
     */
    public function runAgent(
        Project $project,
        AiAgent $agent,
        User $user,
        string $userPrompt,
        array $history = [],
        string $actionType = 'chat',
        ?Conversation $conversation = null,
        ?Task $task = null
    ): array {
        $started = microtime(true);
        $config = $this->getConfiguration();
        $providerName = $config['active_provider'] === 'claude' ? 'claude' : 'gemini';
        $apiKey = $this->resolveApiKey($providerName);
        $model = $providerName === 'claude' ? $config['claude_model'] : $config['gemini_model'];

        $previousStatus = $agent->status;
        $agent->update([
            'status' => 'working',
            'current_activity' => 'Sedang mengerjakan: '.mb_strimwidth($userPrompt, 0, 90, '...'),
            'last_active_at' => now(),
        ]);

        $projectContext = $this->contextBuilder->build($project, $task);
        $fullSystemInstruction = $agent->system_instruction
            ."\n\nATURAN KEAMANAN & KEJUJURAN DATA:\n"
            ."- Jangan pernah mengarang omzet, jumlah followers, pesanan, performa iklan, atau angka analitik di luar konteks di bawah.\n"
            ."- Jika data belum tersedia, katakan jujur bahwa data belum dimasukkan ke sistem.\n"
            ."- Jangan pernah mengklaim sudah mempublikasikan konten, mengirim broadcast WA, atau mengubah anggaran secara otomatis; selalu arahkan untuk persetujuan pengguna di Approval Center.\n\n"
            .$projectContext;

        $messages = $history;
        $messages[] = ['role' => 'user', 'content' => $userPrompt];

        $isSimulation = false;
        if ($apiKey === '') {
            $isSimulation = true;
            $result = [
                'success' => true,
                'content' => $this->buildSimulationResponse($project, $agent, $userPrompt, $actionType, $task),
                'provider' => 'simulation',
                'model' => 'simulasi-konteks-lokal',
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => null,
            ];
        } else {
            $provider = $providerName === 'claude' ? $this->claudeService : $this->geminiService;
            $result = $provider->generate($fullSystemInstruction, $messages, [
                'api_key' => $apiKey,
                'model' => $model,
                'temperature' => $config['temperature'],
                'max_tokens' => $config['max_tokens'],
            ]);
        }

        $durationMs = (int) round((microtime(true) - $started) * 1000);

        $aiRun = AiRun::query()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'ai_agent_id' => $agent->id,
            'conversation_id' => $conversation?->id,
            'task_id' => $task?->id,
            'provider' => $result['provider'],
            'model' => $result['model'],
            'action_type' => $actionType,
            'prompt_summary' => mb_strimwidth($userPrompt, 0, 220, '...'),
            'response_text' => $result['success'] ? $result['content'] : null,
            'status' => $result['success'] ? 'completed' : 'failed',
            'error_message' => $result['error'],
            'prompt_tokens' => $result['prompt_tokens'],
            'completion_tokens' => $result['completion_tokens'],
            'duration_ms' => $durationMs,
        ]);

        $newStatus = $result['success']
            ? ($previousStatus === 'waiting_approval' ? 'waiting_approval' : 'available')
            : 'available';

        $agent->update([
            'status' => $newStatus,
            'current_activity' => $result['success']
                ? 'Baru saja menyelesaikan: '.mb_strimwidth($userPrompt, 0, 80, '...')
                : 'Menunggu koneksi AI stabil kembali',
            'last_active_at' => now(),
        ]);

        if ($result['success']) {
            $this->notificationService->notifyUser(
                $user,
                $project,
                'ai_completed',
                $agent->name.' Selesai Mengerjakan Tugas',
                'Hasil pekerjaan untuk "'.mb_strimwidth($userPrompt, 0, 90, '...').'" sudah siap diperiksa.',
                $conversation ? route('chat.show', $conversation) : route('agents.chat', $agent->slug)
            );
        }

        return [
            'success' => $result['success'],
            'content' => $result['success']
                ? $result['content']
                : ('Maaf, '.$agent->name.' belum berhasil menghubungi layanan AI saat ini. '.($result['error'] ?? '')),
            'provider' => $result['provider'],
            'model' => $result['model'],
            'is_simulation' => $isSimulation,
            'ai_run' => $aiRun,
            'error' => $result['error'],
        ];
    }

    /**
     * @return array{success: bool, message: string, model: string, latency_ms: int}
     */
    public function testProviderConnection(string $provider, ?string $apiKeyOverride = null, ?string $modelOverride = null): array
    {
        $config = $this->getConfiguration();
        $apiKey = $apiKeyOverride !== null && trim($apiKeyOverride) !== ''
            ? trim($apiKeyOverride)
            : $this->resolveApiKey($provider);

        $model = $modelOverride !== null && trim($modelOverride) !== ''
            ? trim($modelOverride)
            : ($provider === 'claude' ? $config['claude_model'] : $config['gemini_model']);

        if ($provider === 'claude') {
            return $this->claudeService->testConnection([
                'api_key' => $apiKey,
                'model' => $model,
            ]);
        }

        return $this->geminiService->testConnection([
            'api_key' => $apiKey,
            'model' => $model,
        ]);
    }

    /**
     * Transparent, grounded Indonesian response when no live API key has been configured yet.
     * Strictly uses real MySQL project data and never invents missing analytics numbers.
     */
    private function buildSimulationResponse(
        Project $project,
        AiAgent $agent,
        string $userPrompt,
        string $actionType,
        ?Task $task
    ): string {
        $project->loadMissing(['businessProfile', 'businessMenus', 'marketingTargets', 'weeklyKpis']);
        $profile = $project->businessProfile;
        $businessName = $profile?->business_name ?: $project->name;
        $bestseller = $project->businessMenus->firstWhere('is_bestseller', true) ?? $project->businessMenus->first();
        $menuName = $bestseller?->name ?? 'Menu Andalan '.$businessName;
        $menuPrice = $bestseller ? 'Rp'.number_format((float) $bestseller->price, 0, ',', '.') : '(harga belum diisi di profil usaha)';
        $wa = $profile?->whatsapp_number ?: '(nomor WhatsApp belum diisi)';
        $address = $profile?->address ?: '(alamat warung belum diisi)';

        $banner = "> **Mode Simulasi Lokal Aktif** — API Key Google Gemini atau Anthropic Claude belum diisi di *Pengaturan AI*. Berikut draf terstruktur berdasarkan data aktual proyek **{$businessName}**.\n\n";

        if ($task) {
            return $banner
                ."Halo! Saya **{$agent->name}** siap membantu menyelesaikan tugas **{$task->code}: {$task->title}** (Minggu ke-{$task->target_week}).\n\n"
                ."### 1. Rencana Eksekusi Praktis untuk {$businessName}\n"
                .'- **Tujuan Tugas:** '.($task->description ?: $task->title)."\n"
                .'- **Target Output:** '.($task->expected_output ?: 'Dokumen/materi siap pakai')."\n\n"
                ."### 2. Draf Hasil Awal\n"
                ."- Gunakan identitas usaha **{$businessName}** dengan fokus menu unggulan **{$menuName}** ({$menuPrice}).\n"
                ."- Cantumkan jalur pemesanan cepat melalui WhatsApp **{$wa}** dan alamat **{$address}**.\n"
                ."- Pastikan materi sudah melalui pemeriksaan singkat pemilik sebelum dipublikasikan.\n\n"
                ."### 3. Langkah Tindak Lanjut\n"
                .'Silakan klik **Simpan ke Tugas** atau **Ajukan ke Approval Center**. Sesuai aturan, status tugas **tidak otomatis berubah menjadi Selesai** — ubah status secara manual setelah Anda menyetujui hasilnya.';
        }

        return match ($agent->slug) {
            'content-planner' => $banner
                ."Siap! Berikut rancangan konten dari **Content Planner** untuk **{$businessName}** berdasarkan permintaan Anda (*\"{$userPrompt}\"*):\n\n"
                ."### Draf Caption (Formula Hook – Cerita – Penawaran – CTA – Hashtag)\n"
                ."- **Hook:** Lagi cari makan enak, hangat, dan bikin kenyang tanpa bikin dompet tipis hari ini?\n"
                ."- **Cerita / Manfaat:** Di **{$businessName}**, **{$menuName}** selalu kami sajikan hangat dengan bumbu khas rumahan dan porsi pas untuk menemani aktivitasmu.\n"
                ."- **Penawaran:** Nikmati **{$menuName}** dengan harga bersahabat **{$menuPrice}**! Tersedia juga promo jam sepi sesuai jadwal warung.\n"
                ."- **Call to Action (CTA):** Langsung pesan cepat via WhatsApp **{$wa}** atau mampir ke **{$address}** sekarang!\n"
                .'- **Hashtag:** #'.preg_replace('/[^A-Za-z0-9]/', '', $businessName)." #KulinerLokal #MakanEnakHemat #WarungMakan #RekomendasiKuliner\n\n"
                .'*Catatan: Periksa kembali detail harga & promo sebelum dipublikasikan. Anda dapat langsung menyimpan hasil ini ke Content Studio atau mengajukan ke Approval Center.*',

            'creative-designer' => $banner
                ."Halo! Ini **Visual Brief** dari **Creative Designer** untuk **{$businessName}**:\n\n"
                ."### 1. Konsep & Angle Foto ({$menuName})\n"
                ."- **Angle Utama:** 45 derajat (memperlihatkan tekstur lauk, sambal, dan porsi nasi sekaligus) + 1 foto *flat-lay* dari atas untuk variasi katalog.\n"
                ."- **Pencahayaan:** Dekatkan piring ke jendela dengan cahaya matahari pagi/siang (hindari lampu flash HP langsung agar warna makanan tetap segar).\n"
                ."- **Komposisi & Properti:** Gunakan alas meja kayu/polos gelap, tambahkan es teh berkabut di sudut belakang agar tampak makin menggugah selera.\n\n"
                ."### 2. Arahan Teks Poster / Story\n"
                ."- **Headline Besar (atas):** {$menuName} — {$menuPrice}\n"
                ."- **Subteks:** Hangat, Nikmat, Siap Antar Cepat!\n"
                ."- **Tombol Bawah:** Pesan via WhatsApp {$wa}\n\n"
                .'*Simpan hasil foto ke menu **Media Assets** agar mudah digunakan Content Planner & Ads Specialist.*',

            'community-manager' => $banner
                ."Halo! Berikut draf komunikasi ramah dari **Community Manager** untuk **{$businessName}**:\n\n"
                ."### Rekomendasi Balasan Pelanggan\n"
                ."> Halo Kak! Terima kasih sudah menghubungi **{$businessName}** 😊\n"
                ."> Untuk menu favorit kami saat ini ada **{$menuName}** ({$menuPrice}). Kami buka di jam ".($profile?->operating_hours ?: 'jam operasional warung')." berlokasi di {$address}.\n"
                ."> Kakak mau pesan berapa porsi, dan apakah mau makan di tempat atau diantar? Boleh langsung balas pesan ini ya, siap kami bantu proses cepat!\n\n"
                ."### Prinsip Penanganan Komplain (Jika Terkait Keluhan)\n"
                ."1. **Minta Maaf Tulus:** Sampaikan permohonan maaf tanpa menyalahkan pelanggan.\n"
                ."2. **Solusi Konkret:** Tawarkan penggantian porsi/voucher potongan pada pesanan berikutnya.\n"
                ."3. **Tindak Lanjut:** Hubungi kembali untuk memastikan pelanggan puas.\n\n"
                .'*Catatan Keamanan: Untuk broadcast WhatsApp ke banyak pelanggan, pesan ini bersifat rancangan dan wajib disetujui terlebih dahulu di Approval Center.*',

            'ads-specialist' => $this->buildAdsSimulation($banner, $project, $businessName, $menuName, $menuPrice),

            'partnership-officer' => $banner
                ."Halo! Ini rancangan promosi & kolaborasi dari **Partnership Officer** untuk **{$businessName}**:\n\n"
                ."### 1. Konsep Promosi Aman Margin\n"
                ."- **Happy Hour Jam Sepi (14.00–16.00):** Diskon 15% untuk makan di tempat/WA agar dapur tetap produktif di jam lengang.\n"
                ."- **Gratis Es Teh via Story:** Pelanggan upload foto **{$menuName}** ke IG/TikTok Story & tag akun warung → gratis 1 Es Teh Manis.\n"
                ."- **Paket Hemat Mahasiswa / Kantor:** Bundling menu utama + minuman dengan margin tetap terjaga.\n\n"
                ."### 2. Contoh Pesan Penawaran Kolaborasi Food Blogger\n"
                ."> Halo Kak! Kami dari **{$businessName}** ({$address}). Kami sangat suka konten kuliner Kakak yang jujur dan menggugah selera. Kami ingin mengundang Kakak mencicipi menu andalan kami (**{$menuName}**) untuk potensi kolaborasi review lokal. Jika berkenan, boleh kami kirim detail penawarannya?\n\n"
                .'*Semua promo, potongan harga, dan biaya kolaborasi wajib diajukan ke **Approval Center** untuk disetujui pemilik sebelum dijalankan.*',

            'web-admin' => $banner
                ."Halo! Ini rekomendasi optimasi kehadiran digital dari **Web Admin** untuk **{$businessName}**:\n\n"
                ."### 1. Rekomendasi Kata Kunci SEO Lokal\n"
                .'- *warung makan enak dekat sini*, *'.strtolower($menuName)." enak*, *makan siang hemat*, *pesan antar nasi kotak lokal*.\n\n"
                ."### 2. Saran Meta Title & Description\n"
                ."- **Title Tag:** {$businessName} — {$menuName} ({$menuPrice}) | Pesan Cepat via WhatsApp\n"
                ."- **Meta Description:** Nikmati masakan rumahan hangat dan {$menuName} di {$businessName}, {$address}. Pesan mudah via WhatsApp {$wa} atau GoFood/GrabFood.\n\n"
                ."### 3. Optimasi Link Bio & Konversi\n"
                ."- Letakkan tombol **Pesan via WhatsApp** di urutan paling atas Link Bio, diikuti Daftar Menu & Harga, lalu Google Maps dan GoFood/GrabFood.\n"
                .'- Perbarui foto menu dan jam operasional Google Business Profile minimal 1 kali seminggu.',

            default => $this->buildStrategistSimulation($banner, $project, $businessName, $userPrompt),
        };
    }

    private function buildStrategistSimulation(string $banner, Project $project, string $businessName, string $userPrompt): string
    {
        $tasks = Task::query()->where('project_id', $project->id)->get();
        $total = $tasks->count();
        $done = $tasks->where('status', 'selesai')->count();
        $progress = $tasks->where('status', 'proses')->count();
        $blocked = $tasks->where('status', 'terkendala')->count();
        $pct = $total > 0 ? round(($done / $total) * 100, 1) : 0;

        $missingBaselines = $project->marketingTargets->filter(fn ($t) => ! $t->hasBaseline())->pluck('metric_label')->implode(', ');

        $coordinationBlock = '';
        if (str_contains(strtolower($userPrompt), 'kampanye') || str_contains(strtolower($userPrompt), 'menu baru') || str_contains(strtolower($userPrompt), 'promosi')) {
            $coordinationBlock = "\n### Koordinasi Lintas Divisi (Delegasi Strategist)\n"
                ."- **Content Planner (Divisi 2):** Menyusun 3 caption promosi + naskah video pendek 30 detik.\n"
                ."- **Creative Designer (Divisi 3):** Menyiapkan Visual Brief foto menu & desain poster Feed/Story.\n"
                ."- **Community Manager (Divisi 4):** Menyiapkan template balasan WA & respons komentar.\n"
                ."- **Partnership Officer (Divisi 6):** Merancang skema promo pembuka & menghubungi 3 food blogger lokal.\n";
        }

        return $banner
            ."Halo! Saya **Strategist (Project Lead)** untuk **{$businessName}**. Berikut evaluasi berdasarkan data aktual di database:\n\n"
            ."### Ringkasan Kondisi Proyek\n"
            ."- **Progres 93 Tugas:** {$done} Selesai ({$pct}%), {$progress} Dalam Proses, {$blocked} Terkendala.\n"
            .'- **Status Data Baseline:** '.($missingBaselines !== '' ? "Indikator berikut masih *Menunggu Data Baseline*: **{$missingBaselines}** (harus diisi agar progres akurat)." : 'Seluruh indikator baseline sudah terisi.')."\n\n"
            ."### Rekomendasi 3 Prioritas Utama\n"
            ."1. Selesaikan terlebih dahulu tugas berstatus **Terkendala** ({$blocked} tugas) agar tidak menghambat jadwal 12 minggu.\n"
            ."2. Tinjau seluruh usulan yang menunggu di **Approval Center** sebelum konten, promo, atau budget dijalankan.\n"
            ."3. Pastikan data KPI mingguan diisi rutin setiap hari Jumat di menu **KPI Tracker** agar Ads Specialist bisa mengevaluasi ROAS dengan tepat.\n"
            .$coordinationBlock
            ."\n*Catatan: Untuk respons AI penuh menggunakan kecerdasan buatan live, masukkan API Key Google Gemini atau Anthropic Claude di halaman Pengaturan AI.*";
    }

    private function buildAdsSimulation(string $banner, Project $project, string $businessName, string $menuName, string $menuPrice): string
    {
        $filledKpis = $project->weeklyKpis->filter(fn ($k) => (float) $k->ad_spend > 0 || $k->social_orders > 0);
        $latest = $filledKpis->last();

        if (! $latest) {
            return $banner
                ."Halo! Saya **Ads Specialist** untuk **{$businessName}**.\n\n"
                ."**Catatan Kejujuran Data:** Saat ini belum ada data biaya iklan atau KPI mingguan yang dimasukkan di sistem, sehingga saya tidak mengarang angka CTR, CPC, atau ROAS.\n\n"
                ."### Rekomendasi Setup Iklan Awal (Dapat Anda Sesuaikan)\n"
                ."- **Platform:** Meta Ads (Tujuan: Pesan WhatsApp).\n"
                ."- **Target Audiens Awal:** Radius **3–5 km** dari lokasi warung, usia **17–45 tahun**, minat **Kuliner & Makanan Pedas**.\n"
                ."- **Variasi Ad Copy:** *Headline:* \"{$menuName} Cuma {$menuPrice}!\" | *CTA:* Pesan via WhatsApp.\n"
                ."- **Rencana A/B Testing:** Bandingkan 1 foto close-up menu vs 1 video pendek 15 detik proses masak.\n\n"
                .'Silakan input data performa iklan di **KPI Tracker** atau impor CSV di halaman Divisi Ads & Analytics agar saya dapat menghitung ROAS aktual (acuan minimal **3x**).';
        }

        $roasNote = $latest->roas >= 3
            ? "ROAS Minggu ke-{$latest->week_number} berada di **{$latest->roas}x** (memenuhi acuan sehat minimal 3x)."
            : ($latest->hasLowRoasWarning()
                ? "PERINGATAN: ROAS Minggu ke-{$latest->week_number} berada di **{$latest->roas}x** (< 2x). Segera evaluasi materi kreatif atau persempit radius audiens!"
                : "ROAS Minggu ke-{$latest->week_number} berada di **{$latest->roas}x** (mendekati target ideal 3x).");

        return $banner
            ."Halo! Saya **Ads Specialist** untuk **{$businessName}**. Berikut analisis berdasarkan data aktual **Minggu ke-{$latest->week_number}**:\n\n"
            .'- **Biaya Iklan:** Rp'.number_format((float) $latest->ad_spend, 0, ',', '.')."\n"
            .'- **Omzet dari Iklan:** Rp'.number_format((float) $latest->ad_revenue, 0, ',', '.')."\n"
            ."- **ROAS Aktual:** **{$latest->roas}x** — {$roasNote}\n"
            .'- **Biaya per Pesanan Iklan:** Rp'.number_format($latest->cost_per_order, 0, ',', '.')."\n"
            ."- **Konversi Klik WA ke Pesanan:** {$latest->click_to_order_rate}%\n\n"
            ."### Rekomendasi A/B Testing & Optimasi Minggu Depan\n"
            ."1. Uji **Video 15 detik memasak** melawan **Foto close-up {$menuName}** pada audiens radius 3–5 km (usia 17–45 tahun).\n"
            ."2. Fokuskan anggaran pada materi dengan Biaya per Pesan terendah dan ROAS >= 3x.\n"
            .'3. Setiap usulan perubahan/penambahan anggaran iklan wajib disetujui pemilik melalui **Approval Center**.';
    }
}
