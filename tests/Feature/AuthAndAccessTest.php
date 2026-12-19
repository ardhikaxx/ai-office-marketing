<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guests are redirected to login on protected routes', function () {
    $this->get('/office')->assertRedirect(route('login'));
    $this->get('/dashboard')->assertRedirect(route('login'));
    $this->get('/tasks')->assertRedirect(route('login'));
    $this->get('/settings/ai')->assertRedirect(route('login'));
});

test('user can register and automatically gets 7 divisions, 7 AI agents, and 93 tasks', function () {
    $response = $this->post('/register', [
        'name' => 'Rudi Hartono',
        'business_name' => 'Warung Bakso Mantap',
        'email' => 'rudi@warungbakso.test',
        'phone' => '081299998888',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertRedirect(route('office.index'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'rudi@warungbakso.test')->firstOrFail();
    $project = Project::query()->where('owner_id', $user->id)->firstOrFail();

    expect($project->divisions()->count())->toBe(7);
    expect($project->aiAgents()->count())->toBe(7);
    expect(Task::query()->where('project_id', $project->id)->count())->toBe(93);
});

test('login redirects authenticated user directly to Office 3D and blocks inactive users', function () {
    $active = User::factory()->admin()->create([
        'email' => 'owner@test.local',
        'password' => Hash::make('Secret123!'),
        'is_active' => true,
    ]);

    $this->post('/login', [
        'email' => $active->email,
        'password' => 'Secret123!',
    ])->assertRedirect(route('office.index'));

    $this->post('/logout')->assertRedirect(route('login'));

    $inactive = User::factory()->create([
        'email' => 'inactive@test.local',
        'password' => Hash::make('Secret123!'),
        'is_active' => false,
    ]);

    $this->post('/login', [
        'email' => $inactive->email,
        'password' => 'Secret123!',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('system uses single admin role with full access to AI Provider and User Management settings', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@aiofficemarketing.local')->firstOrFail();

    expect(User::query()->where('role', '!=', 'admin')->count())->toBe(0);

    $this->actingAs($admin)->get('/settings/ai')->assertOk()->assertSee('Google Gemini');
    $this->actingAs($admin)->get('/settings/users')->assertOk()->assertSee('Manajemen Akun Administrator');

    $this->actingAs($admin)->post(route('settings.users.store'), [
        'name' => 'Admin Kedua',
        'email' => 'admin2@aiofficemarketing.local',
        'job_title' => 'Pengelola Cabang',
        'password' => 'Password123!',
    ])->assertRedirect();

    $secondAdmin = User::query()->where('email', 'admin2@aiofficemarketing.local')->firstOrFail();
    expect($secondAdmin->role)->toBe('admin');
    $this->actingAs($secondAdmin)->get('/settings/ai')->assertOk();
});
