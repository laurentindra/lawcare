@extends('layouts.client')

@section('title', $type === 'library' ? 'Legal Library' : 'Legal News')
@section('breadcrumb', $type === 'library' ? 'Legal Library' : 'Legal News')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">{{ $type === 'library' ? 'Legal Library' : 'Legal News' }}</h1>
        <p class="text-sm text-mute mt-1">{{ $type === 'library' ? 'Panduan hukum resmi dalam bahasa sederhana beserta dasar pasalnya.' : 'Pembaruan regulasi dan berita hukum terkini di Indonesia.' }}</p>
    </div>

    <form method="GET" class="rounded-2xl border border-line bg-white p-4 shadow-card flex flex-wrap gap-3 mb-5">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, ringkasan, atau nomor UU..." class="h-10 flex-1 min-w-[220px] rounded-xl border border-line px-3.5 text-sm">
        <select name="category" class="h-10 rounded-xl border border-line px-3 text-sm">
            <option value="all">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white hover:bg-navy-700">Search</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($articles as $article)
            @php $saved = in_array($article->id, $savedIds); @endphp
            <div class="rounded-2xl border border-line bg-white p-5 shadow-card flex flex-col justify-between hover:border-navy-300 transition">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="rounded-full bg-paper px-2.5 py-0.5 font-semibold text-navy-900">{{ $article->category }}</span>
                        @if($article->reference_code)
                            <span class="font-mono text-[11px] text-mute">{{ $article->reference_code }}</span>
                        @endif
                    </div>
                    <a href="{{ route('articles.show', $article->slug) }}" class="mt-2.5 block text-base font-bold text-navy-900 hover:underline">{{ $article->title }}</a>
                    <p class="mt-2 text-xs text-mute leading-relaxed">{{ $article->summary }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-line flex items-center justify-between text-xs">
                    <a href="{{ route('articles.show', $article->slug) }}" class="font-bold text-navy-900 hover:underline">Read Full →</a>
                    @auth
                        <form method="POST" action="{{ route('client.saved.toggle') }}">
                            @csrf
                            <input type="hidden" name="item_type" value="{{ $type }}">
                            <input type="hidden" name="item_id" value="{{ $article->id }}">
                            <input type="hidden" name="title" value="{{ $article->title }}">
                            <input type="hidden" name="subtitle" value="{{ $article->category }}">
                            <input type="hidden" name="url" value="{{ route('articles.show', $article->slug) }}">
                            <button class="font-semibold {{ $saved ? 'text-navy-900' : 'text-mute hover:text-navy-900' }}">
                                {{ $saved ? '★ Saved' : '☆ Save' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ url('/login') }}" class="text-mute hover:text-navy-900">☆ Sign in to save</a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-line bg-white p-10 text-center text-sm text-mute shadow-card">
                Belum ada artikel. Jalankan `php artisan db:seed --class=ClientDashboardSeeder` di terminal.
            </div>
        @endforelse
    </div>
</div>
@endsection