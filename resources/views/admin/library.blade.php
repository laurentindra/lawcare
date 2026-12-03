@extends('layouts.admin')

@section('title', 'Legal Library Management — Admin Console')
@section('breadcrumb', 'Legal Library Management')

@section('content')
@php
    $tab    = $tab ?? request('tab', 'regulations');
    $source = $source ?? request('source', '');

    $statusMeta = [
        'active'     => ['label' => 'Berlaku',                   'badge' => 'bg-green-50 text-green-700'],
        'amended'    => ['label' => 'Diubah',                    'badge' => 'bg-orange-50 text-orange-700'],
        'revoked'    => ['label' => 'Dicabut',                   'badge' => 'bg-red-50 text-red-700'],
        'unverified' => ['label' => 'Status belum terverifikasi', 'badge' => 'bg-slate-100 text-slate-600'],
    ];

    $categories = [
        'Undang-Undang',
        'UUD 1945',
        'Peraturan Pemerintah',
        'Peraturan Presiden',
        'Peraturan Menteri',
        'Peraturan Daerah',
        'KUHP',
        'KUHPerdata',
    ];
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Legal Library Management</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Add regulations, update legal status and manage official sources.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button"
                    onclick="openAddRegulationModal()"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="M12 5v14"></path>
                </svg>
                Add regulation
            </button>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: Regulations / Official sources -->
        <div role="tablist" class="scroll-thin flex items-center justify-between gap-2 overflow-x-auto border-b border-line px-3">
            <div class="flex gap-1">
                <a href="{{ route('admin.library', ['tab' => 'regulations']) }}"
                   role="tab"
                   aria-selected="{{ $tab === 'regulations' ? 'true' : 'false' }}"
                   class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'regulations' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                    Regulations
                    @if ($tab === 'regulations')
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                    @endif
                </a>

                <a href="{{ route('admin.library', ['tab' => 'sources']) }}"
                   role="tab"
                   aria-selected="{{ $tab === 'sources' ? 'true' : 'false' }}"
                   class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'sources' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                    Official sources
                    @if ($tab === 'sources')
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                    @endif
                </a>
            </div>

            @if ($tab === 'regulations' && $source !== '')
                <div class="flex items-center gap-2 pr-2 text-xs">
                    <span class="text-mute">Source: <strong class="text-navy-900">{{ $source }}</strong></span>
                    <a href="{{ route('admin.library', ['tab' => 'regulations']) }}" class="font-semibold text-gold-600 hover:underline">Clear</a>
                </div>
            @endif
        </div>

        @if ($tab === 'sources')
            <!-- Official Sources Tab -->
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Official Source</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Source URL</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Indexed Regulations</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Active (Berlaku)</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Updated</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($officialSources as $src)
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle font-bold text-navy-900">{{ $src->name }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <a href="{{ $src->source_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-navy-700 underline hover:text-gold-600">
                                        {{ $src->source_url }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5 align-middle font-semibold text-navy-900">{{ $src->total }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $src->active_count }} Berlaku
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle">{{ $src->last_updated }}</td>
                                <td class="px-4 py-3.5 text-right align-middle">
                                    <a href="{{ route('admin.library', ['tab' => 'regulations', 'source' => $src->name]) }}"
                                       class="inline-flex h-8 shrink-0 items-center justify-center whitespace-nowrap rounded-xl px-3 text-[13px] font-semibold text-navy-800 transition hover:bg-navy-50">
                                        View regulations
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-sm text-mute">No official sources indexed yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- Regulations Tab -->
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Regulation</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Category</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Legal status</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Source</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Updated</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($regulations as $reg)
                            @php
                                $meta         = $statusMeta[$reg->status] ?? $statusMeta['unverified'];
                                $sourceLabel  = $reg->official_source_name ?: 'JDIH';
                                $updatedLabel = $reg->updated_label ?? '-';
                            @endphp
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="max-w-md">
                                        <p class="text-xs font-semibold text-gold-600">{{ $reg->regulation_number }}</p>
                                        <b class="line-clamp-1">{{ $reg->title }}</b>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-azure-100 px-2.5 py-0.5 text-xs font-semibold text-navy-700">{{ $reg->category }}</span>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle">{{ $sourceLabel }}</td>
                                <td class="px-4 py-3.5 align-middle">{{ $updatedLabel }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <button type="button"
                                            onclick="openEditRegulationModal({{ Js::from([
                                                'regulation_number'    => $reg->regulation_number,
                                                'title'                => $reg->title,
                                                'issuing_institution'  => $reg->issuing_institution ?? '',
                                                'category'             => $reg->category,
                                                'status'               => $reg->status,
                                                'publication_date'     => $reg->publication_date ?? now()->format('Y-m-d'),
                                                'status_note'          => $reg->status_note ?? '',
                                                'official_source_name' => $sourceLabel,
                                                'source_url'           => $reg->source_url ?? 'https://peraturan.go.id',
                                                'summary'              => $reg->summary ?? '',
                                                'updateUrl'            => route('admin.regulations.update', $reg->id),
                                                'deleteUrl'            => route('admin.regulations.destroy', $reg->id),
                                            ]) }})"
                                            class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl px-3 text-[13px] font-semibold text-navy-800 transition hover:bg-navy-50">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-sm text-mute">No regulations found in Legal Library.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Modal 1: Add regulation -->
