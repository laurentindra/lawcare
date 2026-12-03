@extends('layouts.client')

@section('title', 'Consultations')
@section('breadcrumb', 'Consultations')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">Consultations</h1>
        <p class="text-sm text-mute mt-1">Jadwalkan sesi konsultasi dengan advokat, gabung video room, dan berikan ulasan.</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="space-y-4">
            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'confirmed' => 'Confirmed', 'pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                    <a href="{{ route('client.consultations', ['status' => $key]) }}"
                       class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ request('status', 'all') === $key ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-navy-900 hover:bg-navy-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @forelse($consultations as $item)
                <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="text-xs font-bold uppercase text-mute">{{ str_replace('_', ' ', $item->mode) }} · {{ $item->duration_minutes }} Min</p>
                            <h3 class="mt-1 text-base font-bold text-navy-900">{{ $item->topic }}</h3>
                            <p class="text-sm text-ink mt-0.5">Advokat: <strong>{{ $item->lawyer_name }}</strong></p>
                            <p class="text-xs text-mute mt-1">{{ $item->scheduled_at->format('d M Y, H:i') }} · Fee: Rp {{ number_format($item->fee, 0, ',', '.') }}</p>
                            @if($item->legalCase)
                                <p class="text-xs text-mute">Case: <a href="{{ route('client.cases.show', $item->legalCase) }}" class="font-semibold text-navy-900 underline">{{ $item->legalCase->title }}</a></p>
                            @endif
                        </div>
                        <span class="rounded-full px-3 py-1 text-[11px] font-bold uppercase {{ $item->status === 'confirmed' ? 'bg-green-100 text-green-700' : ($item->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700') }}">
                            {{ $item->status }}
                        </span>
                    </div>

                    <div class="mt-4 pt-3 border-t border-line flex flex-wrap items-center gap-2">
                        @if($item->meeting_link && $item->status === 'confirmed')
                            <a href="{{ $item->meeting_link }}" target="_blank" class="inline-flex h-9 items-center rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white hover:bg-navy-700">Join Video Call</a>
                        @endif
                        @if(in_array($item->status, ['pending', 'confirmed']))
                            <form method="POST" action="{{ route('client.consultations.cancel', $item) }}">
                                @csrf
                                <button class="h-9 rounded-xl border border-red-200 px-3.5 text-xs font-semibold text-red-600 hover:bg-red-50">Cancel</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('client.consultations.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat konsultasi ini?')">
                            @csrf @method('DELETE')
                            <button class="h-9 rounded-xl border border-line px-3.5 text-xs font-semibold text-mute hover:bg-paper">Delete</button>
                        </form>
                    </div>

                    @if($item->status !== 'cancelled' && !$item->rating)
                        <form method="POST" action="{{ route('client.consultations.review', $item) }}" class="mt-4 rounded-xl bg-paper p-3 flex flex-wrap items-center gap-2 text-xs">
                            @csrf
                            <select name="rating" required class="h-9 rounded-xl border border-line bg-white px-2.5">
                                <option value="5">★★★★★ (5)</option>
                                <option value="4">★★★★☆ (4)</option>
                                <option value="3">★★★☆☆ (3)</option>
                                <option value="2">★★☆☆☆ (2)</option>
                                <option value="1">★☆☆☆☆ (1)</option>
                            </select>
                            <input type="text" name="review" placeholder="Tulis ulasan setelah sesi selesai..." class="h-9 flex-1 min-w-[180px] rounded-xl border border-line bg-white px-3">
                            <button class="h-9 rounded-xl bg-gold-400 px-3.5 font-bold text-navy-900">Complete & Review</button>
                        </form>
                    @elseif($item->rating)
                        <div class="mt-3 rounded-xl bg-paper p-3 text-xs text-ink">
                            <strong class="text-navy-900">Rating {{ $item->rating }}/5:</strong> {{ $item->review ?: 'No comment.' }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl border border-line bg-white p-10 text-center text-sm text-mute shadow-card">Belum ada jadwal konsultasi.</div>
            @endforelse
        </div>

        <!-- Right: Book Consultation -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">+ Book Consultation</h2>
            <form method="POST" action="{{ route('client.consultations.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Nama Advokat *</label>
                    <input type="text" name="lawyer_name" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Dr. Hendra Wijaya, S.H., M.H.">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Topik Konsultasi *</label>
                    <input type="text" name="topic" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Review perjanjian kerja / somasi">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Tautkan ke Kasus</label>
                    <select name="legal_case_id" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="">-- Umum --</option>
                        @foreach($cases as $c)<option value="{{ $c->id }}">{{ $c->title }}</option>@endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Mode</label>
                        <select name="mode" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="video">Video Call</option>
                            <option value="chat">Live Chat</option>
                            <option value="in_person">In-Person</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Durasi</label>
                        <select name="duration_minutes" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="30">30 Menit</option>
                            <option value="45" selected>45 Menit</option>
                            <option value="60">60 Menit</option>
                            <option value="90">90 Menit</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Tanggal & Jam *</label>
                    <input type="datetime-local" name="scheduled_at" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Catatan</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border border-line p-3 text-sm"></textarea>
                </div>
                <button class="h-10 w-full rounded-xl bg-navy-900 font-semibold text-white hover:bg-navy-700">Book & Generate Invoice</button>
            </form>
        </div>
    </div>
</div>
@endsection