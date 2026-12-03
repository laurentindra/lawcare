@extends('layouts.admin')

@section('title', 'AI Knowledge Management — Admin Console')
@section('breadcrumb', 'AI Knowledge Management')

@section('content')
@php
    $tab = $tab ?? request('tab', 'sources');

    $statusMeta = [
        'active'  => ['label' => 'Active',  'badge' => 'bg-green-50 text-green-700'],
        'syncing' => ['label' => 'Syncing', 'badge' => 'bg-azure-100 text-navy-700'],
        'paused'  => ['label' => 'Paused',  'badge' => 'bg-slate-100 text-slate-600'],
    ];
@endphp

<style>
    .ai-stats-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (min-width: 640px) {
        .ai-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .ai-stats-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
</style>

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">AI Knowledge Management</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Control the sources and references that ground AI answers, and monitor response quality.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <form action="{{ route('admin.ai-knowledge.reindex') }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit"
                        class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                        <path d="M21 3v5h-5"></path>
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                        <path d="M8 16H3v5"></path>
                    </svg>
                    Re-index
                </button>
            </form>

            <button type="button"
                    onclick="openAddSourceModal()"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="M12 5v14"></path>
                </svg>
                Add source
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="ai-stats-grid mb-5">
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                    <path d="M3 5V19A9 3 0 0 0 21 19V5"></path>
                    <path d="M3 12A9 3 0 0 0 21 12"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Indexed documents</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['indexed_documents'] }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-green-50 text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Answers with citations</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['citations_rate'] }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 22V4a1 1 0 0 1 .4-.8A6 6 0 0 1 8 2c3 0 5 2 7.333 2q2 0 3.067-.8A1 1 0 0 1 20 4v10a1 1 0 0 1-.4.8A6 6 0 0 1 16 16c-3 0-5-2-8-2a6 6 0 0 0-4 1.528"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Flagged responses</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['flagged_count'] }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 8V4H8"></path>
                    <rect width="16" height="12" x="4" y="8" rx="2"></rect>
                    <path d="M2 14h2"></path>
                    <path d="M20 14h2"></path>
                    <path d="M15 13v2"></path>
                    <path d="M9 13v2"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Avg. confidence shown</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['avg_confidence'] }}</p>
            </div>
        </div>
    </div>

    <!-- Main Card with 3 Tabs -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.ai-knowledge', ['tab' => 'sources']) }}"
               role="tab"
               aria-selected="{{ $tab === 'sources' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'sources' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Sources
                @if ($tab === 'sources')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.ai-knowledge', ['tab' => 'references']) }}"
               role="tab"
               aria-selected="{{ $tab === 'references' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'references' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                References
                @if ($tab === 'references')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.ai-knowledge', ['tab' => 'quality']) }}"
               role="tab"
               aria-selected="{{ $tab === 'quality' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'quality' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Response quality
                @if ($tab === 'quality')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        @if ($tab === 'sources')
            <!-- Tab 1: Sources -->
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Source</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Documents</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Last updated</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Enabled</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sources as $src)
                            @php
                                $sMeta     = $statusMeta[$src->status] ?? $statusMeta['active'];
                                $isEnabled = (bool) ($src->enabled ?? false);
                            @endphp
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle">
                                    <div>
                                        <b class="text-navy-900">{{ $src->name }}</b>
                                        <p class="text-xs text-mute">{{ $src->type }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle font-medium text-navy-900">
                                    {{ number_format((int) $src->documents_count, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 align-middle text-navy-900">{{ $src->updated_label }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sMeta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $sMeta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <form action="{{ route('admin.ai-knowledge.sources.toggle', $src->id) }}" method="POST" class="inline-flex">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    role="switch"
                                                    aria-checked="{{ $isEnabled ? 'true' : 'false' }}"
                                                    aria-label="{{ $src->name }}"
                                                    style="background-color: {{ $isEnabled ? '#1e293b' : '#cbd5e1' }};"
                                                    class="relative h-6 w-11 shrink-0 rounded-full transition">
                                                <span style="left: {{ $isEnabled ? '22px' : '2px' }};"
                                                      class="absolute top-0.5 h-5 w-5 rounded-full bg-white shadow transition-all"></span>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.ai-knowledge.sources.destroy', $src->id) }}" method="POST" onsubmit="return confirm('Remove this knowledge source?');" class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-mute hover:text-red-700">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 3rem 1rem; text-align: center;" class="text-sm text-mute">
                                    No AI knowledge sources configured yet. Click <strong>+ Add source</strong> to connect a legal database or editorial guide.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @elseif ($tab === 'references')
            <!-- Tab 2: References -->
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Reference Code</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Title</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Category</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Origin</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($references as $ref)
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="whitespace-nowrap px-4 py-3.5 align-middle font-semibold text-gold-600">{{ $ref->code }}</td>
                                <td class="px-4 py-3.5 align-middle font-bold text-navy-900">{{ $ref->title }}</td>
                                <td class="px-4 py-3.5 align-middle text-navy-900">{{ $ref->category }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center rounded-full bg-navy-50 px-2.5 py-0.5 text-xs font-semibold text-navy-800">
                                        {{ $ref->origin }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle text-mute">{{ $ref->updated }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 3rem 1rem; text-align: center;" class="text-sm text-mute">
                                    No ground-truth references available yet. Add regulations in <a href="{{ route('admin.library') }}" class="font-semibold text-navy-800 underline">Legal Library Management</a> or publish articles in <a href="{{ route('admin.news') }}" class="font-semibold text-navy-800 underline">News Management</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- Tab 3: Response quality -->
            <div style="padding: 3rem 1.5rem; text-align: center;">
                <p class="font-bold text-navy-900">No flagged AI responses</p>
                <p class="mx-auto mt-1 max-w-md text-sm text-mute">
                    All AI legal assistant answers are grounded against enabled knowledge sources. Flagged responses or low-confidence answers will appear here for admin review.
                </p>
            </div>
        @endif
    </div>
</div>

<!-- Modal: Add source -->
<div id="add-source-modal"
     onclick="if (event.target === this) closeAddSourceModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 34rem; max-height: calc(100vh - 2rem); overflow: hidden;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <div style="flex: 0 0 auto;" class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-lg font-bold text-navy-900">Add knowledge source</h2>
            <button type="button" onclick="closeAddSourceModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.ai-knowledge.sources.store') }}" method="POST"
              style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf

            <div style="flex: 1 1 auto; min-height: 0; overflow-y: auto;" class="scroll-thin space-y-4 px-6 py-5">
                <div>
                    <label class="block text-xs font-semibold text-navy-900">Source name</label>
                    <input type="text" name="name" required placeholder="e.g. National Legal Database: Peraturan Perundang-undangan" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Category / Type</label>
                        <select name="type" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="Official">Official</option>
                            <option value="Case law">Case law</option>
                            <option value="Editorial">Editorial</option>
                            <option value="Internal Policy">Internal Policy</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Documents count</label>
                        <input type="number" name="documents_count" min="0" value="0" required class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Initial status</label>
                        <select name="status" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="active" selected>Active</option>
                            <option value="syncing">Syncing</option>
                            <option value="paused">Paused</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Endpoint / Reference URL</label>
                        <input type="text" name="source_url" placeholder="https://peraturan.go.id" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>
            </div>

            <div style="flex: 0 0 auto;" class="flex items-center justify-end gap-2.5 border-t border-line bg-white px-6 py-4">
                <button type="button" onclick="closeAddSourceModal()" class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">Save source</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function mountAiKnowledgeModalToBody() {
    const el = document.getElementById('add-source-modal');
    if (el && el.parentElement !== document.body) {
        document.body.appendChild(el);
    }
}

document.addEventListener('DOMContentLoaded', mountAiKnowledgeModalToBody);

function openAddSourceModal() {
    mountAiKnowledgeModalToBody();
    document.getElementById('add-source-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeAddSourceModal() {
    document.getElementById('add-source-modal').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeAddSourceModal();
    }
});
</script>
@endpush