<?php

namespace App\Http\Middleware;

use App\Models\AiAgent;
use App\Models\AiRun;
use App\Models\AppNotification;
use App\Models\Approval;
use App\Models\Division;
use App\Models\Setting;
use App\Services\ActiveProjectService;
use App\Services\ProjectProvisionerService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveProject
{
    public function __construct(
        private ActiveProjectService $activeProjectService,
        private ProjectProvisionerService $provisioner
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $activeProject = $this->activeProjectService->resolve($user);

        if (! $activeProject) {
            $activeProject = $this->provisioner->createProject($user, [
                'name' => 'Proyek Digital Marketing Saya',
                'description' => 'Ruang kerja Digital Marketing 3 bulan.',
                'business_category' => 'Warung Makan',
                'status' => 'active',
                'is_demo' => false,
            ]);
        }

        $request->attributes->set('activeProject', $activeProject);

        $userProjects = $this->activeProjectService->accessibleProjects($user);
        $sidebarDivisions = Division::query()
            ->where('project_id', $activeProject->id)
            ->with('aiAgent:id,division_id,name,slug,status,avatar_color,current_activity')
            ->orderBy('sort_order')
            ->get();

        $unreadNotifications = AppNotification::query()
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $recentNotifications = AppNotification::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();

        $pendingApprovalsCount = Approval::query()
            ->where('project_id', $activeProject->id)
            ->where('status', 'pending')
            ->count();

        $activeProvider = (string) Setting::getValue('ai', 'active_provider', config('services.ai.default_provider', 'gemini'));
        $providerKey = $activeProvider === 'claude'
            ? (Setting::getValue('ai', 'claude_api_key') ?: config('services.claude.api_key'))
            : (Setting::getValue('ai', 'gemini_api_key') ?: config('services.gemini.api_key'));
        $activeModel = $activeProvider === 'claude'
            ? (string) Setting::getValue('ai', 'claude_model', config('services.claude.model', 'claude-sonnet-4-20250514'))
            : (string) Setting::getValue('ai', 'gemini_model', config('services.gemini.model', 'gemini-2.5-flash'));

        $aiConnectionStatus = [
            'provider' => $activeProvider,
            'provider_label' => $activeProvider === 'claude' ? 'Anthropic Claude' : 'Google Gemini',
            'model' => $activeModel,
            'connected' => ! empty($providerKey),
            'mode_label' => ! empty($providerKey)
                ? ($activeProvider === 'claude' ? 'Claude Aktif' : 'Gemini Aktif')
                : 'Mode Simulasi',
        ];

        $recentRuns = AiRun::query()
            ->where('project_id', $activeProject->id)
            ->with('aiAgent:id,name')
            ->latest()
            ->limit(5)
            ->get();

        $activityFeed = [];
        foreach ($sidebarDivisions as $div) {
            if ($div->aiAgent && $div->aiAgent->current_activity) {
                $activityFeed[] = $div->aiAgent->name.' — '.$div->aiAgent->current_activity;
            }
        }
        foreach ($recentRuns as $run) {
            if ($run->aiAgent && $run->prompt_summary) {
                $activityFeed[] = $run->aiAgent->name.' menyelesaikan: '.$run->prompt_summary;
            }
        }
        if (empty($activityFeed)) {
            $activityFeed[] = 'Seluruh 7 AI Agent siap membantu aktivitas Digital Marketing Anda.';
        }

        View::share([
            'activeProject' => $activeProject,
            'userProjects' => $userProjects,
            'sidebarDivisions' => $sidebarDivisions,
            'unreadNotificationsCount' => $unreadNotifications,
            'recentNotifications' => $recentNotifications,
            'pendingApprovalsCount' => $pendingApprovalsCount,
            'aiConnectionStatus' => $aiConnectionStatus,
            'officeActivityFeed' => array_values(array_unique($activityFeed)),
            'officeAgentsSummary' => AiAgent::query()
                ->where('project_id', $activeProject->id)
                ->with('division:id,code,name,slug,color_hex,room_label')
                ->get(),
        ]);

        return $next($request);
    }
}
