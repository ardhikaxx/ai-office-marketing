<?php

use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\Project;
use App\Models\Report;
use App\Models\Setting;
use App\Models\Task;
use App\Models\User;
use App\Services\AI\ClaudeService;
use App\Services\AI\GeminiService;
use App\Services\ProjectProvisionerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('GeminiService and ClaudeService handle success, auth failure, and connection failures safely', function () {
    Http::preventStrayRequests();

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::sequence()
            ->push([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Halo! Ini jawaban dari Gemini.']]]],
                ],
                'usageMetadata' => ['promptTokenCount' => 12, 'candidatesTokenCount' => 8],
            ], 200)
            ->push(['error' => ['message' => 'API key not valid']], 401),
        'https://api.anthropic.com/*' => Http::sequence()
            ->push([
                'content' => [['type' => 'text', 'text' => 'Halo! Ini jawaban dari Claude.']],
                'usage' => ['input_tokens' => 15, 'output_tokens' => 9],
            ], 200)
            ->pushFailedConnection(),
    ]);

    $gemini = new GeminiService;
    $gOk = $gemini->generate('System', [['role' => 'user', 'content' => 'Halo']], [
        'api_key' => 'AIzaFakeTestKey123456',
        'model' => 'gemini-2.5-flash',
        'temperature' => 0.7,
        'max_tokens' => 512,
    ]);
    expect($gOk['success'])->toBeTrue();
    expect($gOk['content'])->toBe('Halo! Ini jawaban dari Gemini.');

    $gFail = $gemini->generate('System', [['role' => 'user', 'content' => 'Halo']], [
        'api_key' => 'bad-key',
        'model' => 'gemini-2.5-flash',
        'temperature' => 0.7,
        'max_tokens' => 512,
    ]);
    expect($gFail['success'])->toBeFalse();
    expect($gFail['error'])->toContain('API Key Google Gemini ditolak');

    $claude = new ClaudeService;
    $cOk = $claude->generate('System', [['role' => 'user', 'content' => 'Halo']], [
        'api_key' => 'sk-ant-fake-123456',
        'model' => 'claude-sonnet-4-20250514',
        'temperature' => 0.7,
        'max_tokens' => 512,
    ]);
    expect($cOk['success'])->toBeTrue();
    expect($cOk['content'])->toBe('Halo! Ini jawaban dari Claude.');

    $cConnFail = $claude->generate('System', [['role' => 'user', 'content' => 'Halo']], [
        'api_key' => 'sk-ant-fake-123456',
        'model' => 'claude-sonnet-4-20250514',
        'temperature' => 0.7,
        'max_tokens' => 512,
    ]);
    expect($cConnFail['success'])->toBeFalse();
    expect($cConnFail['error'])->toContain('Koneksi ke server Anthropic Claude gagal');
});

test('AI provider settings encrypt API keys in database and never expose plaintext keys in HTML', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();

    $secretKey = 'AIzaSySecretTestKeyForEncryption9999';

    $this->actingAs($admin)->put(route('settings.ai.update'), [
        'active_provider' => 'gemini',
        'gemini_api_key' => $secretKey,
        'gemini_model' => 'gemini-2.5-flash',
        'claude_model' => 'claude-sonnet-4-20250514',
        'temperature' => 0.6,
        'max_tokens' => 2048,
    ])->assertRedirect();

    $rawRecord = Setting::query()->where('group', 'ai')->where('key', 'gemini_api_key')->firstOrFail();
    expect($rawRecord->is_encrypted)->toBeTrue();
    expect($rawRecord->value)->not->toBe($secretKey);
    expect(Setting::getValue('ai', 'gemini_api_key'))->toBe($secretKey);

    $this->actingAs($admin)
        ->get(route('settings.ai'))
        ->assertOk()
        ->assertDontSee($secretKey)
        ->assertSee('AIzaS••••••9999');
});

test('AI chat stores conversation messages, runs, and approval coordination spawns 4 follow-up tasks', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();
    $project = Project::query()->where('is_demo', true)->firstOrFail();
    $agent = AiAgent::query()->where('project_id', $project->id)->where('slug', 'content-planner')->firstOrFail();

    // Open chat & send prompt (runs in transparent local simulation mode since no API key set)
    $this->actingAs($admin)->get(route('agents.chat', $agent->slug))->assertOk();
    $conversation = $project->conversations()->where('ai_agent_id', $agent->id)->latest('id')->firstOrFail();

    $this->actingAs($admin)->post(route('chat.messages.store', $conversation), [
        'content' => 'Buatkan caption santai untuk Nasi Ayam Geprek 15 ribu',
    ])->assertRedirect(route('chat.show', $conversation));

    expect($conversation->messages()->where('sender_type', 'assistant')->count())->toBeGreaterThanOrEqual(1);

    // Approve a coordinated campaign and verify 4 follow-up tasks are created (93 -> 97)
    $promoApproval = Approval::query()
        ->where('project_id', $project->id)
        ->where('type', 'promotion')
        ->firstOrFail();

    $beforeTasks = Task::query()->where('project_id', $project->id)->count();

    $this->actingAs($admin)->post(route('approvals.approve', $promoApproval), [
        'review_notes' => 'Disetujui untuk dijalankan minggu ini',
        'spawn_tasks' => true,
    ])->assertRedirect();

    $promoApproval->refresh();
    expect($promoApproval->status)->toBe('approved');
    expect(Task::query()->where('project_id', $project->id)->count())->toBe($beforeTasks + 4);

    // Request revision on another approval
    $budgetApproval = Approval::query()
        ->where('project_id', $project->id)
        ->where('status', 'pending')
        ->firstOrFail();

    $this->actingAs($admin)->post(route('approvals.revision', $budgetApproval), [
        'review_notes' => 'Tolong fokuskan realokasi ke Meta Ads Video saja.',
    ])->assertRedirect();

    $budgetApproval->refresh();
    expect($budgetApproval->status)->toBe('revision_requested');
});

