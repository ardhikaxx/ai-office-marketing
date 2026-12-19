<?php

namespace App\Http\Controllers;

use App\Models\AiRun;
use App\Models\AppNotification;
use App\Models\BusinessMenu;
use App\Models\Division;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Setting;
use App\Models\User;
use App\Services\AI\AIManagerService;
use App\Services\ProjectProvisionerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function project(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        $project->load(['businessProfile', 'businessMenus']);

        return view('settings.project', [
            'project' => $project,
            'profile' => $project->businessProfile,
            'menus' => $project->businessMenus,
        ]);
    }

    public function storeProject(Request $request, ProjectProvisionerService $provisioner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'business_category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:500'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'start_date' => ['nullable', 'date'],
        ]);

        $project = $provisioner->createProject(
            $request->user(),
            [
                'name' => $validated['name'],
                'business_category' => $validated['business_category'],
                'description' => $validated['description'] ?? null,
                'start_date' => $validated['start_date'] ?? now()->toDateString(),
                'is_demo' => false,
            ],
            [
                'business_name' => $validated['name'],
                'business_category' => $validated['business_category'],
                'description' => $validated['description'] ?? null,
                'address' => $validated['address'] ?? null,
                'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            ]
        );

        $request->user()->update(['active_project_id' => $project->id]);

        return redirect()->route('settings.project')
            ->with('success', 'Proyek baru "'.$project->name.'" lengkap dengan 7 divisi, 7 AI Agent, dan 93 tugas berhasil dibuat!');
    }

    public function updateBusinessProfile(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:150'],
            'business_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'business_category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['nullable', 'string', 'max:500'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'operating_hours' => ['nullable', 'string', 'max:150'],
            'peak_hours' => ['nullable', 'string', 'max:120'],
            'quiet_hours' => ['nullable', 'string', 'max:120'],
            'target_customers' => ['nullable', 'string', 'max:1000'],
            'usp' => ['nullable', 'string', 'max:1000'],
            'competitor_notes' => ['nullable', 'string', 'max:1500'],
            'instagram_handle' => ['nullable', 'string', 'max:100'],
            'tiktok_handle' => ['nullable', 'string', 'max:100'],
            'facebook_page' => ['nullable', 'string', 'max:150'],
            'google_maps_url' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'gofood_url' => ['nullable', 'string', 'max:255'],
            'grabfood_url' => ['nullable', 'string', 'max:255'],
            'shopeefood_url' => ['nullable', 'string', 'max:255'],
        ]);

        $project->update([
            'name' => $validated['project_name'],
            'business_category' => $validated['business_category'] ?? $project->business_category,
            'description' => $validated['description'] ?? $project->description,
        ]);

        unset($validated['project_name']);

        $project->businessProfile()->updateOrCreate(
            ['project_id' => $project->id],
            array_merge($validated, ['is_simulation_data' => false])
        );

        return back()->with('success', 'Profil usaha & konteks proyek diperbarui. Seluruh 7 AI Agent kini otomatis menggunakan informasi terbaru.');
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_bestseller' => ['nullable', 'boolean'],
        ]);

        BusinessMenu::query()->create([
            'project_id' => $project->id,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_available' => true,
            'is_simulation' => false,
        ]);

        return back()->with('success', 'Menu berhasil ditambahkan ke daftar menu proyek.');
    }

    public function destroyMenu(Request $request, BusinessMenu $menu): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($menu->project_id === $project->id, 403);

        $menu->delete();

        return back()->with('success', 'Menu dihapus dari daftar.');
    }

    public function ai(Request $request, AIManagerService $aiManager): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $config = $aiManager->getConfiguration();
        $recentRuns = AiRun::query()
            ->where('project_id', $project->id)
            ->with(['aiAgent:id,name', 'user:id,name'])
            ->latest()
            ->limit(20)
            ->get();

        return view('settings.ai', compact('config', 'recentRuns', 'project'));
    }

    public function updateAi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'active_provider' => ['required', 'in:gemini,claude'],
            'gemini_api_key' => ['nullable', 'string', 'max:300'],
            'gemini_model' => ['required', 'string', 'max:120'],
            'claude_api_key' => ['nullable', 'string', 'max:300'],
            'claude_model' => ['required', 'string', 'max:120'],
            'temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'max_tokens' => ['required', 'integer', 'min:256', 'max:8192'],
            'clear_gemini_key' => ['nullable', 'boolean'],
            'clear_claude_key' => ['nullable', 'boolean'],
        ]);

        Setting::setValue('ai', 'active_provider', $validated['active_provider']);
        Setting::setValue('ai', 'gemini_model', trim($validated['gemini_model']));
        Setting::setValue('ai', 'claude_model', trim($validated['claude_model']));
        Setting::setValue('ai', 'temperature', (string) $validated['temperature']);
        Setting::setValue('ai', 'max_tokens', (string) $validated['max_tokens']);

        if ($request->boolean('clear_gemini_key')) {
            Setting::setValue('ai', 'gemini_api_key', null, true);
        } elseif (! empty(trim((string) ($validated['gemini_api_key'] ?? '')))) {
            Setting::setValue('ai', 'gemini_api_key', trim((string) $validated['gemini_api_key']), true);
        }

        if ($request->boolean('clear_claude_key')) {
            Setting::setValue('ai', 'claude_api_key', null, true);
        } elseif (! empty(trim((string) ($validated['claude_api_key'] ?? '')))) {
            Setting::setValue('ai', 'claude_api_key', trim((string) $validated['claude_api_key']), true);
        }

        logger()->info('AI provider configuration updated', [
            'provider' => $validated['active_provider'],
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Konfigurasi AI Provider disimpan dengan enkripsi aman.');
    }

    public function testAiConnection(Request $request, AIManagerService $aiManager): JsonResponse
    {
        $validated = $request->validate([
            'provider' => ['required', 'in:gemini,claude'],
            'api_key' => ['nullable', 'string', 'max:300'],
            'model' => ['nullable', 'string', 'max:120'],
        ]);

        $result = $aiManager->testProviderConnection(
            $validated['provider'],
            $validated['api_key'] ?? null,
            $validated['model'] ?? null
        );

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function profile(Request $request): View
    {
        return view('settings.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'job_title' => ['nullable', 'string', 'max:100'],
            'avatar_color' => ['nullable', 'string', 'max:20'],
            'theme_preference' => ['nullable', 'in:dark,light'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function users(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $users = User::query()->with(['projectMemberships' => fn ($q) => $q->where('project_id', $project->id)])->orderBy('name')->get();
        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();

        return view('settings.users', compact('users', 'divisions', 'project'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:admin,member'],
            'job_title' => ['nullable', 'string', 'max:100'],
            'password' => ['required', Password::min(8)],
            'allowed_divisions' => ['nullable', 'array'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'job_title' => $validated['job_title'] ?? ($validated['role'] === 'admin' ? 'Administrator' : 'Staff Pemasaran'),
            'password' => Hash::make($validated['password']),
            'avatar_color' => $validated['role'] === 'admin' ? '#2563EB' : '#7C3AED',
            'is_active' => true,
            'active_project_id' => $project->id,
        ]);

        ProjectMember::query()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'role' => $validated['role'] === 'admin' ? 'admin' : 'member',
            'allowed_divisions' => ! empty($validated['allowed_divisions']) ? array_map('intval', $validated['allowed_divisions']) : null,
        ]);

        return back()->with('success', 'Anggota baru '.$user->name.' berhasil ditambahkan ke proyek.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'role' => ['required', 'in:admin,member'],
            'is_active' => ['required', 'boolean'],
            'allowed_divisions' => ['nullable', 'array'],
        ]);

        if ($user->id === $request->user()->id && ! $validated['is_active']) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update([
            'role' => $validated['role'],
            'is_active' => $validated['is_active'],
        ]);

        ProjectMember::query()->updateOrCreate(
            ['project_id' => $project->id, 'user_id' => $user->id],
            [
                'role' => $validated['role'] === 'admin' ? 'admin' : 'member',
                'allowed_divisions' => ! empty($validated['allowed_divisions']) ? array_map('intval', $validated['allowed_divisions']) : null,
            ]
        );

        return back()->with('success', 'Hak akses '.$user->name.' diperbarui.');
    }

    public function markNotificationRead(Request $request, AppNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->update(['is_read' => true, 'read_at' => now()]);

        return back();
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        AppNotification::query()
            ->where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
