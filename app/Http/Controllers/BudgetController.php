<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\Budget;
use App\Models\Division;
use App\Models\Expense;
use App\Models\Project;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $budgets = Budget::query()
            ->where('project_id', $project->id)
            ->with('division:id,short_name,color_hex')
            ->withSum('expenses as realized_amount', 'amount')
            ->orderBy('id')
            ->get();

        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();

        $totalMonthly = (float) $budgets->sum('monthly_amount');
        $totalThreeMonth = (float) $budgets->sum('three_month_amount');
        $totalRealized = (float) Expense::query()->where('project_id', $project->id)->sum('amount');
        $remainingThreeMonth = $totalThreeMonth - $totalRealized;
        $usedPercent = $totalThreeMonth > 0 ? round(($totalRealized / $totalThreeMonth) * 100, 1) : 0;

        $expensesByDivision = Division::query()
            ->where('project_id', $project->id)
            ->withSum('budgets as planned_three_month', 'three_month_amount')
            ->withSum('expenses as realized_total', 'amount')
            ->orderBy('sort_order')
            ->get();

        return view('budgets.index', compact(
            'budgets',
            'divisions',
            'totalMonthly',
            'totalThreeMonth',
            'totalRealized',
            'remainingThreeMonth',
            'usedPercent',
            'expensesByDivision',
            'project'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'monthly_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Budget::query()->create([
            'project_id' => $project->id,
            'division_id' => $validated['division_id'] ?? null,
            'category' => $validated['category'],
            'monthly_amount' => $validated['monthly_amount'],
            'three_month_amount' => (float) $validated['monthly_amount'] * 3,
            'notes' => $validated['notes'] ?? null,
            'is_simulation' => false,
        ]);

        return back()->with('success', 'Kategori anggaran baru berhasil ditambahkan.');
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($budget->project_id === $project->id, 403);

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'monthly_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $budget->update([
            'category' => $validated['category'],
            'division_id' => $validated['division_id'] ?? null,
            'monthly_amount' => $validated['monthly_amount'],
            'three_month_amount' => (float) $validated['monthly_amount'] * 3,
            'notes' => $validated['notes'] ?? null,
            'is_simulation' => false,
        ]);

        return back()->with('success', 'Rencana anggaran "'.$budget->category.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($budget->project_id === $project->id, 403);

        $budget->delete();

        return back()->with('success', 'Kategori anggaran dihapus.');
    }

    public function recommendWithAi(Request $request, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $agent = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('slug', 'ads-specialist')
            ->firstOrFail();

        $prompt = 'Berdasarkan rencana anggaran, realisasi pengeluaran, dan performa iklan/KPI aktual di database proyek ini, berikan rekomendasi penyesuaian alokasi anggaran bulan berikutnya agar efisiensi dan ROAS meningkat. Sertakan alasan jelas dan pastikan ada catatan persetujuan pemilik.';

        $result = $aiManager->runAgent($project, $agent, $request->user(), $prompt, [], 'budget_recommendation');

        if ($result['success']) {
            Approval::query()->create([
                'project_id' => $project->id,
                'division_id' => $agent->division_id,
                'ai_agent_id' => $agent->id,
                'requested_by' => $request->user()->id,
                'type' => 'budget',
                'title' => 'Rekomendasi Alokasi Anggaran dari '.$agent->name,
                'summary' => 'Usulan optimasi anggaran berdasarkan realisasi & performa aktual (wajib persetujuan pemilik).',
                'payload_content' => $result['content'],
                'status' => 'pending',
            ]);
            $agent->update(['status' => 'waiting_approval']);
        }

        return back()
            ->with('ai_budget_recommendation', $result['content'])
            ->with($result['success'] ? 'success' : 'error', $result['success']
                ? 'Rekomendasi anggaran dibuat dan diajukan ke Approval Center untuk persetujuan Anda.'
                : ($result['error'] ?? 'Gagal menghasilkan rekomendasi anggaran.'));
    }

    public function expensesIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $query = Expense::query()
            ->where('project_id', $project->id)
            ->with(['budget:id,category', 'division:id,short_name,color_hex', 'user:id,name']);

        if ($divisionId = $request->integer('division_id')) {
            $query->where('division_id', $divisionId);
        }
        if ($budgetId = $request->integer('budget_id')) {
            $query->where('budget_id', $budgetId);
        }

        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->paginate(20)->withQueryString();
        $budgets = Budget::query()->where('project_id', $project->id)->orderBy('category')->get();
        $divisions = Division::query()->where('project_id', $project->id)->orderBy('sort_order')->get();
        $totalExpenses = (float) Expense::query()->where('project_id', $project->id)->sum('amount');
        $totalBudget3Mo = (float) Budget::query()->where('project_id', $project->id)->sum('three_month_amount');

        return view('budgets.expenses', compact('expenses', 'budgets', 'divisions', 'totalExpenses', 'totalBudget3Mo', 'project'));
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'budget_id' => ['nullable', 'integer', 'exists:budgets,id'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'expense_date' => ['required', 'date'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $budget = ! empty($validated['budget_id'])
            ? Budget::query()->where('project_id', $project->id)->find($validated['budget_id'])
            : null;

        $receiptPath = $request->hasFile('receipt')
            ? $request->file('receipt')->store('receipts/'.$project->id, 'public')
            : null;

        Expense::query()->create([
            'project_id' => $project->id,
            'budget_id' => $budget?->id,
            'division_id' => $validated['division_id'] ?? $budget?->division_id,
            'user_id' => $request->user()->id,
            'expense_date' => $validated['expense_date'],
            'category' => ($validated['category'] ?? null) ?: ($budget?->category ?? 'Operasional Marketing'),
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? 'Transfer / QRIS',
            'receipt_path' => $receiptPath,
            'approval_status' => 'approved',
            'notes' => $validated['notes'] ?? null,
            'is_simulation' => false,
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat dan realisasi anggaran diperbarui.');
    }

    public function destroyExpense(Request $request, Expense $expense): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($expense->project_id === $project->id, 403);

        $expense->delete();

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
