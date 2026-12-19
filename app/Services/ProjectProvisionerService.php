<?php

namespace App\Services;

use App\Models\AiAgent;
use App\Models\Budget;
use App\Models\BusinessProfile;
use App\Models\Division;
use App\Models\MarketingTarget;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\User;
use App\Models\WeeklyKpi;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ProjectProvisionerService
{
    /**
     * Create a complete project workspace with 7 divisions, 7 AI agents, 93 tasks,
     * 9 baseline/target placeholders, 8 default budget rows, and 12 weekly KPI slots.
     *
     * @param  array<string, mixed>  $projectData
     * @param  array<string, mixed>  $profileData
     */
    public function createProject(User $owner, array $projectData, array $profileData = [], bool $seedSimulationBudgets = true): Project
    {
        $startDate = isset($projectData['start_date'])
            ? Carbon::parse((string) $projectData['start_date'])
            : now()->startOfWeek();

        $baseSlug = Str::slug((string) $projectData['name']);
        $slug = $baseSlug !== '' ? $baseSlug : 'proyek-marketing';
        $counter = 1;
        while (Project::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        $project = Project::query()->create([
            'owner_id' => $owner->id,
            'name' => $projectData['name'],
            'slug' => $slug,
            'description' => $projectData['description'] ?? null,
            'business_category' => $projectData['business_category'] ?? 'Warung Makan',
            'status' => $projectData['status'] ?? 'active',
            'start_date' => $startDate->toDateString(),
            'target_end_date' => $startDate->copy()->addWeeks(12)->toDateString(),
            'is_demo' => (bool) ($projectData['is_demo'] ?? false),
        ]);

        ProjectMember::query()->create([
            'project_id' => $project->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'allowed_divisions' => null,
        ]);

        BusinessProfile::query()->create(array_merge([
            'project_id' => $project->id,
            'business_name' => $project->name,
            'business_category' => $project->business_category,
            'description' => $project->description,
            'is_simulation_data' => $project->is_demo,
        ], $profileData));

        $divisionMap = [];
        $agentMap = [];

        foreach (ProjectBlueprintData::divisions() as $divBlueprint) {
            $division = Division::query()->create([
                'project_id' => $project->id,
                'code' => $divBlueprint['code'],
                'slug' => $divBlueprint['slug'],
                'name' => $divBlueprint['name'],
                'short_name' => $divBlueprint['short_name'],
                'description' => $divBlueprint['description'],
                'color_hex' => $divBlueprint['color_hex'],
                'icon' => $divBlueprint['icon'],
                'room_label' => $divBlueprint['room_label'],
                'room_x' => $divBlueprint['room_x'],
                'room_z' => $divBlueprint['room_z'],
                'sort_order' => $divBlueprint['sort_order'],
            ]);

            $agentData = $divBlueprint['agent'];
            $agent = AiAgent::query()->create([
                'project_id' => $project->id,
                'division_id' => $division->id,
                'name' => $agentData['name'],
                'slug' => $agentData['slug'],
                'role_title' => $agentData['role_title'],
                'tagline' => $agentData['tagline'],
                'avatar_color' => $agentData['avatar_color'],
                'status' => 'available',
                'is_coordinator' => $agentData['is_coordinator'],
                'system_instruction' => $agentData['system_instruction'],
                'capabilities' => $agentData['capabilities'],
                'quick_actions' => $agentData['quick_actions'],
                'current_activity' => $agentData['current_activity'],
                'last_active_at' => now(),
            ]);

            $divisionMap[$division->code] = $division;
            $agentMap[$division->code] = $agent;
        }

        // Insert all 93 tasks cleanly
        $taskRows = [];
        $now = now();

        foreach (ProjectBlueprintData::tasks() as $t) {
            $division = $divisionMap[$t['div']];
            $agent = $agentMap[$t['div']];
            $weekStart = $startDate->copy()->addWeeks($t['week'] - 1);
            $weekDue = $weekStart->copy()->addDays(5);

            $taskRows[] = [
                'project_id' => $project->id,
                'division_id' => $division->id,
                'ai_agent_id' => $agent->id,
                'task_number' => $t['no'],
                'code' => sprintf('T-%03d', $t['no']),
                'title' => $t['title'],
                'description' => $t['desc'],
                'expected_output' => $t['output'],
                'frequency' => $t['freq'],
                'pic_name' => $t['pic'],
                'assigned_user_id' => $owner->id,
                'target_week' => $t['week'],
                'start_date' => $weekStart->toDateString(),
                'due_date' => $weekDue->toDateString(),
                'status' => 'belum_mulai',
                'priority' => $t['priority'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Task::query()->insert($taskRows);

        // Insert 9 default marketing targets (baseline null by default -> "Menunggu Data Baseline")
        foreach (ProjectBlueprintData::defaultTargets() as $target) {
            $division = $divisionMap[$target['div_code']] ?? null;
            MarketingTarget::query()->create([
                'project_id' => $project->id,
                'division_id' => $division?->id,
                'metric_key' => $target['metric_key'],
                'metric_label' => $target['metric_label'],
                'unit' => $target['unit'],
                'baseline_value' => null,
                'target_value' => $target['target_value'],
                'current_value' => null,
                'pic_name' => $target['pic'],
                'growth_percentage_ref' => $target['growth_ref'],
                'is_simulation' => false,
            ]);
        }

        // Insert 8 default budget categories
        if ($seedSimulationBudgets) {
            foreach (ProjectBlueprintData::defaultBudgets() as $b) {
                $division = $divisionMap[$b['div_code']] ?? null;
                Budget::query()->create([
                    'project_id' => $project->id,
                    'division_id' => $division?->id,
                    'category' => $b['category'],
                    'monthly_amount' => $b['monthly'],
                    'three_month_amount' => $b['monthly'] * 3,
                    'notes' => $b['notes'],
                    'is_simulation' => true,
                ]);
            }
        }

        // Pre-create 12 weekly KPI slots (Weeks 1-12) so KPI tracker has all 12 columns ready
        for ($week = 1; $week <= 12; $week++) {
            WeeklyKpi::query()->create([
                'project_id' => $project->id,
                'week_number' => $week,
                'recorded_date' => $startDate->copy()->addWeeks($week - 1)->next(Carbon::FRIDAY)->toDateString(),
                'is_simulation' => false,
            ]);
        }

        if (! $owner->active_project_id) {
            $owner->update(['active_project_id' => $project->id]);
        }

        return $project;
    }
}
