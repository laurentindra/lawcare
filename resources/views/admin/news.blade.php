@extends('layouts.admin')

@section('title', 'News Management — Admin Console')
@section('breadcrumb', 'News Management')

@section('content')
@php
    $tab              = $tab ?? request('tab', 'articles');
    $selectedCategory = $selectedCategory ?? request('category', '');

    $statusMeta = [
        'published' => ['label' => 'Published', 'badge' => 'bg-green-50 text-green-700'],
        'draft'     => ['label' => 'Draft',     'badge' => 'bg-slate-100 text-slate-600'],
        'review'    => ['label' => 'Review',    'badge' => 'bg-orange-50 text-orange-700'],
        'scheduled' => ['label' => 'Scheduled', 'badge' => 'bg-azure-100 text-navy-700'],
    ];

    $defaultAuthor = auth()->user()?->name ?: 'Admin';
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">News Management</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Create, edit, publish and schedule legal news. Link every article to the regulations it covers.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button"
                    onclick="openNewArticleModal()"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="M12 5v14"></path>
                </svg>
                New article
            </button>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: Articles / Categories -->
        <div role="tablist" class="scroll-thin flex items-center justify-between gap-2 overflow-x-auto border-b border-line px-3">
            <div class="flex gap-1">
                <a href="{{ route('admin.news', ['tab' => 'articles']) }}"
                   role="tab"
                   aria-selected="{{ $tab === 'articles' ? 'true' : 'false' }}"
                   class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'articles' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                    Articles
                    @if ($tab === 'articles')
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                    @endif
                </a>

                <a href="{{ route('admin.news', ['tab' => 'categories']) }}"
                   role="tab"
                   aria-selected="{{ $tab === 'categories' ? 'true' : 'false' }}"
                   class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'categories' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                    Categories
                    @if ($tab === 'categories')
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                    @endif
                </a>
            </div>

            @if ($tab === 'articles' && $selectedCategory !== '')
                <div class="flex items-center gap-2 pr-2 text-xs">
                    <span class="text-mute">Category: <strong class="text-navy-900">{{ $selectedCategory }}</strong></span>
                    <a href="{{ route('admin.news', ['tab' => 'articles']) }}" class="font-semibold text-gold-600 hover:underline">Clear</a>
                </div>
            @endif
        </div>

        @if ($tab === 'categories')
            <!-- Categories Tab -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.875rem 1rem;"
                 class="border-b border-line">
                <p class="text-xs text-mute">Organize legal news topics and filter published articles by category.</p>
                <form action="{{ route('admin.news.store') }}" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                    @csrf
                    <input type="hidden" name="action_type" value="add_category">
                    <input type="text"
                           name="new_category"
                           required
                           placeholder="New category name..."
                           class="h-9 rounded-xl border border-line bg-slate-50/70 px-3 text-xs text-navy-900 placeholder:text-mute focus:border-navy-400 focus:bg-white focus:outline-none">
                    <button type="submit" class="h-9 rounded-xl bg-navy-900 px-3.5 text-xs font-semibold text-white transition hover:bg-navy-700">
                        Add category
                    </button>
                </form>
            </div>

            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Category</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Articles</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Published</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Draft / Review</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categoriesList as $cat)
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle font-bold text-navy-900">{{ $cat->name }}</td>
                                <td class="px-4 py-3.5 align-middle font-semibold text-navy-900">{{ $cat->total }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $cat->published_count }} Published
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle text-mute">{{ $cat->pending_count }}</td>
                                <td class="px-4 py-3.5 text-right align-middle">
                                    <a href="{{ route('admin.news', ['tab' => 'articles', 'category' => $cat->name]) }}"
                                       class="inline-flex h-8 shrink-0 items-center justify-center whitespace-nowrap rounded-xl px-3 text-[13px] font-semibold text-navy-800 transition hover:bg-navy-50">
                                        View articles
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 3rem 1rem; text-align: center;" class="text-sm text-mute">No categories available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- Articles Tab -->
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Article</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Regulations</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Author</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $art)
                            @php
                                $meta = $statusMeta[$art->status] ?? $statusMeta['published'];
                            @endphp
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="max-w-md">
                                        <b class="line-clamp-1">{{ $art->title }}</b>
                                        <p class="text-xs text-mute">{{ $art->category }} · {{ $art->date_label }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle">{{ $art->regulations_count }}</td>
                                <td class="px-4 py-3.5 align-middle">{{ $art->author }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <button type="button"
                                            onclick="openEditArticleModal({{ Js::from([
                                                'id'                 => $art->id,
                                                'title'              => $art->title,
                                                'category'           => $art->category,
                                                'author'             => $art->author,
                                                'status'             => $art->status,
                                                'published_date'     => $art->published_date,
                                                'linked_regulations' => $art->linked_regulations,
                                                'content'            => $art->content,
                                                'deleteUrl'          => route('admin.news.destroy', $art->id),
                                            ]) }})"
                                            class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl px-3 text-[13px] font-semibold text-navy-800 transition hover:bg-navy-50">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 3rem 1rem; text-align: center;" class="text-sm text-mute">
                                    No legal news articles found. Click <strong>+ New article</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Modal 1: New article -->
