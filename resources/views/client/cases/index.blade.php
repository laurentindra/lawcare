@extends('layouts.client')

@section('title', 'My Cases')
@section('breadcrumb', 'My Cases')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">My Cases</h1>
        <p class="text-sm text-mute mt-1">Pantau progres, deadline, dokumen, dan timeline seluruh perkara hukum kamu.</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <!-- Left: Case List -->
        <div class="space-y-4">
            <form method="GET" class="rounded-2xl border border-line bg-white p-4 shadow-card flex flex-wrap gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, nomor kasus, kategori..." class="h-10 flex-1 min-w-[200px] rounded-xl border border-line px-3.5 text-sm focus:border-navy-400 focus:outline-none">
                <select name="status" class="h-10 rounded-xl border border-line px-3 text-sm">
                    <option value="all">All Status</option>
                    @foreach(['draft','open','in_progress','resolved','closed'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
                <button class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white hover:bg-navy-700">Filter</button>
            </form>

            @forelse($cases as $case)
                <div class="rounded-2xl border border-line bg-white p-5 shadow-card hover:border-navy-300 transition">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-mono text-mute">{{ $case->case_number }}</span>
                                <span class="rounded-full bg-paper px-2.5 py-0.5 font-semibold text-navy-900">{{ $case->category }}</span>
                                <span class="rounded-full px-2.5 py-0.5 font-bold {{ $case->priority === 'high' ? 'bg-red-100 text-red-700' : ($case->priority === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700') }}">
                                    {{ ucfirst($case->priority) }}
                                </span>
                            </div>
                            <a href="{{ route('client.cases.show', $case) }}" class="mt-1.5 block text-base font-bold text-navy-900 hover:underline">{{ $case->title }}</a>
                            <p class="mt-1 text-xs text-mute">{{ \Illuminate\Support\Str::limit($case->description, 140) }}</p>
                        </div>
                        <span class="rounded-full bg-navy-900 px-3 py-1 text-[11px] font-bold uppercase text-white">{{ str_replace('_', ' ', $case->status) }}</span>
                    </div>

                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-mute mb-1">
                            <span>Case Progress</span><span class="font-bold text-navy-900">{{ $case->progress }}%</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-navy-50">
                            <div class="h-full rounded-full bg-gold-400" style="width: {{ $case->progress }}%"></div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-line flex flex-wrap items-center justify-between gap-2 text-xs text-mute">
                        <span>{{ $case->notes_count }} Timeline · {{ $case->documents_count }} Docs · Deadline: {{ optional($case->next_deadline)->format('d M Y') ?? '-' }}</span>
                        <a href="{{ route('client.cases.show', $case) }}" class="font-bold text-navy-900 hover:underline">Open Case Detail →</a>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-line bg-white p-10 text-center text-sm text-mute shadow-card">
                    Belum ada kasus yang tercatat. Buat kasus baru melalui formulir di sebelah kanan.
                </div>
            @endforelse
        </div>

        <!-- Right: Create Case Form -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">+ Open New Case</h2>
            <form method="POST" action="{{ route('client.cases.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Judul Kasus *</label>
                    <input type="text" name="title" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Contoh: Sengketa Pesangon PHK">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Kategori *</label>
                        <select name="category" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            @foreach(['Employment Law','Property & Tenancy','Corporate & Contracts','Family Law','Consumer Protection','Criminal','Other'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Prioritas *</label>
                        <select name="priority" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Yurisdiksi</label>
                    <input type="text" name="jurisdiction" value="Republik Indonesia" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Ringkasan Kronologi</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl border border-line p-3 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Langkah Berikutnya</label>
                    <input type="text" name="next_action" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Kirim surat somasi pertama">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Target Deadline</label>
                    <input type="date" name="next_deadline" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                @if($aiConversations->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Tautkan Ringkasan AI (Opsional)</label>
                        <select name="ai_conversation_id" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="">-- Tidak ditautkan --</option>
                            @foreach($aiConversations as $chat)
                                <option value="{{ $chat->id }}">{{ $chat->title ?? 'Conversation #'.$chat->id }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <button type="submit" class="h-10 w-full rounded-xl bg-navy-900 font-semibold text-white hover:bg-navy-700">Create Case</button>
            </form>
        </div>
    </div>
</div>
@endsection