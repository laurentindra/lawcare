@extends('layouts.client')

@section('title', $legalCase->title)
@section('breadcrumb', 'My Cases / ' . $legalCase->case_number)

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <a href="{{ route('client.cases') }}" class="text-[13px] font-semibold text-navy-700 hover:underline">← Back to My Cases</a>
        <h1 class="t-page mt-1">{{ $legalCase->title }}</h1>
        <p class="text-sm text-mute">{{ $legalCase->case_number }} · {{ $legalCase->category }} · {{ $legalCase->jurisdiction }}</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <!-- Left: Summary, Timeline & Linked Docs -->
        <div class="space-y-5">
            <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
                <h2 class="font-bold text-navy-900 mb-2">Case Summary & Facts</h2>
                <p class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $legalCase->description ?: 'Belum ada deskripsi kasus.' }}</p>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-xl bg-paper p-3.5 text-xs">
                    <div><span class="text-mute block">Next Action</span><strong class="text-navy-900">{{ $legalCase->next_action ?: '-' }}</strong></div>
                    <div><span class="text-mute block">Deadline</span><strong class="text-navy-900">{{ optional($legalCase->next_deadline)->format('d M Y') ?? '-' }}</strong></div>
                    <div><span class="text-mute block">Progress</span><strong class="text-navy-900">{{ $legalCase->progress }}%</strong></div>
                </div>
            </div>

            <!-- Timeline Notes -->
            <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
                <h2 class="font-bold text-navy-900 mb-4">Case Timeline & Notes</h2>
                <form method="POST" action="{{ route('client.cases.notes.store', $legalCase) }}" class="mb-5 rounded-xl bg-paper p-4 space-y-3 text-sm">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input type="text" name="title" required placeholder="Judul catatan / milestone..." class="h-10 sm:col-span-2 rounded-xl border border-line bg-white px-3.5 text-sm">
                        <select name="type" class="h-10 rounded-xl border border-line bg-white px-3 text-sm">
                            <option value="update">Update</option>
                            <option value="milestone">Milestone</option>
                            <option value="note">Note</option>
                        </select>
                    </div>
                    <textarea name="body" rows="2" placeholder="Detail perkembangan perkara..." class="w-full rounded-xl border border-line bg-white p-3 text-sm"></textarea>
                    <button class="h-9 rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white hover:bg-navy-700">+ Add Timeline Entry</button>
                </form>

                <div class="space-y-3">
                    @forelse($legalCase->notes as $note)
                        <div class="border-l-2 border-gold-400 pl-4 py-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-navy-50 px-2 py-0.5 text-[10px] font-bold uppercase text-navy-900">{{ $note->type }}</span>
                                <span class="text-xs text-mute">{{ $note->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="mt-1 text-sm font-bold text-navy-900">{{ $note->title }}</p>
                            @if($note->body)<p class="mt-0.5 text-xs text-ink">{{ $note->body }}</p>@endif
                        </div>
                    @empty
                        <p class="text-xs text-mute">Belum ada catatan timeline.</p>
                    @endforelse
                </div>
            </div>

            <!-- Linked Documents -->
            <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-bold text-navy-900">Linked Documents ({{ $legalCase->documents->count() }})</h2>
                    <a href="{{ route('client.documents', ['legal_case_id' => $legalCase->id]) }}" class="text-xs font-semibold text-navy-700 hover:underline">Upload in Vault →</a>
                </div>
                @forelse($legalCase->documents as $doc)
                    <div class="flex items-center justify-between py-2.5 border-b border-line last:border-0 text-sm">
                        <div>
                            <p class="font-semibold text-navy-900">{{ $doc->title }}</p>
                            <p class="text-xs text-mute">{{ $doc->file_name }} · {{ ucfirst($doc->category) }}</p>
                        </div>
                        <a href="{{ route('client.documents.download', $doc) }}" class="rounded-xl border border-line px-3 py-1.5 text-xs font-semibold text-navy-900 hover:bg-navy-50">Download</a>
                    </div>
                @empty
                    <p class="text-xs text-mute">Belum ada dokumen yang ditautkan ke kasus ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Right: Edit & Delete Case -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">Update Case Status</h2>
            <form method="POST" action="{{ route('client.cases.update', $legalCase) }}" class="space-y-3 text-sm">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Judul</label>
                    <input type="text" name="title" value="{{ $legalCase->title }}" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Kategori</label>
                    <input type="text" name="category" value="{{ $legalCase->category }}" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Status</label>
                        <select name="status" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            @foreach(['draft','open','in_progress','resolved','closed'] as $st)
                                <option value="{{ $st }}" @selected($legalCase->status === $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Prioritas</label>
                        <select name="priority" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            @foreach(['low','medium','high'] as $pr)
                                <option value="{{ $pr }}" @selected($legalCase->priority === $pr)>{{ ucfirst($pr) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Progress (0 - 100%)</label>
                    <input type="number" name="progress" min="0" max="100" value="{{ $legalCase->progress }}" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Next Action</label>
                    <input type="text" name="next_action" value="{{ $legalCase->next_action }}" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Deadline</label>
                    <input type="date" name="next_deadline" value="{{ optional($legalCase->next_deadline)->format('Y-m-d') }}" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl border border-line p-3 text-sm">{{ $legalCase->description }}</textarea>
                </div>
                <button class="h-10 w-full rounded-xl bg-navy-900 font-semibold text-white hover:bg-navy-700">Save Changes</button>
            </form>

            <form method="POST" action="{{ route('client.cases.destroy', $legalCase) }}" onsubmit="return confirm('Hapus kasus ini secara permanen?')" class="mt-4 pt-4 border-t border-line">
                @csrf @method('DELETE')
                <button class="h-9 w-full rounded-xl border border-red-200 text-xs font-semibold text-red-600 hover:bg-red-50">Delete Case</button>
            </form>
        </div>
    </div>
</div>
@endsection