@extends('layouts.app')

@section('title', 'My Tasks — 93 Tugas')

@section('content')
    <x-page-header
        title="Daftar Tugas Proyek (93 Tugas Framework)"
        subtitle="Seluruh 93 tugas Digital Marketing warung makan terbagi ke 7 divisi. Klik 'Bantu Saya dengan AI' pada tugas mana saja untuk mendapat draf dari AI Agent."
    >
        <button type="button" onclick="document.getElementById('modal-add-task').classList.remove('hidden')" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-500 transition cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Tambah Tugas
        </button>
    </x-page-header>

    @include('partials.tabs-tasks')

    <!-- Summary Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-5">
        <div class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3">
            <p class="text-[11px] text-slate-400">Total Tugas</p>
            <p class="mt-1 font-mono text-lg font-bold text-white">{{ $summary['total'] }} <span class="text-xs font-normal text-blue-400">({{ $summary['percent'] }}%)</span></p>
        </div>
        <div class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3">
            <p class="text-[11px] text-slate-400">Selesai</p>
            <p class="mt-1 font-mono text-lg font-bold text-emerald-400">{{ $summary['selesai'] }}</p>
        </div>
        <div class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3">
            <p class="text-[11px] text-slate-400">Proses</p>
            <p class="mt-1 font-mono text-lg font-bold text-blue-400">{{ $summary['proses'] }}</p>
        </div>
        <div class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3">
            <p class="text-[11px] text-slate-400">Terkendala</p>
            <p class="mt-1 font-mono text-lg font-bold text-rose-400">{{ $summary['terkendala'] }}</p>
        </div>
        <div class="rounded-xl border border-[#243253] bg-[#11182C] px-4 py-3">
            <p class="text-[11px] text-slate-400">Belum Mulai</p>
            <p class="mt-1 font-mono text-lg font-bold text-slate-300">{{ $summary['belum_mulai'] }}</p>
        </div>
    </div>

    <!-- Quick Filter Pill for AI Results -->
    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs">
        <a href="{{ route('tasks.index') }}" class="rounded-xl border px-3.5 py-1.5 font-semibold {{ ! request()->boolean('has_ai') ? 'border-blue-500 bg-blue-600/20 text-white' : 'border-[#243253] bg-[#11182C] text-slate-300' }}">
            Semua Tugas ({{ $summary['total'] }})
        </a>
        <a href="{{ route('tasks.index', ['has_ai' => 1]) }}" class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-1.5 font-semibold {{ request()->boolean('has_ai') ? 'border-violet-500 bg-violet-600/20 text-violet-200' : 'border-violet-500/35 bg-violet-500/10 text-violet-300 hover:bg-violet-600/20' }}">
            <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
            Sudah Ada Hasil AI ({{ $summary['with_ai_result'] }})
        </a>
        <a href="{{ route('ai-results.index') }}" class="ml-auto text-xs font-semibold text-violet-300 hover:underline">
            Buka Galeri Semua Hasil AI →
        </a>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('tasks.index') }}" class="mb-5 rounded-2xl border border-[#243253] bg-[#11182C] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode T-001 atau nama tugas..." class="lg:col-span-2 rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
        <select name="division" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-xs text-white">
            <option value="">Semua Divisi</option>
            @foreach($divisions as $d)
                <option value="{{ $d->id }}" @selected(request('division') == $d->id)>{{ $d->code }} — {{ $d->short_name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-xs text-white">
            <option value="">Semua Status</option>
            @foreach(\App\Models\Task::STATUSES as $k => $lbl)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="week" class="rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2 text-xs text-white">
            <option value="">Semua Minggu</option>
            @for($w = 1; $w <= 12; $w++)
                <option value="{{ $w }}" @selected(request('week') == $w)>Minggu ke-{{ $w }}</option>
            @endfor
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-500 cursor-pointer">Filter</button>
            <a href="{{ route('tasks.index') }}" class="rounded-xl border border-[#243253] bg-[#18233D] px-3 py-2 text-xs text-slate-300 hover:text-white">Reset</a>
        </div>
    </form>

    <!-- Tasks Table -->
    <div class="rounded-2xl border border-[#243253] bg-[#11182C] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#243253] bg-[#0D1426] text-[11px] font-semibold text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Tugas & Output yang Diharapkan</th>
                        <th class="px-4 py-3">Divisi</th>
                        <th class="px-4 py-3">Minggu / Frek</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1E2B48]">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-[#18233D]/50 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-blue-400 whitespace-nowrap">
                                <a href="{{ route('tasks.show', $task) }}" class="hover:underline">{{ $task->code }}</a>
                            </td>
                            <td class="px-4 py-3 max-w-md">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-white hover:text-blue-300">{{ $task->title }}</a>
                                    @if(! empty($task->ai_draft_output))
                                        <span class="inline-flex items-center gap-1 rounded-full border border-violet-500/40 bg-violet-500/15 px-2 py-0.5 text-[10px] font-bold text-violet-300">
                                            ✨ Hasil AI Tersedia
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-400 line-clamp-1">Output: {{ $task->expected_output }}</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-200">
                                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $task->division?->color_hex }}"></span>
                                    {{ $task->division?->short_name }}
                                </span>
                                <span class="block text-[10px] text-slate-500">{{ $task->pic_name }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-mono text-white">Minggu {{ $task->target_week }}</span>
                                <span class="block text-[10px] text-slate-400">{{ $task->frequency }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <form method="POST" action="{{ route('tasks.status', $task) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="rounded-lg border border-[#243253] bg-[#0D1426] px-2.5 py-1 text-[11px] font-medium text-white focus:border-blue-500">
                                        @foreach(\App\Models\Task::STATUSES as $k => $lbl)
                                            <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if(! empty($task->ai_draft_output))
                                        <a href="{{ route('tasks.show', $task) }}#hasil-ai" class="inline-flex items-center gap-1 rounded-lg bg-violet-600 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-violet-500 transition">
                                            <i data-lucide="eye" class="h-3 w-3"></i>
                                            Lihat Hasil AI
                                        </a>
                                    @elseif($task->aiAgent)
                                        <a href="{{ route('agents.chat', ['agentSlug' => $task->aiAgent->slug, 'task_id' => $task->id]) }}" class="inline-flex items-center gap-1 rounded-lg border border-violet-500/40 bg-violet-600/15 px-2.5 py-1.5 text-[11px] font-semibold text-violet-200 hover:bg-violet-600 hover:text-white transition">
                                            <i data-lucide="sparkles" class="h-3 w-3"></i>
                                            Bantu AI
                                        </a>
                                    @endif
                                    <a href="{{ route('tasks.show', $task) }}" class="rounded-lg border border-[#243253] bg-[#18233D] px-2.5 py-1.5 text-[11px] text-slate-200 hover:text-white">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6">
                                <x-empty-state icon="search" title="Tugas tidak ditemukan" description="Coba ubah kata kunci atau reset filter divisi dan minggu." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tasks->hasPages())
            <div class="border-t border-[#243253] px-4 py-3">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Tugas -->
    <div id="modal-add-task" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg rounded-2xl border border-[#243253] bg-[#11182C] p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-white">Tambah Tugas Proyek</h2>
                <button type="button" onclick="document.getElementById('modal-add-task').classList.add('hidden')" class="text-slate-400 hover:text-white cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Nama Tugas</label>
                    <input type="text" name="title" required placeholder="Contoh: Promo khusus akhir pekan" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Divisi</label>
                        <select name="division_id" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                            @foreach($divisions as $d)
                                <option value="{{ $d->id }}">{{ $d->code }} — {{ $d->short_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Target Minggu (1–12)</label>
                        <input type="number" name="target_week" min="1" max="12" value="6" required class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Frekuensi</label>
                        <select name="frequency" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                            <option value="Sekali">Sekali</option>
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Berkala">Berkala</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Prioritas</label>
                        <select name="priority" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                            <option value="tinggi">Tinggi</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="rendah">Rendah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Tenggat Waktu</label>
                        <input type="date" name="due_date" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3 py-2.5 text-white">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2 text-white"></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Output yang Diharapkan</label>
                    <input type="text" name="expected_output" placeholder="Contoh: 1 poster promo + 1 caption siap tayang" class="w-full rounded-xl border border-[#243253] bg-[#0D1426] px-3.5 py-2.5 text-white">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-task').classList.add('hidden')" class="rounded-xl border border-[#243253] px-4 py-2 text-slate-300 hover:text-white cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-500 cursor-pointer">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>
@endsection
