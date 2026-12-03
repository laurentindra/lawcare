@extends('layouts.client')

@section('title', $article->title)
@section('breadcrumb', ($article->type === 'library' ? 'Legal Library' : 'Legal News') . ' / Article')

@section('content')
<div class="pb-16">
    <div class="mb-4">
        <a href="{{ $article->type === 'library' ? route('legal-library') : route('legal-news') }}" class="text-[13px] font-semibold text-navy-700 hover:underline">
            ← Back to {{ $article->type === 'library' ? 'Legal Library' : 'Legal News' }}
        </a>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_340px]">
        <article class="rounded-2xl border border-line bg-white p-6 sm:p-8 shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="rounded-full bg-paper px-3 py-1 text-xs font-bold text-navy-900">{{ $article->category }}</span>
                @auth
                    <form method="POST" action="{{ route('client.saved.toggle') }}">
                        @csrf
                        <input type="hidden" name="item_type" value="{{ $article->type }}">
                        <input type="hidden" name="item_id" value="{{ $article->id }}">
                        <input type="hidden" name="title" value="{{ $article->title }}">
                        <input type="hidden" name="subtitle" value="{{ $article->category }}">
                        <input type="hidden" name="url" value="{{ route('articles.show', $article->slug) }}">
                        <button class="h-9 rounded-xl border border-line px-3.5 text-xs font-semibold {{ $isSaved ? 'bg-navy-900 text-white' : 'bg-white text-navy-900 hover:bg-navy-50' }}">
                            {{ $isSaved ? '★ Saved' : '☆ Save Article' }}
                        </button>
                    </form>
                @endauth
            </div>

            <h1 class="t-page">{{ $article->title }}</h1>
            <p class="text-xs text-mute mt-1.5">
                {{ $article->author ?: 'Tim Riset Hukum LawyerCare' }}
                @if($article->reference_code) · Dasar Hukum: {{ $article->reference_code }} @endif
                @if($article->published_at) · {{ $article->published_at->format('d M Y') }} @endif
            </p>

            <div class="mt-6 text-sm text-ink leading-relaxed whitespace-pre-line">{{ $article->content }}</div>
        </article>

        <aside class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-3">Related Articles</h2>
            @forelse($related as $rel)
                <a href="{{ route('articles.show', $rel->slug) }}" class="block py-3 border-b border-line last:border-0 hover:text-navy-700">
                    <p class="text-xs font-bold text-navy-900">{{ $rel->title }}</p>
                    <p class="text-[11px] text-mute mt-0.5">{{ $rel->category }}</p>
                </a>
            @empty
                <p class="text-xs text-mute">Tidak ada artikel terkait.</p>
            @endforelse
        </aside>
    </div>
</div>
@endsection