<div id="new-article-modal"
     onclick="if (event.target === this) closeNewArticleModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 42rem; height: auto; max-height: calc(100vh - 2rem); overflow: hidden;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <!-- Sticky Header -->
        <div style="flex: 0 0 auto;" class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-lg font-bold text-navy-900">New article</h2>
            <button type="button" onclick="closeNewArticleModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Scrollable Form Body -->
        <form action="{{ route('admin.news.store') }}" method="POST"
              style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf

            <div style="flex: 1 1 auto; min-height: 0; overflow-y: auto; -webkit-overflow-scrolling: touch;"
                 class="scroll-thin space-y-4 px-6 py-5">
                <div>
                    <label class="block text-xs font-semibold text-navy-900">Article title</label>
                    <input type="text" name="title" required placeholder="e.g. Gaji terlambat dua bulan: apa hak pekerja dan langkah awalnya?" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Category</label>
                        <select name="category" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            @foreach ($categoriesList as $cat)
                                <option value="{{ $cat->name }}" {{ $selectedCategory === $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Author</label>
                        <input type="text" name="author" value="{{ $defaultAuthor }}" required class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Status</label>
                        <select name="status" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="published" selected>Published</option>
                            <option value="draft">Draft</option>
                            <option value="review">Review</option>
                            <option value="scheduled">Scheduled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Publish / schedule date</label>
                        <input type="date" name="published_date" value="{{ now()->format('Y-m-d') }}" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Linked regulations</label>
                    <p class="mt-0.5 text-xs text-mute">Select the regulations covered by this article.</p>
                    <div style="max-height: 9.5rem; overflow-y: auto; padding: 0.625rem;"
                         class="mt-1.5 space-y-1.5 rounded-xl border border-line bg-slate-50/60">
                        @foreach ($availableRegulations as $regItem)
                            <label style="display: flex; align-items: flex-start; gap: 0.5rem; cursor: pointer;" class="text-xs text-navy-900">
                                <input type="checkbox" name="linked_regulations[]" value="{{ $regItem['code'] }}" class="mt-0.5 rounded border-line">
                                <span><strong class="text-gold-600">{{ $regItem['code'] }}</strong> — {{ $regItem['title'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="text"
                           name="custom_regulations"
                           placeholder="Or type regulation numbers separated by comma (e.g. UU No. 13 Tahun 2003, PP No. 35 Tahun 2021)"
                           class="mt-2 h-9 w-full rounded-xl border border-line px-3 text-xs text-navy-900 placeholder:text-mute focus:border-navy-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Article body</label>
                    <textarea name="content" rows="5" placeholder="Write the full legal news article..." class="mt-1.5 w-full rounded-xl border border-line p-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div style="flex: 0 0 auto;" class="flex items-center justify-end gap-2.5 border-t border-line bg-white px-6 py-4">
                <button type="button" onclick="closeNewArticleModal()" class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">Save article</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit article -->
<div id="edit-article-modal"
     onclick="if (event.target === this) closeEditArticleModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 42rem; height: auto; max-height: calc(100vh - 2rem); overflow: hidden;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <!-- Sticky Header -->
        <div style="flex: 0 0 auto;" class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-lg font-bold text-navy-900">Edit article</h2>
            <button type="button" onclick="closeEditArticleModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Scrollable Form Body -->
        <form action="{{ route('admin.news.store') }}" method="POST"
              style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            <input type="hidden" name="article_id" id="ea-id">

            <div style="flex: 1 1 auto; min-height: 0; overflow-y: auto; -webkit-overflow-scrolling: touch;"
                 class="scroll-thin space-y-4 px-6 py-5">
                <div>
                    <label class="block text-xs font-semibold text-navy-900">Article title</label>
                    <input type="text" name="title" id="ea-title" required class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Category</label>
                        <select name="category" id="ea-category" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            @foreach ($categoriesList as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Author</label>
                        <input type="text" name="author" id="ea-author" required class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Status</label>
                        <select name="status" id="ea-status" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="review">Review</option>
                            <option value="scheduled">Scheduled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Publish / schedule date</label>
                        <input type="date" name="published_date" id="ea-date" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Linked regulations</label>
                    <p class="mt-0.5 text-xs text-mute">Select the regulations covered by this article.</p>
                    <div id="ea-reg-list"
                         style="max-height: 9.5rem; overflow-y: auto; padding: 0.625rem;"
                         class="mt-1.5 space-y-1.5 rounded-xl border border-line bg-slate-50/60">
                        @foreach ($availableRegulations as $regItem)
                            <label style="display: flex; align-items: flex-start; gap: 0.5rem; cursor: pointer;" class="text-xs text-navy-900">
                                <input type="checkbox" name="linked_regulations[]" value="{{ $regItem['code'] }}" class="ea-reg-checkbox mt-0.5 rounded border-line">
                                <span><strong class="text-gold-600">{{ $regItem['code'] }}</strong> — {{ $regItem['title'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="text"
                           name="custom_regulations"
                           id="ea-custom-regs"
                           placeholder="Additional regulation numbers separated by comma..."
                           class="mt-2 h-9 w-full rounded-xl border border-line px-3 text-xs text-navy-900 placeholder:text-mute focus:border-navy-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Article body</label>
                    <textarea name="content" id="ea-content" rows="5" class="mt-1.5 w-full rounded-xl border border-line p-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div style="flex: 0 0 auto;" class="flex items-center justify-between border-t border-line bg-white px-6 py-4">
                <button type="button"
                        onclick="if(confirm('Delete this article?')) document.getElementById('delete-article-form').submit();"
                        class="h-10 rounded-xl border border-red-200 px-3.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                    Delete
                </button>
                <div class="flex gap-2.5">
                    <button type="button" onclick="closeEditArticleModal()" class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">Cancel</button>
                    <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">Save changes</button>
                </div>
            </div>
        </form>

        <form id="delete-article-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function mountNewsModalsToBody() {
    ['new-article-modal', 'edit-article-modal'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el && el.parentElement !== document.body) {
            document.body.appendChild(el);
        }
    });
}

document.addEventListener('DOMContentLoaded', mountNewsModalsToBody);

function openNewArticleModal() {
    mountNewsModalsToBody();
    document.getElementById('new-article-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeNewArticleModal() {
    document.getElementById('new-article-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function openEditArticleModal(data) {
    mountNewsModalsToBody();

    document.getElementById('ea-id').value     = data.id;
    document.getElementById('ea-title').value  = data.title;
    document.getElementById('ea-author').value = data.author || '';
    document.getElementById('ea-status').value = data.status || 'published';
    document.getElementById('ea-date').value   = data.published_date || '';
    document.getElementById('ea-content').value = data.content || '';
    document.getElementById('delete-article-form').action = data.deleteUrl;

    const catSelect = document.getElementById('ea-category');
    if (![...catSelect.options].some(o => o.value === data.category)) {
        catSelect.add(new Option(data.category, data.category));
    }
    catSelect.value = data.category;

    const linked = Array.isArray(data.linked_regulations) ? data.linked_regulations : [];
    const knownCodes = new Set();

    document.querySelectorAll('.ea-reg-checkbox').forEach(function (cb) {
        knownCodes.add(cb.value);
        cb.checked = linked.includes(cb.value);
    });

    const extraCodes = linked.filter(code => !knownCodes.has(code));
    document.getElementById('ea-custom-regs').value = extraCodes.join(', ');

    document.getElementById('edit-article-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditArticleModal() {
    document.getElementById('edit-article-modal').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeNewArticleModal();
        closeEditArticleModal();
    }
});
</script>
@endpush