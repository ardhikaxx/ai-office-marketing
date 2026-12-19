<?php

use App\Models\Budget;
use App\Models\Division;
use App\Models\MarketingTarget;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WeeklyKpi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();
    $this->project = Project::query()->where('is_demo', true)->firstOrFail();
});

test('all major pages load cleanly without errors and enforce AI OFFICE MARKETING branding', function () {
    $routes = [
        '/office',
        '/office-2d',
        '/dashboard',
        '/agents',
        '/tasks',
        '/tasks/board',
        '/timeline',
        '/targets',
        '/kpis',
        '/budgets',
        '/expenses',
        '/content-studio',
        '/content-calendar',
        '/media-assets',
        '/promotions',
        '/partnerships',
        '/customers',
        '/orders',
        '/approvals',
        '/reports',
        '/settings/project',
        '/settings/ai',
        '/settings/profile',
        '/settings/users',
    ];

    foreach ($routes as $url) {
        $response = $this->actingAs($this->admin)->get($url);
        $response->assertOk();
        $response->assertSee('AI OFFICE');
        $response->assertDontSee('BUGLABS', false);
        $response->assertDontSee('NEXORA', false);
    }

    // Also verify all 7 division workspace pages & office state JSON
    $divisions = Division::query()->where('project_id', $this->project->id)->get();
    expect($divisions)->toHaveCount(7);

    foreach ($divisions as $division) {
        $this->actingAs($this->admin)
            ->get(route('divisions.show', $division->slug))
            ->assertOk()
            ->assertSee($division->name);
    }

    $this->actingAs($this->admin)
        ->getJson(route('office.state'))
        ->assertOk()
        ->assertJsonPath('project.total_tasks', 93);
});

test('task status update recalculates completion and logs task history', function () {
    $task = Task::query()
        ->where('project_id', $this->project->id)
        ->where('status', 'belum_mulai')
        ->firstOrFail();

    $this->actingAs($this->admin)
        ->patch(route('tasks.status', $task), ['status' => 'selesai'])
        ->assertRedirect();

    $task->refresh();
    expect($task->status)->toBe('selesai');
    expect($task->completed_at)->not->toBeNull();
    expect($task->histories()->count())->toBeGreaterThanOrEqual(1);
});

test('target baseline shows waiting state when null and computes +30% monthly revenue target', function () {
    $reachTarget = MarketingTarget::query()
        ->where('project_id', $this->project->id)
        ->where('metric_key', 'monthly_reach')
        ->firstOrFail();

    expect($reachTarget->hasBaseline())->toBeFalse();
    expect($reachTarget->progressPercent())->toBeNull();

    $this->actingAs($this->admin)
        ->get(route('targets.index'))
        ->assertOk()
        ->assertSee('Menunggu Data Baseline');

    $revenueTarget = MarketingTarget::query()
        ->where('project_id', $this->project->id)
        ->where('metric_key', 'monthly_revenue')
        ->firstOrFail();

    $this->actingAs($this->admin)->put(route('targets.update'), [
        'targets' => [
            [
                'id' => $revenueTarget->id,
                'baseline_value' => 20000000,
                'growth_percentage_ref' => 30,
                'current_value' => 22000000,
                'target_value' => 26000000,
            ],
        ],
    ])->assertRedirect();

    $revenueTarget->refresh();
    expect((float) $revenueTarget->effectiveTarget())->toBe(26000000.0);
});

test('weekly KPI formulas handle division by zero safely and compute exact metrics', function () {
    $emptyWeek = WeeklyKpi::query()
        ->where('project_id', $this->project->id)
        ->where('week_number', 12)
        ->firstOrFail();

    expect($emptyWeek->roas)->toBe(0.0);
    expect($emptyWeek->cost_per_order)->toBe(0.0);
    expect($emptyWeek->click_to_order_rate)->toBe(0.0);
    expect($emptyWeek->social_revenue_share)->toBe(0.0);

    $this->actingAs($this->admin)->put(route('kpis.update-week', 7), [
        'recorded_date' => '2026-12-18',
        'instagram_followers' => 1500,
        'tiktok_followers' => 1800,
        'reach' => 30000,
        'engagement_rate' => 4.8,
        'whatsapp_clicks' => 200,
        'website_visitors' => 400,
        'social_orders' => 50,
        'ad_attributed_orders' => 25,
        'social_revenue' => 3000000,
        'total_revenue' => 10000000,
        'ad_spend' => 500000,
        'ad_revenue' => 2000000,
    ])->assertRedirect();

    $w7 = WeeklyKpi::query()->where('project_id', $this->project->id)->where('week_number', 7)->firstOrFail();
    expect($w7->roas)->toBe(4.0);
    expect($w7->cost_per_order)->toBe(20000.0);
    expect($w7->click_to_order_rate)->toBe(25.0);
    expect($w7->social_revenue_share)->toBe(30.0);
});

test('default simulation budget matches document totals and tracks expenses accurately', function () {
    $monthly = (float) Budget::query()->where('project_id', $this->project->id)->sum('monthly_amount');
    $threeMonth = (float) Budget::query()->where('project_id', $this->project->id)->sum('three_month_amount');

    expect($monthly)->toBe(2035000.0);
    expect($threeMonth)->toBe(6105000.0);

    $beforeExpenses = (float) $this->project->expenses()->sum('amount');

    $this->actingAs($this->admin)->post(route('expenses.store'), [
        'expense_date' => now()->toDateString(),
        'description' => 'Cetak brosur paket kantor',
        'amount' => 125000,
        'payment_method' => 'QRIS',
    ])->assertRedirect();

    expect((float) $this->project->expenses()->sum('amount'))->toBe($beforeExpenses + 125000.0);
});
