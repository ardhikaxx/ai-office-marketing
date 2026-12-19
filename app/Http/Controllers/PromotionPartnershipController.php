<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\BusinessMenu;
use App\Models\CustomerRecord;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Promotion;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionPartnershipController extends Controller
{
    public function promotionsIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $promotions = Promotion::query()->where('project_id', $project->id)->latest()->get();
        $menus = BusinessMenu::query()->where('project_id', $project->id)->get();
        $loyaltyCustomers = CustomerRecord::query()
            ->where('project_id', $project->id)
            ->orderByDesc('loyalty_stamps')
            ->get();

        return view('promotions.index', compact('promotions', 'menus', 'loyaltyCustomers', 'project'));
    }

    public function storePromotion(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'promo_type' => ['required', 'string', 'max:60'],
            'menu_target' => ['nullable', 'string', 'max:180'],
            'normal_price' => ['nullable', 'numeric', 'min:0'],
            'promo_price' => ['nullable', 'numeric', 'min:0'],
            'margin_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'target_segment' => ['nullable', 'string', 'max:150'],
            'channel' => ['nullable', 'string', 'max:100'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'mechanism' => ['nullable', 'string', 'max:1500'],
            'submit_approval' => ['nullable', 'boolean'],
        ]);

        $discountPct = null;
        if (! empty($validated['normal_price']) && $validated['normal_price'] > 0 && isset($validated['promo_price'])) {
            $discountPct = round((((float) $validated['normal_price'] - (float) $validated['promo_price']) / (float) $validated['normal_price']) * 100, 1);
        }

        $promo = Promotion::query()->create([
            'project_id' => $project->id,
            'title' => $validated['title'],
            'promo_type' => $validated['promo_type'],
            'menu_target' => $validated['menu_target'] ?? null,
            'normal_price' => $validated['normal_price'] ?? null,
            'promo_price' => $validated['promo_price'] ?? null,
            'discount_percent' => $discountPct,
            'margin_percent' => $validated['margin_percent'] ?? null,
            'target_segment' => $validated['target_segment'] ?? 'Pelanggan sekitar',
            'channel' => $validated['channel'] ?? 'Dine-in & WhatsApp',
            'quota' => $validated['quota'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'mechanism' => $validated['mechanism'] ?? null,
            'status' => $request->boolean('submit_approval') ? 'pending_approval' : 'draft',
            'is_simulation' => false,
        ]);

        if ($request->boolean('submit_approval')) {
            $agent = AiAgent::query()->where('project_id', $project->id)->where('slug', 'partnership-officer')->first();
            Approval::query()->create([
                'project_id' => $project->id,
                'division_id' => $agent?->division_id,
                'ai_agent_id' => $agent?->id,
                'requested_by' => $request->user()->id,
                'type' => 'promotion',
                'title' => 'Persetujuan Promo: '.$promo->title,
                'summary' => $promo->promo_type.' • '.$promo->menu_target,
                'payload_content' => "Promo: {$promo->title}\nMenu: {$promo->menu_target}\nHarga Normal: Rp".number_format((float) $promo->normal_price, 0, ',', '.').' → Promo: Rp'.number_format((float) $promo->promo_price, 0, ',', '.')."\nMekanisme: {$promo->mechanism}",
                'metadata' => ['promotion_id' => $promo->id, 'spawn_coordination_tasks' => true],
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Program promosi berhasil disimpan.');
    }

    public function updatePromotion(Request $request, Promotion $promotion): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($promotion->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:draft,pending_approval,active,ended'],
            'actual_redemptions' => ['nullable', 'integer', 'min:0'],
        ]);

        $promotion->update([
            'status' => $validated['status'],
            'actual_redemptions' => $validated['actual_redemptions'] ?? $promotion->actual_redemptions,
        ]);

        return back()->with('success', 'Status promosi diperbarui.');
    }

    public function destroyPromotion(Request $request, Promotion $promotion): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($promotion->project_id === $project->id, 403);

        $promotion->delete();

        return back()->with('success', 'Promosi dihapus.');
    }

    public function generatePromotion(Request $request, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'menu_name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'margin' => ['required', 'numeric', 'min:0', 'max:100'],
            'target_customer' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:100'],
        ]);

        $agent = AiAgent::query()->where('project_id', $project->id)->where('slug', 'partnership-officer')->firstOrFail();
        $prompt = sprintf(
            'Buatkan konsep promosi menguntungkan untuk menu "%s" (harga normal Rp%s, estimasi margin %s%%). Target pelanggan: %s. Periode promosi: %s. Sertakan mekanisme promo, harga promo aman margin, syarat singkat, dan proyeksi skenario promosi untuk Dine-in/WA/GoFood/GrabFood/ShopeeFood.',
            $validated['menu_name'],
            number_format((float) $validated['price'], 0, ',', '.'),
            $validated['margin'],
            $validated['target_customer'],
            $validated['period']
        );

        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], 'promotion_generator');

        return back()
            ->with('generated_promo', $result['content'])
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? 'Konsep promosi selesai dirancang oleh Partnership Officer!'
                : ($result['error'] ?? 'Gagal merancang promosi.'));
    }

    public function partnershipsIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $partners = Partner::query()->where('project_id', $project->id)->latest()->get();
        $totalCollabCost = (float) $partners->sum('collaboration_cost');
        $totalEstRevenue = (float) $partners->sum('estimated_revenue');

        return view('partnerships.index', compact('partners', 'totalCollabCost', 'totalEstRevenue', 'project'));
    }

    public function storePartner(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:Food Blogger,Micro-Influencer,Komunitas Kuliner,Kampus,Kantor,Lainnya'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'social_handle' => ['nullable', 'string', 'max:120'],
            'followers_count' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:prospek,dihubungi,negosiasi,aktif,selesai,ditolak'],
            'offer_details' => ['nullable', 'string', 'max:1500'],
            'collaboration_cost' => ['nullable', 'numeric', 'min:0'],
            'estimated_revenue' => ['nullable', 'numeric', 'min:0'],
            'result_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Partner::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'collaboration_cost' => (float) ($validated['collaboration_cost'] ?? 0),
            'is_simulation' => false,
        ]));

        return back()->with('success', 'Data calon mitra / kolaborasi berhasil ditambahkan.');
    }

    public function updatePartner(Request $request, Partner $partner): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($partner->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:prospek,dihubungi,negosiasi,aktif,selesai,ditolak'],
            'collaboration_cost' => ['nullable', 'numeric', 'min:0'],
            'estimated_revenue' => ['nullable', 'numeric', 'min:0'],
            'result_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $partner->update($validated);

        return back()->with('success', 'Status kolaborasi mitra diperbarui.');
    }

    public function destroyPartner(Request $request, Partner $partner): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($partner->project_id === $project->id, 403);

        $partner->delete();

        return back()->with('success', 'Data mitra dihapus.');
    }

    public function generateOutreach(Request $request, Partner $partner, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($partner->project_id === $project->id, 403);

        $agent = AiAgent::query()->where('project_id', $project->id)->where('slug', 'partnership-officer')->firstOrFail();

        $prompt = sprintf(
            'Buatkan pesan penawaran kerja sama yang sopan, personal, dan meyakinkan (untuk DM/WhatsApp) kepada mitra "%s" (Kategori: %s, Akun: %s, Followers: %s). Penawaran kami: %s. Biaya kolaborasi rencana: Rp%s, estimasi omzet: Rp%s. Hitung juga estimasi ROI singkat jika data biaya & estimasi omzet tersedia.',
            $partner->name,
            $partner->category,
            $partner->social_handle ?: '-',
            $partner->followers_count ?: 'belum diisi',
            $partner->offer_details ?: 'kolaborasi review menu & voucher',
            number_format((float) $partner->collaboration_cost, 0, ',', '.'),
            number_format((float) ($partner->estimated_revenue ?? 0), 0, ',', '.')
        );

        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], 'partner_outreach');

        if ($result['success']) {
            $partner->update(['outreach_message' => $result['content']]);
        }

        return back()
            ->with('partner_outreach', $result['content'])
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? 'Pesan penawaran kolaborasi untuk '.$partner->name.' berhasil dibuat!'
                : ($result['error'] ?? 'Gagal membuat pesan penawaran.'));
    }
}
