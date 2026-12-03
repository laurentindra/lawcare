@extends('layouts.client')

@section('title', 'Saved Items')
@section('breadcrumb', 'Saved Items')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">Saved Items</h1>
        <p class="text-sm text-mute mt-1">Kumpulan advokat, panduan Legal Library, dan berita hukum yang kamu simpan.</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-5">
        @foreach(['all'=>'All','library'=>'Legal Library','news'=>'Legal News','lawyer'=>'Lawyers','case'=>'Cases'] as $k => $lbl)
            <a href="{{ route('client.saved', ['type' => $k]) }}"
               class="rounded-full border px-3.5 py-1.5 text-xs font-semibold {{ request('type', 'all') === $k ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-navy-900 hover:bg-navy-50' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($items as $item)
            <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="rounded bg-paper px-2 py-0.5 text-[10px] font-bold uppercase text-navy-900">{{ $item->item_type }}</span>
                        <h3 class="font-bold text-navy-900 mt-1">{{ $item->title }}</h3>
                        @if($item->subtitle)<p class="text-xs text-mute">{{ $item->subtitle }}</p>@endif
                    </div>
                    <form method="POST" action="{{ route('client.saved.destroy', $item) }}">
                        @csrf @method('DELETE')
                        <button class="text-xs font-semibold text-red-600 hover:underline">Remove</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('client.saved.update', $item) }}" class="mt-3 flex gap-2">
                    @csrf @method('PUT')
                    <input type="text" name="notes" value="{{ $item->notes }}" placeholder="Tambah catatan pribadi..." class="h-9 flex-1 rounded-xl border border-line px-3 text-xs">
                    <button class="h-9 rounded-xl bg-navy-900 px-3.5 text-xs font-semibold text-white">Save</button>
                </form>

                @if($item->url)
                    <a href="{{ $item->url }}" class="mt-3 inline-block text-xs font-bold text-navy-900 hover:underline">Open Item →</a>
                @endif
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-line bg-white p-10 text-center text-sm text-mute shadow-card">
                Belum ada item yang disimpan. Klik tombol <strong>☆ Save</strong> di Legal Library atau Legal News untuk menyimpannya di sini.
            </div>
        @endforelse
    </div>
</div>
@endsection