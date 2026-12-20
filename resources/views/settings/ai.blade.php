@extends('layouts.app')

@section('title', 'AI Provider Settings')

@section('content')
    <x-page-header
        title="AI Provider"
        subtitle="Kelola kunci API, model aktif, dan uji koneksi AI."
    />

    @include('settings._nav')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-6">
            <form method="POST" action="{{ route('settings.ai.update') }}" class="space-y-5 text-xs">
                @csrf @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-pearl-beige-50 mb-2">Provider Aktif</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 rounded-xl border p-3.5 cursor-pointer transition {{ $config['active_provider'] === 'gemini' ? 'border-spicy-paprika-500 bg-spicy-paprika-500/15' : 'border-charcoal-brown-800 bg-charcoal-brown-950' }}">
                            <input type="radio" name="active_provider" value="gemini" @checked($config['active_provider'] === 'gemini') class="mt-0.5 text-spicy-paprika-600">
                            <div>
                                <span class="block font-bold text-pearl-beige-50">Google Gemini</span>
                                <span class="block text-[11px] text-grey-olive-400 mt-0.5">Google AI Studio API</span>
                                <span class="mt-1 inline-block text-[10px] {{ $config['has_gemini_key'] ? 'text-emerald-400' : 'text-pearl-beige-300' }}">
                                    {{ $config['has_gemini_key'] ? 'Key: ' . $config['masked_gemini_key'] : 'Belum diatur' }}
                                </span>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 rounded-xl border p-3.5 cursor-pointer transition {{ $config['active_provider'] === 'claude' ? 'border-dark-khaki-400 bg-dark-khaki-500/15' : 'border-charcoal-brown-800 bg-charcoal-brown-950' }}">
                            <input type="radio" name="active_provider" value="claude" @checked($config['active_provider'] === 'claude') class="mt-0.5 text-dark-khaki-500">
                            <div>
                                <span class="block font-bold text-pearl-beige-50">Anthropic Claude</span>
                                <span class="block text-[11px] text-grey-olive-400 mt-0.5">Anthropic Messages API</span>
                                <span class="mt-1 inline-block text-[10px] {{ $config['has_claude_key'] ? 'text-emerald-400' : 'text-pearl-beige-300' }}">
                                    {{ $config['has_claude_key'] ? 'Key: ' . $config['masked_claude_key'] : 'Belum diatur' }}
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Google Gemini Configuration -->
                <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-spicy-paprika-300">Google Gemini</h3>
                        <button type="button" onclick="testProvider('gemini')" class="rounded-lg border border-spicy-paprika-500/40 bg-spicy-paprika-500/15 px-3 py-1 font-semibold text-spicy-paprika-300 hover:bg-spicy-paprika-600 hover:text-white cursor-pointer transition">
                            Uji Koneksi
                        </button>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">API Key Gemini</label>
                        <input type="password" id="gemini_api_key" name="gemini_api_key" autocomplete="new-password" placeholder="{{ $config['has_gemini_key'] ? 'Tersimpan (' . $config['masked_gemini_key'] . ') — kosongkan jika tidak diubah' : 'AIza...' }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                        @if($config['has_gemini_key'])
                            <label class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-rose-300 cursor-pointer"><input type="checkbox" name="clear_gemini_key" value="1"> Hapus key tersimpan</label>
                        @endif
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Model Gemini</label>
                        <input type="text" id="gemini_model" name="gemini_model" list="gemini-models" value="{{ $config['gemini_model'] }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-2 font-mono text-pearl-beige-50">
                        <datalist id="gemini-models">
                            <option value="gemini-2.5-flash">
                            <option value="gemini-2.5-pro">
                            <option value="gemini-2.0-flash">
                            <option value="gemini-1.5-flash">
                        </datalist>
                    </div>
                </div>

                <!-- Anthropic Claude Configuration -->
                <div class="rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-dark-khaki-200">Anthropic Claude</h3>
                        <button type="button" onclick="testProvider('claude')" class="rounded-lg border border-dark-khaki-500/45 bg-dark-khaki-700/60 px-3 py-1 font-semibold text-pearl-beige-100 hover:bg-dark-khaki-600 hover:text-white cursor-pointer transition">
                            Uji Koneksi
                        </button>
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">API Key Claude</label>
                        <input type="password" id="claude_api_key" name="claude_api_key" autocomplete="new-password" placeholder="{{ $config['has_claude_key'] ? 'Tersimpan (' . $config['masked_claude_key'] . ') — kosongkan jika tidak diubah' : 'sk-ant-...' }}" class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-2 text-pearl-beige-50 placeholder-grey-olive-500">
                        @if($config['has_claude_key'])
                            <label class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-rose-300 cursor-pointer"><input type="checkbox" name="clear_claude_key" value="1"> Hapus key tersimpan</label>
                        @endif
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Model Claude</label>
                        <input type="text" id="claude_model" name="claude_model" list="claude-models" value="{{ $config['claude_model'] }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-900 px-3 py-2 font-mono text-pearl-beige-50">
                        <datalist id="claude-models">
                            <option value="claude-sonnet-4-20250514">
                            <option value="claude-3-7-sonnet-20250219">
                            <option value="claude-3-5-haiku-20241022">
                        </datalist>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Temperature (0.0 – 2.0)</label>
                        <input type="number" step="0.1" min="0" max="2" name="temperature" value="{{ $config['temperature'] }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 font-mono text-pearl-beige-50">
                    </div>
                    <div>
                        <label class="block text-grey-olive-300 mb-1">Max Tokens (256 – 8192)</label>
                        <input type="number" min="256" max="8192" name="max_tokens" value="{{ $config['max_tokens'] }}" required class="w-full rounded-xl border border-charcoal-brown-800 bg-charcoal-brown-950 px-3 py-2 font-mono text-pearl-beige-50">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="rounded-xl bg-spicy-paprika-600 px-5 py-2.5 font-semibold text-white hover:bg-spicy-paprika-500 cursor-pointer transition">Simpan Konfigurasi</button>
                </div>
            </form>
        </div>

        <!-- Recent AI Runs Audit Log -->
        <div class="lg:col-span-5 rounded-2xl border border-charcoal-brown-800 bg-charcoal-brown-900 p-5 h-fit">
            <h3 class="text-sm font-bold text-pearl-beige-50 mb-3">Log Eksekusi ({{ $recentRuns->count() }})</h3>
            <div class="divide-y divide-charcoal-brown-800/75 text-xs max-h-[540px] overflow-y-auto">
                @forelse($recentRuns as $run)
                    <div class="py-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-pearl-beige-50">{{ $run->aiAgent?->name ?? 'AI' }} <span class="font-mono text-[10px] font-normal text-grey-olive-400">• {{ strtoupper($run->provider) }}</span></span>
                            <span class="text-[11px] font-medium {{ $run->status === 'completed' ? 'text-emerald-400' : 'text-rose-400' }}">{{ $run->status === 'completed' ? 'Berhasil' : $run->status }}</span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-grey-olive-400 truncate">{{ $run->prompt_summary }}</p>
                        <p class="mt-0.5 font-mono text-[10px] text-grey-olive-500">{{ $run->model }} • {{ $run->duration_ms ?? 0 }} ms • {{ $run->created_at->diffForHumans() }}</p>
                        @if($run->error_message)<p class="mt-0.5 text-[11px] text-rose-400">{{ $run->error_message }}</p>@endif
                    </div>
                @empty
                    <p class="py-6 text-center text-grey-olive-400">Belum ada log eksekusi AI.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    async function testProvider(provider) {
        const apiKey = document.getElementById(provider + '_api_key')?.value || '';
        const model = document.getElementById(provider + '_model')?.value || '';

        Swal.fire({
            title: 'Menguji Koneksi ' + (provider === 'claude' ? 'Anthropic Claude' : 'Google Gemini') + '...',
            allowOutsideClick: false,
            background: '#1b1b18',
            color: '#f3f3f1',
            didOpen: () => Swal.showLoading(),
        });

        try {
            const res = await fetch('{{ route('settings.ai.test') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ provider, api_key: apiKey, model }),
            });
            const data = await res.json();
            Swal.fire({
                icon: data.success ? 'success' : 'error',
                title: data.success ? 'Koneksi Berhasil' : 'Koneksi Gagal',
                text: `${data.message} (${data.latency_ms ?? 0} ms)`,
                background: '#1b1b18',
                color: '#f3f3f1',
                confirmButtonColor: '#b44418',
            });
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menghubungi server pengujian.', background: '#1b1b18', color: '#f3f3f1', confirmButtonColor: '#b44418' });
        }
    }
</script>
@endpush
