<?php

use App\Http\Controllers\AiChatController;
use App\Http\Controllers\AiResultController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ContentStudioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\PromotionPartnershipController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimelineController;
use Illuminate\Support\Facades\Route;

// Root entry: redirect authenticated users directly into 3D Virtual Office, guests to Login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('office.index')
        : redirect()->route('login');
});

// Guest Authentication Routes (Manual Laravel 13 Auth)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login')->name('login.store');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:password-reset')->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:password-reset')->name('password.update');
});

// Authenticated Application Routes
Route::middleware(['auth', 'project.active'])->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/projects/switch', [OfficeController::class, 'switchProject'])->name('projects.switch');

    // Notifications
    Route::post('/notifications/{notification}/read', [SettingsController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [SettingsController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // Interactive Office 3D, Office 2D & Executive Dashboard
    Route::get('/office', [OfficeController::class, 'index'])->name('office.index');
    Route::get('/office-2d', [OfficeController::class, 'office2d'])->name('office.2d');
    Route::get('/office/api/state', [OfficeController::class, 'state'])->name('office.state');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // AI Agents & 7 Division Workspaces (Multi-Agent per Division)
    Route::get('/agents', [DivisionController::class, 'agentsIndex'])->name('agents.index');
    Route::post('/agents', [DivisionController::class, 'storeAgent'])->name('agents.store');
    Route::put('/agents/{agent}', [DivisionController::class, 'updateAgent'])->name('agents.update');
    Route::delete('/agents/{agent}', [DivisionController::class, 'destroyAgent'])->name('agents.destroy');
    Route::patch('/agents/{agent}/status', [DivisionController::class, 'updateAgentStatus'])->name('agents.status');
    Route::get('/divisions/{slug}', [DivisionController::class, 'show'])->name('divisions.show');
    Route::post('/divisions/{slug}/ai-tool', [DivisionController::class, 'runDivisionTool'])->middleware('throttle:ai-actions')->name('divisions.ai-tool');
    Route::post('/ads/campaigns', [DivisionController::class, 'storeAdCampaign'])->name('ads.campaigns.store');
    Route::post('/ads/import-csv', [DivisionController::class, 'importAdsCsv'])->name('ads.import-csv');
    Route::post('/website/metrics', [DivisionController::class, 'storeWebsiteMetric'])->name('website.metrics.store');
    Route::put('/website/info', [DivisionController::class, 'updateWebsiteInfo'])->name('website.info.update');

    // AI Chat & Conversation History
    Route::get('/agents/{agentSlug}/chat', [AiChatController::class, 'agentChat'])->name('agents.chat');
    Route::post('/agents/{agentSlug}/chat/new', [AiChatController::class, 'startNew'])->name('agents.chat.new');
    Route::get('/chat/{conversation}', [AiChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/messages', [AiChatController::class, 'sendMessage'])->middleware('throttle:ai-actions')->name('chat.messages.store');
    Route::post('/messages/{message}/action', [AiChatController::class, 'saveMessageAction'])->name('chat.messages.action');

    // Task Management (93 Tasks — Table + Kanban Board + AI Results + Detail)
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/board', [TaskController::class, 'board'])->name('tasks.board');
    Route::get('/ai-results', [AiResultController::class, 'index'])->name('ai-results.index');
    Route::post('/tasks/{task}/submit-approval', [AiResultController::class, 'submitTaskToApproval'])->name('tasks.submit-approval');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');

    // 12-Week Project Timeline
    Route::get('/timeline', [TimelineController::class, 'index'])->name('timeline.index');

    // Target & Baseline
    Route::get('/targets', [TargetController::class, 'index'])->name('targets.index');
    Route::put('/targets', [TargetController::class, 'updateAll'])->name('targets.update');

    // KPI Tracker & AI Analytics
    Route::get('/kpis', [KpiController::class, 'index'])->name('kpis.index');
    Route::put('/kpis/{week}', [KpiController::class, 'updateWeek'])->whereNumber('week')->name('kpis.update-week');
    Route::post('/kpis/import-csv', [KpiController::class, 'importCsv'])->name('kpis.import-csv');
    Route::post('/kpis/ai-analyze', [KpiController::class, 'analyzeWithAi'])->middleware('throttle:ai-actions')->name('kpis.ai-analyze');

    // Budget & Expense Management
    Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::put('/budgets/{budget}', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/budgets/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');
    Route::post('/budgets/ai-recommend', [BudgetController::class, 'recommendWithAi'])->middleware('throttle:ai-actions')->name('budgets.ai-recommend');
    Route::get('/expenses', [BudgetController::class, 'expensesIndex'])->name('expenses.index');
    Route::post('/expenses', [BudgetController::class, 'storeExpense'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [BudgetController::class, 'destroyExpense'])->name('expenses.destroy');

    // Content Studio, Content Calendar & Media Assets
    Route::get('/content-studio', [ContentStudioController::class, 'index'])->name('content.studio');
    Route::post('/content-studio/generate', [ContentStudioController::class, 'generate'])->middleware('throttle:ai-actions')->name('content.studio.generate');
    Route::post('/content-studio/ideas', [ContentStudioController::class, 'generateIdeas'])->middleware('throttle:ai-actions')->name('content.studio.ideas');
    Route::post('/content-studio', [ContentStudioController::class, 'store'])->name('content.studio.store');
    Route::put('/content-studio/{content}', [ContentStudioController::class, 'update'])->name('content.studio.update');
    Route::post('/content-studio/{content}/duplicate', [ContentStudioController::class, 'duplicate'])->name('content.studio.duplicate');
    Route::post('/content-studio/{content}/approval', [ContentStudioController::class, 'submitApproval'])->name('content.studio.approval');
    Route::delete('/content-studio/{content}', [ContentStudioController::class, 'destroy'])->name('content.studio.destroy');

    Route::get('/content-calendar', [ContentStudioController::class, 'calendarIndex'])->name('content.calendar');
    Route::post('/content-calendar', [ContentStudioController::class, 'storeCalendar'])->name('content.calendar.store');
    Route::patch('/content-calendar/{calendar}', [ContentStudioController::class, 'updateCalendar'])->name('content.calendar.update');
    Route::delete('/content-calendar/{calendar}', [ContentStudioController::class, 'destroyCalendar'])->name('content.calendar.destroy');

    Route::get('/media-assets', [ContentStudioController::class, 'mediaIndex'])->name('media.index');
    Route::post('/media-assets', [ContentStudioController::class, 'storeMedia'])->name('media.store');
    Route::delete('/media-assets/{asset}', [ContentStudioController::class, 'destroyMedia'])->name('media.destroy');

    // Promotion, Loyalty & Partnership Management
    Route::get('/promotions', [PromotionPartnershipController::class, 'promotionsIndex'])->name('promotions.index');
    Route::post('/promotions', [PromotionPartnershipController::class, 'storePromotion'])->name('promotions.store');
    Route::patch('/promotions/{promotion}', [PromotionPartnershipController::class, 'updatePromotion'])->name('promotions.update');
    Route::delete('/promotions/{promotion}', [PromotionPartnershipController::class, 'destroyPromotion'])->name('promotions.destroy');
    Route::post('/promotions/generate', [PromotionPartnershipController::class, 'generatePromotion'])->middleware('throttle:ai-actions')->name('promotions.generate');

    Route::get('/partnerships', [PromotionPartnershipController::class, 'partnershipsIndex'])->name('partnerships.index');
    Route::post('/partnerships', [PromotionPartnershipController::class, 'storePartner'])->name('partnerships.store');
    Route::patch('/partnerships/{partner}', [PromotionPartnershipController::class, 'updatePartner'])->name('partnerships.update');
    Route::delete('/partnerships/{partner}', [PromotionPartnershipController::class, 'destroyPartner'])->name('partnerships.destroy');
    Route::post('/partnerships/{partner}/outreach', [PromotionPartnershipController::class, 'generateOutreach'])->middleware('throttle:ai-actions')->name('partnerships.outreach');

    // Community: Customer Management & Order Management
    Route::get('/customers', [CommunityController::class, 'customersIndex'])->name('customers.index');
    Route::post('/customers', [CommunityController::class, 'storeCustomer'])->name('customers.store');
    Route::patch('/customers/{customer}', [CommunityController::class, 'updateCustomer'])->name('customers.update');
    Route::post('/customers/{customer}/stamp', [CommunityController::class, 'incrementStamp'])->name('customers.stamp');
    Route::delete('/customers/{customer}', [CommunityController::class, 'destroyCustomer'])->name('customers.destroy');

    Route::get('/orders', [CommunityController::class, 'ordersIndex'])->name('orders.index');
    Route::post('/orders', [CommunityController::class, 'storeOrder'])->name('orders.store');
    Route::patch('/orders/{order}', [CommunityController::class, 'updateOrder'])->name('orders.update');
    Route::delete('/orders/{order}', [CommunityController::class, 'destroyOrder'])->name('orders.destroy');

    // Approval Center
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approvals', [ApprovalController::class, 'store'])->name('approvals.store');
    Route::post('/approvals/{approval}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/approvals/{approval}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
    Route::post('/approvals/{approval}/revision', [ApprovalController::class, 'requestRevision'])->middleware('throttle:ai-actions')->name('approvals.revision');

    // Reports & Export (PDF + Excel)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->middleware('throttle:ai-actions')->name('reports.generate');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/{report}/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Settings (Single-Role Administrator Access)
    Route::get('/settings/project', [SettingsController::class, 'project'])->name('settings.project');
    Route::post('/settings/project/new', [SettingsController::class, 'storeProject'])->name('settings.project.store');
    Route::put('/settings/project/profile', [SettingsController::class, 'updateBusinessProfile'])->name('settings.project.profile');
    Route::post('/settings/project/menus', [SettingsController::class, 'storeMenu'])->name('settings.menus.store');
    Route::delete('/settings/project/menus/{menu}', [SettingsController::class, 'destroyMenu'])->name('settings.menus.destroy');

    Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/profile/password', [SettingsController::class, 'updatePassword'])->name('settings.profile.password');

    Route::get('/settings/ai', [SettingsController::class, 'ai'])->name('settings.ai');
    Route::put('/settings/ai', [SettingsController::class, 'updateAi'])->name('settings.ai.update');
    Route::post('/settings/ai/test', [SettingsController::class, 'testAiConnection'])->name('settings.ai.test');

    Route::get('/settings/users', [SettingsController::class, 'users'])->name('settings.users');
    Route::post('/settings/users', [SettingsController::class, 'storeUser'])->name('settings.users.store');
    Route::patch('/settings/users/{user}', [SettingsController::class, 'updateUser'])->name('settings.users.update');
});
