@extends('layouts.client')

@section('title', 'Notifications')
@section('breadcrumb', 'Notifications')

@section('content')
<div class="pb-16">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="t-page">Notifications</h1>
            <p class="text-sm text-mute mt-1">Pemberitahuan pembaruan kasus, jadwal konsultasi, dan tagihan.</p>
        </div>
        <form method="POST" action="{{ route('client.notifications.readAll') }}">
            @csrf
            <button class="h-10 rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white hover:bg-navy-700">Mark All as Read</button>
        </form>
    </div>

    <div class="rounded-2xl border border-line bg-white divide-y divide-line shadow-card">
        @forelse($notifications as $notif)
            <div class="p-4 flex flex-wrap items-center justify-between gap-3 {{ $notif->read_at ? 'opacity-70' : 'bg-paper/70' }}">
                <div>
                    <div class="flex items-center gap-2">
                        @if(!$notif->read_at)<span class="h-2 w-2 rounded-full bg-gold-400"></span>@endif
                        <span class="text-[10px] font-bold uppercase text-mute">{{ $notif->category }}</span>
                        <span class="text-xs text-mute">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="font-bold text-navy-900 text-sm mt-0.5">{{ $notif->title }}</p>
                    <p class="text-xs text-ink">{{ $notif->message }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @if($notif->action_url)
                        <a href="{{ $notif->action_url }}" class="inline-flex h-8 items-center rounded-xl border border-line bg-white px-3 text-xs font-semibold text-navy-900">Open</a>
                    @endif
                    @if(!$notif->read_at)
                        <form method="POST" action="{{ route('client.notifications.read', $notif) }}">
                            @csrf
                            <button class="h-8 rounded-xl bg-navy-900 px-3 text-xs font-semibold text-white">Read</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('client.notifications.destroy', $notif) }}">
                        @csrf @method('DELETE')
                        <button class="h-8 rounded-xl border border-red-200 px-3 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-10 text-center text-sm text-mute">Belum ada notifikasi.</p>
        @endforelse
    </div>
</div>
@endsection