test('report generation and PDF/Excel export work cleanly and enforce cross-project tenant isolation', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();
    $project = Project::query()->where('is_demo', true)->firstOrFail();

    $this->actingAs($admin)->post(route('reports.generate'), [
        'period_type' => 'mingguan',
        'period_start' => now()->subDays(7)->toDateString(),
        'period_end' => now()->toDateString(),
        'with_ai_narrative' => true,
    ])->assertRedirect();

    $report = Report::query()->where('project_id', $project->id)->latest('id')->firstOrFail();

    $this->actingAs($admin)->get(route('reports.pdf', $report))->assertOk()->assertSee('AI OFFICE MARKETING');
    $excel = $this->actingAs($admin)->get(route('reports.excel', $report));
    $excel->assertOk();
    expect($excel->headers->get('content-type'))->toContain('application/vnd.ms-excel');
    expect($excel->getContent())->toContain('<Worksheet ss:Name="KPI 12 Minggu">');

    // Cross-tenant isolation check: separate admin user with own project cannot access Demo Project's task
    $otherUser = User::factory()->create();
    app(ProjectProvisionerService::class)->createProject($otherUser, ['name' => 'Warung Lain']);
    $demoTask = Task::query()->where('project_id', $project->id)->firstOrFail();

    $this->actingAs($otherUser)->get(route('tasks.show', $demoTask))->assertForbidden();
});

test('chatting on a linked task auto-saves AI output without auto-completing and surfaces it in Hasil Kerja AI', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();
    $project = Project::query()->where('is_demo', true)->firstOrFail();

    $task = Task::query()
        ->where('project_id', $project->id)
        ->where('status', 'belum_mulai')
        ->whereNull('ai_draft_output')
        ->with('aiAgent')
        ->firstOrFail();

    $this->actingAs($admin)
        ->get(route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]))
        ->assertOk();

    $conversation = $project->conversations()->where('task_id', $task->id)->firstOrFail();

    $this->actingAs($admin)->post(route('chat.messages.store', $conversation), [
        'content' => 'Tolong buatkan draf hasil untuk tugas ini.',
    ])->assertRedirect(route('chat.show', $conversation));

    $task->refresh();
    expect($task->ai_draft_output)->not->toBeEmpty();
    expect($task->status)->toBe('proses'); // Never auto-marked selesai

    $this->actingAs($admin)
        ->get(route('ai-results.index'))
        ->assertOk()
        ->assertSee($task->code)
        ->assertSee('Hasil Kerja AI');

    $this->actingAs($admin)
        ->get(route('tasks.index', ['has_ai' => 1]))
        ->assertOk()
        ->assertSee('Hasil AI Tersedia');

    $this->actingAs($admin)
        ->post(route('tasks.submit-approval', $task))
        ->assertRedirect();

    expect(Approval::query()->where('task_id', $task->id)->where('status', 'pending')->exists())->toBeTrue();
});

test('users can flexibly add multiple AI agents to one division, edit them, and safely delete extra agents', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();
    $project = Project::query()->where('is_demo', true)->firstOrFail();
    $contentDiv = $project->divisions()->where('code', 'DIV-2')->firstOrFail();

    expect($contentDiv->aiAgents()->count())->toBe(1);

    // Add 2nd AI agent into DIV-2 (Content & Copywriting) without manually writing prompt
    $this->actingAs($admin)->post(route('agents.store'), [
        'division_id' => $contentDiv->id,
        'name' => 'TikTok Scriptwriter',
        'role_title' => 'Penulis Naskah Video Pendek',
        'avatar_color' => '#EC4899',
    ])->assertRedirect();

    expect($contentDiv->aiAgents()->count())->toBe(2);

    $newAgent = AiAgent::query()
        ->where('project_id', $project->id)
        ->where('name', 'TikTok Scriptwriter')
        ->firstOrFail();

    expect($newAgent->system_instruction)->toContain('TikTok Scriptwriter');

    // Office 3D JSON API exposes both agents inside DIV-2 room
    $officeState = $this->actingAs($admin)->getJson(route('office.state'))->assertOk()->json();
    $div2Room = collect($officeState['rooms'])->firstWhere('code', 'DIV-2');
    expect($div2Room['agents_count'])->toBe(2);
    expect(collect($div2Room['agents'])->pluck('name'))->toContain('Content Planner', 'TikTok Scriptwriter');

    // Division workspace & chat work for the newly added agent
    $this->actingAs($admin)->get(route('divisions.show', $contentDiv->slug))->assertOk()->assertSee('TikTok Scriptwriter');
    $this->actingAs($admin)->get(route('agents.chat', $newAgent->slug))->assertOk()->assertSee('TikTok Scriptwriter');

    // Update agent name
    $this->actingAs($admin)->put(route('agents.update', $newAgent), [
        'division_id' => $contentDiv->id,
        'name' => 'Reels & TikTok Writer',
        'role_title' => 'Spesialis Video Pendek',
    ])->assertRedirect();

    expect($newAgent->fresh()->name)->toBe('Reels & TikTok Writer');

    // Delete extra agent succeeds cleanly
    $this->actingAs($admin)->delete(route('agents.destroy', $newAgent))->assertRedirect();
    expect($contentDiv->aiAgents()->count())->toBe(1);

    // Attempting to delete the last remaining agent in a division is safely blocked
    $lastAgent = $contentDiv->aiAgents()->firstOrFail();
    $this->actingAs($admin)->delete(route('agents.destroy', $lastAgent))->assertSessionHas('error');
    expect($contentDiv->aiAgents()->count())->toBe(1);
});
