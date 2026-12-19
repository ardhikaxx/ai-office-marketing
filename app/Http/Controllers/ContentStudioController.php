<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\BusinessMenu;
use App\Models\Content;
use App\Models\ContentCalendar;
use App\Models\Division;
use App\Models\MediaAsset;
use App\Models\Project;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentStudioController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $query = Content::query()->where('project_id', $project->id)->with('aiAgent:id,name');
        if ($platform = $request->string('platform')->toString()) {
            $query->where('platform', $platform);
        }
        if ($pillar = $request->string('pillar')->toString()) {
            $query->where('pillar', $pillar);
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $contents = $query->latest()->paginate(12)->withQueryString();
        $menus = BusinessMenu::query()->where('project_id', $project->id)->get();
        $pillarCounts = Content::query()->where('project_id', $project->id)
            ->selectRaw('pillar, COUNT(*) as total')
            ->groupBy('pillar')
            ->pluck('total', 'pillar');

        return view('content.studio', compact('contents', 'menus', 'pillarCounts', 'project'));
    }

    public function generate(Request $request, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'platform' => ['required', 'in:Instagram,TikTok,Facebook,Website,WhatsApp'],
            'content_type' => ['required', 'string', 'max:50'],
            'pillar' => ['required', 'string', 'max:60'],
            'tone' => ['required', 'in:santai,akrab,humoris,profesional,lokal'],
            'menu_name' => ['required', 'string', 'max:150'],
            'price_info' => ['nullable', 'string', 'max:80'],
            'promo_info' => ['nullable', 'string', 'max:200'],
            'target_audience' => ['nullable', 'string', 'max:150'],
            'goal' => ['nullable', 'string', 'max:150'],
            'extra_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $agent = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('slug', 'content-planner')
            ->firstOrFail();

        $prompt = sprintf(
            "Buatkan materi %s untuk platform %s dengan Content Pillar \"%s\".\nMenu: %s (Harga: %s).\nJenis Promosi: %s.\nTarget Audiens: %s.\nTujuan Konten: %s.\nGaya Bahasa: %s.\nCatatan tambahan: %s.\n\nGunakan formula WAJIB: Hook (3 detik pertama/kalimat pembuka kuat), Cerita atau Manfaat, Penawaran, Call to Action (CTA), dan Hashtag relevan.",
            $validated['content_type'],
            $validated['platform'],
            $validated['pillar'],
            $validated['menu_name'],
            ($validated['price_info'] ?? null) ?: 'sesuai daftar menu proyek',
            ($validated['promo_info'] ?? null) ?: 'harga normal menarik',
            ($validated['target_audience'] ?? null) ?: 'pelanggan lokal sekitar warung',
            ($validated['goal'] ?? null) ?: 'meningkatkan klik pesan WhatsApp & kunjungan',
            Content::TONES[$validated['tone']] ?? $validated['tone'],
            ($validated['extra_notes'] ?? null) ?: '-'
        );

        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], 'content_studio_generate');

        if ($result['success']) {
            Content::query()->create([
                'project_id' => $project->id,
                'division_id' => $agent->division_id,
                'ai_agent_id' => $agent->id,
                'user_id' => $request->user()->id,
                'title' => $validated['content_type'].' '.$validated['platform'].': '.$validated['menu_name'],
                'platform' => $validated['platform'],
                'content_type' => $validated['content_type'],
                'pillar' => $validated['pillar'],
                'tone' => $validated['tone'],
                'menu_name' => $validated['menu_name'],
                'promo_info' => $validated['promo_info'] ?? null,
                'target_audience' => $validated['target_audience'] ?? null,
                'body' => $result['content'],
                'status' => 'draft',
            ]);
        }

        return back()
            ->with('generated_content', $result['content'])
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? 'Konten berhasil dibuat oleh Content Planner dan disimpan sebagai Draft!'
                : ($result['error'] ?? 'Gagal membuat konten.'));
    }

    public function generateIdeas(Request $request, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $pillar = $request->string('pillar')->toString() ?: 'Semua 5 Content Pillar';
        $agent = AiAgent::query()->where('project_id', $project->id)->where('slug', 'content-planner')->firstOrFail();

        $prompt = "Berikan 10 ide konten kreatif yang siap dipraktikkan oleh pemilik warung makan untuk kategori: {$pillar}. Ikuti proporsi 5 Content Pillar (Menu & Produk 30%, Behind the Scenes 20%, Promo & Penawaran 20%, Testimoni & UGC 15%, Edukasi & Hiburan 15%). Sertakan platform terbaik dan Hook 3 detik pertama untuk tiap ide.";
        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], 'idea_generator');

        return back()
            ->with('generated_ideas', $result['content'])
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? '10 ide konten 5 Pilar siap digunakan!'
                : ($result['error'] ?? 'Gagal membuat ide konten.'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'platform' => ['required', 'in:Instagram,TikTok,Facebook,Website,WhatsApp'],
            'content_type' => ['required', 'string', 'max:50'],
            'pillar' => ['required', 'string', 'max:60'],
            'tone' => ['required', 'in:santai,akrab,humoris,profesional,lokal'],
            'hook' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:15000'],
            'cta' => ['nullable', 'string', 'max:500'],
            'hashtags' => ['nullable', 'string', 'max:500'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $contentDiv = Division::query()->where('project_id', $project->id)->where('code', 'DIV-2')->first();

        Content::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'division_id' => $contentDiv?->id,
            'user_id' => $request->user()->id,
            'status' => 'draft',
        ]));

        return back()->with('success', 'Konten manual berhasil disimpan sebagai Draft.');
    }

    public function update(Request $request, Content $content): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($content->project_id === $project->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'platform' => ['required', 'in:Instagram,TikTok,Facebook,Website,WhatsApp'],
            'pillar' => ['required', 'string', 'max:60'],
            'status' => ['required', 'in:draft,review,approved,published'],
            'body' => ['required', 'string', 'max:15000'],
            'hashtags' => ['nullable', 'string', 'max:500'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $content->update([
            'title' => $validated['title'],
            'platform' => $validated['platform'],
            'pillar' => $validated['pillar'],
            'status' => $validated['status'],
            'body' => $validated['body'],
            'hashtags' => $validated['hashtags'] ?? null,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'published_at' => $validated['status'] === 'published' ? ($content->published_at ?? now()) : null,
        ]);

        return back()->with('success', 'Konten berhasil diperbarui.');
    }

    public function duplicate(Request $request, Content $content): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($content->project_id === $project->id, 403);

        $copy = $content->replicate(['published_at']);
        $copy->title = $content->title.' (Salinan)';
        $copy->status = 'draft';
        $copy->save();

        return back()->with('success', 'Konten berhasil diduplikasi sebagai Draft.');
    }

    public function submitApproval(Request $request, Content $content): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($content->project_id === $project->id, 403);

        $content->update(['status' => 'review']);

        Approval::query()->create([
            'project_id' => $project->id,
            'division_id' => $content->division_id,
            'ai_agent_id' => $content->ai_agent_id,
            'requested_by' => $request->user()->id,
            'type' => 'content',
            'title' => 'Persetujuan Konten: '.$content->title,
            'summary' => $content->platform.' • '.$content->content_type.' • Pilar '.$content->pillar,
            'payload_content' => trim(($content->hook ? "Hook: {$content->hook}\n\n" : '').$content->body.($content->cta ? "\n\nCTA: {$content->cta}" : '').($content->hashtags ? "\n\n{$content->hashtags}" : '')),
            'metadata' => ['content_id' => $content->id],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Konten diajukan ke Approval Center untuk persetujuan sebelum publikasi.');
    }

    public function destroy(Request $request, Content $content): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($content->project_id === $project->id, 403);

        $content->delete();

        return back()->with('success', 'Konten dihapus.');
    }

    public function calendarIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $calendars = ContentCalendar::query()
            ->where('project_id', $project->id)
            ->with('content:id,title,status')
            ->orderBy('planned_date')
            ->orderBy('planned_time')
            ->get();

        $savedContents = Content::query()->where('project_id', $project->id)->latest()->limit(30)->get();

        return view('content.calendar', compact('calendars', 'savedContents', 'project'));
    }

    public function storeCalendar(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'planned_date' => ['required', 'date'],
            'planned_time' => ['nullable', 'string', 'max:20'],
            'platform' => ['required', 'in:Instagram,TikTok,Facebook,Website,WhatsApp'],
            'content_type' => ['required', 'string', 'max:50'],
            'pillar' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:200'],
            'brief' => ['nullable', 'string', 'max:1000'],
            'content_id' => ['nullable', 'integer', 'exists:contents,id'],
        ]);

        $div = Division::query()->where('project_id', $project->id)->where('code', 'DIV-2')->first();

        ContentCalendar::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'division_id' => $div?->id,
            'status' => 'planned',
        ]));

        return back()->with('success', 'Jadwal konten berhasil ditambahkan ke Content Calendar.');
    }

    public function updateCalendar(Request $request, ContentCalendar $calendar): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($calendar->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:planned,in_progress,ready,published'],
        ]);

        $calendar->update($validated);

        return back()->with('success', 'Status jadwal konten diperbarui.');
    }

    public function destroyCalendar(Request $request, ContentCalendar $calendar): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($calendar->project_id === $project->id, 403);

        $calendar->delete();

        return back()->with('success', 'Item jadwal konten dihapus.');
    }

    public function mediaIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $query = MediaAsset::query()->where('project_id', $project->id)->with(['division:id,short_name,color_hex', 'uploader:id,name']);
        if ($category = $request->string('category')->toString()) {
            $query->where('category', $category);
        }
        if ($divisionId = $request->integer('division_id')) {
            $query->where('division_id', $divisionId);
        }

        $assets = $query->latest()->paginate(16)->withQueryString();
        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();

        return view('content.media', compact('assets', 'divisions', 'project'));
    }

    public function storeMedia(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'in:Foto Menu,Video,Poster,Banner,Story,UGC,Lainnya'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'notes' => ['nullable', 'string', 'max:500'],
            'asset_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,pdf', 'max:10240'],
        ], [
            'asset_file.max' => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $file = $request->file('asset_file');
        $path = $file->store('media-assets/'.$project->id, 'public');

        MediaAsset::query()->create([
            'project_id' => $project->id,
            'division_id' => $validated['division_id'] ?? null,
            'uploaded_by' => $request->user()->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize() ?: 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Aset visual berhasil diunggah ke galeri Media Assets.');
    }

    public function destroyMedia(Request $request, MediaAsset $asset): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($asset->project_id === $project->id, 403);

        Storage::disk('public')->delete($asset->file_path);
        $asset->delete();

        return back()->with('success', 'Aset visual dihapus dari galeri.');
    }
}
