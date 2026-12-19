<?php

namespace App\Http\Controllers;

use App\Models\AiAgent;
use App\Models\Approval;
use App\Models\Content;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskHistory;
use App\Services\AI\AIManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiChatController extends Controller
{
    public function agentChat(Request $request, string $agentSlug): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $agent = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('slug', $agentSlug)
            ->with('division')
            ->firstOrFail();

        $taskId = $request->integer('task_id') ?: null;
        $task = $taskId ? Task::query()->where('project_id', $project->id)->find($taskId) : null;
        $prefillPrompt = $request->string('prompt')->toString();

        if ($task) {
            $conversation = Conversation::query()->firstOrCreate(
                [
                    'project_id' => $project->id,
                    'user_id' => $request->user()->id,
                    'ai_agent_id' => $agent->id,
                    'task_id' => $task->id,
                ],
                [
                    'title' => 'Bantuan Tugas '.$task->code.': '.mb_strimwidth($task->title, 0, 110, '...'),
                    'last_message_at' => now(),
                ]
            );
            if ($prefillPrompt === '') {
                $prefillPrompt = "Tolong bantu saya mengerjakan tugas {$task->code} ({$task->title}). Output yang diharapkan: {$task->expected_output}. Berikan draf siap pakai untuk {$project->name}.";
            }
        } else {
            $conversation = Conversation::query()
                ->where('project_id', $project->id)
                ->where('user_id', $request->user()->id)
                ->where('ai_agent_id', $agent->id)
                ->latest('last_message_at')
                ->first();

            if (! $conversation) {
                $conversation = Conversation::query()->create([
                    'project_id' => $project->id,
                    'user_id' => $request->user()->id,
                    'ai_agent_id' => $agent->id,
                    'title' => 'Percakapan dengan '.$agent->name,
                    'last_message_at' => now(),
                ]);
            }
        }

        return $this->renderChat($project, $agent, $conversation, $request->user()->id, $prefillPrompt);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($conversation->project_id === $project->id, 403);
        abort_unless($conversation->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $agent = $conversation->aiAgent()->with('division')->firstOrFail();

        return $this->renderChat($project, $agent, $conversation, $request->user()->id, '');
    }

    public function startNew(Request $request, string $agentSlug): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $agent = AiAgent::query()
            ->where('project_id', $project->id)
            ->where('slug', $agentSlug)
            ->firstOrFail();

        $conversation = Conversation::query()->create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'ai_agent_id' => $agent->id,
            'title' => 'Sesi Baru — '.$agent->name.' ('.now()->format('d M H:i').')',
            'last_message_at' => now(),
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function sendMessage(Request $request, Conversation $conversation, AIManagerService $aiManager): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($conversation->project_id === $project->id, 403);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:4000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,txt,csv,doc,docx', 'max:4096'],
        ], [
            'content.required' => 'Tuliskan pesan atau instruksi untuk AI Agent terlebih dahulu.',
        ]);

        $agent = $conversation->aiAgent()->firstOrFail();
        $task = $conversation->task_id ? Task::query()->find($conversation->task_id) : null;

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments/'.$project->id, 'public');
        }

        // Load recent history before saving new prompt
        $history = $conversation->messages()
            ->latest('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->map(fn (Message $m): array => [
                'role' => $m->sender_type === 'assistant' ? 'assistant' : 'user',
                'content' => $m->content,
            ])
            ->values()
            ->all();

        $userMessageContent = $validated['content'];
        if ($attachmentPath) {
            $userMessageContent .= "\n[Lampiran file diunggah: ".basename($attachmentPath).']';
        }

        Message::query()->create([
            'project_id' => $project->id,
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
            'attachment_path' => $attachmentPath,
        ]);

        if ($conversation->messages()->count() <= 1 && ! $task) {
            $conversation->update([
                'title' => mb_strimwidth($validated['content'], 0, 90, '...'),
            ]);
        }

        $result = $aiManager->runAgent(
            $project,
            $agent,
            $request->user(),
            $userMessageContent,
            $history,
            $task ? 'task_assistance' : 'chat',
            $conversation,
            $task
        );

        Message::query()->create([
            'project_id' => $project->id,
            'conversation_id' => $conversation->id,
            'sender_type' => 'assistant',
            'ai_agent_id' => $agent->id,
            'content' => $result['content'],
            'provider' => $result['provider'],
            'model' => $result['model'],
            'tokens_used' => ($result['ai_run']->prompt_tokens ?? 0) + ($result['ai_run']->completion_tokens ?? 0),
        ]);

        // Automatically attach AI draft output to the linked task (never auto-marks as Selesai)
        if ($task && $result['success']) {
            $oldStatus = $task->status;
            $newStatus = $task->status === 'belum_mulai' ? 'proses' : $task->status;
            $task->update([
                'ai_draft_output' => $result['content'],
                'status' => $newStatus,
            ]);

            TaskHistory::query()->create([
                'project_id' => $project->id,
                'task_id' => $task->id,
                'user_id' => $request->user()->id,
                'ai_agent_id' => $agent->id,
                'action' => 'ai_output_generated',
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => 'Hasil kerja otomatis disimpan oleh '.$agent->name.'. Menunggu pemeriksaan pengguna sebelum ditandai Selesai.',
            ]);
        }

        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('chat.show', $conversation)
            ->with($result['success'] ? 'success' : 'warning', $result['success']
                ? $agent->name.' selesai membuat hasil kerja'.($task ? ' dan menyimpannya ke tugas '.$task->code.'.' : '.')
                : 'AI sedang mengalami kendala koneksi. Lihat detail pada ruang chat.');
    }

    public function saveMessageAction(Request $request, Message $message): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($message->project_id === $project->id, 403);

        $validated = $request->validate([
            'action_type' => ['required', 'in:save_content,save_approval,create_task,save_to_linked_task'],
            'title' => ['nullable', 'string', 'max:200'],
            'edited_content' => ['nullable', 'string', 'max:15000'],
        ]);

        $conversation = $message->conversation()->with('aiAgent.division')->firstOrFail();
        $agent = $conversation->aiAgent;
        $division = $agent?->division;
        $body = trim((string) (($validated['edited_content'] ?? null) ?: $message->content));
        $title = trim((string) (($validated['title'] ?? null) ?: 'Hasil Kerja '.$agent?->name.' — '.now()->format('d M Y')));

        if ($validated['action_type'] === 'save_content') {
            Content::query()->create([
                'project_id' => $project->id,
                'division_id' => $division?->id,
                'ai_agent_id' => $agent?->id,
                'user_id' => $request->user()->id,
                'title' => $title,
                'platform' => 'Instagram',
                'content_type' => 'Caption',
                'pillar' => 'Menu & Produk',
                'tone' => 'santai',
                'body' => $body,
                'status' => 'draft',
            ]);

            return back()->with('success', 'Hasil AI disimpan sebagai Draft di Content Studio.');
        }

        if ($validated['action_type'] === 'save_approval') {
            Approval::query()->create([
                'project_id' => $project->id,
                'division_id' => $division?->id,
                'ai_agent_id' => $agent?->id,
                'task_id' => $conversation->task_id,
                'requested_by' => $request->user()->id,
                'type' => $agent?->is_coordinator ? 'strategy' : 'content',
                'title' => $title,
                'summary' => 'Diajukan dari percakapan bersama '.$agent?->name,
                'payload_content' => $body,
                'metadata' => $agent?->is_coordinator ? ['spawn_coordination_tasks' => true] : null,
                'status' => 'pending',
            ]);
            $agent?->update(['status' => 'waiting_approval']);

            return back()->with('success', 'Hasil AI dikirim ke Approval Center untuk ditinjau & disetujui.');
        }

        if ($validated['action_type'] === 'save_to_linked_task' && $conversation->task_id) {
            $task = Task::query()->where('project_id', $project->id)->find($conversation->task_id);
            if ($task) {
                $task->update([
                    'ai_draft_output' => $body,
                    'status' => $task->status === 'belum_mulai' ? 'proses' : $task->status,
                ]);
                TaskHistory::query()->create([
                    'project_id' => $project->id,
                    'task_id' => $task->id,
                    'user_id' => $request->user()->id,
                    'ai_agent_id' => $agent?->id,
                    'action' => 'ai_draft_saved',
                    'note' => 'Draf hasil dari '.$agent?->name.' disimpan ke tugas (menunggu verifikasi manual pengguna sebelum Selesai).',
                ]);

                return back()->with('success', 'Draf disimpan ke tugas '.$task->code.'. Status tidak otomatis Selesai agar Anda dapat memverifikasinya.');
            }
        }

        // Default: create_task
        $nextNum = ((int) Task::query()->where('project_id', $project->id)->max('task_number')) + 1;
        $newTask = Task::query()->create([
            'project_id' => $project->id,
            'division_id' => $division?->id ?? $project->divisions()->first()->id,
            'ai_agent_id' => $agent?->id,
            'task_number' => $nextNum,
            'code' => sprintf('T-%03d', $nextNum),
            'title' => $title,
            'description' => 'Tugas lanjutan yang dibuat dari hasil percakapan AI Agent.',
            'expected_output' => 'Eksekusi hasil rencana dari '.$agent?->name,
            'frequency' => 'Sekali',
            'pic_name' => $agent?->name ?? 'Tim',
            'assigned_user_id' => $request->user()->id,
            'target_week' => 6,
            'start_date' => now()->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'status' => 'belum_mulai',
            'priority' => 'sedang',
            'ai_draft_output' => $body,
        ]);

        return back()->with('success', 'Berhasil dijadikan tugas proyek baru: '.$newTask->code.'.');
    }

    private function renderChat(Project $project, AiAgent $agent, Conversation $conversation, int $userId, string $prefillPrompt): View
    {
        $conversations = Conversation::query()
            ->where('project_id', $project->id)
            ->where('ai_agent_id', $agent->id)
            ->where('user_id', $userId)
            ->orderByDesc('last_message_at')
            ->limit(25)
            ->get();

        $messages = $conversation->messages()->with(['user:id,name', 'aiAgent:id,name,avatar_color'])->get();
        $linkedTask = $conversation->task_id ? Task::query()->find($conversation->task_id) : null;
        $allAgents = AiAgent::query()->where('project_id', $project->id)->with('division:id,short_name,color_hex,sort_order')->get()->sortBy(fn ($a) => $a->division?->sort_order ?? 99);

        return view('chat.show', compact('project', 'agent', 'conversation', 'conversations', 'messages', 'linkedTask', 'allAgents', 'prefillPrompt'));
    }
}