<div id="add-regulation-modal"
     onclick="if (event.target === this) closeAddRegulationModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 42rem; height: auto; max-height: calc(100vh - 2rem); overflow: hidden;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <!-- Sticky Modal Header -->
        <div style="flex: 0 0 auto;" class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-lg font-bold text-navy-900">Add regulation</h2>
            <button type="button" onclick="closeAddRegulationModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Scrollable Form Body -->
        <form action="{{ route('admin.regulations.store') }}" method="POST"
              style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf

            <div style="flex: 1 1 auto; min-height: 0; overflow-y: auto; -webkit-overflow-scrolling: touch;"
                 class="scroll-thin space-y-4 px-6 py-5">
                <div>
                    <label class="block text-xs font-semibold text-navy-900">Regulation number</label>
                    <input type="text" name="regulation_number" required placeholder="e.g. UU No. 27 Tahun 2022" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Title</label>
                    <input type="text" name="title" required placeholder="e.g. Pelindungan Data Pribadi" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Issuing institution</label>
                        <input type="text" name="issuing_institution" placeholder="" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Category</label>
                        <select name="category" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Legal status</label>
                        <select name="status" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="unverified" selected>Status belum terverifikasi</option>
                            <option value="active">Berlaku</option>
                            <option value="amended">Diubah</option>
                            <option value="revoked">Dicabut</option>
                        </select>
                        <p class="mt-1.5 text-xs leading-relaxed text-mute">Only choose Berlaku, Diubah or Dicabut when reliable data exists.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Publication date</label>
                        <input type="date" name="publication_date" value="{{ now()->format('Y-m-d') }}" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Status note</label>
                    <input type="text" name="status_note" placeholder="" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Official source name</label>
                        <input type="text" name="official_source_name" value="JDIH" placeholder="JDIH" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Source URL</label>
                        <input type="url" name="source_url" placeholder="https://peraturan.go.id" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 placeholder:text-slate-400 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Plain-language summary</label>
                    <textarea name="summary" rows="4" class="mt-1.5 w-full rounded-xl border border-line p-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div style="flex: 0 0 auto;" class="flex items-center justify-end gap-2.5 border-t border-line bg-white px-6 py-4">
                <button type="button" onclick="closeAddRegulationModal()" class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">Publish to library</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit regulation -->
<div id="edit-regulation-modal"
     onclick="if (event.target === this) closeEditRegulationModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 42rem; height: auto; max-height: calc(100vh - 2rem); overflow: hidden;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <!-- Sticky Modal Header -->
        <div style="flex: 0 0 auto;" class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-lg font-bold text-navy-900">Edit regulation</h2>
            <button type="button" onclick="closeEditRegulationModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Scrollable Form Body -->
        <form id="edit-regulation-form" method="POST"
              style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            @method('PATCH')

            <div style="flex: 1 1 auto; min-height: 0; overflow-y: auto; -webkit-overflow-scrolling: touch;"
                 class="scroll-thin space-y-4 px-6 py-5">
                <div>
                    <label class="block text-xs font-semibold text-navy-900">Regulation number</label>
                    <input type="text" name="regulation_number" id="er-number" required class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Title</label>
                    <input type="text" name="title" id="er-title" required class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Issuing institution</label>
                        <input type="text" name="issuing_institution" id="er-institution" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Category</label>
                        <select name="category" id="er-category" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Legal status</label>
                        <select name="status" id="er-status" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="unverified">Status belum terverifikasi</option>
                            <option value="active">Berlaku</option>
                            <option value="amended">Diubah</option>
                            <option value="revoked">Dicabut</option>
                        </select>
                        <p class="mt-1.5 text-xs leading-relaxed text-mute">Only choose Berlaku, Diubah or Dicabut when reliable data exists.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Publication date</label>
                        <input type="date" name="publication_date" id="er-date" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Status note</label>
                    <input type="text" name="status_note" id="er-status-note" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Official source name</label>
                        <input type="text" name="official_source_name" id="er-source-name" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Source URL</label>
                        <input type="url" name="source_url" id="er-source-url" placeholder="https://peraturan.go.id" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Plain-language summary</label>
                    <textarea name="summary" id="er-summary" rows="4" class="mt-1.5 w-full rounded-xl border border-line p-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div style="flex: 0 0 auto;" class="flex items-center justify-between border-t border-line bg-white px-6 py-4">
                <button type="button"
                        onclick="if(confirm('Delete this regulation from Legal Library?')) document.getElementById('delete-regulation-form').submit();"
                        class="h-10 rounded-xl border border-red-200 px-3.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                    Delete
                </button>
                <div class="flex gap-2.5">
                    <button type="button" onclick="closeEditRegulationModal()" class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">Cancel</button>
                    <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">Save changes</button>
                </div>
            </div>
        </form>

        <form id="delete-regulation-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function mountLibraryModalsToBody() {
    ['add-regulation-modal', 'edit-regulation-modal'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el && el.parentElement !== document.body) {
            document.body.appendChild(el);
        }
    });
}

document.addEventListener('DOMContentLoaded', mountLibraryModalsToBody);

function openAddRegulationModal() {
    mountLibraryModalsToBody();
    document.getElementById('add-regulation-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeAddRegulationModal() {
    document.getElementById('add-regulation-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function openEditRegulationModal(data) {
    mountLibraryModalsToBody();
    document.getElementById('er-number').value = data.regulation_number;
    document.getElementById('er-title').value = data.title;
    document.getElementById('er-institution').value = data.issuing_institution || '';
    const catSelect = document.getElementById('er-category');
    if (![...catSelect.options].some(o => o.value === data.category)) {
        catSelect.add(new Option(data.category, data.category));
    }
    catSelect.value = data.category;
    document.getElementById('er-status').value = data.status;
    document.getElementById('er-date').value = data.publication_date || '';
    document.getElementById('er-status-note').value = data.status_note || '';
    document.getElementById('er-source-name').value = data.official_source_name || 'JDIH';
    document.getElementById('er-source-url').value = data.source_url || '';
    document.getElementById('er-summary').value = data.summary || '';
    document.getElementById('edit-regulation-form').action = data.updateUrl;
    document.getElementById('delete-regulation-form').action = data.deleteUrl;

    document.getElementById('edit-regulation-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditRegulationModal() {
    document.getElementById('edit-regulation-modal').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeAddRegulationModal();
        closeEditRegulationModal();
    }
});
</script>
@endpush